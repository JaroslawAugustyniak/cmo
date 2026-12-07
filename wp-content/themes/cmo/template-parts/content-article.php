<?php
/**
 * Artykuł blogowy (post_type=article)
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Inwenta
 */


// Pole zwraca obiekty wpisów - potrzebne same ID.
global $post;

$targets = array_map(
	function ( $item ) {
		return is_object( $item ) ? $item->ID : (int) $item;
	},
	array_filter( (array) get_field( 'kategoria_artykulu__specjalistyka' ) )
);



$lekarze_lista = get_field('lekarze_lista', $post->ID);

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'type-stom_art' ); ?>>
<div class="container">
	<?php 
			if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '</p><p id="breadcrumbs">','</p><p>' );
			}
			?>
        
	<div class="row post-header">
		<div class="col-md-6">
			<header class="entry-header">
<?php
				// Nad tytułem nazwa pierwszej przypisanej poradni / strony.
				if ( $targets ) {
					foreach($targets as $target ):
					printf(
						'<span class="h2"><a class="text-reset" href="%s">%s</a></span>',
						esc_url( get_permalink( $target ) ),
						esc_html( get_the_title( $target ) )
					);
					endforeach;
				}
				?>

				

				<?php the_title( '<h1 class="entry-title">', '</h1>' );?>


				<div class="entry-meta row">
					<div class="col-md-6">
							<div class="user">
								<?php
									if($lekarze_lista):
										$docIndex = 0;
										foreach($lekarze_lista as $lekarz):
											$doc = $lekarz['lekarz'];
											$link = get_permalink($doc->ID);
                                
                                if($docIndex > 0) echo ',&nbsp;';
								?>
                                <a href="<?=$link?>" title="<?=$tit?> <?=$doc->post_title?>">
                                    <?=$tit?> <?=$doc->post_title?>
								</a>
                                
								<?php $docIndex++; endforeach; ?>

												
								<?php else: echo esc_html( get_the_author() ); endif;?>
							</div>
							<div class="added ml-0">
								<?php
									echo date('d.m.Y', strtotime($post->post_date));
								?>
							</div>
					</div>
					<div class="col-md-6">
					<?php $czas = get_field('czas_na_przeczytanie'); ?>
						<?php if($czas){ ?>
						<div class="time_to_read">
									<?php esc_html_e( 'Time to read', 'cmo' ); ?>:
									<strong><?= $czas?> min</strong>
						</div>
						<?php } ?>
					</div>
				</div>

				<div class="excerpt"><?php the_excerpt('<p>', '</p>');?></div>
			</header><!-- .entry-header -->
		</div>
		<div class="col-md-6">
			<div class="imageHolder">   
				<?php cmo_post_thumbnail(); ?>
			</div>
		</div>
	</div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
        <div class="entry-content">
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

    	


		</div><!-- .entry-content -->




		
	</div>
	<?php if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
            ?>
    </div>
</div>




</article><!-- #post-<?php the_ID(); ?> -->

<?php if ($targets): ?>
				<section id="specialist_list">
				<div class="container">
				<div class="row">
					<div class="col-md-5">
						<h2>PORADNIE</h2>
						<h3>Gdzie na konsultacje?</h3>
					</div>
					<div class="col-md-7">
						<div class="row">
							
							<?php foreach ($targets as $pId): 
										$por =get_post($pId);?>
										<div class="col-md-6 specialist">
											<?php get_template_part('template-parts/card', 'poradnia', array('post' => $por)); ?>
										</div>
									
								<?php endforeach; ?>
		
						</div>
					</div>
                </div>
                </div>
				</section>     
            <?php endif; ?>

<?php get_template_part( 'template-parts/template', 'poz_article', 'bg-white');?>
<?php get_template_part( 'template-parts/template', 'faq', 'bg-white');?>

<?php get_template_part( 'template-parts/template', 'strefa_wiedzy', array( 'target' => $targets ? $targets[0] : 0, 'class' => 'bg-grey' ) ); ?>