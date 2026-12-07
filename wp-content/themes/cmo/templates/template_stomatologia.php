<?php

/**
 * Template Name: Stomatologia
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
    'post_type' => 'stom',
    'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu
    'post_status' => 'publish'
);

$posts = get_posts($args);
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<?php get_template_part( 'template-parts/template', 'page_header' ); ?>


<section id="stomatologia" class="bg-grey">
    <div class="container">

    <h3><?php esc_html_e( 'Dental clinics', 'cmo' ); ?></h3>
        
            <div class="d-none d-md-block">
                <div id="stom">
                <?php
                    // Loop through rows.
                    foreach ($posts as $diag) :
                        $image = get_field('icon', $diag->ID);
                        $link = get_permalink($diag->ID);
                        ?>
                        <div class="slide">
                            <div class="stom-item">
                                <div class="content">
                                    <div class="imageHolder">
                                        <a href="<?=$link?>" title="<?=$diag->post_title?>">
                                            
                                            <?php if($image['mime_type'] == 'image/svg+xml'): 
                                                    displayAcfSvg('icon', $diag->ID);
                                                    else:
                                                    displayImage($image['medium'], 'img-fluid');    
                                                    endif;
                                            ?>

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
                    endforeach; ?>
                </div>
            </div>
        
            <div class="d-block d-md-none">
            <div id="stomatologia-slider" class="slider-template-stom slickSlider display_dots slick_nav" slick_per_page="<?=$template=='horizontal'?'3_3_2_1':'5_4_3_1'?>" slick_show_dots="0" slick_hide_arrows="0" fade="0" variable_width="0">   
                <?php 
    
                    foreach ($posts as $diag) { 
                        
                        $image = get_field('icon', $diag->ID);

                        $link = get_permalink($diag->ID);

                        ?>
                        <div class="slide">
                                <div class="stom-item">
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
</section>

<?php get_template_part( 'template-parts/template', 'doctors', 'bg-lgrey'); ?>

<?php get_template_part( 'template-parts/template', 'strefa_wiedzy', array( 'class' => 'bg-grey' ) ); ?>

</article>
<?php 


get_footer();
