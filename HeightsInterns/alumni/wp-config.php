<?php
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
define('DB_NAME', 'heightt3_alumni');

/** MySQL database username */
define('DB_USER', 'heightt3_tom');

/** MySQL database password */
define('DB_PASSWORD', 'Campion1');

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
define('AUTH_KEY',         '#uO*oY2NaU?[iiCU4qt0u$s-Efrq7(8@h,IqLLG6yZ%&+6$l+-xBB]R}&zNxQ%4U');
define('SECURE_AUTH_KEY',  'dS?JR :L|RQz*rCx9y7C3v|1gE-l>ohS-~Ya4}Ga$Z1r-zLeH=_&psd+nxIylCmG');
define('LOGGED_IN_KEY',    'HU_+;5B(arkW>@+QaY=yshJ/a& Lw~gXy|UbS]wYJ)D)n>U-HNPXIfu%X|dw?(z]');
define('NONCE_KEY',        '(rjV`d-`irVUQ6/YeLHG%ikan+c2~co4{aD!|<R-7glc?(Xy4x.=}!1H7=rw3JT+');
define('AUTH_SALT',        '.{>BFvuuVQG}*cxtziCbE%2>O?BiJ%9jau[Ix4}I_h2_j|k5Lr;(#vPc-bzBmj!3');
define('SECURE_AUTH_SALT', 'Ls[.(y6JW;F|OY*.~}dDJ:Z_9pR+rd|8+&j2xY?m_<Vi]nOOWD2<)Ov)|>!PA|eu');
define('LOGGED_IN_SALT',   'OFm*`&L~Wwhn*Jr@kH(QdZw|wB1CV|JIt9|*lSIY5Ltm1=<~Vt{dHVt+*I^_h_;-');
define('NONCE_SALT',       '9ayth>F. 6-jz+Y`ZK)cI.VUa:-i--Hf5}cT^/tc2+k]{)tb]T[u(f}5c-/;HQ.h');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each a unique
 * prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_alumni_';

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
