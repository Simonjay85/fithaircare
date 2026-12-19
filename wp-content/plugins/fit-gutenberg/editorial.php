<?php
/** Editable layout with shared FIT site navigation, no commerce changes. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content" class="fit-main fit-container fit-gutenberg-page">
<?php while ( have_posts() ) : the_post(); ?>
    <article <?php post_class(); ?>>
        <?php if ( ! preg_match( '/<h1(?:[\s>])/i', get_post_field( 'post_content', get_the_ID(), 'raw' ) ) ) : ?>
            <header class="fit-page-heading"><h1><?php the_title(); ?></h1></header>
        <?php endif; ?>
        <?php the_content(); ?>
        <?php wp_link_pages(); ?>
    </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
