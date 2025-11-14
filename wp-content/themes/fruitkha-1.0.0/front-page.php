<?php get_header(); ?>

	<!-- hero area -->

<?php
	$slider_query = new WP_Query(array(
		'post_type' => 'slider',
		'posts_per_page' => -1,
	));

	if ($slider_query->have_posts()) : $i=0; ?>
		<?php while ($slider_query->have_posts()) : $slider_query->the_post();
				if (has_post_thumbnail()) {
					$image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
				}
?>
<div class="hero-area hero-bg <?= $i==0?"active" :"" ?>" style="background-image: url(<?= $image_url; ?>);">
		<div class="container">
			<div class="row">
				<div class="col-lg-9 offset-lg-2 text-center">
					<div class="hero-text">
						<div class="hero-text-tablecell">
							<p class="subtitle"><?php the_title(); ?></p>
							<h1><?= get_the_content(); ?></h1>
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<?php $i++; endwhile; ?>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>
		
	
	<!-- hero area -->



	<!-- features list section -->
	<div class="list-section pt-80 pb-80">
		<div class="container">
			<?php if ( is_active_sidebar( 'service-widget-area' ) ) : ?>
                        
                        <?php dynamic_sidebar( 'service-widget-area' ); ?>
			</div>
                    <?php endif; ?>

			<!--<div class="row">
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center">
						<div class="list-icon">
							<i class="fas fa-shipping-fast"></i>
						</div>
						<div class="content">
							<h3>Free Shipping</h3>
							<p>When order over $75</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center">
						<div class="list-icon">
							<i class="fas fa-phone-volume"></i>
						</div>
						<div class="content">
							<h3>24/7 Support</h3>
							<p>Get support all day</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="list-box d-flex justify-content-start align-items-center">
						<div class="list-icon">
							<i class="fas fa-sync"></i>
						</div>
						<div class="content">
							<h3>Refund</h3>
							<p>Get refund within 3 days!</p>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
	<!-- end features list section -->

	<!-- product section -->
	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text">Our</span> Products</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
					</div>
				</div>
			</div>
			

			<div class="row">
							<?php
                  $args = array(
                      'post_type'      => 'product',
                      'posts_per_page' => 10, // Number of products to show
                  );
                  $loop = new WP_Query($args);
                  if ($loop->have_posts()) :
                    while ($loop->have_posts()) : $loop->the_post(); global $product; ?>
                    <?php
                      $image_array = wp_get_attachment_image_src( $product->get_image_id(), 'medium' );
                    ?>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
                    <div>
                      <div class="product-item">
                        <div class="pi-img-wrapper">
                          <img src="<?= $image_array[0]; ?>" class="img-responsive" alt="Berry Lace Dress">
                          <div>
                            <a href="<?= $image_array[0]; ?>" class="btn btn-default fancybox-button">Zoom</a>
                            <a href="<?php the_permalink(); ?>" class="btn btn-default fancybox-fast-view">View</a>
                          </div>
                        </div>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="pi-price"><?php echo $product->get_price_html(); ?></div>
                        <?php
                                  echo apply_filters( 'woocommerce_loop_add_to_cart_link',
                                          sprintf( '<a href="%s" data-quantity="%s" class="btn btn-default add2cart %s" %s>%s</a>',
                                              esc_url( $product->add_to_cart_url() ),
                                              esc_attr( isset( $quantity ) ? $quantity : 1 ),
                                              esc_attr( implode( ' ', array_filter( [
                                                  'button',
                                                  'product_type_' . $product->get_type(),
                                                  $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                                              ] ) ) ),
                                              wc_implode_html_attributes( [
                                                  'data-product_id'  => $product->get_id(),
                                                  'data-product_sku' => $product->get_sku(),
                                                  'aria-label'       => $product->add_to_cart_description(),
                                                  'rel'              => 'nofollow'
                                              ] ),
                                              esc_html( $product->add_to_cart_text() )
                                          ),
                                      $product );
								?>
							</div>
						</div>
		</div>
	</div>
                      
						<?php endwhile;
							wp_reset_postdata();
						else :
							echo '<p>No products found</p>';
						endif;
						?>  
			</div>
		</div>
	</div>
	<!-- end product section -->

	<!-- cart banner section -->
	<section class="cart-banner pt-100 pb-100">
    	<div class="container">
        	<div class="row clearfix">
            	<!--Image Column-->
            	<div class="image-column col-lg-6">
                	<div class="image">
                    	<div class="price-box">
                        	<div class="inner-price">
                                <span class="price">
                                    <strong>30%</strong> <br> off per kg
                                </span>
                            </div>
                        </div>
                    	<img src="<?php echo get_template_directory_uri(); ?>/assets/img/a.jpg" alt="">
                    </div>
                </div>
                <!--Content Column-->
                <div class="content-column col-lg-6">
					<h3><span class="orange-text">Deal</span> of the month</h3>
                    <h4>Hikan Strwaberry</h4>
                    <div class="text">Quisquam minus maiores repudiandae nobis, minima saepe id, fugit ullam similique! Beatae, minima quisquam molestias facere ea. Perspiciatis unde omnis iste natus error sit voluptatem accusant</div>
                    <!--Countdown Timer-->
                    <div class="time-counter"><div class="time-countdown clearfix" data-countdown="2020/2/01"><div class="counter-column"><div class="inner"><span class="count">00</span>Days</div></div> <div class="counter-column"><div class="inner"><span class="count">00</span>Hours</div></div>  <div class="counter-column"><div class="inner"><span class="count">00</span>Mins</div></div>  <div class="counter-column"><div class="inner"><span class="count">00</span>Secs</div></div></div></div>
                	<a href="cart.html" class="cart-btn mt-3"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                </div>
            </div>
        </div>
    </section>
    <!-- end cart banner section -->

	<!-- testimonail-section -->
	<div class="testimonail-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-10 offset-lg-1 text-center">
					<div class="testimonial-sliders">
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="assets/img/avaters/avatar1.png" alt="">
							</div>
							<div class="client-meta">
								<h3>Saira Hakim <span>Local shop owner</span></h3>
								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="assets/img/avaters/avatar2.png" alt="">
							</div>
							<div class="client-meta">
								<h3>David Niph <span>Local shop owner</span></h3>
								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/avaters/avatar3.png" alt="">
							</div>
							<div class="client-meta">
								<h3>Jacob Sikim <span>Local shop owner</span></h3>
								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end testimonail-section -->
	
	<!-- advertisement section -->
	<div class="abt-section mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-12">
					<div class="abt-bg">
						<a href="https://www.youtube.com/watch?v=DBLlFWYcIGQ" class="video-play-btn popup-youtube"><i class="fas fa-play"></i></a>
					</div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="abt-text">
						<p class="top-sub">Since Year 1999</p>
						<h2>We are <span class="orange-text">Fruitkha</span></h2>
						<p>Etiam vulputate ut augue vel sodales. In sollicitudin neque et massa porttitor vestibulum ac vel nisi. Vestibulum placerat eget dolor sit amet posuere. In ut dolor aliquet, aliquet sapien sed, interdum velit. Nam eu molestie lorem.</p>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sapiente facilis illo repellat veritatis minus, et labore minima mollitia qui ducimus.</p>
						<a href="about.html" class="boxed-btn mt-4">know more</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end advertisement section -->
	
	<!-- shop banner -->
<!-- shop banner -->
	<section class="shop-banner">
    	<div class="container">
        	<h3>December sale is on! <br> with big <span class="orange-text">Discount...</span></h3>
            <div class="sale-percent"><span>Sale! <br> Upto</span>50% <span>off</span></div>
            <a href="shop.html" class="cart-btn btn-lg">Shop Now</a>
        </div>
    </section>
	<!-- end shop banner -->
	<!-- latest news -->
	<div class="latest-news pt-150 pb-150">
		<div class="container">

			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text">Our</span> News</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
					</div>
				</div>
			</div>

			<div class="row">
					<?php
                        $blog_query = new WP_Query(array(
                            'post_type' => 'blog',
                            'posts_per_page' => -1,
                        ));

                        if ($blog_query->have_posts()) : ?>
                            <?php while ($blog_query->have_posts()) : $blog_query->the_post();
                                    if (has_post_thumbnail()) {
                                        $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                                    }
                     ?>
				<div class="col-lg-4 col-md-6">
					
					<div class="single-latest-news">
						<a href="<?= get_the_permalink() ?>"><img src="<?= $image_url; ?>" alt="blog news"></a>
						<div class="news-text-box">
							<h3><a href="<?php the_title(); ?>"></a></h3>
							<p class="excerpt"><a href="<?= get_the_permalink() ?>"><?= get_the_content(); ?></a></p>
						</div>
					</div>
								</div>
					
					 <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>
			  </div>
		 
					
				
		
					<div class="row">
						<div class="col-lg-12 text-center">
							<a href="news.html" class="boxed-btn">More News</a>
						</div>
					</div>
		</div>
	</div>
	
	<!-- end latest news -->

	<!-- logo carousel -->
	<div class="logo-carousel-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="logo-carousel-inner">
						 <?php
                        $slider_query = new WP_Query(array(
                            'post_type' => 'brand',
                            'posts_per_page' => -1,
                        ));

                        if ($slider_query->have_posts()) : ?>
                            <?php while ($slider_query->have_posts()) : $slider_query->the_post();
                                    if (has_post_thumbnail()) {
                                        $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                                    }
                            ?>
							
						<div class="single-logo-item">
							<a href="<?= get_the_permalink() ?>"><img src="<?= $image_url; ?>" alt="Product"></a>
							
						</div>
						<?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>
                    
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
	<!-- end logo carousel -->

	<?php get_footer(); ?>