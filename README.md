Password Generator & Strength Checker
This is a PHP-based tool that allows users to generate random passwords of configurable lengths and check the strength of existing passwords. The check runs entirely in your browser, so the password you type is never sent to the server.

Features
Password Generator: Generate a secure random password with a user-defined length.
Password Strength Checker: See how long a password would take to crack, updated as you type.
Common Words Check: Recognizes common Danish and English words, names, leaked passwords, dates, keyboard patterns and l33t speak.
Crack Time Estimation: Shows the time for four kinds of attack, from a rate-limited login form to a leaked database with a fast hash. The rating follows the worst case.

Files Included
password-generator.php: The page and the password generator.
checker.js: The strength check.
leaked_passwords.txt: Extra leaked passwords to flag, one per line. Edit it freely.
vendor/zxcvbn-ts: The zxcvbn-ts strength estimator and its word lists. See NOTICE.md there for sources and licenses.
tools/build-dictionaries.js: Rebuilds the shortened word lists. Only needed when updating them.
danish.txt: A large list of Danish words. The page no longer uses it, so you don't need to deploy it.

How It Works
Generate Password:
Choose the desired password length between 32 and 64 characters.
Click "Generate Password" to create a random password.

Check Password Strength:
Enter a password in the "Check Password Strength" field.
The browser estimates how many guesses an attacker would need, and how long that takes.
Usage

Clone this repository to your local server or hosting environment.
Keep checker.js, leaked_passwords.txt and the vendor folder in the same directory as the PHP script.
Access the script in a web browser and interact with the password generator and checker.

Requirements
PHP 7.0+ (the script uses the random_int() function, which requires PHP 7 or later)

Web server (e.g., Apache, Nginx)
JavaScript enabled in the browser, for the strength check

Security Notes
The password strength checker is not intended for actual security audits. It is a simple tool for providing an estimate of password strength.

The generated password is made on the server, so serve the page over HTTPS.

License
This project is licensed under the MIT License. See the LICENSE file for details.

Contributions
Feel free to contribute to this project by opening issues or pull requests on the GitHub repository.
