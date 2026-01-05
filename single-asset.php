<?php
/**
 * Template for displaying single Asset
 * With RCP access control for BB-Pending and BB-Licensed
 * 
 * @package TailwindWP
 */

get_header();

// Get RCP URLs
global $rcp_options;
$registration_url = function_exists('rcp_get_registration_page_url') ? rcp_get_registration_page_url() : wp_registration_url();
$login_url = function_exists('rcp_get_login_url') ? rcp_get_login_url() : wp_login_url();
$account_url = !empty($rcp_options['account_page']) ? get_permalink($rcp_options['account_page']) : home_url('/account/');

// Access control
$is_logged_in = is_user_logged_in();
$has_licensed_access = user_has_licensed_access();
$has_pending_access = user_has_pending_access();

while (have_posts()) : the_post();

    // Get ACF fields
    $asset_id = get_field('asset_id');
    $asset_type = get_field('asset_type');
    $asset_status = get_field('asset_status');
    $asset_version = get_field('asset_version');
    $short_overview = get_field('short_overview');
    
    // Restricted fields (BB-Licensed only)
    $full_description = get_field('full_description');
    
    // Get individual download files
    $download_file_1 = get_field('download_file_1');
    $download_file_2 = get_field('download_file_2');
    $download_file_3 = get_field('download_file_3');
    
    // Get individual external links
    $external_link_1_title = get_field('external_link_1_title');
    $external_link_1_url = get_field('external_link_1_url');
    $external_link_2_title = get_field('external_link_2_title');
    $external_link_2_url = get_field('external_link_2_url');
    $external_link_3_title = get_field('external_link_3_title');
    $external_link_3_url = get_field('external_link_3_url');
    
    $license_notes = get_field('license_notes');
?>

<main id="primary" class="site-main">
    
    <!-- Asset Header -->
    <section class="bg-white border-b border-charcoal-200 py-12">
        <div class="max-w-5xl mx-auto px-6 lg:px-8">
            
            <!-- Breadcrumb -->
            <nav class="mb-6 text-sm">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="text-charcoal-500 hover:text-green-accent-700">Home</a>
                <span class="mx-2 text-charcoal-400">/</span>
                <a href="<?php echo esc_url(get_post_type_archive_link('asset')); ?>" class="text-charcoal-500 hover:text-green-accent-700">Assets</a>
                <span class="mx-2 text-charcoal-400">/</span>
                <span class="text-charcoal-900"><?php the_title(); ?></span>
            </nav>
            
            <!-- Title -->
            <h1 class="text-3xl md:text-4xl font-bold text-charcoal-900 mb-6 tracking-tight">
                <?php the_title(); ?>
            </h1>
            
            <!-- Metadata Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <?php if ($asset_id) : ?>
                    <div class="bg-charcoal-50 border border-charcoal-200 p-4">
                        <div class="text-xs font-medium text-charcoal-500 mb-1 uppercase tracking-wider">Asset ID</div>
                        <div class="text-sm font-semibold text-charcoal-900"><?php echo esc_html($asset_id); ?></div>
                    </div>
                <?php endif; ?>
                
                <?php if ($asset_type) : ?>
                    <div class="bg-charcoal-50 border border-charcoal-200 p-4">
                        <div class="text-xs font-medium text-charcoal-500 mb-1 uppercase tracking-wider">Type</div>
                        <div class="text-sm font-semibold text-charcoal-900"><?php echo esc_html($asset_type); ?></div>
                    </div>
                <?php endif; ?>
                
                <?php if ($asset_status) : ?>
                    <div class="bg-charcoal-50 border border-charcoal-200 p-4">
                        <div class="text-xs font-medium text-charcoal-500 mb-1 uppercase tracking-wider">Status</div>
                        <div><?php echo get_asset_status_badge($asset_status); ?></div>
                    </div>
                <?php endif; ?>
                
                <?php if ($asset_version) : ?>
                    <div class="bg-charcoal-50 border border-charcoal-200 p-4">
                        <div class="text-xs font-medium text-charcoal-500 mb-1 uppercase tracking-wider">Version</div>
                        <div class="text-sm font-semibold text-charcoal-900"><?php echo esc_html($asset_version); ?></div>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </section>

    <!-- Overview Section (Visible to all logged-in users) -->
    <section class="bg-charcoal-50 py-12 border-b border-charcoal-200">
        <div class="max-w-5xl mx-auto px-6 lg:px-8">
            
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-charcoal-900 mb-4">Overview</h2>
                <div class="h-1 w-16 bg-green-accent-600"></div>
            </div>
            
            <?php if ($is_logged_in) : ?>
                
                <?php if ($short_overview) : ?>
                    <div class="prose prose-lg max-w-none mb-8">
                        <p class="text-base text-charcoal-700 leading-relaxed whitespace-pre-line">
                            <?php echo esc_html($short_overview); ?>
                        </p>
                    </div>
                <?php else : ?>
                    <div class="prose prose-lg max-w-none mb-8">
                        <?php the_content(); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Notice for logged-in users -->
                <div class="bg-blue-50 border-l-4 border-blue-600 p-5">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <div class="text-sm text-blue-900">
                            <p class="font-medium mb-1">Detailed documentation is available under licensed access.</p>
                            <p class="text-blue-800">Full specifications, implementation guides, and downloadable resources require BB-Licensed membership.</p>
                        </div>
                    </div>
                </div>
                
            <?php else : ?>
                
                <!-- Not Logged In Message -->
                <div class="bg-amber-50 border-l-4 border-amber-600 p-6">
                    <h3 class="text-lg font-semibold text-amber-900 mb-3">Access Required</h3>
                    <p class="text-sm text-amber-800 mb-4">
                        You must be logged in to view asset details. Create an account or log in to access overview information.
                    </p>
                    <div class="flex gap-3">
                        <a href="<?php echo esc_url($login_url); ?>" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-amber-900 bg-white border border-amber-300 hover:bg-amber-50 transition-colors">
                            Log In
                        </a>
                        <a href="<?php echo esc_url($registration_url); ?>" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-white bg-green-accent-700 hover:bg-green-accent-800 transition-colors">
                            Request Access
                        </a>
                    </div>
                </div>
                
            <?php endif; ?>
            
        </div>
    </section>

    <!-- Access Gate Section -->
    <?php if ($is_logged_in && !$has_licensed_access) : ?>
        <section class="bg-white py-12 border-b border-charcoal-200">
            <div class="max-w-5xl mx-auto px-6 lg:px-8">
                
                <?php if ($has_pending_access) : ?>
                    <!-- BB-Pending Message -->
                    <div class="bg-amber-50 border-2 border-amber-300 p-8 text-center">
                        <svg class="mx-auto w-12 h-12 text-amber-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <h3 class="text-xl font-bold text-amber-900 mb-3">License Activation Required</h3>
                        <p class="text-base text-amber-800 mb-6 max-w-2xl mx-auto">
                            Your access is under review or requires license activation. Detailed documentation, implementation files, and technical specifications are available under BB-Licensed membership.
                        </p>
                        <div class="flex justify-center gap-4">
                            <a href="<?php echo esc_url($account_url); ?>" class="inline-flex items-center px-6 py-3 text-sm font-medium tracking-wide uppercase text-white bg-green-accent-700 border-2 border-green-accent-700 hover:bg-green-accent-800 hover:border-green-accent-800 transition-all">
                                Purchase License
                            </a>
                            <a href="<?php echo esc_url(get_post_type_archive_link('asset')); ?>" class="inline-flex items-center px-6 py-3 text-sm font-medium tracking-wide uppercase text-charcoal-900 bg-white border-2 border-charcoal-300 hover:bg-charcoal-50 transition-all">
                                Browse Other Assets
                            </a>
                        </div>
                    </div>
                <?php else : ?>
                    <!-- General Logged-In, No Membership -->
                    <div class="bg-blue-50 border-2 border-blue-300 p-8 text-center">
                        <svg class="mx-auto w-12 h-12 text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <h3 class="text-xl font-bold text-blue-900 mb-3">Membership Required</h3>
                        <p class="text-base text-blue-800 mb-6 max-w-2xl mx-auto">
                            Access to full asset documentation requires an active membership. Select a membership level to view restricted content and download resources.
                        </p>
                        <a href="<?php echo esc_url($registration_url); ?>" class="inline-flex items-center px-6 py-3 text-sm font-medium tracking-wide uppercase text-white bg-green-accent-700 border-2 border-green-accent-700 hover:bg-green-accent-800 hover:border-green-accent-800 transition-all">
                            View Membership Options
                        </a>
                    </div>
                <?php endif; ?>
                
            </div>
        </section>
    <?php endif; ?>

    <!-- Restricted Content Section (BB-Licensed Only) -->
    <?php if ($has_licensed_access) : ?>
        <section class="bg-white py-12">
            <div class="max-w-5xl mx-auto px-6 lg:px-8">
                
                <!-- Licensed Access Header -->
                <div class="mb-8 pb-6 border-b-2 border-green-accent-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-900 mb-2">Licensed Content</h2>
                            <p class="text-sm text-charcoal-600">Authorized Use Only – BB-Licensed Access</p>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center px-4 py-2 text-sm font-medium bg-green-accent-50 text-green-accent-800 border-2 border-green-accent-600">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Licensed Access Active
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Full Description -->
                <?php if ($full_description) : ?>
                    <div class="mb-10">
                        <h3 class="text-xl font-semibold text-charcoal-900 mb-4 pb-2 border-b border-charcoal-200">Full Documentation</h3>
                        <div class="prose prose-lg max-w-none">
                            <?php echo wp_kses_post($full_description); ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Download Files -->
                <?php 
                // Collect all download files into an array
                $download_files = array();
                if ($download_file_1) $download_files[] = $download_file_1;
                if ($download_file_2) $download_files[] = $download_file_2;
                if ($download_file_3) $download_files[] = $download_file_3;
                
                if (!empty($download_files)) : 
                ?>
                    <div class="mb-10">
                        <h3 class="text-xl font-semibold text-charcoal-900 mb-4 pb-2 border-b border-charcoal-200">Download Resources</h3>
                        <div class="space-y-3">
                            <?php foreach ($download_files as $file_data) : 
                                $file_url = $file_data['url'];
                                $file_name = $file_data['filename'];
                                $file_size = size_format($file_data['filesize']);
                                $file_type = strtoupper(pathinfo($file_name, PATHINFO_EXTENSION));
                            ?>
                                <div class="flex items-center justify-between p-4 bg-charcoal-50 border border-charcoal-200 hover:border-green-accent-600 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div class="flex-shrink-0 w-12 h-12 bg-green-accent-100 border border-green-accent-300 flex items-center justify-center">
                                            <span class="text-xs font-bold text-green-accent-800"><?php echo esc_html($file_type); ?></span>
                                        </div>
                                        <div>
                                            <div class="font-medium text-charcoal-900"><?php echo esc_html($file_name); ?></div>
                                            <div class="text-xs text-charcoal-500"><?php echo esc_html($file_size); ?></div>
                                        </div>
                                    </div>
                                    <a href="<?php echo esc_url($file_url); ?>" download class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-green-accent-700 hover:bg-green-accent-800 transition-colors">
                                        Download
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- External Links -->
                <?php 
                // Collect all external links into an array
                $external_links = array();
                if ($external_link_1_title && $external_link_1_url) {
                    $external_links[] = array('title' => $external_link_1_title, 'url' => $external_link_1_url);
                }
                if ($external_link_2_title && $external_link_2_url) {
                    $external_links[] = array('title' => $external_link_2_title, 'url' => $external_link_2_url);
                }
                if ($external_link_3_title && $external_link_3_url) {
                    $external_links[] = array('title' => $external_link_3_title, 'url' => $external_link_3_url);
                }
                
                if (!empty($external_links)) : 
                ?>
                    <div class="mb-10">
                        <h3 class="text-xl font-semibold text-charcoal-900 mb-4 pb-2 border-b border-charcoal-200">External References</h3>
                        <div class="space-y-2">
                            <?php foreach ($external_links as $link) : ?>
                                <div class="flex items-center p-4 bg-charcoal-50 border border-charcoal-200 hover:border-green-accent-600 transition-colors">
                                    <svg class="w-5 h-5 text-charcoal-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                    <a href="<?php echo esc_url($link['url']); ?>" target="_blank" rel="noopener noreferrer" class="text-green-accent-700 hover:text-green-accent-800 font-medium">
                                        <?php echo esc_html($link['title']); ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- License Notes -->
                <?php if ($license_notes) : ?>
                    <div class="mb-10">
                        <h3 class="text-xl font-semibold text-charcoal-900 mb-4 pb-2 border-b border-charcoal-200">License Information</h3>
                        <div class="bg-blue-50 border-l-4 border-blue-600 p-5">
                            <p class="text-sm text-blue-900 whitespace-pre-line">
                                <?php echo esc_html($license_notes); ?>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
                
            </div>
        </section>
    <?php endif; ?>

    <!-- Back to Assets -->
    <section class="bg-charcoal-50 py-8 border-t border-charcoal-200">
        <div class="max-w-5xl mx-auto px-6 lg:px-8">
            <a href="<?php echo esc_url(get_post_type_archive_link('asset')); ?>" class="inline-flex items-center text-sm font-medium text-charcoal-600 hover:text-green-accent-700 transition-colors">
                <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to All Assets
            </a>
        </div>
    </section>

</main>

<?php
endwhile;
get_footer();
