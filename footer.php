<?php
/**
 * Minimal institutional footer for GREEN IP Platform
 *
 * @package TailwindWP
 */
?>

    <footer id="colophon" class="site-footer mt-auto border-t border-charcoal-200 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
            
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                
                <div class="site-info text-sm text-charcoal-600">
                    <p>
                        &copy; <?php echo date('Y'); ?> 
                        <?php 
                        $site_name = get_bloginfo('name');
                        echo esc_html($site_name ? $site_name : 'GREEN IP Platform'); 
                        ?>
                    </p>
                </div>

                <nav class="footer-navigation" aria-label="<?php esc_attr_e('Footer Navigation', 'tailwind-wp'); ?>">
                    <?php
                    if (has_nav_menu('footer')) :
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'flex flex-wrap gap-6 text-sm',
                            'container'      => false,
                            'depth'          => 1,
                            'fallback_cb'    => false,
                            'walker'         => new Tailwind_Footer_Nav_Walker(),
                        ));
                    endif;
                    ?>
                </nav>

            </div>
        </div>
    </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
