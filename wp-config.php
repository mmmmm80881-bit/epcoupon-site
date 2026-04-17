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
define( 'DB_NAME', 'u104002446_9Cnwj' );

/** Database username */
define( 'DB_USER', 'u104002446_llXGi' );

/** Database password */
define( 'DB_PASSWORD', 'fav1zqgTor' );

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
define( 'AUTH_KEY',          'LD-6U4-LTZuYf/a-Ub8$SEn[,YgD5KRu5n#A((. iZ*&@dFdDjo+VD{o}MYT-xKx' );
define( 'SECURE_AUTH_KEY',   'd&%5a63[](pW9$^46{!qKGal&ICr,R_r;CmW<~feTvhd7mJ=F$9+A5{KUY[e8WGq' );
define( 'LOGGED_IN_KEY',     '`oOFcwh68n/]X4o8!N}mR_n<K!D%-1?CGNI[Ir>[nSa&*Jgy0:dT3Mx?s3B0Ct/,' );
define( 'NONCE_KEY',         'byTIWP_Xt{GU-~%X{w;AuY5fWy44DN:Vg3mTQ)VTc7;**UD7d0H:W61H(Wf6XKa?' );
define( 'AUTH_SALT',         '4},y[AbdiiLkTvdIRum9jP01q2F>;FSn=DW/.iBh|5Zn<hp(9 {fTeOn33ik*T1z' );
define( 'SECURE_AUTH_SALT',  'X<S1MM)2ybTnm(?Hw.-4%<Aus^tkL87%SMpw.]!JbWAbUN8xLObb;q*W[J >QqEU' );
define( 'LOGGED_IN_SALT',    'PUj2kC3|(4Q)|IBrL%^&7t1$#YC;#z?&aEo57)r`oR=Rirx.@A:S}iFCF?)`Nk:>' );
define( 'NONCE_SALT',        '2)q`wwD /_|`D{W7@NeQ]Q?~}^%5]9ca6pUKJY420ovcZ{%f7Ce}KmUm91q5_tpx' );
define( 'WP_CACHE_KEY_SALT', '(*nUw7~Zg$idup]2} t4O#fPaMNBxX H4W}v!#%pK* d($??>>T}Q;-{_1b3HS/x' );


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
define( 'COOKIEHASH', 'fb9fbf481465a8ef1cc057ca8af7db57' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
