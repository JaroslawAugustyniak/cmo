<?php 
// pr($args); 
?>


<?php $template = 'horizontal'; ?>
<section id="badania-diag" class="<?=($args ? $args : 'bg-grey')?> <?=$template?>">


<div class="container">
        <div class="row">
            <div class="col-md-<?=$template=='horizontal'?5:12?>">
                <h2><?=get_field('badania_header', $args->ID);?></h2>
                <h3><?=get_field('badania_subheader', $args->ID);?></h3>
                <p><?=get_field('badania_description', $args->ID)?></p>
            </div>
            <div class="col-md-<?=$template=='horizontal'?7:12?>">

                <div class="d-none d-md-block">
                    <div id="badania">
                    <?php
                        if( have_rows('badania_lista', $args->ID) ):
                            // Loop through rows.
                            while( have_rows('badania_lista', $args->ID) ) : the_row();
    
    ?>
                            <div class="slide">
                                
                                <?php
                                $poz = get_sub_field('badanie');

                                $image = get_field('icona', $poz->ID);

                                $link = get_permalink($poz->ID);

                                ?>
                                <div class="badanie-item">
                                    <div class="content">
                                        <div class="imageHolder">
                                            <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                <img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                                            </a>
                                        </div>
                                            <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                <h4><?=$poz->post_title?></h4>
                                            </a>
                                            
                                            <a href="<?=$link?>"title="<?=$poz->post_title?>" class="read_more" ><?php esc_html_e( 'Read more', 'cmo' ); ?></a>
                                        </div>
                                </div>
                                
                                
                            </div>
                            
                            <?php
                        endwhile;
                        
                    endif;
                    
                    ?>
                    </div>
                </div>
                
                <div class="slickSliderHolder d-block d-md-none">
                <div id="badania-slider" class="slider-template-bd slickSlider display_dots slick_nav" slick_per_page="<?=$template=='horizontal'?'4_4_3_2':'6_6_3_2'?>" slick_show_dots="0" slick_hide_arrows="0" fade="0" variable_width="0">   
                    <?php
                        if( have_rows('badania_lista', $args->ID) ):
                            // Loop through rows.
                            while( have_rows('badania_lista', $args->ID) ) : the_row();
    
    ?>
                            <div class="slide">
                                
                                <?php
                                $poz = get_sub_field('badanie');

                                $image = get_field('icona', $poz->ID);

                                $link = get_permalink($poz->ID);

                                ?>
                                <div class="badanie-item">
                                    <div class="content">
                                        <div class="imageHolder">
                                            <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                <img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                                            </a>
                                        </div>
                                            <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                <h4><?=$poz->post_title?></h4>
                                                <?=get_field('opis_lista', $poz->ID)?>
                                            </a>
                                            
                                            <a href="<?=$link?>"title="<?=$poz->post_title?>" class="read_more" ><?php esc_html_e( 'Read more', 'cmo' ); ?></a>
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
    
    
    
    