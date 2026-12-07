<?php

?>

<div id="headerSlider" class="slider-template-header slickSlider display_dots slick_nav nav_inside" slick_per_page="1_1_1_1" slick_show_dots="0" slick_hide_arrows="0" fade="1">   
    

    
    
    <?php

        $args = array(
            'post_type' => 'slider',
            'posts_per_page' => -1, // Liczba wpisów do pobrania (-1 oznacza wszystkie wpisy)
        );

        $posts = get_posts($args);

        foreach ($posts as $post) {
            // Wykonaj operacje na pojedynczym wpisie
            setup_postdata($post);

            // Przykładowe działania
            the_title(); // Wyświetlenie tytułu wpisu
            the_content(); // Wyświetlenie treści wpisu

                $title = get_field('title', $post->ID);
                $subtitle = get_field('subtitle', $post->ID);    
                $link = get_field('link', $post->ID);    
                $image = get_field('image', $post->ID);    

                // print_r($image); die;
            ?>
        
                <div class="slide">
                    
                    <img src="<?=$image['url']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
                    
               </div>
            <?php 
            // ...
        }
        

wp_reset_postdata(); // Przywróć pierwotne ustawienia danych wpisów

?>
</div>

