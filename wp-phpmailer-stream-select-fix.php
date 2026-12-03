<?php
/**
 * Plugin Name:       WP PHPMailer stream_select() Fix
 * Plugin URI:        https://github.com/eenginkkeskin/wp-phpmailer-stream-select-fix
 * Description:       Paylaşımlı hosting sunucularında disable_functions ile kapatılan stream_select() fonksiyonu nedeniyle oluşan PHPMailer SMTP Fatal Error hatasını çözer.
 * Version:           1.0.0
 * Requires at least: 5.5
 * Requires PHP:      7.4
 * Author:            Engin Keskin
 * Author URI:        https://github.com/eenginkkeskin
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-phpmailer-stream-select-fix
 */

namespace PHPMailer\PHPMailer;

// Doğrudan erişimi engelle
if ( ! \defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! \function_exists( __NAMESPACE__ . '\stream_select' ) && ! \function_exists( '\stream_select' ) ) {
	/**
	 * PHPMailer\PHPMailer isim alanı altında stream_select() polyfill tanımı.
	 *
	 * @param array|null $read         Okuma için izlenecek akış dizisi.
	 * @param array|null $write        Yazma için izlenecek akış dizisi.
	 * @param array|null $except       İstisna için izlenecek akış dizisi.
	 * @param int|null   $seconds      Zaman aşımı (saniye).
	 * @param int|null   $microseconds Zaman aşımı (mikrosaniye).
	 * @return int|false
	 */
	function stream_select( &$read, &$write, &$except, $seconds,$microseconds = null ) {
		if ( empty( $read ) \vert{}\vert{} ! \is_array($read ) ) {
			return 0;
		}

		return \count( $read );
	}
}
