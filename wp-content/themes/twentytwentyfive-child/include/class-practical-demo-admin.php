<?php 
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

class Practical_Demo_Admin{

    public function __construct(){

        add_filter( 'wp_check_filetype_and_ext', array($this,'practical_demo_support_svg_images'), 10, 4 );
        add_filter('upload_mimes', array($this,'practical_demo_structure_copo_mime_types'));
		add_action('init', array($this, 'practical_demo_post_type'), 0);
		add_action('add_meta_boxes', [$this, 'add_portfolio_meta_boxes']);
        add_action('save_post', [$this, 'save_portfolio_meta_box']);
        add_action('pre_get_posts', [$this, 'show_featured_portfolio_on_home']);
		add_action('woocommerce_product_options_general_product_data', [$this,'tms_add_custom_product_fields']);
		add_action('woocommerce_process_product_meta', [$this,'tms_save_custom_product_fields']);
		add_action('woocommerce_single_product_summary', [$this,'tms_display_custom_product_fields'], 25);

		
    
    }    

    public function practical_demo_support_svg_images( $data, $file, $filename, $mimes ){
        $filetype = wp_check_filetype($filename, $mimes);

        return [
            'ext'             => $filetype['ext'],
            'type'            => $filetype['type'],
            'proper_filename' => $data['proper_filename']
        ];

    }

   public function practical_demo_structure_copo_mime_types($mimes) {
        $mimes['svg'] = 'image/svg+xml';
        return $mimes;
    }

 
    public function practical_demo_post_type(){
		/****************PORTFOLIO CUSTOM POST TYPE********************/
		$portfolio_labels = array(
			'name'                => _x('Portfolio', 'Post Type General Name', 'syncezy'),
			'singular_name'       => _x('Portfolio', 'Post Type Singular Name', 'syncezy'),
			'menu_name'           => __('Portfolio', 'syncezy'),
			'parent_item_colon'   => __('Parent Portfolio', 'syncezy'),
			'all_items'           => __('All Portfolio', 'syncezy'),
			'view_item'           => __('View Portfolio', 'syncezy'),
			'add_new_item'        => __('Add New Portfolio', 'syncezy'),
			'add_new'             => __('Add New', 'syncezy'),
			'edit_item'           => __('Edit Portfolio', 'syncezy'),
			'update_item'         => __('Update Portfolio', 'syncezy'),
			'search_items'        => __('Search Portfolio', 'syncezy'),
			'not_found'           => __('Not Found', 'syncezy'),
			'not_found_in_trash'  => __('Not found in Trash', 'syncezy'),
		);
		$portfolio_args = array(
			'label'               => __('Portfolio', 'syncezy'),
			'description'         => __('Portfolio news and reviews', 'syncezy'),
			'labels'              => $portfolio_labels,
			'supports'            => array('title', 'editor', 'excerpt', 'thumbnail','author','comments','revisions', 'custom-fields'),
			'rewrite' => array('slug' => PRACTICAL_DEMO_PROJECTS_POST_TYPE),
			'hierarchical'		=> false,
			'public'              => true,	
			'show_ui'             => true,
			'show_in_menu'        => true,
			'query_var'           => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 10,
			'can_export'          => true,
			'has_archive'         => true,
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'capability_type'     => 'post',
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-portfolio',		
		);
		register_post_type(PRACTICAL_DEMO_PROJECTS_POST_TYPE, $portfolio_args);
		flush_rewrite_rules();
    }

	//
	 /**
     * Register meta box for Portfolio post type.
     */
    public function add_portfolio_meta_boxes() {
        add_meta_box(
            'portfolio_meta_box',
            __('Portfolio Details', 'portfolio-demo'),
            [$this, 'render_portfolio_meta_box'],
            PRACTICAL_DEMO_PROJECTS_POST_TYPE, //  Here use your CPT slug
            'normal',
            'high'
        );
    }

    /**
     * Render the Portfolio meta box fields.
     */
    public function render_portfolio_meta_box($post) {
        // Security nonce
        wp_nonce_field('portfolio_meta_box_nonce', 'portfolio_meta_box_nonce_field');

        // Get existing values
        $project_url  = get_post_meta($post->ID, '_portfolio_project_url', true);
        $client_name  = get_post_meta($post->ID, '_portfolio_client_name', true);
        $project_date = get_post_meta($post->ID, '_portfolio_project_date', true);
        $feature_post = get_post_meta($post->ID, '_portfolio_feature_post', true);
        ?>
        <p>
            <label for="portfolio_project_url"><strong><?php _e('Project URL:', 'portfolio-demo'); ?></strong></label><br>
            <input type="url" name="portfolio_project_url" id="portfolio_project_url" 
                   value="<?php echo esc_attr($project_url); ?>" 
                   class="widefat" placeholder="https://example.com" />
        </p>
        <p>
            <label for="portfolio_client_name"><strong><?php _e('Client Name:', 'portfolio-demo'); ?></strong></label><br>
            <input type="text" name="portfolio_client_name" id="portfolio_client_name" 
                   value="<?php echo esc_attr($client_name); ?>" 
                   class="widefat" placeholder="Client Name" />
        </p>
        <p>
            <label for="portfolio_project_date"><strong><?php _e('Project Date:', 'portfolio-demo'); ?></strong></label><br>
            <input type="date" name="portfolio_project_date" id="portfolio_project_date" 
                   value="<?php echo esc_attr($project_date); ?>" />
        </p>
        <p>
            <label>
                <input type="checkbox" name="portfolio_feature_post" value="1" <?php checked($feature_post, '1'); ?> />
                <?php _e('Mark as Feature Post (Show on Home Page)', 'portfolio-demo'); ?>
            </label>
        </p>
        <?php
    }

    /**
     * Save meta box data.
     */
    public function save_portfolio_meta_box($post_id) {
        // Security check
        if (!isset($_POST['portfolio_meta_box_nonce_field']) ||
            !wp_verify_nonce($_POST['portfolio_meta_box_nonce_field'], 'portfolio_meta_box_nonce')) {
            return;
        }

        // Prevent autosave overwrite
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        // Permissions
        if (isset($_POST['post_type']) && $_POST['post_type'] === PRACTICAL_DEMO_PROJECTS_POST_TYPE) {
            if (!current_user_can('edit_post', $post_id)) return;
        }

        // Save fields safely
        $fields = [
            'portfolio_project_url'  => '_portfolio_project_url',
            'portfolio_client_name'  => '_portfolio_client_name',
            'portfolio_project_date' => '_portfolio_project_date',
        ];

        foreach ($fields as $field => $meta_key) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$field]));
            }
        }

        // Save Featured checkbox
        $feature_post = isset($_POST['portfolio_feature_post']) ? '1' : '';
        update_post_meta($post_id, '_portfolio_feature_post', $feature_post);
    }

    /**
     * Modify main query to show only featured Portfolio posts on Home.
     */
    public function show_featured_portfolio_on_home($query) {
        if (is_admin() || !$query->is_main_query()) return;

        if ($query->is_home()) {
            $query->set('post_type', PRACTICAL_DEMO_PROJECTS_POST_TYPE);
            $query->set('meta_query', [
                [
                    'key'     => '_portfolio_feature_post',
                    'value'   => '1',
                    'compare' => '='
                ]
            ]);
        }
    }

	
	/*
	 * This function adds custom fields to the WooCommerce product data section.
	 */
	public function tms_add_custom_product_fields() {
		echo '<div class="options_group">';

		// Checkbox: Installation Required
		woocommerce_wp_checkbox( array(
			'id'            => '_installation_required',
			'label'         => __('Installation Required', 'tms'),
			'description'   => __('Check if installation is required for this product.', 'tms'),
		));

		// Select: Warranty Period
		woocommerce_wp_select( array(
			'id'          => '_warranty_period',
			'label'       => __('Warranty Period', 'tms'),
			'options'     => array(
				''         => __('No Warranty', 'tms'),
				'6months'  => __('6 Months', 'tms'),
				'1year'    => __('1 Year', 'tms'),
				'2years'   => __('2 Years', 'tms'),
			),
		));

		echo '</div>';
	}

	/**
	 * Save custom fields data when a product is saved.
	 */
	public function tms_save_custom_product_fields($post_id) {
		// Checkbox
		$installation_required = isset($_POST['_installation_required']) ? 'yes' : 'no';
		update_post_meta($post_id, '_installation_required', $installation_required);

		// Select
		if ( isset($_POST['_warranty_period']) ) {
			update_post_meta($post_id, '_warranty_period', sanitize_text_field($_POST['_warranty_period']));
		}
	}

	/**
	 * Display custom fields in the product summary.
	 */
	public function tms_display_custom_product_fields() {
		global $post;

		$installation_required = get_post_meta($post->ID, '_installation_required', true);
		$warranty_period       = get_post_meta($post->ID, '_warranty_period', true);

		echo '<div class="product-extra-info" style="margin-top:15px;padding:10px;border:1px solid #eee;">';

		if ($installation_required === 'yes') {
			echo '<p><strong>' . __('Installation Required:', 'tms') . '</strong> ' . __('Yes', 'tms') . '</p>';
		}

		if (!empty($warranty_period)) {
			$options = array(
				'6months' => __('6 Months', 'tms'),
				'1year'   => __('1 Year', 'tms'),
				'2years'  => __('2 Years', 'tms'),
			);
			echo '<p><strong>' . __('Warranty Period:', 'tms') . '</strong> ' . esc_html($options[$warranty_period]) . '</p>';
		}

		echo '</div>';
	}
}

