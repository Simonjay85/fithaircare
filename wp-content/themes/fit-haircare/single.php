<?php
defined('ABSPATH') || exit;
get_header(); ?>
<main id="main-content" class="fit-edition fit-container">
<?php while(have_posts()):the_post();
if(post_password_required()){echo get_the_password_form();continue;}
$journal=get_permalink(get_option('page_for_posts')) ?: home_url('/kien-thuc/');
$minutes=max(1,ceil(count(preg_split('/\s+/u',wp_strip_all_tags(get_the_content())))/220));
?>
<div class="fe-progress"></div>
<article>
<header class="fe-lead">
<div><a class="fe-kicker" href="<?=esc_url($journal)?>">FIT JOURNAL <i></i> Kiến thức</a>
<h1><?php the_title();?></h1>
<div class="fe-date"><?php echo wp_kses_post(get_the_category_list(' · '));?> &nbsp; / &nbsp; <?=esc_html(get_the_date('d.m.Y'))?> &nbsp; / &nbsp; <?=$minutes?> phút đọc</div></div>
<?php if(has_post_thumbnail()) the_post_thumbnail('full',['loading'=>'eager','sizes'=>'(max-width: 800px) 100vw, 100vw']);else echo fit_plate('trio'); ?>
</header>
<div class="fe-story">
<aside><nav aria-label="Mục lục"></nav><button type="button" class="fe-copy" hidden>Sao chép liên kết ↗</button></aside>
<div class="fe-text"><?php the_content();wp_link_pages();?></div>
</div>
<?php if(comments_open()||get_comments_number())comments_template();?>
</article>
<a class="fe-banner" href="<?=esc_url(fit_shop_url())?>"><img src="<?=esc_url(fit_asset_url('images/tide.webp'))?>" alt="" loading="lazy"><div><small>FIT HAIRCARE</small><h2>Khám phá bộ sưu tập ↗</h2></div></a>
<?php $fit_related_query=new WP_Query(['post_type'=>'post','post_status'=>'publish','post__not_in'=>[get_the_ID()],'posts_per_page'=>3,'ignore_sticky_posts'=>true,'no_found_rows'=>true]);
if($fit_related_query->have_posts()):?><section class="fe-read"><h2>Đọc tiếp</h2><div class="fit-post-grid"><?php while($fit_related_query->have_posts()):$fit_related_query->the_post();get_template_part('template-parts/post-card');endwhile;wp_reset_postdata();?></div></section><?php endif;endwhile;?>
</main><?php get_footer(); ?>
