<?php
/**
 * The header template for EventPro theme.
 *
 * This is the template file that displays all of the <head> tag contents and everything up until the site's main content. It also loads the site logo, navigation menu, and calls wp_head().
 *
 * @package EventPro
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Heading Content  -->
<header class="header">
	<div class="container">
		<div class="header-main">
			<div class="logo">
				<?php
				if ( has_custom_logo() ) :
					?>
						<?php the_custom_logo(); ?>

					<?php else : ?>

					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">

						<img
						src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/eventpro-web-logo.webp' ); ?>"
						alt="
						<?php
						echo esc_attr( get_bloginfo( 'name' ) );
						?>
						">

					</a>

				<?php endif; ?>
			</div>

			<?php get_template_part( 'template-parts/navigation' ); ?>

		</div>
	</div>
</header>