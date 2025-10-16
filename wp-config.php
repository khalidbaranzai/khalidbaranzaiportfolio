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
define( 'AUTH_KEY',          'd2}e{|[Gx^(.Z7wPzO#qec<ua0{=9OZ6Vy]C_7f~]Ua!44;/SppdTd{{d1gcylQz' );
define( 'SECURE_AUTH_KEY',   'wDc2V!fNC-ugkeZmGw6qF`*IY;YwEP&~wC&74j/@8-L2A!v$wsJ-#hMLq?#}.*uA' );
define( 'LOGGED_IN_KEY',     'n6Kp;+qm:0*)fG&DLc_lu=A:/e6C[m:2:CYblshk@ %y;^;BcppE#C9IvlX8U+6{' );
define( 'NONCE_KEY',         '%Q{w*TCOM,*:60)HN&56q78#)J{UmTp%6pizJlVK .ALjHPth8^+OJ[[60_1/g24' );
define( 'AUTH_SALT',         '}F3IgSG8Fa91ZLw}cz=4?~~%]8b<7E-UxxT~v-Cy:f.[.S>NX_SCxXaqdUKcFzaW' );
define( 'SECURE_AUTH_SALT',  'r[Umd>dTxi*{c@@RC?!*iAWv*iTE>Fh$OGIdo9jU&3eLi,6lc65qIY3GNGE 3!<H' );
define( 'LOGGED_IN_SALT',    'DE%&LS*JL^j|xc)qd~`j_#Wgy[8zPYU!qt+j+2w[uX*MtvRrC#^{E0jnveXHGMx5' );
define( 'NONCE_SALT',        'w8}>5Kq,1{RV(:yZsO0CQTg?FTdr}2Y^H[Ex&@CejX?-3`sP3DUsn }]u|ROC@|9' );
define( 'WP_CACHE_KEY_SALT', 't`Kk_QhT e>H,a/&[76G KZZX#~.$9}J4YiQ^N*]@l(&c5Z~}8rP%R]80z9;IwgF' );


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
