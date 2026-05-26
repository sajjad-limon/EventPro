<?php
the_post();
get_header(); ?>


  <!-- 404 content main start -->
  <section class="error-content-main">
    <div class="container">
      <div class="row">
        <div class="col-md-12 error-content-title">
          <h2> <?php _e( "404" ); ?></h2>
          <h4> <?php _e( "Not Found! The page you are trying to reach is not found on the server!"); ?></h4>
      </div>
      </div>
    </div>
  </section>
  <!-- 404 content main end -->

<?php get_footer(); ?>