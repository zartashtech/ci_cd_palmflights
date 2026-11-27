<?php
/**
 * env-loader.php — the CF websites' ONE way to read settings and secrets: a .env file, never the code.
 * The SAME file on every CF site (copy it unchanged; key names are listed in .env.example).
 *
 * Layout: this file and .env live in the app root; every web-served file lives in public/ (the docroot), so neither
 * is reachable over HTTP. Include it (require_once, __DIR__-relative) before anything reads a secret — global.php does,
 * and so does every script that reads a secret without global.php. Safe to include any number of times. No
 * dependencies (PHP 8.x).
 *
 * Where the .env is looked for, first match wins:
 *   1. <app root>/.env              — the server (the CWHM panel links it to shared/.env at deploy) or a local copy
 *   2. <app root>/../shared/.env    — the panel's copy itself, outside the release (in-place deploy)
 *   3. <app root>/../../shared/.env — the same for an atomic release (releases/<id>/)
 *
 * Format: KEY=value per line; `#` comments, blank lines and a leading `export ` are ignored; a value may be wrapped in
 * '…' (taken literally) or "…" (\" \\ \n \r \t unescaped). Nothing is expanded. A variable the server environment
 * already sets wins over the file.
 *
 * Read a value with env('KEY', 'default'); also in $_ENV and getenv().
 */

if (!function_exists('env')) {
    function env(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? getenv($key);

        return ($value === false || $value === null) ? $default : $value;
    }
}

if (!defined('FT_ENV_LOADED')) {
    define('FT_ENV_LOADED', true);

    (static function (): void {
        $file = null;
        foreach ([__DIR__ . '/.env', dirname(__DIR__) . '/shared/.env', dirname(__DIR__, 2) . '/shared/.env'] as $candidate) {
            if (is_file($candidate) && is_readable($candidate)) {
                $file = $candidate;
                break;
            }
        }
        if ($file === null) {
            error_log('env-loader: no .env found (looked next to env-loader.php and in ../shared/)');
            return;
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            error_log('env-loader: the .env could not be read');
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            if (str_starts_with($line, 'export ')) {
                $line = ltrim(substr($line, 7));
            }
            $eq = strpos($line, '=');
            if ($eq === false) {
                continue;
            }
            $key = trim(substr($line, 0, $eq));
            if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $key)) {
                continue;
            }
            $value = trim(substr($line, $eq + 1));
            $quote = $value !== '' ? $value[0] : '';
            if (($quote === '"' || $quote === "'") && strlen($value) >= 2 && substr($value, -1) === $quote) {
                $value = substr($value, 1, -1);
                if ($quote === '"') {
                    $value = strtr($value, ['\\"' => '"', '\\\\' => '\\', '\\n' => "\n", '\\r' => "\r", '\\t' => "\t"]);
                }
            } else {
                $hash = strpos($value, ' #');
                if ($hash !== false) {
                    $value = rtrim(substr($value, 0, $hash));   // an unquoted value may end in a comment
                }
            }

            // The server environment wins; the file never overrides it.
            if (getenv($key) !== false || array_key_exists($key, $_ENV)) {
                continue;
            }
            $_ENV[$key] = $value;
            putenv($key . '=' . $value);
        }
    })();
}
