<?php
/**
 * Asset CPT Diagnostics
 * Add this to your single-asset.php temporarily at the top after get_header()
 * to debug what's happening
 * 
 * Usage: Add immediately after get_header(); in single-asset.php
 * Then view in browser and check the output
 */

// Uncomment to enable diagnostics
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

echo '<!-- ASSET DIAGNOSTICS START -->';
echo '<div style="background: #f0f0f0; border: 2px solid #333; padding: 20px; margin: 20px; font-family: monospace; font-size: 12px;">';
echo '<h3 style="color: #333; margin: 0 0 15px 0;">🔍 Asset CPT Diagnostics</h3>';

// Check if we're on the right template
echo '<p><strong>Template:</strong> ' . basename(__FILE__) . '</p>';

// Check post type
global $post;
if ($post) {
    echo '<p><strong>Post Type:</strong> ' . get_post_type() . '</p>';
    echo '<p><strong>Post ID:</strong> ' . get_the_ID() . '</p>';
    echo '<p><strong>Post Title:</strong> ' . get_the_title() . '</p>';
    echo '<p><strong>Post Status:</strong> ' . get_post_status() . '</p>';
} else {
    echo '<p style="color: red;"><strong>ERROR:</strong> No post object found!</p>';
}

// Check if ACF is active
if (function_exists('get_field')) {
    echo '<p style="color: green;">✅ ACF is active</p>';
    
    // Check ACF fields
    $test_fields = array('asset_id', 'asset_type', 'asset_status', 'asset_version', 'short_overview');
    echo '<p><strong>ACF Fields:</strong></p><ul style="margin: 5px 0; padding-left: 20px;">';
    foreach ($test_fields as $field) {
        $value = get_field($field);
        $status = $value ? '✅' : '❌';
        $display = $value ? esc_html(substr($value, 0, 50)) : '(empty)';
        echo '<li>' . $status . ' ' . $field . ': ' . $display . '</li>';
    }
    echo '</ul>';
} else {
    echo '<p style="color: red;">❌ ACF is NOT active or get_field() function missing!</p>';
}

// Check RCP
if (function_exists('rcp_get_customer_by_user_id')) {
    echo '<p style="color: green;">✅ RCP is active</p>';
} else {
    echo '<p style="color: orange;">⚠️ RCP is NOT active</p>';
}

// Check user login status
if (is_user_logged_in()) {
    echo '<p style="color: green;">✅ User is logged in (ID: ' . get_current_user_id() . ')</p>';
    
    // Check access functions
    if (function_exists('user_has_licensed_access')) {
        $licensed = user_has_licensed_access() ? 'YES' : 'NO';
        echo '<p><strong>Licensed Access:</strong> ' . $licensed . '</p>';
    }
    
    if (function_exists('user_has_pending_access')) {
        $pending = user_has_pending_access() ? 'YES' : 'NO';
        echo '<p><strong>Pending Access:</strong> ' . $pending . '</p>';
    }
} else {
    echo '<p>ℹ️ User is NOT logged in</p>';
}

// Check helper functions
$helper_functions = array('user_has_licensed_access', 'user_has_pending_access', 'get_asset_status_badge', 'get_asset_type_badge');
echo '<p><strong>Helper Functions:</strong></p><ul style="margin: 5px 0; padding-left: 20px;">';
foreach ($helper_functions as $func) {
    $exists = function_exists($func) ? '✅' : '❌';
    echo '<li>' . $exists . ' ' . $func . '()</li>';
}
echo '</ul>';

// Check template hierarchy
echo '<p><strong>Template Hierarchy:</strong></p>';
echo '<ul style="margin: 5px 0; padding-left: 20px;">';
echo '<li>single-asset.php: ' . (file_exists(get_template_directory() . '/single-asset.php') ? '✅ EXISTS' : '❌ MISSING') . '</li>';
echo '<li>archive-asset.php: ' . (file_exists(get_template_directory() . '/archive-asset.php') ? '✅ EXISTS' : '❌ MISSING') . '</li>';
echo '</ul>';

// Check permalinks
echo '<p><strong>Permalink:</strong> ' . get_permalink() . '</p>';
echo '<p><strong>Archive Link:</strong> ' . get_post_type_archive_link('asset') . '</p>';

// Check theme
echo '<p><strong>Active Theme:</strong> ' . wp_get_theme()->get('Name') . '</p>';

echo '<p style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ccc; color: #666;"><em>Remove this diagnostic code once issues are resolved.</em></p>';
echo '</div>';
echo '<!-- ASSET DIAGNOSTICS END -->';
