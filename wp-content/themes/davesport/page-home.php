<?php get_header('');?>

        
<!--==============================
Blog Area  
==============================-->
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-xl-3">
                    <div class="row gy-4">
                        <?php
                        $category = get_queried_object();
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'champions-league-news', // category slug
                            'posts_per_page' => 1,
                            
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                        <div class="col-xl-12 col-sm-6 border-blog dark-theme img-overlay2">
                            <div class="blog-style3">
                                <div class="blog-img">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('large'); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="blog-content">
                                    <a class="category">Football</a>

                                    <h3 class="box-title-22">
                                        <a class="hover-line" href="#">
                                            <?php
                                            $title = get_the_title();
                                            $limit = 40; // number of characters

                                            if (mb_strlen($title) > $limit) {
                                                echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                            } else {
                                                echo esc_html($title);
                                            }
                                            ?>

                                        </a>
                                    </h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                        <a href="#">
                                            <i class="fal fa-calendar-days"></i>
                                            <?php echo get_the_date(); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>

                        <?php
                        $category = get_queried_object();
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'golf-news', // category slug
                            'posts_per_page' => 1,
                            
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                        <div class="col-xl-12 col-sm-6 border-blog dark-theme img-overlay2">
                            <div class="blog-style3">
                                <div class="blog-img">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('large'); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="blog-content">
                                    <a class="category">Golf</a>

                                    <h3 class="box-title-22">
                                        <a class="hover-line" href="#">
                                            <?php
                                            $title = get_the_title();
                                            $limit = 40; // number of characters

                                            if (mb_strlen($title) > $limit) {
                                                echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                            } else {
                                                echo esc_html($title);
                                            }
                                            ?>

                                        </a>
                                    </h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                        <a href="#">
                                            <i class="fal fa-calendar-days"></i>
                                            <?php echo get_the_date(); ?>
                                        </a>
                                    </div>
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
                <div class="col-xl-6 mt-4 mt-xl-0">
                    <?php
                        $category = get_queried_object();
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'f1-news', // category slug
                            'posts_per_page' => 1,
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>
                    <div class="dark-theme img-overlay2">
                        <div class="blog-style3">
                            <div class="blog-img">
                                <img class="img-custom" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="">
                            </div>
                            <div class="blog-content">
                                <a class="category">F1</a>
                                <h3 class="box-title-30"><a class="hover-line" href="#">
                                    <?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                </div>
                <div class="col-xl-3 mt-35 mt-xl-0">
                    <div class="nav tab-menu indicator-active" role="tablist">
                        <button class="tab-btn active" id="nav-one-tab" data-bs-toggle="tab" data-bs-target="#nav-one" type="button" role="tab" aria-controls="nav-one" aria-selected="true">Darts</button>
                        <button class="tab-btn" id="nav-two-tab" data-bs-toggle="tab" data-bs-target="#nav-two" type="button" role="tab" aria-controls="nav-two" aria-selected="false">Boxing News</button>
                    </div>
                    <div class="tab-content">
                        <!-- Single item -->
                        <div class="tab-pane fade show active" id="nav-one" role="tabpanel" aria-labelledby="nav-one-tab">
                            <div class="row gy-4">
                                <?php
                                $category = get_queried_object();
                                $args = array(
                                    'post_type'      => 'post',
                                    'category_name'  => 'darts-news', // category slug
                                    'posts_per_page' => 3,
                                );

                                $query = new WP_Query($args);

                                if ($query->have_posts()) :
                                    while ($query->have_posts()) : $query->the_post();
                                ?>
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img class="custom-img-1" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a href="#" class="category">WSL News</a>
                                            <h3 class="box-title-18"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 20; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                            </div>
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
                        <!-- Single item -->
                        <div class="tab-pane fade" id="nav-two" role="tabpanel" aria-labelledby="nav-two-tab">
                            <div class="row gy-4">
                                <?php
                                $category = get_queried_object();
                                $args = array(
                                    'post_type'      => 'post',
                                    'category_name'  => 'boxing-news', // category slug
                                    'posts_per_page' => 3,
                                );

                                $query = new WP_Query($args);

                                if ($query->have_posts()) :
                                    while ($query->have_posts()) : $query->the_post();
                                ?>
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img class="custom-img-1" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a class="category">Premier League News</a>
                                            <h3 class="box-title-18"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 20; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                            </div>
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
                </div>
            </div>
        </div>
    </section>
    
<!--==============================
Blog Area  
==============================-->
    <section class="space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">Football</h2>
                </div>
                <div class="col-auto">
                    <div class="sec-btn">
                        <div class="filter-menu filter-menu-active1">
                            <button data-filter=".game" class="tab-btn active" type="button">News</button>
                            <button data-filter=".robotic" class="tab-btn" type="button">Match Previews</button>
                            <button data-filter=".NBA" class="tab-btn" type="button">Match Reports</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="filter-active-cat1">
                <div class="row filter-item active-filter game">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'premier-league-news',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Premier League News</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'premier-league-news', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Premier League News</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item robotic">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'premier-league-match-previews',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Premier League Match Previews</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'premier-league-match-previews', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Premier League Match Previews</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item NBA">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'premier-league-match-reports',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Premier League Match Reports</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'premier-league-match-reports', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Premier League Match Reports</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
            </div>
        </div>
    </section>



<!-- Champions League -->
<section class="space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">Boxing</h2>
                </div>
                <div class="col-auto">
                    <div class="sec-btn">
                        <div class="filter-menu filter-menu-active1">
                            <button data-filter=".game" class="tab-btn active" type="button">News</button>
                            <button data-filter=".robotic" class="tab-btn" type="button">Fight Reports</button>
                            <button data-filter=".NBA" class="tab-btn" type="button">Live Updates</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="filter-active-cat1">
                <div class="row filter-item active-filter game">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'boxing-news',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Boxing News</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'boxing-news', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Boxing News</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item robotic">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'boxing-fight-reports',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Boxing Fight Reports</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'boxing-fight-reports', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Boxing Fight Reports</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item NBA">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'boxing-live-updates',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img class="custom-image-3" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Boxing Live Updates</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'boxing-live-updates', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Boxing Live Updates</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
            </div>
        </div>
    </section>



<!-- Dart -->
<section class="space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">Darts</h2>
                </div>
                <div class="col-auto">
                    <div class="sec-btn">
                        <div class="filter-menu filter-menu-active1">
                            <button data-filter=".game" class="tab-btn active" type="button">News</button>
                            <button data-filter=".robotic" class="tab-btn" type="button">Results & Reports</button>
                            <button data-filter=".NBA" class="tab-btn" type="button">Darts Events</button>
<!-- 							<button data-filter=".NBA" class="tab-btn" type="button">Live Updates</button> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="filter-active-cat1">
                <div class="row filter-item active-filter game">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'darts-news',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Darts News</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'darts-news', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Darts News</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item robotic">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'darts-results-reports',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Darts Results Reports</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'darts-results-reports', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Darts Results Reports</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item NBA">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'darts-live-updates',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img class="custom-image-3" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Darts Live Updates</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'darts-live-updates', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Darts Live Updates</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
            </div>
        </div>
    </section>



<!-- Golf -->
<section class="space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">Golf</h2>
                </div>
                <div class="col-auto">
                    <div class="sec-btn">
                        <div class="filter-menu filter-menu-active1">
                            <button data-filter=".game" class="tab-btn active" type="button">PGA News</button>
                            <button data-filter=".robotic" class="tab-btn" type="button">European PGA News</button>
                            <button data-filter=".NBA" class="tab-btn" type="button">LIV.Golf News</button>
<!-- 							<button data-filter=".NBA" class="tab-btn" type="button">Live Updates</button> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="filter-active-cat1">
                <div class="row filter-item active-filter game">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'golf-pga-news',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Golf PGA News</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'golf-pga-news', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Golf PGA News</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item robotic">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'golf-european-pga-news',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">Golf European PGA News</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'golf-european-pga-news', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">Golf European PGA News</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item NBA">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'liv-golf-news',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img class="custom-image-3" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">LIV.Golf News</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'liv-golf-news', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">LIV.Golf News</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
            </div>
        </div>
    </section>


<!-- F1 -->
<section class="space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">F1</h2>
                </div>
                <div class="col-auto">
                    <div class="sec-btn">
                        <div class="filter-menu filter-menu-active1">
                            <button data-filter=".game" class="tab-btn active" type="button">F1 News</button>
                            <button data-filter=".robotic" class="tab-btn" type="button">F1 Events</button>
                            <button data-filter=".NBA" class="tab-btn" type="button">Live Updates</button>
<!-- 							<button data-filter=".NBA" class="tab-btn" type="button">Live Updates</button> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="filter-active-cat1">
                <div class="row filter-item active-filter game">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'f1-news',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">F1 News</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'f1-news', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">F1 News</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item robotic">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'f1-events',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">F1 Events</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'f1-events', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">F1 Events</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
                <div class="row filter-item NBA">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'f1-live-updates',   // category slug
                        'posts_per_page' => 1,        // only one post
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="col-xl-6 mb-35 mb-xl-0">
                        <div class="">
                            <div class="blog-style1 style-big">
                                <div class="blog-img">
                                    <img class="custom-image-3" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                    <a class="category">F1 Live Updates</a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40;

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    endif;
                    ?>

                    <div class="col-xl-6">
                        <div class="row gy-4">
                            <?php
                        $args = array(
                            'post_type'      => 'post',
                            'category_name'  => 'f1-live-updates', // category slug
							'offset' => 1, // skip the latest post
                            'posts_per_page' => 4,      // show 4 posts
                            'offset'         => 1,      // skip the latest post
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                            while ($query->have_posts()) : $query->the_post();
                        ?>

                            <div class="col-xl-6 col-sm-6 border-blog two-column">
                                <div class="blog-style1">
                                    <div class="blog-img">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                                        <a class="category">F1 Live Updates</a>
                                    </div>
                                    <h3 class="box-title-22"><a class="hover-line" href="#"><?php
                                        $title = get_the_title();
                                        $limit = 40; // number of characters

                                        if (mb_strlen($title) > $limit) {
                                            echo esc_html(mb_substr($title, 0, $limit)) . '...';
                                        } else {
                                            echo esc_html($title);
                                        }
                                        ?></a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i><?php the_author(); ?></a>
                                    <a href="#"><i class="fal fa-calendar-days"></i><?php echo get_the_date(); ?></a>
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
            </div>
        </div>
    </section>
<?php get_footer('');?>