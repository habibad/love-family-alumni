<?php
/**
 * Conference — Program & Agenda Section (dynamic)
 *
 * Data sources (never fabricated):
 *  - Conference dates / venue / theme / verse  → wp_lfa_conferences row
 *  - Agenda                                   → details_json['program_info']
 *  - Featured sessions                        → published speakers' session_title / session_schedule
 *
 * program_info format (one entry per line, entered in Conference admin → "Daily Schedule & Workshops"):
 *   Day 1 — Thursday, August 12:          ← line ending with ":" becomes a day heading
 *   9:00 AM — Opening Worship             ← "time — title" (also accepts " - ", " – " or " | ")
 *   Registration & Welcome Reception      ← plain line = item without time
 *
 * @package Love_Family_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$conf = $args['conference'] ?? null;
if ( ! $conf && class_exists( 'LFA_Conference' ) ) {
	$conf = LFA_Conference::get_conference_by_id( 1 );
}

$details = ( $conf && ! empty( $conf->details_json ) ) ? ( json_decode( $conf->details_json, true ) ?: [] ) : [];

/* ---------- Dates, venue, theme ---------- */
$start_ts = ( $conf && ! empty( $conf->starts_at ) ) ? strtotime( $conf->starts_at ) : 0;
$end_ts   = ( $conf && ! empty( $conf->ends_at ) ) ? strtotime( $conf->ends_at ) : $start_ts;
if ( $end_ts < $start_ts ) {
	$end_ts = $start_ts;
}

$year  = $start_ts ? date_i18n( 'Y', $start_ts ) : '2027';
$theme = ( $conf && ! empty( $conf->theme ) ) ? $conf->theme : 'Thy Kingdom Come';
$verse = ( $conf && ! empty( $conf->verse ) ) ? $conf->verse : 'Matthew 6:10';

$date_label = '';
if ( $start_ts ) {
	if ( date( 'Y-m-d', $start_ts ) === date( 'Y-m-d', $end_ts ) ) {
		$date_label = date_i18n( 'F j, Y', $start_ts );
	} elseif ( date( 'Y-m', $start_ts ) === date( 'Y-m', $end_ts ) ) {
		$date_label = date_i18n( 'F j', $start_ts ) . '–' . date_i18n( 'j, Y', $end_ts );
	} else {
		$date_label = date_i18n( 'M j', $start_ts ) . ' – ' . date_i18n( 'M j, Y', $end_ts );
	}
}

$is_placeholder = static function ( string $text ): bool {
	$text = trim( $text );
	if ( '' === $text ) {
		return true;
	}
	return strlen( $text ) < 220
		&& (bool) preg_match( '/\b(TBA|TBD)\b|to be (announced|determined|released)|will be (released|announced|posted|published)|pending/i', $text );
};

$venue = '';
foreach ( [ $details['venue_name'] ?? '', $conf->location_summary ?? '' ] as $v ) {
	if ( ! $is_placeholder( (string) $v ) ) {
		$venue = rtrim( trim( $v ), '.' );
		break;
	}
}

/* Conference days derived from start/end (max 7 to guard against bad data) */
$conf_days = [];
if ( $start_ts ) {
	$day_ts = strtotime( date( 'Y-m-d', $start_ts ) );
	$last   = strtotime( date( 'Y-m-d', $end_ts ) );
	while ( $day_ts <= $last && count( $conf_days ) < 7 ) {
		$conf_days[] = $day_ts;
		$day_ts      = strtotime( '+1 day', $day_ts );
	}
}

/* ---------- Agenda from program_info ---------- */
$program_raw   = (string) ( $details['program_info'] ?? '' );
$has_program   = ! $is_placeholder( $program_raw );
$agenda_groups = [];

if ( $has_program ) {
	$current = [ 'heading' => '', 'items' => [] ];
	foreach ( preg_split( '/\r\n|\r|\n/', $program_raw ) as $line ) {
		$line = trim( $line, " \t-•*" );
		if ( '' === $line ) {
			continue;
		}
		if ( ':' === substr( $line, -1 ) ) {
			if ( $current['heading'] || $current['items'] ) {
				$agenda_groups[] = $current;
			}
			$current = [ 'heading' => rtrim( $line, ':' ), 'items' => [] ];
			continue;
		}
		$parts = preg_split( '/\s+(?:—|–|-|\|)\s+/u', $line, 2 );
		$current['items'][] = 2 === count( $parts )
			? [ 'time' => $parts[0], 'title' => $parts[1] ]
			: [ 'time' => '', 'title' => $line ];
	}
	if ( $current['heading'] || $current['items'] ) {
		$agenda_groups[] = $current;
	}
	$has_program = ! empty( $agenda_groups );
}

/* ---------- Featured sessions from speakers ---------- */
$sessions = [];
if ( $conf && class_exists( 'LFA_Conference' ) ) {
	$seen = [];
	foreach ( LFA_Conference::get_conference_speakers( (int) $conf->id, true ) as $spk ) {
		if ( empty( $spk->session_title ) ) {
			continue;
		}
		$key = strtolower( $spk->name . '|' . $spk->session_title );
		if ( isset( $seen[ $key ] ) ) {
			continue; // guard against duplicate speaker rows
		}
		$seen[ $key ] = true;
		$sessions[]   = [
			'title'    => $spk->session_title,
			'speaker'  => $spk->name,
			'schedule' => $spk->session_schedule,
			'keynote'  => 'keynote' === $spk->role,
		];
	}
}

/* ---------- Copy & status ---------- */
if ( $has_program ) {
	$status_text = 'Official schedule published';
	$status_mod  = 'published';
	$intro_text  = sprintf(
		'Join us%s%s for %s. Here is the official program as released by the conference planning committee.',
		$date_label ? ' ' . $date_label : '',
		$venue ? ' in ' . $venue : '',
		$theme ? '“' . $theme . '”' : 'the conference'
	);
} elseif ( $date_label ) {
	$status_text = 'Detailed schedule pending';
	$status_mod  = 'partial';
	$intro_text  = sprintf(
		'The conference is confirmed for %s%s. The detailed session schedule and workshop tracks will be posted here once released by the planning committee.',
		$date_label,
		$venue ? ' in ' . $venue : ''
	);
} else {
	$status_text = 'Official schedule pending';
	$status_mod  = 'pending';
	$intro_text  = 'Planning is underway. The official conference dates, session schedule and program details will be posted here when confirmed.';
}
?>
<section class="lfa-conf-program lfa-conf-section" id="conference-program" aria-labelledby="lfa-conf-program-title">
  <div class="lfa-conf-wrap lfa-conf-program__grid">
    <div class="lfa-conf-program__intro">
      <p class="lfa-conf-label lfa-conf-label--gold">PROGRAM &amp; AGENDA</p>
      <h2 id="lfa-conf-program-title">A Meaningful Time <em>Together.</em></h2>
      <p><?php echo esc_html( $intro_text ); ?></p>

      <?php if ( $date_label || $venue ) : ?>
        <ul class="lfa-conf-program__facts">
          <?php if ( $date_label ) : ?>
            <li><span>Dates</span><strong><?php echo esc_html( $date_label ); ?></strong></li>
          <?php endif; ?>
          <?php if ( $venue ) : ?>
            <li><span>Venue</span><strong><?php echo esc_html( $venue ); ?></strong></li>
          <?php endif; ?>
        </ul>
      <?php endif; ?>

      <span class="lfa-conf-status lfa-conf-status--light lfa-conf-status--<?php echo esc_attr( $status_mod ); ?>"><?php echo esc_html( $status_text ); ?></span>
    </div>

    <div class="lfa-conf-program__panel<?php echo ( $has_program || $conf_days || $sessions ) ? ' lfa-conf-program__panel--agenda' : ''; ?>" role="<?php echo $has_program ? 'region' : 'note'; ?>" aria-label="<?php echo esc_attr( $has_program ? 'Conference agenda' : 'Agenda announcement' ); ?>">
      <div class="lfa-conf-program__panel-top"><span><?php echo esc_html( $year ); ?></span><span>CONFERENCE PROGRAM</span></div>

      <?php if ( $has_program ) : ?>
        <div class="lfa-conf-agenda">
          <?php foreach ( $agenda_groups as $group ) : ?>
            <div class="lfa-conf-agenda__day">
              <?php if ( $group['heading'] ) : ?>
                <h3 class="lfa-conf-agenda__heading"><?php echo esc_html( $group['heading'] ); ?></h3>
              <?php endif; ?>
              <ul class="lfa-conf-agenda__list">
                <?php foreach ( $group['items'] as $item ) : ?>
                  <li>
                    <?php if ( $item['time'] ) : ?><span class="lfa-conf-agenda__time"><?php echo esc_html( $item['time'] ); ?></span><?php endif; ?>
                    <span class="lfa-conf-agenda__title"><?php echo esc_html( $item['title'] ); ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>

      <?php elseif ( $conf_days ) : ?>
        <h3>Detailed Program Coming Soon</h3>
        <ul class="lfa-conf-agenda__days">
          <?php foreach ( $conf_days as $i => $d ) : ?>
            <li>
              <span class="lfa-conf-agenda__time">Day <?php echo (int) ( $i + 1 ); ?></span>
              <span class="lfa-conf-agenda__title"><?php echo esc_html( date_i18n( 'l, F j', $d ) ); ?></span>
              <span class="lfa-conf-agenda__tba">Sessions TBA</span>
            </li>
          <?php endforeach; ?>
        </ul>

      <?php else : ?>
        <div class="lfa-conf-program__icon" aria-hidden="true">▤</div>
        <h3>Program To Be Announced</h3>
        <p>Full agenda, session details and speaker announcements will appear here after confirmation by the organizers.</p>
      <?php endif; ?>

      <?php if ( $sessions ) : ?>
        <div class="lfa-conf-agenda__sessions">
          <p class="lfa-conf-agenda__sessions-label">Featured Sessions</p>
          <ul class="lfa-conf-agenda__list">
            <?php foreach ( $sessions as $s ) : ?>
              <li>
                <?php if ( $s['schedule'] ) : ?><span class="lfa-conf-agenda__time"><?php echo esc_html( $s['schedule'] ); ?></span><?php endif; ?>
                <span class="lfa-conf-agenda__title">
                  <?php echo esc_html( $s['title'] ); ?>
                  <small><?php echo esc_html( ( $s['keynote'] ? 'Keynote · ' : '' ) . $s['speaker'] ); ?></small>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="lfa-conf-program__footer"><span><?php echo esc_html( strtoupper( $theme ) ); ?></span><span><?php echo esc_html( strtoupper( $verse ) ); ?></span></div>
    </div>
  </div>
</section>
