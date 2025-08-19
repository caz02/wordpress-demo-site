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
define( 'DB_NAME', 'wp_portfolio' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', 'root' ); // or '' if using XAMPP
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
define('AUTH_KEY',         'Pz%??b2H3ZCI:$Kkx:z+tF0SWS{4 F6Znl,+>3`]vgW:(|E17(uwIXWI2JWjNn5|');
define('SECURE_AUTH_KEY',  '.J/]~[4p DQ(M:ki{Z_blWEt %:0G6p#l0h$09Tl7_0[[_*k^-fh+]8_#H6Fk9f#');
define('LOGGED_IN_KEY',    'Q|c8_M7x><GGdK9N8[8pR:yg;iq$r:Q@:#95wxvQI@7O.:)1VeZ8.)D:#8L|[rQf');
define('NONCE_KEY',        'eVB`--UOvtK/CIerdX{9&H1l[9hw|2#/aBv8p;k 5+Fh,u+i+[/ul8`%GX}f-l+.');
define('AUTH_SALT',        'UGLHvEX05EM/#T4l6OJ<p-E{dI`pN=O+}jWt1u$y{!`D3;6o}1O#2!vFQMQ~uo, ');
define('SECURE_AUTH_SALT', 'd_i}X|{h4U!Wk$31AJy+| J$.cfkQO{vudA!~wbE6aNBZVU:yuB=b8~!L+J}n^wg');
define('LOGGED_IN_SALT',   '*8_Le|~-auY*&-S?5M,&iz.:I_dYYwwGI(1Rl05kJ+F3!:H.AGHu[aO#a414orRP');
define('NONCE_SALT',       'iDL>w+G/.S%v(ZU9CG NP%=UQE8ni)M>qhNu=EI#*rC_-c)Z4LN+%HTRhU9biUV,');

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
