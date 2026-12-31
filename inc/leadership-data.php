<?php
/**
 * Static Leadership Data Fixtures (Phase 02 Frontend)
 *
 * Provides centralized data for Executive Team, Board of Trustees, and Advisory Council.
 * Designed for straightforward migration to WordPress Custom Post Types / ACF in backend phase.
 *
 * @package Love_Family_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve leadership roster members by group
 *
 * @param string $group 'executive' | 'board' | 'advisory'
 * @return array<int, array<string, mixed>>
 */
function lfa_get_leadership_roster( string $group ): array {
	if ( class_exists( 'LFA_Leadership' ) ) {
		$filter = [];
		if ( 'executive' === $group ) {
			$filter['committee'] = 'Executive Council';
		} elseif ( 'board' === $group ) {
			$filter['committee'] = 'Board of Trustees';
		} elseif ( 'advisory' === $group ) {
			$filter['committee'] = 'Advisory Council';
		}
		$db_officers = LFA_Leadership::get_officers( $filter );
		if ( ! empty( $db_officers ) ) {
			$roster = [];
			foreach ( $db_officers as $officer ) {
				$name_parts = explode( ' ', trim( (string) $officer['name'] ) );
				$initials = '';
				foreach ( $name_parts as $part ) {
					if ( ! empty( $part ) && ctype_alpha( $part[0] ) ) {
						$initials .= strtoupper( $part[0] );
					}
				}
				$initials = substr( $initials, 0, 2 ) ?: 'LF';

				$term_label = (int) $officer['term_start_year'];
				if ( ! empty( $officer['term_end_year'] ) ) {
					$term_label .= '–' . (int) $officer['term_end_year'];
				} elseif ( ! empty( $officer['is_current'] ) ) {
					$term_label .= '–Present';
				}

				$photo = ! empty( $officer['photo_url'] ) ? $officer['photo_url'] : null;
				if ( empty( $photo ) ) {
					$img_map = [
						'Dr. Evans Igho Akpo'       => 'dr-evans-akpo.jpg',
						'Pastor Efe Akpo'           => 'pastor-efe-akpo.jpg',
						'Engr. Osagie Ekhator'      => 'engr-osagie-ekhator.jpg',
						'Dr. Chinyere Nwankwo'      => 'dr-chinyere-nwankwo.jpg',
						'Dr. Christian Oje Oarhe'   => 'dr-christian-oarhe.jpg',
						'Elder Kingsley Obasohan'   => 'elder-kingsley-obasohan.jpg',
						'Barr. Ijeoma Adeleke'      => 'barr-ijeoma-adeleke.jpg',
						'Rev. Dr. Uche Igbokwe'     => 'rev-dr-uche-igbokwe.jpg',
						'Prof. Anthony Idehen'      => 'prof-anthony-idehen.jpg',
					];
					if ( isset( $img_map[ $officer['name'] ] ) ) {
						$photo = get_template_directory_uri() . '/assets/images/leadership/' . $img_map[ $officer['name'] ];
					}
				}

				$email_val = ! empty( $officer['email'] ) ? ( strpos( $officer['email'], 'mailto:' ) === 0 ? $officer['email'] : 'mailto:' . $officer['email'] ) : 'mailto:thelovefamilyalumnina@gmail.com?subject=' . rawurlencode( 'Inquiry: ' . $officer['title'] );
				$linkedin_val = ! empty( $officer['linkedin_url'] ) ? $officer['linkedin_url'] : 'https://www.linkedin.com';

				$roster[] = [
					'id'           => 'officer-' . $officer['id'],
					'db_id'        => (int) $officer['id'],
					'name'         => $officer['name'],
					'position'     => $officer['title'],
					'status'       => ! empty( $officer['is_current'] ) ? 'active' : 'historical',
					'status_label' => $term_label,
					'initials'     => $initials,
					'email'        => $email_val,
					'linkedin'     => $linkedin_val,
					'image_url'    => $photo,
					'photo'        => $photo,
				];
			}
			return $roster;
		}
	}

	switch ( $group ) {
		case 'executive':
			return [
				[
					'id'           => 'exec-vp',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Vice President',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'VP',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Vice%20President',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'exec-sec',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Secretary General',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'SG',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Secretary%20General',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'exec-tres',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Treasurer',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'TR',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Treasurer',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'exec-fin',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Financial Secretary',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'FS',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Financial%20Secretary',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'exec-pro',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Public Relations Officer',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'PRO',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Public%20Relations%20Officer',
					'linkedin'     => 'https://www.linkedin.com',
				],
			];

		case 'board':
			return [
				[
					'id'           => 'board-01',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Board Member (Governance)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'BM',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Board%20Member',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'board-02',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Board Member (Legal Affairs)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'BM',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Board%20Member',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'board-03',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Board Member (Diaspora Relations)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'BM',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Board%20Member',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'board-04',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Board Member (Strategic Planning)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'BM',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Board%20Member',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'board-05',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Board Member (Audit & Finance)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'BM',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Board%20Member',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'board-06',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Board Member (Alumni Welfare)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'BM',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Board%20Member',
					'linkedin'     => 'https://www.linkedin.com',
				],
			];

		case 'advisory':
			return [
				[
					'id'           => 'adv-01',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Senior Advisor (Strategy)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'SA',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Senior%20Advisor',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'adv-02',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Senior Advisor (Stewardship)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'SA',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Senior%20Advisor',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'adv-03',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Senior Advisor (Heritage)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'SA',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Senior%20Advisor',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'adv-04',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Senior Advisor (Mentorship)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'SA',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Senior%20Advisor',
					'linkedin'     => 'https://www.linkedin.com',
				],
				[
					'id'           => 'adv-05',
					'name'         => 'Profile Pending Confirmation',
					'position'     => 'Senior Advisor (Philanthropy)',
					'status'       => 'pending',
					'status_label' => 'Record Pending',
					'initials'     => 'SA',
					'email'        => 'mailto:thelovefamilyalumnina@gmail.com?subject=Inquiry:%20Senior%20Advisor',
					'linkedin'     => 'https://www.linkedin.com',
				],
			];

		default:
			return [];
	}
}

/**
 * Retrieve dynamic President details for the Leadership Page
 *
 * @return array<string, mixed>
 */
function lfa_get_president_details(): array {
	$default_photo = lfa_image_url( 'original-president-portrait.jpg' );
	$defaults = [
		'name'          => 'Dr. Evans Akpo',
		'title'         => 'President, The Love Family Alumni – North America Zone',
		'photo_url'     => $default_photo,
		'biography'     => "Dr. Evans Akpo provides visionary leadership and oversees the strategic direction of the Love Family Alumni – North America Zone.\n\nOur leadership is committed to strengthening alumni relationships, preserving our shared heritage, and creating opportunities for meaningful service across generations.\n\nHis commitment to service, unity, and community impact continues to strengthen our alumni network across the region and beyond.",
		'read_more_url' => home_url( '/#president-message' ),
	];

	if ( class_exists( 'LFA_Leadership' ) ) {
		// 1. Check for officer with committee = 'President'
		$presidents = LFA_Leadership::get_officers( [ 'committee' => 'President', 'only_verified' => false ] );
		if ( empty( $presidents ) ) {
			// 2. Check Executive Council for current leader with President in title
			$execs = LFA_Leadership::get_officers( [ 'committee' => 'Executive Council', 'only_verified' => false ] );
			foreach ( $execs as $e ) {
				if ( ! empty( $e['is_current'] ) && stripos( $e['title'], 'President' ) !== false && stripos( $e['title'], 'Vice' ) === false ) {
					$presidents[] = $e;
					break;
				}
			}
		}

		if ( ! empty( $presidents ) ) {
			$p = $presidents[0];
			return [
				'id'            => (int) $p['id'],
				'name'          => $p['name'],
				'title'         => $p['title'],
				'photo_url'     => ! empty( $p['photo_url'] ) ? $p['photo_url'] : $default_photo,
				'biography'     => ! empty( $p['biography'] ) ? $p['biography'] : $defaults['biography'],
				'read_more_url' => home_url( '/#president-message' ),
			];
		}
	}

	return $defaults;
}
