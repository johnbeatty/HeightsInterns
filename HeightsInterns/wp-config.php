<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true); // Added by W3 Total Cache

/**
 * The base configurations of the WordPress.
 *
 * This file has the following configurations: MySQL settings, Table Prefix,
 * Secret Keys, WordPress Language, and ABSPATH. You can find more information
 * by visiting {@link http://codex.wordpress.org/Editing_wp-config.php Editing
 * wp-config.php} Codex page. You can get the MySQL settings from your web host.
 *
 * This file is used by the wp-config.php creation script during the
 * installation. You don't have to use the web site, you can just copy this file
 * to "wp-config.php" and fill in the values.
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'heightt3_heights');

/** MySQL database username */
define('DB_USER', 'heightt3_heights');

/** MySQL database password */
define('DB_PASSWORD', '#Crescite1969');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         ';UF3(=oz0,)+~v_e`t </q| ^-#2u);%,-UT-3OnN->~p|3+R}AVGMfHyt;o]:+{');
define('SECURE_AUTH_KEY',  '1J.g<u @8JXC|j+|4B>5[4#T(afG,oHFGiO<{b||YT(Mwp@gcx|mtzfw79%U:kXs');
define('LOGGED_IN_KEY',    ':%5~$*+%)o(%gp61.CuxJ6lxgMlg!_(0c([{LCj4.}^?8t<Oy?Bm~5[)^78E5D#M');
define('NONCE_KEY',        'y~vdPdV}CFQmo6D$a g-7ZvisBeCuNeAl8naaMh|Up9m$52?-e+mZp(.(dDG7S+W');
define('AUTH_SALT',        'L-1PL#)-0+5$zCh@DWK>B>Epp5|6H{&#:[r|sab49]1X<&osft${o>vo7YLT5suo');
define('SECURE_AUTH_SALT', '5$3l=IN-4Cfe|MH-0H{}/EYU7tDd@ir~.s+CQFt ;3*}x5ypKMyf,W*7DJuzdFcA');
define('LOGGED_IN_SALT',   'u3UvB#g>?-V]Va[9=]C#_*KC:LHqc4]qouu.szU7V<a3^~2>t=`| ;lz6)z_Mbul');
define('NONCE_SALT',       'V/5G!]V=GERC^z^L5{Vx~1Y9a&})}|:o5j&;GJ|:8kS(ly&~{D+Cpw;[u6j/DAGr');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each a unique
 * prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_jkjahs';

/**
 * WordPress Localized Language, defaults to English.
 *
 * Change this to localize WordPress. A corresponding MO file for the chosen
 * language must be installed to wp-content/languages. For example, install
 * de_DE.mo to wp-content/languages and set WPLANG to 'de_DE' to enable German
 * language support.
 */
define('WPLANG', '');

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 */
define('WP_DEBUG', false);

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
