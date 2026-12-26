<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'VIALD_CLASS_Helper_Functions' ) ) {
	class VIALD_CLASS_Helper_Functions {
		/**
		 * @param int|\WP_Error $attribute_id Attribute ID or creation error.
		 * @param string        $slug         Attribute slug passed to wc_create_attribute().
		 *
		 * @return int|\WP_Error
		 */
		public static function resolve_created_attribute_id( $attribute_id, $slug ) {
			if ( is_wp_error( $attribute_id ) && 'invalid_product_attribute_slug_already_exists' === $attribute_id->get_error_code() ) {
				$existing_id = wc_attribute_taxonomy_id_by_name( $slug );
				if ( $existing_id ) {
					$attribute_id = $existing_id;
				}
			}

			$attribute_id = apply_filters( 'vi_wad_resolve_created_attribute_id', $attribute_id, $slug );
			do_action( 'vi_wad_resolved_created_attribute_id', $attribute_id, $slug );

			return $attribute_id;
		}
	}
}
