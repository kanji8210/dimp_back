<?php
/**
 * Custom post types for the DIMP Kenya API.
 *
 * @package DIMP\Api
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the doctor and appointment custom post types and their meta.
 */
class DIMP_CPT {

	const DOCTOR      = 'dimp_doctor';
	const APPOINTMENT = 'dimp_appointment';

	/**
	 * Hook registration.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Register post types + meta.
	 */
	public static function register() {
		register_post_type(
			self::DOCTOR,
			array(
				'label'        => __( 'Doctors', 'dimp-api' ),
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => false,
				'supports'     => array( 'title', 'editor' ),
				'menu_icon'    => 'dashicons-id',
			)
		);

		register_post_type(
			self::APPOINTMENT,
			array(
				'label'        => __( 'Appointments', 'dimp-api' ),
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => false,
				'supports'     => array( 'title' ),
				'menu_icon'    => 'dashicons-calendar-alt',
			)
		);

		self::register_meta();
	}

	/**
	 * Register the meta fields backing each post type.
	 */
	private static function register_meta() {
		$doctor_string_keys = array( 'specialty', 'county', 'next_slot', 'bio' );
		foreach ( $doctor_string_keys as $key ) {
			register_post_meta(
				self::DOCTOR,
				$key,
				array(
					'type'          => 'string',
					'single'        => true,
					'show_in_rest'  => false,
					'auth_callback' => '__return_false',
				)
			);
		}

		register_post_meta(
			self::DOCTOR,
			'rating',
			array(
				'type'          => 'number',
				'single'        => true,
				'show_in_rest'  => false,
				'auth_callback' => '__return_false',
			)
		);

		register_post_meta(
			self::DOCTOR,
			'fee_kes',
			array(
				'type'          => 'integer',
				'single'        => true,
				'show_in_rest'  => false,
				'auth_callback' => '__return_false',
			)
		);

		register_post_meta(
			self::DOCTOR,
			'languages',
			array(
				'type'          => 'string',
				'single'        => true,
				'show_in_rest'  => false,
				'auth_callback' => '__return_false',
			)
		);

		$appointment_keys = array( 'doctor_name', 'specialty', 'appt_date', 'appt_time', 'status' );
		foreach ( $appointment_keys as $key ) {
			register_post_meta(
				self::APPOINTMENT,
				$key,
				array(
					'type'          => 'string',
					'single'        => true,
					'show_in_rest'  => false,
					'auth_callback' => '__return_false',
				)
			);
		}

		register_post_meta(
			self::APPOINTMENT,
			'patient_id',
			array(
				'type'          => 'integer',
				'single'        => true,
				'show_in_rest'  => false,
				'auth_callback' => '__return_false',
			)
		);
	}
}
