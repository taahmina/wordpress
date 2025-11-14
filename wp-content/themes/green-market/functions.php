<?php
/**
 * Green Market functions and definitions
 *
 * @package Green Market
 * @since 1.0
 */

if ( ! function_exists( 'green_market_support' ) ) :
	function green_market_support() {

		add_theme_support( 'html5', array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		add_theme_support( 'custom-background', apply_filters( 'green_market_custom_background', array(
            'default-color' => 'ffffff',
            'default-image' => '',
        )));
		
		add_theme_support( 'wp-block-styles' );

		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'green_market_support' );

/*-------------------------------------------------------------
 Enqueue Styles
--------------------------------------------------------------*/

if ( ! function_exists( 'green_market_styles' ) ) :
	function green_market_styles() {
		// Register theme stylesheet.
		wp_enqueue_style('green-market-style', get_stylesheet_uri(), array(), wp_get_theme()->get('version') );
		wp_enqueue_style('owl-carousel-css', get_template_directory_uri(). '/assets/css/owl.carousel.css');
		wp_enqueue_style('green-market-style-blocks', get_template_directory_uri(). '/assets/css/blocks.css');
		wp_enqueue_style('green-market-style-responsive', get_template_directory_uri(). '/assets/css/responsive.css');

		wp_enqueue_script( 'owl-carousel-js', get_theme_file_uri( '/assets/js/owl.carousel.js' ), array( 'jquery' ), true );
		wp_enqueue_script( 'wow-js', get_theme_file_uri( '/assets/js/wow.js' ), array( 'jquery' ), true );
		wp_enqueue_script( 'green-market-custom-js', get_theme_file_uri( '/assets/js/custom.js' ), array( 'jquery' ), true );
		
		wp_enqueue_style( 'animate-css', get_template_directory_uri().'/assets/css/animate.css' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'green_market_styles' );

// Add block patterns
require get_template_directory() . '/inc/block-patterns.php';

// TGM
require get_template_directory() . '/inc/tgm/tgm.php';

?>