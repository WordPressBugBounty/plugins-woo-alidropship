<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
?>
                <form method="get">
                    <input type="hidden" name="page" value="woo-alidropship-import-list">
                    <div class="ald-wp-editor-placeholder">
						<?php
						wp_editor( '', 'ald-placeholder', array(
							'default_editor' => 'html',
							'media_buttons'  => false,
							'tinymce'        => true,
							'quicktags'      => true,
							'editor_class'   => '',
							'textarea_name'  => '',
						) ); ?>
                    </div>
					<?php
					if ( $paged == 1 && ! $vi_wad_search_id && ! $keyword ) {
						?>
                        <p class="<?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( 'download-chrome-extension' ) ) ?>">
                            <?php printf( esc_html__( 'To import AliExpress products, you have to install and activate %s', 'woo-alidropship' ), //phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment
                                '<a href="https://downloads.villatheme.com/?download=alidropship-extension" target="_blank">WooCommerce AliExpress Dropshipping Extension</a>' ) ?></p>
                        <p>
							<?php VI_WOO_ALIDROPSHIP_DATA::chrome_extension_buttons(); ?>
                            <a target="_blank" href="https://www.aliexpress.com/"
                               class="vi-ui positive button labeled icon <?php echo esc_attr( VI_WOO_ALIDROPSHIP_DATA::set( array( 'import-aliexpress-products', 'hidden' ) ) ) ?>">
                                <i class="external icon"> </i>
								<?php esc_html_e( 'Import AliExpress Products', 'woo-alidropship' ) ?>
                            </a>
                        </p>
						<?php
					}
					?>
                </form>
