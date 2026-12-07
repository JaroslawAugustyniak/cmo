
    
<?php

    $post_id = $args->ID;
    $tags = [];

    $posttags = get_the_tags($post_id);
    
    if ($posttags) {
        foreach($posttags as $tag) { 
            array_push($tags, $tag->name); 
        } 
    } 

    $args = array( 
        'posts_per_page' => 8,
        'tax_query'      => array(
            array(
                'taxonomy'  => 'post_tag',
                'field'     => 'slug',
                'terms'     => $tags
            )
        )
    );
    $postsByTags = [];
    $postslist = get_posts( $args );
    foreach ($postslist as $recent): 
        if($recent->ID != $post_id){            
            array_push($postsByTags, (array)$recent);
        }
    endforeach;


if($postsByTags): ?>
    

<section id="news" class="bg-lgrey">
    <div class="container">
        <h2><?php esc_html_e( 'Related articles', 'cmo' ); ?></h2>
        <div class="row">
        <div class="slickSliderHolder">
        <div id="news-posts" class="slider-template-news slickSlider display_dots slick_nav nav_inside col-md-12" slick_per_page="4_4_2_1" slick_show_dots="0" slick_hide_arrows="0" fade="0">   
                <?php

                    foreach( $postsByTags as $p ) { $p['skip_lazy'] = true; ?>
                            <div class="slide">
                                <?php get_template_part('template-parts/news-item', '', $p);?>
                            </div>
                    <?php } ?>
        </div>
        </div>

        

            <div class="col-md-12">
                <?php $page = get_page_by_path('aktualnosci');?>
                <a href="<?=get_permalink($page->ID)?>" class="button"><?php esc_html_e( 'All news', 'cmo' ); ?></a>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>

    
    
    