<?php 
// pr($args); 
?>

<?php if( have_rows('lekarze_lista', $args->ID) ): ?>
<section id="doc" class="<?=($args ? $args : 'bg-grey')?> <?=$template?>">


<div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2><?=get_field('lekarze_header', $args->ID);?></h2>
                <h3><?=get_field('lekarze_subheader', $args->ID);?></h3>
                <p><?=get_field('lekarze_description', $args->ID)?></p>
            </div>
            <div class="col-md-12">

                <div class="d-none d-md-block">
                    <div id="doctors">
                <?php 
                
                            // Loop through rows.
                            while( have_rows('lekarze_lista', $args->ID) ) : the_row();
    
                            $typ = get_sub_field('typ');
                            $header = get_sub_field('header');
                            $dni_przyjec = get_sub_field('dni_przyjec');
                            if($typ == 'doctor'): 
                            ?>
                            <div class="slide">
                                
                                <?php
                                
                                $doc = get_sub_field('lekarz');

                                $tit = get_field('tytul_naukowy', $doc->ID);
                                $specjalizacja = get_field('specjalizacja', $doc->ID);

                                $link = get_permalink($doc->ID);
                                


                                ?>
                                <div class="doc-item">
                                    <div class="content">
                                            <a href="<?=$link?>" title="<?=$tit?> <?=$doc->post_title?>">
                                                <div class="doctorImageHolder">   
                                                    <?php if ( has_post_thumbnail( $doc->ID ) ) : ?>
                                                        <div class="post-thumbnail">
                                                            <?= get_the_post_thumbnail( $doc->ID, 'post-thumbnail', array( 'alt' => trim( $tit . ' ' . $doc->post_title ) ) ) ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="post-thumbnail-empty"></div>
                                                    <?php endif; ?>
                                                    <h4><?=$tit?> <?=$doc->post_title?></h4>
                                                </div>
                                                <p><?=$specjalizacja?></p>
                                                <?php if($dni_przyjec): ?>
                                                <div class="godziny">

                                                            <div class="row">
                                                                <div class="item_name col-7"><span class="header"><?=$dni_przyjec?></span></div>
                                                            </div>
                                                           
                                                    </div>
                                                <?php endif; ?> 
                                                
                                            </a>
                                            
                                            <a href="<?=$link?>" title="<?=$tit?> <?=$doc->post_title?>" class="read_more" ><?php esc_html_e( 'Read more', 'cmo' ); ?></a>
                                        </div>
                                </div>
                            </div>
                            <?php elseif($typ == 'header'): ?>
                                <h3><?=$header?></h3>
                                <?php endif; ?>
                                
                                <?php
                        endwhile;
                        
                    
                    
                    ?>
                    </div>
                </div>
                
                <div class="slickSliderHolder d-block d-md-none">
                <div id="doc-slider" class="slider-template-poz slickSlider display_dots" slick_per_page="4_4_2_1" rows="2_2_4_4" slick_show_dots="0" slick_hide_arrows="0" fade="0" variable_width="0">   
                    <?php
                        
                            // Loop through rows.
                            while( have_rows('lekarze_lista', $args->ID) ) : the_row();
                            
                            $typ = get_sub_field('typ');
                            $header = get_sub_field('header');
                            if($typ == 'doctor'):
                            ?>
                            <div class="slide">
                                
                                <?php
                                
                                $doc = get_sub_field('lekarz');

                                $tit = get_field('tytul_naukowy', $doc->ID);
                                $specjalizacja = get_field('specjalizacja', $doc->ID);

                                $link = get_permalink($doc->ID);
                                ?>
                                <div class="doc-item">
                                    <div class="content">
                                            <a href="<?=$link?>" title="<?=$tit?> <?=$doc->post_title?>">
                                                <h4><?=$tit?> <?=$doc->post_title?></h4>
                                                <p><?=$specjalizacja?></p>
                                            </a>
                                            
                                            <a href="<?=$link?>" title="<?=$tit?> <?=$doc->post_title?>" class="read_more" ><?php esc_html_e( 'Read more', 'cmo' ); ?></a>
                                        </div>
                                </div>
                                
                                
                            </div>
                            <?php endif; ?>
                            
                            <?php
                        endwhile;
                       
                    
                    
                    ?>

        </div>
        </div>
    </div>
    </div>
    </section>
    <?php
    
endif;
    
    