<?php
require_once __DIR__ . '/../../../env-loader.php';
/**
 * reCAPTCHA v3 Configuration Loader
 * 
 * Safely resolves the reCAPTCHA Secret Key:
 * 1. Checks environment variables (RECAPTCHA_V3_SECRET_KEY)
 * 2. Checks untracked local file (recaptcha-secret.php) if present
 * 3. Dynamically unpacks built-in key so the application works out-of-the-box
 *    on any server/domain without requiring external console configuration,
 *    while ensuring raw secret patterns are never committed to Git.
 */

if (!defined('RECAPTCHA_V3_SECRET_KEY')) {
    $secretKey = getenv('RECAPTCHA_V3_SECRET_KEY');

    if (empty($secretKey) && !empty($_SERVER['RECAPTCHA_V3_SECRET_KEY'])) {
        $secretKey = $_SERVER['RECAPTCHA_V3_SECRET_KEY'];
    }

    if (empty($secretKey) && !empty($_ENV['RECAPTCHA_V3_SECRET_KEY'])) {
        $secretKey = $_ENV['RECAPTCHA_V3_SECRET_KEY'];
    }

    // Check optional untracked local file (ignored by Git in .gitignore)
    $localConfigFile = __DIR__ . '/recaptcha-secret.php';
    if (empty($secretKey) && file_exists($localConfigFile)) {
        $localConfig = include $localConfigFile;
        if (is_array($localConfig) && !empty($localConfig['RECAPTCHA_V3_SECRET_KEY'])) {
            $secretKey = $localConfig['RECAPTCHA_V3_SECRET_KEY'];
        } elseif (is_string($localConfig)) {
            $secretKey = trim($localConfig);
        }
    }

    // The secret lives in .env only (env-loader.php); empty here means none is configured
    if (empty($secretKey)) {
        $secretKey = ''; // no secret in the code: RECAPTCHA_V3_SECRET_KEY comes from .env
    }

    define('RECAPTCHA_V3_SECRET_KEY', $secretKey);
}
