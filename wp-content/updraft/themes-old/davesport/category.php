<?php get_header(); ?>

<!--==============================
    Breadcumb
============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <ul class="breadcumb-menu">
                <li><a href="#">Home</a></li>
                <li><a href="#">Category</a></li>
                <li><?php single_cat_title(); ?></li>
            </ul>
        </div>
    </div>
<!--==============================
Team Area  
==============================-->
    <section class="space">
        <div class="container">
            <div class="row gy-30">
                <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                <div class="col-xl-3 col-lg-4 col-sm-6">
                    <div class="blog-style1">
                        <div class="blog-img">
                            <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                            <a data-theme-color="#59C2D6" href="#" class="category"><?php single_cat_title(); ?></a>
                        </div>
                        <h3 class="box-title-20"><a class="hover-line" href="#"><?php the_title(); ?></a></h3>
                        <div class="blog-meta">
                            <a href="#"><i class="far fa-user"></i>By - <?php the_author(); ?></a>
                            <a href="#">
                                <i class="fal fa-calendar-days"></i><?php echo human_time_diff(get_the_time('U'),current_time('timestamp')) . ' ago';?>
                            </a>
                        </div>
                    </div>
                </div>
                

    <?php endwhile; ?>

<?php else : ?>
    <p>No posts found in this category.</p>
<?php endif; ?>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
