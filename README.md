# WP PHPMailer `stream_select()` Fix

[![WordPress](https://img.shields.io/badge/WordPress-5.5%2B-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4.svg)](https://php.net/)
[![License: GPL v2](https://img.shields.io/badge/License-GPL_v2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

A lightweight WordPress plugin (and Must-Use plugin) that resolves the `Call to undefined function PHPMailer\PHPMailer\stream_select()` fatal error on shared hosting environments where `stream_select()` is disabled via `disable_functions` in `php.ini`.

*(Türkçe açıklama aşağıdadır)*

---

## The Problem

Many shared hosting providers disable the `stream_select()` PHP function for security reasons. When WordPress tries to send emails via SMTP (using WP Mail SMTP, Contact Form 7, WPForms, WooCommerce, etc.), PHPMailer crashes with:

```text
Fatal error: Uncaught Error: Call to undefined function PHPMailer\PHPMailer\stream_select() in .../wp-includes/PHPMailer/SMTP.php
