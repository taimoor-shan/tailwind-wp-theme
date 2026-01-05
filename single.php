<?php
/**
 * The template for displaying all single posts
 *
 * @package TailwindWP
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            
            <?php
            while (have_posts()) :
                the_post();
                ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('mb-8'); ?>>
                    
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="mb-8 overflow-hidden rounded-lg">
                            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto')); ?>
                        </div>
                    <?php endif; ?>

                    <header class="entry-header mb-6">
                        <?php the_title('<h1 class="text-4xl font-bold text-slate-900 mb-4">', '</h1>'); ?>
                        
                        <div class="flex flex-wrap items-center gap-4 text-sm text-slate-600 pb-6 border-b border-slate-200">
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

                    <div class="entry-content prose prose-slate prose-lg max-w-none">
                        <?php the_content(); ?>
                    </div>

                    <?php if (has_tag()) : ?>
                        <footer class="entry-footer mt-8 pt-6 border-t border-slate-200">
                            <div class="flex flex-wrap gap-2">
                                <span class="text-sm font-medium text-slate-700"><?php _e('Tags:', 'tailwind-wp'); ?></span>
                                <?php
                                $tags = get_the_tags();
                                if ($tags) {
                                    foreach ($tags as $tag) {
                                        echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">' . esc_html($tag->name) . '</a>';
                                    }
                                }
                                ?>
                            </div>
                        </footer>
                    <?php endif; ?>

                </article>

                <?php
                // Post navigation
                the_post_navigation(array(
                    'prev_text' => '<span class="nav-subtitle">← ' . esc_html__('Previous:', 'tailwind-wp') . '</span> <span class="nav-title">%title</span>',
                    'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'tailwind-wp') . ' →</span> <span class="nav-title">%title</span>',
                    'class'     => 'post-navigation my-8',
                ));

                // If comments are open or we have at least one comment, load up the comment template.
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;

            endwhile; // End of the loop.
            ?>

        </div>
    </div>
</main>

<?php
get_footer();
