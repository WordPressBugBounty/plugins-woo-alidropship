<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$vi_wad_upgrade_url = 'https://villatheme.com/extensions/aliexpress-dropshipping-and-fulfillment-for-woocommerce/';

$vi_wad_scope_rows = array(
	array(
		'label' => __( 'Provider', 'woo-alidropship' ),
		'desc'  => '',
	),
	array(
		'label' => __( 'API key', 'woo-alidropship' ),
		'desc'  => __( 'Stored encrypted, never exported. A blank field keeps the saved key. Custom AI keys are optional.', 'woo-alidropship' ),
	),
	array(
		'label' => __( 'Model', 'woo-alidropship' ),
		'desc'  => '',
	),
);

$vi_wad_sections = array(
	array(
		'title'  => __( '1. Providers & Connection', 'woo-alidropship' ),
		'groups' => array(
			array(
				'title' => __( 'Text AI', 'woo-alidropship' ),
				'desc'  => __( 'Translates and rewrites titles, descriptions, attributes and specifications.', 'woo-alidropship' ),
				'rows'  => $vi_wad_scope_rows,
			),
			array(
				'title' => __( 'Image AI', 'woo-alidropship' ),
				'desc'  => __( 'Removes promotional text or translates text inside product images.', 'woo-alidropship' ),
				'rows'  => array_merge(
					array_slice( $vi_wad_scope_rows, 0, 1 ),
					array(
						array(
							'label' => __( 'Use same API key as Text AI', 'woo-alidropship' ),
							'desc'  => '',
						),
					),
					array_slice( $vi_wad_scope_rows, 1 )
				),
			),
		),
	),
	array(
		'title'  => __( '2. Language & Brand Tone', 'woo-alidropship' ),
		'groups' => array(
			array(
				'title' => '',
				'desc'  => '',
				'rows'  => array(
					array(
						'label' => __( 'Source language', 'woo-alidropship' ),
						'desc'  => '',
					),
					array(
						'label' => __( 'Target language', 'woo-alidropship' ),
						'desc'  => __( 'Defaults to the site language.', 'woo-alidropship' ),
					),
					array(
						'label' => __( 'Writing tone', 'woo-alidropship' ),
						'desc'  => '',
					),
					array(
						'label' => __( 'Glossary', 'woo-alidropship' ),
						'desc'  => __( 'One term or rule per line. Terms without "=>" are kept untranslated.', 'woo-alidropship' ),
					),
					array(
						'label' => __( 'Additional instructions', 'woo-alidropship' ),
						'desc'  => '',
					),
				),
			),
		),
	),
	array(
		'title'  => __( '3. Auto-Apply on Import List Creation', 'woo-alidropship' ),
		'groups' => array(
			array(
				'title' => '',
				'desc'  => '',
				'rows'  => array(
					array(
						'label' => __( 'Auto-apply', 'woo-alidropship' ),
						'desc'  => __( 'Queue AI jobs in the background when products are added to the Import List', 'woo-alidropship' ),
					),
					array(
						'label' => __( 'Trigger sources', 'woo-alidropship' ),
						'desc'  => '',
					),
					array(
						'label' => __( 'Product title', 'woo-alidropship' ),
						'desc'  => '',
					),
					array(
						'label' => __( 'Product description', 'woo-alidropship' ),
						'desc'  => '',
					),
					array(
						'label' => __( 'Translate attributes and variation values', 'woo-alidropship' ),
						'desc'  => '',
					),
					array(
						'label' => __( 'Translate product specifications', 'woo-alidropship' ),
						'desc'  => '',
					),
					array(
						'label' => __( 'Product images', 'woo-alidropship' ),
						'desc'  => __( 'Translating text in images uses the target language above.', 'woo-alidropship' ),
					),
					array(
						'label' => __( 'Max images per product', 'woo-alidropship' ),
						'desc'  => __( 'Between 1 and 30. Each unique image is processed once.', 'woo-alidropship' ),
					),
				),
			),
		),
	),
	array(
		'title'  => __( '4. Cost Controls & Logging', 'woo-alidropship' ),
		'groups' => array(
			array(
				'title' => '',
				'desc'  => '',
				'rows'  => array(
					array(
						'label' => __( 'Daily request cap', 'woo-alidropship' ),
						'desc'  => __( 'Counts real HTTP requests made by Auto-Apply only. 0 means unlimited. Manual actions in the Import List are never limited.', 'woo-alidropship' ),
					),
					array(
						'label' => __( 'Skip drafts already processed by AI', 'woo-alidropship' ),
						'desc'  => '',
					),
					array(
						'label' => __( 'Log all AI activity', 'woo-alidropship' ),
						'desc'  => __( 'When off, only errors are written to the "AI Processing" logs. API keys are always redacted.', 'woo-alidropship' ),
					),
				),
			),
		),
	),
);
?>
<div class="vi-wad-ai-settings">
	<?php
	foreach ( $vi_wad_sections as $vi_wad_section ) {
		?>
        <h3 class="vi-wad-ai-section-title"><?php echo esc_html( $vi_wad_section['title'] ); ?></h3>
		<?php
		foreach ( $vi_wad_section['groups'] as $vi_wad_group ) {
			if ( '' !== $vi_wad_group['title'] ) {
				?>
                <h4 class="vi-wad-ai-subtitle"><?php echo esc_html( $vi_wad_group['title'] ); ?></h4>
				<?php
			}
			if ( '' !== $vi_wad_group['desc'] ) {
				?>
                <p class="vi-wad-ai-section-desc"><?php echo esc_html( $vi_wad_group['desc'] ); ?></p>
				<?php
			}
			?>
            <table class="form-table">
                <tbody>
				<?php
				foreach ( $vi_wad_group['rows'] as $vi_wad_row ) {
					?>
                    <tr>
                        <th>
                            <label><?php echo esc_html( $vi_wad_row['label'] ); ?></label>
                        </th>
                        <td>
                            <a class="vi-ui button" target="_blank" rel="noopener noreferrer"
                               href="<?php echo esc_url( $vi_wad_upgrade_url ); ?>"><?php esc_html_e( 'Upgrade This Feature', 'woo-alidropship' ); ?></a>
							<?php
							if ( '' !== $vi_wad_row['desc'] ) {
								?>
                                <p><?php echo esc_html( $vi_wad_row['desc'] ); ?></p>
								<?php
							}
							?>
                        </td>
                    </tr>
					<?php
				}
				?>
                </tbody>
            </table>
			<?php
		}
	}
	?>
</div>
