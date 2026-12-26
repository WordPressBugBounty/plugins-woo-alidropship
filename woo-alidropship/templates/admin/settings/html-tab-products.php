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
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_status', true ) ?>"><?php esc_html_e( 'Product status', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_status' ) ?>"
                                        id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_status', true ) ?>"
                                        class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_status', true ) ?> vi-ui fluid dropdown">
                                    <option value="publish" <?php selected( $settings->get_params( 'product_status' ), 'publish' ) ?>><?php esc_html_e( 'Publish', 'woo-alidropship' ) ?></option>
                                    <option value="pending" <?php selected( $settings->get_params( 'product_status' ), 'pending' ) ?>><?php esc_html_e( 'Pending', 'woo-alidropship' ) ?></option>
                                    <option value="draft" <?php selected( $settings->get_params( 'product_status' ), 'draft' ) ?>><?php esc_html_e( 'Draft', 'woo-alidropship' ) ?></option>
                                </select>
                                <p class="description"><?php esc_html_e( 'Imported products status will be set to this value.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label>
									<?php esc_html_e( 'Product sku', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label>
									<?php esc_html_e( 'Product title', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label>
									<?php esc_html_e( 'Auto generate unique sku if exists', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p class="description"><?php esc_html_e( 'When importing product in Import list, automatically generate unique sku by adding increment if sku exists', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'use_global_attributes', true ) ?>">
									<?php esc_html_e( 'Use global attributes', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'use_global_attributes', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'use_global_attributes' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'use_global_attributes' ) ?>"/>
                                    <label><?php echo wp_kses_post( __( 'Global attributes will be used instead of custom attributes. More detail about <a href="https://woocommerce.com/document/managing-product-taxonomies/#product-attributes" target="_blank">Product attributes</a>', 'woo-alidropship' ) ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label>
									<?php esc_html_e( 'Import specifications', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p class="description"><?php esc_html_e( 'Import AliExpress product specification as Woo product additional information.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'show_shipping_option', true ) ?>">
									<?php esc_html_e( 'Show shipping option', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'show_shipping_option', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'show_shipping_option' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'show_shipping_option' ) ?>"/>
                                    <label><?php esc_html_e( 'Shipping cost will be added to price of original product. You can select shipping country/company to calculate shipping cost of products before importing.', 'woo-alidropship' ) ?></label>
                                </div>
                                <p class="description"><?php echo wp_kses_post( __( '<strong>*Note:</strong> The shipping cost will be calculated based on when the product is added to the import list.', 'woo-alidropship' ) ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label>
									<?php esc_html_e( 'Carrier company', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'shipping_cost_after_price_rules', true ) ?>">
									<?php esc_html_e( 'Add shipping cost after price rules', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'shipping_cost_after_price_rules', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'shipping_cost_after_price_rules' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'shipping_cost_after_price_rules' ) ?>"/>
                                    <label><?php esc_html_e( 'Shipping cost will be added to price of original product after applying price rules.', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'simple_if_one_variation', true ) ?>">
									<?php esc_html_e( 'Import as simple product', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'simple_if_one_variation', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'simple_if_one_variation' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'simple_if_one_variation' ) ?>"/>
                                    <label><?php esc_html_e( 'If a product has only 1 variation or you select only 1 variation to import, that product will be imported as simple product. Variation sku and attributes will not be used.', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'catalog_visibility', true ) ?>"><?php esc_html_e( 'Catalog visibility', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'catalog_visibility' ) ?>"
                                        id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'catalog_visibility', true ) ?>"
                                        class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'catalog_visibility', true ) ?> vi-ui fluid dropdown">
                                    <option value="visible" <?php selected( $settings->get_params( 'catalog_visibility' ), 'visible' ) ?>><?php esc_html_e( 'Shop and search results', 'woo-alidropship' ) ?></option>
                                    <option value="catalog" <?php selected( $settings->get_params( 'catalog_visibility' ), 'catalog' ) ?>><?php esc_html_e( 'Shop only', 'woo-alidropship' ) ?></option>
                                    <option value="search" <?php selected( $settings->get_params( 'catalog_visibility' ), 'search' ) ?>><?php esc_html_e( 'Search results only', 'woo-alidropship' ) ?></option>
                                    <option value="hidden" <?php selected( $settings->get_params( 'catalog_visibility' ), 'hidden' ) ?>><?php esc_html_e( 'Hidden', 'woo-alidropship' ) ?></option>
                                </select>
                                <p class="description"><?php esc_html_e( 'This setting determines which shop pages products will be listed on.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_description', true ) ?>"><?php esc_html_e( 'Product description', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_description' ) ?>"
                                        id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_description', true ) ?>"
                                        class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_description', true ) ?> vi-ui fluid dropdown">
                                    <option value="none" <?php selected( $settings->get_params( 'product_description' ), 'none' ) ?>><?php esc_html_e( 'None', 'woo-alidropship' ) ?></option>
                                    <option value="item_specifics" <?php selected( $settings->get_params( 'product_description' ), 'item_specifics' ) ?>><?php esc_html_e( 'Item specifics', 'woo-alidropship' ) ?></option>
                                    <option value="description" <?php selected( $settings->get_params( 'product_description' ), 'description' ) ?>><?php esc_html_e( 'Product Description', 'woo-alidropship' ) ?></option>
                                    <option value="item_specifics_and_description" <?php selected( $settings->get_params( 'product_description' ), 'item_specifics_and_description' ) ?>><?php esc_html_e( 'Item specifics & Product Description', 'woo-alidropship' ) ?></option>
                                </select>
                                <p class="description"><?php esc_html_e( 'Default product description when adding product to import list', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'use_external_image', true ) ?>">
									<?php esc_html_e( 'Use external links for images', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'use_external_image', true ) ?>"
                                           type="checkbox" <?php
									if ( class_exists( 'EXMAGE_WP_IMAGE_LINKS' ) || class_exists( '\EXMAGE\EXMAGE' ) ) {
										checked( $settings->get_params( 'use_external_image' ), 1 );
									} else {
										echo esc_attr( 'disabled' );
									}
									?>
                                           tabindex="0"
                                           class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'use_external_image', true ) ?>"
                                           value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'use_external_image' ) ?>"/>
                                    <label><?php esc_html_e( 'This helps save storage by using original AliExpress image URLs but you will not be able to edit them', 'woo-alidropship' ) ?></label>
                                </div>
								<?php
								if ( ! class_exists( 'EXMAGE_WP_IMAGE_LINKS' ) && ! class_exists( '\EXMAGE\EXMAGE' ) ) {
									$plugins     = get_plugins();
									$plugin_slug = 'exmage-wp-image-links';
                                    /*Check if you have exmage pro then activate, otherwise use free*/
									if ( class_exists( '\EXMAGE\EXMAGE' ) ) {
										$plugin_slug = 'exmage-wordpress-image-links';
									}
									$plugin = "{$plugin_slug}/{$plugin_slug}.php";
									if ( ! isset( $plugins[ $plugin ] ) ) {
										$button = '<a href="' . esc_url( wp_nonce_url( self_admin_url( "update.php?action=install-plugin&plugin={$plugin_slug}" ), "install-plugin_{$plugin_slug}" ) ) . '" target="_blank" class="button button-primary">' . esc_html__( 'Install now', 'woo-alidropship' ) . '</a>';;
									} else {
										$button = '<a href="' . esc_url( wp_nonce_url( add_query_arg( array(
												'action' => 'activate',
												'plugin' => $plugin
											), admin_url( 'plugins.php' ) ), "activate-plugin_{$plugin}" ) ) . '" target="_blank" class="button button-primary">' . esc_html__( 'Activate now', 'woo-alidropship' ) . '</a>';
									}
									?>
                                    <p>
                                        <strong>*</strong><?php echo wp_kses_post( sprintf( esc_html__( 'To use this feature, you have to install and activate %1$s plugin. %2$s', 'woo-alidropship' ), '<a target="_blank" href="https://wordpress.org/plugins/exmage-wp-image-links/">EXMAGE – WordPress Image Links</a>', $button ) ) //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment ?>
                                    </p>
									<?php
								}
								?>
                                <div class="vi-ui yellow message"><?php echo esc_html__( 'Note: In some cases, AliExpress may block image access. If images don’t display properly, please download the images instead of using external links', 'woo-alidropship' ); ?></div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'download_description_images', true ) ?>">
									<?php esc_html_e( 'Import description images', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
								<?php
								$download_description_images = $settings->get_params( 'download_description_images' );
								$download_description_images_selected = ( ! empty( $download_description_images ) && $download_description_images !== 'keep' && $download_description_images !== 'none' ) ? '1' : '';
								?>
                                <select id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'download_description_images', true ) ?>"
                                        class="vi-ui dropdown fluid <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'download_description_images', true ) ?>"
                                        name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'download_description_images' ) ?>">
                                    <option value="none" disabled>
										<?php esc_html_e( 'Do not import', 'woo-alidropship' ); ?>
                                        (<?php esc_html_e( 'Only Premium', 'woo-alidropship' ); ?>)
                                    </option>
                                    <option value="" <?php selected( $download_description_images_selected, '' ); ?>>
										<?php esc_html_e( 'Keep original links', 'woo-alidropship' ); ?>
                                    </option>
                                    <option value="1" <?php selected( $download_description_images_selected, '1' ); ?>>
										<?php esc_html_e( 'Download images', 'woo-alidropship' ); ?>
                                    </option>
                                </select>
                                <p class="description">
									<?php esc_html_e( 'Do not import: remove all images from the product description. Keep original links: keep AliExpress CDN image URLs without downloading. Download images: Upload images in product description if any.', 'woo-alidropship' ); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label>
									<?php esc_html_e( 'Image name', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label>
									<?php esc_html_e( 'Image format', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_gallery', true ) ?>">
									<?php esc_html_e( 'Default select product images', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_gallery', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'product_gallery' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_gallery' ) ?>"/>
                                    <label><?php esc_html_e( 'First image will be selected as product image and other images(except images from product description) are selected in gallery when adding product to import list', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'disable_background_process', true ) ?>">
									<?php esc_html_e( 'Disable background process', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'disable_background_process', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'disable_background_process' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'disable_background_process' ) ?>"/>
                                    <label><?php esc_html_e( 'When importing products, instead of letting their images import in the background, main product image will be uploaded immediately while gallery and variation images(if any) will be added to Failed images page so that you can go there to import them manually.', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_categories', true ) ?>"><?php esc_html_e( 'Default categories', 'woo-alidropship' ); ?></label>
                            </th>
                            <td>
                                <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_categories', false, true ) ?>"
                                        class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_categories', true ) ?> search-category"
                                        id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_categories', true ) ?>"
                                        multiple="multiple">
									<?php
									$categories = $settings->get_params( 'product_categories' );
									if ( is_array( $categories ) && count( $categories ) ) {
										foreach ( $categories as $category_id ) {
											$category = get_term( $category_id );
											if ( $category ) {
												?>
                                                <option value="<?php echo esc_attr( $category_id ) ?>"
                                                        selected><?php echo esc_html( $category->name ); ?></option>
												<?php
											}
										}
									}
									?>
                                </select>
                                <p class="description"><?php esc_html_e( 'Imported products will be added to these categories.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label>
                                    <?php esc_html_e( 'AliExpress categories', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p class="description"><?php esc_html_e( "When import product from AliExpress, Ali's categories will be added to product categories.", 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_tags', true ) ?>"><?php esc_html_e( 'Default product tags', 'woo-alidropship' ); ?></label>
                            </th>
                            <td>
                                <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_tags', false, true ) ?>"
                                        class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_tags', true ) ?> search-tags"
                                        id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_tags', true ) ?>"
                                        multiple="multiple">
									<?php
									$product_tags = $settings->get_params( 'product_tags' );
									if ( is_array( $product_tags ) && count( $product_tags ) ) {
										foreach ( $product_tags as $product_tag_id ) {
											?>
                                            <option value="<?php echo esc_attr( $product_tag_id ) ?>"
                                                    selected><?php echo esc_html( $product_tag_id ); ?></option>
											<?php
										}
									}
									?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_shipping_class', true ) ?>"><?php esc_html_e( 'Default shipping class', 'woo-alidropship' ); ?></label>
                            </th>
                            <td>
                                <select name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_shipping_class', false, false ) ?>"
                                        class="vi-ui dropdown search <?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_shipping_class', true ) ?>"
                                        id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'product_shipping_class', true ) ?>">
                                    <option value=""><?php esc_html_e( 'No shipping class', 'woo-alidropship' ) ?></option>
									<?php
									$shipping_classes       = get_terms(
										array(
											'taxonomy'   => 'product_shipping_class',
											'orderby'    => 'name',
											'order'      => 'ASC',
											'hide_empty' => false
										)
									);
									$product_shipping_class = $settings->get_params( 'product_shipping_class' );
									if ( is_array( $shipping_classes ) && count( $shipping_classes ) ) {
										foreach ( $shipping_classes as $shipping_class ) {
											?>
                                            <option value="<?php echo esc_attr( $shipping_class->term_id ) ?>"
												<?php selected( $shipping_class->term_id, $product_shipping_class ) ?>><?php echo esc_html( $shipping_class->name ); ?></option>
											<?php
										}
									}
									?>
                                </select>
                                <p><?php esc_html_e( 'Shipping class selected here will also be selected by default in the Import list', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'variation_visible', true ) ?>">
									<?php esc_html_e( 'Product variations is visible on product page', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'variation_visible', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'variation_visible' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'variation_visible' ) ?>"/>
                                    <label><?php esc_html_e( 'Enable to make variations of imported products visible on product page', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'manage_stock', true ) ?>">
									<?php esc_html_e( 'Manage stock', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'manage_stock', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'manage_stock' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'manage_stock' ) ?>"/>
                                    <label><?php esc_html_e( 'Enable manage stock and import product inventory.', 'woo-alidropship' ) ?></label>
                                </div>
                                <p class="description"><?php esc_html_e( 'If this option is disabled, products stock status will be set "Instock" and product inventory will not be imported', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'ignore_ship_from', true ) ?>">
									<?php esc_html_e( 'Remove Ship-from attribute', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'ignore_ship_from', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'ignore_ship_from' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'ignore_ship_from' ) ?>"/>
                                    <label><?php esc_html_e( 'Automatically remove Ship-from attribute if any', 'woo-alidropship' ) ?></label>
                                </div>
                                <p class="description"><?php esc_html_e( 'If Ship-from attribute of a product does not contain the selected "Default Ship-from country" below, Ship-from attribute will not be removed', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Default Ship-from country', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'When Ship-from is removed from a product, keep this country as the default value of Ship-from attribute for that product to fulfill AliExpress orders', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Specification find/replace', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'Find and replace product specifications by name before importing.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <div class="vi-ui segment string-replace">
                                    <div class="vi-ui blue small message">
                                        <div class="header">
											<?php esc_html_e( 'Find and Replace', 'woo-alidropship' ); ?>
                                        </div>
                                        <ul class="list">
                                            <li><?php esc_html_e( 'Search for strings in product title and description and replace found strings with respective values.', 'woo-alidropship' ); ?></li>
                                        </ul>
                                    </div>
                                    <table class="vi-ui table">
                                        <thead>
                                        <tr>
                                            <th><?php esc_html_e( 'Search', 'woo-alidropship' ); ?></th>
                                            <th><?php esc_html_e( 'Case Sensitive', 'woo-alidropship' ); ?></th>
                                            <th><?php esc_html_e( 'Replace with', 'woo-alidropship' ); ?></th>
                                            <th><?php esc_html_e( 'Remove', 'woo-alidropship' ); ?></th>
                                        </tr>
                                        </thead>
                                        <tbody>
										<?php
										$string_replace       = $settings->get_params( 'string_replace' );
										$string_replace_count = 1;
										if ( ! empty( $string_replace['from_string'] ) && ! empty( $string_replace['to_string'] ) && is_array( $string_replace['from_string'] ) ) {
											$string_replace_count = count( $string_replace['from_string'] );
										}
										for ( $i = 0; $i < $string_replace_count; $i ++ ) {
											$checked = $case_sensitive = '';
											if ( ! empty( $string_replace['sensitive'][ $i ] ) ) {
												$checked        = 'checked';
												$case_sensitive = 1;
											}
											?>
                                            <tr class="clone-source">
                                                <td>
                                                    <input type="text"
                                                           value="<?php echo esc_attr( isset( $string_replace['from_string'][ $i ] ) ? $string_replace['from_string'][ $i ] : '' ) ?>"
                                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'string_replace[from_string][]' ) ?>">
                                                </td>
                                                <td>
                                                    <div class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'string-replace-sensitive-container', true ) ?>">
                                                        <input type="checkbox"
                                                               value="1" <?php echo esc_attr( $checked ) ?>
                                                               class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'string-replace-sensitive', true ) ?>">
                                                        <input type="hidden"
                                                               class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'string-replace-sensitive-value', true ) ?>"
                                                               value="<?php echo esc_attr( $case_sensitive ) ?>"
                                                               name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'string_replace[sensitive][]' ) ?>">
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="text"
                                                           placeholder="<?php esc_html_e( 'Leave blank to delete matches', 'woo-alidropship' ); ?>"
                                                           value="<?php echo esc_attr( isset( $string_replace['to_string'][ $i ] ) ? $string_replace['to_string'][ $i ] : '' ) ?>"
                                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'string_replace[to_string][]' ) ?>">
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
                                                <span class="vi-ui button positive tiny add-string-replace-rule"><?php esc_html_e( 'Add', 'woo-alidropship' ); ?></span>
                                            </th>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
