<?php
namespace BanaAra;

class Setup {
	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'supports' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ) );
	}

	public function supports() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo' );
		// navigation bar
		register_nav_menus( array(
			'primary' => __( 'منوی اصلی', 'bana-ara' ),
			'footer' => __( 'منوی فوتر', 'bana-ara' ),
		) );
	}
	public function assets() {
		wp_enqueue_style(
			'bana-ara-main-style',
			get_template_directory_uri() . '/assets/css/main-style.css',
			array(),
			wp_get_theme()->get( 'Version' )
		);
		wp_enqueue_script(
			'bana-ara-main-script',
			get_template_directory_uri() . '/assets/js/main-script.js',
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
}