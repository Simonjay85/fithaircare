<?php
if(!defined('WP_CLI') || !WP_CLI || wp_get_environment_type()!=='staging' || wp_parse_url(home_url(),PHP_URL_HOST)!=='fithaircare.vn')exit(1);
$briefs=[
 ['so-sanh','Dầu gội FIT Ginger và Oudwood khác nhau ở đâu?','So sánh hương, dung tích và cách chọn. Đối chiếu nhãn cả hai dòng.'],
 ['huong-dan','Cách dùng dầu gội và dầu xả FIT theo từng bước','Tách thao tác làm sạch da đầu khỏi bước dưỡng thân tóc. Kiểm tra hướng dẫn trên chai.'],
 ['huong-dan','Một chai dầu gội 250 ml dùng được bao lâu?','Minh họa bằng công thức dung tích chia lượng dùng mỗi lần, không ấn định số lần gội.'],
 ['cham-soc-toc','Lựa chọn bộ đôi và bộ ba theo thói quen chăm sóc tóc','Đối chiếu giá lẻ, giá bộ và vai trò của bước serum.'],
 ['cham-soc-da-dau','Serum da đầu và dầu dưỡng ngọn tóc có gì khác nhau?','Phân biệt vùng sử dụng và thứ tự theo nhãn mỗi sản phẩm.'],
 ['cham-soc-toc','Cách gỡ tóc rối sau khi gội','Minh họa thao tác với lược và khăn, có nguồn chuyên môn.'],
 ['huong-dan','Đọc bảng thành phần trên chai dầu gội FIT','Giải thích INCI và cách đối chiếu với sản phẩm đang cầm trên tay.'],
 ['cham-soc-da-dau','Da đầu nhanh bết nhưng ngọn tóc khô','Phân biệt các vùng cần làm sạch và dưỡng. Cần chuyên gia duyệt.'],
 ['cham-soc-toc','Gội đầu sau khi tập thể thao','Bàn về mồ hôi, tần suất và cảm giác da đầu, tránh lời khuyên tuyệt đối.'],
 ['huong-dan','Bảo quản chai dầu gội có vòi bơm khi đi xa','Kiểm tra cách khóa vòi và bảo vệ nắp với bao bì thật.'],
 ['cham-soc-da-dau','Dầu gội ít bọt có làm sạch được không?','Giải thích khác biệt giữa tạo bọt và làm sạch, dẫn nguồn độc lập.'],
 ['cham-soc-toc','Panthenol trong sản phẩm chăm sóc tóc là gì?','Nêu vai trò thành phần, không suy diễn hiệu quả của toàn công thức.'],
 ['cham-soc-da-dau','Caffeine trong dầu gội và những điều cần đọc kỹ','Tổng hợp mức độ bằng chứng và giới hạn của sản phẩm gội xả. Cần chuyên gia duyệt.'],
 ['huong-dan','Dùng dầu xả ở chân tóc hay ngọn tóc?','Đối chiếu hướng dẫn Active Conditioner với từng vùng tóc.'],
 ['huong-dan','Kiểm tra đơn hàng FIT khi nhận kiện','Ảnh minh họa nhãn, số lượng, tình trạng chai và cách liên hệ FIT.']
];
foreach($briefs as [$cat,$title,$brief]){
 $slug=sanitize_title($title);if(get_page_by_path($slug,OBJECT,'post'))continue;
 $term=get_category_by_slug($cat);
 $id=wp_insert_post(['post_type'=>'post','post_status'=>'draft','post_name'=>$slug,'post_title'=>$title,'post_content'=>'<p><strong>Đề cương nội bộ, chưa xuất bản.</strong></p><p>'.esc_html($brief).'</p>','post_category'=>$term?[$term->term_id]:[],'meta_input'=>['_fit_brief'=>1]],true);
 if(is_wp_error($id))WP_CLI::error($id->get_error_message());
}
WP_CLI::success('FIT briefs prepared');
