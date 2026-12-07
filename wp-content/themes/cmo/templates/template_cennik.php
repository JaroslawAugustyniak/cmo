<?php

/**
 * Template Name: Cennik
 * 
 * 
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package K5
 */
global $page;
$parent = getParent();
get_header(); 
?>
<article id="post-<?php the_ID(); ?>" class="type-post">
<div class="container">
	<?php 
			if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
			}
			?>
        
	<div class="row post-header">
        <div class="col-md-5 valign-center">
            <header class="entry-header">
				<span class="h2"><?=$parent->post_title?></span>
				<?php the_title( '<h1 class="entry-title">', '</h1>' );?>
				<div class="content_poz">
                    <?php get_template_part( 'template-parts/template', 'dane_kontaktowe'); ?>         
                </div>
			</header><!-- .entry-header -->
        </div>
        <div class="col-md-7">
            <?php get_template_part( 'template-parts/template', 'gallery'); ?>
        </div>
    </div>
</div>


<div class="bg-grey">
<div class="container">
	<div class="row" id="cennik">
			<?php if( have_rows('blok_cennika') ): 
				while( have_rows('blok_cennika') ) : the_row();?>
                <div class="col-md-6 mb-3">
					<div class="blok_cennika">
							<?PHP 
                            echo $sub_header = get_sub_field('header');



                            if( have_rows('pozycje_cennika') ): 
								?>
								<div class="pozycje_cennika">
									<?php while( have_rows('pozycje_cennika') ) : the_row();
									$uwagi = get_sub_field('uwagi');
										?>
											<div class="item">
												<div class="item-product">
													<?=get_sub_field('produkt')?>
													
												</div>
												<div class="item-cena"><?=get_sub_field('cena')?>
												
												</div>
											</div>
											<?php if($uwagi): ?>
												<span class="uwagi"><?=$uwagi?></span>
											<?php endif;?>
										<?php endwhile; ?>    
								</div>
							<?php endif; ?>   

                        
                            
                        
						</div>
					</div>
                    <?php endwhile; ?>    
                <?php endif; ?>    
	</div>
	</div>




        </article>
<?php 


get_footer();
