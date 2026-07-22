<?php
/**
 * The Home Page template for EventPro theme
 *
 * This is the template file that displays EventPro theme's main home page content. This file contains all necessary sections and templates for display EventPro theme styles content organization.
 *
 * @package EventPro
 */

?>

<?php get_header(); ?>


<?php get_template_part( 'template-parts/banner' ); ?>


<?php get_template_part( 'template-parts/featured-section' ); ?>


<?php get_template_part( 'template-parts/upcoming-section' ); ?>


<?php get_template_part( 'template-parts/just-announced' ); ?>


<?php get_template_part( 'template-parts/most-popular' ); ?>

<!-- Page Link Button -->
<section class="page-link-section">
	<div class="container">
	<div class="row">
		<div class="col-md-12 main-button">
		<?php
			$get_page  = get_page_by_path( 'event-calendar' );
			$page_link = $get_page ? get_permalink( $get_page ) : home_url( '/' );

			printf( '<a class="event-button" href="%s"> %s </a>', esc_url( $page_link ), esc_html__( 'Event Calendar', 'eventpro' ) );
		?>
		</div>
	</div>
	</div>
</section>

<?php get_footer(); ?>