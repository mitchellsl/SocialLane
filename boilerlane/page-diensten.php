<?php
/**
 * Template Name: RM Wonen Diensten
 * Template Post Type: page
 * Description: Services page template for RM Wonen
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
