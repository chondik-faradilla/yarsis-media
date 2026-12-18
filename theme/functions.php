<?php
/**
 * YARSIS theme bootstrap.
 *
 * @package yarsis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'YARSIS_VERSION', '1.9.8' );
define( 'YARSIS_DIR', get_template_directory() );
define( 'YARSIS_URI', get_template_directory_uri() );

require YARSIS_DIR . '/inc/helpers.php';
require YARSIS_DIR . '/inc/map.php';
require YARSIS_DIR . '/inc/setup.php';
require YARSIS_DIR . '/inc/post-types.php';
require YARSIS_DIR . '/inc/meta-boxes.php';
require YARSIS_DIR . '/inc/customizer.php';
require YARSIS_DIR . '/inc/seed.php';
require YARSIS_DIR . '/inc/doctors.php';
require YARSIS_DIR . '/inc/unit-data.php';
require YARSIS_DIR . '/inc/importer.php';
