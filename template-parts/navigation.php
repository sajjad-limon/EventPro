<?php
/**
 * The template for Navigation Menu for EventPro theme
 *
 * This is the template file that displays navigation menus, control their position, and their styling.
 *
 * @package EventPro
 */

?>
<div class="open-nav-menu">
	<span></span>
</div>
<div class="menu-overlay">

</div>

<!-- Navigation Menu Area -->
<nav class="nav-menu">
	<div class="close-nav-menu">
		<i class="fa-solid fa-xmark"></i>
	</div>

	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'primary-menu',
			'menu_id'        => 'primary-menu',
			'menu_class'     => 'menu',
		)
	);
	?>

	<div class="sidebar-area">
		<?php
		if ( is_active_sidebar( 'header-section' ) ) {
			dynamic_sidebar( 'header-section' );
		}
		?>
	</div>
</nav>