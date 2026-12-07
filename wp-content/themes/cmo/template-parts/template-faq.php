<?php 
	global $post;
	$page = $post;
	$faq = get_field('faq', $page->ID);
	if($faq && $faq['pytania_i_odpowiedzi']):
        
?>	
<section id="faq" class="<?=($args ? $args : 'bg-grey')?> <?=$template?>">


<div class="container">
        <div class="row">
            <div class="col-md-5">
                <h2><?=$faq['faq_header']?></h2>
                <h3><?=$faq['faq_subheader']?></h3>
            </div>
            <div class="col-md-7">
                <?php foreach( $faq['pytania_i_odpowiedzi'] as $faq_item ) : ?>
                <details>
                    <summary style="font-weight: bold; cursor: pointer;"><?=$faq_item['pytanie']?></summary>
                    <p style="margin-top: 10px; margin-bottom: 0;"><?=$faq_item['odpowiedz']?></p>
                </details>
                <?php endforeach; ?>
            </div>
		</div>
</div>

</section>
<?php endif; ?>