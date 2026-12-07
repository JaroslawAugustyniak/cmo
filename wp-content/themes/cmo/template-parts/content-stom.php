<?php

global $page;

$current_language = pll_current_language();
$parent_id = $current_language=='pl' ? 32 : 514;
$parent = get_post($parent_id);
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
                
                <?php if( have_rows('dni_przyjec') ): ?>
                <div class="godziny">
                        <?php while( have_rows('dni_przyjec') ) : the_row();
            
                            $sub_header = get_sub_field('dni');
                            $sub_value = get_sub_field('godziny');

                        ?>
                        
                            <div class="row">
                                <div class="item_name col-7"><span class="header"><?=$sub_header?></span></div>
                                <div class="item_value col-5"><?=$sub_value?></div>
                            </div>
                        
                        <?php endwhile; ?>    
                    </div>
                <?php endif; ?>    
                <div class="content mt-3"><?php the_content(); ?></div>
                
                
			</header><!-- .entry-header -->
        </div>
        <div class="col-md-7">
       	 	<?php get_template_part( 'template-parts/template', 'gallery'); ?>
		</div>
	</div>

</div>

<?php get_template_part( 'template-parts/template', 'doctors', 'bg-grey'); ?>

<?php get_template_part( 'template-parts/template', 'strefa_wiedzy', array( 'target' => 32, 'class' => 'bg-lgrey' ) ); ?>

     




<?php 


