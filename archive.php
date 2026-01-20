<?php
get_header();
?>


  <main class="main">

    <!-- Page Title -->
    <div class="page-title position-relative">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="#">Catagories</a></li>
            <li class="breadcrumb-item active current">
                <?php echo single_term_title(); ?>
            </li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1> <?php echo single_term_title(); ?></h1>
        <p><?php echo term_description(); ?></p>
      </div>
    </div><!-- End Page Title -->

    <div class="container">
      <div class="row">

        <div class="col-lg-12">

          <!-- Category Postst Section -->
          <section id="category-postst" class="category-postst section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
              <div class="row gy-4">

              <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?> 
                <div class="col-lg-4">
                  <article>

                    <div class="post-img">
                      <img src="<?php the_post_thumbnail_url(); ?>" alt="" class="img-fluid">
                    </div>

                    <p class="post-category"><?php echo get_the_category_list(', '); ?></p>

                    <h2 class="title">
                      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>

                    <div class="d-flex align-items-center">
                      <div class="post-meta"> 
                        <p class="post-author"> <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>"><?php the_author(); ?></a> </p>
                        <p class="post-date">
                          <time datetime="2022-01-01"><?php echo  get_the_date();  ?></time>
                        </p>
                      </div>
                    </div>

                  </article>
                </div>
                <?php endwhile; ?>
              <?php endif; ?>


               

              </div>
            </div>

          </section><!-- /Category Postst Section -->

       <section id="pagination-2" class="pagination-2 section">
    <div class="container">
        <div class="d-flex justify-content-center">
            <?php
            global $wp_query;
            $big = 999999999; // need an unlikely integer
            
            $pages = paginate_links( array(
                'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
                'format'    => '?paged=%#%',
                'current'   => max( 1, get_query_var('paged') ),
                'total'     => $wp_query->max_num_pages,
                'type'      => 'array',
                'prev_text' => '<i class="bi bi-chevron-left"></i>',
                'next_text' => '<i class="bi bi-chevron-right"></i>',
            ) );

            if ( is_array( $pages ) ) : ?>
                <ul>
                    <?php foreach ( $pages as $page ) : ?>
                        <li><?php echo $page; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</section>


        </div>

        

      </div>
    </div>

  </main>

      
<?php get_footer(); ?>