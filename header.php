<?php
/**
 * Minimal institutional header for GREEN IP Platform
 *
 * @package TailwindWP
 */

// Get RCP URLs
global $rcp_options;
$registration_url = function_exists('rcp_get_registration_page_url') ? rcp_get_registration_page_url() : wp_registration_url();
$account_url = !empty($rcp_options['account_page']) ? get_permalink($rcp_options['account_page']) : home_url('/account/');
$is_member = is_user_logged_in() && function_exists('rcp_is_active') && rcp_is_active();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-background text-foreground antialiased'); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site min-h-screen flex flex-col">
    
    <header id="masthead" class="site-header border-b border-charcoal-200 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Site Branding - Text-based minimal logo -->
                <div class="site-branding">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="text-xl font-semibold tracking-tight text-charcoal-900 hover:text-green-accent-700 transition-colors" rel="home">
                        <?php 
                        $site_name = get_bloginfo('name');
                        echo esc_html($site_name ? $site_name : 'GREEN IP'); 
                        ?>
                    </a>
                </div>

                <!-- Primary Navigation - Desktop -->
                <nav id="site-navigation" class="main-navigation hidden lg:flex items-center gap-8" aria-label="<?php esc_attr_e('Primary Navigation', 'tailwind-wp'); ?>">
                    <?php
                    if (has_nav_menu('primary')) :
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_class'     => 'flex items-center gap-8',
                            'container'      => false,
                            'fallback_cb'    => false,
                            'depth'          => 2,
                            'walker'         => new Tailwind_Nav_Walker(),
                        ));
                    endif;
                    ?>
                    
                    <?php if ($is_member) : ?>
                        <a href="<?php echo esc_url($account_url); ?>" class="btn-institutional-primary ml-4">
                            My Dashboard
                        </a>
                    <?php else : ?>
                        <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-primary ml-4">
                            Request Access
                        </a>
                    <?php endif; ?>
                </nav>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-toggle" class="lg:hidden inline-flex items-center justify-center p-2 text-charcoal-700 hover:text-charcoal-900" aria-expanded="false" aria-controls="mobile-menu">
                    <span class="sr-only"><?php _e('Open main menu', 'tailwind-wp'); ?></span>
                    <svg class="menu-closed block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="menu-open hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden lg:hidden pb-4 pt-2 border-t border-charcoal-200">
                <?php
                if (has_nav_menu('primary')) :
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'flex flex-col space-y-2',
                        'container'      => 'nav',
                        'fallback_cb'    => false,
                        'depth'          => 2,
                        'walker'         => new Tailwind_Mobile_Nav_Walker(),
                    ));
                endif;
                ?>
                <?php if ($is_member) : ?>
                    <a href="<?php echo esc_url($account_url); ?>" class="btn-institutional-primary mt-4 text-center block">
                        My Dashboard
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url($registration_url); ?>" class="btn-institutional-primary mt-4 text-center block">
                        Request Access
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>
