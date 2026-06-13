<?php
/**
 * REST API controllers for the DIMP Kenya frontend.
 *
 * Routes are registered under the dimp/v1 namespace so they resolve at
 * /wp-json/dimp/v1/<route>, matching NEXT_PUBLIC_WP_PLUGIN_NAMESPACE.
 *
 * @package DIMP\Api
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers and serves the plugin REST routes.
 */
class DIMP_REST {

	/**
	 * Hook registration.
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/**
	 * Register all routes.
	 */
	public static function register_routes() {
		register_rest_route(
			DIMP_API_NAMESPACE,
			'/ping',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'ping' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			DIMP_API_NAMESPACE,
			'/doctors',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_doctors' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			DIMP_API_NAMESPACE,
			'/patients/me/appointments',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_my_appointments' ),
				'permission_callback' => array( __CLASS__, 'require_authenticated_user' ),
			)
		);
	}

	/**
	 * Permission callback: only logged-in users may read their appointments.
	 *
	 * @return bool|WP_Error
	 */
	public static function require_authenticated_user() {
		if ( is_user_logged_in() ) {
			return true;
		}

		return new WP_Error(
			'dimp_not_authenticated',
			__( 'Authentication required.', 'dimp-api' ),
			array( 'status' => 401 )
		);
	}

	/**
	 * Health endpoint.
	 *
	 * @return WP_REST_Response
	 */
	public static function ping() {
		return new WP_REST_Response(
			array(
				'ok'        => true,
				'plugin'    => 'dimp-api',
				'version'   => DIMP_API_VERSION,
				'namespace' => DIMP_API_NAMESPACE,
				'time'      => current_time( 'mysql' ),
			),
			200
		);
	}

	/**
	 * GET /doctors — returns an array matching the frontend DoctorItem shape.
	 *
	 * @return WP_REST_Response
	 */
	public static function get_doctors() {
		$query = new WP_Query(
			array(
				'post_type'      => DIMP_CPT::DOCTOR,
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		$doctors = array();

		foreach ( $query->posts as $post ) {
			$languages_raw = (string) get_post_meta( $post->ID, 'languages', true );
			$languages     = array_values(
				array_filter(
					array_map( 'trim', explode( ',', $languages_raw ) )
				)
			);

			$doctors[] = array(
				'id'        => 'DOC-' . $post->ID,
				'name'      => $post->post_title,
				'specialty' => (string) get_post_meta( $post->ID, 'specialty', true ),
				'county'    => (string) get_post_meta( $post->ID, 'county', true ),
				'rating'    => (float) get_post_meta( $post->ID, 'rating', true ),
				'language'  => $languages,
				'feeKes'    => (int) get_post_meta( $post->ID, 'fee_kes', true ),
				'nextSlot'  => (string) get_post_meta( $post->ID, 'next_slot', true ),
				'bio'       => (string) get_post_meta( $post->ID, 'bio', true ),
			);
		}

		return new WP_REST_Response( $doctors, 200 );
	}

	/**
	 * GET /patients/me/appointments — returns the current user's appointments
	 * matching the frontend AppointmentItem shape.
	 *
	 * @return WP_REST_Response
	 */
	public static function get_my_appointments() {
		$patient_id = get_current_user_id();

		$query = new WP_Query(
			array(
				'post_type'      => DIMP_CPT::APPOINTMENT,
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'no_found_rows'  => true,
				'meta_query'     => array(
					array(
						'key'   => 'patient_id',
						'value' => $patient_id,
						'type'  => 'NUMERIC',
					),
				),
			)
		);

		$appointments = array();

		foreach ( $query->posts as $post ) {
			$appointments[] = array(
				'id'         => 'APT-' . $post->ID,
				'doctorName' => (string) get_post_meta( $post->ID, 'doctor_name', true ),
				'specialty'  => (string) get_post_meta( $post->ID, 'specialty', true ),
				'date'       => (string) get_post_meta( $post->ID, 'appt_date', true ),
				'time'       => (string) get_post_meta( $post->ID, 'appt_time', true ),
				'status'     => (string) get_post_meta( $post->ID, 'status', true ),
			);
		}

		return new WP_REST_Response( $appointments, 200 );
	}
}
