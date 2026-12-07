<div class="galleryHolder">
    <?php 
            $gallery = get_field('galeria_zdjec', $post->ID);
            if($gallery): ?>
            <div id="mainGallery" class="slickSlider display_dots slick_nav nav_inside" slick_per_page="1_1_1_1" slick_show_dots="0" slick_hide_arrows="0" fade="0" asNavFor="#navGallery">
            <?php 
			
			foreach($gallery as $image): ?>
	
				<div class="slide">
					<div class="img">
						<a href="<?=$image['url']?>" class="image-link">
									<img src="<?=$image['sizes']['large']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
						</a>
					</div>
                </div>

			<?php endforeach;?>
			</div>
            <?php if(sizeof($gallery) > 1): ?>
            <div id="navGallery" class="slickSlider display_dots slick_nav nav_inside d-none d-md-block" slick_per_page="2_2_1_1" slick_show_dots="0" slick_hide_arrows="1" fade="0" variable_width="1" asNavFor="#mainGallery"onClickGoTo="1">
				<?php 
				
				foreach($gallery as $image): ?>

					<div class="slide">
						<div class="img">
							<img src="<?=$image['sizes']['medium']?>" alt="<?=$image['title']?>" title="<?=$image['title']?>" class="img-fluid" />
						</div>
					</div>

				<?php endforeach;?>
			</div>
            <?php endif; ?>

            <?php else: ?>
                <div class="imageHolder">   
                    <?php cmo_post_thumbnail(); ?>
                </div>
            <?php endif; ?>

            </div>            