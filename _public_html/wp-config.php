<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'u157495512_trm0C' );

/** Database username */
define( 'DB_USER', 'u157495512_ueuBB' );

/** Database password */
define( 'DB_PASSWORD', '6ivYmOyY8Z' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'br0bn-AU#FK_bi|hgGf%_3519iv|/niG/JSf@Zhx,S0P(624<I4nucZap`wi^s^A' );
define( 'SECURE_AUTH_KEY',   '_Pox=Yz|-Rx,Hy]U:V+7>Gl%mVTv!LWb^oX:c`W3fY-Mv*.8=g95=MGn0(./7Z M' );
define( 'LOGGED_IN_KEY',     '9~uDveHd8oayN_~p6!9?vk[6L#9!m724[ef9:a!h[Q`f]x5DD<Q>%!1=B]Ae9t&*' );
define( 'NONCE_KEY',         'f,m3uAEXZpO!-^Ey^ 2L-[{lU+%-waYBaAxHYZS-|Al=Qs]o*yg]$QD[,VeLP,G(' );
define( 'AUTH_SALT',         ']@|.F!&sAiM$^[0~* 5<iPiL4#Bwb_;DFc&?$3D&s]iTM)lBm%.2f=?u<qs`F3t*' );
define( 'SECURE_AUTH_SALT',  'J{8OuczSG^9)8TOH,Jn-R~@$:c>^4r@: eDZ!L%a@g`)Xm<D*9V0vOS#ZS(13 rC' );
define( 'LOGGED_IN_SALT',    ':jf/I+t(SJ)mdVfe}4L>7|]?fE;k .Fef7pL<O]P7y!yUXtjJ>==Y@2@.H5`gl:$' );
define( 'NONCE_SALT',        'Jd=[dV{=oCNxETc6DA!Q4B/3w_N-b%?tNoTkz=# Spgav/%$}ptK^HdB-(D|8kdv' );
define( 'WP_CACHE_KEY_SALT', '=#qK %4-(Ldi_sM%7quIfc:K<Ti$YqD2bRGt,gTp5Rs4snn7sRAND26}D)>|8M,a' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '22a377fe3892173fdcaaad3b56a3f7c9' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
