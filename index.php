<?php
the_post();
get_header(); ?>


<div class="page_content">
  <div class="page_title">
    <h2 class="mt-20 text-center">
      <?php single_post_title(); ?>
    </h2>
  </div>
  <div class="page_content">
    <p class="mt-10 p-3 text-center">
    <?php esc_html_e('Veritatis hic possimus consequatur quae quaerat necessitatibus deserunt a ducimus.'); ?>
    </p>
  </div>
</div>
<?php get_footer(); ?>