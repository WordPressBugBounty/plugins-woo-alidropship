<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
                    <div class="vi-ui positive small message">
						<?php esc_html_e( 'Below options are used when you override a product', 'woo-alidropship' ); ?>
                    </div>
                    <table class="form-table">
                        <tbody>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_keep_product', true ) ?>"><?php esc_html_e( 'Keep Woo product', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_keep_product', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'override_keep_product' ), 1 ) ?>
                                           tabindex="0"
                                           class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_keep_product', true ) ?>"
                                           value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_keep_product' ) ?>"/>
                                    <label><?php esc_html_e( 'Instead of deleting old product to create a new one, it will update the overridden old product\'s prices/stock/attributes/variations based on the new data. This way, data such as reviews, metadata... will not be lost.', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Link existing variations only', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'Do not create new variations even if the number of variations you select when overriding/reimporting a product is greater than the number of variations of target product.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Keep SKU', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_find_in_orders', true ) ?>"><?php esc_html_e( 'Find in unfulfilled orders', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_find_in_orders', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'override_find_in_orders' ), 1 ) ?>
                                           tabindex="0"
                                           class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_find_in_orders', true ) ?>"
                                           value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_find_in_orders' ) ?>"/>
                                    <label><?php esc_html_e( 'Check for existence of overridden product in unfulfilled orders before overriding', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Override title', 'woo-alidropship' ) ?></th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_title', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'override_title' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_title' ) ?>"/>
                                    <label><?php esc_html_e( 'Replace title of overridden product with new product\'s title', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Override video', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'Replace the video of the overridden product with the new product\'s video. Only work with Chrome extension', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Override images', 'woo-alidropship' ) ?></th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_images', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'override_images' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_images' ) ?>"/>
                                    <label><?php esc_html_e( 'Replace images and gallery of overridden product with new product\'s images and gallery', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Override specifications', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'Replace the additional information of the overridden product with the new product\'s specification.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Override description', 'woo-alidropship' ) ?></th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_description', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'override_description' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_description' ) ?>"/>
                                    <label><?php esc_html_e( 'Replace description and short description of overridden product with new product\'s description and short description', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Hide options', 'woo-alidropship' ) ?></th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_hide', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'override_hide' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'override_hide' ) ?>"/>
                                    <label><?php esc_html_e( 'Do not show these options when overriding product', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
