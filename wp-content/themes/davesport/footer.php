
<footer class="footer-wrapper footer-layout1" data-bg-src="<?php bloginfo('template_directory')?>/assets/img/bg/footer_bg_1.png">
        <div class="widget-area">
            <div class="container">
                <div class="row justify-content-between">
					
                    <div class="col-md-6 col-xl-3">
						<?php if(is_active_sidebar('footer1')) dynamic_sidebar('footer1'); ?>
                    </div>
					
					
                    <div class="col-md-6 col-xl-auto">		
                       <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Categories</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">			
									<?php
									wp_nav_menu([
									'theme_location' => 'footer_menu',
									'container'      => 'nav',
									'menu_class'     => 'footer-menu'
									]);
									?>
                                </ul>
                            </div>
                        </div> 
                    </div>
					

					<div class="col-md-6 col-xl-auto">
						<div class="widget footer-widget">
						<h3 class="widget_title">Recent Posts</h3>
						<div class="recent-post-wrap">
						<?php
						// Custom query to get 2 latest posts
						$recent_posts = new WP_Query(array(
						'posts_per_page' => 2,
						'post_status' => 'publish'
						));
						if($recent_posts->have_posts()) :
						while($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
						<div class="recent-post">
						<div class="media-img">
						<a href="<?php the_permalink(); ?>">
						<?php if(has_post_thumbnail()) {
						the_post_thumbnail('thumbnail');
						} else { ?>
						<img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/default-post.jpg" alt="Blog Image">
						<?php } ?>
						</a>
						</div>
						<div class="media-body">
						<h4 class="post-title">
						<a class="hover-line" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h4>
						<div class="recent-post-meta">
						<a href="#"><i class="fal fa-calendar-days"></i> <?php echo get_the_date('d M, Y'); ?></a>
						</div>
						</div>
						</div>
						<?php
						endwhile;
						wp_reset_postdata();
						endif;
						?>
						</div>
						</div>
                     </div>
					
					<div class="col-md-6 col-xl-3 address-09">
                       <?php if(is_active_sidebar('footer4')) dynamic_sidebar('footer4'); ?>
                    </div>


					
					
                </div>
            </div>
        </div>
        <div class="copyright-wrap">
            <div class="container">
                <div class="row jusity-content-between align-items-center">
                    <div class="col-lg-4">
                        <p class="copyright-text">Copyright <i class="fal fa-copyright"></i> 2025 <a href="#"></a>. All Rights Reserved.</p>
                    </div>
					
					
                    <div class="col-lg-8 ms-auto d-none d-lg-block">
                        <div class="footer-links">
                            <ul>
								
								
								<?php
wp_nav_menu([
    'theme_location' => 'copyright_menu',
    'menu_class' => 'footer-links-menu',
]);
?>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!--********************************
			Code End  Here 
	******************************** -->

    <!-- Scroll To Top -->
    <div class="scroll-top">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
        </svg>
    </div>

    <!--==============================
    All Js File
============================== -->
    <!-- Jquery -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/vendor/jquery-3.6.0.min.js"></script>
    <!-- Slick Slider -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/slick.min.js"></script>
    <!-- Bootstrap -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/bootstrap.min.js"></script>
    <!-- Magnific Popup -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/jquery.magnific-popup.min.js"></script>
    <!-- Counter Up -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/jquery.counterup.min.js"></script>
    <!-- Range Slider -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/jquery-ui.min.js"></script>
    <!-- Isotope Filter -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="<?php bloginfo('template_directory')?>/assets/js/isotope.pkgd.min.js"></script>
    <!-- Vimeo Player -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/vimeo_player.js"></script>

    <!-- Main Js File -->
    <script src="<?php bloginfo('template_directory')?>/assets/js/main.js"></script>





</body>

</html>

