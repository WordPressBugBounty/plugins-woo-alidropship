<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
                    <div class="vi-ui yellow message">
                        <?php esc_html_e( 'Please note that this feature applies only to products imported through the extension.', 'woo-alidropship' ); ?>
                    </div>
                    <table class="form-table">
                        <tbody>
                        <?php
                        $fields = [
                                'product_import_review'     => [
                                        'title' => esc_html__( 'Import review', 'woo-alidropship'),
                                        'desc'  => [
                                                __( ' Turn on this option to enable importing product reviews','woo-alidropship' ),
                                        ],
                                ],
                                'product_review_limit'      => [
                                        'title' => esc_html__( 'Number of reviews imported','woo-alidropship'),
                                ],
                                'product_review_rating'     => [
                                        'title'    => esc_html__( 'Reviews rating', 'woo-alidropship' ),
                                        'desc'     => [
                                                __( 'The type of imported review', 'woo-alidropship' ),
                                        ],
                                ],
                                'product_review_skip_empty' => [
                                        'title' => esc_html__( 'Skip if empty', 'woo-alidropship' ),
                                        'desc'  => [
                                                __( 'Don’t import reviews that have empty content', 'woo-alidropship' ),
                                        ],
                                ],
                                'product_review_status'     => [
                                        'title'   => esc_html__( 'Review status','woo-alidropship' ),
                                        'desc'    => [
                                                __( 'The status is set for the imported review','woo-alidropship'),
                                        ],
                                ],
                                'product_review_verified'   => [
                                        'title' => esc_html__( 'Set review verified', 'woo-alidropship' ),
                                        'desc'  => [
                                                __( 'Mark imported reviews as Verified owner', 'woo-alidropship' ),
                                        ],
                                ],
                        ];
                        foreach ( $fields as $field ) {
                            ?>
                            <tr>
                                <th>
                                    <label><?php echo wp_kses_post($field['title']??'') ?></label>
                                </th>
                                <td>
                                    <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                    <?php
                                    if (!empty($field['desc'])){
                                        if (is_array($field['desc'])) {
                                            foreach ($field['desc'] as $desc) {
                                                echo wp_kses_post(sprintf('<p class="description">%s</p>',$desc));
                                            }
                                        }else{
                                            echo wp_kses_post(sprintf('<p class="description">%s</p>', $field['desc']));
                                        }
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>
                    </table>
