<?php
/**
 * FIT ingredient evidence library — single source of truth for the
 * Ingredient Atlas (/thanh-phan/), ingredient detail pages and the
 * DHT/Minoxidil science pillars.
 *
 * Pure PHP data + lookup helpers: no WordPress calls, so the fixture and
 * every template can load it standalone. Every entry separates what the
 * evidence shows from what it does NOT show; templates must render both.
 *
 * Evidence levels:
 *   A — human clinical trials (randomized/controlled) on the ingredient
 *   B — small or early human studies, single trials, limited replication
 *   C — ex vivo human hair follicle / human tissue models
 *   D — in vitro cell studies, animal data, conference abstracts
 *   E — traditional use, cosmetic rationale, or indirect evidence only
 *
 * Editorial rules baked into this file:
 *   - 'say'   = the careful, defensible phrasing templates may use.
 *   - 'avoid' = overclaims templates must never print as fact.
 *   - Nothing here states concentrations, because FIT does not publish them.
 *   - Reference entries (in_fit = false) are educational comparators and
 *     must always be labelled as not present in FIT products.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Evidence level definitions, ordered strongest to weakest.
 */
function fit_ingredient_evidence_levels() {
	return array(
		'A' => array(
			'label' => 'Nghiên cứu lâm sàng trên người',
			'short' => 'Lâm sàng',
			'note'  => 'Có thử nghiệm trên người với nhóm đối chứng. Mức bằng chứng mạnh nhất trong thang này.',
		),
		'B' => array(
			'label' => 'Nghiên cứu trên người còn nhỏ/sớm',
			'short' => 'Người — còn nhỏ',
			'note'  => 'Có nghiên cứu trên người nhưng quy mô nhỏ, ít hoặc chưa có nghiên cứu lặp lại xác nhận.',
		),
		'C' => array(
			'label' => 'Ex vivo trên nang tóc người',
			'short' => 'Ex vivo',
			'note'  => 'Nang tóc người được nuôi cấy trong phòng thí nghiệm. Gần với sinh học thật nhưng chưa phải dùng trên người.',
		),
		'D' => array(
			'label' => 'Nghiên cứu tế bào/in vitro',
			'short' => 'Tế bào',
			'note'  => 'Thí nghiệm trên tế bào hoặc mô hình sớm. Gợi ý cơ chế, chưa nói được kết quả khi dùng thực tế.',
		),
		'E' => array(
			'label' => 'Sử dụng truyền thống/cơ sở mỹ phẩm',
			'short' => 'Truyền thống',
			'note'  => 'Chủ yếu dựa trên sử dụng truyền thống, tính chất hóa học hoặc lý giải gián tiếp.',
		),
	);
}

/**
 * The ingredient library, keyed by slug.
 */
function fit_ingredients_library() {
	return array(
		/* ---------------------------------------------------- in FIT ---- */
		'caffeine'  => array(
			'slug'           => 'caffeine',
			'name'           => 'Caffeine',
			'inci'           => 'Caffeine',
			'kind'           => 'active',
			'kind_label'     => 'Hoạt chất nang tóc',
			'in_fit'         => true,
			'fit_products'   => array(
				'shampoo' => 'Active Shampoo Ginger',
			),
			'roles'          => array( 'nang-toc' ),
			'summary'        => 'Caffeine là hoạt chất được nghiên cứu nhiều nhất trong nhóm chất chăm sóc nang tóc không kê đơn. Các nghiên cứu ex vivo trên nang tóc người cho thấy caffeine có thể đối kháng tác động ức chế của testosterone lên nang tóc trong phòng thí nghiệm.',
			'evidence_level' => 'C',
			'evidence_note'  => 'Bằng chứng chính đến từ mô hình nang tóc người nuôi cấy (ex vivo). Đây là bằng chứng cơ chế tốt, nhưng chưa phải thử nghiệm lâm sàng chứng minh hiệu quả khi gội trên đầu.',
			'studies'        => array(
				array(
					'year'       => 2007,
					'type'       => 'Ex vivo',
					'model'      => 'Nang tóc da đầu người nuôi cấy trong phòng thí nghiệm',
					'finding'    => 'Testosterone ở nồng độ thí nghiệm làm ức chế tăng trưởng nang tóc; caffeine ở nồng độ 0,001% và 0,005% đối kháng được sự ức chế này và thúc đẩy tăng trưởng nang tóc trong mô hình.',
					'limitation' => 'Mô hình nuôi cấy ngoài cơ thể; thí nghiệm dùng testosterone, không phải đo trực tiếp DHT hay kết quả trên người dùng thật.',
					'url'        => 'https://pubmed.ncbi.nlm.nih.gov/17214716/',
					'source'     => 'PubMed 17214716',
				),
				array(
					'year'       => 2014,
					'type'       => 'Ex vivo',
					'model'      => 'Nang tóc người nam và nữ nuôi cấy',
					'finding'    => 'Caffeine kích thích kéo dài thân tóc và tăng sinh tế bào keratinocyte trong nang tóc; ảnh hưởng tới các tín hiệu điều hòa chu kỳ tóc (TGF-β2/IGF-1).',
					'limitation' => 'Vẫn là mô hình ex vivo; hiệu quả và nồng độ trong phòng thí nghiệm không tương đương điều kiện dùng dầu gội thực tế.',
					'url'        => 'https://pubmed.ncbi.nlm.nih.gov/24836650/',
					'source'     => 'PubMed 24836650',
				),
			),
			'say'            => 'Caffeine trong công thức được nghiên cứu trong mô hình nang tóc người nuôi cấy, nơi nó đối kháng tác động ức chế của testosterone lên nang tóc.',
			'avoid'          => 'Không gọi caffeine là “DHT blocker đã chứng minh lâm sàng”, không hứa “trị rụng tóc” hay “mọc lại tóc”.',
			'cautions'       => 'Dùng ngoài da trong mỹ phẩm nhìn chung được xem là an toàn; ngừng dùng nếu da đầu kích ứng.',
		),
		'panthenol' => array(
			'slug'           => 'panthenol',
			'name'           => 'Panthenol',
			'inci'           => 'Panthenol',
			'kind'           => 'vitamin',
			'kind_label'     => 'Vitamin B5 (dạng provitamin)',
			'in_fit'         => true,
			'fit_products'   => array(
				'shampoo' => 'Active Shampoo Ginger',
			),
			'roles'          => array( 'soi-toc', 'da-dau' ),
			'summary'        => 'Panthenol (provitamin B5) là chất dưỡng ẩm kinh điển trong mỹ phẩm tóc: hút và giữ nước, hỗ trợ cảm nhận tóc mềm và da đầu dễ chịu. Nghiên cứu tế bào gần đây gợi ý thêm vai trò hỗ trợ tế bào nang tóc.',
			'evidence_level' => 'D',
			'evidence_note'  => 'Chứng cứ dưỡng ẩm/điều hòa tóc của panthenol đến từ sử dụng mỹ phẩm lâu đời và các nghiên cứu công thức; nghiên cứu về tế bào nang tóc mới ở mức in vitro.',
			'studies'        => array(
				array(
					'year'       => 2021,
					'type'       => 'In vitro',
					'model'      => 'Tế bào nang tóc người nuôi cấy',
					'finding'    => 'Dexpanthenol thúc đẩy tăng trưởng tế bào nang tóc trong nuôi cấy thông qua giảm lão hóa và apoptosis (chết theo chương trình) của tế bào.',
					'limitation' => 'Nghiên cứu tế bào in vitro, không phải thử nghiệm trên tóc người thật; không nói lên kết quả khi dùng trong dầu gội.',
					'url'        => 'https://pubmed.ncbi.nlm.nih.gov/34698060/',
					'source'     => 'PubMed 34698060',
				),
			),
			'say'            => 'Panthenol là chất dưỡng ẩm, hỗ trợ cảm nhận tóc và da đầu; nghiên cứu tế bào gợi ý vai trò hỗ trợ tế bào nang tóc.',
			'avoid'          => 'Không gọi panthenol là “chất kích mọc tóc” hay “chặn DHT”.',
			'cautions'       => 'Panthenol là một trong những chất dưỡng dịu nhất trong mỹ phẩm; hiếm gặp kích ứng.',
		),
		'maca'      => array(
			'slug'           => 'maca',
			'name'           => 'Chiết xuất rễ Maca',
			'inci'           => 'Lepidium Meyenii Root Extract',
			'kind'           => 'botanical',
			'kind_label'     => 'Chiết xuất thực vật',
			'in_fit'         => true,
			'fit_products'   => array(
				'shampoo' => 'Active Shampoo Ginger',
			),
			'roles'          => array( 'nang-toc', 'da-dau' ),
			'summary'        => 'Rễ maca là chiết xuất thực vật giàu dinh dưỡng, được nghiên cứu sớm về khả năng bảo vệ tế bào chân tóc (dermal papilla) trước stress oxy hóa — một trong những yếu tố góp phần làm nang tóc suy yếu.',
			'evidence_level' => 'D',
			'evidence_note'  => 'Bằng chứng hiện ở mức rất sớm: chủ yếu là nghiên cứu tế bào và báo cáo hội nghị. Chưa có thử nghiệm lâm sàng về tóc.',
			'studies'        => array(
				array(
					'year'       => 2019,
					'type'       => 'In vitro (báo cáo hội nghị)',
					'model'      => 'Tế bào dermal papilla nang tóc người (HFDPC)',
					'finding'    => 'Chiết xuất maca dạng oligosaccharide/peptide giảm sản sinh gốc tự do (ROS) do lipid peroxide gây ra trong tế bào chân tóc và giảm phóng thích PGE2 — gợi ý khả năng bảo vệ tế bào nang tóc trước stress oxy hóa.',
					'limitation' => 'Báo cáo hội nghị (abstract), chưa phải bài báo bình duyệt đầy đủ; nghiên cứu tế bào, chưa có dữ liệu trên người.',
					'url'        => 'https://jidonline.org/article/S0022-202X(19)31148-0/fulltext',
					'source'     => 'JID 2019 abstract',
				),
			),
			'say'            => 'Chiết xuất rễ maca được nghiên cứu sớm về bảo vệ tế bào chân tóc trước stress oxy hóa.',
			'avoid'          => 'Không gọi maca là “DHT blocker” hay “chất kích mọc” — chưa có bằng chứng như vậy.',
			'cautions'       => 'Chiết xuất thực vật dùng ngoài da; ngừng dùng nếu xuất hiện kích ứng.',
		),
		'gung'      => array(
			'slug'           => 'gung',
			'name'           => 'Gừng',
			'inci'           => 'Zingiber Officinale (Ginger) Root Extract',
			'kind'           => 'botanical',
			'kind_label'     => 'Chiết xuất thực vật',
			'in_fit'         => true,
			'fit_products'   => array(
				'shampoo' => 'Active Shampoo Ginger',
			),
			'roles'          => array( 'da-dau', 'huong' ),
			'summary'        => 'Gừng vừa là linh hồn hương của dòng Ginger vừa là chiết xuất giàu hoạt chất chống oxy hóa (gingerol, shogaol). Vai trò chính trong công thức là cảm nhận da đầu và trải nghiệm hương — FIT không gọi gừng là chất điều trị.',
			'evidence_level' => 'E',
			'evidence_note'  => 'Gừng được nghiên cứu rộng về chống oxy hóa/kháng viêm nói chung, nhưng chưa có bằng chứng lâm sàng trực tiếp cho nang tóc hay rụng tóc. Trung thực về điều này là một phần của trang này.',
			'studies'        => array(),
			'say'            => 'Gừng đóng vai trò cảm nhận — hương ấm, tươi — và là chiết xuất giàu chất chống oxy hóa trong công thức.',
			'avoid'          => 'Không gọi gừng là “chất trị hói”, “chặn DHT” hay “kích mọc tóc”.',
			'cautions'       => 'Chiết xuất gừng có thể tạo cảm giác ấm nhẹ trên da; ngừng dùng nếu ngứa rát.',
		),

		/* --------------------------------------- reference (not in FIT) -- */
		'minoxidil' => array(
			'slug'           => 'minoxidil',
			'name'           => 'Minoxidil',
			'inci'           => 'Minoxidil',
			'kind'           => 'reference-drug',
			'kind_label'     => 'Thuốc — chất tham khảo',
			'in_fit'         => false,
			'fit_products'   => array(),
			'roles'          => array( 'nang-toc' ),
			'summary'        => 'Minoxidil là thuốc bôi điều trị rụng tóc kiểu androgenetic, hoạt động theo cơ chế khác hẳn DHT: hỗ trợ kéo dài pha mọc (anagen) và cải thiện tín hiệu/máu tại nang. Đây là chất tham khảo để so sánh — không có trong sản phẩm FIT.',
			'evidence_level' => 'A',
			'evidence_note'  => 'Bằng chứng lâm sàng vững với nhiều thập kỷ sử dụng. Đổi lại: phải dùng liên tục để duy trì kết quả — khi ngừng, phần tóc được thuốc hỗ trợ thường mất trong khoảng 3–4 tháng theo nhãn thuốc.',
			'studies'        => array(
				array(
					'year'       => 2021,
					'type'       => 'Tổng quan',
					'model'      => 'Review tổng hợp y văn',
					'finding'    => 'Minoxidil tác động qua nhiều con đường: chuyển hóa thành minoxidil sulfate tại nang, hỗ trợ kéo dài pha mọc và ảnh hưởng các tín hiệu tăng trưởng; hiệu quả phụ thuộc enzyme SULT1A của từng người.',
					'limitation' => 'Hiệu quả khác nhau giữa từng người; không phải thuốc cho mọi loại rụng tóc.',
					'url'        => 'https://pubmed.ncbi.nlm.nih.gov/34159872/',
					'source'     => 'PubMed 34159872',
				),
				array(
					'year'       => 2007,
					'type'       => 'Nghiên cứu thực hành',
					'model'      => 'Bệnh nhân AGA trong thực hành hằng ngày',
					'finding'    => 'Để duy trì bất kỳ lợi ích nào, minoxidil cần được dùng liên tục không ngừng; ngừng thuốc thì tiến trình rụng tóc nền tiếp tục.',
					'limitation' => 'Nghiên cứu trong bối cảnh thực hành, không phải so sánh công thức.',
					'url'        => 'https://pubmed.ncbi.nlm.nih.gov/17917938/',
					'source'     => 'PubMed 17917938',
				),
				array(
					'year'       => 2015,
					'type'       => 'Nhãn thuốc chính thức',
					'model'      => 'DailyMed (FDA label database)',
					'finding'    => 'Nhãn minoxidil ghi rõ: khi ngừng dùng, tiến trình rụng tóc bắt đầu lại và phần tóc mới mọc được rất có thể sẽ mất trong vòng ba đến bốn tháng.',
					'limitation' => 'Đây là thông tin nhãn thuốc cho dạng bôi; không áp cho mọi bối cảnh.',
					'url'        => 'https://dailymed.nlm.nih.gov/dailymed/fda/fdaDrugXsl.cfm?setid=c4a1790c-9487-4f16-b3cb-4eaf18e5984d',
					'source'     => 'DailyMed minoxidil label',
				),
			),
			'say'            => 'Minoxidil là thuốc có bằng chứng lâm sàng, nhưng chỉ duy trì kết quả khi còn dùng — đây là “phụ thuộc duy trì”, không phải nghiện.',
			'avoid'          => 'Không gọi minoxidil là “gây nghiện”, không nói tóc mọc từ minoxidil luôn yếu, không khuyên người đọc ngừng thuốc để đổi sang mỹ phẩm.',
			'cautions'       => 'Là thuốc; ai đang dùng hoặc cân nhắc nên trao đổi với bác sĩ da liễu. FIT không thay thế thuốc.',
		),
		'finasteride' => array(
			'slug'           => 'finasteride',
			'name'           => 'Finasteride',
			'inci'           => 'Finasteride',
			'kind'           => 'reference-drug',
			'kind_label'     => 'Thuốc kê đơn — chất tham khảo',
			'in_fit'         => false,
			'fit_products'   => array(),
			'roles'          => array( 'dht-pathway' ),
			'summary'        => 'Finasteride là thuốc kê đơn ức chế enzyme 5α-reductase — cắt đúng khâu tạo DHT. Đây là chuẩn đối chiếu khi nói về “DHT blocker” thật sự; không có trong mỹ phẩm và không có trong FIT.',
			'evidence_level' => 'A',
			'evidence_note'  => 'Bằng chứng lâm sàng mạnh cho rụng tóc androgenetic ở nam; là thuốc kê đơn với tác dụng phụ cần bác sĩ cân nhắc.',
			'studies'        => array(),
			'say'            => 'Khi nói “DHT blocker” theo nghĩa y khoa, finasteride là chuẩn tham chiếu vì nó ức chế trực tiếp enzyme tạo DHT.',
			'avoid'          => 'Không gợi ý người đọc tự dùng, không so sánh ngang hàng với mỹ phẩm.',
			'cautions'       => 'Thuốc kê đơn; quyết định thuộc về bác sĩ.',
		),
		'saw-palmetto' => array(
			'slug'           => 'saw-palmetto',
			'name'           => 'Saw Palmetto',
			'inci'           => 'Serenoa Repens Extract',
			'kind'           => 'reference-ingredient',
			'kind_label'     => 'Thực vật — chất tham khảo',
			'in_fit'         => false,
			'fit_products'   => array(),
			'roles'          => array( 'dht-pathway', 'nang-toc' ),
			'summary'        => 'Saw palmetto là chiết xuất thực vật được nghiên cứu nhiều nhất trong nhóm “DHT blocker tự nhiên”, với cơ chế giả thuyết ức chế nhẹ 5α-reductase. Chất tham khảo — hiện không có trong công thức FIT được công bố.',
			'evidence_level' => 'B',
			'evidence_note'  => 'Có một số thử nghiệm trên người nhưng quy mô nhỏ; hiệu quả thấp hơn nhiều so với thuốc ức chế 5α-reductase kê đơn.',
			'studies'        => array(
				array(
					'year'       => 2023,
					'type'       => 'Thử nghiệm ngẫu nhiên có đối chứng',
					'model'      => 'Người rụng tóc androgenetic, 16 tuần, dùng đường uống và bôi',
					'finding'    => 'Dầu saw palmetto chuẩn hóa giảm rụng tóc có ý nghĩa thống kê so với giả dược trong 16 tuần trong nghiên cứu của nhóm tác giả.',
					'limitation' => 'Quy mô nhỏ, thời gian ngắn, một sản phẩm công thức riêng; cần nghiên cứu độc lập lặp lại.',
					'url'        => 'https://pubmed.ncbi.nlm.nih.gov/38021422/',
					'source'     => 'PubMed 38021422',
				),
				array(
					'year'       => 2020,
					'type'       => 'Tổng quan hệ thống',
					'model'      => 'Review các nghiên cứu saw palmetto trong alopecia',
					'finding'    => 'Tổng quan ghi nhận saw palmetto nhìn chung dung nạp tốt và có tín hiệu cải thiện ở một số nghiên cứu, nhưng chất lượng bằng chứng còn hạn chế.',
					'limitation' => 'Các nghiên cứu gốc nhỏ, không đồng nhất; chưa đủ để kết luận hiệu quả chắc chắn.',
					'url'        => 'https://pmc.ncbi.nlm.nih.gov/articles/PMC7706486/',
					'source'     => 'PMC 7706486',
				),
			),
			'say'            => 'Saw palmetto là “DHT blocker tự nhiên” được nghiên cứu nhiều nhất, nhưng bằng chứng còn nhỏ và yếu hơn xa thuốc kê đơn.',
			'avoid'          => 'Không suy ra sản phẩm FIT có saw palmetto, không nói nó “hiệu quả như finasteride”.',
			'cautions'       => 'Chất tham khảo giáo dục; hiện không có trong công thức FIT được công bố.',
		),
		'rosemary'  => array(
			'slug'           => 'rosemary',
			'name'           => 'Tinh dầu Hương thảo (Rosemary)',
			'inci'           => 'Rosmarinus Officinalis Leaf Oil',
			'kind'           => 'reference-ingredient',
			'kind_label'     => 'Thực vật — chất tham khảo',
			'in_fit'         => false,
			'fit_products'   => array(),
			'roles'          => array( 'nang-toc', 'da-dau' ),
			'summary'        => 'Tinh dầu hương thảo nổi tiếng nhờ một thử nghiệm nhỏ so với minoxidil 2% trong 6 tháng. Đây là chất tham khảo hay được tìm kiếm cùng chủ đề DHT — không có trong công thức FIT được công bố.',
			'evidence_level' => 'B',
			'evidence_note'  => 'Chủ yếu một thử nghiệm trên người duy nhất; kết quả đáng chú ý nhưng chưa được lặp lại ở quy mô lớn.',
			'studies'        => array(
				array(
					'year'       => 2015,
					'type'       => 'Thử nghiệm trên người',
					'model'      => 'Người rụng tóc androgenetic, 6 tháng, so với minoxidil 2%',
					'finding'    => 'Nhóm dùng tinh dầu hương thảo có cải thiện mật độ tóc tương đương nhóm minoxidil 2% ở mốc 6 tháng trong nghiên cứu này.',
					'limitation' => 'Một nghiên cứu duy nhất, quy mô nhỏ; không có nghiên cứu lớn lặp lại — chưa thể xem là bằng chứng vững.',
					'url'        => 'https://pubmed.ncbi.nlm.nih.gov/25842469/',
					'source'     => 'PubMed 25842469',
				),
			),
			'say'            => 'Hương thảo có một thử nghiệm nhỏ đáng chú ý, nhưng cần thêm nghiên cứu trước khi kết luận.',
			'avoid'          => 'Không nói hương thảo “ngang minoxidil” như sự thật đã chốt, không suy ra FIT có hương thảo.',
			'cautions'       => 'Tinh dầu nguyên chất có thể kích ứng da nếu không pha loãng đúng.',
		),
	);
}

/**
 * Lookup one ingredient by slug.
 */
function fit_ingredient( $slug ) {
	$library = fit_ingredients_library();
	$slug    = (string) $slug;
	return isset( $library[ $slug ] ) ? $library[ $slug ] : null;
}

/**
 * Role labels shared by atlas filters and detail pages.
 */
function fit_ingredient_roles() {
	return array(
		'nang-toc'    => 'Nang tóc',
		'da-dau'      => 'Da đầu',
		'soi-toc'     => 'Sợi tóc',
		'dht-pathway' => 'Trục DHT',
		'huong'       => 'Hương & cảm nhận',
	);
}

/**
 * Product-step labels for the atlas.
 */
function fit_ingredient_product_steps() {
	return array(
		'shampoo'     => 'Active Shampoo',
		'conditioner' => 'Active Conditioner',
		'serum'       => 'Serum Phyto Boost',
	);
}

/**
 * URL of an ingredient detail page. Detail pages are child pages of
 * /thanh-phan/ in production (created editorially); the helper centralizes
 * the URL shape so templates never hard-code it.
 */
function fit_ingredient_url( $slug ) {
	return home_url( '/thanh-phan/' . trim( (string) $slug, '/' ) . '/' );
}
