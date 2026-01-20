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
            <li class="breadcrumb-item"><a href="#">Category</a></li>
            <li class="breadcrumb-item active current"><?php the_category(', '); ?></li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1><?php the_title(); ?></h1>
        <p><?php the_excerpt(); ?></p>
      </div>
    </div><!-- End Page Title -->

    <div class="container">
      <div class="row">

        <div class="col-lg-12">

          <!-- Blog Details Section -->
          <section id="blog-details" class="blog-details section">
            <div class="container" data-aos="fade-up">

              <article class="article">

                <div class="hero-img" data-aos="zoom-in">
                  <?php
if ( has_post_thumbnail() ) {?>
  
                      <img src="<?php   the_post_thumbnail_url( 'full' );  ?>" alt="Featured blog image" class="img-fluid" loading="lazy">

    <?php
}
?>
                  <div class="meta-overlay">
                    <div class="meta-categories">
                      <a href="#" class="category"><?php the_category(', ');?></a>
                      <span class="divider">•</span>
                      <span class="reading-time"><i class="bi bi-clock"></i> 6 min read</span>
                    </div>
                  </div>
                </div>

                <div class="article-content" data-aos="fade-up" data-aos-delay="100">
                  <div class="content-header">
                    <h1 class="title"><?php the_title(); ?></h1>
<?php
// 1. Get the Author ID of the current post
$author_id = get_post_field( 'post_author', get_the_ID() );

// 2. Fetch details using that specific ID
$author_name = get_the_author_meta( 'display_name', $author_id );
$author_bio  = get_the_author_meta( 'description', $author_id );
$author_avatar = get_avatar( $author_id, 80, '', 'Author', array('class' => 'author-img') );
?>


                    <div class="author-info">
                      <div class="author-details">
                        <div class="info">
                          <h4><?php echo $author_name; ?></h4>
                          <span class="role">
                            <?php 
                echo  $author_bio 
            ?>
                          </span>
                        </div>
                      </div>
                      <div class="post-meta">
                        <span class="date"><i class="bi bi-calendar3"></i> <?php echo  get_the_date(); ?></span>
                        <span class="divider">•</span>
                        <span class="comments"><i class="bi bi-chat-text"></i> <?php comments_number(); ?></span>
                      </div>
                    </div>
                  </div>

                   <div class="content">
                    <?php the_content();?>
                   </div>

                  <div class="meta-bottom">
                    <div class="tags-section">
                      <h4>Related Topics</h4>
                      <div class="tags">
                       
                          <?php 
                          $categories = get_the_category();

                          if ($categories) {
                            ?>
                              <a href="<?php echo get_category_link($categories[0]->term_id); ?>" class="tag">
                              <?php
                              echo $categories[0]->name;
                              ?>
                              </a>
                          <?php
                          }
                          ?>
                        
                        

                      </div>
                    </div>
<?php 
  $current_url   = urlencode( get_permalink() );
  $current_title = urlencode( get_the_title() );
?>
<div class="share-section">
    <h4>Share Article</h4>
    <div class="social-links">
<!-- Twitter (X) - Using modern intent URL -->
        <a href="https://twitter.com<?php echo $current_title; ?>&url=<?php echo $current_url; ?>" 
           target="_blank" rel="noopener noreferrer nofollow" class="twitter">
           <i class="bi bi-twitter-x"></i>
        </a>

         <a href="https://www.facebook.com<?php echo $current_url; ?>" 
           target="_blank" rel="noopener noreferrer nofollow" class="facebook">
           <i class="bi bi-facebook"></i>
        </a>

        <!-- LinkedIn -->
        <a href="https://www.linkedin.com<?php echo $current_url; ?>" 
           target="_blank" rel="nofollow" class="linkedin">
           <i class="bi bi-linkedin"></i>
        </a>

        <!-- Copy Link (Requires JavaScript) -->
        <a href="javascript:void(0);" class="copy-link" title="Copy Link" onclick="copyToClipboard()">
            <i class="bi bi-link-45deg"></i>
        </a>
    </div>
</div>

                   
                  </div>
                </div>

              </article>

            </div>
          </section><!-- /Blog Details Section -->


         
        </div>

   

      </div>
    </div>

  </main>
<?php get_footer(); ?>