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
define( 'DB_NAME', 'practical_demo' );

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
define( 'AUTH_KEY',         '.>6Ud%$nwp5-6C=zEfuVFzC[G+of3X@Z%GbfQyop*uteN#p7Nrz=%w?AP7?.f(@8' );
define( 'SECURE_AUTH_KEY',  '4MfjIqO>7b@(/.y/*pNF6xlE-oT;qw/8xL)9A[VIa}~zqjG<F,nfB[ v7w@^Js|&' );
define( 'LOGGED_IN_KEY',    'D=m>S5(KxtM!Nb3c&2FkQ)HFR$l`;.&:_B!&59zoLh>)lz.fKgQH|2soO7{cmSrU' );
define( 'NONCE_KEY',        'LPQXi`?h?Ei3Ldf:/=1EPwl% hLppQ(UAF/f0iugwuU<kV0vfj7QN5pB8L$GcfiS' );
define( 'AUTH_SALT',        '+9nR^-/[nmD#G1m>3F!+wOvM&`,8Z#cF| 7GJ30iIc~7v_D0CN<s$>)p6du|2n;_' );
define( 'SECURE_AUTH_SALT', 'q7ZmA#|v0E5pfDNgOiscvH}`|mzgV)<<>^)T4nM#hp&?KHkfSYib{mjdtU/qqQUe' );
define( 'LOGGED_IN_SALT',   '4aG$1XNi)` ._2@~`~g{ 0ZzRjo;6QyQT|)3X]*/HrQHE`Dpbo+V.y u|q3XqZ,a' );
define( 'NONCE_SALT',       '_C0)kl6=r(+^pP5w.+YCH.>[$K~a~g~]2R`mz-gwgX^O0W%FM;Tmd_|Q5yMR8Lm9' );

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
