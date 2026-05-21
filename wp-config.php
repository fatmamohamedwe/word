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
define( 'DB_NAME', 'noor' );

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
define( 'AUTH_KEY',         '@y!+r6Vf glw2Ke>r8]vcz+X[nl0gG]g Ic]Hw%EH&_Rz:hK~v%5b+%V.GtR`Y6;' );
define( 'SECURE_AUTH_KEY',  '8.K-jQn/*3K6ia`<eW+N}?1(e$+?q6Z#PmQo$hpUa,&tt~wMo,?IJCmea:-`ETnP' );
define( 'LOGGED_IN_KEY',    'W77FF[iiTteM!T3WF,U4ulC5BiB0<3I.c$YUxFP^Doju`oM$*=$8{<!f!_]aJ3?~' );
define( 'NONCE_KEY',        '<k&!80jcmyzB>bubdu#0bEo#`i9,i;}L=jNEvru9?[ X:](natwy@FXoLDz0)Oc[' );
define( 'AUTH_SALT',        '~1+zuNi;:(QQs/(|Ri=&F{Hn*N2m[}%`pq QM`4w79xXi*2a(d$HZ<{=!.veu<tL' );
define( 'SECURE_AUTH_SALT', 'J6vy(dT)+8>9H=hy=l`z{gONM}[@]Ga+] dW[.k=@xO/~UoKsX{;k:97f-cWKjpS' );
define( 'LOGGED_IN_SALT',   'AK3bP[^f|vB$lUtwraVJNr*n2&y6GaInJL&Pxw]OWrF12cZ/j?~028zJAj<FX#a=' );
define( 'NONCE_SALT',       'c}tkOCWb!,/m!<Y!^q2XotDoiG?Nd_Te<kKAS{?YLm-9[hC|5UlYf3e>(ZR(j>ct' );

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
