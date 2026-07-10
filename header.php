<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<!-- header start  -->
	<header class="header">
		<div class="container">
			<div class="header-main">
				<div class="logo">
					<?php
						if ( has_custom_logo() ): ?>
							<?php the_custom_logo(); ?>

						<?php else: ?>

						<a href="<?php echo esc_url( home_url('/') ); ?>">

							<img 
								src="<?php echo esc_url( get_template_directory_uri() . "/assets/images/eventproweb2logo1.png" ); ?>" 
								alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">

						</a>

					<?php endif; ?>
				</div>

				<?php get_template_part( 'template-parts/navigation' ); ?>
			</div>
		</div>
	</header><!-- header end  -->
