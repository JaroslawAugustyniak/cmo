<?php

/**
 * Template Name: Homepage
 * 
 * 
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package K5
 */




get_header(); 


get_template_part( 'template-parts/slider', 'header');
?>

<?php 
global $post;
$page = $post;
?>

<div class="container on-slider">
    <div class="row mx-0 reverse-on-mobile">
        <div class="col-md-6 px-0">
            <section id="kim_jestesmy">
                
                <?php 
                    $link = get_field('link', $page->ID);
                    $image = get_field('image', $page->ID);
                ?>
                <div class="content">
                <div class="row">
                    <div class="col-sm-4">
                        <img src="<?=$image['url']?>" alt="<?=$image['alt']?>" title="<?=$image['title']?>" class="img-fluid" />
                    </div>
                    <div class="col-sm-8">
                        <h2><?=get_field('title', $page->ID)?></h2>
                        <p><?=get_field('description', $page->ID)?></p>
                        <a href="<?=$link['url']?>" class="read_more" title="<?=$link['title']?>"><?=$link['title']?></a>
                    </div>

                </div>
                </div>
                
            </section>
        </div>
        <div class="col-md-6 px-0">
            <section id="dane_kontaktowe">
                <div class="calendar row">
                    <?php if( have_rows('godziny_otwarcia') ): ?>
                        <?php while( have_rows('godziny_otwarcia') ) : the_row();
            
                            $sub_header = get_sub_field('dni_tygodnia');
                            $sub_value = get_sub_field('godziny');

                        ?>
                        <div class="item_name col-7"><span class="header"><?=$sub_header?></span></div>
                        <div class="item_value col-5"><?=$sub_value?></div>

                        <?php endwhile; ?>    
                    <?php endif; ?>    
                </div>
                <div class="phones row">
                    <?php if( have_rows('telefony') ): ?>
                        <?php while( have_rows('telefony') ) : the_row();
            
                            $sub_header = get_sub_field('naglowek');
                            $sub_name = get_sub_field('nazwa');
                            $sub_value = get_sub_field('wartosc');

                        ?>
                        <div class="item_name col-7">
                            <span class="header"><?=$sub_header?></span> 
                            <?=$sub_name?>
                        </div>
                        <div class="item_value col-5"><a href="tel:<?=$sub_value?>"><?=$sub_value?></a></div>

                        <?php endwhile; ?>    
                    <?php endif; ?>    
                </div>
                <div class="emails row">
                    <?php if( have_rows('emaile') ): ?>
                        <?php while( have_rows('emaile') ) : the_row();
            
                            $sub_email = get_sub_field('email');

                        ?>
                        
                        <div class="item_value col-7"><a href="mailto:<?=$sub_email?>"><?=$sub_email?></a></div>

                        <?php endwhile; ?>    
                    <?php endif; ?>    
                </div>
            </section>
        </div>
    </div>
</div>






<?php 
get_template_part( 'template-parts/template', 'boksy');
get_template_part( 'template-parts/template', 'poz');
get_template_part( 'template-parts/template', 'news');


get_footer();
