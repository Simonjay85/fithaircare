<?php
if(!defined('WP_CLI')||!WP_CLI||!in_array(wp_get_environment_type(),['staging','production'],true)||home_url()!=='https://fithaircare.vn')exit(1);
$sample=[
 ['Gừng hay Trầm cho lần gội đầu ngày?', 'so-sanh', 'aroma-ginger.webp',
 'Khi hai chai dầu gội có cùng dung tích, bạn có thể bắt đầu bằng một lựa chọn rất cá nhân. Bạn muốn buổi sáng có chút hương gừng tươi ấm hay thích mùi gỗ trầm lắng hơn?',
 '<h2>Gừng và Trầm khác nhau thế nào?</h2><p>Ginger gợi cảm giác cay nhẹ và tươi sáng. Oudwood nghiêng về hương gỗ ấm. Mùi hương trên tóc còn phụ thuộc lượng dùng và sản phẩm bạn dùng cùng. Nếu có thể, hãy thử mùi trước khi chọn một bộ đủ ba chai.</p><h2>Chọn một chai hay cả bộ?</h2><p>Nếu bạn đang hài lòng với dầu xả hiện có, hãy bắt đầu bằng dầu gội 250 ml. Nếu đang thay cả hai, xem bộ gội xả cùng dòng để so sánh giá và dung tích.</p><p><a href="/so-sanh/">Xem bảng so sánh Gừng và Trầm</a></p>'],
 ['Có gì trong bộ ba FIT Haircare?', 'huong-dan', 'ice.webp',
 'Bộ ba gồm Active Shampoo, Active Conditioner và serum Phyto Boost. Cả ba đều có dung tích 250 ml nhưng đảm nhiệm những bước khác nhau.',
 '<h2>Gội và xả</h2><p>Làm ướt tóc trước khi dùng Active Shampoo. Xoa nhẹ và xả sạch với nước. Sau đó dùng Active Conditioner theo hướng dẫn trên chai, chú ý phần thân và ngọn tóc.</p><h2>Chăm sóc da đầu</h2><p>Phyto Boost là serum dành cho tóc và da đầu. Trước khi thêm vào thói quen của mình, hãy đọc kỹ lượng dùng, cách thoa và tần suất trên nhãn. Nếu chỉ cần hai bước gội xả, bộ đôi là lựa chọn gọn hơn.</p><p><a href="/chon-san-pham/">Tìm bộ phù hợp</a></p>'],
 ['Cách so sánh giá mua lẻ và giá bộ FIT', 'huong-dan', '15.webp',
 'Muốn biết một bộ có hợp với nhu cầu của mình, trước hết hãy liệt kê những chai bạn thực sự dùng và so sánh cùng dung tích.',
 '<h2>Hai phép tính cho chai 250 ml</h2><p>Với dầu gội 535.000 đồng và dầu xả 625.000 đồng, tổng mua riêng là 1.160.000 đồng. Bộ đôi giá 1.100.000 đồng, chênh lệch 60.000 đồng.</p><p>Thêm serum giá 1.500.000 đồng, tổng ba chai lẻ là 2.660.000 đồng. Bộ ba giá 2.400.000 đồng, chênh lệch 260.000 đồng.</p><p>Ví dụ dựa trên bảng giá ban đầu. Hãy kiểm tra giá đang hiển thị trong giỏ trước khi chọn mua.</p><p><a href="/cua-hang/">Xem giá hiện tại</a></p>']
];
require_once ABSPATH.'wp-admin/includes/media.php';
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/image.php';
foreach($sample as [$title,$cat,$image,$lead,$body]){
 $slug=sanitize_title($title);
 if(get_page_by_path($slug,OBJECT,'post'))continue;
 $term=get_category_by_slug($cat);
 $id=wp_insert_post(['post_type'=>'post','post_title'=>$title,'post_status'=>'publish','post_name'=>$slug,'post_excerpt'=>$lead,'post_content'=>wp_slash('<p>'.$lead.'</p>'.$body),'post_category'=>$term?[$term->term_id]:[],'meta_input'=>['_fit_preview_only'=>1]],true);
 if(is_wp_error($id))WP_CLI::error($id->get_error_message());
 $src=WP_CONTENT_DIR.'/themes/fit-haircare/assets/images/'.$image;
 if(!is_readable($src))WP_CLI::error('Missing preview asset');
 $tmp=wp_tempnam($image);copy($src,$tmp);
 $att=media_handle_sideload(['name'=>'fit-'.$image,'tmp_name'=>$tmp],$id);
 if(is_wp_error($att))WP_CLI::error($att->get_error_message());
 update_post_meta($att,'_wp_attachment_image_alt',$title);
 set_post_thumbnail($id,$att);
}
