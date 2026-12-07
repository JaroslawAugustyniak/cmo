<div class="news-item">

    <a href="<?=get_permalink($args['ID'])?>">
        <?php $image = get_the_post_thumbnail_url( $args['ID'], 'medium' ); ?>
        <div class="imageHolder">
            <?php if($image):?>
                <img src="<?=$image?>" alt="<?=$args['post_title']?>" title="<?=$args['post_title']?>" class="img-fluid <?=(isset($args['skip_lazy'])?'skip_lazy':'')?>" />
            <?php else: ?>    
                <img src="<?=get_template_directory_uri().'/images/ogrodowa.png'?>" alt="<?=$args['post_title']?>" title="<?=$args['post_title']?>" class="img-fluid <?=(isset($args['skip_lazy'])?'skip_lazy':'')?>" />
            <?php endif;?>
        </div>
        
        <div class="content">
            <p class="added"><?=date('Y.m.d', strtotime($args['post_date']))?></p>  
            <h4><?=$args['post_title']?></h4>
            <p><?=maxString($args['post_excerpt'], 180)?></p>
            
            <button class="read_more"><?php esc_html_e( 'Read more', 'cmo' ); ?></button>
        </div>
    </a>
</div>