<?php
/**
 * The Category template for EventPro theme
 *
 * This is the template file for displaying Category page for the theme.
 *
 * @package EventPro
 */

?>

<?php do_action( 'eventpro_cat_page', single_cat_title( '', false ) ); ?>
<?php get_header(); ?>

<!-- Featued Section -->
<section class="featured">
	<div class="container">
		<h1 class="featured-text"> <?php esc_html_e( 'Category: ', 'eventpro' ) . single_cat_title(); ?> </h1>
		<div class="main-featured">
			<div class="row">

				<?php
				$category    = get_queried_object();
				$category_id = $category->term_id;

				$eventpro_args = new WP_Query(
					array(
						'post_type'      => 'event',
						'posts_per_page' => -1,
						'cat'            => $category_id,
					)
				);

				if ( $eventpro_args->have_posts() ) :

					while ( $eventpro_args->have_posts() ) :
						$eventpro_args->the_post();

						?>

						<div class="col-md-6 col-lg-4">
							<div class="featured-mother">
								<div class="featured-date">
									<div class="part-a">
										<h3>
											<?php echo esc_html( get_post_meta( get_the_ID(), 'evm_date', true ) ); ?>
										</h3>
										<h2>
											<?php echo esc_html( get_post_meta( get_the_ID(), 'evm_started', true ) ); ?>
										</h2>
									</div>
									<div class="part-b">
										<i class="fas fa-map-marker-alt"></i>
										<p>
											<?php echo esc_html( get_post_meta( get_the_ID(), 'evm_venue', true ) ); ?>
										</p>
									</div>
								</div>
								<div class="featured-image">
									<img src="<?php echo esc_url( get_the_post_thumbnail_url() ); ?>"
										alt="<?php echo esc_attr( get_the_title() ); ?>">
									<h1 class="text-image"><a href="<?php echo esc_url( get_the_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
									</h1>
								</div>
							</div>
						</div>
						<?php
					endwhile;
				else :
					?>
					<h3 class="text-center"><?php esc_html_e( 'No Events Available.', 'eventpro' ); ?></h3>
					<?php
				endif;
				wp_reset_postdata();
				?>

			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>