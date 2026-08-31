<?php
/**
 * Template Name: RM Wonen Team
 * Template Post Type: page
 * Description: Team page template for RM Wonen
 */

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
</div>

<?php
get_footer();
