<?php

/**
 * Template Name: Front Page Template - GREEN IP Platform
 * Clean, institutional homepage for licensed access to industrial IP
 *
 * @package TailwindWP
 */

get_header();

// Get RCP URLs
global $rcp_options;
$registration_url = function_exists('rcp_get_registration_page_url') ? rcp_get_registration_page_url() : wp_registration_url();
$login_url = function_exists('rcp_get_login_url') ? rcp_get_login_url() : wp_login_url();
$account_url = !empty($rcp_options['account_page']) ? get_permalink($rcp_options['account_page']) : home_url('/account/');
$is_logged_in = is_user_logged_in();
$has_licensed_access = function_exists('user_has_licensed_access') ? user_has_licensed_access() : false;
$has_pending_access = function_exists('user_has_pending_access') ? user_has_pending_access() : false;

// Query for assets to display
$assets_query = new WP_Query(array(
    'post_type' => 'asset',
    'posts_per_page' => 3,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
));

// Get a featured asset (most recent)
$featured_asset_query = new WP_Query(array(
    'post_type' => 'asset',
    'posts_per_page' => 1,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
));
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-charcoal-900 mb-6 leading-tight tracking-tight">
                    Licensed Access to Verified<br>GREEN Industrial Property
                </h1>

                <p class="text-lg md:text-xl text-charcoal-600 mb-12 leading-relaxed max-w-3xl mx-auto">
                    Secure, compliant distribution of industrial methods and documentation designed to support climate-positive infrastructure and commercial use.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="<?php echo esc_url(get_post_type_archive_link('asset')); ?>" class="btn-institutional-primary">
                        View Available Assets
                    </a>
                    <?php if (!$is_logged_in) : ?>
                        <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-secondary">
                            Request Access
                        </a>
                    <?php else : ?>
                        <a href="#how-it-works" class="btn-institutional-secondary">
                            How Licensing Works
                        </a>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Featured Image instead of geometric visual -->
            <div class="mt-16 max-w-5xl mx-auto">
                <div class="aspect-[21/9] border border-charcoal-200 relative overflow-hidden">
                    <?php
                    if (has_post_thumbnail()) :
                        the_post_thumbnail('full', [
                            'class' => 'w-full h-full object-cover'
                        ]);
                    else : ?>
                        <div class="w-full h-full bg-gradient-to-br from-charcoal-100 via-white to-green-accent-50"></div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

    <!-- Trust / Authority Strip -->
    <section class="trust-strip">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">

                <div class="trust-item">
                    <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="trust-label">Structured Licensing</span>
                </div>

                <div class="trust-item">
                    <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span class="trust-label">Enterprise Access Control</span>
                </div>

                <div class="trust-item">
                    <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="trust-label">Compliance-Focused</span>
                </div>

                <div class="trust-item">
                    <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    <span class="trust-label">Secure Digital Delivery</span>
                </div>

            </div>
        </div>
    </section>



    <!-- What Is Being Offered -->
    <section id="assets" class="section-padding bg-background">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">What Is Being Offered</h2>
                <div class="geometric-divider max-w-xs mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="asset-card">
                    <h3 class="asset-card-title">Industrial Documentation</h3>
                    <p class="asset-card-description">
                        Access controlled technical and legal documentation. Reviewed for compliance and prepared for licensed distribution.
                    </p>
                </div>



<div class="bg-neutral-primary-soft block max-w-sm p-6 border border-default rounded-base shadow-xs">
    <svg class="w-7 h-7 mb-3 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21v-9m3-4H7.5a2.5 2.5 0 1 1 0-5c1.5 0 2.875 1.25 3.875 2.5M14 21v-9m-9 0h14v8a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-8ZM4 8h16a1 1 0 0 1 1 1v3H3V9a1 1 0 0 1 1-1Zm12.155-5c-3 0-5.5 5-5.5 5h5.5a2.5 2.5 0 0 0 0-5Z"/></svg>
    <a href="#">
        <h5 class="mb-2 text-2xl font-semibold tracking-tight text-heading">Need a help in Claim?</h5>
    </a>
    <p class="mb-3 text-body">Go to this step by step guideline process on how to certify for your weekly benefits:</p>
    <a href="#" class="inline-flex font-medium items-center text-fg-brand hover:underline">
        See our guideline
        <svg class="w-4 h-4 ms-2 rtl:rotate-[270deg]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 14v4.833A1.166 1.166 0 0 1 16.833 20H5.167A1.167 1.167 0 0 1 4 18.833V7.167A1.166 1.166 0 0 1 5.167 6h4.618m4.447-2H20v5.768m-7.889 2.121 7.778-7.778"/></svg>
    </a>
</div>


                <div class="asset-card">
                    <h3 class="asset-card-title">Usage & Distribution Rights</h3>
                    <p class="asset-card-description">
                        Acquire licensed rights for commercial or research use. Structured agreements define scope, territory, and duration.
                    </p>
                </div>

                <div class="asset-card">
                    <h3 class="asset-card-title">Verification & Audit Trail</h3>
                    <p class="asset-card-description">
                        Access linked to identity and transaction records. Full traceability for governance and regulatory requirements.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Who This Platform Is For (BB Focus) -->
    <section id="who-is-it-for" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">Who This Platform Is For</h2>
                <div class="geometric-divider max-w-xs mx-auto"></div>
            </div>

            <div class="max-w-4xl mx-auto">
                
                <div class="bb-role-card">
                    <div class="flex items-start gap-6">
                        <div class="flex-shrink-0 w-16 h-16 bg-charcoal-100 border border-charcoal-300 flex items-center justify-center">
                            <svg class="w-8 h-8 text-charcoal-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-charcoal-900 mb-3">BB (Broker / Bookmaker) Roles</h3>
                            <p class="text-base text-charcoal-600 leading-relaxed mb-4">
                                This platform targets subjects who promote GREEN industrial projects and patents within defined territories as part of ecological transition initiatives. BB roles function as licensed intermediaries between rights holders and end-use entities.
                            </p>
                            <p class="text-base text-charcoal-600 leading-relaxed">
                                Access to GREEN documentation and rights is restricted to verified BB accounts. Authorization is managed through preliminary review, territory validation, and order activation processes.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">How It Works</h2>
                <div class="geometric-divider max-w-xs mx-auto"></div>
            </div>

            <div class="max-w-3xl mx-auto">

                <div class="step-indicator">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Review Available Assets</h3>
                        <p>Browse licensed GREEN industrial properties. Filter by category, access type, and compliance requirements.</p>
                    </div>
                </div>

                <div class="step-indicator">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Request or Purchase Access</h3>
                        <p>Secure checkout and identity-linked access. Enterprise agreements available for organizational deployment.</p>
                    </div>
                </div>

                <div class="step-indicator">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Access Restricted Documentation</h3>
                        <p>View materials based on granted permissions. Download, reference, or distribute according to license terms.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Featured Asset -->
    <section class="section-padding bg-background">
        <div class="max-w-5xl mx-auto px-6 lg:px-8">

            <?php if ($featured_asset_query->have_posts()) :
                while ($featured_asset_query->have_posts()) : $featured_asset_query->the_post();
                    // Get ACF fields
                    $asset_id = get_field('asset_id');
                    $asset_type = get_field('asset_type');
                    $asset_status = get_field('asset_status');
                    $short_overview = get_field('short_overview');
            ?>

                    <div class="featured-asset">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                            <div class="flex-1">
                                <div class="mb-4 flex items-center gap-3">
                                    <span class="asset-badge">Featured Asset</span>
                                    <?php if ($asset_type) :
                                        echo get_asset_type_badge($asset_type);
                                    endif; ?>
                                </div>

                                <h3 class="text-2xl font-bold text-charcoal-900 mb-3">
                                    <?php the_title(); ?>
                                </h3>

                                <?php if ($short_overview) : ?>
                                    <p class="text-base text-charcoal-600 mb-6 leading-relaxed">
                                        <?php echo esc_html(wp_trim_words($short_overview, 25, '...')); ?>
                                    </p>
                                <?php endif; ?>

                                <div class="space-y-2 text-sm text-charcoal-600 mb-6">
                                    <?php if ($asset_id) : ?>
                                        <div class="flex gap-3">
                                            <span class="font-medium text-charcoal-700">Asset ID:</span>
                                            <span><?php echo esc_html($asset_id); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex gap-3">
                                        <span class="font-medium text-charcoal-700">Access Type:</span>
                                        <span>Licensed Digital Access</span>
                                    </div>
                                    <?php if ($asset_status) : ?>
                                        <div class="flex gap-3">
                                            <span class="font-medium text-charcoal-700">Status:</span>
                                            <span><?php echo esc_html($asset_status); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($asset_type) : ?>
                                        <div class="flex gap-3">
                                            <span class="font-medium text-charcoal-700">Category:</span>
                                            <span><?php echo esc_html($asset_type); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="flex flex-col gap-3">
                                <?php if (!$is_logged_in) : ?>
                                    <a href="<?php echo esc_url($login_url); ?>" class="btn-institutional-primary whitespace-nowrap">
                                        Log In to View
                                    </a>
                                    <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-secondary whitespace-nowrap">
                                        Request Access
                                    </a>
                                <?php elseif ($has_licensed_access) : ?>
                                    <a href="<?php echo esc_url(get_permalink()); ?>" class="btn-institutional-primary whitespace-nowrap">
                                        View Full Details
                                    </a>
                                    <a href="<?php echo esc_url(get_post_type_archive_link('asset')); ?>" class="btn-institutional-secondary whitespace-nowrap">
                                        Browse All Assets
                                    </a>
                                <?php elseif ($has_pending_access) : ?>
                                    <a href="<?php echo esc_url(get_permalink()); ?>" class="btn-institutional-primary whitespace-nowrap">
                                        View Overview
                                    </a>
                                    <a href="<?php echo esc_url($account_url); ?>" class="btn-institutional-secondary whitespace-nowrap">
                                        Purchase License
                                    </a>
                                <?php else : ?>
                                    <a href="<?php echo esc_url(get_permalink()); ?>" class="btn-institutional-primary whitespace-nowrap">
                                        View Overview
                                    </a>
                                    <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-secondary whitespace-nowrap">
                                        Get Licensed Access
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>

                <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>

                <!-- Fallback if no assets exist -->
                <div class="text-center py-16">
                    <svg class="mx-auto w-16 h-16 text-charcoal-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-charcoal-900 mb-2">Assets Coming Soon</h3>
                    <p class="text-charcoal-600 mb-6">Licensed industrial property will be available here once published.</p>
                    <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-primary">
                        Register for Updates
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </section>

    <!-- Compliance & Control Section -->
    <section id="access" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">Compliance & Control</h2>
                <div class="geometric-divider max-w-xs mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

                <!-- Left: Copy -->
                <div>
                    <h3 class="text-xl font-semibold text-charcoal-900 mb-4">
                        Built for Governance and Auditability
                    </h3>
                    <div class="space-y-4 text-charcoal-600 leading-relaxed">
                        <p>
                            Every access point is logged, verified, and linked to authenticated identity records. Organizations can track usage, enforce permissions, and maintain full compliance with internal and regulatory requirements.
                        </p>
                        <p>
                            Role-based access control ensures that sensitive documentation reaches only authorized users. License terms are enforced at the system level, not through manual processes.
                        </p>
                        <p>
                            Audit trails provide timestamped records of all access events, modifications, and distribution activities. Export reports for legal review or compliance verification.
                        </p>
                    </div>
                </div>

                <!-- Right: UI Mock (Dashboard Style) -->
                <div>
                    <div class="compliance-ui">
                        <div class="compliance-row">
                            <span class="compliance-label">User Role</span>
                            <span class="compliance-value">Enterprise Admin</span>
                        </div>
                        <div class="compliance-row">
                            <span class="compliance-label">Access Level</span>
                            <span class="compliance-value">Full Documentation</span>
                        </div>
                        <div class="compliance-row">
                            <span class="compliance-label">Active Licenses</span>
                            <span class="compliance-value">3 / 5 Allocated</span>
                        </div>
                        <div class="compliance-row">
                            <span class="compliance-label">Last Audit</span>
                            <span class="compliance-value">2026-01-02 14:32 UTC</span>
                        </div>
                        <div class="compliance-row">
                            <span class="compliance-label">Compliance Status</span>
                            <span class="compliance-value text-green-accent-700">Verified</span>
                        </div>
                    </div>

                    <div class="mt-6 text-xs text-charcoal-500 space-y-1">
                        <p>→ All access events recorded with cryptographic proof</p>
                        <p>→ Identity verification required before document access</p>
                        <p>→ Automatic license expiration and renewal tracking</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section id="request-access" class="section-padding bg-background">
        <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">

            <?php if (!$is_logged_in) : ?>
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-6">
                    Begin with Verified Access
                </h2>

                <p class="text-lg text-charcoal-600 mb-10 max-w-2xl mx-auto">
                    Create an account to review available assets and select a membership level that meets your organization's requirements.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-primary text-lg px-8 py-4">
                        Request Access
                    </a>
                    <a href="<?php echo esc_url($login_url); ?>" class="btn-institutional-secondary text-lg px-8 py-4">
                        Log In
                    </a>
                </div>

            <?php elseif ($has_licensed_access) : ?>
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-6">
                    Access Your Licensed Assets
                </h2>

                <p class="text-lg text-charcoal-600 mb-10 max-w-2xl mx-auto">
                    You have full licensed access to all restricted documentation and downloadable resources.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="<?php echo esc_url(get_post_type_archive_link('asset')); ?>" class="btn-institutional-primary text-lg px-8 py-4">
                        Browse All Assets
                    </a>
                    <a href="<?php echo esc_url($account_url); ?>" class="btn-institutional-secondary text-lg px-8 py-4">
                        My Account
                    </a>
                </div>

            <?php elseif ($has_pending_access) : ?>
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-6">
                    Activate Your License
                </h2>

                <p class="text-lg text-charcoal-600 mb-10 max-w-2xl mx-auto">
                    Your access is pending. Upgrade to BB-Licensed membership to unlock full documentation and downloads.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="<?php echo esc_url($account_url); ?>" class="btn-institutional-primary text-lg px-8 py-4">
                        Purchase License
                    </a>
                    <a href="<?php echo esc_url(get_post_type_archive_link('asset')); ?>" class="btn-institutional-secondary text-lg px-8 py-4">
                        View Available Assets
                    </a>
                </div>

            <?php else : ?>
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-6">
                    Select a Membership Level
                </h2>

                <p class="text-lg text-charcoal-600 mb-10 max-w-2xl mx-auto">
                    Choose a membership level to access restricted documentation and licensed industrial property.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-primary text-lg px-8 py-4">
                        View Membership Options
                    </a>
                    <a href="<?php echo esc_url(get_post_type_archive_link('asset')); ?>" class="btn-institutional-secondary text-lg px-8 py-4">
                        Browse Assets
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php
get_footer();
