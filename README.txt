SETUP (PHP 8+, MySQL/MariaDB, Apache)
1. Copy this folder to htdocs (XAMPP) or public_html.
2. Create a database named "bentech"; set the login in config.php.
3. Open install.php, create the admin account, then DELETE install.php.
4. Sign in at admin.php. Fill in Site settings, then add projects.
5. Make sure uploads/ is writable.

Installing as an app needs HTTPS (localhost also works).
Before going live at scale, replace the Tailwind CDN script with a compiled CSS file.

PAYMENTS (Paystack; needs the PHP curl extension)
1. Already installed? Upload install.php again, open it once (it adds the orders table), then delete it.
2. Create a Paystack account. Put your test secret key and site address in paystack.php.
3. In Paystack Settings > API Keys & Webhooks, set the webhook URL to https://YOUR-SITE/webhook.php
4. Make a test payment, check it shows "paid" in admin, then switch to the live key.
Each checkout is a single charge. Monthly, yearly and installment plans do not renew automatically.
