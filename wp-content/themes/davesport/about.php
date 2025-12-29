<?php
/*
Template Name: About Page
*/
get_header(); 
?>



    <div class="breadcumb-wrapper">
        <div class="container">
			<ul class="breadcumb-menu">
			<li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
			<li><?php the_title(); ?></li>
			</ul>
        </div>
    </div>


   
   
   <?php 
$about = new WP_Query([
 'post_type' => 'about_section',
 'posts_per_page' => 1
]);
while($about->have_posts()): $about->the_post();
?>

<div class="space2" id="about-sec">
<div class="container">
<div class="row align-items-center">

<div class="col-xl-7 mb-30 mb-xl-0">
<div class="img-box1">

<div class="img1">
<img src="<?php the_field('about_image_1'); ?>" alt="">
</div>

<div class="img2">
<img src="<?php the_field('about_image_2'); ?>" alt="">
</div>

<a href="<?php the_field('about_video'); ?>" class="icon-btn popup-video">
<i class="fas fa-play"></i></a>

</div>
</div>

<div class="col-xl-5">
<div class="title-area mb-32">

<span class="sub-title">
    <?php the_field('about_subtitle'); ?>
</span>

<h2 class="sec-title2"><?php the_field('about_title'); ?></h2>

<p class="sec-text"><?php the_field('about_description'); ?></p>

</div>

<div class="checklist mt-n2 mb-35">
<ul>
<?php 
if(have_rows('about_checklist')):
while(have_rows('about_checklist')): the_row();
?>
<li><i class="far fa-check-circle"></i> 
<?php the_sub_field('item'); ?></li>
<?php endwhile; endif; ?>
</ul>
</div>

<a href="<?php the_field('about_btn_link'); ?>" class="th-btn">
<?php the_field('about_btn_text'); ?>
<i class="fas fa-arrow-up-right ms-2"></i>
</a>

</div>
</div>
</div>
</div>

<?php endwhile; wp_reset_postdata(); ?>








  
    <section class="cta-sec-1" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/img/bg/cta_bg_1.jpg">
        <div class="container space2">
            <div class="row text-center text-md-start align-items-center justify-content-md-between justify-content-center">
                <div class="col-lg-7 col-md-8 mb-40 mb-md-0">
                    <div class="title-area mb-0">
                        <span class="sub-title">Get consulting</span>
                        <h2 class="sec-title2 h1 text-white">Experience excellence our magazine's</h2>
                    </div>
                </div>
                <div class="col-md-auto">
                    <a href="contact.html" class="th-btn style3">Contact Us<i class="fas fa-arrow-up-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </section>


    <div class="counter-sec-1">
        <div class="container">
            <div class="counter-card-wrap">
                <div class="counter-card">
                    <h2 class="counter-card_number"><span class="counter-number">25</span>+</h2>
                    <span class="counter-card_text">Years Of Experience</span>
                </div>
                <div class="counter-card">
                    <h2 class="counter-card_number"><span class="counter-number">86</span>+</h2>
                    <span class="counter-card_text">Get Winning Award</span>
                </div>
                <div class="counter-card">
                    <h2 class="counter-card_number"><span class="counter-number">149</span>+</h2>
                    <span class="counter-card_text">Experience News Writer</span>
                </div>
                <div class="counter-card">
                    <h2 class="counter-card_number"><span class="counter-number">15</span>+</h2>
                    <span class="counter-card_text">Language Translator</span>
                </div>
            </div>
        </div>
    </div>



    <div class="space2">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">Company History</span>
                <h2 class="sec-title2">Great Company History</h2>
            </div>
            <div class="story-box-area" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/img/normal/story_bg_1.svg">
                <div class="story-box-wrap">
                    <div class="story-box">
                        <div class="box-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/normal/story_1.jpg" alt="Image">
                        </div>
                        <div class="box-content">
                            <h3 class="box-title">We Start Company</h3>
                            <p class="box-text">Forward-thinking and venture born from a vision to Create positive </p>
                        </div>
                    </div>
                    <div class="story-year">1990</div>
                </div>
                <div class="story-box-wrap">
                    <div class="story-box">
                        <div class="box-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/normal/story_2.jpg" alt="Image">
                        </div>
                        <div class="box-content">
                            <h3 class="box-title">We Start Company</h3>
                            <p class="box-text">Forward-thinking and venture born from a vision to Create positive </p>
                        </div>
                    </div>
                    <div class="story-year">1994</div>
                </div>
                <div class="story-box-wrap">
                    <div class="story-box">
                        <div class="box-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/normal/story_3.jpg" alt="Image">
                        </div>
                        <div class="box-content">
                            <h3 class="box-title">We Start Company</h3>
                            <p class="box-text">Forward-thinking and venture born from a vision to Create positive </p>
                        </div>
                    </div>
                    <div class="story-year">2000</div>
                </div>
                <div class="story-box-wrap">
                    <div class="story-box">
                        <div class="box-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/normal/story_4.jpg" alt="Image">
                        </div>
                        <div class="box-content">
                            <h3 class="box-title">We Start Company</h3>
                            <p class="box-text">Forward-thinking and venture born from a vision to Create positive </p>
                        </div>
                    </div>
                    <div class="story-year">2010</div>
                </div>
                <div class="story-box-wrap">
                    <div class="story-year">End</div>
                </div>
            </div>
        </div>
    </div>
    




<?php get_footer('');?>