<footer id="footer" class="footer">

  <div class="container footer-top">
    <div class="row gy-4">

      <div class="col-lg-4 col-md-6 footer-about">

        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo d-flex align-items-center">
          <span class="sitename"><?php echo esc_html(get_theme_mod('footer_logo_text', 'Blogy')); ?></span>
        </a>

        <div class="footer-contact pt-3">
          <p><?php echo esc_html(get_theme_mod('footer_address')); ?></p>
          <p><?php echo esc_html(get_theme_mod('footer_city')); ?></p>
          <p class="mt-3"><strong>Phone:</strong> <span><?php echo esc_html(get_theme_mod('footer_phone')); ?></span>
          </p>
          <p><strong>Email:</strong> <span><?php echo esc_html(get_theme_mod('footer_email')); ?></span></p>
        </div>

        <?php if (get_theme_mod('footer_social_enable', true)): ?>
          <div class="social-links d-flex mt-4">

            <?php foreach (['twitter', 'facebook', 'instagram', 'linkedin'] as $s):
              $link = get_theme_mod("footer_$s");
              if ($link): ?>
                <a href="<?php echo esc_url($link); ?>"><i
                    class="bi bi-<?php echo esc_attr($s === 'twitter' ? 'twitter-x' : $s); ?>"></i></a>
              <?php endif;
            endforeach; ?>

          </div>
        <?php endif; ?>

      </div>

      <?php for ($i = 1; $i <= 4; $i++): ?>
        <div class="col-lg-2 col-md-3 footer-links">
          <h4><?php echo esc_html(get_theme_mod("footer_menu_title_$i")); ?></h4>
          <ul>
            <?php
            wp_nav_menu([
              'menu' => get_theme_mod("footer_menu_$i"),
              'items_wrap' => '%3$s',
              'container' => false,
              'fallback_cb' => false
            ]);
            ?>
          </ul>
        </div>
      <?php endfor; ?>

    </div>
  </div>

  <div class="container copyright text-center mt-4">
    <p><?php echo wp_kses_post(get_theme_mod('footer_copyright')); ?></p>

    <div class="credits">
      <a href="<?php echo esc_url(get_theme_mod('footer_credit_link')); ?>">
        <?php echo esc_html(get_theme_mod('footer_credit_text')); ?>
      </a>
    </div>
  </div>

</footer>


<!-- Scroll Top -->
<?php //if (get_theme_mod('footer_scrollto_top', true)): ?>
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>
<?php // endif; ?>

<!-- Preloader -->

<div id="preloader"></div>
<?php wp_footer(); ?>
<script>
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert("Link copied to clipboard!");
    }).catch(err => {
        console.error('Could not copy text: ', err);
    });
}
</script>
</body>

</html>