<?php
/** Run via wp eval-file only on the new FIT Haircare staging store. */
if(!defined('WP_CLI') || !WP_CLI || !function_exists('WC') || !in_array(wp_get_environment_type(),['staging','local'],true)) exit(1);
if(!in_array(wp_parse_url(home_url(),PHP_URL_HOST),['localhost','fithaircare.vn'],true))WP_CLI::error('Unexpected store.');
function fit_install_page($slug,$title,$body,$status='publish',$existing=0){
 $post=$existing?get_post($existing):get_page_by_path($slug);
 if($post && get_post_meta($post->ID,'_fit_bootstrap',true))return $post->ID;
 if($post && (!$existing || !in_array($post->post_name,['cart','checkout','shop','my-account','privacy-policy','refund_returns'],true)))WP_CLI::error('Review existing page '.$slug);
 $args=['post_type'=>'page','post_title'=>$title,'post_content'=>$body,'post_status'=>$status,'post_name'=>$slug,'meta_input'=>['_fit_bootstrap'=>1]];
 if($post)$args['ID']=$post->ID;
 $id=wp_insert_post($args,true);
 if(is_wp_error($id))WP_CLI::error($id->get_error_message());
 return $id;
}
if(!get_option('fit_initial_settings')){
 foreach(['currency'=>'VND','currency_pos'=>'right_space','price_num_decimals'=>'0','price_decimal_sep'=>',','price_thousand_sep'=>'.','default_country'=>'VN','allowed_countries'=>'specific','specific_allowed_countries'=>['VN'],'enable_guest_checkout'=>'yes','enable_myaccount_registration'=>'yes','enable_signup_and_login_from_checkout'=>'yes','manage_stock'=>'yes','coming_soon'=>'no','cod_settings'=>['enabled'=>'yes','title'=>'Thanh toán khi nhận hàng (thử nghiệm)','description'=>'Đơn kiểm thử, không giao hàng và không thu tiền.','enable_for_virtual'=>'no'],'bacs_settings'=>['enabled'=>'yes','title'=>'Chuyển khoản thử nghiệm','description'=>'Không chuyển tiền. Đây là bản kiểm thử.','instructions'=>'Đơn mẫu, không phát sinh thanh toán.']] as $k=>$v)update_option('woocommerce_'.$k,$v);
 update_option('woocommerce_permalinks',['product_base'=>'/san-pham','category_base'=>'danh-muc','tag_base'=>'the-san-pham','attribute_base'=>'']);
 update_option('blogdescription','Chăm sóc tóc cùng FIT Haircare Việt Nam');
 update_option('default_comment_status','closed');
 $zone=new WC_Shipping_Zone();$zone->set_zone_name('Việt Nam • Kiểm thử');$zone->add_location('VN','country');$zone->save();
 $flat=$zone->add_shipping_method('flat_rate');
 update_option("woocommerce_flat_rate_{$flat}_settings",['title'=>'Giao hàng thử nghiệm','tax_status'=>'none','cost'=>'30000']);
 $free=$zone->add_shipping_method('free_shipping');
 update_option("woocommerce_free_shipping_{$free}_settings",['title'=>'Miễn phí giao hàng thử nghiệm','requires'=>'min_amount','min_amount'=>'1000000','ignore_discounts'=>'no']);
 update_option('woocommerce_shipping_hide_rates_when_free','yes');
 update_option('fit_initial_settings',1);
}
foreach(['shop'=>['cua-hang','Cửa hàng',''],'cart'=>['gio-hang','Giỏ hàng','[woocommerce_cart]'],'checkout'=>['thanh-toan','Thanh toán','[woocommerce_checkout]'],'myaccount'=>['tai-khoan','Tài khoản','[woocommerce_my_account]']] as $key=>$v){
 $opt="woocommerce_{$key}_page_id";$id=fit_install_page($v[0],$v[1],$v[2],'publish',absint(get_option($opt)));update_option($opt,$id);
}
$home=fit_install_page('trang-chu','FIT Haircare Việt Nam','');
$blog=fit_install_page('kien-thuc','Kiến thức chăm sóc tóc','');
update_option('page_on_front',$home);update_option('show_on_front','page');update_option('page_for_posts',$blog);
fit_install_page('tra-cuu-don-hang','Tra cứu đơn hàng','[woocommerce_order_tracking]');
fit_install_page('ve-fit','Về FIT Haircare','<p>FIT là thương hiệu chăm sóc cá nhân đến từ Anh Quốc. Tại Việt Nam, bộ sản phẩm chăm sóc tóc gồm dầu gội Active Shampoo, dầu xả Active Conditioner và serum Phyto Boost.</p><p>Khám phá hai dòng hương Gừng và Trầm. Bạn có thể chọn từng chai hoặc kết hợp các bước theo thói quen chăm sóc tóc của mình.</p><p><a href="/so-sanh/">So sánh hai dòng sản phẩm</a></p>');
fit_install_page('lien-he','Liên hệ FIT','<p>Bạn đang cân nhắc giữa Gừng và Trầm hoặc muốn hỏi về một đơn hàng? Hãy nhắn cho đội ngũ FIT qua <a href="https://www.facebook.com/fithaircarevietnam">Facebook FIT Haircare Việt Nam</a>.</p><p><a href="/tra-cuu-don-hang/">Tra cứu đơn hàng</a></p>');
fit_install_page('thanh-phan','Thành phần','<p>Trong công thức Active Shampoo Ginger, FIT giới thiệu gừng, caffeine, panthenol (vitamin B5) và chiết xuất rễ maca. Khi mua sản phẩm, hãy đối chiếu danh sách thành phần trên đúng chai bạn chọn.</p><p><a href="https://www.fitskincare.co.uk/products/active-shampoo">Xem thông tin công thức do FIT công bố</a></p>');
fit_install_page('so-sanh','Gừng hay Trầm?','<h2>Gừng · Ginger</h2><p>Hương gừng cay nhẹ. Phù hợp nếu bạn thích một mùi hương tươi ấm cho buổi sáng.</p><h2>Trầm · Oudwood</h2><p>Hương gỗ trầm ấm. Cả hai dòng đều có dầu gội và dầu xả 250 ml.</p><p><a href="/cua-hang/">Xem sản phẩm</a></p>');
fit_install_page('chon-san-pham','Chọn sản phẩm','<p>Chọn dầu gội để bắt đầu. Nếu muốn dưỡng thân và ngọn tóc, bạn có thể chọn bộ gội xả. Bộ ba bao gồm cả serum Phyto Boost.</p><p><a href="/so-sanh/">Chọn hương Gừng hoặc Trầm</a></p>');
foreach(['giao-hang'=>'Chính sách giao hàng','chinh-sach-thanh-toan'=>'Chính sách thanh toán','doi-tra'=>'Chính sách đổi trả','bao-mat'=>'Chính sách bảo mật','dieu-khoan'=>'Điều khoản mua hàng'] as $slug=>$t)fit_install_page($slug,$t,'Chờ FIT xác nhận nội dung chính thức.','draft');
foreach(['Chăm sóc tóc','Chăm sóc da đầu','Hướng dẫn','So sánh'] as $cat)if(!term_exists($cat,'category'))wp_insert_term($cat,'category');
foreach([1,2] as $id){$post=get_post($id);if($post && in_array($post->post_name,['sample-page','hello-world'],true))wp_update_post(['ID'=>$id,'post_status'=>'draft']);}
flush_rewrite_rules(false);
WP_CLI::success('FIT staging configured.');
