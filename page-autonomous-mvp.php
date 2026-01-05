<?php
/**
 * Template Name: Autonomous MVP Landing Page v2
 * Description: Complete landing page demonstrating GREEN IP licensing, access control, and BB onboarding
 *
 * @package TailwindWP
 */

get_header();

// Get RCP page URLs
global $rcp_options;
$registration_url = function_exists('rcp_get_registration_page_url') ? rcp_get_registration_page_url() : wp_registration_url();
$login_url = function_exists('rcp_get_login_url') ? rcp_get_login_url() : wp_login_url();
$account_url = !empty($rcp_options['account_page']) ? get_permalink($rcp_options['account_page']) : home_url('/account/');
$is_logged_in = is_user_logged_in();
$is_member = $is_logged_in && function_exists('rcp_is_active') && rcp_is_active();
?>

<main id="primary" class="site-main mvp-landing">

    <!-- Hero Section -->
    <section id="hero" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-charcoal-900 mb-6 leading-tight tracking-tight">
                    Licensed Access to GREEN Industrial Property
                </h1>
                
                <p class="text-lg md:text-xl text-charcoal-600 mb-12 leading-relaxed max-w-3xl mx-auto">
                    Controlled distribution of verified industrial methods and documentation for licensed commercial deployment and territorial rights management.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <?php if ($is_member) : ?>
                        <a href="<?php echo esc_url($account_url); ?>" class="btn-institutional-primary">
                            Access Your Dashboard
                        </a>
                        <a href="#restricted-content-preview" class="btn-institutional-secondary">
                            View Restricted Content
                        </a>
                    <?php elseif ($is_logged_in) : ?>
                        <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-primary">
                            Activate Membership
                        </a>
                        <a href="#information-gathering" class="btn-institutional-secondary">
                            Learn More
                        </a>
                    <?php else : ?>
                        <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-primary">
                            Request Access
                        </a>
                        <a href="#information-gathering" class="btn-institutional-secondary">
                            Learn More
                        </a>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Abstract Industrial Visual -->
            <div class="mt-16 max-w-5xl mx-auto">
                <div class="aspect-[21/9] bg-gradient-to-br from-charcoal-100 via-white to-charcoal-50 border border-charcoal-200 relative overflow-hidden">
                    <!-- Industrial geometric pattern -->
                    <div class="absolute inset-0 opacity-15">
                        <svg class="w-full h-full" viewBox="0 0 800 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="50" y="50" width="200" height="120" stroke="currentColor" stroke-width="1.5" class="text-charcoal-600"/>
                            <rect x="280" y="150" width="180" height="140" stroke="currentColor" stroke-width="1.5" class="text-charcoal-500"/>
                            <rect x="500" y="80" width="220" height="160" stroke="currentColor" stroke-width="1.5" class="text-charcoal-600"/>
                            <line x1="250" y1="110" x2="280" y2="220" stroke="currentColor" stroke-width="1" class="text-charcoal-400"/>
                            <line x1="460" y1="220" x2="500" y2="160" stroke="currentColor" stroke-width="1" class="text-charcoal-400"/>
                            <circle cx="150" cy="110" r="4" fill="currentColor" class="text-charcoal-700"/>
                            <circle cx="380" cy="220" r="4" fill="currentColor" class="text-charcoal-700"/>
                            <circle cx="610" cy="160" r="4" fill="currentColor" class="text-charcoal-700"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Trust Strip -->
    <section id="trust-strip" class="trust-strip">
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
                    <span class="trust-label">Controlled Access</span>
                </div>

                <div class="trust-item">
                    <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="trust-label">Territorial Distribution</span>
                </div>

                <div class="trust-item">
                    <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="trust-label">Audit-Oriented</span>
                </div>

            </div>
        </div>
    </section>

    <!-- What Is Being Offered -->
    <section id="what-is-offered" class="section-padding bg-background">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">What Is Being Offered</h2>
                <div class="geometric-divider max-w-xs mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="asset-card">
                    <h3 class="asset-card-title">Industrial Documentation</h3>
                    <p class="asset-card-description">
                        Restricted technical and legal materials prepared for licensed distribution. Documentation reviewed for compliance and enterprise deployment.
                    </p>
                </div>

                <div class="asset-card">
                    <h3 class="asset-card-title">Usage & Distribution Rights</h3>
                    <p class="asset-card-description">
                        Licensed access with defined territorial and usage parameters. Rights structure enables commercial deployment without asset ownership.
                    </p>
                </div>

                <div class="asset-card">
                    <h3 class="asset-card-title">Identity-Linked Access</h3>
                    <p class="asset-card-description">
                        Permissions tied to verified user accounts. Full transaction traceability for governance, compliance, and audit requirements.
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
    <section id="how-it-works" class="section-padding bg-background">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">How It Works</h2>
                <div class="geometric-divider max-w-xs mx-auto"></div>
            </div>

            <div class="max-w-3xl mx-auto">
                
                <div class="step-indicator">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Review Available GREEN Assets</h3>
                        <p>Browse licensed industrial properties. Filter by category, territory, and compliance requirements. Preview asset specifications and documentation scope.</p>
                    </div>
                </div>

                <div class="step-indicator">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Request or Activate Licensed Access</h3>
                        <p>Complete preliminary access request. Await authorization confirmation. Activate licensed access through secure transaction and identity verification.</p>
                    </div>
                </div>

                <div class="step-indicator">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Access Restricted Documentation and Materials</h3>
                        <p>View technical and legal materials based on granted permissions. Download, reference, or redistribute according to license terms and territorial scope.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Information Gathering (RCP Registration/Login Integration) -->
    <section id="information-gathering" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <?php if ($is_member) : ?>
                <!-- Already a Member -->
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">Welcome Back</h2>
                    <div class="geometric-divider max-w-xs mx-auto"></div>
                    <p class="text-base text-charcoal-600 mt-6 max-w-2xl mx-auto">
                        You have an active membership. Access your dashboard to manage your GREEN IP rights and documentation.
                    </p>
                </div>

                <div class="max-w-2xl mx-auto text-center">
                    <a href="<?php echo esc_url($account_url); ?>" class="btn-institutional-primary">
                        Go to Your Dashboard
                    </a>
                </div>

            <?php elseif ($is_logged_in) : ?>
                <!-- Logged In, Not a Member -->
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">Activate Your Access</h2>
                    <div class="geometric-divider max-w-xs mx-auto"></div>
                    <p class="text-base text-charcoal-600 mt-6 max-w-2xl mx-auto">
                        Select a membership level to activate licensed access to GREEN industrial property and documentation.
                    </p>
                </div>

                <div class="max-w-4xl mx-auto">
                    <!-- RCP Registration Form (for logged-in users selecting membership) -->
                    <?php 
                    if (function_exists('rcp_registration_form_fields')) {
                        echo rcp_registration_form_fields();
                    } else {
                        echo '<p class="text-center">Registration form is not available. Please contact support.</p>';
                    }
                    ?>
                </div>

            <?php else : ?>
                <!-- Not Logged In -->
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">Request Preliminary Access</h2>
                    <div class="geometric-divider max-w-xs mx-auto"></div>
                    <p class="text-base text-charcoal-600 mt-6 max-w-2xl mx-auto">
                        Create an account and select a membership level to begin the access authorization process.
                    </p>
                </div>

                <div class="max-w-4xl mx-auto">
                    <!-- RCP Registration Form (full registration) -->
                    <?php 
                    if (function_exists('rcp_registration_form_fields')) {
                        echo rcp_registration_form_fields();
                    } else {
                        echo '<p class="text-center">Registration form is not available. Please contact support.</p>';
                    }
                    ?>
                    
                    <!-- Login Link -->
                    <div class="mt-8 text-center">
                        <p class="text-sm text-charcoal-600">
                            Already have an account? 
                            <a href="<?php echo esc_url($login_url); ?>" class="text-green-accent-700 hover:text-green-accent-800 font-medium">
                                Log in here
                            </a>
                        </p>
                    </div>
                </div>

            <?php endif; ?>
        </div>
    </section>

    <!-- Restricted Content Preview -->
    <section id="restricted-content-preview" class="section-padding bg-charcoal-900 text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <div class="max-w-3xl mx-auto text-center">
                
                <div class="mb-8">
                    <svg class="w-16 h-16 mx-auto text-charcoal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>

                <h2 class="text-3xl md:text-4xl font-bold mb-6">Restricted Content</h2>
                
                <?php if ($is_member) : ?>
                    <p class="text-lg text-charcoal-300 mb-8 leading-relaxed">
                        Your membership grants you access to restricted GREEN documentation and materials.
                    </p>
                    <a href="<?php echo esc_url($account_url); ?>" class="inline-flex items-center justify-center px-8 py-4 text-sm font-medium tracking-wide uppercase bg-white text-charcoal-900 border-2 border-white transition-all hover:bg-charcoal-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-charcoal-900">
                        Access Your Content
                    </a>
                <?php else : ?>
                    <p class="text-lg text-charcoal-300 mb-8 leading-relaxed">
                        Core GREEN rights and documentation are restricted. Detailed materials are accessible only after authorization and membership activation.
                    </p>
                    <a href="<?php echo esc_url($is_logged_in ? $registration_url : $login_url); ?>" class="inline-flex items-center justify-center px-8 py-4 text-sm font-medium tracking-wide uppercase bg-white text-charcoal-900 border-2 border-white transition-all hover:bg-charcoal-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-charcoal-900">
                        <?php echo $is_logged_in ? 'Activate Membership' : 'Log In or Register'; ?>
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- Dashboard Preview (System Capability) -->
    <section id="dashboard-preview" class="section-padding bg-background">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-4">System Capability Preview</h2>
                <div class="geometric-divider max-w-xs mx-auto"></div>
                <p class="text-base text-charcoal-600 mt-6 max-w-2xl mx-auto">
                    Authorized users access a dashboard interface for managing rights, viewing documentation, and monitoring license status.
                </p>
            </div>

            <div class="max-w-4xl mx-auto">
                
                <div class="dashboard-mock">
                    
                    <!-- Mock Dashboard Header -->
                    <div class="dashboard-header">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-charcoal-900">Access Dashboard</h3>
                            <span class="text-xs text-charcoal-500 uppercase tracking-wider">Illustrative Preview</span>
                        </div>
                    </div>

                    <!-- Mock User Info -->
                    <div class="dashboard-section">
                        <h4 class="dashboard-section-title">User Information</h4>
                        <div class="dashboard-row">
                            <span class="dashboard-label">User Role</span>
                            <span class="dashboard-value">BB (Broker / Bookmaker)</span>
                        </div>
                        <div class="dashboard-row">
                            <span class="dashboard-label">Territory</span>
                            <span class="dashboard-value">European Union</span>
                        </div>
                        <div class="dashboard-row">
                            <span class="dashboard-label">Access Status</span>
                            <span class="dashboard-badge dashboard-badge-active">Active</span>
                        </div>
                    </div>

                    <!-- Mock Active Rights -->
                    <div class="dashboard-section">
                        <h4 class="dashboard-section-title">Active Rights</h4>
                        <div class="dashboard-row">
                            <span class="dashboard-label">GREEN Industrial Method - Series A</span>
                            <span class="dashboard-value">Licensed</span>
                        </div>
                        <div class="dashboard-row">
                            <span class="dashboard-label">Documentation Access</span>
                            <span class="dashboard-value">Full</span>
                        </div>
                        <div class="dashboard-row">
                            <span class="dashboard-label">Distribution Rights</span>
                            <span class="dashboard-value">Territorial</span>
                        </div>
                    </div>

                    <!-- Mock Actions -->
                    <div class="dashboard-section border-t-0">
                        <div class="flex flex-wrap gap-3">
                            <button class="dashboard-btn-secondary">View Documentation</button>
                            <button class="dashboard-btn-secondary">Download Materials</button>
                            <button class="dashboard-btn-secondary">License Details</button>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section id="final-cta" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <div class="max-w-3xl mx-auto text-center">
                
                <?php if ($is_member) : ?>
                    <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-6">Manage Your Access</h2>
                    <p class="text-lg text-charcoal-600 mb-10 leading-relaxed">
                        Your GREEN IP membership is active. Access your dashboard to view documentation, manage licenses, and monitor your access status.
                    </p>
                    <a href="<?php echo esc_url($account_url); ?>" class="btn-institutional-primary">
                        Go to Dashboard
                    </a>
                <?php else : ?>
                    <h2 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-6">Begin with Verified Access</h2>
                    <p class="text-lg text-charcoal-600 mb-10 leading-relaxed">
                        Access to GREEN industrial property is managed through a structured authorization process. <?php echo $is_logged_in ? 'Select a membership level to activate your access.' : 'Create an account to begin.'; ?>
                    </p>
                    <a href="<?php echo esc_url($is_logged_in ? $registration_url : '#information-gathering'); ?>" class="btn-institutional-primary">
                        <?php echo $is_logged_in ? 'Activate Membership' : 'Request Access'; ?>
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </section>

</main>

<?php
get_footer();
