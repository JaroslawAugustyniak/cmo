<?php

/**
 * Template Name: Badania diagnostyczne
 * 
 * 
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package K5
 */
global $page;

get_header(); 

$args = array(
    'post_type' => 'badania_diag',
    'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu
    'post_status' => 'publish'
);

$posts = get_posts($args);
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<?php get_template_part( 'template-parts/template', 'page_header' ); ?>

<section id="badania-diag" class="bg-grey">
    <div class="container">
        <div class="d-none d-md-block">
            <div id="badania">
                <?php
                        foreach ($posts as $diag) :
        
                            $image = get_field('icona', $diag->ID);                    
                            $link = get_permalink($diag->ID);

                            ?>
                            <div class="slide">
                                <div class="badanie-item">
                                        <div class="content">
                                            <div class="imageHolder">
                                                <a href="<?=$link?>" title="<?=$diag->post_title?>">
                                                    <img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                                                </a>
                                            </div>
                                            <a href="<?=$link?>" title="<?=$diag->post_title?>">
                                                <h4><?=$diag->post_title?></h4>
                                            </a>
                                            
                                            <a href="<?=$link?>"title="<?=$diag->post_title?>" class="read_more" ><?php esc_html_e( 'Read more', 'cmo' ); ?></a>
                                        </div>
                                </div>
                            </div>
                        
                <?php
                    endforeach;?>
            </div>
        </div>
        <div class="d-block d-md-none">

    <div class="row">
    <div id="badania-slider" class="slider-template-poz slickSlider display_dots slick_nav" slick_per_page="<?=$template=='horizontal'?'3_3_2_1':'5_4_3_1'?>" slick_show_dots="0" slick_hide_arrows="0" fade="0" variable_width="0">   
    <?php 
        
        
        foreach ($posts as $diag) { 
            
            $image = get_field('icona', $diag->ID);

            $link = get_permalink($diag->ID);

                                    ?>
            <div class="slide">
                                <div class="badanie-item">
                                        <div class="content">
                                            <div class="imageHolder">
                                                <a href="<?=$link?>" title="<?=$diag->post_title?>">
                                                    <img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                                                </a>
                                            </div>
                                            <a href="<?=$link?>" title="<?=$diag->post_title?>">
                                                <h4><?=$diag->post_title?></h4>
                                            </a>
                                            
                                            <a href="<?=$link?>"title="<?=$diag->post_title?>" class="read_more" ><?php esc_html_e( 'Read more', 'cmo' ); ?></a>
                                        </div>
                                </div>
        </div>
        
    <?php } ?>
    </div>
    </div>
</div>
</div>
</section>


</article>
<?php 


get_footer();
