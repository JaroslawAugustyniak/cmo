<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Inwenta
 */

?>

	<ul id="buttons_cta">
        <li><a href="tel:+48468321111" class="call">Zadzwoń</a></li>
        <li><a href="mailto:rejestracja@centrumogrodowa.pl" class="email">Napisz</a></li>
		<li class="register"><a href="https://erejestracja.centrumogrodowa.pl/Portal" target="_blank" class="call">E-Rejestracja</a></li>				
	</ul>

	<footer id="colophon" class="site-footer">
		<div class="container">
			<div class="row">

				<div class="col-md-3">
					<div class="footer-content">
					<?php 
						$post_id = 113; // Zastąp wartość 123 właściwym ID posta

						// Pobranie posta na podstawie ID
						$post = get_post($post_id);
						
						// Sprawdzenie, czy post istnieje
						if ($post): ?>
							<span class="h5"><?=$post->post_title?></span>
							<div class="tresc"><?=get_field('tresc', $post->ID)?></div>
							<div class="telefony"><?=get_field('telefony', $post->ID)?></div>
							<div class="emaile"><?=get_field('emaile', $post->ID)?></div>
						<?php endif; ?>
					</div>	
				</div>
				<div class="col-md-9">
					
					<div class="footer-nav">
						<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-1',
						'menu_id'        => 'footer-menu',
						)
					);
					?>
					</div>
			</div>
		</div>
		</div>
		<div class="site-info">
		<div class="container">
			
				<div class="col-sm-6">Copyright &copy; <?=date('Y')?></div>
			
				<ul class="socials">
					<li class="icon-facebook"><a href="https://www.facebook.com/pages/Centrum-Medyczne-Ogrodowa/439473669508902" target="_blank" title="Facebook Centrum Medyczne Ogrodowa"></a></li>
					<li class="icon-google"><a href="https://plus.google.com/u/0/b/106005689252421134275/106005689252421134275/posts" target="_blank" title="Google Plus Centrum Medyczne Ogrodowa"></a></li>
					<li class="icon-yt"><a href="https://www.youtube.com/channel/UCg3-Q9bAixnrJH9K5yv_UlA" target="_blank" title="Youtube Centrum Medyczne Ogrodowa"></a></li>
				</ul>
			
			
		</div><!-- .site-info -->
	</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
