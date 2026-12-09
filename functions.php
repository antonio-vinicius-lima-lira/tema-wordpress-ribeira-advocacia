<?php
/**
 * Ribeira Advocacia: configuração do tema.
 *
 * @package ribeira-advocacia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carrega o CSS extra do tema no site e no editor.
 */
function ribeira_advocacia_setup() {
	add_theme_support( 'wp-block-styles' );
	add_editor_style( 'assets/tema.css' );
}
add_action( 'after_setup_theme', 'ribeira_advocacia_setup' );

function ribeira_advocacia_estilos() {
	wp_enqueue_style(
		'ribeira-advocacia',
		get_theme_file_uri( 'assets/tema.css' ),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'ribeira_advocacia_estilos' );

/**
 * Registra a categoria de padrões do tema.
 */
function ribeira_advocacia_categoria_padroes() {
	register_block_pattern_category(
		'ribeira-advocacia',
		array( 'label' => __( 'Ribeira Advocacia', 'ribeira-advocacia' ) )
	);
}
add_action( 'init', 'ribeira_advocacia_categoria_padroes' );
