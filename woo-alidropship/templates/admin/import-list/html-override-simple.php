<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
        <tr class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-order-container' ) ) ?>"
            data-replace_item_id="<?php echo esc_attr( $woo_product_id ) ?>">
            <td class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-from-td' ) ) ?>">
                <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-from' ) ) ?>">
					<?php
					if ( $woo_product->get_image_id() ) {
						$image_src = wp_get_attachment_thumb_url( $woo_product->get_image_id() );
					} elseif ( $woo_product->get_image_id() ) {
						$image_src = wp_get_attachment_thumb_url( $woo_product->get_image_id() );
					} else {
						$image_src = wc_placeholder_img_src();
					}
					if ( $image_src ) {
						?>
                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-from-image' ) ) ?>">
                            <img src="<?php echo esc_url( $image_src ) ?>" width="30px"
                                 height="30px">
                        </div>
						<?php
					}
					?>
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-from-title' ) ) ?>">
						<?php
						echo esc_html( $woo_product->get_title() );
						?>
                    </div>
                </div>
            </td>
            <td class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-unfulfilled-items-count' ) ) ?>">
				<?php
				echo wp_kses( $found_item, VI_WOO_ALIDROPSHIP_DATA::allow_html() );
				?>
            </td>
            <td class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-with-attributes' ) ) ?>">
				<?php
				if ( $is_simple ) {
					echo wp_kses(VI_WOO_ALIDROPSHIP_Admin_Import_List::get_override_simple_select_html( $variations[0] ),VI_WOO_ALIDROPSHIP_DATA::allow_html());
				} else {
					echo wp_kses(VI_WOO_ALIDROPSHIP_Admin_Import_List::get_override_variable_select_html( $variations ),VI_WOO_ALIDROPSHIP_DATA::allow_html());
				}
				?>
            </td>
        </tr>
		<?php
