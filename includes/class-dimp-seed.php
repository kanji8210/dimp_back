<?php
/**
 * Seeds demo doctors on activation so /doctors returns data immediately.
 *
 * @package DIMP\Api
 */

defined( 'ABSPATH' ) || exit;

/**
 * One-shot seeder for demo content.
 */
class DIMP_Seed {

	const FLAG = 'dimp_api_seeded';

	/**
	 * Run the seeder once.
	 */
	public static function run() {
		if ( get_option( self::FLAG ) ) {
			return;
		}

		self::seed_doctors();

		update_option( self::FLAG, DIMP_API_VERSION );
	}

	/**
	 * Insert demo doctors mirroring the frontend fallback data shape.
	 */
	private static function seed_doctors() {
		$doctors = array(
			array(
				'name'      => 'Dr. Achieng Otieno',
				'specialty' => 'General Practice',
				'county'    => 'Nairobi',
				'rating'    => 4.9,
				'languages' => 'English, Kiswahili, Dholuo',
				'fee_kes'   => 1800,
				'next_slot' => 'Today 17:00',
				'bio'       => 'Primary care physician with focus on women health and chronic disease management.',
			),
			array(
				'name'      => 'Dr. Kamau Njoroge',
				'specialty' => 'Cardiology',
				'county'    => 'Nairobi',
				'rating'    => 4.7,
				'languages' => 'English, Kiswahili',
				'fee_kes'   => 3200,
				'next_slot' => 'Tomorrow 10:30',
				'bio'       => 'Consultant cardiologist supporting tele-triage for chest pain and hypertension.',
			),
			array(
				'name'      => 'Dr. Fatma Ali',
				'specialty' => 'Pediatrics',
				'county'    => 'Mombasa',
				'rating'    => 4.8,
				'languages' => 'English, Kiswahili',
				'fee_kes'   => 2200,
				'next_slot' => 'Today 19:30',
				'bio'       => 'Child specialist with experience in respiratory infections and nutrition counseling.',
			),
			array(
				'name'      => 'Dr. Brian Kiprono',
				'specialty' => 'Dermatology',
				'county'    => 'Nakuru',
				'rating'    => 4.6,
				'languages' => 'English, Kiswahili, Kalenjin',
				'fee_kes'   => 2600,
				'next_slot' => 'Friday 09:00',
				'bio'       => 'Dermatologist focused on acne, eczema, and telemedicine image assessments.',
			),
		);

		foreach ( $doctors as $doctor ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => DIMP_CPT::DOCTOR,
					'post_status'  => 'publish',
					'post_title'   => $doctor['name'],
					'post_content' => $doctor['bio'],
				),
				true
			);

			if ( is_wp_error( $post_id ) ) {
				continue;
			}

			update_post_meta( $post_id, 'specialty', $doctor['specialty'] );
			update_post_meta( $post_id, 'county', $doctor['county'] );
			update_post_meta( $post_id, 'rating', $doctor['rating'] );
			update_post_meta( $post_id, 'languages', $doctor['languages'] );
			update_post_meta( $post_id, 'fee_kes', $doctor['fee_kes'] );
			update_post_meta( $post_id, 'next_slot', $doctor['next_slot'] );
			update_post_meta( $post_id, 'bio', $doctor['bio'] );
		}
	}
}
