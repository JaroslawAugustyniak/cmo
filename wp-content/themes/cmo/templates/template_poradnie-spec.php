<?php

/**
 * Template Name: Poradnie specjalistyczne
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
    <div class="row specialist">
<?php 
    $args = array(
        'post_type' => 'specialist',
        'posts_per_page' => -1, // -1 oznacza wyświetlenie wszystkich postów danego typu
        'post_status' => 'publish'
    );
    
    $posts = get_posts($args);
    
    foreach ($posts as $post) { 
        
        ?>
        <div class="col-md-3">
            <?php get_template_part('template-parts/card', 'poradnia', array('post' => $post)); ?>
        </div>
        
    <?php } ?>
    </div>
</div>
</section>


</article>
<?php 


get_footer();
