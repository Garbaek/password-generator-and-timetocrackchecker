# Password generator and time-to-crack checker

A small PHP page that makes strong random passwords and shows how long a password would take to crack. It knows Danish and English words, so `sommer2024` is rated as weak as it really is.

**[Try it on Skyen.live](https://skyen.live/adgangskode-generator)**, which runs an extended version with more generator options and a guide to brute force. The page is in Danish, with English in the menu.

## What it does

- **Generator:** random passwords of 32 to 64 characters, made on the server with PHP's `random_int()`.
- **Checker:** estimates the time to crack as you type, for four kinds of attack, from a login form with rate limiting to a leaked database with a fast hash. The rating follows the worst case.
- **Smart guessing:** recognizes common words and names, leaked passwords, dates, keyboard patterns and l33t speak.
- **Private:** the password you check never leaves the browser. Nothing is loaded from other servers, and the page's Content-Security-Policy blocks network requests.

## Install

You need a web server with PHP 7.0 or newer. No database, Composer or extra PHP extensions.

1. Download the files:

   ```bash
   git clone --depth 1 https://github.com/Garbaek/password-generator-and-timetocrackchecker.git
   ```

2. Upload these to the same folder on your site:

   - `password-generator.php`
   - `checker.js`
   - `leaked_passwords.txt`
   - `vendor/`

3. Open `password-generator.php` in a browser. Use HTTPS, because generated passwords are sent from the server to the browser.

To try it on your own computer first, run this in the folder and open <http://localhost:8000/password-generator.php>:

```bash
php -S localhost:8000
```

## Customize

- **Your own blocked passwords:** add them to `leaked_passwords.txt`, one per line.
- **Password length:** change `MIN_LENGTH` and `MAX_LENGTH` at the top of `password-generator.php`.
- **Word lists:** `tools/build-dictionaries.js` rebuilds them. You only need it to update or resize the lists.

## Good to know

The times are estimates, not a security audit. They come from [zxcvbn-ts](https://github.com/zxcvbn-ts/zxcvbn), and a password can be rated strong and still have been leaked somewhere.

## License

GPL-3.0, see [LICENSE](LICENSE). The bundled files in `vendor/zxcvbn-ts` have their own licenses, listed in [NOTICE.md](vendor/zxcvbn-ts/NOTICE.md).

Made by Garbæk IT, which also runs [Skyen.live](https://skyen.live). Issues and pull requests are welcome.
