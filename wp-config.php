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
define( 'DB_NAME', 'shop' );

/** Database username */
define( 'DB_USER', 'Georgii' );

/** Database password */
define( 'DB_PASSWORD', '12345' );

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
define( 'AUTH_KEY',         '1!;=OE-}{$ZH4!HcAqj97o_J</L~$Lv7sn?W7LxJ#:A`jPzu$ZL|kLs]Q.RQ>p7%' );
define( 'SECURE_AUTH_KEY',  '}#@thRE-j<jW.t(4{HY)6p @Hqj)t&EO<:u6{ne2@{@+4L:B[;[{M?r..qeWQWYP' );
define( 'LOGGED_IN_KEY',    '/*DN@[V![~`po=VFX]v.Lb7H#dD 4BkaH8<)V1XsYtX0U[)kT[/KOBqy2+G~XyvJ' );
define( 'NONCE_KEY',        '`z(h.aP,hoqlWSJQP>fZ0B+$DCo?R&:3j#7nEr4?Wpzxx!-7Z}P+:5(FtXiy.yK7' );
define( 'AUTH_SALT',        'X[}}fCshaw4BJXPM$Y%Zuf?x];WX&h|`} j5hGiNL<Me.0YrEeNn77+tovjKfU1m' );
define( 'SECURE_AUTH_SALT', 'OsJ(6/x;69pJlx{7Ht2:V7zjR1f,oy[RRW2XWG}]ZFRA<dNR1M$ykNONPPf.vM(V' );
define( 'LOGGED_IN_SALT',   'iZIc$GUvM&PCDTEb1cyq), 17l=Xas8PO/T--*d]s0=N>% [;xyq?Q< wD,lK-?K' );
define( 'NONCE_SALT',       'jy?*|agPk=D=L^/F>uSJdRI 1r2G1_k52)`m +{x#De;Dt.dhL0w*+NOqvH3!RX ' );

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
