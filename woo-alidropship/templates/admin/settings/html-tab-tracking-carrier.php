<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
                        <table class="form-table">
                            <tbody>
                            <tr>
                                <th>
                                    <label><?php esc_html_e( 'Shipping company mapping', 'woo-alidropship' ) ?></label>
                                </th>
                                <td>
                                    <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                    <p><?php esc_html_e( 'Map AliExpress shipping companies to carriers of Orders Tracking for WooCommerce.', 'woo-alidropship' ) ?></p>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="vi-ui positive tiny message">
                            <div class="header">
								<?php esc_html_e( 'Search and Replace', 'woo-alidropship' ); ?>
                            </div>
                            <ul class="list">
                                <li><?php echo wp_kses_post( __( 'This feature is used for <strong>Orders Tracking for WooCommerce</strong> plugin when syncing tracking info.', 'woo-alidropship' ) ); ?></li>
                                <li><?php echo wp_kses_post( __( 'When syncing orders with AliExpress, if Orders Tracking for WooCommerce plugin is active, it will automatically search for carrier URL in the existing carriers of this plugin (The <strong>Search and Replace</strong> function runs right before this step). If found, it will save tracking info with that carrier; otherwise, a new <strong>Custom carrier</strong> will be created.', 'woo-alidropship' ) ); ?></li>
                                <li><?php echo wp_kses_post( __( 'Skip if carrier is <strong>AliExpress Standard Shipping</strong>', 'woo-alidropship' ) ); ?></li>
                            </ul>
                        </div>
                        <div class="vi-ui segment string-replace-url">
                            <div class="vi-ui blue tiny message">
                                <div class="header">
									<?php esc_html_e( 'Replace carrier URL', 'woo-alidropship' ); ?>
                                </div>
                                <ul class="list">
                                    <li><?php esc_html_e( 'Replace carrier URL with respective URL below if DOMAIN of original carrier URL contains search strings(case-insensitive).', 'woo-alidropship' ); ?></li>
                                    <li><?php esc_html_e( 'Search will take place with priority from top to bottom and will STOP after first match.', 'woo-alidropship' ); ?></li>
                                </ul>
                            </div>
                            <table class="vi-ui table">
                                <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Search', 'woo-alidropship' ); ?></th>
                                    <th><?php esc_html_e( 'Replace carrier URL with', 'woo-alidropship' ); ?></th>
                                    <th style="width: 1%"><?php esc_html_e( 'Remove', 'woo-alidropship' ); ?></th>
                                </tr>
                                </thead>
                                <tbody>
								<?php
								$carrier_url_replaces       = $settings->get_params( 'carrier_url_replaces' );
								$carrier_url_replaces_count = 1;
								if ( ! empty( $carrier_url_replaces['from_string'] ) && ! empty( $carrier_url_replaces['to_string'] ) && is_array( $carrier_url_replaces['from_string'] ) ) {
									$carrier_url_replaces_count = count( $carrier_url_replaces['from_string'] );
								}
								for ( $i = 0; $i < $carrier_url_replaces_count; $i ++ ) {
									?>
                                    <tr class="clone-source">
                                        <td>
                                            <input type="text"
                                                   value="<?php echo esc_attr( isset( $carrier_url_replaces['from_string'][ $i ] ) ? $carrier_url_replaces['from_string'][ $i ] : '' ) ?>"
                                                   name="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'carrier_url_replaces[from_string][]' ) ) ?>">
                                        </td>
                                        <td>
                                            <input type="text"
                                                   placeholder="<?php esc_html_e( 'URL of a replacement carrier', 'woo-alidropship' ); ?>"
                                                   value="<?php echo esc_attr( isset( $carrier_url_replaces['to_string'][ $i ] ) ? $carrier_url_replaces['to_string'][ $i ] : '' ) ?>"
                                                   name="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'carrier_url_replaces[to_string][]' ) ) ?>">
                                        </td>
                                        <td>
                                            <span class="vi-ui button negative tiny delete-string-replace-rule"><i
                                                        class="dashicons dashicons-trash"></i></span>
                                        </td>
                                    </tr>
									<?php
								}
								?>
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th colspan="4">
                                        <span class="vi-ui button positive tiny add-string-replace-rule-url"><?php esc_html_e( 'Add', 'woo-alidropship' ); ?></span>
                                    </th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="vi-ui segment string-replace-name">
                            <div class="vi-ui blue tiny message">
                                <div class="header">
									<?php esc_html_e( 'Search and replace strings in Carrier name', 'woo-alidropship' ); ?>
                                </div>
                                <ul class="list">
                                    <li><?php esc_html_e( 'Search for strings in Carrier name and replace found strings with respective values.', 'woo-alidropship' ); ?></li>
                                    <li><?php echo wp_kses_post( __( 'This only works when new <strong>Custom carrier</strong> is created', 'woo-alidropship' ) ); ?></li>
                                </ul>
                            </div>
                            <table class="vi-ui table">
                                <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Search', 'woo-alidropship' ); ?></th>
                                    <th><?php esc_html_e( 'Case Sensitive', 'woo-alidropship' ); ?></th>
                                    <th><?php esc_html_e( 'Replace', 'woo-alidropship' ); ?></th>
                                    <th style="width: 1%"><?php esc_html_e( 'Remove', 'woo-alidropship' ); ?></th>
                                </tr>
                                </thead>
                                <tbody>
								<?php
								$carrier_name_replaces       = $settings->get_params( 'carrier_name_replaces' );
								$carrier_name_replaces_count = 1;
								if ( ! empty( $carrier_name_replaces['from_string'] ) && ! empty( $carrier_name_replaces['to_string'] ) && is_array( $carrier_name_replaces['from_string'] ) ) {
									$carrier_name_replaces_count = count( $carrier_name_replaces['from_string'] );
								}
								for ( $i = 0; $i < $carrier_name_replaces_count; $i ++ ) {
									$checked = $case_sensitive = '';
									if ( ! empty( $carrier_name_replaces['sensitive'][ $i ] ) ) {
										$checked        = 'checked';
										$case_sensitive = 1;
									}
									?>
                                    <tr class="clone-source">
                                        <td>
                                            <input type="text"
                                                   value="<?php echo esc_attr( isset( $carrier_name_replaces['from_string'][ $i ] ) ? $carrier_name_replaces['from_string'][ $i ] : '' ) ?>"
                                                   name="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'carrier_name_replaces[from_string][]' ) ) ?>">
                                        </td>
                                        <td>
                                            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'string-replace-sensitive-container' ) ) ?>">
                                                <input type="checkbox"
                                                       value="1" <?php echo esc_attr( $checked ) ?>
                                                       class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'string-replace-sensitive' ) ) ?>">
                                                <input type="hidden"
                                                       class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'string-replace-sensitive-value' ) ) ?>"
                                                       value="<?php echo esc_attr( $case_sensitive ) ?>"
                                                       name="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'carrier_name_replaces[sensitive][]' ) ) ?>">
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text"
                                                   placeholder="<?php esc_html_e( 'Leave blank to delete matches', 'woo-alidropship' ); ?>"
                                                   value="<?php echo esc_attr( isset( $carrier_name_replaces['to_string'][ $i ] ) ? $carrier_name_replaces['to_string'][ $i ] : '' ) ?>"
                                                   name="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'carrier_name_replaces[to_string][]' ) ) ?>">
                                        </td>
                                        <td>
                                            <span class="vi-ui button negative tiny delete-string-replace-rule">
                                                <i class="dashicons dashicons-trash"> </i>
                                            </span>
                                        </td>
                                    </tr>
									<?php
								}
								?>
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th colspan="4">
                                        <span class="vi-ui button positive tiny add-string-replace-rule-name"><?php esc_html_e( 'Add', 'woo-alidropship' ); ?></span>
                                    </th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
