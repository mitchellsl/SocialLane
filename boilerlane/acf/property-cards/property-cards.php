<?php
/**
 * Property Cards Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'property-cards-' . $block['id'];
if( !empty($block['anchor']) ) {
		$id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'property-cards';
if( !empty($block['className']) ) {
		$className .= ' ' . $block['className'];
}
if( $is_preview ) {
	$className .= ' is-admin';
}

// Get settings
$posts_per_page = get_field('posts_per_page') ?: 6;
$show_all = get_field('show_all') ?: false;

// Query woningen
$args = array(
	'post_type' => 'woning',
	'posts_per_page' => $show_all ? -1 : $posts_per_page,
	'orderby' => 'date',
	'order' => 'DESC',
);

$woningen_query = new WP_Query($args);
?>

<section id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($className); ?> container-fluid" style="<?php echo advanced_acf_settings(); ?>">
	<div class="block-background">
		<?php echo block_background(); ?>
	</div>
	<div class="container">
		<?php if ( $heading = get_field( 'heading' ) ) : ?>
			<div class="property-heading">
				<h2><?php echo esc_html( $heading ); ?></h2>
			</div>
		<?php endif; ?>
		
		<div class="row property-grid">
			<?php if ( $woningen_query->have_posts() ) : ?>
				<?php while ( $woningen_query->have_posts() ) : $woningen_query->the_post(); ?>
					<div class="property-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="property-image">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail('large'); ?>
								</a>
								<?php 
								$status = get_field('status');
								if ( $status ) : ?>
									<span class="property-status status-<?php echo esc_attr(sanitize_title($status)); ?>">
										<?php echo esc_html( $status ); ?>
									</span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						
						<div class="property-info">
							<div class="property-specs">
								<?php 
								$oppervlakte = get_field('woonoppervlakte');
								$bouwjaar = get_field('bouwjaar');
								if ( $oppervlakte ) : ?>
									<span class="spec"><?php echo esc_html( $oppervlakte ); ?> m²</span>
								<?php endif; ?>
								<?php if ( $bouwjaar ) : ?>
									<span class="spec">Bouwjaar: <?php echo esc_html( $bouwjaar ); ?></span>
								<?php endif; ?>
							</div>
							
							<?php 
							$price = get_field('vraagprijs');
							if ( $price ) : ?>
								<div class="property-price">
									<?php echo esc_html( $price ); ?>
								</div>
							<?php endif; ?>
							
							<h3 class="property-title">
								<a href="<?php the_permalink(); ?>">
									<?php the_title(); ?>
								</a>
							</h3>
						</div>
					</div>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p>Geen woningen gevonden.</p>
			<?php endif; ?>
		</div>
		
		<?php if ( $button_link = get_field( 'button_link' ) ) : ?>
			<div class="property-cta">
				<a class="button" href="<?php echo esc_url( $button_link['url'] ); ?>" 
				   target="<?php echo esc_attr( $button_link['target'] ?: '_self' ); ?>">
					<?php echo esc_html( $button_link['title'] ?: 'Bekijk alle woningen' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
