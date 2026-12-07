<?php
/**
 * Template Name: Strefa wiedzy
 *
 * Stronicowana lista wszystkich artykułów.
 *
 * @package Inwenta
 */

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

// Przyszłe filtry (specjalizacja, autor) dokładamy tutaj jako meta_query.
$articles = new WP_Query(
	array(
		'post_type'      => 'article',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $paged,
	)
);
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="container">
		<?php
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
		}
		?>
		<header class="entry-header mt-5 mb-4">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<div class="excerpt"><?php the_content(); ?></div>
			<?php endwhile; ?>
		</header>

		<div class="row">
			<?php foreach ( $articles->posts as $item ) : ?>
				<div class="col-sm-6 col-lg-3 news-posts py-0 mb-4">
					<?php get_template_part( 'template-parts/news-item', '', $item->to_array() ); ?>
				</div>
			<?php endforeach; ?>
		</div>

		<?php
		$links = paginate_links(
			array(
				'base'      => trailingslashit( get_permalink( get_queried_object_id() ) ) . '%_%',
				'format'    => 'page/%#%/',
				'current'   => $paged,
				'total'     => $articles->max_num_pages,
				'prev_text' => '&laquo;',
				'next_text' => '&raquo;',
				'type'      => 'array',
			)
		);
		if ( $links ) :
			?>
			<nav class="d-flex justify-content-center gap-3 my-5" aria-label="Stronicowanie">
				<?php echo implode( '', $links ); ?>
			</nav>
		<?php endif; ?>
	</div>
</article>
<?php
get_footer();
