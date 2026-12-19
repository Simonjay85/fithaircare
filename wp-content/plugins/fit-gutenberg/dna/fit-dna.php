<?php
defined('ABSPATH') || exit;
add_filter('template_include', static function($template) {
    $front = get_post((int) get_option('page_on_front'));
    if (get_template()==='fit-haircare' && is_front_page() && $front && str_contains($front->post_content, 'fit-dna-home')) return __DIR__.'/home.php';
    return $template;
}, 95);
add_action('enqueue_block_assets', static function() {
    if (get_template() !== 'fit-haircare') return;
    wp_enqueue_style('fit-ritual-dna', plugins_url('fit-dna.css',__FILE__),[],(string)filemtime(__DIR__.'/fit-dna.css'));
});
add_action('wp_enqueue_scripts', static function() {
    if (get_template() !== 'fit-haircare' || !is_front_page()) return;
    wp_enqueue_script('fit-ritual-dna', plugins_url('fit-dna.js',__FILE__),[],(string)filemtime(__DIR__.'/fit-dna.js'),true);
    if (function_exists('WC')) wp_enqueue_script('wc-add-to-cart');
});
add_filter('body_class', static function($classes) {
    if (get_template() !== 'fit-haircare') return $classes;
    if (function_exists('is_cart')&&(is_cart()||is_checkout()||is_account_page())) return $classes;
    if (is_page('tra-cuu-don-hang')) return $classes;
    $classes[]='fit-dna-site';
    return $classes;
});
add_shortcode('fit_dna_serum', static function(){
    if (!function_exists('fit_catalog_groups')) return '';
    $groups=fit_catalog_groups();
    $product=$groups['serum']['product']??null;
    if (!$product) return '';
    $base=plugins_url('media/',__FILE__);
    $src=get_template_directory_uri().'/assets/images/product-serum.webp';
    $image=sprintf('<img class="fit-dna-bottle" src="%s" alt="Chai serum FIT Keep-Thick" width="725" height="724" decoding="async" loading="eager">',esc_url($src));
    return '<figure class="fit-dna-product-plate"><img class="fit-dna-campaign" src="'.esc_url($base.'campaign.webp').'" alt="" width="1672" height="941" fetchpriority="high" decoding="async">'.$image.'<figcaption>Ảnh minh họa</figcaption></figure>';
});
add_shortcode('fit_dna_science_image', static function(){
    return '<figure class="fit-dna-science-art"><img src="'.esc_url(plugins_url('media/follicles.webp',__FILE__)).'" alt="Minh họa sợi tóc và nang tóc trong mặt cắt da đầu" width="960" height="640" loading="lazy" decoding="async"><figcaption>Hình minh họa</figcaption></figure>';
});
add_shortcode('fit_dna_catalog', static function(){
    if (!function_exists('fit_catalog_groups')) return '';
    $groups=fit_catalog_groups();
    ob_start();
    echo '<div class="fit-dna-products">';
    foreach (['serum','shampoo','conditioner'] as $key) {
        $product=$groups[$key]['product']??null;
        if ($product && $product->is_visible()) get_template_part('template-parts/product-card',null,['product'=>$product,'group'=>$key]);
    }
    echo '</div>';
    return ob_get_clean();
});
add_shortcode('fit_dna_quiz', static function(){
    $steps=[
        ['Bạn thấy tóc thưa ở đâu?',['Hai bên trán','Đỉnh đầu','Toàn đầu']],
        ['Bạn muốn tìm hiểu điều gì trước?',['Chăm sóc da đầu','Tóc dễ gãy','Cách dùng serum']],
        ['Thói quen hiện tại của bạn?',['Chủ yếu dùng dầu gội','Đã có dầu gội và dầu xả','Đang cân nhắc bước dưỡng']]
    ];
    $uid=wp_unique_id('fit-dna-q-');ob_start(); ?>
    <div class="fit-dna-quiz" data-fit-quiz>
      <p class="fit-dna-quiz-fallback">Không cần trả lời để đọc tiếp: <a href="<?php echo esc_url(home_url('/chon-san-pham/')); ?>">Xem hướng dẫn chọn sản phẩm</a>.</p>
      <div class="fit-dna-quiz-app" hidden>
        <div class="fit-dna-progress" aria-hidden="true"><i></i><i></i><i></i></div><p class="fit-dna-step" role="status" data-step-label>Bước 1 / 3</p>
        <?php foreach ($steps as $i=>[$question,$options]): ?>
          <fieldset data-quiz-step="<?php echo (int)$i; ?>" <?php if ($i) echo 'hidden'; ?>>
            <legend tabindex="-1"><?php echo esc_html($question); ?></legend>
            <div class="fit-dna-options">
            <?php foreach($options as $j=>$option): ?>
              <label><input type="radio" name="<?php echo esc_attr($uid.$i); ?>" value="<?php echo (int)$j; ?>"><span><?php echo esc_html($option); ?></span><?php if ($i===0) : ?><span aria-hidden="true" class="fit-dna-quiz-art fit-dna-quiz-art--<?php echo (int)$j; ?>"></span><?php endif; ?></label>
            <?php endforeach; ?>
            </div>
          </fieldset>
        <?php endforeach; ?>
        <p role="alert" data-quiz-error hidden>Chọn một phương án để tiếp tục.</p>
        <div class="fit-dna-quiz-actions"><button type="button" data-quiz-back hidden>Quay lại</button><button type="button" data-quiz-next>Tiếp tục</button></div>
        <section data-quiz-result hidden class="fit-dna-result">
          <div class="fit-dna-result-head"><p class="fit-dna-result-tag">LIỆU TRÌNH GỢI Ý</p><h3 tabindex="-1" data-quiz-title></h3><p data-quiz-copy></p></div>
          <ol class="fit-dna-result-cards">
          <?php foreach ([['Gội','shampoo'],['Xả','conditioner'],['Dưỡng','serum']] as $n=>[$label,$key]): ?>
            <li data-quiz-card><span class="fit-dna-result-step">0<?php echo (int)($n+1); ?> · <?php echo esc_html($label); ?></span><span class="fit-dna-result-badge" data-quiz-badge></span><h4 data-quiz-card-title></h4><p data-quiz-card-copy></p><a href="<?php echo esc_url(function_exists('fit_group_product_url')?fit_group_product_url($key):home_url('/cua-hang/')); ?>">Xem <?php echo esc_html(['dầu gội','dầu xả','serum'][$n]); ?> →</a></li>
          <?php endforeach; ?>
          </ol>
          <div class="fit-dna-result-actions"><a class="fit-dna-result-cta" data-quiz-link href="<?php echo esc_url(home_url('/chon-san-pham/')); ?>">Xem hướng dẫn chọn sản phẩm</a><button type="button" data-quiz-reset>Làm lại</button></div>
          <p class="fit-dna-result-note">Đây là gợi ý chọn bước chăm sóc, không phải chẩn đoán. Không lưu câu trả lời.</p>
        </section>
      </div>
    </div>
    <?php return ob_get_clean();
});
add_shortcode('fit_dna_routine', static function(){
    $items=[
       ['Gội','Làm sạch da đầu','Dầu gội là bước làm sạch. Chọn hương Gừng hay Trầm theo sở thích, không chọn thay cho hướng dẫn sử dụng.','shampoo'],
       ['Xả','Chăm sóc thân và ngọn tóc','Dầu xả là bước tiếp theo sau khi gội. Dùng theo hướng dẫn của phiên bản thực tế.','conditioner'],
       ['Dưỡng','Serum FIT Keep-Thick','Tìm hiểu vai trò của Keep-Thick ở bước dưỡng, cách đọc nhãn và cách kết hợp với thói quen hiện tại.','serum']
    ];
    ob_start(); echo '<div class="fit-dna-routine-items">';
    foreach($items as $i=>[$name,$title,$body,$key]){
      $url=function_exists('fit_group_product_url')?fit_group_product_url($key):home_url('/cua-hang/');
      printf('<details %s><summary><span>0%d</span> %s</summary><div class="fit-dna-routine-body"><img class="fit-dna-routine-art" src="%s" alt="Minh họa chăm sóc tóc tại nhà" width="900" height="600" loading="lazy" decoding="async"><div class="fit-dna-routine-copy"><h3>%s</h3><p>%s</p><a href="%s">Xem sản phẩm →</a></div></div></details>',$i===2?'open':'',$i+1,esc_html($name),esc_url(plugins_url('media/routine.webp',__FILE__)),esc_html($title),esc_html($body),esc_url($url));
    }
    echo '</div>';return ob_get_clean();
});
add_action('init', static function(){
  if(get_template()!=='fit-haircare')return;
  foreach(glob(__DIR__.'/patterns/*.html') as $file) {
    $key=basename($file,'.html');
    register_block_pattern('fit-dna/'.$key,['title'=>'FIT DNA · '.$key,'categories'=>['fit-haircare'],'content'=>file_get_contents($file),'postTypes'=>['page']]);
  }
});
