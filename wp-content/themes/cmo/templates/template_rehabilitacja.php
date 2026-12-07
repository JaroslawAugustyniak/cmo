<?php

/**
 * Template Name: Rehabilitacja
 * 
 * 
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package K5
 */
global $page;

get_header(); 

$args = array(
    'post_type' => 'rehabilitacja',
    'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu
    'post_status' => 'publish'
);

$posts = get_posts($args);
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<?php get_template_part( 'template-parts/template', 'page_header' ); ?>

<section id="rehabilitacja" class="type-specialist">
    
<div class="page-content bg-grey">
	<div class="container">

	<div class="row">
			<div class="col-md-6 borderTop">
				<h3>
					<?php 
						
							esc_html_e( 'Rehabilitation is carried out as paid visits', 'cmo' ); 
						?>
				</h3>

			</div>
			<div class="col-md-6 borderTop">
				<div class="visit_kinds">


						<div class="visit_kind">
							<div class="header">
							<div class="visit_kind_icon">PLN</div> 
							
							<span><?php esc_html_e( 'Paid visit', 'cmo' ); ?></span>
							
							</div>
						</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12 borderTop pb-5 mb-3">
				<?=get_field('tresc', $page->ID)?>
			</div>
		</div>

		<div class="zakres-uslug row">
			<?php if( have_rows('zakres_uslug', $page->ID) ): ?>
                <?php while( have_rows('zakres_uslug', $page->ID) ) : the_row();
            
                            $title = get_sub_field('header');
                            $content = get_sub_field('description');

                ?>
					<div class="col-md-5"><h3><?=$title?></h3></div>
					<div class="offset-md-1 col-md-6 borderTop mt-3"><span class="header"><?=$content?></span></div>
				<?php endwhile; ?>    
            <?php endif; ?> 
			
		</div>
	</div>
</div>

</section>

<?php get_template_part( 'template-parts/template', 'doctors', 'bg-lgrey'); ?>
<?php get_template_part( 'template-parts/template', 'strefa_wiedzy', array( 'class' => 'bg-grey' ) ); ?>

</article>
<?php 


get_footer();
