<?php

register_nav_menu( 'bristy_main_menu', __( 'header menu', 'fruitika' ) );
register_nav_menu( 'bristy_footer_menu', __( 'footer menu', 'fruitika' ) );

function bristy_logo_setup() {
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
}
add_action( 'after_setup_theme', 'bristy_logo_setup' );

function bristy_slider_post_type() {
    register_post_type('slider',
        array(
            'labels' => array(
                'name' => __('Sliders'),
                'singular_name' => __('Slider'),
            ),
            'public' => true,
            'has_archive' => false,
            'rewrite' => array('slug' => 'slider'),
            'supports' => array('title', 'thumbnail', 'editor'),
            'menu_icon' => 'dashicons-images-alt2',
        )
    );
}
add_action('init', 'bristy_slider_post_type');


function bristy_brand_post_type() {
    register_post_type('brand',
        array(
            'labels' => array(
                'name' => __('Brand_Sliders'),
                'singular_name' => __('Slider'),
            ),
            'public' => true,
            'has_archive' => false,
            'rewrite' => array('slug' => 'slider'),
            'supports' => array('title', 'thumbnail', 'editor'),
            'menu_icon' => 'dashicons-images-alt2',
        )
    );
}
add_action('init', 'bristy_brand_post_type');



function bristy_blog_post_type() {
    register_post_type('blog',
        array(
            'labels' => array(
                'name' => __('Blogs'),
                'singular_name' => __('Blog'),
            ),
            'public' => true,
            'has_archive' => false,
            'rewrite' => array('slug' => 'blog'),
            'supports' => array('title', 'thumbnail', 'editor'),
            'menu_icon' => 'dashicons-images-alt2',
        )
    );
}
add_action('init', 'bristy_blog_post_type');



function register_custom_widget_area() {
    register_sidebar(
                array(
                'id' => 'new-widget-area',
                'name' => esc_html__( 'Footer Social Area', 'theme-domain' ),
                'description' => esc_html__( 'Footer Social Area', 'theme-domain' ),
                'before_widget' => '<div id="%1$s" class="widget %2$s">',
                'after_widget' => '</div>',
                'before_title' => '<div class="widget-title-holder"><h3 class="widget-title">',
                'after_title' => '</h3></div>'
                ));
}
add_action( 'widgets_init', 'register_custom_widget_area' );


function register_service_widget_area() {
    register_sidebar(
                array(
                'id' => 'service-widget-area',
                'name' => esc_html__( 'Services', 'theme-domain' ),
                'description' => esc_html__( 'Services Area', 'theme-domain' ),
                'before_widget' => '<div id="%1$s" class="widget %2$s">',
                'after_widget' => '</div>',
                'before_title' => '<div class="widget-title-holder"><h3 class="widget-title">',
                'after_title' => '</h3></div>'
                ));
}
add_action( 'widgets_init', 'register_service_widget_area' );

function register_brand_widget_area() {
    register_sidebar(
                array(
                'id' => 'brand-widget-area',
                'name' => esc_html__( 'Brands', 'theme-domain' ),
                'description' => esc_html__( 'Brands Area', 'theme-domain' ),
                'before_widget' => '<div id="%1$s" class="widget %2$s">',
                'after_widget' => '</div>',
                'before_title' => '<div class="widget-title-holder"><h3 class="widget-title">',
                'after_title' => '</h3></div>'
                ));
}
add_action( 'widgets_init', 'register_brand_widget_area' );