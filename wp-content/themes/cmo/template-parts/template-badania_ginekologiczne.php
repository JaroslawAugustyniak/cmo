<?php 
// pr($args); 

$args2 = array(
    'post_type' => 'gin_badanie',
    'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu
);

$posts = get_posts($args2);
?>


<?php $template = 'horizontal'; ?>
<section id="badania-diag" class="<?=($args ? $args : 'bg-grey')?> <?=$template?>">


<div class="container">
        <div class="row">
            <div class="col-md-<?=$template=='horizontal'?5:12?>">
                <?php 
                $current_language = pll_current_language();
                $id = $current_language == 'pl' ? 703 : 704;
                echo get_field('tresc', $id);
                ?>
            </div>
            <div class="col-md-<?=$template=='horizontal'?7:12?>">

                <div class="d-none d-md-block">
                    <div id="badania">
                    <?php
                        foreach ($posts as $poz):
                            if($poz->ID != $post->ID):
    ?>
                            <div class="slide">
                                
                                <?php

                                $image = get_field('icona', $poz->ID);

                                $link = get_permalink($poz->ID);

                                ?>
                                <div class="badanie-item">
                                    <div class="content">
                                        <div class="imageHolder">
                                            <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                <?php if($image): ?>
                                                    <img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                                                <?php endif; ?>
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
                        endif;
                        endforeach;
                        
                    
                    ?>
                    </div>
                </div>
                
                <div class="slickSliderHolder d-block d-md-none">
                <div id="badania-slider" class="slider-template-bd slickSlider display_dots slick_nav" slick_per_page="<?=$template=='horizontal'?'4_4_3_2':'6_6_3_2'?>" slick_show_dots="0" slick_hide_arrows="0" fade="0" variable_width="0">   
                    <?php
                        foreach ($posts as $poz):
                        if($poz->ID != $post->ID):
                        ?>
                            
                            <div class="slide">
                                
                                <?php


                                $image = get_field('icona', $poz->ID);

                                $link = get_permalink($poz->ID);

                                ?>
                                <div class="badanie-item">
                                    <div class="content">
                                        <div class="imageHolder">
                                            <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                <?php if($image): ?>
                                                    <img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                                                <?php endif; ?>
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
                        endif;
                        endforeach;
                        
                    
                    ?>

        </div>
    </div>
    </div>
    </section>
    <?php
    
    
    
    