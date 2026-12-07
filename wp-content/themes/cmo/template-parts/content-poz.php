<?php

global $page;

$current_language = pll_current_language();
$parent_id = $current_language=='pl' ? 30 : 424;    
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

<?php get_template_part( 'template-parts/template', 'doctors', 'bg-grey'); ?>
<?php get_template_part( 'template-parts/template', 'badania_diagnoztyczne', 'bg-lgrey'); ?>




<section id="zakres_uslug">
    <div class="container">

    
                        <?php 
                        if( have_rows('zakres_uslug_poz', $post->ID) ):
                            // Loop through rows.
                            while( have_rows('zakres_uslug_poz', $post->ID) ) : the_row();
    
                                $header = get_sub_field('zakres_header');
                                $opis = get_sub_field('zakres_opis');
                                $title = get_sub_field('zakres_title');
                                $tresc = get_sub_field('zakres_tresc');

                                ?>
                                    <div class="item">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <h3><?=$header?></h3>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="desc"><?=$opis?></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="usluga">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <h4><?=$title?></h4>
                                            </div>
                                            <div class="col-md-7 borderTop">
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
                                
<section id="mapa">
    <div class="container">
            <?= get_field('mapa')?>
    </div>
</section>

<section id="jak_zostac">
    <div class="container">
            <?= get_field('jak_zostac_naszym_pacjentem')?>
    </div>
</section>







<?php 


