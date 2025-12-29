<?php
// for remove p tag
remove_filter( 'the_content', 'wpautop' );

// Add Stylesheet Link
function for_style_sheet(){
    wp_enqueue_style('style', get_stylesheet_uri());
    wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'for_style_sheet');


// custom logo
add_theme_support( 'custom-logo' );
function themename_custom_logo_setup() {
    $defaults = array(
        // 'height'      => 200,
        // 'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array( 'site-title', 'site-description' ),
    );
    add_theme_support( 'custom-logo', $defaults );
}
add_action( 'after_setup_theme', 'themename_custom_logo_setup' );



// logo end
function add_slug_body_class( $classes ) {
    global $post;
    if ( isset( $post ) ) {
        $classes[] = $post->post_type . '-' . $post->post_name;
    }
    return $classes;
}
add_filter( 'body_class', 'add_slug_body_class' );



// Register Menus
register_nav_menus(array(
    'primary' => __('Primary Menu'),
    'Products' => __('Products'),
	'quick' => __('Quick Menu'),
));


// ACF Theme Option Support
if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Theme Options',
        'menu_title'    => 'Theme Options',
        'menu_slug'     => 'theme-options',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
}


// Featured Image
add_theme_support('post-thumbnails');

// Remove Paragraph Contact Form 7
add_filter('wpcf7_autop_or_not', '__return_false');


?>