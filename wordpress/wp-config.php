<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

define( 'DB_CHARSET', 'utf8mb4' );

define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'UCo(FQ3%vG?^yRS)L6s|G*~[+_RkLlQU7+|,xhH16+Pf^]QZ4*r^j- X-7;|ay}s');
define('SECURE_AUTH_KEY',  ')`l7WC|6YW%D38N-:+7jYZ?)!aG~Ew7^|8;pe_,&--t9;+KE$LY1qitoOwI(`(`O');
define('LOGGED_IN_KEY',    'K%s&+G`KQ}EYjZM}GR-#$/ncFAeVT%-K -kasC^NL%oG>qhoFfd+_E|J^ry&k]Y>');
define('NONCE_KEY',        '}=3FdI~cJ<$_iN!#x5}]7|bYi4gx+ |YlV}zfOy[%MsBb_%A{+z#T<!Q}**XFoH1');
define('AUTH_SALT',        '+HN n{,r39;a9l/cBaHKc;6s+uc?-Do`G&]x{|LTM{GePx=+sk[L[As%C;WJ6Xm(');
define('SECURE_AUTH_SALT', '5C.WJt(@=w@Twk)|@f*2?q5= hYV_-r&yq<!~TOj4.j18X+ Wx_^Pig<j,.j4s ~');
define('LOGGED_IN_SALT',   '|pExAUuA mrq.GB<~yB4rsK]+*nT^ymxxR_3v==hg-L]gvb,]hmE+KBZ-1e[S1cb');
define('NONCE_SALT',       '}~(Nf[xdIznn7)|zN~NwHbHD|53A|e-Jjq7HA//8ntHx6iF8*50:UHf*YpP?$3sw');

/**#@-*/

table_prefix = 'wp_';

define( 'WP_DEBUG', false );

define( 'DB_FILE', '.ht.sqlite' );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
