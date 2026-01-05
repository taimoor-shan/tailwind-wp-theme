<?php
/**
 * The template for displaying all pages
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
                
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="mb-8 overflow-hidden rounded-lg">
                            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto')); ?>
                        </div>
                    <?php endif; ?>

                    <header class="entry-header mb-6">
                        <?php the_title('<h1 class="text-4xl font-bold text-slate-900 mb-4">', '</h1>'); ?>
                    </header>

                    <div class="entry-content prose prose-slate prose-lg max-w-none">
                        <?php the_content(); ?>
                    </div>

                </article>

                <?php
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
