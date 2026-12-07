
<?php 
	global $post;
	$page = $post;
	$cennik = get_field('cennik', $page->ID);
	if($cennik):
?>	

<section id="cennik" class="<?=($args ? $args : 'bg-grey')?> <?=$template?>">
	<div class="container">
        <div class="row mb-3">
            <div class="col-md-5">
                <h2>Cennik</h2>
            </div>
		</div>
		<div class="row">
			<?php $sizeof = floor(sizeof($cennik)/2); $item=1; ?>
			
			<?php if($sizeof == 0):?>

			<div class="col-md-5">
				<h3><?=$cennik[0]['header']?></h3>
			</div>
			<div class="col-md-7">
				<div class="blok_cennika mb-3">
					<div class="pozycje_cennika">
						<?php foreach( $cennik[0]['pozycje_cennika'] as $pozyca_cennika ) : 
													?>
														<div class="item">
															<div class="item-product">
																<?=$pozyca_cennika['produkt']?>
																
															</div>
															<div class="item-cena"><?=$pozyca_cennika['cena']?></div>
														</div>
														<?php if($pozyca_cennika['uwagi']): ?>
															<span class="uwagi"><?=$pozyca_cennika['uwagi']?></span>
														<?php endif;?>
						<?php endforeach; ?>    
					</div>
				</div>

			</div>
			<?php else: ?>	
			<div class="col-md-6">
				<?php foreach( $cennik as $cennik_item ) : ?>
				<div class="blok_cennika mb-3">
					<?=$cennik_item['header']?>
					<div class="pozycje_cennika">
						<?php foreach( $cennik_item['pozycje_cennika'] as $pozyca_cennika ) : 
													?>
														<div class="item">
															<div class="item-product">
																<?=$pozyca_cennika['produkt']?>
																
															</div>
															<div class="item-cena"><?=$pozyca_cennika['cena']?></div>
														</div>
														<?php if($pozyca_cennika['uwagi']): ?>
															<span class="uwagi"><?=$pozyca_cennika['uwagi']?></span>
														<?php endif;?>
						<?php endforeach; ?>    
					</div>
				</div>

				<?php if($item == $sizeof): ?>

				</div>
				<div class="col-md-6">

				<?php endif; ?>

				<?php $item++; endforeach; ?>    
			</div>
			<?php endif; ?>
										
		</div>
									
									
	</div>
</section>

<?php endif ;?>