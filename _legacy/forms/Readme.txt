This project includes a contact handler (`forms/contact.php`). It supports two modes:

- PHPMailer (recommended) — install dependencies with Composer to enable SMTP and more reliable delivery.
- PHP `mail()` (fallback) — used if PHPMailer is not available.

To enable PHPMailer (recommended):

1. From the project root, run:

```bash
composer install
```

2. Configure SMTP by setting environment variables on your host (recommended):

`SMTP_HOST`, `SMTP_USER`, `SMTP_PASS`, `SMTP_PORT`, and optionally `SMTP_SECURE` (tls/ssl).

If Composer is not available on your host, the contact form will attempt to use PHP's native `mail()` function as a fallback. For reliable delivery, use PHPMailer with SMTP.