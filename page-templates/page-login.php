<?php
/**
 * Template Name: Login Page
 *
 * The Login Page Template for EventPro theme
 *
 * This is the template that displays the theme's custom login page with its contents.
 *
 * @package EventPro
 */

if ( is_user_logged_in() ) {
	wp_safe_redirect( admin_url() );
} else {
	wp_safe_redirect( wp_login_url() );
}
