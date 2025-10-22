<?php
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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'uV2y(0&:Z4BVZ1A${-Ty1Ik{btsD=9Kk;mr<%v,l#/;[[R8LyJ2A16[Cil=T>PAf' );
define( 'SECURE_AUTH_KEY',   'V3jF5EgNd/5x!O>-=DXA:Z/|VUK/0D4sK5FW]@);,Otl9J2gt>A9XECFE2`Z5.lP' );
define( 'LOGGED_IN_KEY',     'i@DL[*Bk2<C.[`g8b[*^L4K}gmJt];l3$6mGNgSf5x G)-x<<zDZT^dPLQDi2FGR' );
define( 'NONCE_KEY',         'm~-o*W6hj(sj:60v2zt,TNh9`E4 3Yu9^f`Cmt6e #}Avp2TqIt3y:fNUfqp2p1`' );
define( 'AUTH_SALT',         'lz.[-TDUYx.p4hCNR5in-yKZJl l0e?4EaYAQj.xX>Sm6@cJwlp[Ikk@&57mgI_3' );
define( 'SECURE_AUTH_SALT',  '-F*^NRZ)nt?76hg-*Uh[L!v~CXxi},_Bcw;d&Em^q?Lu_pTGJAHM{{KPq6F&x{2c' );
define( 'LOGGED_IN_SALT',    'k?oc5O]Yn9fN68;dce_TsJ|+]KM7dxBaGXh!uE3o=3o> Z[JV[`pD2NP~D&o+-1`' );
define( 'NONCE_SALT',        '5zGsHn=8)pXMP:1#EMM,:|qq%g79b&E#A-|TfF:HaPw8Z+c?GMn)!R0V;Q%|.Y:D' );
define( 'WP_CACHE_KEY_SALT', '_|wIJqXT&VaP&hsu370F_F=48hWs9$;$ Nv1FU)6[hfiI7~ &:J1 zz@]t|HFCH3' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
