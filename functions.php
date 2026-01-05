<?php
/**
 * Tailwind WP Theme Functions
 * 
 * @package TailwindWP
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Theme Setup
 */
function tailwind_wp_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1200, 675, true);

    // Add custom image sizes
    add_image_size('tailwind-wp-hero', 1920, 1080, true);
    add_image_size('tailwind-wp-card', 600, 400, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'tailwind-wp'),
        'footer'  => __('Footer Menu', 'tailwind-wp'),
    ));

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');

    // Add support for responsive embedded content
    add_theme_support('responsive-embeds');

    // Add support for wide and full alignment
    add_theme_support('align-wide');

    // Add support for custom line height
    add_theme_support('custom-line-height');

    // Add support for custom spacing
    add_theme_support('custom-spacing');

    // Add support for custom units
    add_theme_support('custom-units');
}
add_action('after_setup_theme', 'tailwind_wp_setup');

/**
 * Set the content width in pixels
 */
function tailwind_wp_content_width() {
    $GLOBALS['content_width'] = apply_filters('tailwind_wp_content_width', 1200);
}
add_action('after_setup_theme', 'tailwind_wp_content_width', 0);

/**
 * Register Widget Areas
 */
function tailwind_wp_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'tailwind-wp'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'tailwind-wp'),
        'before_widget' => '<div id="%1$s" class="widget rounded-lg border border-slate-200 p-6 mb-6 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="text-lg font-semibold mb-4">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Area', 'tailwind-wp'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here to appear in your footer.', 'tailwind-wp'),
        'before_widget' => '<div id="%1$s" class="widget mb-6 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="text-sm font-semibold uppercase tracking-wider mb-4">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'tailwind_wp_widgets_init');

/**
 * Enqueue scripts and styles
 */
function tailwind_wp_scripts() {
    // Enqueue main stylesheet (compiled Tailwind CSS)
    wp_enqueue_style(
        'tailwind-wp-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/style.css')
    );

    // Enqueue main JavaScript
    wp_enqueue_script(
        'tailwind-wp-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

    // Enqueue MVP Landing page JavaScript for specific template
    if (is_page_template('page-autonomous-mvp.php')) {
        wp_enqueue_script(
            'tailwind-wp-mvp-landing',
            get_template_directory_uri() . '/assets/js/mvp-landing.js',
            array(),
            filemtime(get_template_directory() . '/assets/js/mvp-landing.js'),
            true
        );
    }

    // Enqueue comment reply script if needed
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // Pass theme data to JavaScript
    wp_localize_script('tailwind-wp-script', 'tailwindWpData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('tailwind-wp-nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'tailwind_wp_scripts');

/**
 * Ensure jQuery is loaded for RCP compatibility
 * RCP's registration scripts require jQuery
 */
function tailwind_wp_ensure_jquery_for_rcp() {
    // Check if we're on a page that might have RCP forms
    if (is_page() || is_singular()) {
        // Ensure jQuery is enqueued (WordPress includes it by default)
        wp_enqueue_script('jquery');
    }
}
add_action('wp_enqueue_scripts', 'tailwind_wp_ensure_jquery_for_rcp', 5);

/**
 * TEMPORARY: Enqueue RCP diagnostic script for troubleshooting
 * Remove this after fixing the RCP upgrade button issues
 */
function tailwind_wp_enqueue_rcp_diagnostic() {
    // Only load on pages that might have RCP forms
    global $rcp_options;
    
    $registration_page_id = !empty($rcp_options['registration_page']) ? $rcp_options['registration_page'] : 0;
    $account_page_id = !empty($rcp_options['account_page']) ? $rcp_options['account_page'] : 0;
    
    if (is_page(array($registration_page_id, $account_page_id)) || has_shortcode(get_post()->post_content, 'register_form')) {
        wp_enqueue_script(
            'rcp-diagnostic',
            get_template_directory_uri() . '/rcp-diagnostic.js',
            array('jquery'),
            time(), // Use time() for cache busting during development
            true
        );
    }
}
// Uncomment the line below to enable diagnostic script:
// add_action('wp_enqueue_scripts', 'tailwind_wp_enqueue_rcp_diagnostic', 999);

/**
 * Custom template tags for this theme
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Navigation walker for Tailwind styles
 */
require get_template_directory() . '/inc/nav-walker.php';

/**
 * TEMPORARY: Create autonomous MVP page on theme activation (remove after use)
 */
function create_autonomous_mvp_page_on_activation() {
    // Check if page already exists
    $existing_page = get_page_by_path('autonomous-mvp');
    
    if (!$existing_page) {
        // Create the page
        $page_id = wp_insert_post(array(
            'post_title'    => 'Autonomous MVP',
            'post_name'     => 'autonomous-mvp',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'page_template' => 'page-autonomous-mvp.php',
            'post_content'  => '', // Content comes from template
        ));
        
        if ($page_id) {
            update_option('autonomous_mvp_page_created', 'yes');
        }
    }
}
// Uncomment the line below to auto-create the page, then comment it again
// add_action('after_setup_theme', 'create_autonomous_mvp_page_on_activation');

/**
 * Validate custom RCP registration fields (Organization and Territory)
 */
function validate_custom_rcp_registration_fields() {
    // Validate Organization
    if (empty($_POST['rcp_organization'])) {
        rcp_errors()->add('empty_organization', __('Organization is required', 'tailwind-wp'), 'register');
    }
    
    // Validate Country/Territory
    if (empty($_POST['rcp_territory'])) {
        rcp_errors()->add('empty_territory', __('Country/Territory is required', 'tailwind-wp'), 'register');
    }
}
add_action('rcp_form_processing', 'validate_custom_rcp_registration_fields', 10);

/**
 * Save custom RCP registration fields to user meta
 */
function save_custom_rcp_registration_fields($posted, $user_id) {
    // Save Organization
    if (!empty($_POST['rcp_organization'])) {
        update_user_meta($user_id, 'rcp_organization', sanitize_text_field($_POST['rcp_organization']));
    }
    
    // Save Country/Territory
    if (!empty($_POST['rcp_territory'])) {
        update_user_meta($user_id, 'rcp_territory', sanitize_text_field($_POST['rcp_territory']));
    }
}
add_action('rcp_form_processing', 'save_custom_rcp_registration_fields', 10, 2);

/**
 * Register Custom Post Type: Asset
 * For GREEN IP platform - industrial property distribution
 */
function register_asset_post_type() {
    $labels = array(
        'name'                  => __('Assets', 'tailwind-wp'),
        'singular_name'         => __('Asset', 'tailwind-wp'),
        'menu_name'             => __('Assets', 'tailwind-wp'),
        'name_admin_bar'        => __('Asset', 'tailwind-wp'),
        'add_new'               => __('Add New', 'tailwind-wp'),
        'add_new_item'          => __('Add New Asset', 'tailwind-wp'),
        'new_item'              => __('New Asset', 'tailwind-wp'),
        'edit_item'             => __('Edit Asset', 'tailwind-wp'),
        'view_item'             => __('View Asset', 'tailwind-wp'),
        'all_items'             => __('All Assets', 'tailwind-wp'),
        'search_items'          => __('Search Assets', 'tailwind-wp'),
        'parent_item_colon'     => __('Parent Assets:', 'tailwind-wp'),
        'not_found'             => __('No assets found.', 'tailwind-wp'),
        'not_found_in_trash'    => __('No assets found in Trash.', 'tailwind-wp'),
        'featured_image'        => __('Asset Image', 'tailwind-wp'),
        'set_featured_image'    => __('Set asset image', 'tailwind-wp'),
        'remove_featured_image' => __('Remove asset image', 'tailwind-wp'),
        'use_featured_image'    => __('Use as asset image', 'tailwind-wp'),
        'archives'              => __('Asset archives', 'tailwind-wp'),
        'insert_into_item'      => __('Insert into asset', 'tailwind-wp'),
        'uploaded_to_this_item' => __('Uploaded to this asset', 'tailwind-wp'),
        'filter_items_list'     => __('Filter assets list', 'tailwind-wp'),
        'items_list_navigation' => __('Assets list navigation', 'tailwind-wp'),
        'items_list'            => __('Assets list', 'tailwind-wp'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'assets'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-portfolio',
        'show_in_rest'       => false, // Disable Gutenberg
        'supports'           => array('title', 'editor', 'excerpt', 'thumbnail'),
    );

    register_post_type('asset', $args);
}
add_action('init', 'register_asset_post_type');

/**
 * Helper: Check if user has BB-Licensed access
 */
function user_has_licensed_access() {
    if (!function_exists('rcp_get_customer_by_user_id') || !is_user_logged_in()) {
        return false;
    }
    
    $customer = rcp_get_customer_by_user_id(get_current_user_id());
    if (!$customer) {
        return false;
    }
    
    $memberships = $customer->get_memberships(array('status' => 'active'));
    
    foreach ($memberships as $membership) {
        $level_id = $membership->get_object_id();
        $level = rcp_get_membership_level($level_id);
        
        if ($level && stripos($level->get_name(), 'licensed') !== false) {
            return true;
        }
    }
    
    return false;
}

/**
 * Helper: Check if user has BB-Pending access
 */
function user_has_pending_access() {
    if (!function_exists('rcp_get_customer_by_user_id') || !is_user_logged_in()) {
        return false;
    }
    
    $customer = rcp_get_customer_by_user_id(get_current_user_id());
    if (!$customer) {
        return false;
    }
    
    $memberships = $customer->get_memberships(array('status' => 'active'));
    
    foreach ($memberships as $membership) {
        $level_id = $membership->get_object_id();
        $level = rcp_get_membership_level($level_id);
        
        if ($level && stripos($level->get_name(), 'pending') !== false) {
            return true;
        }
    }
    
    return false;
}

/**
 * Helper: Get asset status badge HTML
 */
function get_asset_status_badge($status) {
    $badges = array(
        'Draft'      => '<span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-charcoal-100 text-charcoal-700 border border-charcoal-300">Draft</span>',
        'Restricted' => '<span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-amber-50 text-amber-800 border border-amber-300">Restricted</span>',
        'Licensed'   => '<span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-green-accent-50 text-green-accent-800 border border-green-accent-300">Licensed</span>',
    );
    
    return isset($badges[$status]) ? $badges[$status] : '';
}

/**
 * Helper: Get asset type badge HTML
 */
function get_asset_type_badge($type) {
    $type_class = 'bg-charcoal-50 text-charcoal-700 border-charcoal-200';
    
    switch ($type) {
        case 'Framework':
            $type_class = 'bg-blue-50 text-blue-700 border-blue-200';
            break;
        case 'Patent':
            $type_class = 'bg-purple-50 text-purple-700 border-purple-200';
            break;
        case 'Method':
            $type_class = 'bg-green-50 text-green-700 border-green-200';
            break;
        case 'Documentation':
            $type_class = 'bg-slate-50 text-slate-700 border-slate-200';
            break;
    }
    
    return '<span class="inline-flex items-center px-3 py-1 text-xs font-medium border ' . $type_class . '">' . esc_html($type) . '</span>';
}
