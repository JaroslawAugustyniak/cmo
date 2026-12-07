<?php
define('WP_CACHE', true); // WP-Optimize Cache
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */
// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'cmo' );
/** Database username */
define( 'DB_USER', 'wp' );
/** Database password */
define( 'DB_PASSWORD', 'wp' );
/** Database hostname */
define( 'DB_HOST', 'mysql:3309' );
/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );
/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );


/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '6l!Q) v8rQl~9-~S!>%09|*IKY`P2!V(}V2Tug^cAet1>awk60R.G#w:O5)qP`X}' );
define( 'SECURE_AUTH_KEY',  '/&P?~NC<=QT<Vb%g)2e+vQrC1Ps]BVRGg#rbSmsY:w`A;97=J92}yC0Bv%7)w)(:' );
define( 'LOGGED_IN_KEY',    'l0w^{p+KL{CR2(5Xa9:Q+[tF]TvOl3^%o8< %_|UfU}[<WbN?W?IKMw/`|1H#jYQ' );
define( 'NONCE_KEY',        'eDXfv44P$pM4q(hzbR+afy*SF8d99BzIm*}Ai=>4DPOPTYHGxQUDFf#YNTX%fume' );
define( 'AUTH_SALT',        'SU0CaA{Ep9jg]bDR1_>YBPr*;N,o;Cu*tWi/jK51SgL,n)TwwOTq<DKbku#0bI4F' );
define( 'SECURE_AUTH_SALT', 'vu)tB8=pCEf=9u)|Yh&?qFRku^7`_WB)d=&T:nJ?e9upUD-e`TVQwVVibk&fh;:D' );
define( 'LOGGED_IN_SALT',   'DsLw5H~pzE@_<*m?;a;a02=<Q}V` C(2*QP.bJ~`-e*jceag?(=_vrNEt.v^vFz}' );
define( 'NONCE_SALT',       'c`xVETTiR/s_|hJ[jxNhkuWm!PJ)z|Nv;W?IWe?h<=0*-rMyH>&,UQIyu iz%Fk2' );
/**#@-*/
/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'cmo_';
/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );
/* Add any custom values between this line and the "stop editing" line. */
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';