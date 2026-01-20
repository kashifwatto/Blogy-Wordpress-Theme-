<?php



add_action('wp_enqueue_scripts', 'custom_theme_enqueue_assets');

function custom_theme_enqueue_assets()
{



    /**
     * Google Fonts
     */
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Nunito:wght@200;300;400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    /**
     * Vendor CSS
     */
    $theme_uri = get_template_directory_uri(); // use get_stylesheet_directory_uri() in child themes

    wp_enqueue_style('bootstrap', $theme_uri . '/assets/vendor/bootstrap/css/bootstrap.min.css', array(), null);
    wp_enqueue_style('bootstrap-icons', $theme_uri . '/assets/vendor/bootstrap-icons/bootstrap-icons.css', array(), null);
    wp_enqueue_style('aos', $theme_uri . '/assets/vendor/aos/aos.css', array(), null);
    wp_enqueue_style('swiper', $theme_uri . '/assets/vendor/swiper/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('glightbox', $theme_uri . '/assets/vendor/glightbox/css/glightbox.min.css', array(), null);

    // Main CSS
    wp_enqueue_style(
        'theme-main',
        $theme_uri . '/assets/css/main.css',
        array('bootstrap'),
        wp_get_theme()->get('Version')
    );

    /**
     * Vendor JS (load in footer)
     */
    wp_enqueue_script('bootstrap-bundle', $theme_uri . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js', array(), null, true);
    wp_enqueue_script('php-email-form', $theme_uri . '/assets/vendor/php-email-form/validate.js', array(), null, true);
    wp_enqueue_script('aos-js', $theme_uri . '/assets/vendor/aos/aos.js', array(), null, true);
    wp_enqueue_script('swiper-js', $theme_uri . '/assets/vendor/swiper/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('purecounter', $theme_uri . '/assets/vendor/purecounter/purecounter_vanilla.js', array(), null, true);
    wp_enqueue_script('glightbox-js', $theme_uri . '/assets/vendor/glightbox/js/glightbox.min.js', array(), null, true);

    // Main JS
    wp_enqueue_script(
        'theme-main-js',
        $theme_uri . '/assets/js/main.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );

}

// register customize setting for header

function blogy_customize_header($wp_customize)
{

    // SECTION — Header Settings
    $wp_customize->add_section('blogy_header', array(
        'title' => __('Header Settings', 'blogy'),
        'priority' => 30
    ));

    /* =========================
       LOGO UPLOAD
    ==========================*/
    $wp_customize->add_setting('header_logo');
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'header_logo',
            array(
                'label' => __('Header Logo', 'blogy'),
                'section' => 'blogy_header'
            )
        )
    );

    /* =========================
       SOCIAL LINKS TOGGLE
    ==========================*/
    $wp_customize->add_setting('enable_social', array(
        'default' => true
    ));
    $wp_customize->add_control('enable_social', array(
        'label' => __('Show Social Links', 'blogy'),
        'section' => 'blogy_header',
        'type' => 'checkbox'
    ));

    /* =========================
       SOCIAL LINKS FIELDS
    ==========================*/
    $socials = [
        'facebook' => 'Facebook URL',
        'twitter' => 'Twitter URL',
        'instagram' => 'Instagram URL'
    ];

    foreach ($socials as $key => $label) {
        $wp_customize->add_setting("social_$key", array('default' => ''));
        $wp_customize->add_control("social_$key", array(
            'label' => __($label, 'blogy'),
            'section' => 'blogy_header',
            'type' => 'url'
        ));
    }

    /* =========================
       SEARCH TOGGLE
    ==========================*/
    $wp_customize->add_setting('enable_search', array(
        'default' => true
    ));
    $wp_customize->add_control('enable_search', array(
        'label' => __('Show Search Bar', 'blogy'),
        'section' => 'blogy_header',
        'type' => 'checkbox'
    ));

    // MENU SELECTOR
    $wp_customize->add_setting('header_menu', [
        'default' => '',
        'transport' => 'refresh'
    ]);

    $wp_customize->add_control('header_menu', [
        'label' => __('Header Menu', 'blogy'),
        'section' => 'blogy_header',
        'type' => 'select',
        'choices' => blogy_get_menus_for_customizer()
    ]);


}
add_action('customize_register', 'blogy_customize_header');

function blogy_get_menus_for_customizer()
{
    $menus = wp_get_nav_menus();
    $choices = [];

    if (!empty($menus)) {
        foreach ($menus as $menu) {
            $choices[$menu->term_id] = $menu->name;
        }
    }

    return $choices;
}


// register menu 

function blogy_register_menus()
{
    register_nav_menus([
        'primary_menu' => __('Primary Menu', 'blogy'),
    ]);
}
add_action('init', 'blogy_register_menus');
// allow user to add menu using customizer
add_theme_support('menus');


// register customzation settings for footer

function blogy_footer_customizer($wp_customize)
{

    $wp_customize->add_section('blogy_footer', [
        'title' => __('Footer Settings', 'blogy'),
        'priority' => 40
    ]);

    /* =======================
       ABOUT / CONTACT
    ======================= */
    $wp_customize->add_setting('footer_logo_text', ['default' => 'Blogy']);
    $wp_customize->add_control('footer_logo_text', [
        'label' => 'Footer Logo Text',
        'section' => 'blogy_footer',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_address', ['default' => 'A108 Adam Street']);
    $wp_customize->add_control('footer_address', [
        'label' => 'Address',
        'section' => 'blogy_footer',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_city', ['default' => 'New York, NY 535022']);
    $wp_customize->add_control('footer_city', [
        'label' => 'City / State Line',
        'section' => 'blogy_footer',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_phone', ['default' => '+1 5589 55488 55']);
    $wp_customize->add_control('footer_phone', [
        'label' => 'Phone',
        'section' => 'blogy_footer',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_email', ['default' => 'info@example.com']);
    $wp_customize->add_control('footer_email', [
        'label' => 'Email',
        'section' => 'blogy_footer',
        'type' => 'text'
    ]);

    /* =======================
       SOCIAL ICONS
    ======================= */
    $wp_customize->add_setting('footer_social_enable', ['default' => true]);
    $wp_customize->add_control('footer_social_enable', [
        'label' => 'Show Social Icons',
        'section' => 'blogy_footer',
        'type' => 'checkbox'
    ]);

    foreach ([
        'twitter' => 'Twitter URL',
        'facebook' => 'Facebook URL',
        'instagram' => 'Instagram URL',
        'linkedin' => 'LinkedIn URL'
    ] as $key => $label) {

        $wp_customize->add_setting("footer_$key");
        $wp_customize->add_control("footer_$key", [
            'label' => $label,
            'section' => 'blogy_footer',
            'type' => 'url'
        ]);
    }

    /* =======================
       FOOTER MENUS + HEADERS
    ======================= */

    for ($i = 1; $i <= 4; $i++) {

        $wp_customize->add_setting("footer_menu_title_$i", [
            'default' => "Footer Column $i"
        ]);

        $wp_customize->add_control("footer_menu_title_$i", [
            'label' => "Column $i Title",
            'section' => 'blogy_footer',
            'type' => 'text'
        ]);

        $wp_customize->add_setting("footer_menu_$i");
        $wp_customize->add_control("footer_menu_$i", [
            'label' => "Select Menu for Column $i",
            'section' => 'blogy_footer',
            'type' => 'select',
            'choices' => blogy_get_menus_for_customizer()
        ]);
    }

    /* =======================
       COPYRIGHT + CREDITS
    ======================= */
    $wp_customize->add_setting('footer_copyright', [
        'default' => '© Copyright Blogy — All Rights Reserved'
    ]);
    $wp_customize->add_control('footer_copyright', [
        'label' => 'Copyright Text',
        'section' => 'blogy_footer',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_credit_text', [
        'default' => 'Designed by BootstrapMade'
    ]);
    $wp_customize->add_control('footer_credit_text', [
        'label' => 'Credit Text',
        'section' => 'blogy_footer',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_credit_link', [
        'default' => 'https://bootstrapmade.com/'
    ]);
    $wp_customize->add_control('footer_credit_link', [
        'label' => 'Credit Link',
        'section' => 'blogy_footer',
        'type' => 'url'
    ]);

    $wp_customize->add_setting('footer_scrollto_top', ['default' => true]);
    $wp_customize->add_control('footer_scrollto_top', [
        'label' => 'Show Scroll to Top Button',
        'section' => 'blogy_footer',
        'type' => 'checkbox'
    ]);
    $wp_customize->add_setting('footer_prelaoder', ['default' => true]);
    $wp_customize->add_control('footer_prelaoder', [
        'label' => 'Show Preloader',
        'section' => 'blogy_footer',
        'type' => 'checkbox'
    ]);

}
add_action('customize_register', 'blogy_footer_customizer');




