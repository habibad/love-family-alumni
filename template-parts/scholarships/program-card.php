<?php
/**
 * Scholarships — Single Program Card (Task 01)
 *
 * @package Love_Family_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$program = $args['program'] ?? null;
if ( ! is_array( $program ) ) {
	return;
}

$id   = sanitize_html_class( $program['id'] );
$tone = in_array( $program['tone'], [ 'navy', 'crimson', 'gold' ], true ) ? $program['tone'] : 'navy';
?>
<article class="lfa-scholarships__program lfa-scholarships__program--<?php echo esc_attr( $tone ); ?>">
  <div class="lfa-scholarships__program-top">
    <div style="display:flex;align-items:center;gap:12px;">
      <span class="lfa-scholarships__program-number" aria-hidden="true"><?php echo esc_html( $program['number'] ); ?></span>
      <div style="width:44px;height:44px;border-radius:10px;background:#F8FAFC;border:1px solid #E2E8F0;display:flex;align-items:center;justify-content:center;color:var(--lfa-scholarships-navy);">
        <?php if ( '01' === $program['number'] ) : ?>
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        <?php elseif ( '02' === $program['number'] ) : ?>
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
        <?php else : ?>
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        <?php endif; ?>
      </div>
    </div>
    <?php if ( ! empty( $program['is_flagship'] ) ) : ?>
      <span class="lfa-scholarships__demo-badge" style="background:#0A203A;color:#E5C170;border-color:#C6933D;">FLAGSHIP ENDOWMENT</span>
    <?php else : ?>
      <span class="lfa-scholarships__demo-badge" style="background:#eff6ff;color:#1e40af;border-color:#bfdbfe;">ACTIVE PROGRAM</span>
    <?php endif; ?>
  </div>
  <p class="lfa-scholarships__program-category"><?php echo esc_html( $program['label'] ); ?></p>
  <h3><?php echo esc_html( $program['title'] ); ?></h3>
  <p class="lfa-scholarships__program-description"><?php echo esc_html( $program['description'] ); ?></p>
  <div class="lfa-scholarships__program-status"><span aria-hidden="true">&bull;</span> <?php echo esc_html( $program['status'] ); ?></div>
  <details class="lfa-scholarships__program-details">
    <summary>View Program Details &amp; Eligibility <span aria-hidden="true">&rarr;</span></summary>
    <div class="lfa-scholarships__program-details-content" style="padding: 12px 0; font-size: 0.88rem; line-height: 1.6;">
       <p style="margin-bottom: 8px;"><strong>Eligibility:</strong> <?php echo esc_html( $program['eligibility'] ); ?></p>
       <p style="margin-bottom: 8px;"><strong>Application Timeline:</strong> <?php echo esc_html( $program['deadline'] ); ?></p>
       <?php if ( ! empty( $program['award_type'] ) ) : ?>
         <p style="margin-bottom: 8px;"><strong>Award Scope:</strong> <?php echo esc_html( $program['award_type'] ); ?></p>
       <?php endif; ?>
       <p style="font-size: 0.8rem; color: #64748B; margin-top: 10px;"><strong>Notice:</strong> Complete application statement and supporting transcripts can be previewed in the interactive form below.</p>
    </div>
  </details>
</article>
