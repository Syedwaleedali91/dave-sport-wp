<?php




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






// FOOTER WIDGETS
function footer_widgets_init() {

    register_sidebar( array(
        'name'          => 'Footer Column 1',
        'id'            => 'footer1',
        'before_widget' => '<div class="widget footer-widget">',
        'after_widget'  => '</div>',
    ));

    register_sidebar( array(
        'name'          => 'Footer Column 2 (Menu)',
        'id'            => 'footer2',
        'before_widget' => '<div class="widget footer-widget">',
        'after_widget'  => '</div>',
    ));

    register_sidebar( array(
        'name'          => 'Footer Column 3 (Posts)',
        'id'            => 'footer3',
        'before_widget' => '<div class="widget footer-widget">',
        'after_widget'  => '</div>',
    ));

    register_sidebar( array(
        'name'          => 'Footer Column 4 (Tags)',
        'id'            => 'footer4',
        'before_widget' => '<div class="widget footer-widget">',
        'after_widget'  => '</div>',
    ));

}
add_action('widgets_init', 'footer_widgets_init');


function footer_menu() {
    register_nav_menu('footer_menu', 'Footer Menu');
}
add_action('init', 'footer_menu');



// footer
function mytheme_footer_menu(){
  register_nav_menus([
    'footer_menu' => 'Footer Menu'
  ]);
}
add_action('init','mytheme_footer_menu');


// footer copyright
function mytheme_footer_menu_copy(){
  register_nav_menus([
    'copyright_menu' => 'Copyright Menu'
  ]);
}
add_action('init','mytheme_footer_menu_copy');




// About Page Custom Post Type
function create_about_cpt() {
    register_post_type('about_section', array(
        'labels' => array(
            'name' => 'About Sections',
            'singular_name' => 'About Section'
        ),
        'public' => true,
        'supports' => array('title','editor','thumbnail'),
        'menu_icon' => 'dashicons-admin-users',
        'show_in_rest' => true,
    ));
}
add_action('init', 'create_about_cpt');



?>