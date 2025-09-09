<?php
function capstone_register_menus() {
    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'capstone-digital')
    ));
}
add_action('init', 'capstone_register_menus');



function capstone_theme_scripts() {

    // Google Fonts
    wp_enqueue_style(
        'capstone-google-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap',
        array(),
        null
    );
    

    // Vendor CSS Files
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/vendor/bootstrap/css/bootstrap.min.css', array(), '5.3.0');
    wp_enqueue_style('bootstrap-icons', get_template_directory_uri() . '/assets/vendor/bootstrap-icons/bootstrap-icons.css', array(), '1.10.5');
    wp_enqueue_style('aos', get_template_directory_uri() . '/assets/vendor/aos/aos.css', array(), '3.0.0');
    wp_enqueue_style('glightbox', get_template_directory_uri() . '/assets/vendor/glightbox/css/glightbox.min.css', array(), '3.3.0');
    wp_enqueue_style('swiper', get_template_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.css', array(), '9.4.0');

    // Main Theme Styles
    wp_enqueue_style('capstone-style', get_stylesheet_uri());
    wp_enqueue_style('capstone-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0', 'all');

    // Main JS Files
    wp_enqueue_script('bootstrap-bundle', get_template_directory_uri() . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js', array('jquery'), '5.3.0', true);
    wp_enqueue_script('php-email-form', get_template_directory_uri() . '/assets/vendor/php-email-form/validate.js', array(), '1.0', true);
    wp_enqueue_script('aos', get_template_directory_uri() . '/assets/vendor/aos/aos.js', array(), '3.0.0', true);
    wp_enqueue_script('glightbox', get_template_directory_uri() . '/assets/vendor/glightbox/js/glightbox.min.js', array(), '3.3.0', true);
    wp_enqueue_script('swiper', get_template_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.js', array(), '9.4.0', true);
    wp_enqueue_script('purecounter', get_template_directory_uri() . '/assets/vendor/purecounter/purecounter_vanilla.js', array(), '1.0', true);

    // Main Theme JS
    wp_enqueue_script('capstone-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0', true);

   
}

add_action('wp_enqueue_scripts', 'capstone_theme_scripts');


require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';


function  capstone_theme_support(){


        add_theme_support('elementor'); // basic support


    // Enable support for <title> tag
    add_theme_support('title-tag');

    // Enable support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,   // Recommended height
        'width'       => 300,   // Recommended width
        'flex-height' => true,  // Allow flexible height
        'flex-width'  => true,  // Allow flexible width
    ));

    // Enable support for post thumbnails (optional)
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'capstone_theme_support');




// Customizer for Homepage Slider
function yourtheme_customize_register($wp_customize) {

    // Section for Homepage Slider
    $wp_customize->add_section('homepage_slider_section', array(
        'title'       => __('Homepage Slider', 'yourtheme'),
        'priority'    => 30,
        'description' => __('Upload images for homepage slider (max 5).', 'yourtheme'),
    ));

    // Add 5 image settings
    for ($i = 1; $i <= 5; $i++) {

        $wp_customize->add_setting("slider_image_$i", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "slider_image_$i", array(
            'label'    => __("Slider Image $i", 'yourtheme'),
            'section'  => 'homepage_slider_section',
            'settings' => "slider_image_$i",
        )));
    }
}
add_action('customize_register', 'yourtheme_customize_register');


require get_template_directory() . '/inc/update-checker/plugin-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$myUpdateChecker = PucFactory::buildUpdateChecker(
    'https://github.com/username/repo/', // Yaha apna GitHub repo link daalo
    __FILE__, // Theme ka main file
    'my-custom-theme' // Theme slug (style.css me jo Text Domain diya hai)
);

// Agar private repo hai to access token bhi set karna hoga:
$myUpdateChecker->setAuthentication('github_personal_access_token');

// Agar sirf release tag hi use karna chahte ho to:
$myUpdateChecker->setBranch('main'); // ya 'master'


