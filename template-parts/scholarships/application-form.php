<?php
/**
 * Scholarships — Application Form.
 * Open to every applicant worldwide: no account, approval, or membership dues are required.
 * Submits to LFA_Scholarship::handle_public_submit() through admin-post.php.
 *
 * @package Love_Family_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$open_programs = class_exists( 'LFA_Scholarship' )
	? array_values( array_filter( LFA_Scholarship::get_all_programs(), [ 'LFA_Scholarship', 'is_application_open' ] ) )
	: [];
?>
<section id="scholarship-application" class="lfa-scholarships__application" aria-labelledby="lfa-scholarships-application-heading">
	<div class="lfa-scholarships__container">
		<div class="lfa-scholarships__application-header">
			<div>
				<p class="lfa-scholarships__eyebrow">OPEN TO STUDENTS WORLDWIDE</p>
				<h2 id="lfa-scholarships-application-heading">Scholarship <em>Application.</em></h2>
			</div>
			<?php if ( $open_programs ) : ?>
				<span class="lfa-scholarships__application-status" style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;"><span aria-hidden="true">&bull;</span> APPLICATIONS OPEN</span>
			<?php else : ?>
				<span class="lfa-scholarships__application-status"><span aria-hidden="true">&bull;</span> APPLICATIONS CLOSED</span>
			<?php endif; ?>
		</div>
		<div class="lfa-scholarships__application-shell">
			<aside class="lfa-scholarships__application-aside" aria-label="Scholarship application guidance">
				<span class="lfa-scholarships__application-aside-kicker">THE NEXT GENERATION</span>
				<h3>Every opportunity begins with a possibility.</h3>
				<p>Any student, anywhere in the world, can apply. No alumni account or membership is required.</p>
				<div class="lfa-scholarships__application-aside-divider"></div>
				<div class="lfa-scholarships__application-aside-point"><span>01</span> Personal &amp; Academic information</div>
				<div class="lfa-scholarships__application-aside-point"><span>02</span> Education credentials &amp; transcripts</div>
				<div class="lfa-scholarships__application-aside-point"><span>03</span> Personal leadership statement</div>
				<div class="lfa-scholarships__application-aside-warning" role="note">
					<strong>What happens next:</strong> You will receive a confirmation email with your application reference. The Scholarship Committee reviews every application and contacts applicants by email. For scholarship questions, contact <a href="mailto:thelovefamilyalumnina@gmail.com" style="color:inherit;text-decoration:underline;font-weight:600;">thelovefamilyalumnina@gmail.com</a>.
				</div>
			</aside>
			<div class="lfa-scholarships__application-body">
				<?php echo class_exists( 'LFA_Core' ) ? LFA_Core::notice_html() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="lfa-scholarships__application-form-title">
					<div>
						<span class="lfa-scholarships__application-tag">SCHOLARSHIP APPLICATION</span>
						<h3>Tell us about your academic goals</h3>
						<p><?php echo $open_programs ? 'Fields marked * are required. Your application goes directly to the Scholarship Committee.' : 'Applications are currently closed. Please check back when the next application window opens.'; ?></p>
					</div>
				</div>
				<?php if ( $open_programs ) : ?>
					<form class="lfa-scholarships__application-form" id="lfa-scholarship-application-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
						<input type="hidden" name="action" value="lfa_submit_scholarship_application">
						<input type="hidden" name="idempotency_key" value="<?php echo esc_attr( wp_generate_uuid4() ); ?>">
						<?php wp_nonce_field( 'lfa_scholarship_apply', 'lfa_scholarship_nonce' ); ?>
						<div style="position:absolute;left:-10000px;" aria-hidden="true">
							<label>Leave empty: <input type="text" name="lfa_scholarship_hp" tabindex="-1" autocomplete="off"></label>
						</div>
						<fieldset class="lfa-scholarships__field-group">
							<legend>01 <span>Basic Information</span></legend>
							<div class="lfa-scholarships__form-grid">
								<div class="lfa-scholarships__field">
									<label for="lfa-scholarships-applicant-name">Full legal name <span aria-hidden="true">*</span></label>
									<input id="lfa-scholarships-applicant-name" name="applicant_name" type="text" autocomplete="name" maxlength="150" required>
								</div>
								<div class="lfa-scholarships__field">
									<label for="lfa-scholarships-email">Email address <span aria-hidden="true">*</span></label>
									<input id="lfa-scholarships-email" name="applicant_email" type="email" autocomplete="email" maxlength="150" required>
									<span class="lfa-scholarships__field-hint">Your confirmation and all updates are sent to this address.</span>
								</div>
							</div>
						</fieldset>
						<fieldset class="lfa-scholarships__field-group">
							<legend>02 <span>Education &amp; Program</span></legend>
							<div class="lfa-scholarships__form-grid">
								<div class="lfa-scholarships__field">
									<label for="lfa-scholarships-program">Scholarship program <span aria-hidden="true">*</span></label>
									<select id="lfa-scholarships-program" name="program_id" required>
										<?php foreach ( $open_programs as $program ) : ?>
											<option value="<?php echo esc_attr( $program->id ); ?>"><?php echo esc_html( $program->title ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="lfa-scholarships__field">
									<label for="lfa-scholarships-level">Academic level <span aria-hidden="true">*</span></label>
									<select id="lfa-scholarships-level" name="academic_level" required>
										<option value="">Choose a level</option>
										<option value="high_school_senior">High School Senior</option>
										<option value="undergraduate">Undergraduate</option>
										<option value="postgraduate">Postgraduate / Master's</option>
										<option value="doctorate">Doctorate / PhD</option>
										<option value="professional">Professional Degree</option>
									</select>
								</div>
								<div class="lfa-scholarships__field">
									<label for="lfa-scholarships-school">School / institution <span aria-hidden="true">*</span></label>
									<input id="lfa-scholarships-school" name="school_name" type="text" maxlength="191" placeholder="e.g. University of Benin" required>
								</div>
								<div class="lfa-scholarships__field">
									<label for="lfa-scholarships-field-of-study">Program of study / major <span aria-hidden="true">*</span></label>
									<input id="lfa-scholarships-field-of-study" name="program_of_study" type="text" maxlength="191" placeholder="e.g. Computer Science, Public Health" required>
								</div>
								<div class="lfa-scholarships__field lfa-scholarships__field--wide">
									<label for="lfa-scholarships-gpa">Academic standing / GPA</label>
									<input id="lfa-scholarships-gpa" name="gpa_academic_details" type="text" maxlength="255" placeholder="e.g. 3.8 / 4.0 or First Class Honours">
								</div>
							</div>
						</fieldset>
						<fieldset class="lfa-scholarships__field-group lfa-scholarships__field-group--last">
							<legend>03 <span>Statement &amp; Documents</span></legend>
							<div class="lfa-scholarships__form-grid">
								<div class="lfa-scholarships__field lfa-scholarships__field--wide">
									<label for="lfa-scholarships-statement">Personal statement <span aria-hidden="true">*</span></label>
									<textarea id="lfa-scholarships-statement" name="personal_statement" rows="6" minlength="50" maxlength="5000" required placeholder="Describe your educational goals, academic achievements, and financial need (at least 50 characters)..."></textarea>
									<span class="lfa-scholarships__statement-count" id="lfa-scholarships-statement-count" aria-live="polite">0 / 5000 characters</span>
								</div>
								<div class="lfa-scholarships__field lfa-scholarships__field--wide">
									<label for="lfa-scholarships-document">Transcript or academic record (optional)</label>
									<input id="lfa-scholarships-document" name="document_file" type="file" accept="application/pdf,image/jpeg,image/png">
									<span class="lfa-scholarships__field-hint">PDF, JPG, or PNG up to 5MB. Files are stored privately and shared only with the Scholarship Committee.</span>
								</div>
							</div>
							<label class="lfa-scholarships__consent">
								<input type="checkbox" name="consent_agreed" value="1" required>
								<span>I certify that all information submitted is accurate and true. I understand my application and documents will be reviewed by the Scholarship Committee in accordance with the privacy policy.</span>
							</label>
						</fieldset>
						<div class="lfa-scholarships__form-footer">
							<p><strong>Please review before submitting.</strong> Submitted applications cannot be edited.</p>
							<div class="lfa-scholarships__form-actions">
								<button class="lfa-scholarships__form-reset" type="reset">Clear Fields</button>
								<button class="lfa-scholarships__form-submit" type="submit">Submit Application <span aria-hidden="true">&rarr;</span></button>
							</div>
						</div>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
