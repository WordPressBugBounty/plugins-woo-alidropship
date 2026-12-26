<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
            <tr class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-order-container' ) ) ?>"
                data-replace_item_id="<?php echo esc_attr( $woo_product_child ) ?>">
                <td class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-from-td' ) ) ?>">
                    <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-from' ) ) ?>">
						<?php
						if ( $woo_product_child_obj ) {
							if ( $woo_product_child_obj->get_image_id() ) {
								$image_src = wp_get_attachment_thumb_url( $woo_product_child_obj->get_image_id() );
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

						}
						?>
                        <div class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-from-title' ) ) ?>">
							<?php
							echo esc_html( $current );
							?>
                        </div>
                    </div>
                </td>
                <td><?php echo esc_html( $item_count ); ?></td>
                <td class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'override-with-attributes' ) ) ?>">
					<?php
					if ( $is_simple ) {
						echo VI_WOO_ALIDROPSHIP_Admin_Import_List::get_override_simple_select_html( $variations[0] );//phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						echo VI_WOO_ALIDROPSHIP_Admin_Import_List::get_override_variable_select_html( $variations, $current );//phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
                </td>
            </tr>
			<?php
