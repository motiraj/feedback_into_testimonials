<?php
/**
 * Plugin Name: Feedback into Testimonials
 * Plugin URI:  https://mytools.com
 * Description: A simple WordPress plugin that input user feedback and displays as testimonials.
 * Version:     1.0.0
 * Author:      Moti Raj Gautam
 * Author URI:  https://mytools.com
 * License:     GPL-2.0+
 * Text Domain: tms_tools
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
    // require_once(dirname(__FILE__) . '/functions.php');
    // require_once(dirname(__FILE__) . '/testimonials.php');
function tms_tools_assets() {
    wp_enqueue_style('my-plugin-style', plugin_dir_url(__FILE__). 'css/style.css');
    wp_enqueue_script('my-plugin-script', plugin_dir_url(__FILE__) . 'js/script.js', array('jquery'), '1.0.0', true);
}
add_action('admin_enqueue_scripts', 'tms_tools_assets');
add_action('wp_enqueue_scripts','tms_tools_assets');
}
add_action('admin_menu', 'tms_add_admin_menu');
add_action('admin_init', 'tms_settings_init');

// Step 1: Add menu page
function tms_add_admin_menu() {
    add_menu_page('Testimonials', 'Testimonials Settings', 'manage_options', 'testimonials-settings', 'tms_settings_page');
}

// Step 2: Render settings page
function tms_settings_page() {
    ?>
    <div class="wrap">
        <h1>Testimonials Settings Page</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('tms_settings_group');
            do_settings_sections('custom-settings');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

// Step 3: Register settings
function tms_settings_init() {
    register_setting('tms_settings_group', 'tms_settings');

    add_settings_section('tms_section', 'Testimonials Settings', null, 'custom-settings');

    add_settings_field('name', 'Name', 'tms_name_render', 'custom-settings', 'tms_section');
    add_settings_field('email', 'Email', 'tms_email_render', 'custom-settings', 'tms_section');
    add_settings_field('age', 'Age Group', 'tms_age_render', 'custom-settings', 'tms_section');
    add_settings_field('interests', 'Interests', 'tms_interests_render', 'custom-settings', 'tms_section');
}

// Textbox
function tms_name_render() {
    $options = get_option('tms_settings');
    ?>
    <input type="text" name="tms_settings[name]" value="<?php echo esc_attr($options['name'] ?? ''); ?>">
    <?php
}

// Email
function tms_email_render() {
    $options = get_option('tms_settings');
    ?>
    <input type="email" name="tms_settings[email]" value="<?php echo esc_attr($options['email'] ?? ''); ?>">
    <?php
}

// Dropdown
function tms_age_render() {
    $options = get_option('tms_settings');
    $age = $options['age'] ?? '';
    ?>
    <select name="tms_settings[age]">
        <option value="under_18" <?php selected($age, 'under_18'); ?>>Under 18</option>
        <option value="18_24" <?php selected($age, '18_24'); ?>>18–24</option>
        <option value="25_34" <?php selected($age, '25_34'); ?>>25–34</option>
        <option value="35_44" <?php selected($age, '35_44'); ?>>35–44</option>
        <option value="45_plus" <?php selected($age, '45_plus'); ?>>45+</option>
    </select>
    <?php
}

// Checkboxes
function tms_interests_render() {
    $options = get_option('tms_settings');
    $interests = $options['interests'] ?? [];
    $all_interests = ['Music', 'Sports', 'Books', 'Travel'];
    foreach ($all_interests as $interest) {
        $checked = in_array($interest, $interests) ? 'checked' : '';
        echo "<label><input type='checkbox' name='tms_settings[interests][]' value='$interest' $checked> $interest</label><br>";
    }
}
function  check_testimonials(){

    echo "hello world";
}
add_shortcode('test_data', 'check_testimonials');
?>