<?php
get_header();
?>


<main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="#">Author</a></li>
            <li class="breadcrumb-item active current"><?php the_author(); ?></li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1><?php the_author(); ?></h1>
        <p><?php the_author_meta('description') ?></p>
      </div>
    </div><!-- End Page Title -->

    <!-- Author Profile Section -->
    <section id="author-profile" class="author-profile section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="author-profile-1">

          <div class="row">
            <!-- Author Info -->
            <div class="col-lg-4 mb-4 mb-lg-0">
              <div class="author-card" data-aos="fade-up">
               

                <div class="author-info">
                  <h2><?php the_author(); ?></h2>

                  <div class="author-bio">
                    <?php the_author_meta('description') ?>
                  </div>

                  <div class="author-stats d-flex justify-content-between text-center my-4">
                    <div class="stat-item">
                      <h4 data-purecounter-start="0" data-purecounter-end="<?php echo count_user_posts(get_the_author_meta('ID')) ?>" data-purecounter-duration="1" class="purecounter"></h4>
                      <p>Articles</p>
                    </div>
                    <div class="stat-item">
                      <h4 data-purecounter-start="0" data-purecounter-end="13" data-purecounter-duration="1" class="purecounter"></h4>
                      <p>Awards</p>
                    </div>
                    <div class="stat-item">
                      <h4 data-purecounter-start="0" data-purecounter-end="25" data-purecounter-duration="1" class="purecounter">K</h4>
                      <p>Followers</p>
                    </div>
                  </div>

                  <div class="social-links">
                    <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <!-- Author Content -->
            <div class="col-lg-8">
              <div class="author-content" data-aos="fade-up" data-aos-delay="200">
                <div class="content-header">
                  <h3>About Me</h3>
                </div>
                <div class="content-body">
                  <p>With over a decade of experience in technology journalism, I've had the privilege of witnessing and documenting the rapid evolution of our digital landscape. My work spans from in-depth analysis of artificial intelligence and its implications to hands-on reviews of the latest consumer technology.</p>

                  <div class="expertise-areas">
                    <h4>Areas of Expertise</h4>
                    <div class="tags">
                      <span>Artificial Intelligence</span>
                      <span>Cybersecurity</span>
                      <span>Smart Home Technology</span>
                      <span>Digital Privacy</span>
                      <span>Consumer Electronics</span>
                      <span>Future Tech Trends</span>
                    </div>
                  </div>

                  <div class="featured-articles mt-5">
                    <h4>Featured Articles</h4>
                    <?php
                    $args = array(
                        'author' => get_the_author_meta('ID'),
                        'posts_per_page' => 2,
                        'orderby' => 'date',
                        'order' => 'DESC'
                    );
                    $query = new WP_Query($args);
                    ?>  
                    
                    <div class="row g-4">
                        <?php if ($query->have_posts()) : ?>
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                    
                      <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <article class="article-card">
                          <div class="article-img">
                            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Article" class="img-fluid">
                          </div>
                          <div class="article-details">
                            <div class="post-category"><?php  the_category(', ') ?></div>
                            <h5><a href="#"><?php the_title(); ?></a></h5>
                            <div class="post-meta">
                              <span><i class="bi bi-clock"></i> <?php the_date(); ?></span>
                              <span><i class="bi bi-chat-dots"></i> <?php comments_number(); ?></span>
                            </div>
                          </div>
                        </article>
                      </div>

                    <?php endwhile; ?>
                    <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

        </div>

      </div>

    </section><!-- /Author Profile Section -->

  </main>
      
<?php get_footer(); ?>