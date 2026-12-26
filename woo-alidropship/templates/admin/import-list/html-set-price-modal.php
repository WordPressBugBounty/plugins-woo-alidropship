<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array( 'modal-popup-container', 'hidden' ) ) ) ?>">
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'overlay' ) ) ?>"></div>
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
				'modal-popup-content',
				'modal-popup-content-set-price'
			) ) ) ?>">
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-header' ) ) ?>">
                    <h2><?php esc_html_e( 'Set price', 'woo-alidropship' ) ?></h2>
                    <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-close' ) ) ?>"></span>
                </div>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-content-body' ) ) ?>">
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-content-body-row' ) ) ?>">
                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-action-wrap' ) ) ?>">
                            <label for="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-action' ) ) ?>"><?php esc_html_e( 'Action', 'woo-alidropship' ) ?></label>
                            <select id="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-action' ) ) ?>"
                                    class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-action' ) ) ?>">
                                <option value="set_new_value"><?php esc_html_e( 'Set to this value', 'woo-alidropship' ) ?></option>
                                <option value="increase_by_fixed_value"><?php echo wp_kses_post(sprintf(__( 'Increase by fixed value(%s)', 'woo-alidropship' ), get_woocommerce_currency_symbol( get_option( 'woocommerce_currency' ) ))) //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment ?></option>
                                <option value="increase_by_percentage"><?php esc_html_e( 'Increase by percentage(%)', 'woo-alidropship' ) ?></option>
                            </select>
                        </div>
                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-amount-wrap' ) ) ?>">
                            <label for="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-amount' ) ) ?>"><?php esc_html_e( 'Amount', 'woo-alidropship' ) ?></label>
                            <input type="text"
                                   id="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-amount' ) ) ?>"
                                   class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-amount' ) ) ?>">
                        </div>
                    </div>
                </div>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-content-footer' ) ) ?>">
                        <span class="button button-primary <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-button-set' ) ) ?>">
                            <?php esc_html_e( 'Set', 'woo-alidropship' ) ?>
                        </span>
                    <span class="button <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-price-button-cancel' ) ) ?>">
                            <?php esc_html_e( 'Cancel', 'woo-alidropship' ) ?>
                        </span>
                </div>
            </div>
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
				'modal-popup-content',
				'modal-popup-content-remove-attribute'
			) ) ) ?>">
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-header' ) ) ?>">
                    <h2><?php esc_html_e( 'Please select default value to fulfill orders after this attribute is removed', 'woo-alidropship' ) ?></h2>
                    <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-close' ) ) ?>"> </span>
                </div>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-content-body' ) ) ?>">
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
						'modal-popup-content-body-row',
						'modal-popup-select-attribute'
					) ) ) ?>">

                    </div>
                </div>
            </div>
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
				'modal-popup-content',
				'modal-popup-content-set-categories'
			) ) ) ?>">
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-header' ) ) ?>">
                    <h2><?php esc_html_e( 'Bulk set product categories', 'woo-alidropship' ) ?></h2>
                    <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-close' ) ) ?>"> </span>
                </div>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-content-body' ) ) ?>">
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
						'modal-popup-content-body-row',
						'modal-popup-set-categories'
					) ) ) ?>">
                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-set-categories-select-wrap' ) ) ?>">
							<?php echo str_replace( array(
								'vi_wad_product[{ali_product_id}][categories][]',
								'vi-wad-import-data-categories',
								'vi-ui dropdown search'
							), array(
								esc_attr( 'vi_wad_bulk_set_categories' ),
								VI_WOO_ALIDROPSHIP_DATA::set( esc_attr( 'modal-popup-set-categories-select' ) ),
								'vi-ui dropdown fluid search'
							), $categories_options ); ?>
                            <span class="vi-ui black button mini <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-set-categories-clear' ) ) ?>"><?php esc_html_e( 'Clear selected', 'woo-alidropship' ) ?></span>
                        </div>
                    </div>
                </div>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-content-footer' ) ) ?>">
                    <span class="button button-primary <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-categories-button-add' ) ) ?>"
                          title="<?php esc_attr_e( 'Add selected and keep existing categories', 'woo-alidropship' ) ?>"><?php esc_html_e( 'Add', 'woo-alidropship' ) ?></span>
                    <span class="button button-primary <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-categories-button-set' ) ) ?>"
                          title="<?php esc_attr_e( 'Remove existing categories and add selected', 'woo-alidropship' ) ?>"><?php esc_html_e( 'Set', 'woo-alidropship' ) ?></span>
                    <span class="button <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-categories-button-cancel' ) ) ?>"><?php esc_html_e( 'Cancel', 'woo-alidropship' ) ?></span>
                </div>
            </div>
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
				'modal-popup-content',
				'modal-popup-content-set-tags'
			) ) ) ?>">
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-header' ) ) ?>">
                    <h2><?php esc_html_e( 'Bulk set product tags', 'woo-alidropship' ) ?></h2>
                    <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-close' ) ) ?>"></span>
                </div>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-content-body' ) ) ?>">
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
						'modal-popup-content-body-row',
						'modal-popup-set-tags'
					) ) ) ?>">
                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-set-tags-select-wrap' ) ) ?>">
                            <select name="<?php echo esc_attr( 'vi_wad_bulk_set_tags' ) ?>"
                                    class="vi-ui dropdown fluid search <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-set-tags-select' ) ) ?>"
                                    multiple="multiple">
								<?php echo $tags_options; //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped  ?>
                            </select>
                            <span class="vi-ui black button mini <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-set-tags-clear' ) ) ?>"><?php esc_html_e( 'Clear selected', 'woo-alidropship' ) ?></span>
                        </div>
                    </div>
                </div>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'modal-popup-content-footer' ) ) ?>">
                    <span class="button button-primary <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-tags-button-add' ) ) ?>"
                          title="<?php esc_attr_e( 'Add selected and keep existing tags', 'woo-alidropship' ) ?>"><?php esc_html_e( 'Add', 'woo-alidropship' ) ?></span>
                    <span class="button button-primary <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-tags-button-set' ) ) ?>"
                          title="<?php esc_attr_e( 'Remove existing tags and add selected', 'woo-alidropship' ) ?>"><?php esc_html_e( 'Set', 'woo-alidropship' ) ?></span>
                    <span class="button <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'set-tags-button-cancel' ) ) ?>"><?php esc_html_e( 'Cancel', 'woo-alidropship' ) ?></span>
                </div>
            </div>
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array( 'saving-overlay', 'hidden' ) ) ) ?>"></div>
        </div>
		<?php
