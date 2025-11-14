<!-- footer -->
 <div class="footer-area">
	<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<div class="footer-box about-widget">
						<h2 class="widget-title">About us</h2>
						<p>Ut enim ad minim veniam perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae.</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box get-in-touch">
						<h2 class="widget-title">Get in Touch</h2>
						<ul>
							<li>34/8, East Hukupara, Gifirtok, Sadan.</li>
							<li>support@fruitkha.com</li>
							<li>+00 111 222 3333</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box pages">
						<h2 class="widget-title">Pages</h2>
						<?php /* footer menu navigation */
                                    wp_nav_menu( array(
                                    'theme_location' => 'bristy_footer_menu',
                                    'container' => false,
                                    'fallback_cb' => '',
                                    'menu_class' => '',
                                    
                                    ));
                                ?>	
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box subscribe">
						<h2 class="widget-title">Subscribe</h2>
						<p>Subscribe to our mailing list to get the latest updates.</p>
						<form action="index.html">
							<input type="email" placeholder="Email">
							<button type="submit"><i class="fas fa-paper-plane"></i></button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
 
	<!-- end footer -->
	
	
			<footer class="footer bg-dark bg-gradient text-primary py-5">
			<div class="container">
				<div class="row">
				<div class="col-lg-6 col-md-12">
				<?php if ( is_active_sidebar( 'new-widget-area' ) ) : ?>
														<figure class="footer-social-link">
															<?php dynamic_sidebar( 'new-widget-area' ); ?>
														</figure><!-- End .footer-payments -->
												
                                            <?php endif; ?>		
											</div>
										<div class="col-lg-6 col-md-12">
											<?php if ( is_active_sidebar( 'brand-widget-area' ) ) : ?>
														<figure class="footer-brand-link">
															<?php dynamic_sidebar( 'brand-widget-area' ); ?>
														</figure><!-- End .footer-payments -->
												
											<?php endif; ?>		
											</div>
</div>
</footer>

        
	<!-- end copyright -->
	
	<!-- jquery -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery-1.11.3.min.js"></script>
	<!-- bootstrap -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/bootstrap/js/bootstrap.min.js"></script>
	<!-- count down -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.countdown.js"></script>
	<!-- isotope -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.isotope-3.0.6.min.js"></script>
	<!-- waypoints -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/waypoints.js"></script>
	<!-- owl carousel -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/owl.carousel.min.js"></script>
	<!-- magnific popup -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.magnific-popup.min.js"></script>
	<!-- mean menu -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.meanmenu.min.js"></script>
	<!-- sticker js -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/sticker.js"></script>
	<!-- main js -->
	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/main.js"></script>
  <?php wp_footer(); ?>
</body>
</html>