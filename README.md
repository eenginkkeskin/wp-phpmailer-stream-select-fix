# WP PHPMailer `stream_select()` Fix

[![WordPress](https://img.shields.io/badge/WordPress-5.5%2B-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4.svg)](https://php.net/)
[![License: GPL v2](https://img.shields.io/badge/License-GPL_v2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

A lightweight WordPress plugin (and Must-Use plugin) that resolves the `Call to undefined function PHPMailer\PHPMailer\stream_select()` fatal error on shared hosting environments where `stream_select()` is disabled via `disable_functions` in `php.ini`.

---

## The Problem

Many shared hosting providers disable the `stream_select()` PHP function for security reasons. When WordPress tries to send emails via SMTP (using WP Mail SMTP, Contact Form 7, WPForms, WooCommerce, etc.), PHPMailer crashes with:

```text
Fatal error: Uncaught Error: Call to undefined function PHPMailer\PHPMailer\stream_select() in .../wp-includes/PHPMailer/SMTP.php
```

---

## How It Works

Instead of modifying WordPress core files (which get overwritten on updates), this plugin defines a safe `stream_select()` fallback strictly inside the `PHPMailer\PHPMailer` namespace. This allows SMTP socket read loops to proceed normally without altering the global PHP namespace.

---

## Installation

### Option 1: Must-Use Plugin (Recommended)

1. Download `wp-phpmailer-stream-select-fix.php`.
2. Upload it to your `/wp-content/mu-plugins/` directory (create the `mu-plugins` folder if it does not exist).
3. It will be activated automatically. You can verify it under **Plugins → Must-Use** in your WordPress admin panel.

### Option 2: Standard WordPress Plugin

1. Download this repository as a `.zip` file.
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**.
3. Upload the `.zip` file and click **Activate**.

---

## Notes & Best Practices

* **SMTP Reachability:** This polyfill bypasses socket stream timeout polling. Make sure your SMTP host and ports (`587` or `465`) are reachable from your server to avoid slow HTTP timeouts on form submissions.
* **Microsoft 365 / Office 365 (`smtp.office365.com`):** Enable **Force From Email** in your SMTP plugin so the `From` header matches your authenticated SMTP username (`SendAsDenied` prevention).

---

## License

This project is licensed under the [GPL-2.0-or-later](LICENSE) License.
