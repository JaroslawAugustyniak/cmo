<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Inwenta
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<div class="header-size"></div>
	<header id="masthead" class="site-header">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'cmo' ); ?></a>
	<div class="container">
		<div class="row">
			<div class="col-sm-12 content header-content">

				
				<div class="site-branding">
					<?php
						the_custom_logo();
					?>
				</div><!-- .site-branding -->

				<nav id="site-navigation" class="main-navigation">
					<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"></button>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'primary-menu',
						)
					);
					?>

					
				</nav><!-- #site-navigation -->
				<div class="flex-end">
					<div class="search-holder">
						<div class="searchIcon" id="search-trigger">
							<svg focusable="false" aria-label="Search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24px"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path></svg>
						</div>
						<div class="search">
							<?= do_shortcode('[ivory-search id="58" title="AJAX Search Form"]') ?>
						</div>
					</div>
					<div class="pll">
						<?php pll_the_languages(['display_names_as'=>'slug']) ?>
					</div>

					<a href="#" id="djacc_trigger" class="djacc-trigger" alt="<?php esc_html_e( 'Display accessibility options', 'cmo' ); ?>"></a>
				</div>
			</div>
			</div>
		</div>
	</header><!-- #masthead -->
