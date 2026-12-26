<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
                    <table class="form-table">
                        <tbody>
                        <tr>
                            <td colspan="2">
                                <div class="vi-ui yellow small message">
                                    <div class="header">
										<?php esc_html_e( 'Important', 'woo-alidropship' ); ?>
                                    </div>
                                    <ul class="list">
                                        <li><?php esc_html_e( 'Products are imported in USD, the price of imported products will be converted after applying the price rule below', 'woo-alidropship' ); ?></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th><?php echo wp_kses_post( sprintf( esc_html__( 'Exchange rate - USD/%s', 'woo-alidropship' ), get_option( 'woocommerce_currency' ) ) ) //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment ?></th>
                            <td>
                                <div class="vi-ui input">
                                    <input type="text" <?php checked( $settings->get_params( 'import_currency_rate' ), 1 ) ?>
                                           id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'import_currency_rate', true ) ?>"
                                           value="<?php echo esc_attr( $settings->get_params( 'import_currency_rate' ) ) ?>"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'import_currency_rate' ) ?>"/>
                                </div>
                                <p><?php echo wp_kses_post( sprintf( __( 'This is exchange rate to convert product price from USD to your store\'s currency(%s) when adding products to import list.', 'woo-alidropship' ), get_option( 'woocommerce_currency' ) ) ) //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th></th>
                            <td>
                                <p><?php esc_html_e( 'E.g: Your WooCommerce store currency is VND, exchange rate is: 1 USD = 23 000 VND', 'woo-alidropship' ) ?></p>
                                <p><?php esc_html_e( '=> set "Exchange rate" 23 000', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
						<?php
						if ( get_option( 'woocommerce_currency' ) !== 'RUB' ) {
							?>
                            <tr>
                                <th>
                                    <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'import_currency_rate_RUB', true ) ?>"><?php esc_html_e( 'Exchange rate - RUB/USD', 'woo-alidropship' ) ?></label>
                                <td>
                                    <div class="vi-ui input">
                                        <input type="number" <?php checked( $settings->get_params( 'import_currency_rate_RUB' ), 1 ) ?>
                                               step="0.001"
                                               min="0.001"
                                               id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'import_currency_rate_RUB', true ) ?>"
                                               class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'import_currency_rate_RUB', true ) ?>"
                                               value="<?php echo esc_attr( $settings->get_params( 'import_currency_rate_RUB' ) ) ?>"
                                               name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'import_currency_rate_RUB' ) ?>"/>
                                    </div>
                                    <p><?php esc_html_e( 'AliExpress now does not allow switching currency if ship-to is set to Russian Federation(always in RUB) so if your store\'s currency is not RUB, you have to set this rate to be able to import products', 'woo-alidropship' ) ?></p>
                                </td>
                            </tr>
							<?php
						}
						?>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'exchange_rate_api', true ) ?>"><?php esc_html_e( 'Exchange rate API', 'woo-alidropship' ) ?></label>
                            <td>
                                <a class="vi-ui button" target="_blank"
                                   href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'Get exchange rate from Google finance, Yahoo finance API, Cuex API, Wise API...', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Update rate automatically', 'woo-alidropship' ) ?></label>
                            <td>
                                <a class="vi-ui button" target="_blank"
                                   href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Exchange rate decimals', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Exchange rate - CNY/USD', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'In some cases, prices are only available in CNY so we first have to convert them to USD. If not set, our plugin will skip syncing price. This rate always uses 2 decimals when updated.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Exchange rate - EUR/USD', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'AliExpress price for price rules', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <div class="vi-ui labeled right input">
                                    <select class="vi-ui dropdown fluid" >
                                        <option value="regular" disabled>
                                            <?php esc_html_e( 'Regular price', 'woo-alidropship' ); ?>
                                            (<?php esc_html_e( 'Only Premium', 'woo-alidropship' ); ?>)
                                        </option>
                                        <option value="sale" selected>
                                            <?php esc_html_e( 'Sale price', 'woo-alidropship' ); ?>
                                        </option>
                                        <option value="highest_sale" disabled>
                                            <?php esc_html_e( 'Highest sale price', 'woo-alidropship' ); ?>
                                            (<?php esc_html_e( 'Only Premium', 'woo-alidropship' ); ?>)
                                        </option>
                                    </select>
                                    <a class="vi-ui button label" target="_blank"
                                           href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                </div>

                                <p class="description">
									<?php esc_html_e( 'Choose which AliExpress price is used as input for price rules while importing and syncing.', 'woo-alidropship' ); ?>
                                </p>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="vi-ui segment <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_rule_wrapper', true ) ?>">
                        <div class="vi-ui positive small message">
							<?php esc_html_e( 'For each price, first matched rule(from top to bottom) will be applied. If no rules match, the default will be used.', 'woo-alidropship' ) ?>
                        </div>
                        <table class="vi-ui table price-rule">
                            <thead>
                            <tr>
                                <th><?php esc_html_e( 'Price range', 'woo-alidropship' ) ?></th>
                                <th><?php esc_html_e( 'Actions', 'woo-alidropship' ) ?></th>
                                <th><?php esc_html_e( 'Sale price', 'woo-alidropship' ) ?>
                                    <div class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'description', true ) ?>">
										<?php esc_html_e( '(Set -1 to not use sale price)', 'woo-alidropship' ) ?>
                                    </div>
                                </th>
                                <th style="min-width: 135px"><?php esc_html_e( 'Regular price', 'woo-alidropship' ) ?></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_rule_container', true ) ?> ui-sortable">
							<?php
							$decimals      = wc_get_price_decimals();
							$decimals_unit = 1;
							if ( $decimals > 0 ) {
								$decimals_unit = pow( 10, ( - 1 * $decimals ) );
							}
							$price_from       = $settings->get_params( 'price_from' );
							$price_default    = $settings->get_params( 'price_default' );
							$price_to         = $settings->get_params( 'price_to' );
							$plus_value       = $settings->get_params( 'plus_value' );
							$plus_sale_value  = $settings->get_params( 'plus_sale_value' );
							$plus_value_type  = $settings->get_params( 'plus_value_type' );
							$price_from_count = count( $price_from );
							if ( $price_from_count > 0 ) {
								/*adjust price rules since version 1.0.1.1*/
								if ( ! is_array( $price_to ) || count( $price_to ) !== $price_from_count ) {
									if ( $price_from_count > 1 ) {
										$price_to   = array_values( array_slice( $price_from, 1 ) );
										$price_to[] = '';
									} else {
										$price_to = array( '' );
									}
								}
								for ( $i = 0; $i < count( $price_from ); $i ++ ) {
									switch ( $plus_value_type[ $i ] ) {
										case 'fixed':
											$value_label_left  = '+';
											$value_label_right = '$';
											break;
										case 'percent':
											$value_label_left  = '+';
											$value_label_right = '%';
											break;
										case 'multiply':
											$value_label_left  = 'x';
											$value_label_right = '';
											break;
										default:
											$value_label_left  = '=';
											$value_label_right = '$';
									}
									?>
                                    <tr class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_rule_row', true ) ?>">
                                        <td>
                                            <div class="equal width fields">
                                                <div class="field">
                                                    <div class="vi-ui left labeled input fluid">
                                                        <label for="amount" class="vi-ui label">$</label>
                                                        <input
                                                                step="any"
                                                                type="number"
                                                                min="0"
                                                                value="<?php echo esc_attr( $price_from[ $i ] ); ?>"
                                                                name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_from', false, true ); ?>"
                                                                class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_from', true ); ?>">
                                                    </div>
                                                </div>
                                                <span class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_from_to_separator', true ); ?>">-</span>
                                                <div class="field">
                                                    <div class="vi-ui left labeled input fluid">
                                                        <label for="amount" class="vi-ui label">$</label>
                                                        <input
                                                                step="any"
                                                                type="number"
                                                                min="0"
                                                                value="<?php echo esc_attr( $price_to[ $i ] ); ?>"
                                                                name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_to', false, true ); ?>"
                                                                class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_to', true ); ?>">
                                                    </div>
                                                </div>

                                            </div>
                                        </td>
                                        <td>
                                            <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_value_type', false, true ); ?>"
                                                    class="vi-ui fluid dropdown <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_value_type', true ); ?>">
                                                <option value="fixed" <?php selected( $plus_value_type[ $i ], 'fixed' ) ?>><?php esc_html_e( 'Increase by Fixed amount($)', 'woo-alidropship' ) ?></option>
                                                <option value="percent" <?php selected( $plus_value_type[ $i ], 'percent' ) ?>><?php esc_html_e( 'Increase by Percentage(%)', 'woo-alidropship' ) ?></option>
                                                <option value="multiply" <?php selected( $plus_value_type[ $i ], 'multiply' ) ?>><?php esc_html_e( 'Multiply with', 'woo-alidropship' ) ?></option>
                                                <option value="set_to" <?php selected( $plus_value_type[ $i ], 'set_to' ) ?>><?php esc_html_e( 'Set to', 'woo-alidropship' ) ?></option>
                                            </select>
                                        </td>
                                        <td>
                                            <div class="vi-ui right labeled input fluid">
                                                <label for="amount"
                                                       class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'value-label-left', true ); ?>"><?php echo esc_html( $value_label_left ) ?></label>
                                                <input type="number" min="-1" step="any"
                                                       value="<?php echo esc_attr( $plus_sale_value[ $i ] ); ?>"
                                                       name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_sale_value', false, true ); ?>"
                                                       class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_sale_value', true ); ?>">
                                                <div class="vi-ui basic label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'value-label-right', true ); ?>"><?php echo esc_html( $value_label_right ) ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="vi-ui right labeled input fluid">
                                                <label for="amount"
                                                       class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'value-label-left', true ); ?>"><?php echo esc_html( $value_label_left ) ?></label>
                                                <input type="number" min="0" step="any"
                                                       value="<?php echo esc_attr( $plus_value[ $i ] ); ?>"
                                                       name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_value', false, true ); ?>"
                                                       class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_value', true ); ?>">
                                                <div class="vi-ui basic label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'value-label-right', true ); ?>"><?php echo esc_html( $value_label_right ) ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="">
                                                <span class="vi-ui button icon negative mini <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_rule_remove', true ) ?>"
                                                      title="<?php esc_attr_e( 'Remove', 'woo-alidropship' ) ?>"><i
                                                            class="icon trash"></i></span>
                                            </div>
                                        </td>
                                    </tr>
									<?php
								}
							}
							?>
                            </tbody>
                            <tfoot>
							<?php
							$plus_value_type_d = isset( $price_default['plus_value_type'] ) ? $price_default['plus_value_type'] : 'multiply';
							$plus_sale_value_d = isset( $price_default['plus_sale_value'] ) ? $price_default['plus_sale_value'] : 1;
							$plus_value_d      = isset( $price_default['plus_value'] ) ? $price_default['plus_value'] : 2;
							switch ( $plus_value_type_d ) {
								case 'fixed':
									$value_label_left  = '+';
									$value_label_right = '$';
									break;
								case 'percent':
									$value_label_left  = '+';
									$value_label_right = '%';
									break;
								case 'multiply':
									$value_label_left  = 'x';
									$value_label_right = '';
									break;
								default:
									$value_label_left  = '=';
									$value_label_right = '$';
							}
							?>
                            <tr class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array( 'price-rule-row-default' ) ) ) ?>">
                                <th><?php esc_html_e( 'Default', 'woo-alidropship' ) ?></th>
                                <th>
                                    <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_default[plus_value_type]', false ); ?>"
                                            class="vi-ui fluid dropdown <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_value_type', true ); ?>">
                                        <option value="fixed" <?php selected( $plus_value_type_d, 'fixed' ) ?>><?php esc_html_e( 'Increase by Fixed amount($)', 'woo-alidropship' ) ?></option>
                                        <option value="percent" <?php selected( $plus_value_type_d, 'percent' ) ?>><?php esc_html_e( 'Increase by Percentage(%)', 'woo-alidropship' ) ?></option>
                                        <option value="multiply" <?php selected( $plus_value_type_d, 'multiply' ) ?>><?php esc_html_e( 'Multiply with', 'woo-alidropship' ) ?></option>
                                        <option value="set_to" <?php selected( $plus_value_type_d, 'set_to' ) ?>><?php esc_html_e( 'Set to', 'woo-alidropship' ) ?></option>
                                    </select>
                                </th>
                                <th>
                                    <div class="vi-ui right labeled input fluid">
                                        <label for="amount"
                                               class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'value-label-left', true ); ?>"><?php echo esc_html( $value_label_left ) ?></label>
                                        <input type="number" min="-1" step="any"
                                               value="<?php echo esc_attr( $plus_sale_value_d ); ?>"
                                               name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_default[plus_sale_value]', false ); ?>"
                                               class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_sale_value', true ); ?>">
                                        <div class="vi-ui basic label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'value-label-right', true ); ?>"><?php echo esc_html( $value_label_right ) ?></div>
                                    </div>
                                </th>
                                <th>
                                    <div class="vi-ui right labeled input fluid">
                                        <label for="amount"
                                               class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'value-label-left', true ); ?>"><?php echo esc_html( $value_label_left ) ?></label>
                                        <input type="number" min="0" step="any"
                                               value="<?php echo esc_attr( $plus_value_d ); ?>"
                                               name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_default[plus_value]', false ); ?>"
                                               class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'plus_value', true ); ?>">
                                        <div class="vi-ui basic label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'value-label-right', true ); ?>"><?php echo esc_html( $value_label_right ) ?></div>
                                    </div>
                                </th>
                                <th>
                                </th>
                            </tr>
                            </tfoot>
                        </table>
                        <span class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_rule_add', true ) ?> vi-ui button icon positive mini" title="<?php esc_attr_e( 'Add a new range', 'woo-alidropship' ) ?>"><i class="icon add"></i></span>
                    </div>
                    <div class="vi-ui segment">
                        <table class="form-table">
                            <tbody>
                            <tr>
                                <td colspan="2">
                                    <div class="vi-ui positive small message">
                                        <div class="header">
											<?php esc_html_e( 'How does it work?', 'woo-alidropship' ); ?>
                                        </div>
                                        <ul class="list">
                                            <li><?php esc_html_e( 'Rules will be looped from top to bottom grouped by Compared part to find matches', 'woo-alidropship' ); ?></li>
                                            <li><?php esc_html_e( 'Your input price can only be applied by 1 rule for each part(fraction/integer)=>maximum 2 rules in total(1 for Integer part and 1 for Fraction part)', 'woo-alidropship' ); ?></li>
                                            <li><?php esc_html_e( 'Rules for Fraction part will be applied before rules for Integer part', 'woo-alidropship' ); ?></li>
                                        </ul>
                                        <div class="header">
											<?php esc_html_e( 'Rules for Fraction part', 'woo-alidropship' ); ?>
                                        </div>
                                        <ul class="list">
                                            <li><?php echo wp_kses_post( __( 'Leave Price range <strong>empty</strong> to apply to all prices that have decimal part matches the Compared part range', 'woo-alidropship' ) ); ?></li>
                                            <li><?php echo wp_kses_post( __( 'Leave Compared part range <strong>empty</strong> to apply to all prices in the Price range', 'woo-alidropship' ) ); ?></li>
                                            <li><?php echo wp_kses_post( __( 'Can use an <strong>x</strong> in New value of compared part to remain the respective digit in the Compared part of input price', 'woo-alidropship' ) ); ?></li>
                                            <li><?php echo wp_kses_post( sprintf( _n( 'New value of compared part can contain maximum %s digit which is the Number of decimals in your <a href="admin.php?page=wc-settings#woocommerce_price_num_decimals" target="_blank">WooCommerce settings</a>', 'New value of compared part can contain maximum %s digits which is the Number of decimals in your <a href="admin.php?page=wc-settings#woocommerce_price_num_decimals" target="_blank">WooCommerce settings</a>', wc_get_price_decimals(), 'woo-alidropship' ), wc_get_price_decimals() ) ); //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment ?></li>
                                        </ul>
                                        <div class="header">
											<?php esc_html_e( 'Rules for Integer part', 'woo-alidropship' ); ?>
                                        </div>
                                        <ul class="list">
                                            <li><?php esc_html_e( 'Maximum number of digits of Compared part range is 1 subtracted from the minimum number of digits of Price range', 'woo-alidropship' ); ?></li>
                                            <li><?php esc_html_e( 'Maximum number of digits of New value of compared part is the maximum number of digits of Compared part range', 'woo-alidropship' ); ?></li>
                                            <li><?php echo wp_kses_post( __( 'Leave Compared part range <strong>empty</strong> to apply to all prices in the Price range', 'woo-alidropship' ) ); ?></li>
                                        </ul>
                                        <div class="vi-ui segment">
                                            <div class="vi-ui accordion">
                                                <div class="title"><?php esc_html_e( 'View detailed example with explanation', 'woo-alidropship' ) ?></div>
                                                <div class="content"><img src="<?php echo esc_url( VI_WOO_ALIDROPSHIP_IMAGES . 'price-format-rules.png' ); ?>" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_enable', true ) ?>">
										<?php esc_html_e( 'Price format', 'woo-alidropship' ) ?>
                                    </label>
                                </th>
                                <td>
                                    <div class="vi-ui toggle checkbox">
                                        <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_enable', true ) ?>"
                                               type="checkbox" <?php checked( $settings->get_params( 'format_price_rules_enable' ), 1 ) ?>
                                               tabindex="0" class="hidden" value="1"
                                               name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_enable' ) ?>"/>
                                        <label><?php esc_html_e( 'Adjust product prices following below rules after prices are calculated with above rules', 'woo-alidropship' ) ?></label>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>
						<?php
						if ( $decimals < 1 ) {
							?>
                            <div class="vi-ui message">
								<?php echo wp_kses_post( sprintf( __( 'Rules for Fraction part will not take effect because you set %s for Number of decimals in your <a href="admin.php?page=wc-settings#woocommerce_price_num_decimals" target="_blank">WooCommerce settings</a>', 'woo-alidropship' ), $decimals ) ); //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment ?>
                            </div>
							<?php
						}
						?>
                        <table class="vi-ui table <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_table', true ) ?>">
                            <thead>
                            <tr>
                                <th><?php esc_html_e( 'No.', 'woo-alidropship' ) ?></th>
                                <th><?php esc_html_e( 'Price range', 'woo-alidropship' ) ?></th>
                                <th class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_col', true ) ?>"><?php esc_html_e( 'Compared part', 'woo-alidropship' ) ?></th>
                                <th><?php esc_html_e( 'Compared part range', 'woo-alidropship' ) ?>
                                <th class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_col', true ) ?>"><?php esc_html_e( 'New value of compared part', 'woo-alidropship' ) ?></th>
                            </tr>
                            </thead>
                            <tbody class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_container', true ) ?> ui-sortable">
							<?php
							$format_price_rules = $settings->get_params( 'format_price_rules' );

							if ( ! is_array( $format_price_rules ) || ! count( $format_price_rules ) ) {
								$format_price_rules = array(
									array(
										'from'       => '0',
										'to'         => '0',
										'part'       => 'fraction',
										'value_from' => '0',
										'value_to'   => '0',
										'value'      => '0',
									)
								);
							}
							foreach ( $format_price_rules as $rule_no => $format_price_rule ) {
								$label_class    = VI_WOO_ALIDROPSHIP_DATA::set( 'format-price-rules-label' );
								$label_class    .= $format_price_rule['part'] === 'fraction' ? ' left' : ' right';
								$label_integer  = '.0';
								$label_fraction = '0.';
								?>
                                <tr>
                                    <th>
                                        <span class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_number', true ); ?>"><?php echo esc_html( $rule_no + 1 ); ?></span>
                                    </th>
                                    <td>
                                        <div class="equal width fields">
                                            <div class="field <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message-parent', true ); ?>">
                                                <div class="vi-ui left labeled input fluid">
                                                    <label for="amount" class="vi-ui label">$</label>
                                                    <input
                                                            type="number"
                                                            step="<?php echo esc_attr( $decimals_unit ) ?>"
                                                            min="0"
                                                            value="<?php echo esc_attr( $format_price_rule['from'] ) ?>"
                                                            name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules[from]', false, true ); ?>"
                                                            class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_from', true ); ?>">
                                                </div>
                                                <div class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message', true ); ?>"></div>
                                            </div>
                                            <span class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_from_to_separator', true ); ?>">-</span>
                                            <div class="field <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message-parent', true ); ?>">
                                                <div class="vi-ui left labeled input fluid">
                                                    <label for="amount" class="vi-ui label">$</label>
                                                    <input
                                                            type="number"
                                                            min="0"
                                                            step="<?php echo esc_attr( $decimals_unit ) ?>"
                                                            value="<?php echo esc_attr( $format_price_rule['to'] ) ?>"
                                                            name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules[to]', false, true ); ?>"
                                                            class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_to', true ); ?>">
                                                </div>
                                                <div class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message', true ); ?>"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules[part]', false, true ); ?>"
                                                class="vi-ui fluid dropdown <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_part', true ); ?>">
                                            <option value="integer" <?php selected( $format_price_rule['part'], 'integer' ) ?>><?php esc_html_e( 'Integer', 'woo-alidropship' ) ?></option>
                                            <option value="fraction" <?php selected( $format_price_rule['part'], 'fraction' ) ?>><?php esc_html_e( 'Fraction', 'woo-alidropship' ) ?></option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="equal width fields">
                                            <div class="field <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message-parent', true ); ?>">
                                                <div class="vi-ui <?php echo esc_attr( $label_class ) ?> labeled input fluid">
                                                    <label for="amount"
                                                           class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_label_fraction', true ); ?>"><?php echo esc_html( $label_fraction ) ?></label>
                                                    <input
                                                            type="number"
                                                            step="1"
                                                            min="0"
                                                            value="<?php echo esc_attr( $format_price_rule['value_from'] ) ?>"
                                                            name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules[value_from]', false, true ); ?>"
                                                            class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_value_from', true ); ?>">
                                                    <label for="amount"
                                                           class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_label_integer', true ); ?>"><?php echo esc_html( $label_integer ) ?></label>
                                                </div>
                                                <div class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message', true ); ?>"></div>
                                            </div>
                                            <span class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'price_from_to_separator', true ); ?>">-</span>
                                            <div class="field <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message-parent', true ); ?>">
                                                <div class="vi-ui <?php echo esc_attr( $label_class ) ?> labeled input fluid">
                                                    <label for="amount"
                                                           class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_label_fraction', true ); ?>"><?php echo esc_html( $label_fraction ) ?></label>
                                                    <input
                                                            type="number"
                                                            step="1"
                                                            min="0"
                                                            value="<?php echo esc_attr( $format_price_rule['value_to'] ) ?>"
                                                            name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules[value_to]', false, true ); ?>"
                                                            class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_value_to', true ); ?>">
                                                    <label for="amount"
                                                           class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_label_integer', true ); ?>"><?php echo esc_html( $label_integer ) ?></label>
                                                </div>
                                                <div class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message', true ); ?>"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
										'format-price-rules-value-td',
										'error-message-parent'
									) ) ); ?>">
                                        <div class="vi-ui <?php echo esc_attr( $label_class ) ?> labeled input fluid">
                                            <label for="amount"
                                                   class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_label_fraction', true ); ?>"><?php echo esc_html( $label_fraction ) ?></label>
                                            <input type="text"
                                                   value="<?php echo esc_attr( $format_price_rule['value'] ) ?>"
                                                   name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules[value]', false, true ); ?>"
                                                   class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_value', true ); ?>">
                                            <label for="amount"
                                                   class="vi-ui label <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_label_integer', true ); ?>"><?php echo esc_html( $label_integer ) ?></label>
                                        </div>
                                        <div class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_action_buttons', true ) ?>">
                                            <i class="vi-ui icon copy green <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_duplicate', true ) ?>"
                                               title="<?php esc_attr_e( 'Duplicate this row', 'woo-alidropship' ) ?>"></i>
                                            <i class="vi-ui icon trash red <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_remove', true ) ?>"
                                               title="<?php esc_attr_e( 'Remove this row', 'woo-alidropship' ) ?>"></i>
                                        </div>
                                        <div class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'error-message', true ); ?>"></div>
                                    </td>
                                </tr>
								<?php
							}
							?>
                            </tbody>
                        </table>
                        <div class="equal width fields">
                            <div class="field">
                                <div class="vi-ui right labeled input fluid wad-labeled-button">
                                    <input type="number"
                                           placeholder="<?php esc_attr_e( 'Enter a price to test', 'woo-alidropship' ) ?>"
                                           step="<?php echo esc_attr( $decimals_unit ) ?>"
                                           min="0"
                                           value="<?php echo esc_attr( $settings->get_params( 'format_price_rules_test' ) ) ?>"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_test', false, false ); ?>"
                                           class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_test', true ); ?>">
                                    <label for="amount" class="vi-ui label"><span class="vi-ui positive button tiny <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_test_button', true ); ?>"><?php esc_html_e( 'View result', 'woo-alidropship' ) ?></span></label>
                                </div>
                            </div>
                            <div class="field <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_test_result_container', true ); ?>">
                                <span class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'format_price_rules_test_result', true ); ?>"></span>
                            </div>
                        </div>
                    </div>
