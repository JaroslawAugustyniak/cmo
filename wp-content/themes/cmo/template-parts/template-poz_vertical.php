<?php 
global $post;


?>


<?php $template = get_field('poz_template', $post->ID); ?>
<section id="poz" class="<?=($args ? $args : 'bg-grey')?> <?=$template?>">


<div class="container">
        <div class="row">
            <div class="col-md-5">
                <h2><?=get_field('poz_header', $post->ID);?></h2>
                <h3><?=get_field('poz_header_2', $post->ID);?></h3>
                <p><?=get_field('poz_description', $post->ID)?></p>
            </div>
            <div class="col-md-7">

                
                
            <div class="slickSliderHolder">
                <div id="poz_verticals">   
                    <?php
                        if( have_rows('lista_przychodni', $post->ID) ):
                            // Loop through rows.
                            while( have_rows('lista_przychodni', $post->ID) ) : the_row();
                            
                            ?>
                            <div class="slide">
                                
                                <?php
                                $poz = get_sub_field('przychodnia');
                                $image = get_field('zdjecie_lista', $poz->ID);
                                $link = get_permalink($poz->ID);
                                ?>
                                <div class="poz-item">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="imageHolder">
                                                <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                    <img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="content">
                                                <a href="<?=$link?>" title="<?=$poz->post_title?>">
                                                    <h4><?=$poz->post_title?></h4>
                                                    <?=get_field('opis_lista', $poz->ID)?>
                                                </a>
                                                
                                                <a href="<?=$link?>"title="<?=$poz->post_title?>" class="read_more" ><?php esc_html_e( 'Check', 'cmo' ); ?></a>
                                            </div>
                                        </div>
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
    
    
    
    