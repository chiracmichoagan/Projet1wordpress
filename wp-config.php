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
define( 'DB_NAME', 'projet_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',         ')pOq8[:K$wppHb2M[gJP[)17Jj$rm[CVzXx$my[vu:w#yERIPg(tf1O6[3SMw7|5' );
define( 'SECURE_AUTH_KEY',  'oFS d&&s8XGb{2NOSUm`b4])/_%}!2Qz;DR`l).kJ]k6g)=v{S^$@=*w27N|TG@C' );
define( 'LOGGED_IN_KEY',    'EL`yIX7DK}}su_,k[:ZS)f1#TgpT<rdc1/mTz@eX|tUF~27=/2S81,ZdFa2g|}FU' );
define( 'NONCE_KEY',        'lI_M&-]B[#8,Xi0-WU6r[6BehP`fg+Dko}1!M5wDOI;>S_0a3#IIc[mws;}cg,y<' );
define( 'AUTH_SALT',        '1lS2%>_I-dJSSeHW-Gg51HJfV@E_.0WUMD-#6xdv<HHdjUpu@ug:>s6Q*u^JfbL)' );
define( 'SECURE_AUTH_SALT', 'gP0*c~Lc9*Fo4 VOZ*pdP[au,g5R7*}zdae<$}{wSY5jsA=&k1H!WM0v9!csNV(3' );
define( 'LOGGED_IN_SALT',   'i)]4IM`IcEP|2!U|/1`1R1vNYT4F0E4S8$`LtSO:|roCi=C(qkd:H;>-lhX{pHMG' );
define( 'NONCE_SALT',       'mVv!j-@h3}pY,%-DXeHc.aD}q:jGj>BW5wf>#Cj<8cEG%zJ7!F{ts TlcBS7Q0> ' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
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
