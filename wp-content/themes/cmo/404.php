<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Inwenta
 */

get_header();

$post_id = pll_current_language() == 'pl' ? 4105 : 4108;

$page = get_post($post_id);
?>
<div class="container error-404 mt-5 mb-5">
	<div class="row post-header">
        <div class="col-md-5 valign-center">
            <header class="entry-header">
				<span class="h2">error 404</span>
				<h1 class="page-title"><?=$page->post_title ?></h1>
				<div class="page-content">
					<?php echo $page->post_content; ?>
				</div><!-- .page-content -->
			</header><!-- .entry-header -->
        </div>

    </div>


</div> 

<?php
get_footer();
