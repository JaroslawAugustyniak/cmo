<?php 

if(!$args):
    global $post;
    $args = $post;
endif; 
?>


<?php $template = get_field('poz_template', $args->ID); ?>
<section id="poz" class="bg-grey <?=$template?>">


<div class="container">
        <div class="row">
            <div class="col-md-<?=$template=='horizontal'?5:12?>">
                <h2><?=get_field('poz_header', $args->ID);?></h2>
                <h3><?=get_field('poz_header_2', $args->ID);?></h3>
                <p><?=get_field('poz_description', $args->ID)?></p>
            </div>
            <div class="col-md-<?=$template=='horizontal'?7:12?>">

                
                
            <div class="slickSliderHolder">
                <div id="poz-slider" class="slider-template-poz slickSlider display_dots slick_nav" slick_per_page="<?=$template=='horizontal'?'3_3_2_1':'5_5_4_1'?>" slick_show_dots="0" slick_hide_arrows="0" fade="0" variable_width="0">   
                    <?php
                        if( have_rows('lista_przychodni', $args->ID) ):
                            // Loop through rows.
                            while( have_rows('lista_przychodni', $args->ID) ) : the_row();
                            
                            ?>
                            <div class="slide">
                                
                                <?php
                                $poz = get_sub_field('przychodnia');

                                $image = get_field('zdjecie_lista', $poz->ID);

                                $link = get_permalink($poz->ID);

                                ?>
                                <div class="poz-item">
                                    <div class="imageHolder">
                                            <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                <img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                                            </a>
                                        </div>
                                        <div class="content">
                                            <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                <h4><?=$poz->post_title?></h4>
                                                <?=get_field('opis_lista', $poz->ID)?>
                                            </a>
                                            
                                            <a href="<?=$link?>"title="<?=$poz->post_title?>" class="read_more" ><?php esc_html_e( 'Check', 'cmo' ); ?></a>
                                        </div>
                                </div>
                                
                                
                            </div>
                            
                            <?php
                        endwhile;
                        
                    endif;
                    
                    ?>

        </div>
        </div>
    </div>
    </div>
    </section>
    <?php
    
    
    
    