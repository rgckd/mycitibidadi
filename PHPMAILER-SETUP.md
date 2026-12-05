# Contact Form Email Setup

The contact form (`contact.php`) sends mail through **Gmail SMTP** using
[PHPMailer](https://github.com/PHPMailer/PHPMailer) 6.9.3, vendored in
`includes/PHPMailer/` (LGPL-2.1, see `includes/PHPMailer/LICENSE`).

- **From:** `MyCiti Website <myciti.bidadi@gmail.com>`
- **To:** `mycitilayout@gmail.com` (`RECIPIENT_EMAIL` in `contact.php`)
- **Reply-To:** the visitor's email, so replying in Gmail goes straight to them

PHP `mail()` is not used: `mycitibidadi.com` has no SPF/DKIM records, so Gmail
silently rejected those messages.

## 1. Gmail App Password

1. Sign in to Google as **myciti.bidadi@gmail.com**.
2. Turn on 2-Step Verification: https://myaccount.google.com/security
3. Create an App Password named `MyCiti Website`: https://myaccount.google.com/apppasswords
4. Copy the 16-character password and remove the spaces.

Changing the Google account password revokes App Passwords; create a new one
and update `mail-config.php` if that happens.

## 2. mail-config.php on the server

Create it in hPanel File Manager one level **above** `public_html`, so it is
not web-accessible:

```
/home/uXXXXXXXXX/domains/mycitibidadi.com/
├── mail-config.php      <- here
└── public_html/
    └── contact.php      (loads __DIR__ . '/../mail-config.php')
```

```php
<?php
define('SMTP_USERNAME', 'myciti.bidadi@gmail.com');
define('SMTP_PASSWORD', 'abcdefghijklmnop'); // App Password, no spaces
```

Never commit this file (it is in `.gitignore`).
`https://mycitibidadi.com/mail-config.php` must return 404.

## 3. Testing / troubleshooting

Submit the form on `/association.php`. The message should arrive at
`mycitilayout@gmail.com` and appear in the Sent folder of `myciti.bidadi@gmail.com`.

If the visitor sees the "Email service is temporarily unavailable" error,
check hPanel -> Advanced -> Error Logs for a `Contact form:` line:

| Log message | Fix |
|---|---|
| `mail-config.php not found` | File is missing or in the wrong folder (see step 2) |
| `SMTP Error: Could not authenticate` | Wrong/revoked App Password, or 2-Step Verification off |
| `SMTP connect() failed` / timeout | Host blocking port 587: switch `contact.php` to port 465 with `ENCRYPTION_SMTPS` |
