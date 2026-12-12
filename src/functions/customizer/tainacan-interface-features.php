<?php
/**
 * Switches of the features this theme adds.
 *
 * @package tainacan-interface
 */

/**
 * Registers the switches, each on top of the section of its feature.
 *
 * @param WP_Customize_Manager $wp_customize The Customizer object.
 */
function tainacan_interface_customize_register( $wp_customize ) {
	$switches = array(
		'tainacan_interface_item_drawer' => array(
			'drawer',
			__( 'Item preview drawer on the lists', 'tainacan-interface' ),
			__( 'A click on an item of a list opens a side panel with its image, description and metadata, with previous and next. Ctrl+click still opens the item page.', 'tainacan-interface' ),
		),
	);

	foreach ( $switches as $id => $texts ) {
		$wp_customize->add_setting(
			$id,
			array(
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'default'           => true,
				'transport'         => 'refresh',
				'sanitize_callback' => 'tainacan_callback_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'type'        => 'checkbox',
				'settings'    => $id,
				'section'     => 'tainacan_interface_opt_' . $texts[0],
				'label'       => $texts[1],
				'description' => $texts[2],
				'priority'    => 1,
			)
		);
	}
}
add_action( 'customize_register', 'tainacan_interface_customize_register', 12 );
