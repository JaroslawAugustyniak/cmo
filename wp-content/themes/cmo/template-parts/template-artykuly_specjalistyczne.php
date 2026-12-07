
    
<?php
  $args_news = array(
    'post_type' => 'stom_art',
    'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu    
    'post_status' => 'publish'
  );



  if($post->post_type == 'stom_art'){
    $args_news['post__not_in'] = array( $post->ID );
  }

  $recent_posts = wp_get_recent_posts( $args_news );

  
  
?>
<section id="news" class="<?=($args ? $args : 'bg-lgrey')?>">
    <div class="container">
                <?php 
                $current_language = pll_current_language();
                $id = $current_language == 'pl' ? 4163 : 4164;
                echo get_field('tresc', $id);
                ?>
        <div class="row">
            <div class="col-md-12">
                <div class="slickSliderHolder">
                    <div id="news-spec-posts" class="slider-template-news slickSlider display_dots slick_nav" slick_per_page="4_4_2_1" slick_show_dots="0" slick_hide_arrows="0" fade="0">   
                            <?php

                                $slider = get_field('', $args->ID);

                                foreach( $recent_posts as $recent ) { $recent['skip-lazy'] = true;
                                    if($recent->ID != $post->ID){
                                        ?>

                                        <div class="slide">
                                            <?php get_template_part('template-parts/news-item', '', $recent);?>
                                        </div>
                                <?php }} ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

    
    
    