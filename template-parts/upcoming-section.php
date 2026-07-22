<?php
/**
 * The template for Upcoming Events Sections for EventPro theme
 *
 * This is the template file for displaying the theme's Upcoming Events Section. The file contains all the stucture and condtions of the sections preferences.
 *
 * @package EventPro
 */

?>

<!-- Upcoming Section -->
<section class="upcoming">
	<div class="container">
		<div class="main-upcoming">
			<div class="row">
				<div class="col-md-12 border-1">
					<h1 class="upcoming-title"> <?php esc_html_e( 'UPCOMING', 'eventpro' ); ?> </h1>
				</div>

				<?php
					$upcoming_sections = array(
						array(
							'title'      => __( 'TODAY', 'eventpro' ),
							'term'       => 'today',
							'empty_text' => __( 'No Events Today', 'eventpro' ),
						),
						array(
							'title'      => __( 'THIS WEEKEND', 'eventpro' ),
							'term'       => 'this-weekend',
							'empty_text' => __( 'No Events This Weekend', 'eventpro' ),
						),
						array(
							'title'      => __( 'THIS WEEK', 'eventpro' ),
							'term'       => 'this-week',
							'empty_text' => __( 'No Events This Week', 'eventpro' ),
						),
					);
					foreach ( $upcoming_sections as $upcoming_section ) :
						?>
							<div class="col-xs-12 col-md-4 upcoming-text">
								<h2 class="weeks-title-text">
									<?php echo esc_html( $upcoming_section['title'] ); ?>
								</h2>

						<?php
						$eventpro_query_args  = array(
							'post_type'      => 'event',
							'posts_per_page' => 3,
							'category_name'  => 'upcoming',
							'tax_query'      => array(
								'relation' => 'AND',
								array(
									'taxonomy' => 'week',
									'field'    => 'slug',
									'terms'    => $upcoming_section['term'],
								),
							),
						);
						$eventpro_event_query = new WP_Query( $eventpro_query_args );
						if ( $eventpro_event_query->have_posts() ) :
							?>
						<ul class="upcoming-events-list">
							<?php
							while ( $eventpro_event_query->have_posts() ) :
								$eventpro_event_query->the_post();
								?>
									<li>
										<a href="<?php echo esc_url( get_the_permalink() ); ?>">
										<?php the_title(); ?>
										</a>
									</li>
								<?php
								endwhile;
							?>
						</ul>

							<?php
								$get_terms = get_term_by( 'slug', $upcoming_section['term'], 'week' );
								$term_link = get_term_link( $get_terms );
							?>
						<span class="list-events-arrow">
							<a href="<?php echo esc_url( $term_link ); ?>">
								<i class="fas fa-arrow-right" aria-hidden="true"></i>
							</a>
						</span>
							<?php
						else :
							?>
							<p><?php echo esc_html( $upcoming_section['empty_text'] ); ?></p>
							<span class="list-events-arrow">
								<i class="fas fa-arrow-right" aria-hidden="true"></i>
							</span>
							<?php
						endif;
						?>
						</div>
						<?php
					endforeach;
					wp_reset_postdata();
					?>
			</div>
		</div>
	</div>
</section>