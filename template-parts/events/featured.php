<?php
/**
 * Events Page — Section 02: Featured Event (Conference)
 *
 * Fully driven by the LFA Conference subsystem: title, theme, verse, dates,
 * venue, banner, lifecycle status, registration state and CTA all resolve
 * from the featured conference record. Static copy is used only as a
 * fallback when the plugin or a record is unavailable.
 *
 * @package Love_Family_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------------
 * 1. Resolve the featured conference
 *    Priority: flagship slug (published) → next upcoming published
 *    conference → most recent published conference.
 * ------------------------------------------------------------------- */
$conf   = null;
$now_ts = current_time( 'timestamp', true );

if ( class_exists( 'LFA_Conference' ) ) {
	$flagship = LFA_Conference::get_conference( '2027-biennial-conference' );
	if ( $flagship && 'published' === $flagship->published_status ) {
		$conf = $flagship;
	} else {
		$published = LFA_Conference::get_published_conferences(); // ordered by starts_at ASC
		foreach ( $published as $candidate ) {
			$cand_end = ! empty( $candidate->ends_at ) ? strtotime( $candidate->ends_at ) : strtotime( $candidate->starts_at );
			if ( $cand_end && $cand_end >= $now_ts ) {
				$conf = $candidate;
				break;
			}
		}
		if ( ! $conf && ! empty( $published ) ) {
			$conf = end( $published );
		}
	}
}

$details = [];
if ( $conf && ! empty( $conf->details_json ) ) {
	$details = json_decode( $conf->details_json, true ) ?: [];
}

/**
 * Detects placeholder values such as "Host City TBA" / "TBD".
 */
$is_pending_value = static function ( string $value ): bool {
	return '' === trim( $value ) || (bool) preg_match( '/\b(TBA|TBD)\b|to be (announced|determined)/i', $value );
};

/* ---------------------------------------------------------------------
 * 2. Core fields
 * ------------------------------------------------------------------- */
$start_ts = ( $conf && ! empty( $conf->starts_at ) ) ? strtotime( $conf->starts_at ) : 0;
$end_ts   = ( $conf && ! empty( $conf->ends_at ) ) ? strtotime( $conf->ends_at ) : $start_ts;
if ( $end_ts < $start_ts ) {
	$end_ts = $start_ts;
}

$conf_year  = $start_ts ? date_i18n( 'Y', $start_ts ) : '';
$conf_title = ( $conf && ! empty( $conf->title ) ) ? $conf->title : 'Upcoming Conference';
$conf_theme = ( $conf && ! empty( $conf->theme ) ) ? $conf->theme : '';
$conf_verse = ( $conf && ! empty( $conf->verse ) ) ? $conf->verse : '';
$conf_url   = ( $conf && class_exists( 'LFA_Conference' ) ) ? LFA_Conference::get_conference_url( $conf ) : home_url( '/conference/' );
$reg_url    = $conf_url . '#conference-registration';
$organizer  = ! empty( $details['organizer'] ) ? $details['organizer'] : 'Love Family Alumni — North America Zone';
$location   = ( $conf && ! empty( $conf->location_summary ) ) ? $conf->location_summary : '';

$conf_desc = ! empty( $details['blurb'] )
	? $details['blurb']
	: 'The flagship continental gathering uniting Love Family Alumni across the United States, Canada, and our global diaspora. Join fellow alumni for an inspiring weekend of fellowship, worship, leadership renewal, and collaborative impact.';

/* Date range */
$date_label   = 'To Be Announced';
$date_pending = true;
if ( $start_ts ) {
	$date_pending = false;
	if ( date( 'Y-m-d', $start_ts ) === date( 'Y-m-d', $end_ts ) ) {
		$date_label = date_i18n( 'F j, Y', $start_ts );
	} elseif ( date( 'Y-m', $start_ts ) === date( 'Y-m', $end_ts ) ) {
		$date_label = date_i18n( 'F j', $start_ts ) . '–' . date_i18n( 'j, Y', $end_ts );
	} elseif ( date( 'Y', $start_ts ) === date( 'Y', $end_ts ) ) {
		$date_label = date_i18n( 'M j', $start_ts ) . ' – ' . date_i18n( 'M j, Y', $end_ts );
	} else {
		$date_label = date_i18n( 'M j, Y', $start_ts ) . ' – ' . date_i18n( 'M j, Y', $end_ts );
	}
}

/* Venue: specific venue name first, then location summary */
$venue_name  = ! empty( $details['venue_name'] ) ? $details['venue_name'] : '';
$venue_label = '';
if ( $venue_name && ! $is_pending_value( $venue_name ) ) {
	$venue_label = $venue_name;
} elseif ( $location ) {
	$venue_label = $location;
} elseif ( $venue_name ) {
	$venue_label = $venue_name;
}
$venue_pending = $is_pending_value( $venue_label );
if ( '' === $venue_label ) {
	$venue_label = 'To Be Announced';
}

/* Banner image */
$featured_img = '';
if ( ! empty( $details['banner_image_url'] ) ) {
	$featured_img = $details['banner_image_url'];
} elseif ( ! empty( $details['banner_image_id'] ) ) {
	$featured_img = wp_get_attachment_image_url( (int) $details['banner_image_id'], 'large' );
}
if ( empty( $featured_img ) ) {
	$featured_img = lfa_image_url( 'conference-cinematic-bg.jpg' );
}

/* ---------------------------------------------------------------------
 * 3. Lifecycle + registration state (mirrors LFA_Conference::validate_registration)
 * ------------------------------------------------------------------- */
$opens_ts  = ( $conf && ! empty( $conf->registration_opens_at ) ) ? strtotime( $conf->registration_opens_at ) : 0;
$closes_ts = ( $conf && ! empty( $conf->registration_closes_at ) ) ? strtotime( $conf->registration_closes_at ) : 0;

$is_concluded = $end_ts && $end_ts < $now_ts;
$is_live      = ! $is_concluded && $start_ts && $start_ts <= $now_ts;
$reg_enabled  = $conf && 'open' === $conf->registration_status;
$reg_upcoming = $reg_enabled && $opens_ts && $opens_ts > $now_ts;
$reg_expired  = $reg_enabled && $closes_ts && $closes_ts < $now_ts;
$reg_open     = $conf && class_exists( 'LFA_Conference' )
	? LFA_Conference::get_registration_state( $conf )['is_open'] // also requires active priced tickets
	: ( $reg_enabled && ! $reg_upcoming && ! $reg_expired && ! $is_concluded );

if ( ! $conf ) {
	$status_label = 'Coming Soon';
	$status_mod   = 'pending';
	$notice_text  = 'Conference details will be published here once announced.';
} elseif ( $is_concluded ) {
	$status_label = 'Concluded';
	$status_mod   = 'concluded';
	$notice_text  = 'Thank you to everyone who joined us. Stay tuned for the next gathering.';
} elseif ( $is_live ) {
	$status_label = 'Happening Now';
	$status_mod   = 'live';
	$notice_text  = 'The conference is currently in session.';
} elseif ( $reg_open ) {
	$status_label = 'Registration Open';
	$status_mod   = 'open';
	$notice_text  = $closes_ts
		? sprintf( 'Registration closes %s.', date_i18n( 'F j, Y', $closes_ts ) )
		: 'Registration is open to active Love Family Alumni members.';
} elseif ( $reg_upcoming ) {
	$status_label = 'Registration Opens Soon';
	$status_mod   = 'pending';
	$notice_text  = sprintf( 'Registration opens %s.', date_i18n( 'F j, Y', $opens_ts ) );
} elseif ( $reg_expired ) {
	$status_label = 'Registration Closed';
	$status_mod   = 'closed';
	$notice_text  = 'The registration deadline has passed.';
} else {
	$status_label = 'Planning in Progress';
	$status_mod   = 'pending';
	$notice_text  = 'Early registration notices will be published here upon ratification.';
}

$cta_url   = $reg_open ? $reg_url : $conf_url;
$cta_label = $reg_open ? 'Register Now' : 'View Conference Details';

$caption_title = $conf_year ? $conf_year . ' Biennial Flagship' : $conf_title;
$caption_sub   = $location ?: $organizer;
?>

<section class="events-featured-section" id="featured-conference" aria-label="<?php echo esc_attr( 'Featured Event: ' . $conf_title ); ?>">
	<div class="lfa-container">

		<div class="featured-event-card">
			<div class="featured-event-grid">

				<!-- Media Column -->
				<div class="featured-media-col">
					<div class="featured-media-wrapper">
						<img src="<?php echo esc_url( $featured_img ); ?>"
						     alt="<?php echo esc_attr( $conf_title ); ?>"
						     class="featured-media-img"
						     loading="lazy"
						     decoding="async">
						<div class="featured-media-overlay" aria-hidden="true"></div>

						<div class="featured-media-badge">
							<span class="media-badge-icon" aria-hidden="true">&#9733;</span>
							<span class="media-badge-text">Continental Assembly</span>
						</div>

						<div class="featured-media-caption">
							<span class="media-caption-title"><?php echo esc_html( $caption_title ); ?></span>
							<span class="media-caption-sub"><?php echo esc_html( $caption_sub ); ?></span>
						</div>
					</div>
				</div>

				<!-- Editorial Information Column -->
				<div class="featured-content-col">
					<div class="featured-content-inner">

						<div class="featured-tag-row">
							<span class="featured-pill-badge">FEATURED EVENT</span>
							<span class="featured-status-pill featured-status-pill--<?php echo esc_attr( $status_mod ); ?>"><?php echo esc_html( $status_label ); ?></span>
						</div>

						<h2 class="featured-event-title"><?php echo esc_html( $conf_title ); ?></h2>

						<?php if ( $conf_theme ) : ?>
						<div class="featured-theme-box">
							<span class="theme-label">OFFICIAL THEME</span>
							<h3 class="theme-quote">&ldquo;<?php echo esc_html( strtoupper( $conf_theme ) ); ?>&rdquo;</h3>
							<?php if ( $conf_verse ) : ?>
								<span class="theme-scripture"><?php echo esc_html( $conf_verse ); ?></span>
							<?php endif; ?>
						</div>
						<?php endif; ?>

						<p class="featured-event-desc"><?php echo esc_html( $conf_desc ); ?></p>

						<div class="featured-meta-grid">
							<div class="featured-meta-item">
								<svg class="meta-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
									<line x1="16" y1="2" x2="16" y2="6"></line>
									<line x1="8" y1="2" x2="8" y2="6"></line>
									<line x1="3" y1="10" x2="21" y2="10"></line>
								</svg>
								<div class="meta-text-wrap">
									<span class="meta-label">Date</span>
									<?php if ( $date_pending ) : ?>
										<span class="meta-val meta-val-pending"><?php echo esc_html( $date_label ); ?></span>
									<?php else : ?>
										<time class="meta-val" datetime="<?php echo esc_attr( date( 'Y-m-d', $start_ts ) ); ?>"><?php echo esc_html( $date_label ); ?></time>
									<?php endif; ?>
								</div>
							</div>

							<div class="featured-meta-item">
								<svg class="meta-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
									<circle cx="12" cy="10" r="3"></circle>
								</svg>
								<div class="meta-text-wrap">
									<span class="meta-label">Venue</span>
									<span class="meta-val<?php echo $venue_pending ? ' meta-val-pending' : ''; ?>"><?php echo esc_html( $venue_label ); ?></span>
								</div>
							</div>
						</div>

						<div class="featured-actions-row">
							<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn-crimson featured-btn-cta">
								<span><?php echo esc_html( $cta_label ); ?></span>
								<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<line x1="5" y1="12" x2="19" y2="12"></line>
									<polyline points="12 5 19 12 12 19"></polyline>
								</svg>
							</a>
							<span class="featured-notice-inline"><?php echo esc_html( $notice_text ); ?></span>
						</div>

					</div>
				</div>

			</div>
		</div>

	</div>
</section>
