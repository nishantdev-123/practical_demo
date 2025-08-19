<?php

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

if (!defined('PRACTICAL_DEMO_CHILD_URL')) {
	define('PRACTICAL_DEMO_CHILD_URL', get_stylesheet_directory_uri());
}
if (!defined('PRACTICAL_DEMO_CHILD_DIR')) {
	define('PRACTICAL_DEMO_CHILD_DIR', get_stylesheet_directory());
}

include PRACTICAL_DEMO_CHILD_DIR . '/include/class-practical-demo-admin.php';
$Practical_Demo_Admin = new Practical_Demo_Admin();
// Include scripts
include PRACTICAL_DEMO_CHILD_DIR . '/include/class-practical-demo-scripts.php';
$Practical_Demo_Scripts = new Practical_Demo_Scripts();

if (!defined('PRACTICAL_DEMO_PROJECTS_POST_TYPE')) {
	define('PRACTICAL_DEMO_PROJECTS_POST_TYPE', 'portfolio');
 }
 


