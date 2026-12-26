<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
                    <div class="<?php echo esc_attr( implode( ' ', $accordion_class ) ) ?>"
                         id="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-item-id-' . $product_id ) ) ?>">
                        <div class="title active">
                            <input type="checkbox"
                                   class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-bulk-item-check' ) ); ?>">
                            <i class="dropdown icon <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-title-icon' ) ); ?>"></i>
                            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-product-image-title-container' ) ) ?>">
                                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-product-image-title' ) ) ?>">
                                    <img src="<?php echo esc_url( $image ? $image : wc_placeholder_img_src() ) ?>"
                                         class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-product-image' ) ) ?>">
                                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-product-title-container' ) ) ?>">
                                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-product-title' ) ) ?>"
                                             title="<?php echo esc_attr( $title ) ?>"><?php echo esc_html( $title ) ?></div>
										<?php
										if ( ! empty( $store_info['name'] ) ) {
											$store_name = $store_info['name'];
											if ( ! empty( $store_info['url'] ) ) {
												$store_name = '<a class="' . esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-store-url' ) ) . '" href="' . esc_url( $store_info['url'] ) . '" target="_blank">' . $store_name . '</a>';
											}
											?>
                                            <div>
												<?php
												esc_html_e( 'Store: ', 'woo-alidropship' );
												echo wp_kses( $store_name,VI_WOO_ALIDROPSHIP_DATA::allow_html() );
												?>
                                            </div>
											<?php
										}
										?>
                                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'accordion-product-date' ) ) ?>"><?php esc_html_e( 'Date: ', 'woo-alidropship' ) ?>
                                            <span><?php echo esc_html( $product->post_date ) ?></span></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="content active">
							<?php
							if ( $ship_to ) {
								printf( '<div class="vi-ui warning message">%s <b>%s</b></div>',
									esc_html__( 'Price of the product applicable to the', 'woo-alidropship' ), esc_html( $ship_to ) );
							}

							if ( $override_product ) {
								?>
                                <div class="vi-ui message <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-message' ) ) ?>"><?php esc_html_e( 'This product will override: ', 'woo-alidropship' ) ?>
                                    <strong class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-product-title' ) ) ?>"><?php echo esc_html( $override_product->post_title ) ?></strong>
                                </div>
								<?php
							}
							?>
                            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'message' ) ) ?>"></div>
							<?php
							if ( $price_alert ) {
								?>
                                <div class="vi-ui warning message">
									<?php esc_html_e( 'First-purchase discount may apply to this product, please check its price carefully or import with consideration.', 'woo-alidropship' ); ?>
                                </div>
								<?php
							}
							do_action( 'vi_wad_import_list_product_message', $product );
							?>
                            <form class="vi-ui form <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-container' ) ) ?>"
                                  method="post">
                                <div class="vi-ui attached tabular menu">
                                    <div class="item active" data-tab="<?php echo esc_attr( 'product-' . $key ) ?>">
										<?php esc_html_e( 'Product', 'woo-alidropship' ) ?>
                                    </div>
                                    <div class="item <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'description-tab-menu' ) ) ?>"
                                         data-tab="<?php echo esc_attr( 'description-' . $key ) ?>">
										<?php esc_html_e( 'Description', 'woo-alidropship' ) ?>
                                    </div>
									<?php
									if ( $is_variable ) {
										?>
                                        <div class="item <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-tab-menu' ) ) ?>"
                                             data-tab="<?php echo esc_attr( 'attributes-' . $key ) ?>">
											<?php esc_html_e( 'Attributes', 'woo-alidropship' ) ?>
                                        </div>
                                        <div class="item <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( $variations_tab_menu_class ) ) ?>"
                                             data-tab="<?php echo esc_attr( 'variations-' . $key ) ?>">
											<?php echo wp_kses_post(sprintf( __( 'Variations(%s)', 'woo-alidropship' ), '<span class="' . VI_WOO_ALIDROPSHIP_DATA::set( 'selected-variation-count' ) . '">' . esc_html( count( $variations ) ) . '</span>')) //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment ?>
                                        </div>
										<?php
									}
									if ( count( $gallery ) ) {
										$gallery_count = $default_select_image ? count( $gallery ) : 0;
										?>
                                        <div class="item <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
											'lazy-load',
											'gallery-tab-menu'
										) ) ) ?>"
                                             data-tab="<?php echo esc_attr( 'gallery-' . $key ) ?>">
											<?php echo wp_kses_post(sprintf( __( 'Gallery(%s)', 'woo-alidropship' ), '<span class="' . VI_WOO_ALIDROPSHIP_DATA::set( 'selected-gallery-count' ) . '">' . esc_html( $gallery_count ) . '</span>')) //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment ?>
                                        </div>
										<?php
									}
									?>
                                </div>
                                <div class="vi-ui bottom attached tab segment active <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-tab' ) ) ?>"
                                     data-tab="<?php echo esc_attr( 'product-' . $key ) ?>">
                                    <div class="field">
                                        <div class="fields">
                                            <div class="three wide field">
                                                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-image' ) ) ?> <?php if ( $default_select_image )
													echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'selected-item' ) ) ?> ">
                                                    <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'selected-item-icon-check' ) ) ?>"></span>
													<?php
													if ( $image ) {
														?>
                                                        <img style="width: 100%"
                                                             src="<?php echo esc_url( $image ) ?>"
                                                             class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-image' ) ) ?>">
                                                        <input type="hidden"
                                                               name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][image]' ) ?>"
                                                               value="<?php echo esc_attr( $default_select_image ? $image : '' ) ?>">
														<?php
													} else {
														?>
                                                        <img style="width: 100%" src="<?php echo esc_url( wc_placeholder_img_src() ) ?>" class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-image' ) ) ?>">
                                                        <input type="hidden" name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][image]' ) ?>" value="">
														<?php
													}
													?>

                                                </div>
                                            </div>
                                            <div class="thirteen wide field">
                                                <div class="field">
                                                    <label><?php esc_html_e( 'Product title', 'woo-alidropship' ) ?></label>
                                                    <input type="text" value="<?php echo esc_attr( $title ) ?>"
                                                           name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][title]' ) ?>"
                                                           class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-title' ) ) ?>">
                                                </div>
                                                <div class="field <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-sku-status-visibility' ) ) ?>">
                                                    <div class="equal width fields">
                                                        <div class="field">
                                                            <label><?php esc_html_e( 'Sku', 'woo-alidropship' ) ?></label>
                                                            <input type="text" value="<?php echo esc_attr( $sku ) ?>"
                                                                   name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][sku]' ) ?>"
                                                                   class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-sku' ) ) ?>">
                                                        </div>
                                                        <div class="field">
                                                            <label><?php esc_html_e( 'Product status', 'woo-alidropship' ) ?></label>
                                                            <select
                                                                    name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][status]' ) ?>"
                                                                    class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-status' ) ) ?> vi-ui fluid dropdown">
																<?php echo wp_kses( $product_status_options ,VI_WOO_ALIDROPSHIP_DATA::allow_html())  ?>
                                                            </select>

                                                        </div>
                                                        <div class="field">
                                                            <label><?php esc_html_e( 'Catalog visibility', 'woo-alidropship' ) ?></label>
                                                            <select
                                                                    name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][catalog_visibility]' ) ?>"
                                                                    class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-catalog-visibility' ) ) ?> vi-ui fluid dropdown">
																<?php echo wp_kses( $catalog_visibility_options, VI_WOO_ALIDROPSHIP_DATA::allow_html() )  ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
												<?php
												if ( ! $is_variable ) {
													VI_WOO_ALIDROPSHIP_Admin_Import_List::simple_product_price_field_html( $key, $manage_stock, $variations, $use_different_currency, $currency, $product_id, $woocommerce_currency_symbol, $decimals );
												}
												?>
                                                <div class="field">
                                                    <div class="equal width fields">
                                                        <div class="field">
                                                            <label><?php esc_html_e( 'Categories', 'woo-alidropship' ) ?></label>
															<?php echo wp_kses( $categories_options, $settings::allow_html() );  ?>
                                                        </div>
                                                        <div class="field">
                                                            <label><?php esc_html_e( 'Tags', 'woo-alidropship' ) ?></label>
                                                            <select name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][tags][]' ) ?>"
                                                                    class="vi-ui dropdown search  <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-tags' ) ) ?>"
                                                                    multiple="multiple">
																<?php echo wp_kses( $tags_options, $settings::allow_html() );  ?>
                                                            </select>
                                                        </div>
                                                        <div class="field">
                                                            <label><?php esc_html_e( 'Shipping class', 'woo-alidropship' ) ?></label>
                                                            <select name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][shipping_class]' ) ?>"
                                                                    class="vi-ui dropdown search <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-shipping-class' ) ) ?>">
                                                                <option value=""><?php esc_html_e( 'No shipping class', 'woo-alidropship' ) ?></option>
																<?php echo wp_kses( $shipping_class_options, $settings::allow_html() );  ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
												<?php
												if ( ! $override_product ) {
													?>
                                                    <div class="field">
                                                        <div class="equal width fields">
                                                            <div class="field">
                                                                <label><?php esc_html_e( 'Link existing Woo product', 'woo-alidropship' ) ?></label>
                                                                <select name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][override_woo_id]' ) ?>"
                                                                        class="search-product <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-woo-id' ) ) ?>">
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
													<?php
												}
												?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="vi-ui bottom attached tab segment <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'description-tab' ) ) ?>"
                                     data-tab="<?php echo esc_attr( 'description-' . $key ) ?>">
									<?php
									wp_editor( $description, VI_WOO_ALIDROPSHIP_DATA::set( 'product-description-' ) . $product_id, array(
										'default_editor' => 'html',
										'media_buttons'  => false,
										'editor_class'   => esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'import-data-description' ) ),
										'textarea_name'  => esc_attr( 'vi_wad_product[' . $product_id . '][description]' ),
									) );
									?>
                                </div>
								<?php
								if ( $is_variable ) {
									?>
                                    <div class="vi-ui bottom attached tab segment <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-tab' ) ) ?>"
                                         data-tab="<?php echo esc_attr( 'attributes-' . $key ) ?>"
                                         data-product_id="<?php echo esc_attr( $product_id ) ?>">
                                        <table class="vi-ui celled table">
                                            <thead>
                                            <tr>
                                                <th class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-col-position' ) ) ?>"><?php esc_html_e( 'Position', 'woo-alidropship' ) ?></th>
                                                <th class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-col-name' ) ) ?>"><?php esc_html_e( 'Name', 'woo-alidropship' ) ?></th>
                                                <th class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-col-slug' ) ) ?>"><?php esc_html_e( 'Slug', 'woo-alidropship' ) ?></th>
                                                <th class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-col-values' ) ) ?>"><?php esc_html_e( 'Values', 'woo-alidropship' ) ?></th>
                                                <th class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-col-action' ) ) ?>"><?php esc_html_e( 'Action', 'woo-alidropship' ) ?></th>
                                            </tr>
                                            </thead>
                                            <tbody class="ui sortable">
											<?php
											$position = 1;
											foreach ( $attributes as $attributes_key => $attribute ) {
												$attribute_name = isset( $attribute['name'] ) ? $attribute['name'] : VI_WOO_ALIDROPSHIP_DATA::get_attribute_name_by_slug( $attribute['slug'] );
												?>
                                                <tr class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-row' ) ) ?>">
                                                    <td><?php echo esc_html( $position ) ?></td>
                                                    <td><input type="text"
                                                               class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-name' ) ) ?>"
                                                               value="<?php echo esc_attr( $attribute_name ) ?>"
                                                               data-attribute_name="<?php echo esc_attr( $attribute_name ) ?>"
                                                               name="<?php echo esc_attr( "vi_wad_product[{$product_id}][attributes][{$attributes_key}][name]" ) ?>">
                                                    </td>
                                                    <td>
                                                        <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-slug' ) ) ?>"
                                                              data-attribute_slug="<?php echo esc_attr( $attribute['slug'] ) ?>"><?php echo esc_html( $attribute['slug'] ) ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-values' ) ) ?>">
															<?php
															foreach ( $attribute['values'] as $values_k => $values_v ) {
																?>
                                                                <input type="text"
                                                                       class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-value' ) ) ?>"
                                                                       value="<?php echo esc_attr( $values_v ) ?>"
                                                                       data-attribute_value="<?php echo esc_attr( $values_v ) ?>"
                                                                       name="<?php echo esc_attr( "vi_wad_product[{$product_id}][attributes][{$attributes_key}][values][{$values_k}]" ) ?>">
																<?php
															}
															?>
                                                        </div>
                                                    </td>
                                                    <td>

                                                        <span class="vi-ui button mini green icon <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array( 'attributes-button-save', ) ) ) ?>"
                                                              title="<?php esc_attr_e( 'Save', 'woo-alidropship' ) ?>">
                                                                <i class="icon save"> </i>
                                                        </span>

                                                        <span class="vi-ui button mini negative icon <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-attribute-remove' ) ) ?>"
                                                              title="<?php esc_attr_e( 'Remove this attribute', 'woo-alidropship' ) ?>">
                                                            <i class="icon trash"> </i>
                                                        </span>

                                                    </td>
                                                </tr>
												<?php
												$position ++;
											}
											?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="vi-ui bottom attached tab segment <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( $variations_tab_class ) ) ?>"
                                         data-tab="<?php echo esc_attr( 'variations-' . $key ) ?>"
                                         data-product_id="<?php echo esc_attr( $product_id ) ?>">
										<?php
										if ( count( $variations ) ) {
											?>
                                            <div class="vi-ui positive message">
                                                <div class="header">
                                                    <p><?php esc_html_e( 'You can edit product attributes on Attributes tab', 'woo-alidropship' ) ?></p>
                                                </div>
                                            </div>
                                            <table class="form-table <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
												'variations-table',
												'table-fix-head',
												'variation-table-attributes-count-' . count( $attributes )
											) ) ) ?>"><?php echo wp_kses( $variations_html ,VI_WOO_ALIDROPSHIP_DATA::allow_html());  ?></table>
											<?php
										}
										?>
                                    </div>
									<?php
								}
                                $old_gallery = $gallery;
								$gallery = array_merge( $gallery, $desc_images );
								if ( count( $gallery ) ) {
									?>
                                    <div class="vi-ui bottom attached tab segment <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
										'product-gallery',
										'lazy-load-tab-data'
									) ) ) ?>"
                                         data-tab="<?php echo esc_attr( 'gallery-' . $key ) ?>">
                                        <div class="segment ui-sortable">
											<?php
											if ( $default_select_image ) {
                                                $select_images =[];
												foreach ( $gallery as $gallery_k => $gallery_v ) {
													if ( in_array( $gallery_v, $old_gallery )  && !in_array($gallery_v,$select_images)) {
														$select_images[]= $gallery_v;
                                                        $item_class = array(
															'product-gallery-item',
															'selected-item'
														);
														if ( $gallery_k === 0 ) {
															$item_class[] = 'is-product-image';
														}
														?>
                                                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( $item_class ) ) ?>">
                                                            <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'selected-item-icon-check' ) ) ?>"> </span>
                                                            <i class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-product-image' ) ) ?> star icon"> </i>
                                                            <i class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-variation-image' ) ) ?> hand outline up icon"
                                                               title="<?php esc_attr_e( 'Set image for selected variation(s)', 'woo-alidropship' ) ?>"> </i>
                                                            <img src="<?php echo esc_url( VI_WOO_ALIDROPSHIP_IMAGES . 'loading.gif' ) ?>"
                                                                 data-image_src="<?php echo esc_url( $gallery_v ) ?>"
                                                                 class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-gallery-image' ) ) ?>">
                                                            <input type="hidden"
                                                                   name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][gallery][]' ) ?>"
                                                                   value="<?php echo esc_attr( $gallery_v ) ?>">
                                                        </div>
														<?php
													} else {
														?>
                                                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-gallery-item' ) ) ?>">
                                                            <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'selected-item-icon-check' ) ) ?>"> </span>
                                                            <i class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-product-image' ) ) ?> star icon"> </i>
                                                            <i class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-variation-image' ) ) ?> hand outline up icon"
                                                               title="<?php esc_attr_e( 'Set image for selected variation(s)', 'woo-alidropship' ) ?>"> </i>
                                                            <img src="<?php echo esc_url( VI_WOO_ALIDROPSHIP_IMAGES . 'loading.gif' ) ?>"
                                                                 data-image_src="<?php echo esc_url( $gallery_v ) ?>"
                                                                 class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-gallery-image' ) ) ?>">
                                                            <input type="hidden"
                                                                   name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][gallery][]' ) ?>"
                                                                   value="">
                                                        </div>
														<?php
													}
												}
											} else {
												foreach ( $gallery as $gallery_k => $gallery_v ) {
													?>
                                                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-gallery-item' ) ) ?>">
                                                        <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'selected-item-icon-check' ) ) ?>"> </span>
                                                        <i class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-product-image' ) ) ?> star icon"> </i>
                                                        <i class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-variation-image' ) ) ?> hand outline up icon"
                                                           title="<?php esc_attr_e( 'Set image for selected variation(s)', 'woo-alidropship' ) ?>"> </i>
                                                        <img src="<?php echo esc_url( VI_WOO_ALIDROPSHIP_IMAGES . 'loading.gif' ) ?>"
                                                             data-image_src="<?php echo esc_url( $gallery_v ) ?>"
                                                             class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-gallery-image' ) ) ?>">
                                                        <input type="hidden"
                                                               name="<?php echo esc_attr( 'vi_wad_product[' . $product_id . '][gallery][]' ) ?>"
                                                               value="">
                                                    </div>
													<?php
												}
											}
											?>
                                        </div>
                                    </div>
									<?php
								}
								?>
                            </form>
                        </div>
                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
							'product-overlay',
							'hidden'
						) ) ) ?>">
                        </div>
                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'button-view-and-edit' ) ) ?>">
                            <a href="<?php echo esc_url( "https://www.aliexpress.com/item/{$sku}.html" ); ?>"
                               target="_blank" class="vi-ui button mini" rel="nofollow"
                               title="<?php esc_attr_e( 'View this product on AliExpress.com', 'woo-alidropship' ) ?>">
								<?php esc_html_e( 'View on AliExpress', 'woo-alidropship' ) ?></a>
                            <a href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"
                               target="_blank" rel="nofollow noopener"
                               class="vi-ui mini button labeled icon <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'button-unlock-save-draft' ) ); ?>"
                               title="<?php esc_attr_e( 'Save product edits without importing. Unlock Save Draft in the Premium version.', 'woo-alidropship' ); ?>">
                                <i class="lock icon"></i>
								<?php esc_html_e( 'Save Draft', 'woo-alidropship' ); ?>
                            </a>
                            <a href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"
                               target="_blank" rel="nofollow noopener"
                               class="vi-ui mini button labeled icon <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'button-unlock-ai-optimize' ) ); ?>"
                               title="<?php esc_attr_e( 'Run AI title, description, attributes, specifications and image optimization. Unlock AI Optimize in the Premium version.', 'woo-alidropship' ); ?>">
                                <i class="lock icon"></i>
								<?php esc_html_e( 'AI Optimize', 'woo-alidropship' ); ?>
                            </a>
                            <span class="vi-ui button mini negative <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'button-remove' ) ) ?>"
                                  data-product_id="<?php echo esc_attr( $product_id ) ?>"
                                  title="<?php esc_attr_e( 'Remove this product from import list', 'woo-alidropship' ) ?>"><?php esc_html_e( 'Remove', 'woo-alidropship' ) ?></span>
							<?php
							if ( $override_product ) {
								?>
                                <span class="vi-ui button mini positive <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'button-override' ) ) ?>"
                                      data-product_id="<?php echo esc_attr( $product_id ) ?>"
                                      data-override_product_id="<?php echo esc_attr( $override_product_id ) ?>"><?php esc_html_e( 'Import & Override', 'woo-alidropship' ) ?></span>
								<?php
							} else {
								?>
                                <span class="vi-ui button mini positive <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'button-import' ) ) ?>"
                                      data-product_id="<?php echo esc_attr( $product_id ) ?>"
                                      title="<?php esc_attr_e( 'Import this product to your WooCommerce store', 'woo-alidropship' ) ?>"><?php esc_html_e( 'Import Now', 'woo-alidropship' ) ?></span>
                                <span class="vi-ui button mini positive <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
									'button-override',
									'button-map-existing',
									'hidden',
								) ) ) ?>"
                                      title="<?php esc_attr_e( 'Import this product to your WooCommerce store', 'woo-alidropship' ) ?>"
                                      data-product_id="<?php echo esc_attr( $product_id ) ?>"
                                      data-override_product_id="<?php echo esc_attr( $override_product_id ) ?>"><?php esc_html_e( 'Import & Map', 'woo-alidropship' ) ?></span>
								<?php
							}
							?>
                        </div>
                    </div>
