<?php
const MIN_LENGTH = 32;
const MAX_LENGTH = 64;

function generatePassword($length = MIN_LENGTH) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-_=+[]{}|;:,.<>?';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

// Converts Windows-1252, as older Windows editors save it, to UTF-8. Done by hand, as PHP's iconv
// and mbstring are optional.
function windows1252ToUtf8($text) {
    // Bytes 80-9F. The rest have the same number in Unicode.
    static $special = [
        '€', "\u{81}", '‚', 'ƒ', '„', '…', '†', '‡', 'ˆ', '‰', 'Š', '‹', 'Œ', "\u{8D}", 'Ž', "\u{8F}",
        "\u{90}", '‘', '’', '“', '”', '•', '–', '—', '˜', '™', 'š', '›', 'œ', "\u{9D}", 'ž', 'Ÿ',
    ];
    return preg_replace_callback('/[\x80-\xFF]/', function ($match) use ($special) {
        $byte = ord($match[0]);
        return $byte < 0xA0 ? $special[$byte - 0x80] : chr(0xC0 | $byte >> 6) . chr(0x80 | $byte & 0x3F);
    }, $text);
}

function loadLeakedPasswords() {
    $file = __DIR__ . '/leaked_passwords.txt';
    if (!is_readable($file)) {
        return [];
    }
    // json_encode() rejects the whole list if one line isn't UTF-8.
    $lines = array_map(function ($line) {
        return trim(preg_match('//u', $line) ? $line : windows1252ToUtf8($line));
    }, file($file));
    return array_values(array_unique(array_filter($lines, 'strlen')));
}

// The slider's limits only apply in the browser, so enforce them here too.
$length = max(MIN_LENGTH, min(MAX_LENGTH, (int) ($_POST['length'] ?? MIN_LENGTH)));
$password = isset($_POST['generate']) ? generatePassword($length) : null;

$leakedJson = json_encode(loadLeakedPasswords(), JSON_HEX_TAG | JSON_HEX_AMP) ?: '[]';

// Nothing on the page may make network requests or post to another site.
header("Content-Security-Policy: default-src 'none'; script-src 'self'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'");
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Generator &amp; Checker</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 20px; }
        input, button { margin: 10px; padding: 10px; }
        input[type="text"] { width: 100%; max-width: 40em; box-sizing: border-box; margin: 10px 0; font-family: monospace; }
        table { margin: 10px auto; border-collapse: collapse; text-align: left; }
        caption { font-weight: bold; padding: 6px; }
        th, td { padding: 6px 12px; border-top: 1px solid #ccc; }
        th { font-weight: normal; }
        ul { display: inline-block; text-align: left; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Password Generator &amp; Strength Checker</h1>

    <form method="post">
        <label for="length">Password Length:</label>
        <input type="range" id="length" name="length" min="<?= MIN_LENGTH ?>" max="<?= MAX_LENGTH ?>" value="<?= $length ?>">
        <output id="length-value" for="length"><?= $length ?></output>
        <br>
        <button type="submit" name="generate">Generate Password</button>
    </form>

    <?php if ($password !== null): ?>
        <p><label><strong>Generated Password:</strong> <input type="text" value="<?= htmlspecialchars($password) ?>" readonly></label></p>
    <?php endif; ?>

    <!-- Deliberately not in a form and without a name, so the password can't be submitted. -->
    <p>
        <label for="password">Check Password Strength:</label>
        <input type="text" id="password" autocomplete="off" autocapitalize="off" spellcheck="false" disabled>
        <br>
        <small>Checked in your browser. The password is never sent to the server.</small>
    </p>
    <noscript><p>The strength check needs JavaScript.</p></noscript>
    <div id="result" aria-live="polite"></div>

    <script type="application/json" id="leaked-passwords"><?= $leakedJson ?></script>
    <script src="vendor/zxcvbn-ts/core.js" defer></script>
    <script src="vendor/zxcvbn-ts/language-common.js" defer></script>
    <script src="vendor/zxcvbn-ts/dictionaries.js" defer></script>
    <script src="checker.js" defer></script>
</body>
</html>
