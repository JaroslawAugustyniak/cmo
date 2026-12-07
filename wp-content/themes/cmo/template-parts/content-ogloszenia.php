<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Inwenta
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

<div class="row mx-0">
    <div class="col-md-7 px-0">
        <div class="container-half left">
            
    <header class="entry-header">
        <?php $posttags = get_the_tags($post->ID);
        $tags = [];
        if ($posttags) {?>
            <ul class="tags">
                <?php foreach($posttags as $tag) { array_push($tags, $tag->name); ?>
                    <li>#<?=$tag->name?></li>
                <?php } ?>
            </ul>
        <?php }
        
        ?>

		<?php the_title( '<h1 class="entry-title">', '</h1>' );?>
        <?php the_excerpt('<p>', '</p>');?>
        <?php
		if ( 'post' === get_post_type() ) :
			?>
			<div class="entry-meta">
				<?php
				inwenta_posted_on();
				inwenta_posted_by();
				?>
			</div><!-- .entry-meta -->
		<?php endif; ?>
	</header><!-- .entry-header -->


           
        </div>
	

	       
    </div>

    <div class="col-md-5 px-0">
        <div id="news-image" class="imageHolder">   
            <?php inwenta_post_thumbnail(); ?>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
		<?php
		the_content(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'inwenta' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			)
		);

		?>

    <?php show_posts_by_tags($tags, $post->ID, 3, 'rand()', 'ASC'); ?>


        </div>
    </div>
</div>

	
</article><!-- #post-<?php the_ID(); ?> -->
