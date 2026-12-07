<?php

/**
 * Template Name: O nas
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
<?php get_template_part( 'template-parts/template', 'page_header', 'normal-size' ); ?>



<?php get_template_part( 'template-parts/template', 'poz');?>




</article>
<?php 


get_footer();
