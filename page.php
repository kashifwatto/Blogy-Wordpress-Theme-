<?php get_header(); ?>

<main id="main">

  <!-- Hero Section -->
  <section class="page-hero d-flex align-items-center">
    <div class="container position-relative text-center" data-aos="fade-up" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h2><?php the_title(); ?></h2>
        </div>
      </div>
    </div>
  </section><!-- End Hero Section -->

  <!-- Page Content -->
  <section id="page-content" class="page-content section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          
          <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <div class="content" data-aos="fade-up" data-aos-delay="200">
              <?php if ( has_post_thumbnail() ) : ?>
                <div class="page-thumbnail mb-5 text-center">
                  <?php the_post_thumbnail( 'large', ['class' => 'img-fluid rounded'] ); ?>
                </div>
              <?php endif; ?>

              <div class="entry-content">
                <?php the_content(); ?>
              </div>
            </div>
          <?php endwhile; endif; ?>

        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>