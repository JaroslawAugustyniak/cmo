
    <?php 

if(!$args):
    global $post;
    $args = $post;
endif; 
?>
<?php
  $args_news = array(
    'numberposts' => 8,
    'post_status' => 'publish'
  );
  $recent_posts = wp_get_recent_posts( $args_news );

  
  
?>
<section id="news" class="bg-lgrey">
    <div class="container">
        <h2><?php esc_html_e( 'News', 'cmo' ); ?></h2>
        <div class="row">
            <div class="col-md-12">
                <div class="slickSliderHolder">
                    <div id="news-posts" class="slider-template-news slickSlider display_dots slick_nav" slick_per_page="4_4_2_1" slick_show_dots="0" slick_hide_arrows="0" fade="0">   
                            <?php

                                $slider = get_field('', $args->ID);

                                foreach( $recent_posts as $recent ) { $recent['skip-lazy'] = true;?>
                                        <div class="slide">
                                            <?php get_template_part('template-parts/news-item', '', $recent);?>
                                        </div>
                                <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">                            
            <div class="col-md-12">
                <?php $page = get_page_by_path('aktualnosci');?>
                <a href="<?=get_permalink($page->ID)?>" class="button"><?php esc_html_e( 'All news', 'cmo' ); ?></a>
            </div>
        </div>
    </div>
</section>

    
    
    