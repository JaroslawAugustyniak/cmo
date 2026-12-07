<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Inwenta
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<div class="container">
	<?php 
			if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '</p><p id="breadcrumbs">','</p><p>' );
			}
			?>
        
	<div class="row post-header">
		<div class="col-md-6">
			<header class="entry-header">
			<?php $posttags = get_the_tags($post->ID);
			$tags = [];
			if ($posttags) {?>
				<ul class="tags">
					<?php foreach($posttags as $tag) { array_push($tags, $tag->name); ?>
						<li>#<?=$tag->name?></li>
					<?php } ?>
				</ul>
			<?php } 
				$categories = get_the_category();
    
				if (!empty($categories)) {
					// Display the first category
					$category = $categories[0];
					echo '<span class="h2">' . $category->name . '</span>';
				}
				?>

				<?php the_title( '<h1 class="entry-title">', '</h1>' );?>


				<div class="entry-meta row">
					<div class="col-md-6">
							<div class="user">
								<?php cmo_posted_by();?>
							</div>
							<div class="added">
								<?php
									echo date('d.m.Y', strtotime($post->post_date));
								?>
							</div>
					</div>
					<div class="col-md-6">
						<?php $czas = get_field('czas_na_przeczytanie'); ?>
						<?php if($czas){ ?>
						<div class="time_to_read">
									<?php esc_html_e( 'Time to read', 'cmo' ); ?>:
									<strong><?= $czas?> min</strong>
						</div>
						<?php } ?>
					</div>
				</div>

				<div class="excerpt d-none"><?php the_excerpt('<p>', '</p>');?></div>
			</header><!-- .entry-header -->
		</div>
		<div class="col-md-6">
			<?php get_template_part( 'template-parts/template', 'gallery'); ?>
		</div>
	</div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
        <div class="entry-content">
			<?php
			the_content(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'inwenta' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);

		
		?>

    	


		</div><!-- .entry-content -->




		
	</div>
	<?php if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
            ?>
    </div>
</div>




</article><!-- #post-<?php the_ID(); ?> -->
<?php get_template_part( 'template-parts/template', 'news_by_tags', $post ); ?>


