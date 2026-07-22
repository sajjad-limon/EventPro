<?php
/**
 * The template for Event Single View for EventPro theme
 *
 * This is the template file for displaying Event's Single View. It contains all the contents and event information for a event.
 *
 * @package EventPro
 */

?>

<?php
do_action( 'eventpro_event_page', is_page() );
get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>

	<!-- Event Poster Section  -->
	<section class="single-banner">
		<div class="container">
			<div class="single-page-banner">
				<div class="row">
					<div class="col-md-12">
						<img src="<?php esc_attr( the_post_thumbnail() ); ?>" alt="">
						<h1>
							<?php esc_html( the_title() ); ?>
						</h1>
						<p><?php esc_html_e( 'Event Organizer: ', 'eventpro' ); ?>
							<?php echo esc_html( get_post_meta( get_the_ID(), 'evm_organizer', true ) ); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Event Information Section -->
	<div class="row detailsSection">
		<div class="col-md-2 col-lg-2">
		</div>
		<div class="eventInfo col-12 col-md-8">
			<div class="row">
				<div class="timeLocation col-12 col-sm-6 col-md-6">
					<div class="eventDateTime">
						<span class="fa fa-clock">
							<span class="tc-event-start short-date-format">
								<?php
								echo esc_html( get_field( 'event_date' ) );
								?>
							</span>
						</span>
					</div>
				</div>
				<div class="timeLocation col-12 col-sm-6 col-md-6">
					<div class="eventLocation">
						<span class="fas fa-map-marker-alt">
							<span class="tc-event-venue">
								<?php echo esc_html( get_post_meta( get_the_ID(), 'evm_venue', true ) ); ?> </span>
						</span>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-12 col-lg-2">
		</div>
	</div>

	<section class="single-text">
		<div class="container">
			<div class="single-text-section">
				<div class="row">
					<div class="col-md-12">
						<h3><span><?php esc_html_e( 'REFUND POLICY: ' ); ?></span><?php esc_html_e( 'NO REFUNDS' ); ?></h3>
						<p>
							<?php
							the_content();
							the_terms( get_the_ID(), 'week', '', '', '' );
							?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

<?php endwhile; ?>

<?php get_footer(); ?>