<?php
/**
 * Functions for Moving Landing Page
 * Handles asset loading + AJAX endpoints
 */

/* ----------------------------------------------------
   LOAD CSS + JS
---------------------------------------------------- */
function mlp_enqueue_assets() {
    $base = get_stylesheet_directory_uri() . '/moving';

    wp_enqueue_style('mlp-styles', $base . '/assets/css/styles.css', [], null);

    wp_enqueue_script('mlp-ui', $base . '/assets/js/ui-controls.js', [], null, true);
    wp_enqueue_script('mlp-form', $base . '/assets/js/form-handler.js', [], null, true);
    wp_enqueue_script('mlp-recorder', $base . '/assets/js/recorder.js', [], null, true);

    wp_localize_script('mlp-form', 'mlp_ajax', [
        'ajax_url' => admin_url('admin-ajax.php')
    ]);
}
add_action('wp_enqueue_scripts', 'mlp_enqueue_assets');


/* ----------------------------------------------------
   AJAX HANDLER FOR MANUAL FORM
---------------------------------------------------- */
function mlp_submit_manual_form() {

    $data = [
        'from_postcode' => sanitize_text_field($_POST['from_postcode'] ?? ''),
        'to_postcode'   => sanitize_text_field($_POST['to_postcode'] ?? ''),
        'property_type' => sanitize_text_field($_POST['property_type'] ?? ''),
        'floor_level'   => sanitize_text_field($_POST['floor_level'] ?? ''),
        'lift'          => sanitize_text_field($_POST['lift'] ?? ''),
        'bedrooms'      => sanitize_text_field($_POST['bedrooms'] ?? ''),
        'move_size'     => sanitize_text_field($_POST['move_size'] ?? ''),
        'move_date'     => sanitize_text_field($_POST['move_date'] ?? ''),
        'flexible'      => sanitize_text_field($_POST['flexible'] ?? ''),
        'name'          => sanitize_text_field($_POST['name'] ?? ''),
        'email'         => sanitize_email($_POST['email'] ?? ''),
        'phone'         => sanitize_text_field($_POST['phone'] ?? ''),
        'consent'       => sanitize_text_field($_POST['consent'] ?? '')
    ];

    if ($data['consent'] !== 'yes') {
        wp_send_json_error('Consent is required');
    }

    // Send email
    $to = "leads@yourcrm.com";
    $subject = "New Manual Moving Quote Lead";
    $message = print_r($data, true);

    wp_mail($to, $subject, $message);

    wp_send_json_success('Lead submitted successfully');
}
add_action('wp_ajax_mlp_submit_manual', 'mlp_submit_manual_form');
add_action('wp_ajax_nopriv_mlp_submit_manual', 'mlp_submit_manual_form');


/* ----------------------------------------------------
   ALLOW API FOLDER TO RUN PHP
---------------------------------------------------- */
function mlp_allow_api_php($rules) {
    $rules = "RewriteRule ^moving/api/(.*)$ /moving/api/$1 [L]\n" . $rules;
    return $rules;
}
add_filter('mod_rewrite_rules', 'mlp_allow_api_php');
