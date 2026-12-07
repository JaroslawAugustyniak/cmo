<?php 

if(!$args):
    global $post;
    $args = $post;
endif; 
?>


<section id="boxy">
                <div class="container">
                <div class="row">
                    <?php if( have_rows('boksy', $args->ID) ): ?>
                        <?php while( have_rows('boksy', $args->ID) ) : the_row();
            
                            $sub_name = get_sub_field('name');
                            $sub_link = get_sub_field('link');

                        ?>
                        <div class="col-6 col-md-3">
                            
                            <div class="box_item click-link">
                                <span class="header"><?=$sub_name?></span> 
                                <a href="<?=$sub_link['url']?>" class="read_more" title="<?=$sub_link['title']?>"><?=$sub_link['title']?></a>
                            </div>
                        </div>
                        
                        <?php endwhile; ?>    
                    <?php endif; ?>    
                </div>
                
            </div>
        </section>