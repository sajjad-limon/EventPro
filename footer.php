<?php
/**
 * The footer template for EventPro theme
 *
 * This is the template file that displays site footer content before closing body tag.
 *
 * @package EventPro
 */

?>
	<footer>
		<div class="container">
		<div class="main-footer">
			<div class="row">
			<div class="col-md-4 help-link">
				<h3><?php esc_html_e( 'HELPFUL LINKS', 'eventpro' ); ?></h3>

				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-left',
						'menu_id'        => 'footer-left',
					)
				);
				?>
			</div>

			<div class="col-md-4 download-images">
			<h2><?php esc_html_e( 'DOWNLOAD OUR APP!', 'eventpro' ); ?></h2>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/App-Store.webp' ); ?>" alt="download-app-store">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/play-store.webp' ); ?>" alt="dowload-google-play">
			</div>

			<div class="col-md-4">
				<form action="#">
				<div class="form-mother">
					<h2><?php esc_html_e( 'SUBSCRIBE', 'eventpro' ); ?></h2>
					<div class="email-add">
					<label for="email"><?php esc_html_e( 'Email Address', 'eventpro' ); ?></label>
					<br>
					<input type="email" name="email" class="email" id="email" value="">
					</div>
					<div class="first-name">
					<label for="name"><?php esc_html_e( 'First Name', 'eventpro' ); ?></label>
					<br>
					<input type="text" name="f-name" class="f-name" id="name" value="">
					</div>
					<div class="last-name">
					<label for="name"><?php esc_html_e( 'Last Name', 'eventpro' ); ?></label>
					<br>
					<input type="text" name="name" class="name" id="name" value="">
					</div>
					<button type="submit" class="submit-button"><?php esc_html_e( 'SUBSCRIBE', 'eventpro' ); ?></button>
				</div>
				</form>
			</div>

			</div>
		</div>
		</div>
	</footer> <!-- footer end  -->

	<footer class="footer-2">
		<div class="container">
		<div class="row">
			<div class="col-md-5 first-p">
			<?php
			if ( is_active_sidebar( 'footer-bottom-section' ) ) {
				dynamic_sidebar( 'footer-bottom-section' );
			}
			?>
			</div>
			<div class="col-md-7 second-p">
			<?php
			if ( is_active_sidebar( 'footer-bottom-right' ) ) {
				dynamic_sidebar( 'footer-bottom-right' );
			}
			?>
			</div>
		</div>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>