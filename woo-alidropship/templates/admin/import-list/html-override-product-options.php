<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
			'override-product-options-container',
			'hidden'
		) ) ) ?>">
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-overlay' ) ) ?>"></div>
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-options-content' ) ) ?>">
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-options-content-header' ) ) ?>">
                    <h2>
                        <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-text-override' ) ) ?>"><?php esc_html_e( 'Override: ', 'woo-alidropship' ) ?></span><span
                                class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-text-reimport' ) ) ?>"><?php esc_html_e( 'Reimport: ', 'woo-alidropship' ) ?></span><span
                                class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-text-map-existing' ) ) ?>"><?php esc_html_e( 'Import & map existing Woo product: ', 'woo-alidropship' ) ?></span><span
                                class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-title' ) ) ?>"> </span>
                    </h2>
                    <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-options-close' ) ) ?>"> </span>
                    <div class="vi-ui message warning <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-remove-warning' ) ) ?>"><?php esc_html_e( 'Overridden product and all of its data(including variations, reviews, metadata...) will be deleted. Please make sure you had backed up those kinds of data before continuing!', 'woo-alidropship' ) ?></div>
                </div>
				<?php
				if ( ! $settings->get_params( 'override_hide' ) ) {
					?>
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
						'override-product-options-content-body',
						'override-product-options-content-body-option'
					) ) ) ?>">
						<?php
						foreach ( $all_options as $option_key => $option_value ) {
							?>
                            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
								'override-product-options-content-body-row',
								"override-product-options-content-body-row-{$option_key}"
							) ) ) ?>">
                                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-options-option-wrap' ) ) ?>">
                                    <input type="checkbox"
                                           value="1" <?php checked( 1, $settings->get_params( str_replace( '-', '_', $option_key ) ) ) ?>
                                           data-order_option="<?php echo esc_attr( $option_key ) ?>"
                                           id="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-options-' . $option_key ) ) ?>"
                                           class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
										       'override-product-options-option',
										       'override-product-options-' . $option_key
									       ) ) ) ?>">
                                    <label for="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-options-' . $option_key ) ) ?>"><?php echo esc_html( $option_value ) ?></label>
                                </div>
                            </div>
							<?php
						}
						?>
                    </div>
					<?php
				}
				?>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
					'override-product-options-content-body',
					'override-product-options-content-body-override-old'
				) ) ) ?>">
                </div>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-options-content-footer' ) ) ?>">
                    <span class="vi-ui button mini positive <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
	                    'override-product-options-button-override',
                    ) ) ) ?>" data-override_product_id="">
                            <span class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-text-override' ) ) ?>"><?php esc_html_e( 'Override', 'woo-alidropship' ) ?></span><span
                                class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-text-map-existing' ) ) ?>"><?php esc_html_e( 'Import & Map', 'woo-alidropship' ) ?></span><span
                                class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-text-reimport' ) ) ?>"><?php esc_html_e( 'Reimport', 'woo-alidropship' ) ?></span>
                        </span>
                    <span class="vi-ui button mini <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
						'override-product-options-button-cancel',
					) ) ) ?>"><?php esc_html_e( 'Cancel', 'woo-alidropship' ) ?></span>
                </div>
            </div>
            <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-product-overlay' ) ) ?>"></div>
        </div>
		<?php
