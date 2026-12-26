<?php

#[AllowDynamicProperties]
final class ALD_Post {

	public $ID;

	public $post_author = 0;

	public $post_date = '0000-00-00 00:00:00';

	public $post_date_gmt = '0000-00-00 00:00:00';

	public $post_content = '';

	public $post_title = '';

	public $post_excerpt = '';

	public $post_status = 'publish';

	public $comment_status = 'open';

	public $ping_status = 'open';

	public $post_password = '';

	public $post_name = '';

	public $to_ping = '';

	public $pinged = '';

	public $post_modified = '0000-00-00 00:00:00';

	public $post_modified_gmt = '0000-00-00 00:00:00';

	public $post_content_filtered = '';

	public $post_parent = 0;

	public $guid = '';

	public $menu_order = 0;

	public $post_type = 'post';

	public $post_mime_type = '';

	public $comment_count = 0;

	public $filter;

	public static function get_instance( $post_id ) {
		global $wpdb;

		$post_id = (int) $post_id;
		if ( ! $post_id ) {
			return false;
		}

		$_post = wp_cache_get( $post_id, 'ald_posts' );

		if ( ! $_post ) {
			$_post = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}ald_posts WHERE ID = %d LIMIT 1", $post_id ) );// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery

			if ( ! $_post ) {
				return false;
			}

			$_post = sanitize_post( $_post, 'raw' );
			wp_cache_add( $_post->ID, $_post, 'ald_posts' );
		} elseif ( empty( $_post->filter ) || 'raw' !== $_post->filter ) {
			$_post = sanitize_post( $_post, 'raw' );
		}

		return new WP_Post( $_post );
	}

	public function __construct( $post ) {
		foreach ( get_object_vars( $post ) as $key => $value ) {
			$this->$key = $value;
		}
	}

	public function __isset( $key ) {
		if ( 'ancestors' === $key ) {
			return true;
		}

		if ( 'page_template' === $key ) {
			return true;
		}

		if ( 'post_category' === $key ) {
			return true;
		}

		if ( 'tags_input' === $key ) {
			return true;
		}

		return metadata_exists( 'post', $this->ID, $key );
	}

	public function __get( $key ) {
		if ( 'page_template' === $key && $this->__isset( $key ) ) {
			return get_post_meta( $this->ID, '_wp_page_template', true );
		}

		if ( 'post_category' === $key ) {
			$terms = false;
			if ( is_object_in_taxonomy( $this->post_type, 'category' ) ) {
				$terms = get_the_terms( $this, 'category' );
			}

			if ( empty( $terms ) ) {
				return array();
			}

			return wp_list_pluck( $terms, 'term_id' );
		}

		if ( 'tags_input' === $key ) {
			$terms = false;
			if ( is_object_in_taxonomy( $this->post_type, 'post_tag' ) ) {
				$terms = get_the_terms( $this, 'post_tag' );
			}

			if ( empty( $terms ) ) {
				return array();
			}

			return wp_list_pluck( $terms, 'name' );
		}

		// Rest of the values need filtering.
		if ( 'ancestors' === $key ) {
			$value = get_post_ancestors( $this );
		} else {
			$value = get_post_meta( $this->ID, $key, true );
		}

		if ( $this->filter ) {
			$value = sanitize_post_field( $key, $value, $this->ID, $this->filter );
		}

		return $value;
	}

	public function filter( $filter ) {
		if ( $this->filter === $filter ) {
			return $this;
		}

		if ( 'raw' === $filter ) {
			return self::get_instance( $this->ID );
		}

		return sanitize_post( $this, $filter );
	}

	public function to_array() {
		$post = get_object_vars( $this );

		foreach ( array( 'ancestors', 'page_template', 'post_category', 'tags_input' ) as $key ) {
			if ( $this->__isset( $key ) ) {
				$post[ $key ] = $this->__get( $key );
			}
		}

		return $post;
	}

	/**
	 * Remove import-only ALD draft payload after the product is linked to WooCommerce.
	 * Keeps the draft row and metas still required for Imported list, override, and fulfill.
	 *
	 * @param int $ald_product_id ALD draft product ID.
	 *
	 * @return bool
	 */
	public static function cleanup_imported_draft_payload( $ald_product_id ) {
		$ald_product_id = absint( $ald_product_id );
		if ( ! $ald_product_id ) {
			return false;
		}

		$woo_id = absint( Ali_Product_Table::get_post_meta( $ald_product_id, '_vi_wad_woo_id', true ) );
		if ( ! $woo_id ) {
			return false;
		}

		$meta_keys = apply_filters(
			'vi_wad_cleanup_imported_draft_meta_keys',
			array(
				'_vi_wad_description_images',
				'_vi_wad_variation_images',
				'_vi_wad_list_attributes',
				'_vi_wad_split_variations',
				'_vi_wad_map_woo_id',
			),
			$ald_product_id,
			$woo_id
		);

		if ( is_array( $meta_keys ) ) {
			foreach ( $meta_keys as $meta_key ) {
				$meta_key = (string) $meta_key;
				if ( $meta_key === '' ) {
					continue;
				}
				Ali_Product_Table::delete_post_meta( $ald_product_id, $meta_key );
			}
		}

		$clear_content = apply_filters( 'vi_wad_cleanup_imported_draft_clear_content', true, $ald_product_id, $woo_id );
		if ( $clear_content ) {
			Ali_Product_Table::wp_update_post(
				array(
					'ID'           => $ald_product_id,
					'post_content' => '',
					'post_status' => 'publish',
				)
			);
		}

		do_action( 'vi_wad_cleaned_imported_draft_payload', $ald_product_id, $woo_id );

		return true;
	}
}
