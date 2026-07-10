<?php get_header(); ?>


<?php get_template_part('template-parts/banner'); ?>


<?php get_template_part('template-parts/featured_section'); ?>


<?php get_template_part('template-parts/upcoming_section'); ?>


<?php get_template_part('template-parts/just_announced'); ?>


<?php get_template_part('template-parts/most_popular'); ?>

<section class="page-link-section">
  <div class="container">
    <div class="row">
      <div class="col-md-12 main-button">
        <?php
          $get_page  = get_page_by_path('event-calendar');
          $page_link = $get_page ? get_permalink($get_page) : home_url('/');

          printf('<a class="event-button" href="%s"> %s </a>', esc_url($page_link), esc_html__('Event Calendar', 'eventpro'));
        ?>
      </div>
    </div>
  </div>
</section> <!-- page link section end  -->

<?php get_footer(); ?>
