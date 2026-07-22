<?php
/**
 * The template for 404 Error page for EventPro theme
 *
 * This is the template file for displaying 404 error page's contents.
 *
 * @package EventPro
 */

the_post();
get_header();
?>


	<!-- 404 Error Content Area -->
	<section class="error-content-main">
		<div class="container">
			<div class="row">
				<div class="col-md-12 error-content-title">
					<h2> <?php esc_html_e( '404', 'eventpro' ); ?></h2>
					<h4> <?php esc_html_e( 'Not Found! The page you are trying to reach is not found on the server!', 'eventpro' ); ?></h4>
				</div>
			</div>
		</div>
	</section>

<?php get_footer(); ?>