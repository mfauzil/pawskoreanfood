<?php
/**
 * Plugin Name: Paws KoreanFood Helper
 * Plugin URI: https://example.com
 * Description: Plugin sederhana untuk menambahkan shortcode dan footer otomatis untuk theme Paw's Korean Food.
 * Version: 1.0
 * Author: Fauzil Mahfuz
 * Author URI: https://example.com
 * License: GPL2
 */

if (!defined('ABSPATH')) exit; // jangan akses langsung

// Load CSS plugin
function pawskoreanfood_helper_enqueue_styles() {
    wp_enqueue_style(
        'pawskoreanfood-helper-style',
        plugin_dir_url(__FILE__) . 'assets/css/style.css',
        array(),
        '1.0',
        'all'
    );
}
add_action('wp_enqueue_scripts', 'pawskoreanfood_helper_enqueue_styles');

// Shortcode untuk tagline
function pawskoreanfood_tagline_shortcode() {
    return '<div class="pawskoreanfood-tagline">
                🥢 Selamat Datang di Paw\'s Korean Food – Nikmati Cita Rasa Korea Asli! 🥢
            </div>';
}
add_shortcode('pawskoreanfood_tagline', 'pawskoreanfood_tagline_shortcode');

// Footer copyright
function pawskoreanfood_footer_message() {
    echo '<p class="pawskoreanfood-footer">
            &copy; ' . date('Y') . ' Paw\'s Korean Food. All Rights Reserved.
          </p>';
}
add_action('wp_footer', 'pawskoreanfood_footer_message');
