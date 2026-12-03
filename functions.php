<?php

add_theme_support('title-tag');
add_theme_support('post-thumbnails');
remove_filter('the_content', 'wpautop');
add_filter( 'upload_mimes', 'my_myme_types', 1, 1 );
function my_myme_types(){
    $mime_types['svg'] = 'images/svg+xml';
    $mime_types['png'] = 'image/png';
    $mime_types['webp'] = 'image/webp';
	$mime_types['mp4'] = 'video/mp4';
    $mime_types['svg'] = 'image/svg';  // Adding .svg extension
    $mime_types['jpg'] = 'image/jpg';
    $mime_types['json'] = 'application/json'; // Adding .json extension
  
    unset( $mime_types['xls'] );  // Remove .xls extension
    unset( $mime_types['xlsx'] ); // Remove .xlsx extension
  
    return $mime_types;
}
//Foodka Default Code
//Body Class
function wp_body_classes( $classes ) {
    $classes[] = 'class-name';
      
    return $classes;
}
add_filter( 'body_class','wp_body_classes' );
//Logo field
function foodka_customize_register($wp_customize) {

    // Brand Title
    $wp_customize->add_setting('foodka_brand_title', array(
        'default'           => 'GLOBAL',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('foodka_brand_title', array(
        'label'    => __('Brand Title', 'foodka'),
        'section'  => 'title_tagline',
        'type'     => 'text',
        'priority' => 9,
    ));

    // Brand Subtitle
    $wp_customize->add_setting('foodka_brand_subtitle', array(
        'default'           => 'STORIES. PEOPLE. POSSIBILITIES.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('foodka_brand_subtitle', array(
        'label'    => __('Brand Subtitle', 'foodka'),
        'section'  => 'title_tagline',
        'type'     => 'text',
        'priority' => 9,
    ));
}

add_action('customize_register', 'foodka_customize_register');
//menu logo area

// logo
function foodka_custom_logo_setup() {


    $defaults = array(
        'height' => 1400,
        'width' => 1527
    );
    add_theme_support('custom-logo', $defaults);
}

add_action('after_setup_theme', 'foodka_custom_logo_setup'); 



function your_submenu_class($menu) {

	$menu = preg_replace('/ class="sub-menu"/','/ class="drop-area one one-dd" /',$menu);  

	return $menu;  

}

add_filter('wp_nav_menu','your_submenu_class'); 




// logo end
//Menu code Function start
// Register Navigation Menus
function foodka_register_menus() {
    register_nav_menus(array(
        'topmenu'            => __('Top Menu', 'foodka'),
        'footer_first_menu'  => __('Footer First Menu', 'foodka'),
        'footer_second_menu' => __('Footer Second Menu', 'foodka'),
        'footer_third_menu'  => __('Footer Third Menu', 'foodka'),
        'footer_fourth_menu' => __('Footer Fourth Menu', 'foodka'),
    ));
}

add_action('after_setup_theme', 'foodka_register_menus');



class Foodka_Nav_Walker extends Walker_Nav_Menu {

    public function start_el(
        &$output,
        $data_object,
        $depth = 0,
        $args = null,
        $current_object_id = 0
    ) {
        $item = $data_object;

        $classes = !empty($item->classes)
            ? (array) $item->classes
            : array();

        $class_names = implode(' ', array_filter($classes));

        $attributes = '';

        if (!empty($item->url)) {
            $attributes .= ' href="' . esc_url($item->url) . '"';
        }

        if (!empty($class_names)) {
            $attributes .= ' class="' . esc_attr($class_names) . '"';
        }

        if (!empty($item->target)) {
            $attributes .= ' target="' . esc_attr($item->target) . '"';
        }

        if (!empty($item->xfn)) {
            $attributes .= ' rel="' . esc_attr($item->xfn) . '"';
        }

        if (!empty($item->attr_title)) {
            $attributes .= ' title="' . esc_attr($item->attr_title) . '"';
        }

        if (!empty($item->current)) {
            $attributes .= ' aria-current="page"';
        }

        $output .= '<a' . $attributes . '>';
        $output .= esc_html($item->title);
        $output .= '</a>';
    }

    public function end_el(
        &$output,
        $data_object,
        $depth = 0,
        $args = null
    ) {
        $output .= "\n";
    }
}
//Menu Fallback Function
function foodka_fallback_menu(){
    echo '<ul class="list-unstyled">
    <li>
        <a href="#">Create a Menu</a>
    </li>
    </ul>
    
    ';
}
//Footer Menu Start
function register_my_menu(){
    register_nav_menus(
        array(
            'primary_menu' => __('Primary Menu', 'foodka'),
            'footer_menu'  => __('Footer Menu', 'foodka'),
        )
    );
    
}
add_action('init','register_my_menu');

/**
 * Register Footer Navigation Menu.
 */
function foodka_register_footer_menu() {

    register_nav_menus(
        array(
            'footer_menu' => __('Footer Menu', 'foodka'),
        )
    );
}

add_action(
    'after_setup_theme',
    'foodka_register_footer_menu'
);

/**
 * Footer Menu Walker.
 *
 * Preserves the original anchor-only HTML structure.
 */
class Foodka_Footer_Menu_Walker extends Walker_Nav_Menu {

    public function start_lvl(
        &$output,
        $depth = 0,
        $args = null
    ) {
        // No submenu wrapper.
    }

    public function end_lvl(
        &$output,
        $depth = 0,
        $args = null
    ) {
        // No submenu wrapper.
    }

    public function start_el(
        &$output,
        $data_object,
        $depth = 0,
        $args = null,
        $current_object_id = 0
    ) {

        $item = $data_object;

        $url = !empty($item->url)
            ? $item->url
            : '#';

        $title = $item->title;

        $target = !empty($item->target)
            ? $item->target
            : '';

        $rel = !empty($item->xfn)
            ? $item->xfn
            : '';

        if ($target === '_blank') {

            $rel = trim(
                $rel . ' noopener noreferrer'
            );
        }

        $output .= '<a href="' . esc_url($url) . '"';

        if ($target) {

            $output .= ' target="' .
                esc_attr($target) . '"';
        }

        if ($rel) {

            $output .= ' rel="' .
                esc_attr($rel) . '"';
        }

        $output .= '>';

        $output .= esc_html($title);

        $output .= '</a>';
    }

    public function end_el(
        &$output,
        $data_object,
        $depth = 0,
        $args = null
    ) {
        // No closing list item.
    }
}

function foodka_scripts(){
    //stylesheet   
    wp_enqueue_style('main_style',get_stylesheet_uri());
    // wp_enqueue_style('bootstrap_file',get_template_directory_uri().'/css/bootstrap.min.css');
    // wp_enqueue_style('bootstrap_file',get_template_directory_uri().'/css/owl.carousel.css');
    // wp_enqueue_style('bootstrap_file',get_template_directory_uri().'/css/owl.carousel.css');
    // wp_enqueue_style('style_css',get_template_directory_uri().'/css/style.css');
    // wp_enqueue_style('responsive_file',get_template_directory_uri().'/css/responsive.css');
  
     
    //javascripts
   // wp_enqueue_script('jquery.min.js', get_template_directory_uri().'/js/jquery.min.js', array(), 'l.l',true);
    wp_enqueue_script('script.js',get_template_directory_uri().'/assets/js/script.js', array(), 'l.l',true);
   // wp_enqueue_script('owl',get_template_directory_uri().'/js/owl.carousel.min.js', array(), 'l.l',true);
       
    //attach with actions hook
}
add_action("wp_enqueue_scripts","foodka_scripts");
// Featured Image Support
add_action('after_setup_theme', function () {
    add_theme_support('post-thumbnails');
});
// Homepage Hero Section
require_once get_template_directory() . '/inc/customizer/hero-section.php';

// Homepage Introduction Section
require_once get_template_directory() . '/inc/customizer/introduction-section.php';

// Homepage Audience Section
require_once get_template_directory() . '/inc/customizer/audience-section.php';



// Discover Section Customizer
require_once get_template_directory() .
    '/inc/customizer/discover-section.php';

// Discovery Custom Post Type
require_once get_template_directory() .
    '/inc/post-types/discovery.php';

// Discovery Filter Script
function foodka_discovery_scripts() {

    if (is_front_page()) {

        wp_enqueue_script(
            'foodka-discovery',
            get_template_directory_uri() . '/assets/js/discovery.js',
            array(),
            '1.0.0',
            true
        );

    }
}

add_action('wp_enqueue_scripts', 'foodka_discovery_scripts');


function foodka_social_section_assets() {

    if (!is_front_page()) {
        return;
    }

    $css_path = get_template_directory() .
        '/assets/css/social-section.css';

    $js_path = get_template_directory() .
        '/assets/js/social-section.js';

    wp_enqueue_style(
        'foodka-social-section',
        get_template_directory_uri() .
            '/assets/css/social-section.css',
        array(),
        filemtime($css_path)
    );

    wp_enqueue_script(
        'foodka-social-section',
        get_template_directory_uri() .
            '/assets/js/social-section.js',
        array(),
        filemtime($js_path),
        true
    );

    wp_localize_script(
        'foodka-social-section',
        'foodkaSocial',
        array(
            'ajaxUrl' => admin_url('admin-ajax.php'),

            'nonce' => wp_create_nonce(
                'foodka_refresh_feeds'
            ),
        )
    );
}

add_action(
    'wp_enqueue_scripts',
    'foodka_social_section_assets',
    30
);

// Creator / Our Story Section
require_once get_template_directory() . '/inc/customizer/creator-section.php';

// Studio / For Brands Section
require_once get_template_directory() . '/inc/customizer/studio-section.php';


// Brand Collaborations Customizer
require_once get_template_directory() . '/inc/customizer/brands-section.php';

// Brand Custom Post Type
require_once get_template_directory() . '/inc/post-types/brand.php';

// Academy Section Customizer
require_once get_template_directory() . '/inc/customizer/academy-section.php';


// Media Section Customizer
require_once get_template_directory() . '/inc/customizer/media-section.php';

// Media Custom Post Type
require_once get_template_directory() . '/inc/post-types/media.php';



// Journal Custom Post Type
require_once get_template_directory() . '/inc/post-types/journal.php';

// Journal Section Customizer
require_once get_template_directory() . '/inc/customizer/journal-section.php';



// Social Section Customizer
require_once get_template_directory() . '/inc/customizer/social-section.php';


// Social Posts Custom Post Type
require_once get_template_directory() . '/inc/post-types/social-post.php';


// YouTube Integration
require_once get_template_directory() . '/inc/integrations/youtube-feed.php';

// Universe Section Customizer.
require_once get_template_directory() . '/inc/customizer/universe-section.php';

// Universe Cards Post Type.
require_once get_template_directory() . '/inc/post-types/universe-card.php';


// FAQ Post Type.
require_once get_template_directory() . '/inc/post-types/faq.php';


// Footer Customizer.
require_once get_template_directory() . '/inc/customizer/footer.php';


?>