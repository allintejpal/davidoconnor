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
define( 'DB_NAME', 'davidoconnor_david' );

/** Database username */
define( 'DB_USER', 'davidoconnor_david' );

/** Database password */
define( 'DB_PASSWORD', '7%PRMagAx]g[}0q;' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('DISABLE_WP_CRON', true);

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
define( 'AUTH_KEY',         'UPS#:0y]$H&U;{Bc$n+)oA;uP+U</xdM:]!GMOb8+4Eyf.aoFH~x=mK`<q1g<v$z' );
define( 'SECURE_AUTH_KEY',  'j6rG>.,:p25/5|bEY7] nH[tz.H 22A;*$.K-N%Cuq|>`[.;-ZxJL`t9`07?g,]>' );
define( 'LOGGED_IN_KEY',    'KP%NGpX_Hj& TFS`H]EO NH6=Rok7H^)1,*zR58ZCl67:&9@CxX6526S+*t.FvIb' );
define( 'NONCE_KEY',        '#tqj{zv^viofQY@_F6[B`#IErj VpW,i~k] Jfkj:^qIO2tBm+6x-7KLEM,2bQer' );
define( 'AUTH_SALT',        'Fef=JnVBi6BZfdiW[|)3RAy6]Ph80OwJEM.NI(AI3;(F(}h3[tAij(OPeQ6F%ae?' );
define( 'SECURE_AUTH_SALT', 'aCNe|rHTH6[hF9S$1iOnp/L|2h(fUnx~TYnO8fYE<SgrBu>PWNa(I59_5NnD*3.?' );
define( 'LOGGED_IN_SALT',   'D$EF{bDj5M(FZ%g_X>C1<[E*}R)YBy<Xb Rx*U=Of,2J[[w)i&-O^tL{PVxc=_}u' );
define( 'NONCE_SALT',       'mnF^6]op@<&zm$$7zKHo&_ChKL<V^p*8s$h=by>Qv8L=&yN[@l-$L:>U/ [D95~R' );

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