<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings         = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
$shipping_company = isset( $shipping_info['company'] ) ? $shipping_info['company'] : '';
?>
        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'shipping-info' ) ) ?>"
             data-product_index="<?php echo esc_attr( $key ) ?>"
             data-product_type="<?php echo esc_attr( $product_type ) ?>"
             data-product_id="<?php echo esc_attr( $product_id ) ?>">
			<?php
			if ( !empty( $shipping_info['freight'] ) ) {
				?>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'shipping-info-company-wrap' ) ) ?>">
                    <select name="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'shipping-info-company', true ) ) ?>"
                            class="vi-ui dropdown fluid <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'shipping-info-company' ) ) ?>">
						<?php
						foreach ( $shipping_info['freight'] as $freight ) {
							$selected = '';
							$freight_company = $freight['company'] ??'';
							if (!$freight_company){
								continue;
							}
							if ($shipping_company === $freight_company) {
								$selected = 'selected';
								$found    = true;
							}
							$delivery_time   = VI_WOO_ALIDROPSHIP_Admin_Import_List::process_delivery_time(  $freight['delivery_time']  ?? ''  );
							$shipping_amount = $freight['shipping_cost'] ?? VI_WOO_ALIDROPSHIP_DATA::get_freight_amount( $freight );
							$company         = !empty( $freight['company_name'] ) ? $freight['company_name'] : $freight_company;
							?>
                            <option value="<?php echo esc_attr( $freight_company ) ?>" <?php echo esc_attr( $selected ) ?>><?php echo esc_html( "\${$shipping_amount}-{$company}({$delivery_time})" ) ?></option>
							<?php
						}
						?>
                    </select>
                </div>
				<?php
			} elseif ( $product_type === 'simple' ) {
				?>
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'shipping-info-company-wrap' ) ) ?>"><?php esc_html_e( 'Not available', 'woo-alidropship' ) ?></div>
				<?php
			}
			?>
        </div>
		<?php
