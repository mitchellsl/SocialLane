<?php
/**
 * Single Woning Template
 * Displays individual property details (objectdetail)
 */

get_header(); ?>

<div id="primary" class="content-area single-woning">
	<main id="main" class="site-main">
		
		<?php while ( have_posts() ) : the_post(); ?>
			
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				
				<div class="container">
					<header class="property-header">
						<?php 
						$status = get_field('status');
						if ( $status ) : ?>
							<span class="property-badge status-<?php echo esc_attr(sanitize_title($status)); ?>">
								<?php echo esc_html( $status ); ?>
							</span>
						<?php endif; ?>
						
						<h1 class="property-title"><?php the_title(); ?></h1>
						
						<?php 
						$price = get_field('vraagprijs');
						if ( $price ) : ?>
							<div class="property-main-price">
								<?php echo esc_html( $price ); ?>
							</div>
						<?php endif; ?>
					</header>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="property-hero-image">
						<?php the_post_thumbnail('full'); ?>
					</div>
				<?php endif; ?>

				<div class="container">
					<div class="property-content-wrap">
						
						<div class="property-main-content">
							<?php if ( $location = get_field('locatie') ) : ?>
								<div class="property-section">
									<h2>Locatie</h2>
									<p><?php echo esc_html( $location ); ?></p>
								</div>
							<?php endif; ?>
							
							<?php if ( has_excerpt() || get_the_content() ) : ?>
								<div class="property-section">
									<h2>Omschrijving</h2>
									<div class="property-description">
										<?php 
										if ( has_excerpt() ) {
											the_excerpt();
										}
										the_content(); 
										?>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="property-sidebar">
							<div class="property-kenmerken">
								<h3>Kenmerken</h3>
								
								<table class="kenmerken-table">
									<tbody>
										<?php if ( $status ) : ?>
											<tr>
												<th>Status</th>
												<td><?php echo esc_html( $status ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $price ) : ?>
											<tr>
												<th>Vraagprijs</th>
												<td><?php echo esc_html( $price ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $oppervlakte = get_field('woonoppervlakte') ) : ?>
											<tr>
												<th>Woonoppervlakte</th>
												<td><?php echo esc_html( $oppervlakte ); ?> m²</td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $perceeloppervlak = get_field('perceeloppervlak') ) : ?>
											<tr>
												<th>Perceeloppervlak</th>
												<td><?php echo esc_html( $perceeloppervlak ); ?> m²</td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $inhoud = get_field('inhoud') ) : ?>
											<tr>
												<th>Inhoud</th>
												<td><?php echo esc_html( $inhoud ); ?> m³</td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $kamers = get_field('aantal_kamers') ) : ?>
											<tr>
												<th>Aantal kamers</th>
												<td><?php echo esc_html( $kamers ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $slaapkamers = get_field('aantal_slaapkamers') ) : ?>
											<tr>
												<th>Aantal slaapkamers</th>
												<td><?php echo esc_html( $slaapkamers ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $bouwjaar = get_field('bouwjaar') ) : ?>
											<tr>
												<th>Bouwjaar</th>
												<td><?php echo esc_html( $bouwjaar ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $type_woning = get_field('type_woning') ) : ?>
											<tr>
												<th>Type woning</th>
												<td><?php echo esc_html( $type_woning ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $energieklasse = get_field('energieklasse') ) : ?>
											<tr>
												<th>Energieklasse</th>
												<td><?php echo esc_html( $energieklasse ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $verwarming = get_field('verwarming') ) : ?>
											<tr>
												<th>Verwarming</th>
												<td><?php echo esc_html( $verwarming ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $ligging = get_field('ligging') ) : ?>
											<tr>
												<th>Ligging</th>
												<td><?php echo esc_html( $ligging ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $tuin = get_field('tuin') ) : ?>
											<tr>
												<th>Tuin</th>
												<td><?php echo esc_html( $tuin ); ?></td>
											</tr>
										<?php endif; ?>
										
										<?php if ( $parkeergelegenheid = get_field('parkeergelegenheid') ) : ?>
											<tr>
												<th>Parkeergelegenheid</th>
												<td><?php echo esc_html( $parkeergelegenheid ); ?></td>
											</tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>

							<div class="property-contact-cta">
								<h3>Interesse?</h3>
								<p>Neem contact met ons op voor meer informatie of een bezichtiging.</p>
								<a href="<?php echo esc_url( home_url('/contact') ); ?>" class="button">Contact opnemen</a>
							</div>
						</div>

					</div>
				</div>

			</article>

		<?php endwhile; ?>

	</main>
</div>

<style>
.single-woning {
	padding: 40px 0;
}

.property-header {
	text-align: center;
	padding: 40px 0;
}

.property-badge {
	display: inline-block;
	padding: 8px 16px;
	border-radius: 4px;
	font-size: 14px;
	font-weight: 600;
	text-transform: uppercase;
	margin-bottom: 16px;
	background: rgba(0, 0, 0, 0.7);
	color: #fff;
}

.property-badge.status-beschikbaar {
	background: #22c55e;
	color: #fff;
}

.property-badge.status-verkocht,
.property-badge.status-verhuurd {
	background: #ef4444;
	color: #fff;
}

.property-badge.status-onder-bod {
	background: #f59e0b;
	color: #fff;
}

.property-title {
	font-size: 42px;
	font-weight: 700;
	margin-bottom: 16px;
	line-height: 1.2;
}

.property-main-price {
	font-size: 36px;
	font-weight: 700;
	color: #0066cc;
}

.property-hero-image {
	margin-bottom: 50px;
	max-height: 500px;
	overflow: hidden;
}

.property-hero-image img {
	width: 100%;
	height: auto;
	display: block;
	object-fit: cover;
}

.property-content-wrap {
	display: grid;
	grid-template-columns: 2fr 1fr;
	gap: 50px;
	margin-bottom: 60px;
}

.property-section {
	margin-bottom: 40px;
}

.property-section h2 {
	font-size: 28px;
	font-weight: 700;
	margin-bottom: 16px;
}

.property-description {
	font-size: 16px;
	line-height: 1.8;
	color: #333;
}

.property-sidebar {
	position: sticky;
	top: 20px;
	align-self: start;
}

.property-kenmerken,
.property-contact-cta {
	background: #f9f9f9;
	padding: 24px;
	border-radius: 8px;
	margin-bottom: 24px;
}

.property-kenmerken h3,
.property-contact-cta h3 {
	font-size: 20px;
	font-weight: 700;
	margin-bottom: 16px;
}

.kenmerken-table {
	width: 100%;
	border-collapse: collapse;
}

.kenmerken-table tr {
	border-bottom: 1px solid #e0e0e0;
}

.kenmerken-table tr:last-child {
	border-bottom: none;
}

.kenmerken-table th,
.kenmerken-table td {
	padding: 12px 0;
	text-align: left;
	font-size: 14px;
}

.kenmerken-table th {
	font-weight: 600;
	color: #666;
	width: 50%;
}

.kenmerken-table td {
	font-weight: 400;
	color: #111;
}

.property-contact-cta p {
	margin-bottom: 16px;
	font-size: 14px;
	line-height: 1.6;
}

.property-contact-cta .button {
	display: block;
	width: 100%;
	padding: 12px 24px;
	background: #0066cc;
	color: #fff;
	text-align: center;
	text-decoration: none;
	border-radius: 4px;
	font-weight: 600;
	transition: background 0.2s ease;
}

.property-contact-cta .button:hover {
	background: #0052a3;
}

@media (max-width: 768px) {
	.property-content-wrap {
		grid-template-columns: 1fr;
	}
	
	.property-sidebar {
		position: static;
	}
	
	.property-title {
		font-size: 32px;
	}
	
	.property-main-price {
		font-size: 28px;
	}
}
</style>

<?php
get_footer();
