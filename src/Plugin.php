<?php
/**
 * @package Daan\SEOShortcodes
 * @author  Daan van den Bergh
 * @url https://daan.dev
 * @license MIT
 */

namespace Daan\SEOShortcodes;

class Plugin {
	/**
	 * Build class.
	 */
	public function __construct() {
		$this->init();
	}

	/**
	 * Action & Filter hooks.
	 *
	 * @return void
	 */
	private function init() {
		// Rankmath
		add_filter( 'rank_math/frontend/title', [ $this, 'add_shortcode_support' ] );
		add_filter( 'rank_math/frontend/description', [ $this, 'add_shortcode_support' ] );

		// The SEO Framework
		add_filter( 'the_seo_framework_title_from_custom_field', [ $this, 'add_shortcode_support' ] );
		add_filter( 'the_seo_framework_title_from_generation', [ $this, 'add_shortcode_support' ] );
		add_filter( 'the_seo_framework_custom_field_description', [ $this, 'add_shortcode_support' ] );
		add_filter( 'the_seo_framework_generated_description', [ $this, 'add_shortcode_support' ] );

		// Yoast
		add_filter( 'wpseo_title', [ $this, 'add_shortcode_support' ] );
	}

	/**
	 * Adds shortcode support to Yoast SEO
	 *
	 * @param mixed $content
	 *
	 * @return string
	 */
	public function add_shortcode_support( $content ) {
		$content = do_shortcode( $content );

		return $content;
	}
}
