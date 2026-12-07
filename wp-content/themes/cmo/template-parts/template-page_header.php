<div class="container">
	<?php 
			if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
			}


			$class= $args ? $args : '';

			?>
        
	<div class="row post-header ">
		<div class="col-md-5">
			<header class="entry-header">
				<?php the_title( '<h1 class="entry-title small-header">', '</h1>' );?>

				

				<div class="excerpt"><?php the_content();?></div>

				<div class="content">
                    <?php get_template_part( 'template-parts/template', 'dane_kontaktowe', $post); ?>         
                </div>
			</header><!-- .entry-header -->
		</div>
		<div class="col-md-7">
        	<?php get_template_part( 'template-parts/template', 'gallery'); ?>
    	</div>
    </div>		
</div>		
