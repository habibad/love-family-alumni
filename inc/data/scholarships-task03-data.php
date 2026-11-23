<?php
/**
 * Scholarships Task 03 — static FRONTEND sample data.
 * Illustrative participation ideas only; none are confirmed programs or services.
 * No recipient biographies, sponsors, award amounts, eligibility or deadlines are fabricated.
 *
 * @package Love_Family_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return [
	'support_options' => [
		[
			'number'      => '01',
			'icon'        => 'mentorship',
			'eyebrow'     => 'SHARE EXPERTISE',
			'title'       => 'Guide & Mentor',
			'description' => 'An illustrative way alumni could share their experience, guidance, and professional insight with future learners.',
		],
		[
			'number'      => '02',
			'icon'        => 'opportunity',
			'eyebrow'     => 'OPEN DOORS',
			'title'       => 'Share Opportunities',
			'description' => 'A possible future channel for alumni to highlight verified educational resources, internships, and learning experiences.',
		],
		[
			'number'      => '03',
			'icon'        => 'support',
			'eyebrow'     => 'BUILD TOGETHER',
			'title'       => 'Explore Partnership',
			'description' => 'Learn how an official scholarship initiative might welcome support once arrangements are confirmed by the organization.',
		],
	],
	'faqs'            => [
		[
			'question' => 'Are scholarship applications open now?',
			'answer'   => 'When a program\'s application window is open, the application form above accepts submissions. If the form shows "Applications Closed", please check back when the next window opens.',
		],
		[
			'question' => 'Which scholarships are currently available?',
			'answer'   => 'The program cards on this page are illustrative examples. Official scholarship names, availability, and award information will appear only after confirmation by the organization.',
		],
		[
			'question' => 'Who can apply for a scholarship?',
			'answer'   => 'Students anywhere in the world can apply. You do not need a Love Family Alumni account or paid membership. Each program\'s eligibility guidance is reviewed by the Scholarship Committee.',
		],
		[
			'question' => 'What are the application deadlines?',
			'answer'   => 'Each program\'s application window is set by the Scholarship Committee. Applications can only be submitted while a window is open.',
		],
		[
			'question' => 'Can I submit supporting documents or personal information?',
			'answer'   => 'Yes. You can attach one transcript or academic record (PDF, JPG, or PNG up to 5MB) with your application. Documents are stored privately and shared only with the Scholarship Committee.',
		],
		[
			'question' => 'How can alumni or partners get involved?',
			'answer'   => 'The participation ideas shown here are illustrative. Please contact the alumni organization through its verified contact channel for information on any officially available partnership opportunities.',
		],
	],
];
