<?php
/**
 * Plugin Name: Daan - SEO Shortcodes
 * Description: Add shortcode support to popular SEO plugins' meta description and title fields.
 * Version: 1.0.0
 * Author: Daan from Daan.dev
 * Author URI: https://daan.dev
 * GitHub Plugin URI: Dan0sz/seo-shortcodes
 * Primary Branch: master
 * License: MIT
 */

require_once __DIR__ . '/vendor/autoload.php';

$daan_seo_shortcodes = new \Daan\SEOShortcodes\Plugin();
