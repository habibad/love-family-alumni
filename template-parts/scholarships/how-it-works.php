<?php
/**
 * Scholarships — How the application process works.
 *
 * @package Love_Family_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$steps = [
	[
		'number'      => '01',
		'title'       => 'Explore the programs',
		'description' => 'Review the scholarship programs above, including their purpose and eligibility guidance.',
	],
	[
		'number'      => '02',
		'title'       => 'Prepare your details',
		'description' => 'Gather your school, program of study, academic standing, and an optional transcript or academic record.',
	],
	[
		'number'      => '03',
		'title'       => 'Submit your application',
		'description' => 'Complete the online application form below. Students anywhere in the world can apply without an account or membership.',
	],
	[
		'number'      => '04',
		'title'       => 'Hear from the committee',
		'description' => 'You will receive a confirmation email with your application reference, and the Scholarship Committee will contact you by email after review.',
	],
];
?>
<section id="scholarship-process" class="lfa-scholarships__process" aria-labelledby="lfa-scholarships-process-heading">
	<div class="lfa-scholarships__container lfa-scholarships__process-layout">
		<div class="lfa-scholarships__process-intro">
			<p class="lfa-scholarships__eyebrow">A SIMPLE PATH TO OPPORTUNITY</p>
			<h2 id="lfa-scholarships-process-heading">How Scholarship <em>Support Works.</em></h2>
			<p class="lfa-scholarships__process-description">A straightforward path from application to decision, built around clear information, respectful review, and student opportunity.</p>
			<div class="lfa-scholarships__process-note" role="note"><span aria-hidden="true">&#9432;</span> <strong>Open to all.</strong> Applicants do not need an alumni account or paid membership to apply.</div>
			<a class="lfa-scholarships__process-link" href="#scholarship-application">Start your application <span aria-hidden="true">&nearr;</span></a>
		</div>
		<ol class="lfa-scholarships__steps" aria-label="Scholarship application process">
			<?php foreach ( $steps as $step ) : ?>
				<li class="lfa-scholarships__step">
					<div class="lfa-scholarships__step-number" aria-hidden="true"><?php echo esc_html( $step['number'] ); ?></div>
					<div class="lfa-scholarships__step-copy">
						<h3><?php echo esc_html( $step['title'] ); ?></h3>
						<p><?php echo esc_html( $step['description'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
