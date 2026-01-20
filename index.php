<?php
get_header();
?>

<main class="main">

    <!-- Blog Hero Section -->
    <section id="blog-hero" class="blog-hero section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="blog-grid">

                <?php
                $latest = new WP_Query([
                    'post_type' => 'post',
                    'posts_per_page' => 5,
                    'post_status' => 'publish'
                ]);

                $i = 0;

                if ($latest->have_posts()):
                    while ($latest->have_posts()):
                        $latest->the_post();
                        $i++;

                        // Get featured image (fallback image if missing)
                        $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                        if (!$image) {
                            $image = get_template_directory_uri() . '/assets/img/blog/default.jpg';
                        }

                        // Get first category
                        $category = get_the_category();
                        $cat_name = !empty($category) ? $category[0]->name : '';
                        ?>

                        <?php if ($i === 1): ?>
                            <!-- Featured Post (Large) -->
                            <article class="blog-item featured" data-aos="fade-up">
                                <img src="<?php echo esc_url($image); ?>" alt="<?php the_title_attribute(); ?>" class="img-fluid">

                                <div class="blog-content">
                                    <div class="post-meta">
                                        <span class="date"><?php echo get_the_date(); ?></span>
                                        <?php if ($cat_name): ?>
                                            <span class="category"><?php echo esc_html($cat_name); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <h2 class="post-title">
                                        <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                </div>
                            </article>

                        <?php else: ?>
                            <!-- Regular Post -->
                            <article class="blog-item" data-aos="fade-up" data-aos-delay="<?php echo ($i - 1) * 100; ?>">
                                <img src="<?php echo esc_url($image); ?>" alt="<?php the_title_attribute(); ?>" class="img-fluid">

                                <div class="blog-content">
                                    <div class="post-meta">
                                        <span class="date"><?php echo get_the_date(); ?></span>
                                        <?php if ($cat_name): ?>
                                            <span class="category"><?php echo esc_html($cat_name); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <h3 class="post-title">
                                        <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>
                                </div>
                            </article>
                        <?php endif; ?>

                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>

            </div>


        </div>

    </section><!-- /Blog Hero Section -->


    <!-- Featured Posts Section -->
    <section id="featured-posts" class="featured-posts section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Featured Posts</h2>
            <div><span>Check Our</span> <span class="description-title">Featured Posts</span></div>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="blog-posts-slider swiper init-swiper">
                <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 800,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": 3,
              "spaceBetween": 30,
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 20
                },
                "768": {
                  "slidesPerView": 2,
                  "spaceBetween": 20
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 30
                }
              }
            }
          </script>

                <div class="swiper-wrapper">
                    <?php
                    $posts = new WP_Query([
                        'post_type' => 'post',
                        'posts_per_page' => 10,
                        'post_status' => 'publish',
                        'orderby' => 'date',
                        'order' => 'asc'
                    ]);

                    if ($posts->have_posts()):
                        while ($posts->have_posts()):
                            $posts->the_post();

                            // Featured image (fallback)
                            $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                            if (!$image) {
                                $image = get_template_directory_uri() . '/assets/img/blog/default.jpg';
                            }
                            ?>

                            <div class="swiper-slide">
                                <div class="blog-post-item">

                                    <img src="<?php echo esc_url($image); ?>" alt="<?php the_title_attribute(); ?>">

                                    <div class="blog-post-content">

                                        <div class="post-meta">
                                            <span><i class="bi bi-person"></i>
                                                <?php the_author(); ?>
                                            </span>
                                            <span><i class="bi bi-clock"></i>
                                                <?php echo get_the_date(); ?>
                                            </span>
                                            <span><i class="bi bi-chat-dots"></i>
                                                <?php echo get_comments_number(); ?> Comments
                                            </span>
                                        </div>

                                        <h2>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_title(); ?>
                                            </a>
                                        </h2>

                                        <p>
                                            <?php echo wp_trim_words(get_the_excerpt(), 25); ?>
                                        </p>

                                        <a href="<?php the_permalink(); ?>" class="read-more">
                                            Read More <i class="bi bi-arrow-right"></i>
                                        </a>

                                    </div>

                                </div>
                            </div><!-- End slide item -->

                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>

                </div>

            </div>

        </div>

    </section><!-- /Featured Posts Section -->

</main><!-- End #main -->
<?php get_footer(); ?>