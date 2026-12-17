<?php
defined('ABSPATH') || exit;
get_header(); ?>
<main id="main-content" class="fit-edition fit-container">
<?php while(have_posts()): the_post();
global $product;
if (post_password_required()) { echo get_the_password_form(); continue; }
$key = fit_product_group_key($product);
if (!$key) { wc_get_template_part('content','single-product');continue; }
$steps = [
 'shampoo'=>['Gội','Active Shampoo','Làm ướt tóc, xoa dầu gội nhẹ nhàng rồi xả sạch.'],
 'conditioner'=>['Xả','Active Conditioner','Sau khi gội, thoa dầu xả lên thân và ngọn tóc rồi xả sạch.'],
 'serum'=>['Dưỡng','Keep-Thick','Dùng serum sau bước gội và xả theo hướng dẫn trên chai.']
];
$keys = $key==='trio' ? array_keys($steps) : ($key==='duo' ? ['shampoo','conditioner'] : [$key]);
$slides = [];
$fit_add_slide = function($k,$lifestyle) use (&$slides) { $f = fit_plate_src($k,$lifestyle); if(!$f) return; $src = $f[$lifestyle?1:0]; if(!in_array($src,$slides,true)) $slides[] = $src; };
$fit_add_slide($key,false); $fit_add_slide($key,true);
if(count($keys)>1) foreach($keys as $part) $fit_add_slide($part,false);
$variable=$product->is_type('variable');
do_action('woocommerce_before_single_product');
?>
<nav class="fe-path"><a href="<?=esc_url(home_url('/'))?>">Trang chủ</a> / <a href="<?=esc_url(fit_shop_url())?>">Bộ sưu tập</a> / <?=esc_html(fit_product_category_label($product,$key))?></nav>
<article class="fe-buy" id="product-<?php the_ID(); ?>">
<section class="fe-gallery" aria-label="Ảnh sản phẩm">
<button type="button" class="fe-photo" aria-label="Phóng to ảnh"><?=fit_plate($key,false,true)?><span aria-hidden="true">⤢</span></button>
<div class="fe-strip"><?php foreach($slides as $i=>$src): ?>
<button type="button" aria-pressed="<?=$i?'false':'true'?>" aria-label="Xem ảnh <?=$i+1?>"><img class="fit-plate" src="<?=esc_url(fit_asset_url('images/'.$src))?>" alt="" loading="lazy" decoding="async"></button>
<?php endforeach; ?></div>
<dialog class="fe-zoom"><button aria-label="Đóng" type="button">×</button></dialog>
</section>
<section class="fe-info">
<div class="fe-kicker">FIT HAIRCARE <i></i> <?=count($keys)>1 ? count($keys).' × ' : ''?>250 ML</div>
<h1><?php the_title(); ?></h1>
<div class="fe-price"><?=wp_kses_post($product->get_price_html())?></div>
<div class="fe-desc"><?=wp_kses_post(wpautop($product->get_short_description() ?: $product->get_description()))?></div>
<?php if($variable): ?><div class="fe-choices" hidden><div>Chọn hương <a href="<?=esc_url(home_url('/so-sanh/'))?>">So sánh hai hương ↗</a></div><div class="fe-options"></div></div><?php endif; ?>
<?php woocommerce_template_single_add_to_cart(); ?>
<details><summary><?=count($keys)>1?'Các sản phẩm trong bộ':'Dung tích và cách dùng'?></summary>
<?php foreach($keys as $part): ?><p><?=esc_html($steps[$part][1])?> · 250 ml — <?=esc_html($steps[$part][2])?></p><?php endforeach;?></details>
<?php if($variable):?><details><summary>Gừng hay Trầm?</summary><p>Gừng (Ginger) có sắc hương cay ấm. Trầm (Oudwood) mang hương gỗ trầm lắng.<?=count($keys)>1?' Dầu gội và dầu xả trong bộ cùng một hương.':''?></p></details><?php endif;?>
<?php if($product->get_short_description() && $product->get_description()):?><details><summary>Chi tiết sản phẩm</summary><?php the_content(); ?></details><?php endif;?>
<?php if(comments_open() || get_comments_number()):?><details><summary>Đánh giá sản phẩm (<?=absint($product->get_review_count())?>)</summary><?php comments_template();?></details><?php endif;?>
</section></article>
<section class="fe-ritual">
<div class="fe-kicker">FIT HAIRCARE <i></i> 01 — 03</div><h2>Ba bước chăm sóc tóc</h2>
<div class="fe-grid"><?php $i=0;foreach($steps as $part=>$step): $i++;?>
<a href="<?=esc_url(fit_group_product_url($part))?>"><div><?=fit_plate($part,true)?></div><small>0<?=$i?> &nbsp; / &nbsp; <?=esc_html($step[0])?></small><h3><?=esc_html($step[1])?> ↗</h3><p><?=esc_html($step[2])?></p></a>
<?php endforeach;?></div></section>
<?php $other=$key==='trio'?'duo':'trio'; ?>
<a class="fe-banner" href="<?=esc_url(fit_group_product_url($other))?>"><img src="<?=esc_url(fit_asset_url('images/'.($other==='duo'?'15':'tide').'.webp'))?>" alt="" loading="lazy" decoding="async"><div><small>KHÁM PHÁ THÊM</small><h2><?=$other==='duo'?'Bộ đôi gội & xả':'Bộ ba chăm sóc tóc'?> ↗</h2></div></a>
<?php do_action('woocommerce_after_single_product');endwhile; ?>
</main><?php get_footer(); ?>
