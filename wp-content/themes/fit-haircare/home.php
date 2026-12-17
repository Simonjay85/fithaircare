<?php
/** Posts page. */

get_header();
global $wp_query;
?>
<main id="main-content" class="fit-main fj-list">
    <?php if ( have_posts() ) :
        get_template_part('template-parts/journal',null,['posts'=>$wp_query->posts,'listing'=>true]);
        the_posts_pagination(['mid_size'=>1,'prev_text'=>'Bài trước','next_text'=>'Bài tiếp theo']);
    ?>
    <?php else : ?>
		<p class="fit-empty-state"><?php esc_html_e( 'Chưa có bài viết để hiển thị.', 'fit-haircare' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
