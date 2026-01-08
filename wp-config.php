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
define( 'DB_NAME', 'live_7OZA8' );

/** Database username */
define( 'DB_USER', 'live_user_7OZA8' );

/** Database password */
define( 'DB_PASSWORD', 'FLeb8TTXjJX4IcoDjXzDuM6xAMeQsTrmdy' );

/** Database hostname */
define( 'DB_HOST', 'mysql.10web.site' );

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
define( 'AUTH_KEY',          'qV,%F7F97+*#1Umzmojqt#h[t6@1cjP/osJQ`#%3TneR7@B~LXM%r>j@;9h9;6zB' );
define( 'SECURE_AUTH_KEY',   ':%1nqB(.!]T863_1#)?Y[8hcp]nXD.SvYIpAjCAOeI48~3S~2}jRI{(KhbQ#F_0#' );
define( 'LOGGED_IN_KEY',     'yXX3[FaKjs&B#=!:dV#B~u(Y<}K,vAkqK>Q9%$S LS9QD+v-bHs7XXc*l-5<E/-?' );
define( 'NONCE_KEY',         '_;Ax#x7;@leo?!zB&U6R+pd&JCpXJD!j? d-*&fX2jNaitmjrru$7H[>v%, o?y+' );
define( 'AUTH_SALT',         'P|+To _v<>BT~PZK!pviZaN<ZNE+rn<;}fWUuo=IE-oKtL)>ba$ F%(YC=iH0@u&' );
define( 'SECURE_AUTH_SALT',  '={u[~?6o$vefm|M,0^~V!)ZF7f==ZwFGpPgup@[.npC hI*U`6bC.,q!vMmA:pi2' );
define( 'LOGGED_IN_SALT',    '01x!GD[Uo__m4/!shJTOSQ6}uKW{R)MslmUfTkNG_P)_B=Qic6JZzdGXM|S>5/3-' );
define( 'NONCE_SALT',        'YCdLs1E&Y2<Dw;`t77vDZ!t2.ai+m2V+=]>Bxtn6p^+cNvhK1!RX#G=8b8_BQjQa' );
define( 'WP_CACHE_KEY_SALT', 'bS?ihciUE9f6Sja9djKZbMo*x}Zv&tKj$MMF_gIsuww0yqDR17l? {PxF-&kD=)$' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



define( 'WP_MEMORY_LIMIT', '256M' );
define( 'WP_REDIS_HOST', '10.44.10.10' );
define( 'WP_REDIS_PREFIX', 'TENWEBLXC-1080640-object-cache-' );
define( 'WP_REDIS_PASSWORD', ["redis_user_1080640","CqIWVhsHPCRbyGbWZylAHnqbZ5rv7KqHhc"] );
define( 'WP_REDIS_MAXTTL', '360' );
define( 'WP_REDIS_IGNORED_GROUPS', ["comment","counts","plugins","wc_session_id"] );
define( 'WP_REDIS_GLOBAL_GROUPS', ["users","userlogins","useremail","userslugs","usermeta","user_meta","site-transient","site-options","site-lookup","site-details","blog-lookup","blog-details","blog-id-cache","rss","global-posts","global-cache-test"] );
define( 'WP_REDIS_TIMEOUT', '5' );
define( 'WP_REDIS_READ_TIMEOUT', '5' );
define( 'TENWEB_OBJECT_CACHE', '1' );
define( 'TENWEB_CACHE', '1' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
