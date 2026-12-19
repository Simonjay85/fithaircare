<?php
defined('ABSPATH') || exit;
get_header();
?>
<main id="main-content" class="fit-main fit-dna-main">
<?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
</main>
<?php get_footer();
