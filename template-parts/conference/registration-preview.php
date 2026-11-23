<?php
/**
 * Conference 2027 — Dynamic Registration Section
 *
 * Connects the approved frontend registration UI to authoritative WordPress data.
 * Safe default: displays "Not yet open" notice until registration is opened and ticket fees configured.
 *
 * @package Love_Family_Theme
 */

if (!defined('ABSPATH')) { exit; }

$conf = $args['conference'] ?? (class_exists('LFA_Conference') ? LFA_Conference::get_conference() : null);
$reg_state = class_exists('LFA_Conference') ? LFA_Conference::get_registration_state($conf) : ['is_open' => false, 'code' => 'closed', 'label' => 'Not yet open', 'message' => '', 'tickets' => []];
$is_open = $reg_state['is_open'];
$tickets = $reg_state['tickets'];
$has_tickets = !empty($tickets);
$conf_details = ($conf && !empty($conf->details_json)) ? (json_decode($conf->details_json, true) ?: []) : [];
$conf_year = ($conf && !empty($conf->starts_at)) ? substr($conf->starts_at, 0, 4) : '';

$is_logged_in = is_user_logged_in();
$current_uid  = get_current_user_id();
$is_approved  = $is_logged_in && class_exists('LFA_Core') && LFA_Core::is_approved($current_uid);
$guest_allowed = $conf && (int)$conf->guest_registration_enabled === 1;
$detail_url = $conf ? LFA_Conference::get_conference_url($conf) : home_url('/conference/2027/');

$user = $is_logged_in ? wp_get_current_user() : null;
$default_name  = $user ? $user->display_name : '';
$default_email = $user ? $user->user_email : '';
$default_phone = $is_logged_in ? (string)get_user_meta($current_uid, 'lfa_phone', true) : '';
$default_chap  = $is_logged_in ? (string)get_user_meta($current_uid, 'lfa_city', true) : '';

$paypal_ready = class_exists('LFA_Gateway_Settings') ? LFA_Gateway_Settings::is_paypal_enabled() : (class_exists('LFA_PayPal_Settings') && LFA_PayPal_Settings::is_payments_enabled());
$stripe_ready = class_exists('LFA_Gateway_Settings') ? LFA_Gateway_Settings::is_stripe_test_enabled() : false;
$gateway_enabled = $paypal_ready || $stripe_ready;

$eligibility = class_exists('LFA_Payment_Entitlements')
    ? LFA_Payment_Entitlements::get_conference_eligibility_state($current_uid)
    : [
        'eligible' => false,
        'state' => 'guest',
        'title' => 'Membership Required',
        'message' => 'Conference registration is available exclusively to active Love Family Alumni members.',
        'primary_cta' => ['label' => 'Member Login', 'url' => home_url('/member-login/')],
        'secondary_cta' => ['label' => 'Become a Member', 'url' => home_url('/membership/')]
    ];

$existing_reg = null;
$existing_inv = null;
if ($is_logged_in && $conf && class_exists('LFA_Conference')) {
    global $wpdb;
    $t_reg = LFA_Conference::table_registrations();
    $t_cinv = LFA_Conference::table_invoices();
    $existing_reg = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM {$t_reg} WHERE conference_id = %d AND owner_user_id = %d AND status IN ('confirmed', 'awaiting_payment', 'payment_pending_verification') ORDER BY id DESC LIMIT 1",
        $conf->id,
        $current_uid
    ));
    if ($existing_reg) {
        $existing_inv = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$t_cinv} WHERE registration_id = %d ORDER BY id DESC LIMIT 1",
            $existing_reg->id
        ));
    }
}
$conf_due_dollars = ($existing_reg && !empty($existing_reg->amount_cents_snapshot)) ? number_format($existing_reg->amount_cents_snapshot / 100, 2) : '150.00';
?>
<section class="lfa-conf-registration lfa-conf-section" id="conference-registration" aria-labelledby="lfa-conf-registration-title">
  <div class="lfa-conf-wrap lfa-conf-registration__grid">
    <div class="lfa-conf-registration__info">
      <p class="lfa-conf-label">REGISTRATION INFORMATION</p>
      <h2 id="lfa-conf-registration-title">Your Place in the <em>Family Gathering.</em></h2>

      <?php if ($is_open && $has_tickets) : ?>
        <p>Registration for the <?php echo esc_html($conf->title); ?> is now active. Please select your attendance category and complete your registration details below.</p>
        <?php if (!empty($conf->registration_closes_at)) : ?>
          <p><strong>Registration deadline:</strong> <?php echo esc_html(wp_date('F j, Y \a\t g:i A', strtotime($conf->registration_closes_at))); ?></p>
        <?php endif; ?>
      <?php else : ?>
        <p><?php echo esc_html($reg_state['message'] ?: 'Registration is not open yet. Ticket options, fees, attendee requirements and payment instructions will be shared once finalized by the conference organizers.'); ?></p>
      <?php endif; ?>

      <?php if (!empty($conf_details['registration_notes'])) : ?>
        <p><?php echo nl2br(esc_html($conf_details['registration_notes'])); ?></p>
      <?php endif; ?>
      <?php if (!empty($conf_details['refund_policy'])) : ?>
        <details class="lfa-conf-refund-policy" style="margin:0 0 22px;border:1px solid #e2e8f0;border-radius:8px;padding:10px 14px;background:#fff;">
          <summary style="cursor:pointer;font-weight:700;color:#0a203a;">Fee &amp; Refund Policy</summary>
          <p style="margin:10px 0 0;font-size:14px;line-height:1.6;color:#475569;"><?php echo nl2br(esc_html($conf_details['refund_policy'])); ?></p>
        </details>
      <?php endif; ?>

      <div class="lfa-conf-registration__steps">
        <div><strong>01</strong><span>Official registration announcement</span></div>
        <div><strong>02</strong><span>Attendee details and options</span></div>
        <div><strong>03</strong><span>Secure payment, if applicable</span></div>
        <div><strong>04</strong><span>Registration confirmation</span></div>
      </div>
    </div>

    <div class="lfa-conf-registration__panel" aria-label="Conference Registration Panel">
      <div class="lfa-conf-registration__panel-head">
        <span><?php echo esc_html(trim($conf_year . ' CONFERENCE')); ?></span>
        <?php if ($is_open && $has_tickets) : ?>
          <span class="lfa-conf-status" style="background:#dcfce7;color:#166534;padding:4px 10px;border-radius:4px;font-weight:700;">Registration Open</span>
        <?php else : ?>
          <span class="lfa-conf-status"><?php echo esc_html($reg_state['label']); ?></span>
        <?php endif; ?>
      </div>

      <?php if ($is_open && $has_tickets) : ?>

        <?php if (empty($eligibility['eligible'])) : ?>
          <h3><?php echo esc_html($eligibility['title']); ?></h3>
          <p style="color:#475569;font-size:15px;line-height:1.6;margin-top:8px;"><?php echo esc_html($eligibility['message']); ?></p>
          <div style="margin-top:24px;display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
            <?php if (!empty($eligibility['primary_cta'])) : ?>
              <a href="<?php echo esc_url($eligibility['primary_cta']['url']); ?>" class="lfa-conf-btn lfa-conf-btn--crimson" style="display:inline-flex;padding:12px 24px;border-radius:6px;font-weight:700;text-decoration:none;background:#ab1640;color:#fff;">
                <?php echo esc_html($eligibility['primary_cta']['label']); ?> &rarr;
              </a>
            <?php endif; ?>
            <?php if (!empty($eligibility['secondary_cta'])) : ?>
              <a href="<?php echo esc_url($eligibility['secondary_cta']['url']); ?>" style="display:inline-flex;padding:12px 24px;border-radius:6px;font-weight:700;text-decoration:none;background:#f8fafc;color:#0f2942;border:1px solid #cbd5e1;">
                <?php echo esc_html($eligibility['secondary_cta']['label']); ?>
              </a>
            <?php endif; ?>
          </div>

        <?php elseif ($existing_reg && $existing_reg->status === 'confirmed') : ?>
          <!-- State: Confirmed Registration -->
          <div class="lfa-conf-reg-confirmed-box" style="background:#f0fdf4;border:2px solid #86efac;border-radius:12px;padding:24px;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
              <span style="font-size:30px;line-height:1;">🎉</span>
              <div>
                <span style="display:inline-block;background:#16a34a;color:#fff;font-size:11px;font-weight:800;padding:2px 8px;border-radius:4px;letter-spacing:0.5px;text-transform:uppercase;">Registration Confirmed</span>
                <h3 style="margin:4px 0 0 0;font-size:19px;color:#14532d;font-weight:800;">You are attending <?php echo esc_html($conf->title); ?>!</h3>
              </div>
            </div>
            <div style="background:#ffffff;border:1px solid #bbf7d0;border-radius:8px;padding:16px;margin:16px 0;font-size:14px;color:#334155;">
              <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(170px, 1fr));gap:12px;">
                <div>
                  <small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Pass Reference</small>
                  <strong style="color:#0a203a;font-family:monospace;font-size:14px;"><?php echo esc_html($existing_reg->registration_number); ?></strong>
                </div>
                <div>
                  <small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Pass Tier</small>
                  <strong style="color:#0a203a;"><?php echo esc_html($existing_reg->ticket_name_snapshot); ?></strong>
                </div>
                <div>
                  <small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Payment Status</small>
                  <span style="background:#dcfce7;color:#166534;font-weight:700;padding:2px 8px;border-radius:4px;font-size:12px;display:inline-block;">✓ PAID &amp; CONFIRMED</span>
                </div>
              </div>
            </div>
            <a href="<?php echo esc_url(home_url('/member-dashboard/#conference')); ?>" class="lfa-conf-btn" style="display:inline-flex;padding:12px 24px;border-radius:6px;font-weight:700;text-decoration:none;background:#0f2942;color:#fff;">
              View Pass &amp; Official Receipt in Member Dashboard &rarr;
            </a>
          </div>

        <?php elseif ($existing_reg && in_array($existing_reg->status, ['awaiting_payment', 'payment_pending_verification'], true)) : ?>
          <!-- State: Awaiting Payment with Direct Checkout Buttons -->
          <div class="lfa-conf-reg-pending-card" style="background:#fffbeb;border:2px solid #f59e0b;border-radius:12px;padding:24px;box-shadow:0 4px 12px rgba(245,158,11,0.12);">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
              <span style="font-size:30px;line-height:1;">⚠️</span>
              <div>
                <span style="display:inline-block;background:#f59e0b;color:#fff;font-size:11px;font-weight:800;padding:2px 8px;border-radius:4px;letter-spacing:0.5px;text-transform:uppercase;">Registration Created &bull; Payment Required</span>
                <h3 style="margin:4px 0 0 0;font-size:19px;color:#0a203a;font-weight:800;">Complete Your Conference Pass Payment</h3>
              </div>
            </div>

            <div style="background:#ffffff;border:1px solid #fde68a;border-radius:8px;padding:16px;margin:16px 0;font-size:14px;color:#334155;">
              <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(160px, 1fr));gap:12px;">
                <div>
                  <small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Registration Reference</small>
                  <strong style="color:#0a203a;font-family:monospace;font-size:14px;"><?php echo esc_html($existing_reg->registration_number); ?></strong>
                </div>
                <div>
                  <small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Selected Pass Tier</small>
                  <strong style="color:#0a203a;"><?php echo esc_html($existing_reg->ticket_name_snapshot); ?></strong>
                </div>
                <div>
                  <small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Amount Due</small>
                  <strong style="color:#b91c1c;font-size:16px;">$<?php echo esc_html($conf_due_dollars); ?> USD</strong>
                </div>
                <div>
                  <small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Attendance Status</small>
                  <span style="background:#fef3c7;color:#92400e;font-weight:700;padding:2px 8px;border-radius:4px;font-size:12px;display:inline-block;">Awaiting Payment</span>
                </div>
              </div>
            </div>

            <p style="margin:0 0 16px 0;font-size:14px;color:#78350f;line-height:1.5;">
              You have already registered for the <strong><?php echo esc_html($conf->title); ?></strong>. Your seat is reserved, but your pass is <strong>not confirmed until payment is settled</strong>. Click below to pay online now:
            </p>

            <div style="display:flex;flex-direction:column;gap:12px;">
              <?php if ($paypal_ready && $existing_inv) : ?>
                <button type="button" class="lfa-conf-direct-pay" data-gateway="paypal" data-invoice-id="<?php echo esc_attr($existing_inv->id); ?>" style="width:100%;background:#ffc439;border:1px solid #e0a800;color:#003087;padding:14px 20px;border-radius:6px;font-weight:750;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 2px 4px rgba(0,0,0,0.06);">
                  <span>🅿️ Pay $<?php echo esc_html($conf_due_dollars); ?> USD with PayPal &rarr;</span>
                </button>
              <?php endif; ?>

              <?php if ($stripe_ready && $existing_inv) : ?>
                <button type="button" class="lfa-conf-direct-pay" data-gateway="stripe" data-invoice-id="<?php echo esc_attr($existing_inv->id); ?>" style="width:100%;background:#635bff;border:1px solid #635bff;color:#fff;padding:14px 20px;border-radius:6px;font-weight:750;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 2px 4px rgba(99,91,255,0.2);">
                  <span>💳 Pay $<?php echo esc_html($conf_due_dollars); ?> USD with Debit / Credit Card (Stripe) &rarr;</span>
                </button>
              <?php endif; ?>

              <a href="<?php echo esc_url(home_url('/member-dashboard/#conference')); ?>" style="display:flex;align-items:center;justify-content:center;background:#0f2942;color:#fff;padding:12px 20px;border-radius:6px;text-decoration:none;font-weight:700;font-size:14px;text-align:center;">
                <span>View &amp; Manage Pass in Member Dashboard &rarr;</span>
              </a>
            </div>
          </div>

        <?php else : ?>
          <!-- State: New Registration Form -->
          <h3>Register for <?php echo esc_html($conf->title); ?></h3>
          <p>Reserve your pass for the gathering. Review attendance details before submitting.</p>

          <div id="lfa-conf-reg-alert" style="display:none;margin-bottom:16px;"></div>

          <form id="lfa-conf-reg-form" style="display:grid;gap:16px;">
            <input type="hidden" name="conference_id" value="<?php echo (int)$conf->id; ?>">

            <label style="color:#0a203a;font-weight:700;font-size:13px;display:grid;gap:6px;">
              Ticket Category *
              <select name="ticket_type_id" id="lfa-reg-ticket-select" required style="border:1px solid #dae0e8;background:#fff;border-radius:6px;min-height:44px;padding:8px 12px;color:#0a203a;font-weight:600;">
                <option value="">-- Select an Approved Category --</option>
                <?php foreach ($tickets as $t) : ?>
                  <option value="<?php echo esc_attr($t->id); ?>">
                    <?php echo esc_html($t->name); ?> &mdash; $<?php echo esc_html(number_format($t->amount_cents / 100, 2)); ?> USD
                  </option>
                <?php endforeach; ?>
              </select>
            </label>

            <label style="color:#0a203a;font-weight:700;font-size:13px;display:grid;gap:6px;">
              Primary Attendee Full Name *
              <input type="text" name="full_name" value="<?php echo esc_attr($default_name); ?>" required placeholder="Your full name" style="border:1px solid #dae0e8;background:#fff;border-radius:6px;min-height:44px;padding:8px 12px;color:#0a203a;">
            </label>

            <label style="color:#0a203a;font-weight:700;font-size:13px;display:grid;gap:6px;">
              Email Address *
              <input type="email" name="email" value="<?php echo esc_attr($default_email); ?>" required placeholder="Your email address" style="border:1px solid #dae0e8;background:#fff;border-radius:6px;min-height:44px;padding:8px 12px;color:#0a203a;">
            </label>

            <label style="color:#0a203a;font-weight:700;font-size:13px;display:grid;gap:6px;">
              Phone Number
              <input type="tel" name="phone" value="<?php echo esc_attr($default_phone); ?>" placeholder="Your telephone number" style="border:1px solid #dae0e8;background:#fff;border-radius:6px;min-height:44px;padding:8px 12px;color:#0a203a;">
            </label>

            <label style="color:#0a203a;font-weight:700;font-size:13px;display:grid;gap:6px;">
              Regional Chapter / State
              <input type="text" name="chapter" value="<?php echo esc_attr($default_chap); ?>" placeholder="e.g. Texas Chapter, Ontario, etc." style="border:1px solid #dae0e8;background:#fff;border-radius:6px;min-height:44px;padding:8px 12px;color:#0a203a;">
            </label>

            <label style="color:#0a203a;font-weight:700;font-size:13px;display:grid;gap:6px;">
              Dietary or Accessibility Needs
              <textarea name="dietary" rows="2" placeholder="None, vegetarian, wheelchair access, etc." style="border:1px solid #dae0e8;background:#fff;border-radius:6px;padding:8px 12px;color:#0a203a;resize:vertical;"></textarea>
            </label>

            <label style="color:#0a203a;font-weight:700;font-size:13px;display:grid;gap:6px;">
              Emergency Contact Name &amp; Phone
              <input type="text" name="emergency_contact" placeholder="Name and emergency phone number" style="border:1px solid #dae0e8;background:#fff;border-radius:6px;min-height:44px;padding:8px 12px;color:#0a203a;">
            </label>

            <label style="display:flex;align-items:flex-start;gap:10px;font-size:13px;color:#334155;margin-top:6px;cursor:pointer;">
              <input type="checkbox" name="consent_agreed" value="1" required style="margin-top:3px;">
              <span>I confirm attendance details and agree to Love Family Alumni conference policies and code of conduct.</span>
            </label>

            <button type="submit" id="lfa-conf-submit-btn" style="background:#ab1640;color:#fff;border:none;border-radius:6px;font-weight:750;padding:14px;font-size:15px;cursor:pointer;margin-top:8px;">
              Submit Conference Registration &rarr;
            </button>
          </form>
        <?php endif; ?>

      <?php else : ?>
        <!-- Default Safe Preview / Not Open -->
        <h3>Registration Preview</h3>
        <p>This illustrates the information the final registration flow will collect once registration is officially announced. It is not currently accepting entries.</p>
        <fieldset disabled class="lfa-conf-registration__fieldset">
          <label>Full name<input type="text" placeholder="Your full name" autocomplete="off"></label>
          <label>Email address<input type="email" placeholder="Your email address" autocomplete="off"></label>
          <label>Attendance option<select><option>Options to be announced (Pending Committee Confirmation)</option></select></label>
          <button type="button" disabled>Registration Not Yet Available</button>
        </fieldset>
        <p class="lfa-conf-small-note">No information is submitted, saved or sent from this preview while policies are pending.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var isPaypalEnabled = <?php echo $paypal_ready ? 'true' : 'false'; ?>;
  var isStripeEnabled = <?php echo $stripe_ready ? 'true' : 'false'; ?>;
  var createSessionUrl = '<?php echo esc_url(rest_url("lfa/v1/payments/create-session")); ?>';
  var registerUrl = '<?php echo esc_url(rest_url("lfa/v1/conference/register")); ?>';
  var restNonce = '<?php echo wp_create_nonce("wp_rest"); ?>';
  var dashboardUrl = '<?php echo esc_url(home_url("/member-dashboard/#conference")); ?>';

  function attachDirectPayHandlers(container) {
    var directPayBtns = (container || document).querySelectorAll('.lfa-conf-direct-pay');
    directPayBtns.forEach(function(pbtn) {
      if (pbtn.hasAttribute('data-bound')) return;
      pbtn.setAttribute('data-bound', '1');
      pbtn.addEventListener('click', function(ev) {
        ev.preventDefault();
        var gw = pbtn.getAttribute('data-gateway');
        var invId = pbtn.getAttribute('data-invoice-id');
        pbtn.disabled = true;
        var origBtnHtml = pbtn.innerHTML;
        pbtn.textContent = (gw === 'paypal' ? 'Connecting to PayPal...' : 'Connecting to Stripe...');

        fetch(createSessionUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': restNonce
          },
          body: JSON.stringify({
            invoice_id: invId,
            payable_type: 'conference',
            gateway: gw
          })
        })
        .then(function(r) { return r.json(); })
        .then(function(resData) {
          var cUrl = resData.session_url || resData.checkout_url || resData.approve_url;
          if (!resData.success || !cUrl) {
            throw new Error(resData.message || 'Failed to initialize payment gateway.');
          }
          window.location.href = cUrl;
        })
        .catch(function(err) {
          pbtn.disabled = false;
          pbtn.innerHTML = origBtnHtml;
          alert(err.message || 'Payment failed to initialize. Please retry.');
        });
      });
    });
  }

  // Attach to any server-rendered direct pay buttons
  attachDirectPayHandlers(document);

  var form = document.getElementById('lfa-conf-reg-form');
  if (!form) return;
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    var btn = document.getElementById('lfa-conf-submit-btn');
    var alertBox = document.getElementById('lfa-conf-reg-alert');
    btn.disabled = true;
    btn.textContent = 'Processing Registration...';
    alertBox.style.display = 'none';

    var ticketId = parseInt(form.ticket_type_id.value, 10);
    var confId = parseInt(form.conference_id.value, 10);
    var payload = {
      conference_id: confId,
      ticket_type_id: ticketId,
      attendees: [{
        full_name: form.full_name.value.trim(),
        email: form.email.value.trim(),
        phone: form.phone.value.trim(),
        chapter: form.chapter.value.trim(),
        dietary_accessibility: form.dietary.value.trim(),
        emergency_contact: form.emergency_contact.value.trim(),
        consent_agreed: form.consent_agreed.checked ? 1 : 0
      }]
    };

    fetch(registerUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': restNonce
      },
      body: JSON.stringify(payload)
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
      if (data.success || (data.code === 'DUPLICATE_REGISTRATION' && data.invoice_id)) {
        form.style.display = 'none';
        alertBox.style.display = 'block';
        alertBox.style.background = '#fffbeb';
        alertBox.style.color = '#78350f';
        alertBox.style.border = '2px solid #f59e0b';
        alertBox.style.borderRadius = '12px';
        alertBox.style.padding = '24px';
        alertBox.style.boxShadow = '0 4px 12px rgba(245,158,11,0.12)';

        var isDuplicate = (data.code === 'DUPLICATE_REGISTRATION');
        var headerTitle = isDuplicate ? 'Existing Registration Record Found' : 'Registration Created Successfully!';
        var headerIcon = isDuplicate ? '⚠️' : '🎟️';
        var regNum = data.registration_number || ('#' + data.registration_id);
        var amt = data.amount_dollars || '150.00';
        var invId = data.invoice_id;

        var buttonsHtml = '<div style="margin-top:18px;display:flex;flex-direction:column;gap:12px;">';
        if (isPaypalEnabled) {
          buttonsHtml += '<button type="button" class="lfa-conf-direct-pay" data-gateway="paypal" data-invoice-id="' + invId + '" style="width:100%;background:#ffc439;border:1px solid #e0a800;color:#003087;padding:14px 20px;border-radius:6px;font-weight:750;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;"><span>🅿️ Pay $' + amt + ' USD with PayPal &rarr;</span></button>';
        }
        if (isStripeEnabled) {
          buttonsHtml += '<button type="button" class="lfa-conf-direct-pay" data-gateway="stripe" data-invoice-id="' + invId + '" style="width:100%;background:#635bff;border:1px solid #635bff;color:#fff;padding:14px 20px;border-radius:6px;font-weight:750;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;"><span>💳 Pay $' + amt + ' USD with Debit / Credit Card (Stripe) &rarr;</span></button>';
        }
        buttonsHtml += '<a href="' + dashboardUrl + '" style="display:flex;align-items:center;justify-content:center;background:#0f2942;color:#fff;padding:12px 20px;border-radius:6px;text-decoration:none;font-weight:700;font-size:14px;text-align:center;">View &amp; Manage in Member Dashboard &rarr;</a>';
        buttonsHtml += '</div>';

        alertBox.innerHTML = '<div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">'
          + '<span style="font-size:28px;line-height:1;">' + headerIcon + '</span>'
          + '<div>'
          + '<span style="display:inline-block;background:#f59e0b;color:#fff;font-size:11px;font-weight:800;padding:2px 8px;border-radius:4px;letter-spacing:0.5px;text-transform:uppercase;">Registration Created &bull; Payment Required</span>'
          + '<h3 style="margin:4px 0 0 0;font-size:18px;color:#0a203a;font-weight:800;">' + headerTitle + '</h3>'
          + '</div>'
          + '</div>'
          + '<div style="background:#ffffff;border:1px solid #fde68a;border-radius:8px;padding:16px;margin:14px 0;font-size:14px;color:#334155;">'
          + '<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(140px, 1fr));gap:10px;">'
          + '<div><small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Registration Number</small><strong style="color:#0a203a;font-family:monospace;">' + regNum + '</strong></div>'
          + '<div><small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Invoice Amount</small><strong style="color:#b91c1c;font-size:15px;">$' + amt + ' USD</strong></div>'
          + '<div><small style="display:block;color:#64748b;font-weight:600;font-size:11px;text-transform:uppercase;">Attendance Status</small><span style="background:#fef3c7;color:#92400e;font-weight:700;padding:2px 8px;border-radius:4px;font-size:12px;display:inline-block;">Awaiting Payment</span></div>'
          + '</div>'
          + '</div>'
          + '<p style="margin:0 0 14px 0;font-size:14px;color:#78350f;line-height:1.5;">Your conference pass registration is recorded. To confirm your pass, please choose a payment method below:</p>'
          + buttonsHtml;

        attachDirectPayHandlers(alertBox);
      } else {
        btn.disabled = false;
        btn.textContent = 'Submit Conference Registration \u2192';
        alertBox.style.display = 'block';
        alertBox.style.background = '#fee2e2';
        alertBox.style.color = '#991b1b';
        alertBox.style.border = '1px solid #fecaca';
        alertBox.style.borderRadius = '8px';
        alertBox.style.padding = '14px';
        alertBox.textContent = data.message || 'Registration error occurred.';
      }
    })
    .catch(function(err) {
      btn.disabled = false;
      btn.textContent = 'Submit Conference Registration \u2192';
      alertBox.style.display = 'block';
      alertBox.style.background = '#fee2e2';
      alertBox.style.color = '#991b1b';
      alertBox.style.border = '1px solid #fecaca';
      alertBox.style.borderRadius = '8px';
      alertBox.style.padding = '14px';
      alertBox.textContent = 'Network error submitting registration. Please try again.';
    });
  });
});
</script>
