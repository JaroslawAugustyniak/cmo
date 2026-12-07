<?php

/**
 * Template Name: Kontakt
 * 
 * 
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package K5
 */
global $page;

get_header(); 
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<div class="container">
	<?php 
			if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '</p><p id="breadcrumbs">','</p><p>' );
			}
			?>
        
	<div class="row post-header">
		<div class="col-md-5">
			<header class="entry-header">
			
				<?php the_title( '<h1 class="entry-title small-header">', '</h1>' );?>

                <div class="excerpt"><?php the_content();?></div>

                <div class="address"><div><?=get_field('tresc', $post->ID)?></div></div>
				<div class="telefony"><div><?=get_field('telefony', $post->ID)?></div></div>
				<div class="emaile"><div><?=get_field('emaile', $post->ID)?></div></div>
			</header><!-- .entry-header -->
		</div>
		<div class="col-md-7"> 
				<?= get_field('mapa')?>
			
		</div>
	</div>
</div>



<?php get_template_part( 'template-parts/template', 'poz');?>




        </article>
<?php 


get_footer();
