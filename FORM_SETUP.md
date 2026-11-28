# Project enquiry form deployment

The form posts to `/contact-submit.php`. It validates input, checks a session CSRF token and honeypot, limits attempts per session, and limits accepted attempts per IP using a short-lived HMAC key in the server temporary directory. It sends plain-text mail over authenticated SMTP with STARTTLS and verified TLS. No enquiry contents are written to disk by the application.

## Server configuration

Create a JSON file **outside the Apache document root and outside this Git repository**, readable only by the web server account. Set the `EASYTECHINFO_SMTP_CONFIG` environment variable to its absolute path in server configuration. Do not place the file, its contents, or credentials in `.htaccess` or this repository.

Example structure (replace the placeholders in the external file):

```json
{
  "host": "smtp.example.com",
  "port": 587,
  "username": "SMTP_ACCOUNT",
  "password": "SMTP_SECRET",
  "from_email": "AUTHORIZED_SENDER@example.com",
  "to_email": "sk963070@gmail.com",
  "rate_secret": "LONG_RANDOM_SERVER_ONLY_SECRET"
}
```

The receiving address is fixed to the mailbox confirmed for internal enquiries. The public email shown on the site and in mailto links is `info@easytechinfo.com`. The SMTP sender must be an address authorized by the mail provider. The SMTP service must support STARTTLS on port 587 and AUTH LOGIN. PHP needs the `openssl`, `session`, `json`, and `mbstring` extensions, all present in the local PHP installation.

Ensure the server can write to its temporary directory for rate limits and can reach the SMTP host on port 587. Use file permissions that restrict the external configuration to the web server account. Form responses are `503` while configuration is absent or SMTP delivery fails; the interface does not report success in those cases.

## Production verification before calling the form live

1. Confirm the public email mailto link opens `info@easytechinfo.com` and that this address receives a test message.
2. Configure SMTP outside the document root and send one real form enquiry. Confirm it arrives at `sk963070@gmail.com`, with the submitted address as Reply-To.
3. Confirm the success message and one consented `generate_lead` event after delivery. A failed send must show an error and must not emit `generate_lead`.
4. Check the consent banner before and after acceptance, and verify that localhost sends no GA4 traffic.
5. Check HTTPS and non-www behavior on the production web server, including static files and service-page trailing slashes.

No SMTP credentials or external send test were available during local development, so delivery is not yet verified.
