<footer><div class="wrap">
  <div class="fgrid">
    <a class="logo" href="<?php echo esc_url(ava_getHomeUrl()); ?>">
      <span class="crest" style="background:url(<?php echo esc_url(ava_getOption('club_logo')); ?>) center/contain no-repeat"></span>
      <span><b>AVA</b><small>Athleten-Vereinigung Alzenau 1899 e.V.</small></span>
    </a>
    <div>
      <h4><?php ava_e('Rechtliches'); ?></h4>
      <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'ava_footer_fallback']); ?>
    </div>
  </div>
  <div class="copy"><span><?php echo esc_html(ava_getOption('copy')); ?></span></div>
</div></footer>
<?php wp_footer(); ?>
</body></html>
