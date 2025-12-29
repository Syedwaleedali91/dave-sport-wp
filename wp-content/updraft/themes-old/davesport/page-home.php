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
                            'category_name'  => 'football', // category slug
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
                                    <a class="category">
                                        <?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?>
                                    </a>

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
                            'category_name'  => 'nba', // category slug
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
                                    <a class="category">
                                        <?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?>
                                    </a>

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
                            'category_name'  => 'cricket', // category slug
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
                                <a data-theme-color="#FF9500" href="#" class="category"><?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?>
                                </a>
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
                        <button class="tab-btn active" id="nav-one-tab" data-bs-toggle="tab" data-bs-target="#nav-one" type="button" role="tab" aria-controls="nav-one" aria-selected="true">NFL</button>
                        <button class="tab-btn" id="nav-two-tab" data-bs-toggle="tab" data-bs-target="#nav-two" type="button" role="tab" aria-controls="nav-two" aria-selected="false">MLB</button>
                    </div>
                    <div class="tab-content">
                        <!-- Single item -->
                        <div class="tab-pane fade show active" id="nav-one" role="tabpanel" aria-labelledby="nav-one-tab">
                            <div class="row gy-4">
                                <?php
                                $category = get_queried_object();
                                $args = array(
                                    'post_type'      => 'post',
                                    'category_name'  => 'nfl', // category slug
                                    'posts_per_page' => -1,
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
                                            <a data-theme-color="#FF9500" href="#" class="category"><?php
                                                $cats = get_the_category();
                                                echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                                ?>
                                        </a>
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
                                    'category_name'  => 'mlb', // category slug
                                    'posts_per_page' => -1,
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
                                            <a data-theme-color="#FF9500" href="#" class="category"><?php
                                                $cats = get_the_category();
                                                echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                                ?>
                                        </a>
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
    <div class="">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">Trending News</h2>
                </div>
                <div class="col-auto">
                    <div class="sec-btn">
                        <div class="icon-box">
                            <button data-slick-prev="#blog-slide1" class="slick-arrow default"><i class="far fa-arrow-left"></i></button>
                            <button data-slick-next="#blog-slide1" class="slick-arrow default"><i class="far fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row th-carousel" id="blog-slide1" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2">
                <?php
                    $category = get_queried_object();
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'news', // category slug
                        'posts_per_page' => -1,
                    );

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>
                <div class="col-sm-6 col-xl-4">
                    <div class="blog-style1">
                        <div class="blog-img">
                            <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="blog image">
                            <a data-theme-color="#00D084" href="#" class="category"><?php
                                    $cats = get_the_category();
                                    echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                    ?>
                            </a>
                        </div>
                        <h3 class="box-title-22"><a class="hover-line" href="#">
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
                <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
            </div>
        </div>
    </div><!--==============================
Blog Area  
==============================-->
    <section class="space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">NCCA</h2>
                </div>
                <div class="col-auto">
                    <div class="sec-btn">
                        <div class="filter-menu filter-menu-active1">
                            <button data-filter=".game" class="tab-btn active" type="button">NCCA</button>
                            <button data-filter=".robotic" class="tab-btn" type="button">Cricket</button>
                            <button data-filter=".NBA" class="tab-btn" type="button">NBA</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="filter-active-cat1">
                <div class="row filter-item active-filter game">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'category_name'  => 'ncca',   // category slug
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
                                    <a data-theme-color="#007BFF" href="#" class="category"><?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?></a>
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
                            'category_name'  => 'ncca', // category slug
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
                                        <a data-theme-color="#007BFF" href="#" class="category"><?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?></a>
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
                        'category_name'  => 'cricket',   // category slug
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
                                    <a data-theme-color="#007BFF" href="#" class="category"><?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?></a>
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
                            'category_name'  => 'cricket', // category slug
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
                                        <a data-theme-color="#007BFF" href="#" class="category"><?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?></a>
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
                        'category_name'  => 'nba',   // category slug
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
                                    <a data-theme-color="#007BFF" href="#" class="category"><?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?></a>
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
                            'category_name'  => 'nba', // category slug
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
                                        <a data-theme-color="#007BFF" href="#" class="category"><?php
                                        $cats = get_the_category();
                                        echo !empty($cats) ? esc_html($cats[0]->name) : '';
                                        ?></a>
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
    <!-- <div class="container">
        <a href="https://themeforest.net/user/themeholy/portfolio">
            <img src="<?php bloginfo('template_directory')?>/assets/img/ads/ads_1.jpg" alt="ads" class="w-100">
        </a>
    </div> -->
    <!--==============================
Blog Area  
==============================-->
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <h2 class="sec-title has-line">International News</h2>
                    <div class="row gy-4">
                        <div class="col-sm-6 border-blog two-column">
                            <div class="blog-style1">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_4_1.jpg" alt="blog image">
                                    <a data-theme-color="#FF9500" href="#" class="category">Cricket</a>
                                </div>
                                <h3 class="box-title-24"><a class="hover-line" href="#">Relaxation redefined, your beach Resort sanctuary</a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                    <a href="#"><i class="fal fa-calendar-days"></i>25 Mar, 2023</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 border-blog two-column">
                            <div class="blog-style1">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_4_2.jpg" alt="blog image">
                                    <a data-theme-color="#4E4BD0" href="#" class="category">NBA</a>
                                </div>
                                <h3 class="box-title-24"><a class="hover-line" href="#">Game on! Embrace the spirit of Competition them</a></h3>
                                <div class="blog-meta">
                                    <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                    <a href="#"><i class="fal fa-calendar-days"></i>23 Mar, 2023</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mt-35 mt-xl-0">
                    <div class="nav tab-menu indicator-active" role="tablist">
                        <button class="tab-btn active" id="nav2-one-tab" data-bs-toggle="tab" data-bs-target="#nav2-one" type="button" role="tab" aria-controls="nav2-one" aria-selected="true">Tranding</button>
                        <button class="tab-btn" id="nav2-two-tab" data-bs-toggle="tab" data-bs-target="#nav2-two" type="button" role="tab" aria-controls="nav2-two" aria-selected="false">Recent</button>
                        <button class="tab-btn" id="nav2-three-tab" data-bs-toggle="tab" data-bs-target="#nav2-three" type="button" role="tab" aria-controls="nav2-three" aria-selected="false">Popular</button>
                    </div>
                    <div class="tab-content">
                        <!-- Single item -->
                        <div class="tab-pane fade show active" id="nav2-one" role="tabpanel" aria-labelledby="nav2-one-tab">
                            <div class="row gy-4">
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_1.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#4E4BD0" href="#" class="category">NBA</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Fast breaks, slam dunks Basketball thrills.</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>25 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_2.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#00D084" href="#" class="category">Health</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Life, a canvas, paint your Masterpiece.</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>25 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_3.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#E7473C" href="#" class="category">NFL</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Fuel your fire, embrace NFL goals.</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>11 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Single item -->
                        <div class="tab-pane fade" id="nav2-two" role="tabpanel" aria-labelledby="nav2-two-tab">
                            <div class="row gy-4">
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_2.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#00D084" href="#" class="category">Health</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Life, a canvas, paint your Masterpiece.</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>11 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_3.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#E7473C" href="#" class="category">NFL</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Fuel your fire, embrace NFL goals.</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>14 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_4.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#59C2D6" href="#" class="category">Fashion</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Fashion is an art, express Yourself beautifully</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>17 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Single item -->
                        <div class="tab-pane fade" id="nav2-three" role="tabpanel" aria-labelledby="nav2-three-tab">
                            <div class="row gy-4">
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_3.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#E7473C" href="#" class="category">NFL</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Fuel your fire, embrace NFL goals.</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>26 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_4.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#59C2D6" href="#" class="category">Fashion</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Fashion is an art, express Yourself beautifully</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>24 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 border-blog">
                                    <div class="blog-style2">
                                        <div class="blog-img">
                                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2_5.jpg" alt="blog image">
                                        </div>
                                        <div class="blog-content">
                                            <a data-theme-color="#E8137D" href="#" class="category">NBA</a>
                                            <h3 class="box-title-20"><a class="hover-line" href="#">Tune in, turn up, and let the Music speak</a></h3>
                                            <div class="blog-meta">
                                                <a href="#"><i class="fal fa-calendar-days"></i>12 Mar, 2023</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- <div class="space dark-theme bg-title-dark">
        <div class="container">
            <h2 class="sec-title has-line">Latest Video Playlist</h2>
            <div class="row">
                <div class="col-xl-4 col-lg-2">
                    <div class="blog-tab" data-asnavfor=".blog-tab-slide">
                        <div class="tab-btn active">
                            <div class="blog-style2">
                                <div class="blog-img img-100">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_9.jpg" alt="blog image">
                                    <div class="icon"><i class="fal fa-waveform-lines"></i></div>
                                    <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#019D9E" href="#" class="category">Animals</a>
                                    <h3 class="box-title-20"><a class="hover-line" href="#">Cat-tastic updates, keeping you feline fine</a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="fal fa-calendar-days"></i>30 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="tab-btn ">
                            <div class="blog-style2">
                                <div class="blog-img img-100">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_10.jpg" alt="blog image">
                                    <div class="icon"><i class="fal fa-waveform-lines"></i></div>
                                    <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#00D084" href="#" class="category">Health</a>
                                    <h3 class="box-title-20"><a class="hover-line" href="#">Holistic Living: Balancing Mind, Body, and Soul</a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="fal fa-calendar-days"></i>27 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="tab-btn ">
                            <div class="blog-style2">
                                <div class="blog-img img-100">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_11.jpg" alt="blog image">
                                    <div class="icon"><i class="fal fa-waveform-lines"></i></div>
                                    <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#FF1D50" href="#" class="category">NFL</a>
                                    <h3 class="box-title-20"><a class="hover-line" href="#">Sweat and Success Tales of Dedication in NFL</a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="fal fa-calendar-days"></i>24 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="tab-btn ">
                            <div class="blog-style2">
                                <div class="blog-img img-100">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_12.jpg" alt="blog image">
                                    <div class="icon"><i class="fal fa-waveform-lines"></i></div>
                                    <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#007BFF" href="#" class="category">NCCA</a>
                                    <h3 class="box-title-20"><a class="hover-line" href="#">Tech Horizons Navigating the Digital Landscape</a></h3>
                                    <div class="blog-meta">
                                        <a href="#"><i class="fal fa-calendar-days"></i>18 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-10">
                    <div class="blog-tab-slide th-carousel" data-fade="true" data-slide-show="1" data-md-slide-show="1">
                        <div class="">
                            <div class="blog-style8">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_9_1.jpg" alt="blog image">
                                    <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#">Cat-tastic updates, keeping you feline fine</a></h3>
                                <div class="blog-meta">
                                    <a data-theme-color="#019D9E" href="#" class="category">Animals</a>
                                    <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                    <a href="#"><i class="fal fa-calendar-days"></i>14 Mar, 2023</a>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <div class="blog-style8">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_9_2.jpg" alt="blog image">
                                    <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#">Holistic Living: Balancing Mind, Body, and Soul</a></h3>
                                <div class="blog-meta">
                                    <a data-theme-color="#00D084" href="#" class="category">Health</a>
                                    <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                    <a href="#"><i class="fal fa-calendar-days"></i>28 Mar, 2023</a>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <div class="blog-style8">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_9_3.jpg" alt="blog image">
                                    <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#">Sweat and Success Tales of Dedication in NFL</a></h3>
                                <div class="blog-meta">
                                    <a data-theme-color="#FF1D50" href="#" class="category">NFL</a>
                                    <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                    <a href="#"><i class="fal fa-calendar-days"></i>26 Mar, 2023</a>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <div class="blog-style8">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_9_4.jpg" alt="blog image">
                                    <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                                </div>
                                <h3 class="box-title-30"><a class="hover-line" href="#">Tech Horizons Navigating the Digital Landscape</a></h3>
                                <div class="blog-meta">
                                    <a data-theme-color="#007BFF" href="#" class="category">NCCA</a>
                                    <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                    <a href="#"><i class="fal fa-calendar-days"></i>16 Mar, 2023</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!--==============================
Blog Area  
==============================-->
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <div class="row align-items-center">
                        <div class="col">
                            <h2 class="sec-title has-line">Popular News</h2>
                        </div>
                        <div class="col-auto">
                            <div class="sec-btn">
                                <div class="filter-menu filter-menu-active">
                                    <button data-filter="*" class="tab-btn active" type="button">ALL</button>
                                    <button data-filter=".cat1" class="tab-btn" type="button">Football</button>
                                    <button data-filter=".cat2" class="tab-btn" type="button">Cricket</button>
                                    <button data-filter=".cat3" class="tab-btn" type="button">NFL</button>
                                    <button data-filter=".cat4" class="tab-btn" type="button">Fashion</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="filter-active">
                        <div class="border-blog2 filter-item cat1">
                            <div class="blog-style4">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_6_1.jpg" alt="blog image">
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#007BFF" href="#" class="category">Football</a>
                                    <h3 class="box-title-24"><a class="hover-line" href="#">From catwalk to campaigns, modeling news revealed Vibrant</a></h3>
                                    <p class="blog-text">Quisque eget ex rutrum, consequat odio in, tempor purus. Mauris neque quam, Tellentesque sit amet rutrum ut, gravida sit amet felis.</p>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                        <a href="#"><i class="fal fa-calendar-days"></i>15 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="border-blog2 filter-item cat4">
                            <div class="blog-style4">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_6_2.jpg" alt="blog image">
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#59C2D6" href="#" class="category">Fashion</a>
                                    <h3 class="box-title-24"><a class="hover-line" href="#">Explore, wander, immerse: let your Footballs paint stories of life</a></h3>
                                    <p class="blog-text">Quisque eget ex rutrum, consequat odio in, tempor purus. Mauris neque quam, Tellentesque sit amet rutrum ut, gravida sit amet felis.</p>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                        <a href="#"><i class="fal fa-calendar-days"></i>10 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="border-blog2 filter-item cat2">
                            <div class="blog-style4">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_6_3.jpg" alt="blog image">
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#FF9500" href="#" class="category">Cricket</a>
                                    <h3 class="box-title-24"><a class="hover-line" href="#">Vote with conviction, champion change Shape the destiny of Cricket</a></h3>
                                    <p class="blog-text">Quisque eget ex rutrum, consequat odio in, tempor purus. Mauris neque quam, Tellentesque sit amet rutrum ut, gravida sit amet felis.</p>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                        <a href="#"><i class="fal fa-calendar-days"></i>11 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="border-blog2 filter-item cat1">
                            <div class="blog-style4">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_6_4.jpg" alt="blog image">
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#007BFF" href="#" class="category">Football</a>
                                    <h3 class="box-title-24"><a class="hover-line" href="#">From catwalk to campaigns, modeling news Revealed get popular</a></h3>
                                    <p class="blog-text">Quisque eget ex rutrum, consequat odio in, tempor purus. Mauris neque quam, Tellentesque sit amet rutrum ut, gravida sit amet felis.</p>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                        <a href="#"><i class="fal fa-calendar-days"></i>14 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="border-blog2 filter-item cat3">
                            <div class="blog-style4">
                                <div class="blog-img">
                                    <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_6_5.jpg" alt="blog image">
                                </div>
                                <div class="blog-content">
                                    <a data-theme-color="#E7473C" href="#" class="category">NFL</a>
                                    <h3 class="box-title-24"><a class="hover-line" href="#">Embrace the grind, sweat, dedication Witness your NFL transformation.</a></h3>
                                    <p class="blog-text">Quisque eget ex rutrum, consequat odio in, tempor purus. Mauris neque quam, Tellentesque sit amet rutrum ut, gravida sit amet felis.</p>
                                    <div class="blog-meta">
                                        <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                                        <a href="#"><i class="fal fa-calendar-days"></i>22 Mar, 2023</a>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-xl-3 mt-35 mt-xl-0 mb-10 sidebar-wrap">
                    <div class="sidebar-area">
                        <!-- <div class="widget mb-30">
                            <div class="widget-ads">
                                <a href="https://themeforest.net/user/themeholy/portfolio">
                                    <img class="w-100" src="<?php bloginfo('template_directory')?>/assets/img/ads/siderbar_ads_1.jpg" alt="ads">
                                </a>
                            </div>
                        </div> -->
                        <div class="widget newsletter-widget2 mb-30" data-bg-src="<?php bloginfo('template_directory')?>/assets/img/bg/particle_bg_1.png">
                            <h3 class="box-title-24">Subscribe Our Newsletter</h3>
                            <form class="newsletter-form">
                                <input class="form-control" type="email" placeholder="Enter Email" required="">
                                <button type="submit" class="th-btn btn-fw">Subscribe Now</button>
                            </form>
                        </div>
                        <div class="nav tab-menu indicator-active" role="tablist">
                            <button class="tab-btn active" id="nav3-one-tab" data-bs-toggle="tab" data-bs-target="#nav3-one" type="button" role="tab" aria-controls="nav3-one" aria-selected="true">Top Rated</button>
                            <button class="tab-btn" id="nav3-two-tab" data-bs-toggle="tab" data-bs-target="#nav3-two" type="button" role="tab" aria-controls="nav3-two" aria-selected="false">Tranding</button>
                            <button class="tab-btn" id="nav3-three-tab" data-bs-toggle="tab" data-bs-target="#nav3-three" type="button" role="tab" aria-controls="nav3-three" aria-selected="false">Recent</button>
                        </div>
                        <div class="tab-content">
                            <!-- Single item -->
                            <div class="tab-pane fade show active" id="nav3-one" role="tabpanel" aria-labelledby="nav3-one-tab">
                                <div class="row gy-4">
                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_1.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#FF9500" href="#" class="category">Cricket</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Stay informed, Navigate the world</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>17 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#007BFF" href="#" class="category">Football</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Your beach resort Sanctuary.</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>15 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_3.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#00D084" href="#" class="category">NCCA</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Style your life news For modern living</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>27 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_4.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#4E4BD0" href="#" class="category">NBA</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Score big with the Latest NBA news.</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>18 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- Single item -->
                            <div class="tab-pane fade" id="nav3-two" role="tabpanel" aria-labelledby="nav3-two-tab">
                                <div class="row gy-4">
                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_2.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#007BFF" href="#" class="category">Football</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Your beach resort Sanctuary.</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>30 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_3.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#00D084" href="#" class="category">NCCA</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Style your life news For modern living</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>26 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_4.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#4E4BD0" href="#" class="category">NBA</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Score big with the Latest NBA news.</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>13 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_5.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#868101" href="#" class="category">Cricket</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Adventure awaits, seize the moment</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>19 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- Single item -->
                            <div class="tab-pane fade" id="nav3-three" role="tabpanel" aria-labelledby="nav3-three-tab">
                                <div class="row gy-4">
                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_3.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#00D084" href="#" class="category">NCCA</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Style your life news For modern living</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>29 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_4.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#4E4BD0" href="#" class="category">NBA</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Score big with the Latest NBA news.</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>29 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_5.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#868101" href="#" class="category">Cricket</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">Adventure awaits, seize the moment</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>30 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-md-6 border-blog">
                                        <div class="blog-style2">
                                            <div class="blog-img">
                                                <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_3_6.jpg" alt="blog image">
                                            </div>
                                            <div class="blog-content">
                                                <a data-theme-color="#868101" href="#" class="category">NBA</a>
                                                <h3 class="box-title-18"><a class="hover-line" href="#">brace yourself for thrilling adventure.</a></h3>
                                                <div class="blog-meta">
                                                    <a href="#"><i class="fal fa-calendar-days"></i>30 Mar, 2023</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <div class="space-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">Featured Post</h2>
                </div>
                <div class="col-auto">
                    <div class="sec-btn">
                        <div class="icon-box">
                            <button data-slick-prev="#blog-slide3" class="slick-arrow default"><i class="far fa-arrow-left"></i></button>
                            <button data-slick-next="#blog-slide3" class="slick-arrow default"><i class="far fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row th-carousel" id="blog-slide3" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1">
                <div class="col-sm-6 col-xl-4">
                    <div class="blog-style1">
                        <div class="blog-img">
                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_4_1.jpg" alt="blog image">
                            <a data-theme-color="#FF9500" href="#" class="category">Cricket</a>
                        </div>
                        <h3 class="box-title-24"><a class="hover-line" href="#">Relaxation redefined, your beach Resort sanctuary</a></h3>
                        <div class="blog-meta">
                            <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                            <a href="#"><i class="fal fa-calendar-days"></i>16 Mar, 2023</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <div class="blog-style1">
                        <div class="blog-img">
                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_4_2.jpg" alt="blog image">
                            <a data-theme-color="#4E4BD0" href="#" class="category">NBA</a>
                        </div>
                        <h3 class="box-title-24"><a class="hover-line" href="#">Game on! Embrace the spirit of Competition them</a></h3>
                        <div class="blog-meta">
                            <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                            <a href="#"><i class="fal fa-calendar-days"></i>26 Mar, 2023</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <div class="blog-style1">
                        <div class="blog-img">
                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_4_3.jpg" alt="blog image">
                            <a data-theme-color="#E7473C" href="#" class="category">NFL</a>
                        </div>
                        <h3 class="box-title-24"><a class="hover-line" href="#">Adventure awaits, let your Wanderlust guide you</a></h3>
                        <div class="blog-meta">
                            <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                            <a href="#"><i class="fal fa-calendar-days"></i>14 Mar, 2023</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <div class="blog-style1">
                        <div class="blog-img">
                            <img src="<?php bloginfo('template_directory')?>/assets/img/blog/blog_4_4.jpg" alt="blog image">
                            <a data-theme-color="#4E4BD0" href="#" class="category">NBA</a>
                        </div>
                        <h3 class="box-title-24"><a class="hover-line" href="#">Excellence in Football our Passion your success</a></h3>
                        <div class="blog-meta">
                            <a href="#"><i class="far fa-user"></i>By - Lorem</a>
                            <a href="#"><i class="fal fa-calendar-days"></i>28 Mar, 2023</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php get_footer('');?>