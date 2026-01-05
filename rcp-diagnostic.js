/**
 * RCP Registration Form Diagnostic Script
 * Add this temporarily to debug RCP form issues
 * 
 * Usage: Enqueue this script on registration pages to see what's happening
 */

(function() {
    'use strict';
    
    console.log('🔍 RCP Diagnostic Script Loaded');
    
    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        
        console.group('🔧 RCP Form Diagnostics');
        
        // Check if jQuery is loaded
        if (typeof jQuery !== 'undefined') {
            console.log('✅ jQuery loaded (version: ' + jQuery.fn.jquery + ')');
        } else {
            console.error('❌ jQuery is NOT loaded - RCP requires jQuery!');
        }
        
        // Check if RCP registration form exists
        const rcpForm = document.getElementById('rcp_registration_form');
        if (rcpForm) {
            console.log('✅ RCP registration form found');
        } else {
            console.warn('⚠️ RCP registration form NOT found');
        }
        
        // Check for membership level radio buttons
        const levelInputs = document.querySelectorAll('.rcp_level');
        console.log(`📋 Membership level inputs found: ${levelInputs.length}`);
        
        if (levelInputs.length > 0) {
            // Add click listeners to test
            levelInputs.forEach((input, index) => {
                input.addEventListener('change', function() {
                    console.log(`🔘 Membership level changed to: ${this.value}`);
                    console.log('Triggering rcp_level_change event...');
                });
            });
        }
        
        // Check if rcp_script_options is loaded
        if (typeof rcp_script_options !== 'undefined') {
            console.log('✅ rcp_script_options loaded');
            console.log('AJAX URL:', rcp_script_options.ajaxurl);
        } else {
            console.error('❌ rcp_script_options is NOT loaded - RCP scripts may not work!');
        }
        
        // Check for payment gateway elements
        const gatewayFields = document.querySelector('.rcp_gateway_fields');
        if (gatewayFields) {
            console.log('✅ Gateway fields container found');
        } else {
            console.warn('⚠️ Gateway fields container NOT found');
        }
        
        // Check for discount button
        const discountBtn = document.getElementById('rcp_apply_discount');
        if (discountBtn) {
            console.log('✅ Discount button found');
            
            // Test click handler
            discountBtn.addEventListener('click', function() {
                console.log('🎫 Discount button clicked');
            });
        }
        
        // Listen for RCP custom events
        if (typeof jQuery !== 'undefined') {
            jQuery('body').on('rcp_level_change', function(event, data) {
                console.log('✅ rcp_level_change event fired:', data);
            });
            
            jQuery('body').on('rcp_gateway_change', function(event, data) {
                console.log('✅ rcp_gateway_change event fired:', data);
            });
            
            jQuery('body').on('rcp_discount_change', function(event, data) {
                console.log('✅ rcp_discount_change event fired:', data);
            });
        }
        
        // Check for AJAX errors
        if (typeof jQuery !== 'undefined') {
            jQuery(document).ajaxError(function(event, jqxhr, settings, thrownError) {
                if (settings.url.indexOf('admin-ajax.php') !== -1) {
                    console.error('❌ AJAX Error:', thrownError);
                    console.error('URL:', settings.url);
                    console.error('Response:', jqxhr.responseText);
                }
            });
        }
        
        console.groupEnd();
        
        // Summary
        console.log('📊 Diagnostic Summary:');
        console.log('- Check the console above for any ❌ errors');
        console.log('- Try clicking membership levels and discount button');
        console.log('- Watch for event messages when interacting with the form');
        console.log('- If you see "jQuery is NOT loaded" - that\'s the main issue');
        
    });
    
})();
