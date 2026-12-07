<?php

/**
 * Template Name: Team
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

<section id="specialist_list">
<div class="container">
    <div class="row specialist" id="doc">
        <?php 
            $args = array(
                'post_type' => 'specialist',
                'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu
                'post_status' => 'publish'
            );
            
            $posts = get_posts($args);
            
            foreach ($posts as $post) { 
                
                ?>
                <div class="item relative">
                    <div class="row">
                        <div class="col-md-3 marginTop2_5">
                            <?php get_template_part('template-parts/card', 'poradnia-small', array('post' => $post)); ?>
                        </div>
                        <div class="col-md-9">

                            <?php if( have_rows('lekarze_lista', $post->ID) ): ?>
                            <div class="doctors">
                            <?php 
                        
                                    // Loop through rows.
                                    while( have_rows('lekarze_lista', $post->ID) ) : the_row();
                                    
                                    ?>
                                    <div class="slide">
                                        
                                        <?php
                                        
                                        $doc = get_sub_field('lekarz');

                                        $tit = get_field('tytul_naukowy', $doc->ID);
                                        $specjalizacja = get_field('specjalizacja', $doc->ID);

                                        $link = get_permalink($doc->ID);
                                        


                                        ?>
                                        <div class="doc-item">
                                            <div class="content">
                                                    <a href="<?=$link?>" title="<?=$tit?> <?=$doc->post_title?>">
                                                        <div class="doctorImageHolder">   
                                                            <?php if ( has_post_thumbnail( $doc->ID ) ) : ?>
                                                                <div class="post-thumbnail">
                                                                    <?= get_the_post_thumbnail( $doc->ID, 'post-thumbnail', array( 'alt' => trim( $tit . ' ' . $doc->post_title ) ) ) ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="post-thumbnail-empty"></div>
                                                            <?php endif; ?>
                                                            <h4><?=$tit?> <?=$doc->post_title?></h4>
                                                        </div>
                                                        <p><?=$specjalizacja?></p>
                                                        <?php if($dni_przyjec): ?>
                                                        <div class="godziny">

                                                                    <div class="row">
                                                                        <div class="item_name col-7"><span class="header"><?=$dni_przyjec?></span></div>
                                                                    </div>
                                                                
                                                            </div>
                                                        <?php endif; ?> 
                                                        
                                                    </a>
                                                    
                                                    <!-- <a href="<?=$link?>" title="<?=$tit?> <?=$doc->post_title?>" class="read_more" ><?php esc_html_e( 'Read more', 'cmo' ); ?></a> -->
                                                </div>
                                        </div>
                                    </div>
                                        
                                <?php endwhile; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
            <?php } ?>
    </div>
</div>
</section>


</article>
<?php 


get_footer();
