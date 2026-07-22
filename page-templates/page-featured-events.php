<?php
/**
 * Template Name:  Featured Events
 *
 * The Featured Event Page Template for EventPro theme
 *
 * This is the template file that displays the theme's exclusive page Featured Events.
 *
 * @package EventPro
 */

?>

<?php
get_header();


if ( is_page( 'featured-events' ) ) {
	echo do_shortcode( '[featured_events]' );
}

get_footer();