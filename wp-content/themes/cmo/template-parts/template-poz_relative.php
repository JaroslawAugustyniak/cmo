<?php 
// pr($args); 
$argsPoz = array(
    'post_type' => 'poz',
    'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu
);

$currId = $post->ID;
$poz_with_id = [];
$poz_with_id_ids = [];

$param = 'lista_poradni_specjalistycznych';
$param2 = 'poradnia';
if($post->post_type == 'badania_diag') {
    $param = 'badania_lista';   
    $param2 = 'badanie';
}


$pozy = get_posts($argsPoz);

foreach($pozy as $poz){
    
    if( have_rows($param, $poz->ID) ):
        // Loop through rows.
        while( have_rows($param, $poz->ID) ) : the_row();
            
            $por = get_sub_field($param2);
             
            if($por->ID == $currId){
                if(!in_array($poz->ID, $poz_with_id_ids)){
                    $poz_with_id_ids[] = $poz->ID;
                    $poz_with_id[] = $poz;
                }
            }
        endwhile;
endif;
}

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
                        foreach($poz_with_id as $poz):
    
    ?>
                            <div class="slide">
                                
                                <?php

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
                        endforeach;
                        
                    
                    ?>

        </div>
        </div>
    </div>
    </div>
    </section>
    <?php
    
    
    
    