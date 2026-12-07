<?php

/**
 * Template Name: Poradnie POZ
 * 
 * 
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package K5
 */
global $page;

get_header(); 
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<?php get_template_part( 'template-parts/template', 'page_header' ); ?>

<section id="poz" class="bg-grey">
<div class="container">
    <div class="row poz">
    <div id="poz-slider" class="slider-template-poz slickSlider display_dots slick_nav" slick_per_page="<?=$template=='horizontal'?'3_3_2_1':'5_4_3_1'?>" slick_show_dots="0" slick_hide_arrows="0" fade="0" variable_width="0">   
<?php 
    $args = array(
        'post_type' => 'poz',
        'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu
        'post_status' => 'publish'
    );
    
    $posts = get_posts($args);
    
    foreach ($posts as $poz) { 
        
        $link = get_permalink($poz->ID);
        $image = get_field('zdjecie_lista', $poz->ID);

        $hide = get_field('ukryj_na_stronie', $poz->ID);
        
        if(!$hide){
        ?>
        <div class="slide">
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
        
    <?php }
    }
    ?>
    </div>
</div>
</section>


</article>
<?php 


get_footer();
