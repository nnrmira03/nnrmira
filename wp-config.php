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
define( 'DB_NAME', 'nurulnuramirah' );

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
define( 'AUTH_KEY',         '<PR$cxlJl>!`n$lQ]HS9276)cG2Sjs@4.ovxpAtUt;juqX*Vp%qPq_iLyQNh*B&v' );
define( 'SECURE_AUTH_KEY',  'r(BNtVt/>F {^#B@}q!MkBJH)FtV+;tgmPniH_=-ZJKjEIu(U#@6J3#_j)Z<~?6P' );
define( 'LOGGED_IN_KEY',    '^)l}fp0zb:CyXHb&6uIjOd;6.RkbV=xgzfMkK;H,JsTM?yy4apHBBAg*kV`3l.Dc' );
define( 'NONCE_KEY',        '*6[,.VF`$h:E|@c?T3cD`zifwW6>HfFJQ$msUumkD FxBg)0;XNygARUKD+00WEr' );
define( 'AUTH_SALT',        '4l2dRCxK`V^mK{ZVjPI7[|@6$~nF>VZTh3>#jbs^DpJ/KU G>rl1]Z#Rptad#kOm' );
define( 'SECURE_AUTH_SALT', 't}5vC9kU46{y[$.oi2[&Kb93-C6f/U*,i2mgK[22=e$^.|OfYBT?&ObKl=)rT1x7' );
define( 'LOGGED_IN_SALT',   'E@ip??h4HB/w6@7[1pm(_v.LCQ^M;TQX[tc@(^35(:$/#kn/=|ma7~;|Tj4/2+}i' );
define( 'NONCE_SALT',       'cP1Wh;+{Gp^m<`<+qwh&,p+HSYYgaO@_ec:7k?J/>`Cnwi-_(umz%@>uLq_<[1FE' );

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
