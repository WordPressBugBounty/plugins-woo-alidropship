<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class VI_WOO_ALIDROPSHIP_Admin_Settings
 */
class VI_WOO_ALIDROPSHIP_Admin_Settings {
	private static $settings;
	private        $orders_tracking_active;

	public function __construct() {
		self::$settings               = VI_WOO_ALIDROPSHIP_DATA::get_instance();
		$this->orders_tracking_active = false;
		add_action( 'admin_menu', array( $this, 'admin_menu' ), 20 );
		add_action( 'admin_init', array( $this, 'save_settings' ) );
		add_action( 'admin_notices', array( $this, 'admin_notices' ) );
		add_action( 'wp_ajax_wad_search_product', array( $this, 'search_product' ) );
		add_action( 'wp_ajax_wad_search_cate', array( $this, 'search_cate' ) );
		add_action( 'wp_ajax_wad_search_tags', array( $this, 'search_tags' ) );
		add_action( 'wp_ajax_wad_format_price_rules_test', array( $this, 'format_price_rules_test' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_enqueue_scripts' ), 999999 );
	}

	public function search_product() {
		self::check_ajax_referer();
		// phpcs:disable WordPress.Security.NonceVerification
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$keyword              = isset( $_GET['keyword'] ) ? sanitize_text_field( $_GET['keyword'] ) : '';
		$exclude_ali_products = isset( $_GET['exclude_ali_products'] ) ? sanitize_text_field( $_GET['exclude_ali_products'] ) : '';
		if ( empty( $keyword ) ) {
			die();
		}
		$post_status = array( 'publish' );
		if ( current_user_can( 'edit_private_products' ) ) {
			if ( $exclude_ali_products ) {
				$post_status = array(
					'private',
					'draft',
					'pending',
					'publish'
				);
			} else {
				$post_status = array(
					'private',
					'publish'
				);
			}
		}
		$arg = array(
			'post_type'      => 'product',
			'posts_per_page' => 50,
			's'              => $keyword,
			'post_status'    => apply_filters( 'vi_wad_search_product_statuses', $post_status ),
			'fields'         => 'ids',
		);
		if ( $exclude_ali_products ) {
			$arg['meta_query'] = array(// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'relation' => 'AND',
				array(
					'key'     => '_vi_wad_aliexpress_product_id',
					'compare' => 'NOT EXISTS'
				)
			);
		}
		$the_query      = new WP_Query( $arg );
		$found_products = array();
		if ( $the_query->have_posts() ) {
			foreach ( $the_query->posts as $product_id ) {
				$found_products[] = array(
					'id'   => $product_id,
					'text' => "(#{$product_id}) " . get_the_title( $product_id )
				);
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification
		wp_send_json( $found_products );
	}

	public function format_price_rules_test() {
		self::check_ajax_referer();
		// phpcs:disable WordPress.Security.NonceVerification
		global $wooaliexpressdropship_settings;
		$price                                                = isset( $_GET['format_price_rules_test'] ) ? sanitize_text_field( $_GET['format_price_rules_test'] ) : '';
		$format_price_rules                                   = isset( $_GET['format_price_rules'] ) ? stripslashes_deep( $_GET['format_price_rules'] ) : array();
		$wooaliexpressdropship_settings['format_price_rules'] = $format_price_rules;
		self::$settings                                       = VI_WOO_ALIDROPSHIP_DATA::get_instance( true );
		$applied                                              = VI_WOO_ALIDROPSHIP_DATA::format_price( $price );
		if ( count( $applied ) ) {
			$result = sprintf( esc_html__( '%1$s => Applied rule number: %2$s', 'woo-alidropship' ), $price, implode( ',', array_map( array( __CLASS__, 'increase_by_one' ), $applied ) ) );//phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment
		} else {
			$result = sprintf( esc_html__( '%s => No rule matched', 'woo-alidropship' ), $price );//phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment
		}
		// phpcs:enable WordPress.Security.NonceVerification
		wp_send_json( array( 'result' => $result, 'applied' => $applied ) );
	}

	public static function increase_by_one( $number ) {
		$number = intval( $number );
		$number ++;

		return $number;
	}

	public function admin_notices() {
		$errors              = array();
		$permalink_structure = get_option( 'permalink_structure' );
		if ( ! $permalink_structure ) {
			$errors[] = sprintf( __( 'You are using Permalink structure as Plain. Please go to <a href="%s" target="_blank">Permalink Settings</a> to change it.', 'woo-alidropship' ), admin_url( 'options-permalink.php' ) );//phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment
		}
		if ( ! is_ssl() ) {
			$errors[] = __( 'Your site is not using HTTPS. For more details, please read <a target="_blank" href="https://wordpress.org/documentation/article/https-for-wordpress/">HTTPS for WordPress</a>', 'woo-alidropship' );
		}
		if ( count( $errors ) ) {
			?>
            <div class="error">
                <h3><?php echo wp_kses_post( _n( 'ALD - Dropshipping and Fulfillment for AliExpress and WooCommerce: you can not import products or fulfil AliExpress orders unless below issue is resolved', 'ALD - Dropshipping and Fulfillment for AliExpress and WooCommerce: you can not import products or fulfil AliExpress orders unless below issues are resolved', count( $errors ), 'woo-alidropship' ) ); ?></h3>
				<?php
				foreach ( $errors as $error ) {
					?>
                    <p><?php echo wp_kses( $error, VI_WOO_ALIDROPSHIP_DATA::allow_html() ); ?></p>
					<?php
				}
				?>
            </div>
			<?php
		}
	}

	private static function set( $name, $set_name = false ) {
		return VI_WOO_ALIDROPSHIP_DATA::set( $name, $set_name );
	}

	public function search_tags() {
		self::check_ajax_referer();
		// phpcs:disable WordPress.Security.NonceVerification
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$keyword    = isset( $_GET['keyword'] ) ? sanitize_text_field( $_GET['keyword'] ) : '';
		$categories = get_terms(
			array(
				'taxonomy'   => 'product_tag',
				'orderby'    => 'name',
				'order'      => 'ASC',
				'search'     => $keyword,
				'hide_empty' => false
			)
		);
		$items      = array();
		$items[]    = array( 'id' => $keyword, 'text' => $keyword );
		if ( count( $categories ) ) {
			foreach ( $categories as $category ) {
				$item    = array(
					'id'   => $category->name,
					'text' => $category->name
				);
				$items[] = $item;
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification
		wp_send_json( $items );
	}

	public function search_cate() {
		self::check_ajax_referer();
		// phpcs:disable WordPress.Security.NonceVerification
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$keyword    = isset( $_GET['keyword'] ) ? sanitize_text_field( $_GET['keyword'] ) : '';
		$categories = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'orderby'    => 'name',
				'order'      => 'ASC',
				'search'     => $keyword,
				'hide_empty' => false
			)
		);
		$items      = array();
		if ( count( $categories ) ) {
			foreach ( $categories as $category ) {
				$item    = array(
					'id'   => $category->term_id,
					'text' => VI_WOO_ALIDROPSHIP_Admin_Import_List::build_category_name( $category->name, $category )
				);
				$items[] = $item;
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification
		wp_send_json( $items );
	}

	public function admin_enqueue_scripts() {
		$page = isset( $_REQUEST['page'] ) ? sanitize_text_field( $_REQUEST['page'] ) : '';// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		global $pagenow;
		if ( $pagenow === 'admin.php' && $page === 'woo-alidropship' ) {
			wp_enqueue_script( 'jquery-ui-sortable' );
			self::enqueue_semantic();
			wp_enqueue_style( 'woo-alidropship-admin-style', VI_WOO_ALIDROPSHIP_CSS . 'admin.css', '', VI_WOO_ALIDROPSHIP_VERSION );
			wp_enqueue_script( 'woo-alidropship-admin', VI_WOO_ALIDROPSHIP_JS . 'admin.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
			$decimals = wc_get_price_decimals();
			wp_localize_script( 'woo-alidropship-admin', 'vi_wad_admin_settings_params', array(
				'decimals'                    => wc_get_price_decimals(),
				'url'                         => admin_url( 'admin-ajax.php' ),
				'_vi_wad_ajax_nonce'          => self::create_ajax_nonce(),
				'i18n_error_max_digit'        => esc_html__( 'Maximum {value} digit', 'woo-alidropship' ),
				'i18n_error_max_digits'       => esc_html__( 'Maximum {value} digits', 'woo-alidropship' ),
				'i18n_error_digit_only'       => esc_html__( 'Numerical digit only', 'woo-alidropship' ),
				'i18n_error_digit_and_x_only' => esc_html__( 'Numerical digit & X only', 'woo-alidropship' ),
				'i18n_error_min_digits'       => esc_html__( 'Minimum 2 digits', 'woo-alidropship' ),
				'i18n_error_min_max'          => esc_html__( 'Min can not > max', 'woo-alidropship' ),
				'i18n_error_max_min'          => esc_html__( 'Max can not < min', 'woo-alidropship' ),
				'i18n_error_max_decimals'     => sprintf( _n( 'Max decimal: %s', 'Max decimals: %s', $decimals, 'woo-alidropship' ), '<a target="_blank" href="admin.php?page=wc-settings#woocommerce_price_num_decimals">' . $decimals . '</a>' ),//phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment
			) );
		}
	}

	public static function enqueue_semantic() {
		wp_dequeue_script( 'select-js' );//Causes select2 error, from ThemeHunk MegaMenu Plus plugin
		wp_dequeue_style( 'eopa-admin-css' );
		/*Stylesheet*/
		wp_enqueue_style( 'woo-alidropship-message', VI_WOO_ALIDROPSHIP_CSS . 'message.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-input', VI_WOO_ALIDROPSHIP_CSS . 'input.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-label', VI_WOO_ALIDROPSHIP_CSS . 'label.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-image', VI_WOO_ALIDROPSHIP_CSS . 'image.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-transition', VI_WOO_ALIDROPSHIP_CSS . 'transition.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-form', VI_WOO_ALIDROPSHIP_CSS . 'form.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-icon', VI_WOO_ALIDROPSHIP_CSS . 'icon.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-dropdown', VI_WOO_ALIDROPSHIP_CSS . 'dropdown.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-checkbox', VI_WOO_ALIDROPSHIP_CSS . 'checkbox.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-segment', VI_WOO_ALIDROPSHIP_CSS . 'segment.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-menu', VI_WOO_ALIDROPSHIP_CSS . 'menu.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-tab', VI_WOO_ALIDROPSHIP_CSS . 'tab.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-table', VI_WOO_ALIDROPSHIP_CSS . 'table.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-button', VI_WOO_ALIDROPSHIP_CSS . 'button.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-grid', VI_WOO_ALIDROPSHIP_CSS . 'grid.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-accordion', VI_WOO_ALIDROPSHIP_CSS . 'accordion.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-dimmer', VI_WOO_ALIDROPSHIP_CSS . 'dimmer.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-modal', VI_WOO_ALIDROPSHIP_CSS . 'modal.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_style( 'woo-alidropship-card', VI_WOO_ALIDROPSHIP_CSS . 'card.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		wp_enqueue_script( 'woo-alidropship-transition', VI_WOO_ALIDROPSHIP_JS . 'transition.min.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
		wp_enqueue_script( 'woo-alidropship-dropdown', VI_WOO_ALIDROPSHIP_JS . 'dropdown.min.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
		wp_enqueue_script( 'woo-alidropship-checkbox', VI_WOO_ALIDROPSHIP_JS . 'checkbox.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
		wp_enqueue_script( 'woo-alidropship-tab', VI_WOO_ALIDROPSHIP_JS . 'tab.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
		wp_enqueue_script( 'woo-alidropship-accordion', VI_WOO_ALIDROPSHIP_JS . 'accordion.min.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
		wp_enqueue_script( 'woo-alidropship-dimmer', VI_WOO_ALIDROPSHIP_JS . 'dimmer.min.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
		wp_enqueue_script( 'woo-alidropship-modal', VI_WOO_ALIDROPSHIP_JS . 'modal.min.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
		wp_enqueue_script( 'woo-alidropship-address', VI_WOO_ALIDROPSHIP_JS . 'jquery.address-1.6.min.js', array( 'jquery' ), VI_WOO_ALIDROPSHIP_VERSION, false );
		wp_enqueue_style( 'woo-alidropship-select2', VI_WOO_ALIDROPSHIP_CSS . 'select2.min.css', [], VI_WOO_ALIDROPSHIP_VERSION );
		if ( woocommerce_version_check( '10.3.0' ) ) {
			wp_enqueue_script( 'wc-select2' );
		}elseif ( woocommerce_version_check( '3.0.0' ) ) {
			wp_enqueue_script( 'select2' );
		} else {
			wp_enqueue_script( 'select2-v4', VI_WOO_ALIDROPSHIP_JS . 'select2.js', array( 'jquery' ), '4.0.3', false );
		}
	}

	public function save_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( is_plugin_active( 'woo-orders-tracking/woo-orders-tracking.php' ) || is_plugin_active( 'woocommerce-orders-tracking/woocommerce-orders-tracking.php' ) ) {
			$this->orders_tracking_active = true;
		}
		global $wooaliexpressdropship_settings;
		if (
			isset( $_POST['vi-wad-save-settings'] ) &&
			isset( $_POST['_wooaliexpressdropship_nonce'] ) &&
			wp_verify_nonce( sanitize_text_field( $_POST['_wooaliexpressdropship_nonce'] ), 'wooaliexpressdropship_save_settings' )
		) {
			$args = self::$settings->get_params();

			if ( isset( $_REQUEST['vi_wad_setup_wizard'] ) ) {
				foreach ( $args as $key => $arg ) {
					if ( isset( $_POST[ 'wad_' . $key ] ) ) {
						if ( is_array( $_POST[ 'wad_' . $key ] ) ) {
							$args[ $key ] = isset( $_POST[ 'wad_' . $key ] ) ? ( stripslashes_deep( $_POST[ 'wad_' . $key ] ) ) : '';
						} else if ( in_array( $key, array( 'fulfill_order_note' ) ) ) {
							$args[ $key ] = stripslashes( wp_kses_post( $_POST[ 'wad_' . $key ] ) );
						} else {
							$args[ $key ] = sanitize_text_field( stripslashes( $_POST[ 'wad_' . $key ] ) );
						}
					} elseif ( in_array( $key, array(
						'show_shipping_option',
						'shipping_cost_after_price_rules',
						'use_external_image',
						'use_global_attributes',
					) ) ) {
						$args[ $key ] = '';
					}
				}
			} else {
				foreach ( $args as $key => $arg ) {
					if ( isset( $_POST[ 'wad_' . $key ] ) ) {
						if ( is_array( $_POST[ 'wad_' . $key ] ) ) {
							$args[ $key ] = isset( $_POST[ 'wad_' . $key ] ) ? ( stripslashes_deep( $_POST[ 'wad_' . $key ] ) ) : '';
						} else if ( in_array( $key, array( 'fulfill_order_note' ) ) ) {
							$args[ $key ] = stripslashes( wp_kses_post( $_POST[ 'wad_' . $key ] ) );
						} else {
							$args[ $key ] = sanitize_text_field( stripslashes( $_POST[ 'wad_' . $key ] ) );
						}
					} else {
						if ( is_array( $arg ) ) {
							$args[ $key ] = array();
						} else {
							$args[ $key ] = '';
						}
					}
				}
			}
			/*Format price rules*/
			if ( ! empty( $args['format_price_rules']['from'] ) && is_array( $args['format_price_rules']['from'] ) ) {
				$format_price_rules = array();
				for ( $i = 0; $i < count( $args['format_price_rules']['from'] ); $i ++ ) {
					$format_price_rules[] = array(
						'from'       => $args['format_price_rules']['from'][ $i ],
						'to'         => $args['format_price_rules']['to'][ $i ],
						'part'       => $args['format_price_rules']['part'][ $i ],
						'value_from' => $args['format_price_rules']['value_from'][ $i ],
						'value_to'   => $args['format_price_rules']['value_to'][ $i ],
						'value'      => $args['format_price_rules']['value'][ $i ],
					);
				}
				$args['format_price_rules'] = $format_price_rules;
			}

			if ( ! empty( $args['string_replace']['from_string'] ) && is_array( $args['string_replace']['from_string'] ) ) {
				$strings          = $args['string_replace']['from_string'];
				$strings_replaces = array(
					'from_string' => array(),
					'to_string'   => array(),
					'sensitive'   => array(),
				);
				$count            = count( $strings );
				for ( $i = 0; $i < $count; $i ++ ) {
					if ( $strings[ $i ] !== '' ) {
						$strings_replaces['from_string'][] = $args['string_replace']['from_string'][ $i ];
						$strings_replaces['to_string'][]   = $args['string_replace']['to_string'][ $i ];
						$strings_replaces['sensitive'][]   = $args['string_replace']['sensitive'][ $i ];
					}
				}
				$args['string_replace'] = $strings_replaces;
			}
			$args['carrier_name_replaces'] = isset( $_POST['vi-wad-carrier_name_replaces'] ) ? self::stripslashes_deep( $_POST['vi-wad-carrier_name_replaces'] ) : array(
				'from_string' => array(),
				'to_string'   => array(),
				'sensitive'   => array(),
			);

			if ( ! empty( $args['carrier_name_replaces']['from_string'] ) && is_array( $args['carrier_name_replaces']['from_string'] ) ) {
				$strings_replaces = array(
					'from_string' => array(),
					'to_string'   => array(),
					'sensitive'   => array(),
				);
				$count            = count( $args['carrier_name_replaces']['from_string'] );
				for ( $i = 0; $i < $count; $i ++ ) {
					if ( $args['carrier_name_replaces']['from_string'][ $i ] !== '' ) {
						$strings_replaces['from_string'][] = $args['carrier_name_replaces']['from_string'][ $i ];
						$strings_replaces['to_string'][]   = $args['carrier_name_replaces']['to_string'][ $i ];
						$strings_replaces['sensitive'][]   = $args['carrier_name_replaces']['sensitive'][ $i ];
					}
				}
				$args['carrier_name_replaces'] = $strings_replaces;
			}
			$args['carrier_url_replaces'] = isset( $_POST['vi-wad-carrier_url_replaces'] ) ? self::stripslashes_deep( $_POST['vi-wad-carrier_url_replaces'] ) : array(
				'from_string' => array(),
				'to_string'   => array(),
				'sensitive'   => array(),
			);
			if ( ! empty( $args['carrier_url_replaces']['from_string'] ) && is_array( $args['carrier_url_replaces']['from_string'] ) ) {
				$strings_replaces = array(
					'from_string' => array(),
					'to_string'   => array(),
				);
				$count            = count( $args['carrier_url_replaces']['from_string'] );
				for ( $i = 0; $i < $count; $i ++ ) {
					if ( $args['carrier_url_replaces']['from_string'][ $i ] !== '' && $args['carrier_url_replaces']['to_string'][ $i ] !== '' ) {
						$strings_replaces['from_string'][] = $args['carrier_url_replaces']['from_string'][ $i ];
						$url                               = $args['carrier_url_replaces']['to_string'][ $i ];
						$url                               = str_replace( '{tracking_number}', '___wot_tracking_number___', $url );
						$url                               = str_replace( '{postal_code}', '___wot_postal_code___', $url );
						$url                               = esc_url_raw( $url );
						$url                               = str_replace( '___wot_tracking_number___', '{tracking_number}', $url );
						$url                               = str_replace( '___wot_postal_code___', '{postal_code}', $url );
						$strings_replaces['to_string'][]   = $url;
					}
				}
				$args['carrier_url_replaces'] = $strings_replaces;
			}
			if ( empty( $args['import_currency_rate'] ) ) {
				$args['import_currency_rate'] = 1;
			}
			$args['import_currency_rate'] = abs( floatval( $args['import_currency_rate'] ) );
			update_option( 'wooaliexpressdropship_params', $args );
			$wooaliexpressdropship_settings = $args;

			self::$settings = VI_WOO_ALIDROPSHIP_DATA::get_instance( true );
			if ( isset( $_POST['vi_wad_setup_redirect'] ) ) {
				$url_redirect = esc_url_raw( $_POST['vi_wad_setup_redirect'] );
				wp_safe_redirect( $url_redirect );
				exit;
			}
		}
	}

	private static function stripslashes_deep( $value ) {
		if ( is_array( $value ) ) {
			$value = array_map( 'stripslashes_deep', $value );
		} else {
			$value = wp_kses_post( stripslashes( $value ) );
		}

		return $value;
	}

	/**
	 *
	 */
	public function page_callback() {
		$tabs = array(
			'general'          => esc_html__( 'General', 'woo-alidropship' ),
			'products'         => esc_html__( 'Products', 'woo-alidropship' ),
			'price'            => esc_html__( 'Product Price', 'woo-alidropship' ),
			'attributes'       => esc_html__( 'Product Attributes', 'woo-alidropship' ),
			'video'            => esc_html__( 'Product Video', 'woo-alidropship' ),
			'review'           => esc_html__( 'Product Review', 'woo-alidropship' ),
			'product_update'   => esc_html__( 'Product Sync', 'woo-alidropship' ),
			'product_split'    => esc_html__( 'Product Splitting', 'woo-alidropship' ),
			'override'         => esc_html__( 'Product Overriding', 'woo-alidropship' ),
			'migration'        => esc_html__( 'Product Migration', 'woo-alidropship' ),
			'ai'               => esc_html__( 'AI Assistant', 'woo-alidropship' ),
			'fulfill'          => esc_html__( 'Fulfill', 'woo-alidropship' ),
			'order-sync'       => esc_html__( 'Order Sync', 'woo-alidropship' ),
			'shipping'         => esc_html__( 'Frontend Shipping', 'woo-alidropship' ),
		);
		if ( $this->orders_tracking_active ) {
			$tabs['tracking_carrier'] = esc_html__( 'Tracking Carrier', 'woo-alidropship' );
		}
		$tabs       = apply_filters( 'viwad_settings_get_tabs', $tabs );
		$tab_active = array_key_first( $tabs );
		$menu_class = array(
			'attributes'     => 'vi-wad-tab-item',
			'product_update' => 'vi-wad-tab-item',
			'shipping'       => self::set( 'tab-item' ),
		);
		$segment_class = array(
			'product_update' => 'vi-wad-tab-content',
			'attributes'     => 'vi-wad-attributes-tab vi-wad-tab-content',
			'video'          => 'vi-wad-tab-content',
			'review'         => 'vi-wad-tab-content',
			'shipping'       => 'vi-wad-tab-content',
		);
		?>
        <div class="wrap woo-alidropship">
            <h2><?php esc_html_e( 'ALD - Dropshipping and Fulfillment for AliExpress and WooCommerce Settings', 'woo-alidropship' ) ?></h2>
			<?php
			if ( ! get_option( 'ald_deleted_old_posts_data' ) ) {
				?>
                <div class="vi-ui message info">
                    <a href="#ald-migrate-table">
						<?php esc_html_e( 'Migrate import list/imported to new data table', 'woo-alidropship' ); ?>
                    </a>
                </div>
				<?php
			}
			$messages = array();
			if ( VI_WOO_ALIDROPSHIP_DATA::get_disable_wp_cron() ) {
				$messages[] = __( '<strong>DISABLE_WP_CRON</strong> is set to true, product images may not be downloaded properly. Please try option <strong>"Disable background process"</strong>', 'woo-alidropship' );
			}
			if ( is_plugin_active( 'woocommerce-extra-checkout-fields-for-brazil/woocommerce-extra-checkout-fields-for-brazil.php' ) ) {
				foreach (
					array(
						'cpf_custom_meta_key',
						'billing_number_meta_key',
						'shipping_number_meta_key',
						'billing_neighborhood_meta_key',
						'shipping_neighborhood_meta_key'
					) as $br_custom_field
				) {
					if ( ! self::$settings->get_params( $br_custom_field ) ) {
						$messages[] = __( 'Some extra checkout fields are not configured which may lead to incorrect address of Brazilian customers when fulfilling AliExpress orders. Please go to <a href="#fulfill">Fulfill</a> tab to configure CPF, Billing/Shipping number and neighborhood meta fields. If you already use your own code to handle these custom fields, please ignore this warning.', 'woo-alidropship' );
						break;
					}
				}
			}
			if ( $messages ) {
				?>
                <div class="vi-ui message negative">
                    <div class="header"><?php esc_html_e( 'ALD - Warning', 'woo-alidropship' ) ?>:</div>
                    <ul class="list">
						<?php
						foreach ( $messages as $message ) {
							?>
                            <li><?php echo wp_kses( $message, VI_WOO_ALIDROPSHIP_DATA::allow_html() ) ?></li>
							<?php
						}
						?>
                    </ul>
                </div>
				<?php
			}
			?>
            <form method="post" action="" class="vi-ui form">
				<?php $this->set_nonce() ?>
                <div class="vi-ui attached tabular menu">
					<?php
					foreach ( $tabs as $slug => $text ) {
						$active = $tab_active === $slug ? 'active' : '';
						$extra  = isset( $menu_class[ $slug ] ) ? $menu_class[ $slug ] : '';
						printf(
							'<div class="item %1$s %2$s" data-tab="%3$s">%4$s</div>',
							esc_attr( $active ),
							esc_attr( $extra ),
							esc_attr( $slug ),
							esc_html( $text )
						);
					}
					?>
                </div>
				<?php
				foreach ( $tabs as $slug => $text ) {
					$active = $tab_active === $slug ? 'active' : '';
					$extra  = isset( $segment_class[ $slug ] ) ? $segment_class[ $slug ] : '';
					$method = str_replace( '-', '_', $slug ) . '_options';
					printf(
						'<div class="vi-ui bottom attached %1$s tab segment %2$s" data-tab="%3$s">',
						esc_attr( $active ),
						esc_attr( $extra ),
						esc_attr( $slug )
					);
					if ( method_exists( $this, $method ) ) {
						$this->$method();
					}
					do_action( 'viwad_settings_tab', $slug );
					echo '</div>';
				}
				?>
                <p class="vi-wad-save-settings-container">
                    <button type="submit" class="vi-ui button labeled icon primary vi-wad-save-settings" name="vi-wad-save-settings">
                        <i class="save icon"> </i>
						<?php esc_html_e( 'Save Settings', 'woo-alidropship' ) ?>
                    </button>
					<?php VI_WOO_ALIDROPSHIP_DATA::chrome_extension_buttons(); ?>
                </p>
            </form>
			<?php do_action( 'villatheme_support_woo-alidropship' ) ?>
        </div>
		<?php
	}

	/**
	 * Load an admin template from VI_WOO_ALIDROPSHIP_TEMPLATES.
	 *
	 * @param string $template Relative path under templates/.
	 * @param array  $args     Template args.
	 * @param bool   $return   When true, return HTML instead of echoing.
	 *
	 * @return string|void
	 */
	public static function load_template( $template, $args = array(), $return = false ) {
		$args = wp_parse_args(
			$args,
			array(
				'settings' => VI_WOO_ALIDROPSHIP_DATA::get_instance(),
			)
		);
		$args = apply_filters( 'vi_wad_admin_template_args', $args, $template );
		if ( $return ) {
			$html = wc_get_template_html( $template, $args, '', VI_WOO_ALIDROPSHIP_TEMPLATES );
			do_action( 'vi_wad_admin_template_loaded', $template, $args );

			return $html;
		}
		wc_get_template( $template, $args, '', VI_WOO_ALIDROPSHIP_TEMPLATES );
		do_action( 'vi_wad_admin_template_loaded', $template, $args );
	}

	public function general_options() {
		self::load_template( 'admin/settings/html-tab-general.php' );
	}

	public function products_options() {
		self::load_template( 'admin/settings/html-tab-products.php' );
	}

	public function price_options() {
		self::load_template( 'admin/settings/html-tab-price.php' );
	}

	public function attributes_options() {
		self::load_template( 'admin/settings/html-tab-attributes.php' );
	}

	public function video_options() {
		self::load_template( 'admin/settings/html-tab-video.php' );
	}

	public function review_options() {
		self::load_template( 'admin/settings/html-tab-review.php' );
	}

	public function product_update_options() {
		self::load_template( 'admin/settings/html-tab-product-update.php' );
	}

	public function product_split_options() {
		self::load_template( 'admin/settings/html-tab-product-split.php' );
	}

	public function override_options() {
		self::load_template( 'admin/settings/html-tab-override.php' );
	}

	public function migration_options() {
		self::load_template( 'admin/settings/html-tab-migration.php' );
	}

	public function ai_options() {
		self::load_template( 'admin/settings/html-tab-ai.php' );
	}

	public function fulfill_options() {
		self::load_template(
			'admin/settings/html-tab-fulfill.php',
			array(
				'settings'           => self::$settings,
				'shipping_companies' => VI_WOO_ALIDROPSHIP_DATA::get_shipping_companies(),
			)
		);
	}

	public function order_sync_options() {
		self::load_template( 'admin/settings/html-tab-order-sync.php' );
	}

	public function shipping_options() {
		self::load_template( 'admin/settings/html-tab-shipping.php' );
	}

	public function tracking_carrier_options() {
		self::load_template( 'admin/settings/html-tab-tracking-carrier.php' );
	}

	public function page_logs() {
		VI_WOO_ALIDROPSHIP_Admin_Settings::enqueue_semantic();
		?>
        <div class="wrap">
            <h2><?php esc_html_e( 'Your logs show here', 'woo-alidropship' ) ?></h2>
            <div class="vi-ui segment ">
                <table class="form-table">
                    <tbody>
                    <tr>
                        <th>
                            <label><?php esc_html_e( 'Upgrade', 'woo-alidropship' ) ?></label>
                        </th>
                        <td>
                            <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label><?php esc_html_e( 'Preview', 'woo-alidropship' ) ?></label>
                        </th>
                        <td>
                            <img src="<?php echo esc_url( 'https://villatheme.com/wp-content/uploads/2025/02/log.jpg' ) ?>" alt="alidropship logs">
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
		<?php
	}

	public function page_ali_orders() {
		VI_WOO_ALIDROPSHIP_Admin_Settings::enqueue_semantic();
		?>
        <div class="wrap">
            <h2><?php esc_html_e( 'Ali Order', 'woo-alidropship' ) ?></h2>
            <div class="vi-ui segment ">
                <table class="form-table">
                    <tbody>
                    <tr>
                        <th>
                            <label><?php esc_html_e( 'Upgrade', 'woo-alidropship' ) ?></label>
                        </th>
                        <td>
                            <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label><?php esc_html_e( 'Preview', 'woo-alidropship' ) ?></label>
                        </th>
                        <td>
                            <iframe width="560" height="315" src="https://www.youtube.com/embed/uGW4at0ycvo?si=mT9wXOOIQgXvcXrx" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
		<?php
	}

	public function page_migrate_products() {
		VI_WOO_ALIDROPSHIP_Admin_Settings::enqueue_semantic();
		?>
        <div class="wrap">
            <h2><?php esc_html_e( 'Migrate Products', 'woo-alidropship' ) ?></h2>
            <div class="vi-ui segment ">
                <table class="form-table">
                    <tbody>
                    <tr>
                        <th>
                            <label><?php esc_html_e( 'Upgrade', 'woo-alidropship' ) ?></label>
                        </th>
                        <td>
                            <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label><?php esc_html_e( 'Preview', 'woo-alidropship' ) ?></label>
                        </th>
                        <td>
                            <img src="<?php echo esc_url( 'https://villatheme.com/wp-content/uploads/2025/02/migrate-products.png' ) ?>" alt="alidropship migrate products" style="width: 100%;">
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
		<?php
	}

	/**
	 *
	 */
	protected function set_nonce() {
		wp_nonce_field( 'wooaliexpressdropship_save_settings', '_wooaliexpressdropship_nonce' );
	}

	public static function set_params( $name = '', $class = false, $multiple = false ) {
		if ( $name ) {
			if ( $class ) {
				echo esc_attr( 'vi-wad-' . str_replace( '_', '-', $name ) );
			} else {
				if ( $multiple ) {
					echo esc_attr( 'wad_' . $name . '[]' );
				} else {
					echo esc_attr( 'wad_' . $name );
				}
			}
		}
	}

	/**
	 * Register a custom menu page.
	 */
	public function admin_menu() {
		add_submenu_page(
			'woo-alidropship-import-list',
			esc_html__( 'ALD - Dropshipping and Fulfillment for AliExpress and WooCommerce Settings', 'woo-alidropship' ),
			esc_html__( 'Settings', 'woo-alidropship' ),
			'manage_options',
			'woo-alidropship',
			array( $this, 'page_callback' ),

		);
		/*Mapping with pro version menu*/
		add_submenu_page(
			'woo-alidropship-import-list',
			esc_html__( 'ALD - Dropshipping and Fulfillment for AliExpress and WooCommerce Settings', 'woo-alidropship' ),
			esc_html__( 'Ali Order (Only Pro)', 'woo-alidropship' ),
			'manage_options',
			'woocommerce-alidropship-ali-orders',
			array( $this, 'page_ali_orders' ),
			2
		);
		add_submenu_page(
			'woo-alidropship-import-list',
			esc_html__( 'ALD - Dropshipping and Fulfillment for AliExpress and WooCommerce Settings', 'woo-alidropship' ),
			esc_html__( 'Logs (Only Pro)', 'woo-alidropship' ),
			'manage_options',
			'woocommerce-alidropship-logs',
			array( $this, 'page_logs' ),
			4
		);
		add_submenu_page(
			'woo-alidropship-import-list',
			esc_html__( 'ALD - Dropshipping and Fulfillment for AliExpress and WooCommerce Settings', 'woo-alidropship' ),
			esc_html__( 'Migrate Products (Only Pro)', 'woo-alidropship' ),
			'manage_options',
			'woocommerce-alidropship-migrate-products',
			array( $this, 'page_migrate_products' ),
			5
		);
	}

	public static function create_ajax_nonce() {
		return apply_filters( 'vi_wad_admin_ajax_nonce', wp_create_nonce( 'woo_alidropship_admin_ajax' ) );
	}

	public static function check_ajax_referer( $page = 'woo-alidropship' ) {
		if ( ! apply_filters( 'vi_wad_verify_ajax_nonce', false, $page ) ) {
			check_ajax_referer( 'woo_alidropship_admin_ajax', '_vi_wad_ajax_nonce' );
		}
	}
}
