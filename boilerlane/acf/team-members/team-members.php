<?php
/**
 * Team Members Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'team-members-' . $block['id'];
if( !empty($block['anchor']) ) {
		$id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'team-members';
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
		<?php if ( $heading = get_field( 'heading' ) ) : ?>
			<div class="team-heading">
				<h2><?php echo esc_html( $heading ); ?></h2>
			</div>
		<?php endif; ?>
		<div class="row team-row">
			<?php if ( have_rows( 'team_member' ) ) : ?>
				<?php while ( have_rows( 'team_member' ) ) : the_row(); ?>
					<div class="team-member-card">
						<?php
						$image = get_sub_field( 'photo' );
						if ( $image ) : ?>
							<div class="team-member-photo">
								<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" />
							</div>
						<?php endif; ?>
						<div class="team-member-info">
							<?php if ( $name = get_sub_field( 'name' ) ) : ?>
								<h3 class="team-member-name"><?php echo esc_html( $name ); ?></h3>
							<?php endif; ?>
							<?php if ( $title = get_sub_field( 'title' ) ) : ?>
								<p class="team-member-title"><?php echo esc_html( $title ); ?></p>
							<?php endif; ?>
							<?php if ( $bio = get_sub_field( 'bio' ) ) : ?>
								<div class="team-member-bio"><?php echo wp_kses_post( $bio ); ?></div>
							<?php endif; ?>
						</div>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
