<!DOCTYPE html>
<html <?php bloginfo('language_attributes'); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
		<?php is_front_page() || is_home() ? bloginfo("name") : wp_title(); ?>	
	</title>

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
					if (has_custom_logo()) {
						the_custom_logo();
					} else {
						echo "<a href=". home_url('/') ."> <img src=". esc_url(get_template_directory_uri() . "/assets/images/eventproweb2logo1.png"). "></a> ";
					}
					;
					?>
				</div>

				<?php get_template_part('template-parts/navigation'); ?>
			</div>
		</div>
	</header>
	<!-- header end  -->
