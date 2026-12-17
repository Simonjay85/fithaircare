<?php
defined('ABSPATH') || exit;
$listing = !empty($args['listing']);
$stories = array_values($args['posts']);
$cover = array_search('gung-hay-tram-cho-lan-goi-dau-ngay', wp_list_pluck(array_slice($stories,0,3),'post_name'), true);
if ($cover !== false) array_unshift($stories, array_splice($stories,$cover,1)[0]);
$heading = $listing ? 'h1' : 'h2';
$sub = $listing ? 'h2' : 'h3';
?>
<section class="fj fit-container" aria-label="FIT Journal">
<header class="fj-head">
<<?= $heading ?>>FIT <em>Journal</em></<?= $heading ?>>
<div class="fj-line"></div>
<?php if ($listing): ?><span>Kiến thức chăm sóc tóc</span>
<?php else: ?><a href="<?=esc_url(fit_page_url('kien-thuc'))?>">Tất cả bài viết <?=fit_icon('arrow')?></a><?php endif;?>
</header>
<div class="fj-grid">
<?php foreach ($stories as $index=>$story):
$categories = get_the_category($story->ID);
$tag = $categories[0]->name ?? 'FIT Haircare';
$feature = !$index;
?>
<a href="<?=esc_url(get_permalink($story))?>" class="fj-story <?=$feature?'fj-feature':'fj-note'?>">
<div class="fj-frame"><?=fit_journal_photo($story, $listing ? $index<3 : $index===0)?></div>
<div class="fj-copy">
<div class="fj-meta"><?=esc_html($tag)?><i></i><time datetime="<?=esc_attr(get_the_date('c',$story))?>"><?=esc_html(get_the_date('d.m.Y',$story))?></time></div>
<<?=$sub?>><?=esc_html(get_the_title($story))?></<?=$sub?>>
<?php if($feature): ?><span class="fj-action">Đọc bài viết <?=fit_icon('arrow')?></span>
<?php else: ?><span class="fj-arrow" aria-hidden="true"><?=fit_icon('arrow')?></span><?php endif;?>
</div>
</a>
<?php endforeach;?>
</div>
</section>