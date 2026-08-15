<?php

function pfg_form_start_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return true;
    }

    if (headers_sent()) {
        return false;
    }

    $isSecure = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params(0, '/', '', $isSecure, true);

    return session_start();
}

function pfg_form_random_token()
{
    $bytes = false;

    if (function_exists('openssl_random_pseudo_bytes')) {
        $strong = false;
        $bytes = openssl_random_pseudo_bytes(32, $strong);

        if (!$strong) {
            $bytes = false;
        }
    }

    if ($bytes === false && function_exists('mcrypt_create_iv') && defined('MCRYPT_DEV_URANDOM')) {
        $bytes = mcrypt_create_iv(32, MCRYPT_DEV_URANDOM);
    }

    if (!is_string($bytes) || strlen($bytes) !== 32) {
        error_log('PFG forms: unable to generate a secure CSRF token.');
        return '';
    }

    return bin2hex($bytes);
}

function pfg_form_csrf_token()
{
    if (!pfg_form_start_session()) {
        error_log('PFG forms: unable to start the session.');
        return '';
    }

    if (!isset($_SESSION['pfg_form_csrf_token'])
        || !is_string($_SESSION['pfg_form_csrf_token'])
        || strlen($_SESSION['pfg_form_csrf_token']) !== 64) {
        $_SESSION['pfg_form_csrf_token'] = pfg_form_random_token();
    }

    return $_SESSION['pfg_form_csrf_token'];
}

function pfg_form_hash_equals($known, $provided)
{
    if (!is_string($known) || !is_string($provided)) {
        return false;
    }

    if (function_exists('hash_equals')) {
        return hash_equals($known, $provided);
    }

    if (strlen($known) !== strlen($provided)) {
        return false;
    }

    $result = 0;
    $length = strlen($known);

    for ($i = 0; $i < $length; $i++) {
        $result |= ord($known[$i]) ^ ord($provided[$i]);
    }

    return $result === 0;
}

function pfg_form_abort($statusCode)
{
    http_response_code($statusCode);
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo 'La demande n’a pas pu être traitée. Veuillez réessayer.';
    exit;
}

function pfg_form_require_post()
{
    if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
        header('Allow: POST');
        pfg_form_abort(405);
    }
}

function pfg_form_require_valid_csrf()
{
    if (!pfg_form_start_session()) {
        pfg_form_abort(500);
    }

    if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token'])) {
        pfg_form_abort(403);
    }

    $knownToken = isset($_SESSION['pfg_form_csrf_token']) ? $_SESSION['pfg_form_csrf_token'] : '';

    if (!pfg_form_hash_equals($knownToken, $_POST['csrf_token'])) {
        pfg_form_abort(403);
    }
}

function pfg_form_require_empty_honeypot()
{
    if (!isset($_POST['company_website']) || !is_string($_POST['company_website'])) {
        pfg_form_abort(400);
    }

    if (trim($_POST['company_website']) !== '') {
        pfg_form_abort(400);
    }
}

function pfg_form_rate_limit($formName, $limit, $windowSeconds)
{
    $remoteAddress = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
        ? $_SERVER['REMOTE_ADDR']
        : '';

    if (filter_var($remoteAddress, FILTER_VALIDATE_IP) === false) {
        $remoteAddress = 'unknown';
    }

    $directory = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'pfg-form-rate-limit';

    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        error_log('PFG forms: unable to create the rate-limit directory.');
        return false;
    }

    $filePath = $directory . DIRECTORY_SEPARATOR . hash('sha256', $formName . '|' . $remoteAddress) . '.json';
    $handle = @fopen($filePath, 'c+');

    if ($handle === false || !flock($handle, LOCK_EX)) {
        if (is_resource($handle)) {
            fclose($handle);
        }

        error_log('PFG forms: unable to lock the rate-limit file.');
        return false;
    }

    rewind($handle);
    $stored = stream_get_contents($handle);
    $timestamps = json_decode($stored, true);

    if (!is_array($timestamps)) {
        $timestamps = array();
    }

    $now = time();
    $minimumTimestamp = $now - (int) $windowSeconds;
    $recent = array();

    foreach ($timestamps as $timestamp) {
        if (is_numeric($timestamp) && (int) $timestamp > $minimumTimestamp) {
            $recent[] = (int) $timestamp;
        }
    }

    $allowed = count($recent) < (int) $limit;

    if ($allowed) {
        $recent[] = $now;
    }

    rewind($handle);
    ftruncate($handle, 0);
    fwrite($handle, json_encode($recent));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return $allowed;
}

function pfg_form_post_string($field, $maximumLength, $required, &$value)
{
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
        return false;
    }

    $value = trim(str_replace(array("\r\n", "\r"), "\n", $_POST[$field]));

    if ($required && $value === '') {
        return false;
    }

    $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);

    return $length !== false && $length <= (int) $maximumLength;
}

function pfg_form_valid_email($email)
{
    return is_string($email)
        && strlen($email) <= 254
        && strpos($email, "\r") === false
        && strpos($email, "\n") === false
        && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function pfg_form_header_safe($value)
{
    return is_string($value)
        && strpos($value, "\r") === false
        && strpos($value, "\n") === false;
}

function pfg_form_escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function pfg_turnstile_load_config($configPath)
{
    if ($configPath === null) {
        $configPath = __DIR__ . '/../config/turnstile.local.php';
    }

    if (!is_string($configPath) || !is_file($configPath) || !is_readable($configPath)) {
        error_log('PFG Turnstile: local configuration is missing or unreadable.');
        return false;
    }

    $config = require $configPath;

    if (!is_array($config)
        || !isset($config['site_key'], $config['secret_key'])
        || !is_string($config['site_key'])
        || !is_string($config['secret_key'])
        || trim($config['site_key']) === ''
        || trim($config['secret_key']) === '') {
        error_log('PFG Turnstile: local configuration is invalid.');
        return false;
    }

    return array(
        'site_key' => trim($config['site_key']),
        'secret_key' => trim($config['secret_key'])
    );
}

function pfg_turnstile_site_key()
{
    $config = pfg_turnstile_load_config(null);

    return $config === false ? '' : $config['site_key'];
}

function pfg_turnstile_decode_response($responseBody)
{
    if (!is_string($responseBody) || $responseBody === '') {
        return false;
    }

    $decoded = json_decode($responseBody, true);

    return is_array($decoded) ? $decoded : false;
}

function pfg_turnstile_siteverify($secretKey, $token, $remoteAddress)
{
    $parameters = array(
        'secret' => $secretKey,
        'response' => $token
    );

    if ($remoteAddress !== '') {
        $parameters['remoteip'] = $remoteAddress;
    }

    $requestBody = http_build_query($parameters, '', '&');
    $endpoint = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    $responseBody = false;

    if (function_exists('curl_init')) {
        $handle = curl_init($endpoint);
        curl_setopt($handle, CURLOPT_POST, true);
        curl_setopt($handle, CURLOPT_POSTFIELDS, $requestBody);
        curl_setopt($handle, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
        curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($handle, CURLOPT_TIMEOUT, 10);
        curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($handle, CURLOPT_SSL_VERIFYHOST, 2);

        $responseBody = curl_exec($handle);
        $statusCode = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_close($handle);

        if ($responseBody === false || $statusCode !== 200) {
            return false;
        }
    } else {
        $context = stream_context_create(array(
            'http' => array(
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $requestBody,
                'timeout' => 10,
                'ignore_errors' => true
            ),
            'ssl' => array(
                'verify_peer' => true,
                'verify_peer_name' => true
            )
        ));

        $responseBody = @file_get_contents($endpoint, false, $context);

        if ($responseBody === false) {
            return false;
        }
    }

    return pfg_turnstile_decode_response($responseBody);
}

function pfg_form_require_valid_turnstile()
{
    if (!isset($_POST['cf-turnstile-response'])
        || !is_string($_POST['cf-turnstile-response'])) {
        pfg_form_abort(403);
    }

    $token = trim($_POST['cf-turnstile-response']);

    if ($token === '' || strlen($token) > 2048) {
        pfg_form_abort(403);
    }

    $config = pfg_turnstile_load_config(null);

    if ($config === false || $config['secret_key'] === 'A_REMPLIR') {
        error_log('PFG Turnstile: Secret Key is not configured.');
        pfg_form_abort(503);
    }

    $remoteAddress = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
        ? $_SERVER['REMOTE_ADDR']
        : '';

    if (filter_var($remoteAddress, FILTER_VALIDATE_IP) === false) {
        $remoteAddress = '';
    }

    $verification = pfg_turnstile_siteverify($config['secret_key'], $token, $remoteAddress);

    if ($verification === false) {
        error_log('PFG Turnstile: Siteverify request failed.');
        pfg_form_abort(503);
    }

    if (!isset($verification['success']) || $verification['success'] !== true) {
        error_log('PFG Turnstile: Cloudflare rejected the submitted token.');
        pfg_form_abort(403);
    }
}
