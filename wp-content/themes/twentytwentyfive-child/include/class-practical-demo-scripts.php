<?php

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

/**
 * Public Class
 *
 * Handles Frontend for the theme 
 */

class  Practical_Demo_Scripts
{
    public function __construct()
    {
        add_action('wp_enqueue_scripts', array($this, 'practical_demo_add_public_scripts'), 999);
    }

    public function practical_demo_add_public_scripts()
    {
        // wp_enqueue_script("jquery");

       
        // Main Style CSS
        wp_enqueue_style('child-style', PRACTICAL_DEMO_CHILD_URL . '/style.css', array(), NULL, false);
        
        //Script 
        wp_enqueue_script('jquery-js', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js');

     
     
       

    }
}


