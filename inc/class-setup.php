<?php
namespace BanaAra;

class Setup {
	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'supports' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ) );
	}

	
}