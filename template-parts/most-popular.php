<?php
/**
 * The template for Popular Events Sections for EventPro theme
 *
 * This is the template file for displaying the theme's Popular Events Section. The file contains all the stucture and condtions of the sections preferences.
 *
 * @package EventPro
 */

?>

<!-- Most Popular Section -->
<section class="featured">
	<div class="container">
	<h1 class="featured-text"> <?php esc_html_e( 'Most Popular', 'eventpro' ); ?> </h1>
		<div class="main-featured">
			<div class="row">

				<?php

				// Retrieves the three most viewed events.
				// Uses post meta for view counts. Suitable for small to medium sites.
				$eventpro_args = new WP_Query(
					array(
						'post_type'      => 'event',
						'meta_key'       => 'wp_post_views_count',
						'orderby'        => 'meta_value_num',
						'order'          => 'DESC',
						'posts_per_page' => 3,
					)
				);

				while ( $eventpro_args->have_posts() ) :
					$eventpro_args->the_post();
					?>

					<div class="col-xs-12 col-md-6 col-lg-4">
						<div class="featured-mother">
							<div class="featured-date">
								<div class="part-a">
									<div class="part-a">
										<h3>
											<?php echo esc_html( get_post_meta( get_the_ID(), 'evm_date', true ) ); ?>
										</h3>
										<h2>
											<?php echo esc_html( get_post_meta( get_the_ID(), 'evm_started', true ) ); ?>
										</h2>
									</div>
								</div>
								<div class="part-b">
									<i class="fas fa-map-marker-alt"></i>
									<p> <?php echo esc_html( get_post_meta( get_the_ID(), 'evm_venue', true ) ); ?></p>
								</div>
							</div>
							<div class="featured-image">
								<img src="<?php echo esc_url( get_the_post_thumbnail_url() ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
								<h1 class="text-image"><a href="<?php echo esc_url( get_the_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
								</h1>
							</div>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
				?>

			</div>
		</div>
	</div>
</section>