<?php if($args) $post = $args;


$adres = get_field('adres', $post->ID);
?>


                    <?php if($adres): ?>
                    <div class="adres row">
                        <div class="item col-12">
                            <?=get_field('adres', $post->ID)?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if( have_rows('telefony', $post->ID) ): ?>


                        
                    <div class="phones row">
                        <?php while( have_rows('telefony', $post->ID) ) : the_row();
            
                            $sub_naglowek = get_sub_field('naglowek');
                            $sub_nazwa = get_sub_field('nazwa');
                            $sub_wartosc = get_sub_field('wartosc');

                            $sub_numer = get_sub_field('numer');
                            $sub_typ = get_sub_field('typ');
                            
                        ?>
                            <?php if($sub_numer): ?>
                                <div class="item col-12">
                                    <?=$sub_typ['value']?>: <a href="tel: <?=$sub_numer?>"><?=$sub_numer?></a>
                                </div>
                            <?php else: ?>
                                <div class="item_name col-7">
                                    <span class="header"><?=$sub_naglowek?></span> 
                                    <?=$sub_nazwa?>
                                </div>
                                <div class="item_value col-5"><a href="tel:<?=$sub_wartosc?>"><?=$sub_wartosc?></a></div>
                            <?php endif; ?>
                            
                        <?php endwhile; ?>    
                    </div>
                <?php endif; ?>    
                <?php if( have_rows('godziny_otwarcia', $post->ID) ): ?>
                <div class="godziny row">
                        <?php while( have_rows('godziny_otwarcia', $post->ID) ) : the_row();
            
                            $sub_header = get_sub_field('header');
                            $sub_days = get_sub_field('dni');
                            $sub_value = get_sub_field('godziny');

                        ?>
                        <div class="item col-12">
                            <div class="row">
                                <div class="item_name col-12"><span class="header"><?=$sub_header?></span></div>
                                <div class="item_name col-7"><span class="header"><?=$sub_days?></span></div>
                                <div class="item_value col-5"><?=$sub_value?></div>
                            </div>
                        </div>
                        <?php endwhile; ?>    
                    </div>
                    <?php endif; ?>    
                
                <?php if( have_rows('emaile', $post->ID) ): ?>
                    <?php while( have_rows('emaile', $post->ID) ) : the_row();
            
                            $sub_email = get_sub_field('email');

                        ?>
                    <div class="emails row">
                        
                        <div class="item_value col-7"><?=$sub_email?></div>

                    </div>
                    <?php endwhile; ?>    
                <?php endif; ?> 