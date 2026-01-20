<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?php wp_title(); ?></title>

  <?php wp_head(); ?>
</head>

<body <?php body_class('index-page'); ?>>

  <header id="header" class="header position-relative">
    <div class="container-fluid container-xl position-relative">

      <div class="top-row d-flex align-items-center justify-content-between">

        <a href="<?php echo esc_url( home_url('/') ); ?>" class="logo d-flex align-items-end">

          <?php if ( get_theme_mod('header_logo') ) : ?>
            <img src="<?php echo esc_url( get_theme_mod('header_logo') ); ?>" alt="<?php bloginfo('name'); ?>">
          <?php else : ?>
            <h1 class="sitename"><?php bloginfo('name'); ?></h1><span>.</span>
          <?php endif; ?>

        </a>

        <div class="d-flex align-items-center">

          <?php if ( get_theme_mod('enable_social', true) ) : ?>
          <div class="social-links">

            <?php if ( get_theme_mod('social_facebook') ) : ?>
              <a href="<?php echo esc_url( get_theme_mod('social_facebook') ); ?>" class="facebook"><i class="bi bi-facebook"></i></a>
            <?php endif; ?>

            <?php if ( get_theme_mod('social_twitter') ) : ?>
              <a href="<?php echo esc_url( get_theme_mod('social_twitter') ); ?>" class="twitter"><i class="bi bi-twitter"></i></a>
            <?php endif; ?>

            <?php if ( get_theme_mod('social_instagram') ) : ?>
              <a href="<?php echo esc_url( get_theme_mod('social_instagram') ); ?>" class="instagram"><i class="bi bi-instagram"></i></a>
            <?php endif; ?>

          </div>
          <?php endif; ?>

          <?php if ( get_theme_mod('enable_search', true) ) : ?>
            <form class="search-form ms-4" method="get" action="<?php echo esc_url( home_url('/') ); ?>">
              <input type="text" name="s" placeholder="Search..." class="form-control">
              <button type="submit" class="btn"><i class="bi bi-search"></i></button>
            </form>
          <?php endif; ?>

        </div>
      </div>

    </div>

    <div class="nav-wrap">
      <div class="container d-flex justify-content-center position-relative">

        <nav id="navmenu" class="navmenu">
          <?php
          $menu_id = get_theme_mod( 'header_menu' );

          wp_nav_menu([
            'menu'           => $menu_id,
            'items_wrap'     => '<ul>%3$s</ul>',
            'container'      => false
          ]);
          ?>

          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

      </div>
    </div>

  </header>
