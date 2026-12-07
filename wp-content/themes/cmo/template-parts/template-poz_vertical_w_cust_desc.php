<?php 
// pr($args); 


?>


<?php $template = get_field('poz_template', $args->ID); ?>
<section id="poz" class="<?=($args ? $args : 'bg-grey')?> <?=$template?>">


<div class="container">
        <div class="row">
            <div class="col-md-5">
                <h2><?=get_field('poz_header', $args->ID);?></h2>
                <h3><?=get_field('poz_header_2', $args->ID);?></h3>
                <p><?=get_field('poz_description', $args->ID)?></p>
            </div>
            <div class="col-md-7">

            <div class="slickSliderHolder">
            <div id="poz_verticals">   
                    <?php
                        if( have_rows('lista_przychodni', $args->ID) ):
                            // Loop through rows.
                            while( have_rows('lista_przychodni', $args->ID) ) : the_row();
                            
                            ?>
                            <div class="slide">
                                
                                <?php
                                $poz = get_sub_field('przychodnia');

                                $image = get_field('zdjecie_lista', $poz->ID);

                                $adres = get_field('adres', $poz->ID);
                                $godziny = get_sub_field('opis_przychodni');
                                $phone = get_sub_field('telefon');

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
                                                    <p><?=$adres?></p>
                                                    <p><?=$godziny?></p>
                                                    <p><?=$phone?></p>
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
    
    
    
    