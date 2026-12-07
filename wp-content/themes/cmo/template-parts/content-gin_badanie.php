<?php

global $page;


$parent = getParent();
?>


<div class="type-specialist">
<div class="container" id="page-header">
            <?php 
			if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '</p><p id="breadcrumbs">','</p><p>' );
			}
			?>
        
	<div class="row post-header">
        <div class="col-md-5 valign-center">
            <header class="entry-header">
				<span class="h2"><?=$parent->post_title?></span>
				<?php the_title( '<h1 class="entry-title small-header">', '</h1>' );?>
                
                
                <div class="content mt-3"><?php the_excerpt(); ?></div>
                
                
			</header><!-- .entry-header -->
        </div>
        <div class="col-md-7">
            <?php get_template_part( 'template-parts/template', 'gallery'); ?>
		</div>
	</div>
    
</div>
<section id="zakres_uslug">
    <div class="container">

    
                        <?php 
                        if( have_rows('przygotowanie_do_badania', $post->ID) ):
                            // Loop through rows.
                            while( have_rows('przygotowanie_do_badania', $post->ID) ) : the_row();
    
                              
                                $title = get_sub_field('zakres_title');
                                $tresc = get_sub_field('zakres_tresc');

                                ?>
                                    <div class="item">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <h4><?=$title?></h4>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="tresc">
                                                    <?=$tresc?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                <?php                               

                            endwhile;
                        endif;
                        ?>
    </div>
</section>  


<?php get_template_part( 'template-parts/template', 'badania_ginekologiczne', 'bg-grey');?>

     




<?php 


