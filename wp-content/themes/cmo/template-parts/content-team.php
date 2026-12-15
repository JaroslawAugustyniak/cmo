<?php

global $post;

$current_language = pll_current_language();
$parent_id = $current_language=='pl' ? 438 : 440;
$parent = get_post($parent_id);

$cennik_link = get_field('cennik_link', $post->ID);
$link_do_zapisow_online = get_field('link_do_zapisow_online', $post->ID);



$poradnie = get_field('lista_przychodni', $post->ID); 
$currPoradnia = NULL;
$telPoradnia = NULL;
if(isset($poradnie[0])):
    $currPoradnia = get_post($poradnie[0]['przychodnia']->ID);
    $telPoradnia = get_field('telefony', $currPoradnia->ID);

    $nrTelefonu = $telPoradnia[0]['numer'];
endif;
		

?>


<div class="type-team">
<div class="container">
            <?php 
			if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '</p><p id="breadcrumbs">','</p><p>' );
			}
			?>
        
	<div class="row post-header">
        <div class="col-md-5">
            <header class="entry-header">
                <div class="doctorImageHolder">   
                    <?php cmo_post_thumbnail(); ?>
                </div>
				<span class="h2"><?=$parent->post_title?></span>
				<h1 class="entry-title small-header"><?=get_field('tytul_naukowy', $post->ID)?> <?=$post->post_title?></h1>
				<div class="excerpt"><?=get_field('specjalizacja', $post->ID);?></div>


                <ul class="buttons_cta">
                    <?php if(isset($cennik_link['url'])): ?><li><a href="<?=$cennik_link['url']?>" target="<?=$cennik_link['target']?>" rel="<?= $cennik_link['title'] ?>" title="<?= $cennik_link['title'] ?>"><?= $cennik_link['title'] ?></a></li>	
                    <?php endif; ?>

                    <?php if($currPoradnia): ?>
                    <li><a href="tel:+48<?=preg_replace('/\s+/u', '', (string) $nrTelefonu)?>" class="call">Zadzwoń<span class="hide_on_mobile">: +48 <?=$nrTelefonu?></span></a></li>
                    <?php else: ?>
                        <li><a href="tel:+48468321111" class="call">Zadzwoń<span class="hide_on_mobile">: +48 46 832 11 11</span></a></li>
                    <?php endif; ?>
					<?php if($link_do_zapisow_online): ?>
					<li class="register"><a href="<?=$link_do_zapisow_online['url']?>" target="_blank" class="call">E-Rejestracja</a></li>				
					<?php endif; ?>                    
				</ul>       
			</header><!-- .entry-header -->



            <?php
            // Poradnie, do których przypisany jest ten lekarz (repeater lekarze_lista w CPT specialist)
            $poradnie = array();
            $all = get_posts(array(
                'post_type'      => 'specialist',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            ));
            foreach ($all as $por) {
                if (!have_rows('lekarze_lista', $por->ID)) continue;
                while (have_rows('lekarze_lista', $por->ID)) : the_row();
                    $lek = get_sub_field('lekarz');
                    $lek_id = is_object($lek) ? $lek->ID : (int) $lek;
                    if ($lek_id === (int) $post->ID) {
                        $poradnie[] = $por;
                        break;
                    }
                endwhile;
            }
            ?>
            <div class="extended_info">
            <?php if ($poradnie): ?>
                    <div class="specialist">
                        <?php foreach ($poradnie as $por): ?>
                            
                                <?php get_template_part('template-parts/card', 'poradnia-small-doctor', array('post' => $por)); ?>
                            
                        <?php endforeach; ?>
                    </div>
                


            <?php endif; ?>
            <?php 
            $dni_przyjec = get_field('dni_przyjec', $post->ID);
            if($dni_przyjec): ?>
                <p>Dni przyjęć: <?=$dni_przyjec?>   </p>
            <?php endif; ?>
            <?php 
            $pacjenci = get_field('pacjenci', $post->ID);
            if($pacjenci): ?>
                <p>Pacjenci: <?=$pacjenci?>   </p>
            <?php endif; ?>
            </div>
            

        </div>
        <div class="col-md-7">
                <div class="content">
                    <?php the_content(); ?>
                </div>
                <?php if( have_rows('doswiadczenie_linia_czasu', $page->ID) ): ?>
                <div class="linia-czasu">
                        <?php while( have_rows('doswiadczenie_linia_czasu', $page->ID) ) : the_row();
                    
                                    $doswiadczenie_rok = get_sub_field('doswiadczenie_rok');
                                    $doswiadczenie_opis = get_sub_field('doswiadczenie_opis');

                            ?>
                            <div class="item">
                                <div class="rok"><?=$doswiadczenie_rok?></div>
                                <div class="desc"><?=$doswiadczenie_opis?></div>
                            </div>
                        <?php endwhile; ?>    
                    </div>
                    <?php endif; ?> 

            
		</div>
	</div>

	
</div>



<?php get_template_part( 'template-parts/template', 'poz_vertical_team', 'bg-lgrey' ); ?>
