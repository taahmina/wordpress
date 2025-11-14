<?php
/*
Plugin Name: Social Media
Plugin URI: https://wdpf64.tech/
Description: This plugin adds a custom widget.
Version: 1.0
Author: IDB Round 54
Author URI: https://wdpf64.tech/
License: GPL2
*/

// The widget class
class Social_Widget extends WP_Widget {

	// Main constructor
	public function __construct() {
		parent::__construct(
			'my_social_widget',
			__( 'Social Media Widget', 'text_domain' ),
			array(
				'customize_selective_refresh' => true,
			)
		);
	}

	// The widget form (for the backend )
	public function form( $instance ) {

		// Set widget defaults
		$defaults = array(
			'link'    => '',
			'image_uri' =>'',
		);
		
		// Parse current settings with defaults
		extract( wp_parse_args( ( array ) $instance, $defaults ) ); ?>

    <p>
      <label for="<?php echo $this->get_field_id('link'); ?>">Link</label><br />
      <input type="text" name="<?php echo $this->get_field_name('link'); ?>" id="<?php echo $this->get_field_id('link'); ?>" value="<?php echo $instance['link']; ?>" class="widefat" />
    </p>
    <p class="image-div">
      <label for="<?php echo $this->get_field_id('image_uri'); ?>">Image</label><br />
      <input type="text" class="img wd_image_field" name="<?php echo $this->get_field_name('image_uri'); ?>" id="<?php echo $this->get_field_id('image_uri'); ?>" value="<?php echo $instance['image_uri']; ?>" />
      <input type="button" onclick="get_image()" class="select-img  wd_image_button" value="Select Image" />
    </p>

	<?php }

	// Update widget settings
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['link']    = isset( $new_instance['link'] ) ? wp_strip_all_tags( $new_instance['link'] ) : '';
		$instance['image_uri'] = $new_instance['image_uri'];
		return $instance;
	}

	// Display the widget
	public function widget( $args, $instance ) {

		extract( $args );

		// Check the widget options
		$link     = isset( $instance['link'] ) ? $instance['link'] : '';
		$image_uri   = isset( $instance['image_uri'] ) ? $instance['image_uri'] : '';

		// WordPress core before_widget hook (always include )
		echo $before_widget;
		// Display the widget
			// Display widget title if defined
			if ( $link ) {
				echo '<a href="'.$link.'"> <img src="'.$image_uri.'" width="32px" height="32px"></a>';
				//echo $before_title . $title . $after_title;
			}

		// WordPress core after_widget hook (always include )
		echo $after_widget;

	}

}

// Register the widget
function register_social_widget() {
	register_widget( 'Social_Widget' );
}
add_action( 'widgets_init', 'register_social_widget' );

// queue up the necessary js
function hrw_enqueue()
{
  wp_enqueue_style('thickbox');
  wp_enqueue_script('media-upload');
  wp_enqueue_script('thickbox');
  wp_register_script( 'jQuery', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js', null, null, true );
wp_enqueue_script('jQuery');
  // moved the js to an external file, you may want to change the path
  wp_enqueue_script('hrw', '/wp-content/plugins/social/script.js', array('jquery'),'1.0',true);
}
add_action('admin_enqueue_scripts', 'hrw_enqueue');