<?php
/**
 * Template Name: Event Calendar
 *
 * The template for Event Calendar Page for EventPro theme
 *
 * This is the template file that contains EventPro theme's exclusive page Event Calendar page's contents, including modern event filtering system all contents.
 *
 * @package EventPro
 */

?>

<?php
get_header();

$eventpro_day_items      = apply_filters(
	'eventpro_day_items',
	get_terms(
		array(
			'taxonomy'   => 'week',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'DESC',
		)
	)
);
$eventpro_category_items = apply_filters( 'eventpro_cat_items', get_categories() );
$eventpro_month_items    = apply_filters(
	'eventpro_month_items',
	get_terms(
		array(
			'taxonomy'   => 'month',
			'hide_empty' => false,
		)
	)
);
$eventpro_month_order    = array(
	'january'   => 1,
	'february'  => 2,
	'march'     => 3,
	'april'     => 4,
	'may'       => 5,
	'june'      => 6,
	'july'      => 7,
	'august'    => 8,
	'september' => 9,
	'october'   => 10,
	'november'  => 11,
	'december'  => 12,
);

?>

<!-- Event Categories Section -->
<section class="eventcalendar-all-button">
	<div class="container">

	<!-- search filter -->
	<input type="text" id="search_box" onkeyup="search()" placeholder="<?php echo esc_attr( 'Search Events...' ); ?>">

		<div class="row">
			<!-- Weeks Area -->
			<div class="col-xs-12 col-sm-12 col-md-12 filter-section">
				<div class="scrollToX">

					<?php

					if ( is_array( $eventpro_day_items ) ) {

						foreach ( $eventpro_day_items as $dti ) {
							printf( '<span class="filter date" data-type="date" data-value="%s"><a href="%s"> %s </a> </span>', esc_attr( $dti->slug ), esc_url( get_term_link( $dti->term_id ) ), esc_html( $dti->name ) );
						}
					}
					?>

				</div>
				<div class="clearFilter"></div>

				<!-- Category Area -->
				<div class="scrollToX indicator">

					<?php
					if ( is_array( $eventpro_category_items ) ) {

						foreach ( $eventpro_category_items as $cti ) {
							printf( '<span class="filter category" data-filter="%s" data-type="category" data-value="%s"><a href="%s"> %s </a> </span>', esc_attr( $cti->slug ), esc_attr( $cti->term_id ), esc_url( get_term_link( $cti->term_id ) ), esc_html( $cti->name ) );
						}
					}
					?>

				</div>
				<div class="clearFilter"></div>

				<!-- Months Area -->
				<div class="scrollToX">

					<?php
					if ( is_array( $eventpro_month_items ) ) {

						// sorting the months name as calendar wise.
						usort(
							$eventpro_month_items,
							function ( $input_a, $input_b ) use ( $eventpro_month_order ) {

								return $eventpro_month_order[ $input_a->slug ] <=> $eventpro_month_order[ $input_b->slug ];
							}
						);

						foreach ( $eventpro_month_items as $mti ) {
							printf( '<span class="filter month" data-filter="%s" data-type="month" data-value="%s"> <a href="%s" > %s </a> </span>', esc_attr( $mti->slug ), esc_attr( $mti->slug ), esc_url( get_term_link( $mti->term_id ) ), esc_html( $mti->name ) );
						}
					}
					?>

				</div>
				<div class="clearFilter"></div>
			</div>
		</div>

	</div>
</section>

<!--- Events Main Area -->
<section class="featured section-event">
	<div class="container">
	<div class="main-featured event-main">
		<div class="row">

		<?php
				$eventpro_args = new WP_Query(
					array(
						'post_type'      => 'event',
						'posts_per_page' => -1,
						'order'          => 'DESC',
					)
				);

				while ( $eventpro_args->have_posts() ) {
					$eventpro_args->the_post();
					?>

					<div class="col-xs-12 col-md-6 col-lg-4">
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
				}
				wp_reset_postdata();
				?>

				<div class="after-event-area">
					<p class="page-desc">
						<?php the_content(); ?>
					</p>
				</div>

			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>