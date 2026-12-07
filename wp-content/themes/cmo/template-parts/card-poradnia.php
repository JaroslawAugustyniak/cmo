<?php
/**
 * Karta poradni (CPT specialist). Użycie:
 * get_template_part('template-parts/card', 'poradnia', array('post' => $post_obj));
 */
$p = isset($args['post']) ? $args['post'] : null;


if (!$p) return;

$link            = get_permalink($p->ID);
$is_nfz          = get_field('is_nfz', $p->ID);
$is_pln          = get_field('is_pln', $p->ID);
$short           = get_field('tytul_krotki', $p->ID);
$link_do_zapisow = get_field('link_do_zapisow_online', $p->ID);
?>
<div class="item relative">
    <div class="buttons">
        <?php if($is_nfz): ?>
            <button class="small_button">NFZ</button>
        <?php endif; ?>
        <?php if($is_pln): ?>
            <?php if($link_do_zapisow): ?><a href="<?=$link_do_zapisow?>" class="small_button">PLN</a>
            <?php else: ?><button class="small_button">PLN</button>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <a href="<?=$link?>" title="<?=$p->post_title?>">
        <div class="imageHolder mx-auto">
            <?php displayAcfSvg('icon', $p->ID); ?>
        </div>
        <p class="header"><?=$short ? $short : $p->post_title?></p>

        <a href="<?=$link?>" title="<?=$p->post_title?>" class="read_more small"><?php esc_html_e( 'Read more', 'cmo' ); ?></a>
    </a>
</div>
