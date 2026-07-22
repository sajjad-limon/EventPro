<?php
/**
 * The template for Banner content for EventPro theme
 *
 * This is the file that displays theme's banner content area.
 *
 * @package EventPro
 */

?>

<!-- Banner Section Area -->
<main class="banner">
	<div class="container">
		<div class="row">
			<div class="col-xs-12 col-md-12 banner-content">
					<h1 class="banner-title"> <?php echo esc_html__( 'Discover Amazing Events Near You' ); ?> </h1>
					<p> <?php echo esc_html__( 'From concerts to conferences — discover the best events happening around you.' ); ?> </p>
				<?php
					$get_page  = get_page_by_path( 'event-calendar' );
					$page_link = $get_page ? get_permalink( $get_page ) : home_url( '/' );

					printf( '<a class="banner-btn" href="%s"> %s </a>', esc_url( $page_link ), esc_html__( 'Explore Events', 'eventpro' ) );
				?>
			</div>
		</div>
	</div>
</main>