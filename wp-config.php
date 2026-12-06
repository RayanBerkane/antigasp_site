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
define( 'AUTH_KEY',          '{H^gLt5%pjIQ1*K5{eo|t!2z7oHWZM:7095^vw;YwF5*3.F]aLjLVB^Hh>)IiDDX' );
define( 'SECURE_AUTH_KEY',   ';yv$[D?e[Ls+I>)?6LqAMIlXuPS#%:0=AUJNV]rj!aPT/}_=Aqm/.4c%+}gAb-9O' );
define( 'LOGGED_IN_KEY',     '7eAGa%u7GYU3nY5hJf3n!fa^^.h7I$;]z?K y;_KlL:` MoitY@YGh+)=s.^y,_Y' );
define( 'NONCE_KEY',         '}}HZN>0uR?`4wu3t*DaaWQ*B~,.?oR2/?;;}Xt<_L$uR.MW1-gMb?Me2Tyyae66-' );
define( 'AUTH_SALT',         'L___,`gbsu8*~XJ`aT;Uh9Mh=h4a7*wvG{Kx(N5L j2*NyaJZ8Jf:=h}%tYLr,79' );
define( 'SECURE_AUTH_SALT',  '}.NcqZ@KQwL>{5hVM.?fIsM?lLd`-!eo]W;PeHh3URB{4b$b)w)Qa.qQ_Y(myK1l' );
define( 'LOGGED_IN_SALT',    'z{`{N0L]gIr>sawD:Jq+^TV|[+d2=?}x04CEEKlaoW}SBOl]Yy9V+p{8Bij KbAu' );
define( 'NONCE_SALT',        'g{bAtKsN>cNEnE!|ndA@}Cl@GHO,tBs:r|e<k_5lxHu+6TuLP0he3.S=F#ePb@D~' );
define( 'WP_CACHE_KEY_SALT', 'i!;AeZ:s$$0dOR,l_4Z{dpOU~{6&;;*YUmmOcvci(IQKIbm!(FH2@7o)a1I&i&dN' );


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
