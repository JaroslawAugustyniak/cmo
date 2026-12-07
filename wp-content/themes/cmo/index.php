<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Inwenta
 */
$current_page = get_page_by_path($_SERVER['REQUEST_URI']);


get_header();

?>
	
	<main id="primary" class="site-main">

		<?php
		// die;
		if ( have_posts() ) :

			// get_template_part( 'template-parts/content', 'page' );

			if ( is_home() && ! is_front_page() ) :
				?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
				<?php
			
			endif;

			?>
			
			<div class="container">
				<?php 
					if ( function_exists('yoast_breadcrumb') ) {
						yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
						}
				?>
				<div class="news-posts row">
					<?php 
			
						/* Start the Loop */	
						while ( have_posts() ) :
							the_post();
							/*
							* Include the Post-Type-specific template for the content.
							* If you want to override this in a child theme, then include a file
							* called content-___.php (where ___ is the Post Type name) and that will be used instead.
							*/
							?>
								<?php get_template_part( 'template-parts/content-item', get_post_type() );?>
							

						<?php endwhile;

						?>
				</div>
				
				<?php
					
					global $wp_query;
					$big = 999999999; // A number larger than the number of posts
					$pagination = paginate_links(array(
						'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
						'format' => '?paged=%#%',
						'current' => max(1, get_query_var('paged')),
						'total' => $wp_query->max_num_pages,
						'prev_text' => '&laquo;',
						'next_text' => '&raquo;',
						'type' => 'array',
						'prev_next' => true,
						'mid_size' => 2,
					));

					if ($pagination) {
						echo '<ul id="pagination">';
						foreach ($pagination as $page) {
							echo '<li class="page-item">' . $page . '</li>';
						}
						echo '</ul>';
					}
					
					
					
					
					$content = $current_page->post_content;
					$content = apply_filters( 'the_content', $content );
					$content = str_replace( ']]>', ']]&gt;', $content );
					echo $content;
			
			
			


			
				?>


			</div>
			<?php 

			// the_posts_navigation();


		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->
		
	<!-- <?php get_template_part( 'template-parts/template', 'sections', $current_page);?>

	<div id="scroll" class="d-none">  
	<?php include (get_template_directory().'/images/scroll.svg');?>
	</div> -->

<?php
// get_sidebar();
get_footer();
