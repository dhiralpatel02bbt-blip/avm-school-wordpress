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
define( 'DB_NAME', 'avm-school' );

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
define( 'AUTH_KEY',         'PIWMy9~8~!nAtNxw0N!8@p4lA:+-XthzH]6/^P#Hj:t}-i$CN,_I`2G}|2k_XB=2' );
define( 'SECURE_AUTH_KEY',  '(Sf~pXN~<=YcnbKof-7G:wc7.}!l-BV |G}PCh<tW&m``%#~@9xv%3rYpv ]Imox' );
define( 'LOGGED_IN_KEY',    ']4)_Ss]*$]7OXBlw@AocyeVNeRf.~,HIne o8MG%h#l20i8h?Q15nw(o~aG[MO =' );
define( 'NONCE_KEY',        'I b8?*&E1<v$o[G=IKRQylB$z>^Y{`IglIl9XX[q-QfM7z6j:gG`r_J?IPhhBX6B' );
define( 'AUTH_SALT',        '+*!P{P!somYX14B>,afW4&8,LTR.Gkekw7sMkk}pp}OaM+|ZZX>pFC,PN.7}0xMW' );
define( 'SECURE_AUTH_SALT', 'bk@/ZT7i;dt4b9N9U.e`xRSGy#ic9GXP?]z@f:H#>0LCO5jL6.mI0NKgvHu:?ba%' );
define( 'LOGGED_IN_SALT',   '0!^K6N_q5++CV5W8IL:8w= MHaN#EB%%]-`t;w0E=NEQfBHHdW_f&H)T-)PPg kO' );
define( 'NONCE_SALT',       'Rxuy>ypSUe@,au6#O v%;aQ<)5`8Q>!4R$XaZ}n1FhH49vXer)Qm8OYaAk4j$a<!' );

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
