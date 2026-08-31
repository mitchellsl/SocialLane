<?php
/**
 * Stats Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'stats-' . $block['id'];
if( !empty($block['anchor']) ) {
		$id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'stats';
if( !empty($block['className']) ) {
		$className .= ' ' . $block['className'];
}
if( $is_preview ) {
	$className .= ' is-admin';
}
?>

<section id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($className); ?> container-fluid" style="<?php echo advanced_acf_settings(); ?>">
	<div class="block-background">
		<?php echo block_background(); ?>
	</div>
	<div class="container">
		<div class="row stats-row">
			<?php if ( have_rows( 'stat_item' ) ) : ?>
				<?php while ( have_rows( 'stat_item' ) ) : the_row(); ?>
					<div class="stat-item">
						<div class="stat-number">
							<?php if ( $number = get_sub_field( 'number' ) ) : ?>
								<?php echo esc_html( $number ); ?>
							<?php endif; ?>
						</div>
						<div class="stat-label">
							<?php if ( $label = get_sub_field( 'label' ) ) : ?>
								<?php echo esc_html( $label ); ?>
							<?php endif; ?>
						</div>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
