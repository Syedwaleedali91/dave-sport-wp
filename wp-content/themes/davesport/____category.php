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
                            'category_name'  => 'news-transfer	', // category slug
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
                            'category_name'  => 'world-cup-news', // category slug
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
                        <button class="tab-btn active" id="nav-one-tab" data-bs-toggle="tab" data-bs-target="#nav-one" type="button" role="tab" aria-controls="nav-one" aria-selected="true">Wsl News</button>
                        <button class="tab-btn" id="nav-two-tab" data-bs-toggle="tab" data-bs-target="#nav-two" type="button" role="tab" aria-controls="nav-two" aria-selected="false">News & Transfer</button>
                    </div>
                    <div class="tab-content">
                        <!-- Single item -->
                        <div class="tab-pane fade show active" id="nav-one" role="tabpanel" aria-labelledby="nav-one-tab">
                            <div class="row gy-4">
                                <?php
                                $category = get_queried_object();
                                $args = array(
                                    'post_type'      => 'post',
                                    'category_name'  => 'wsl-news', // category slug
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
                                    'category_name'  => 'news-transfer	', // category slug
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
                    <h2 class="sec-title has-line">Champions League – News</h2>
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
                        'category_name'  => 'champions-league-news', // category slug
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
    </div>
<!--==============================
Blog Area  
==============================-->
    <section class="space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="sec-title has-line">Breaking News</h2>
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
                        'category_name'  => 'football',   // category slug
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
<?php get_footer('');?>