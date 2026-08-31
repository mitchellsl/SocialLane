<?php
/**
 * Archive template for Woningen (Properties)
 * Displays the property listing page (aanbod)
 */

get_header(); ?>

<div id="primary" class="content-area archive-woning">
	<main id="main" class="site-main">
		
		<header class="page-header container">
			<h1 class="page-title">Woningaanbod</h1>
			<p class="archive-description">Bekijk ons huidige aanbod</p>
		</header>

		<div class="container">
			<?php if ( have_posts() ) : ?>
				
				<div class="property-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						
						<article id="post-<?php the_ID(); ?>" <?php post_class('property-card'); ?>>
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
								
								<h2 class="property-title">
									<a href="<?php the_permalink(); ?>">
										<?php the_title(); ?>
									</a>
								</h2>
							</div>
						</article>

					<?php endwhile; ?>
				</div>

				<?php
				the_posts_pagination(array(
					'mid_size'  => 2,
					'prev_text' => __('&laquo; Vorige', 'boilerlane'),
					'next_text' => __('Volgende &raquo;', 'boilerlane'),
				));
				?>

			<?php else : ?>
				
				<div class="no-results">
					<p><?php esc_html_e( 'Geen woningen gevonden.', 'boilerlane' ); ?></p>
				</div>

			<?php endif; ?>
		</div>

	</main>
</div>

<style>
.archive-woning {
	padding: 40px 0;
}

.page-header {
	text-align: center;
	margin-bottom: 50px;
	padding-top: 40px;
}

.page-title {
	font-size: 42px;
	font-weight: 700;
	margin-bottom: 12px;
}

.archive-description {
	font-size: 18px;
	color: #666;
}

.property-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
	gap: 30px;
	margin-bottom: 40px;
}

.property-card {
	background: #fff;
	border-radius: 8px;
	overflow: hidden;
	box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
	transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.property-card:hover {
	transform: translateY(-4px);
	box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.property-image {
	position: relative;
	overflow: hidden;
	height: 240px;
}

.property-image img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	transition: transform 0.3s ease;
}

.property-card:hover .property-image img {
	transform: scale(1.05);
}

.property-status {
	position: absolute;
	top: 12px;
	left: 12px;
	background: rgba(0, 0, 0, 0.7);
	color: #fff;
	padding: 6px 12px;
	border-radius: 4px;
	font-size: 12px;
	font-weight: 600;
	text-transform: uppercase;
}

.property-status.status-beschikbaar {
	background: #22c55e;
}

.property-status.status-verkocht,
.property-status.status-verhuurd {
	background: #ef4444;
}

.property-status.status-onder-bod {
	background: #f59e0b;
}

.property-info {
	padding: 20px;
}

.property-specs {
	display: flex;
	gap: 12px;
	margin-bottom: 8px;
	font-size: 14px;
	color: #666;
}

.property-price {
	font-size: 24px;
	font-weight: 700;
	color: #111;
	margin-bottom: 8px;
}

.property-title {
	font-size: 18px;
	font-weight: 600;
	line-height: 1.4;
	margin: 0;
}

.property-title a {
	color: #111;
	text-decoration: none;
	transition: color 0.2s ease;
}

.property-title a:hover {
	color: #0066cc;
}

.no-results {
	text-align: center;
	padding: 60px 20px;
	font-size: 18px;
	color: #666;
}

.pagination {
	display: flex;
	justify-content: center;
	gap: 10px;
	margin-top: 40px;
}

.pagination .page-numbers {
	padding: 8px 16px;
	background: #f0f0f0;
	color: #333;
	text-decoration: none;
	border-radius: 4px;
	transition: background 0.2s ease;
}

.pagination .page-numbers:hover,
.pagination .page-numbers.current {
	background: #0066cc;
	color: #fff;
}
</style>

<?php
get_footer();
