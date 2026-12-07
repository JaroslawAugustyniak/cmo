<?php

global $page;
$current_language = pll_current_language();
$parent_id = $current_language=='pl' ? 28 : 409;
$parent = get_post($parent_id);

        $is_nfz = get_field('is_nfz', $page->ID);
        $is_pln = get_field('is_pln', $page->ID);
        $link_do_zapisow_online = get_field('link_do_zapisow_online', $page->ID);

		$nfz = get_post_by_slug_and_type('wizyta-bezplatna', 'staticblock');
		$pln = get_post_by_slug_and_type('wizyta-platna', 'staticblock');
		$cennik = get_field('cennik', $page->ID);

?>


<div class="type-specialist">
<div class="container">
            <?php 
			if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '</p><p id="breadcrumbs">','</p><p>' );
			}
			?>
        
	<div class="row post-header">
        <div class="col-md-5 valign-center">
            <header class="entry-header">
				<span class="h2"><?=$parent->post_title?></span>
				<h1 class="entry-title small-header">
					<?=$post->post_title?>
					
					<span class="types">
					<?php if($is_nfz): ?>
                        <button class="small_button">NFZ</button>
                    <?php endif; ?>
                    <?php if($is_pln): ?>
						<?php if($is_nfz): ?> oraz <?php endif; ?>
						<button class="small_button">Prywatnie</button>
                    <?php endif; ?>
					</span>
				</h1>
				


					
				
				<div class="excerpt"><?php the_content();?></div>

				<?php if( have_rows('dni_przyjec') ): ?>
                <div class="godziny mb-3">
                        <?php while( have_rows('dni_przyjec') ) : the_row();
            
                            $sub_header = get_sub_field('dni');
                            $sub_value = get_sub_field('godziny');

                        ?>
                        
                            <div class="row">
                                <div class="item_name col-7"><span class="header"><?=$sub_header?></span></div>
                                <div class="item_value col-5"><?=$sub_value?></div>
                            </div>
                        
                        <?php endwhile; ?>    
                    </div>
                <?php endif; ?>    
				<ul class="buttons_cta">
					<li><a href="tel:+48468321111" class="call">Zadzwoń<span class="hide_on_mobile">: (46) 832 11 11</span></a></li>
					<?php if($link_do_zapisow_online): ?>
					<li class="register"><a href="https://erejestracja.centrumogrodowa.pl/Portal">E-Rejestracja</a></li>				
					<?php endif; ?>
				</ul>
			</header><!-- .entry-header -->

        </div>
        <div class="col-md-7">
			<?php get_template_part( 'template-parts/template', 'gallery'); ?>
		</div>
	</div>
	
</div>
<div class="page-content bg-lgrey marginTop5" id="nfz_commercial">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h2>Zasady Rejestracji i Formy Przyjęć</h2>
				<h3>
					<?php 
						if($is_nfz && $is_pln):
							esc_html_e( 'Health care is provided on the National Health Fund and as paid visits', 'cmo' ); 
						elseif($is_nfz):
							esc_html_e( 'Health care is provided on the National Health Fund', 'cmo' ); 
						elseif($is_pln):
							esc_html_e( 'Health care is provided as paid visits only', 'cmo' ); 
						endif;
						?>
				</h3>

							
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="visit_kinds row mt-3">
					<?php if(get_field('is_nfz', $page->ID)): ?>
						<div class="visit_kind col-md-6">
							<div class="header">
								<div class="visit_kind_icon">NFZ</div> 
								<span><?= $nfz->post_title ?></span>
							</div>
							<div class="visit_kind_description">
							<?= $nfz->post_content ?>
							</div> 
						</div>
					<?php endif;?>

					<?php if(get_field('is_pln', $page->ID)): ?>
						<div class="visit_kind col-md-6">
							<div class="header">
								<div class="visit_kind_icon">PLN</div> 
								
								<?php 
									$link_do_zapisow = get_field('link_do_zapisow_online', $page->ID);
								?>
								<?php if($link_do_zapisow): ?><a href="<?=$link_do_zapisow['url']?>" target="<?=$link_do_zapisow['target']?>"><?= $link_do_zapisow['title'] ?></a>
								<?php else: ?><span><?= $pln->post_title ?></span>
								<?php endif; ?>
							</div>
							<div class="visit_kind_description">
							<?= $pln->post_content ?>

							<?php 	
							$cennik_link = get_field('cennik_link', $page->ID);
							?>
							<?php if(isset($cennik_link['url'])): ?><a href="<?=$cennik_link['url']?>" class="button mt-3 d-inline-block" target="<?=$cennik_link['target']?>" rel="<?= $cennik_link['title'] ?>" title="<?= $cennik_link['title'] ?>"><?= $cennik_link['title'] ?></a>
							<?php endif; ?>

							<?php if($cennik): ?>
								<a href="#cennik" class="button mt-3 d-inline-block" rel="Cennik usług" title="Cennik usług">Cennik</a>
							<?php endif; ?>
							
							</div> 
						</div>
					<?php endif;?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_template_part( 'template-parts/template', 'doctors', 'bg-grey');?>

<?php if( have_rows('zakres_uslug_list', $page->ID) ): ?>
<div class="page-content bg-lgrey marginTop5" id="wizyta">
	<div class="container">		

		<div class="zakres-uslug row">
			<?php $iteration = 0;  ?>
                <?php while( have_rows('zakres_uslug_list', $page->ID) ) : the_row();
            
                            $title = get_sub_field('zakres_title');
                            $content = get_sub_field('zakres_tresc');

                ?>
					<div class="col-md-5 <?= $iteration!=0?'borderTop':'' ?>"><h3><?=$title?></h3></div>
					<div class="col-md-7 <?= $iteration!=0?'borderTop':'' ?>"><span class="header"><?=$content?></span></div>
				<?php $iteration++; endwhile; ?>    
				
			</div>
		</div>
	</div>
<?php endif; ?> 

<?php get_template_part( 'template-parts/template', 'pricelist', 'bg-grey');?>

<?php get_template_part( 'template-parts/template', 'faq', 'bg-white');?>
<?php get_template_part( 'template-parts/template', 'poz_vertical_w_cust_desc', 'bg-grey');?>





<?php if($post->ID == 446 || $post->ID == 640): ?>
	<?php get_template_part( 'template-parts/template', 'badania_ginekologiczne', 'bg-lgrey');?>
	<?php endif; ?>
	
<?php get_template_part( 'template-parts/template', 'strefa_wiedzy', array( 'class' => 'bg-white' ) ); ?>
</div>





<?php 


