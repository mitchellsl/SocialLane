<?php
/**
 * Template Name: RM Wonen Contact
 * Template Post Type: page
 * Description: Contact page template for RM Wonen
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
