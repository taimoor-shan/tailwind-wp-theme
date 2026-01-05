<?php
/**
 * The main template file
 *
 * @package TailwindWP
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Content Area -->
            <div class="lg:col-span-2">
                <?php
                if (have_posts()) :
                    
                    // Page header
                    if (is_home() && !is_front_page()) : ?>
                        <header class="page-header mb-8">
                            <h1 class="text-4xl font-bold text-slate-900"><?php single_post_title(); ?></h1>
                        </header>
                    <?php endif;

                    // Posts loop
                    while (have_posts()) :
                        the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('mb-12 pb-8 border-b border-slate-200 last:border-0'); ?>>
                            
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="mb-6 overflow-hidden rounded-lg">
                                    <a href="<?php the_permalink(); ?>" class="block transition-transform hover:scale-105">
                                        <?php the_post_thumbnail('large', array('class' => 'w-full h-auto')); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <header class="entry-header mb-4">
                                <?php
                                if (is_singular()) :
                                    the_title('<h1 class="text-3xl font-bold text-slate-900 mb-2">', '</h1>');
                                else :
                                    the_title('<h2 class="text-2xl font-bold text-slate-900 mb-2"><a href="' . esc_url(get_permalink()) . '" class="hover:text-slate-600 transition-colors">', '</a></h2>');
                                endif;
                                ?>

                                <div class="flex flex-wrap items-center gap-4 text-sm text-slate-600">
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                        <?php echo esc_html(get_the_date()); ?>
                                    </time>
                                    <span>•</span>
                                    <span><?php echo esc_html(get_the_author()); ?></span>
                                    <?php if (has_category()) : ?>
                                        <span>•</span>
                                        <div class="flex gap-2">
                                            <?php the_category(', '); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </header>

                            <div class="entry-content prose prose-slate max-w-none">
                                <?php
                                if (is_singular()) :
                                    the_content();
                                else :
                                    the_excerpt();
                                endif;
                                ?>
                            </div>

                            <?php if (!is_singular()) : ?>
                                <div class="mt-4">
                                    <a href="<?php the_permalink(); ?>" class="inline-flex items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 transition-colors">
                                        <?php _e('Read More', 'tailwind-wp'); ?>
                                        <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            <?php endif; ?>

                        </article>
                        <?php
                    endwhile;

                    // Pagination
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('← Previous', 'tailwind-wp'),
                        'next_text' => __('Next →', 'tailwind-wp'),
                        'class'     => 'mt-8',
                    ));

                else :
                    ?>
                    <div class="bg-slate-50 rounded-lg border border-slate-200 p-8 text-center">
                        <h2 class="text-2xl font-bold text-slate-900 mb-4"><?php _e('Nothing Found', 'tailwind-wp'); ?></h2>
                        <p class="text-slate-600 mb-4"><?php _e('It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'tailwind-wp'); ?></p>
                        <?php get_search_form(); ?>
                    </div>
                    <?php
                endif;
                ?>
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-1">
                <?php get_sidebar(); ?>
            </aside>

        </div>
    </div>
</main>

<?php
get_footer();
