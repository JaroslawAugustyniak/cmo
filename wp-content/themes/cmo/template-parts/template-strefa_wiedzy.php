<?php
/**
 * Strefa wiedzy - slider artykułów (post_type=article).
 *
 * $args['target'] - ID poradni lub strony; domyślnie bieżący wpis.
 *                   Wartość 0 oznacza wszystkie artykuły.
 * $args['class']  - klasa tła sekcji.
 */
$current_id = get_queried_object_id();
$target     = isset( $args['target'] ) ? (int) $args['target'] : $current_id;
$class      = isset( $args['class'] ) ? $args['class'] : 'bg-lgrey';

$query = array(
	'post_type'   => 'article',
	'post_status' => 'publish',
	'numberposts' => 12,
	'exclude'     => array( $current_id ),
);
if ( $target ) {
	$query['meta_query'] = array(
		array(
			'key'     => 'kategoria_artykulu__specjalistyka',
			'value'   => '"' . $target . '"',
			'compare' => 'LIKE',
		),
	);
}

$articles = get_posts( $query );
if ( ! $articles ) {
	return;
}

// Nagłówki sekcji z bloków treści, te same co przed migracją artykułów.
$headers = array(
	32  => 4163, // Stomatologia
	446 => 705,  // Ginekologia
);
?>
<section id="news" class="<?= esc_attr( $class ) ?>">
	<div class="container">
		<?php
		if ( isset( $headers[ $target ] ) ) {
			echo get_field( 'tresc', $headers[ $target ] );
		} else {
			echo '<h2>' . esc_html__( 'Strefa wiedzy', 'cmo' ) . '</h2>';
		}
		?>
		<div class="row">
			<div class="col-md-12">
				<div class="slickSliderHolder">
					<div id="news-posts" class="slider-template-news slickSlider display_dots slick_nav" slick_per_page="4_4_2_1" slick_show_dots="0" slick_hide_arrows="0" fade="0">
						<?php foreach ( $articles as $article ) : ?>
							<div class="slide">
								<?php get_template_part( 'template-parts/news-item', '', $article->to_array() ); ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
