<?php
/**
 * Leadership Page — Section 02: President Introduction Section
 *
 * @package Love_Family_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pres = function_exists( 'lfa_get_president_details' ) ? lfa_get_president_details() : [
	'name'          => 'Dr. Evans Akpo',
	'title'         => 'President, The Love Family Alumni – North America Zone',
	'photo_url'     => lfa_image_url( 'original-president-portrait.jpg' ),
	'biography'     => "Dr. Evans Akpo provides visionary leadership and oversees the strategic direction of the Love Family Alumni – North America Zone.\n\nOur leadership is committed to strengthening alumni relationships, preserving our shared heritage, and creating opportunities for meaningful service across generations.\n\nHis commitment to service, unity, and community impact continues to strengthen our alumni network across the region and beyond.",
	'read_more_url' => home_url( '/#president-message' ),
];

$president_portrait = ! empty( $pres['photo_url'] ) ? $pres['photo_url'] : lfa_image_url( 'original-president-portrait.jpg' );
$president_name     = ! empty( $pres['name'] ) ? $pres['name'] : 'Dr. Evans Akpo';
$president_title    = ! empty( $pres['title'] ) ? $pres['title'] : 'President, The Love Family Alumni – North America Zone';
$president_bio      = ! empty( $pres['biography'] ) ? $pres['biography'] : '';
$president_url      = ! empty( $pres['read_more_url'] ) ? $pres['read_more_url'] : home_url( '/#president-message' );
?>

<section class="leadership-president-section" aria-label="President's Introduction">
	<div class="lfa-container leadership-president-container">
		<div class="leadership-president-grid">
			<!-- Col 1: Portrait Media Frame -->
			<div class="leadership-president-media-col">
				<div class="leadership-portrait-frame">
					<img src="<?php echo esc_url( $president_portrait ); ?>" 
					     alt="<?php echo esc_attr( $president_name . ' — ' . $president_title ); ?>" 
					     width="520" 
					     height="620" 
					     class="leadership-portrait-img"
					     loading="eager">
				</div>
			</div>

			<!-- Col 2: Editorial Content -->
			<div class="leadership-president-content-col">
				<div class="leadership-president-eyebrow-wrap">
					<span class="leadership-president-eyebrow">PRESIDENT</span>
				</div>

				<h2 class="leadership-president-name"><?php echo esc_html( $president_name ); ?></h2>
				
				<div class="leadership-president-designation">
					<span><?php echo esc_html( $president_title ); ?></span>
				</div>

				<div class="leadership-president-divider" aria-hidden="true"></div>

				<div class="leadership-president-bio">
					<?php
					$paragraphs = array_filter( array_map( 'trim', explode( "\n", $president_bio ) ) );
					if ( empty( $paragraphs ) ) {
						$paragraphs = [
							'Dr. Evans Akpo provides visionary leadership and oversees the strategic direction of the Love Family Alumni – North America Zone.',
							'Our leadership is committed to strengthening alumni relationships, preserving our shared heritage, and creating opportunities for meaningful service across generations.',
							'His commitment to service, unity, and community impact continues to strengthen our alumni network across the region and beyond.',
						];
					}
					$p_idx = 0;
					foreach ( $paragraphs as $p_text ) :
						$lead_class = ( 0 === $p_idx ) ? ' class="bio-lead"' : '';
						?>
						<p<?php echo $lead_class; ?>><?php echo esc_html( $p_text ); ?></p>
						<?php
						$p_idx++;
					endforeach;
					?>
				</div>

				<div class="leadership-president-actions">
					<a href="<?php echo esc_url( $president_url ); ?>" class="btn btn-primary-red leadership-message-btn">
						<span>Read Full Message</span>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<line x1="5" y1="12" x2="19" y2="12"></line>
							<polyline points="12 5 19 12 12 19"></polyline>
						</svg>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
