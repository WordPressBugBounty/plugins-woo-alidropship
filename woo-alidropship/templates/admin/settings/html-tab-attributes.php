<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
                    <div class="vi-ui message positive">
						<?php esc_attr_e( 'This feature is to automatically replace original attribute term with respective value in the Import list. This does not apply to products whose attributes were edited.', 'woo-alidropship' ) ?>
                    </div>
                    <div class="vi-ui labeled left input fluid">
                        <label class="vi-ui label green"><?php esc_attr_e( 'Search term', 'woo-alidropship' ) ?></label>
                        <input type="text" class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'product-attribute-search' ) ) ?>"
                               placeholder="<?php esc_attr_e( 'Enter attribute term to search', 'woo-alidropship' ) ?>">
                    </div>
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-mapping-table-container' ) ) ?>">
                        <table class="vi-ui table celled <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-mapping-table' ) ) ?>">
                            <thead>
                            <tr>
                                <th><?php esc_html_e( 'Attribute slug', 'woo-alidropship' ) ?></th>
                                <th><?php esc_html_e( 'Original attribute term(case-insensitive)', 'woo-alidropship' ) ?></th>
                                <th><?php esc_html_e( 'Replacement', 'woo-alidropship' ) ?></th>
                            </tr>
                            </thead>
                            <tbody class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-mapping' ) ) ?>">
                            <tr>
                                <td colspan="3">
                                    <a class="vi-ui button" target="_blank"
                                       href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array(
						'overlay',
					) ) ) ?>">
                        <div class="vi-ui indicating progress standard active <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'attributes-mapping-progress' ) ) ?>">
                            <div class="label"></div>
                            <div class="bar">
                                <div class="progress"></div>
                            </div>
                        </div>
                    </div>
