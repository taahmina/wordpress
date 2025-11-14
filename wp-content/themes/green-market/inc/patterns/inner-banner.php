<?php 
/**
 * Header Inner Banner
 */
return array(
	'title'      => esc_html__( 'Inner Banner', 'green-market' ),
	'categories' => array( 'green-market', 'Inner Banner' ),
	'content'    => '<!-- wp:cover {"url":"' . esc_url( get_theme_file_uri( '/assets/images/banner.jpg' ) ) .'","id":134,"dimRatio":50,"overlayColor":"background","isUserOverlayColor":true,"focalPoint":{"x":0.46,"y":0.1},"minHeight":450,"minHeightUnit":"px","sizeSlug":"large","className":"banner-wrap","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-cover banner-wrap" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:450px"><img class="wp-block-cover__image-background wp-image-134 size-large" alt="" src="' . esc_url( get_theme_file_uri( '/assets/images/banner.jpg' ) ) .'" style="object-position:46% 10%" data-object-fit="cover" data-object-position="46% 10%"/><span aria-hidden="true" class="wp-block-cover__background has-background-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:post-title {"textAlign":"center","style":{"typography":{"fontSize":"60px"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}},"textColor":"foreground"} /--></div></div>
<!-- /wp:cover -->',
);