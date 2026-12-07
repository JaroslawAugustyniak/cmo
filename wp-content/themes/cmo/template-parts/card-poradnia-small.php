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
    <a href="<?=$link?>" title="<?=$p->post_title?>">
        <div class="imageHolder mx-auto">
            <?php displayAcfSvg('icon', $p->ID); ?>
        </div>
        <p class="header"><?=$short ? 'Poradnia '.$short : $p->post_title?></p>
    </a>
