<?php
/**
 * Template for displaying Asset archive (All Assets page)
 * 
 * @package TailwindWP
 */

get_header();

// Get RCP URLs
global $rcp_options;
$registration_url = function_exists('rcp_get_registration_page_url') ? rcp_get_registration_page_url() : wp_registration_url();
$login_url = function_exists('rcp_get_login_url') ? rcp_get_login_url() : wp_login_url();
$is_logged_in = is_user_logged_in();
?>

<main id="primary" class="site-main">
    
    <!-- Page Header -->
    <section class="bg-white border-b border-charcoal-200 py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl font-bold text-charcoal-900 mb-4 tracking-tight">
                    Industrial Assets
                </h1>
                <p class="text-lg text-charcoal-600 leading-relaxed">
                    Licensed access to GREEN industrial intellectual property. Each asset represents verified documentation, methods, or frameworks available under controlled distribution.
                </p>
            </div>
        </div>
    </section>

    <?php if (!$is_logged_in) : ?>
        <!-- Not Logged In Notice -->
        <section class="bg-amber-50 border-b border-amber-200 py-8">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex items-start gap-4">
                    <svg class="w-6 h-6 text-amber-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-base font-semibold text-amber-900 mb-2">Access Required</h3>
                        <p class="text-sm text-amber-800 mb-4">
                            Full asset details are available to authorized members only. Please log in or request access to view documentation.
                        </p>
                        <div class="flex gap-3">
                            <a href="<?php echo esc_url($login_url); ?>" class="inline-flex items-center px-4 py-2 text-sm font-medium text-amber-900 bg-white border border-amber-300 hover:bg-amber-50 transition-colors">
                                Log In
                            </a>
                            <a href="<?php echo esc_url($registration_url); ?>" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-green-accent-700 hover:bg-green-accent-800 transition-colors">
                                Request Access
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Assets Grid -->
    <section class="bg-charcoal-50 py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <?php if (have_posts()) : ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <?php while (have_posts()) : the_post(); 
                        // Get ACF fields
                        $asset_id = get_field('asset_id');
                        $asset_type = get_field('asset_type');
                        $asset_status = get_field('asset_status');
                        $asset_version = get_field('asset_version');
                        $short_overview = get_field('short_overview');
                    ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white border border-charcoal-200 hover:border-green-accent-600 transition-all flex flex-col'); ?>>
                        
                        <!-- Asset Header -->
                        <div class="p-6 border-b border-charcoal-100">
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <h2 class="text-xl font-semibold text-charcoal-900 leading-tight">
                                    <a href="<?php the_permalink(); ?>" class="hover:text-green-accent-700 transition-colors">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                            </div>
                            
                            <!-- Badges -->
                            <div class="flex flex-wrap gap-2 mb-3">
                                <?php if ($asset_type) : 
                                    echo get_asset_type_badge($asset_type);
                                endif; ?>
                                <?php if ($asset_status) : 
                                    echo get_asset_status_badge($asset_status);
                                endif; ?>
                            </div>
                            
                            <!-- Metadata -->
                            <?php if ($asset_id || $asset_version) : ?>
                                <div class="text-xs text-charcoal-500 space-y-1">
                                    <?php if ($asset_id) : ?>
                                        <div><span class="font-medium">ID:</span> <?php echo esc_html($asset_id); ?></div>
                                    <?php endif; ?>
                                    <?php if ($asset_version) : ?>
                                        <div><span class="font-medium">Version:</span> <?php echo esc_html($asset_version); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Asset Content -->
                        <div class="p-6 flex-grow">
                            <?php if ($short_overview) : ?>
                                <p class="text-sm text-charcoal-600 leading-relaxed line-clamp-4">
                                    <?php echo esc_html($short_overview); ?>
                                </p>
                            <?php else : ?>
                                <?php the_excerpt(); ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Asset Footer -->
                        <div class="p-6 pt-0">
                            <a href="<?php the_permalink(); ?>" class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-medium text-charcoal-900 bg-white border border-charcoal-300 hover:bg-charcoal-50 hover:border-green-accent-600 transition-all">
                                View Asset
                                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                        
                    </article>
                    
                    <?php endwhile; ?>
                    
                </div>
                
                <!-- Pagination -->
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('&larr; Previous', 'tailwind-wp'),
                    'next_text' => __('Next &rarr;', 'tailwind-wp'),
                    'class'     => 'mt-12',
                ));
                ?>
                
            <?php else : ?>
                
                <!-- No Assets Found -->
                <div class="text-center py-16">
                    <svg class="mx-auto w-16 h-16 text-charcoal-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h2 class="text-2xl font-semibold text-charcoal-900 mb-2">No Assets Available</h2>
                    <p class="text-charcoal-600">Assets will appear here once they are published.</p>
                </div>
                
            <?php endif; ?>
            
        </div>
    </section>

</main>

<?php
get_footer();
