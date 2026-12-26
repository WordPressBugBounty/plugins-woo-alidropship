<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $settings ?? VI_WOO_ALIDROPSHIP_DATA::get_instance();
global $wpdb;
?>
                    <table class="form-table">
                        <tbody>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'enable', true ) ?>">
									<?php esc_html_e( 'Enable', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <div class="vi-ui toggle checkbox">
                                    <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'enable', true ) ?>"
                                           type="checkbox" <?php checked( $settings->get_params( 'enable' ), 1 ) ?>
                                           tabindex="0" class="hidden" value="1"
                                           name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'enable' ) ?>"/>
                                    <label><?php esc_html_e( 'You need to enable this to let WooCommerce AliExpress Dropshipping Extension connect to your store', 'woo-alidropship' ) ?></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'use_api', true ) ?>">
									<?php esc_html_e( 'Use API', 'woo-alidropship' ) ?>
                                </label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label> <?php esc_html_e( 'Chrome extension', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <p>
                                    <a href="https://downloads.villatheme.com/?download=alidropship-extension"
                                       target="_blank">
										<?php esc_html_e( 'Add WooCommerce AliExpress Dropshipping Extension', 'woo-alidropship' ); ?>
                                    </a>
                                </p>
                                <p class="vi-wad-connect-extension-desc vi-wad-hidden"><?php esc_html_e( 'To let the chrome extension connect with this store, please click the "Connect the Extension" button below.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <div class="vi-ui styled fluid accordion">
                                    <div class="title active">
                                        <i class="dropdown icon"> </i>
										<?php esc_html_e( 'Install and connect the chrome extension', 'woo-alidropship' ) ?>
                                    </div>
                                    <div class="content active" style="text-align: center">
                                        <iframe width="560" height="315"
                                                src="https://www.youtube-nocookie.com/embed/eO_C_b4ZQmo"
                                                title="YouTube video player" frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                    <div class="title">
                                        <i class="dropdown icon"> </i>
										<?php esc_html_e( 'How to use this plugin?', 'woo-alidropship' ) ?>
                                    </div>
                                    <div class="content" style="text-align: center">
                                        <iframe width="560" height="315"
                                                src="https://www.youtube-nocookie.com/embed/eCt8sJVsBXk" frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Number of items per page', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'If you increase the "Number of items per page" using in the Screen options on each page above too high and the page can not be fully loaded, you can use this option to decrease the value accordingly.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label><?php esc_html_e( 'Show menu count', 'woo-alidropship' ) ?></label>
                            </th>
                            <td>
                                <a class="vi-ui button" target="_blank" href="https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ) ?></a>
                                <p><?php esc_html_e( 'Select elements that you want to show menu count for.', 'woo-alidropship' ) ?></p>
                            </td>
                        </tr>
						<?php
						if ( ! get_option( 'ald_deleted_old_posts_data' ) ) {
							?>
                            <tr id="ald-migrate-table">
                                <th>
                                    <label><?php esc_html_e( 'Use new table for Ali product', 'woo-alidropship' ) ?></label>
                                </th>
                                <td>
									<?php
									$migrate_process = VI_WOO_ALIDROPSHIP_Admin_Migrate_New_Table::migrate_process();
									if ( ! get_option( 'ald_migrated_to_new_table' ) ) {
										if ( ! $migrate_process->is_queue_empty() || $migrate_process->is_process_running() ) {
											$count_ali_post_type = array_sum( (array) wp_count_posts( 'vi_wad_draft_product' ) );
											if ( $count_ali_post_type ) {
												$migrated = $wpdb->get_var( "select count(*) from {$wpdb->ald_posts}" );// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
												$remain   = $count_ali_post_type - $migrated;
												if ( $remain ) {
													printf( "<div class='vi-ui message red '><b>%s %s</b></div>",
														esc_html( $remain ),
														esc_html__( 'items remaining in the migration process. New Ali products cannot be added while the process is ongoing.', 'woo-alidropship' ) );
												}
											}
										} else {
											?>
                                            <button type="button" class="vi-ui button ald-migrate-to-new-table blue">
												<?php esc_html_e( 'Migrate & use new table', 'woo-alidropship' ); ?>
                                            </button>
											<?php
										}
									} else {
										?>
                                        <div class="vi-ui toggle checkbox">
                                            <input id="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'ald_table', true ) ?>"
                                                   type="checkbox" <?php checked( $settings->get_params( 'ald_table' ), 1 ) ?>
                                                   tabindex="0" class="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'ald_table', true ) ?>"
                                                   value="1"
                                                   name="<?php VI_WOO_ALIDROPSHIP_Admin_Settings::set_params( 'ald_table' ) ?>"/>
                                            <label><?php esc_html_e( 'Change to use data from new table', 'woo-alidropship' ) ?></label>
                                            <br>
                                        </div>
										<?php
										if ( ! $migrate_process->is_queue_empty() || $migrate_process->is_process_running() ) {
											printf( "<div class='vi-ui message red '><b>%s</b></div>",
												esc_html__( 'Deleting old data in background', 'woo-alidropship' ) );
										} else {
											$count_ali_post_type = array_sum( (array) wp_count_posts( 'vi_wad_draft_product' ) );
											if ( $count_ali_post_type || ! get_option( 'ald_deleted_old_posts_data' ) ) {
												?>
                                                <div>
                                                    <button type="button" class="vi-ui button ald-migrate-remove-old-data red">
														<?php esc_html_e( 'Remove old data in posts table', 'woo-alidropship' ); ?>
                                                    </button>
                                                    <p><?php esc_html_e( 'Note: You should backup data before doing this action', 'woo-alidropship' ) ?></p>
                                                </div>
												<?php
											}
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
