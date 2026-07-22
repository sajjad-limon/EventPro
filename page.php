<?php
/**
 * The template for display pages for EventPro theme
 *
 * This is the template file that displays page views and contents of the theme pages.
 *
 * @package EventPro
 */

?>

<?php the_post(); ?>
<?php get_header(); ?>

<!-- Page View Content -->
<div class="page-view">

	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="page_title">
					<h2 class="mt-50 text-center">
						<?php esc_html( the_title() ); ?>
					</h2>
				</div>
			</div>
			<div class="col-md-12">
				<div class="page_content">
					<p class="mt-10 p-3 text-center">
						<?php esc_html( the_content() ); ?>
					</p>
				</div>
			</div>
		</div>
	</div>

</div>

<?php get_footer(); ?>