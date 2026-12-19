<?php
/**
 * Template Name: FIT Pages — Thành phần
 * Ingredients page (/thanh-phan/). Structured copy is carried over verbatim
 * from page-thanh-phan.php — how to read each label, per-step notes, scents,
 * usage warnings and FAQ. No concentrations or results are stated beyond
 * that page. The editor body, when present, renders below as before.
 *
 * The Ingredient Atlas (bảng tra thành phần) sits directly after the hero:
 * a server-rendered evidence ledger built from inc/fit-ingredients-data.php
 * with live search/filter as progressive enhancement (assets/js/fit-atlas.js).
 * Reference entries (in_fit = false) never link out and are always labelled
 * as not present in FIT products.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();

$fia_ready   = function_exists( 'fit_ingredients_library' ) && function_exists( 'fit_ingredient_evidence_levels' ) && function_exists( 'fit_ingredient_roles' );
$fia_library = $fia_ready ? fit_ingredients_library() : array();
$fia_levels  = $fia_ready ? fit_ingredient_evidence_levels() : array();
$fia_roles   = $fia_ready ? fit_ingredient_roles() : array();
$fia_total   = count( $fia_library );
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-edition fit-ingredients-page fit-pages">
	<?php while ( have_posts() ) : the_post(); ?>
<?php fit_native_cut( 'hero' ); ?>
		<section class="fp-hero" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
			<div class="fit-container fp-hero__inner">
				<div>
					<?php fit_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<p class="fit-eyebrow">Thành phần &amp; nhãn sản phẩm</p>
					<h1><?php the_title(); ?></h1>
					<p class="fp-hero__lead">Mỗi chai FIT đều có danh sách thành phần riêng trên nhãn. Bảng tra thành phần ngay dưới đây giúp anh/chị tìm đúng chất đang quan tâm — kèm mức bằng chứng trung thực — rồi đọc đúng nhãn và đối chiếu trước khi chọn mua, thay vì suy ra công thức từ tên hương hay hình ảnh quảng cáo.</p>
				</div>
				<figure class="fp-hero__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/journal-textures.webp' ) ); ?>" alt="Kết cấu gel dầu gội, kem xả và serum FIT trên nền đá" fetchpriority="high" decoding="async">
				</figure>
			</div>
		</section>
<?php fit_native_cut( '+body' ); ?>
		<article <?php post_class( 'fit-container' ); ?>>

<?php fit_native_cut( 'intro' ); ?>
			<p class="fit-ingr-hero-caption" style="color:var(--fp-muted);font-size:var(--fit-fs-sm);max-width:68ch;margin:var(--fit-space-5) 0 0">Ba kết cấu trong một quy trình: dầu gội Active Shampoo, dầu xả Active Conditioner và serum Phyto Boost — mỗi chai đọc nhãn riêng.</p>

			<?php if ( $fia_total ) : ?>
<?php fit_native_cut( 'atlas' ); ?>
			<section class="fia-atlas" aria-labelledby="fia-atlas-title" data-fia-atlas>
				<header class="fia-head">
					<p class="fia-eyebrow">Thư viện bằng chứng</p>
					<h2 id="fia-atlas-title">Bảng tra thành phần</h2>
					<p class="fia-lead">Mỗi chất được xếp một mức bằng chứng từ A (nghiên cứu lâm sàng trên người) đến E (sử dụng truyền thống) — và trang này ghi rõ cả những gì bằng chứng <em>chưa</em> chứng minh được. Các chất ghi “Tham khảo” là chất ngoài công thức FIT, đưa vào để anh/chị đối chiếu khi đọc về rụng tóc và DHT.</p>
				</header>

				<div class="fia-toolbar" data-fia-toolbar>
					<div class="fia-search">
						<label for="fia-search-input">Tìm thành phần</label>
						<div class="fia-search__row">
							<?php echo fit_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<input type="search" id="fia-search-input" placeholder="Tìm caffeine, panthenol…" autocomplete="off" data-fia-search>
						</div>
					</div>
					<div class="fia-filters">
						<div class="fia-chipgroup" role="group" aria-label="Lọc theo nhóm chất">
							<p class="fia-chipgroup__label">Nhóm chất</p>
							<div class="fia-chipgroup__chips">
								<button type="button" class="fia-chip" data-fia-group="all" aria-pressed="true">Tất cả</button>
								<button type="button" class="fia-chip" data-fia-group="fit" aria-pressed="false">Trong sản phẩm FIT</button>
								<button type="button" class="fia-chip" data-fia-group="ref" aria-pressed="false">Chất tham khảo</button>
							</div>
						</div>
						<div class="fia-chipgroup" role="group" aria-label="Lọc theo vai trò">
							<p class="fia-chipgroup__label">Vai trò</p>
							<div class="fia-chipgroup__chips">
								<?php foreach ( $fia_roles as $fia_role_slug => $fia_role_label ) : ?>
									<button type="button" class="fia-chip" data-fia-role="<?php echo esc_attr( $fia_role_slug ); ?>" aria-pressed="false"><?php echo esc_html( $fia_role_label ); ?></button>
								<?php endforeach; ?>
							</div>
						</div>
						<p class="fia-filter-note">Khi chọn nhiều vai trò, bảng chỉ giữ lại các chất có đủ tất cả vai trò đã chọn.</p>
					</div>
				</div>

				<p class="fia-count" data-fia-count aria-live="polite"><?php echo esc_html( sprintf( 'Hiển thị %1$d trong %2$d chất', $fia_total, $fia_total ) ); ?></p>

				<div class="fia-table-wrap">
					<table class="fia-table">
						<caption class="fia-sr-only">Bảng tra thành phần: tên chất, vai trò, mức bằng chứng, nhóm và tóm tắt</caption>
						<thead>
							<tr>
								<th scope="col" class="fia-col-name">Thành phần</th>
								<th scope="col" class="fia-col-roles">Vai trò</th>
								<th scope="col" class="fia-col-ev">Bằng chứng</th>
								<th scope="col" class="fia-col-fit">Nhóm</th>
								<th scope="col" class="fia-col-summary">Tóm tắt</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $fia_library as $fia_slug => $fia_ing ) : ?>
								<?php
								$fia_in_fit     = ! empty( $fia_ing['in_fit'] );
								$fia_level      = isset( $fia_ing['evidence_level'] ) ? (string) $fia_ing['evidence_level'] : 'E';
								$fia_level_data = isset( $fia_levels[ $fia_level ] ) ? $fia_levels[ $fia_level ] : null;
								$fia_ing_roles  = array_intersect_key( array_flip( (array) $fia_ing['roles'] ), $fia_roles );
								$fia_role_keys  = implode( ' ', array_keys( $fia_ing_roles ) );
								$fia_search     = $fia_ing['name'] . ' ' . $fia_ing['inci'] . ' ' . $fia_ing['summary'];
								?>
								<tr class="fia-row <?php echo $fia_in_fit ? 'fia-row--fit' : 'fia-row--ref'; ?>" data-fia-entry="<?php echo esc_attr( $fia_slug ); ?>" data-fia-fit="<?php echo $fia_in_fit ? '1' : '0'; ?>" data-fia-roles="<?php echo esc_attr( $fia_role_keys ); ?>" data-fia-text="<?php echo esc_attr( $fia_search ); ?>">
									<th scope="row" class="fia-cell fia-cell--name">
										<?php if ( $fia_in_fit && 'publish' === ( get_page_by_path( 'thanh-phan/' . $fia_slug )->post_status ?? '' ) ) : ?>
											<a class="fia-link" href="<?php echo esc_url( fit_ingredient_url( $fia_slug ) ); ?>"><?php echo esc_html( $fia_ing['name'] ); ?></a>
										<?php else : ?>
											<span class="fia-name-plain"><?php echo esc_html( $fia_ing['name'] ); ?></span>
										<?php endif; ?>
										<?php if ( $fia_ing['inci'] !== $fia_ing['name'] ) : ?>
											<span class="fia-inci"><?php echo esc_html( $fia_ing['inci'] ); ?></span>
										<?php endif; ?>
										<span class="fia-kind"><?php echo esc_html( $fia_ing['kind_label'] ); ?></span>
										<?php if ( ! $fia_in_fit ) : ?>
											<span class="fia-refnote">Không có trong sản phẩm FIT</span>
										<?php endif; ?>
									</th>
									<td class="fia-cell fia-cell--roles">
										<?php if ( $fia_ing_roles ) : ?>
											<span class="fia-badges">
												<?php foreach ( array_keys( $fia_ing_roles ) as $fia_role_slug ) : ?>
													<span class="fia-role"><?php echo esc_html( $fia_roles[ $fia_role_slug ] ); ?></span>
												<?php endforeach; ?>
											</span>
										<?php endif; ?>
									</td>
									<td class="fia-cell fia-cell--ev">
										<?php if ( $fia_level_data ) : ?>
											<span class="fia-ev fia-ev--<?php echo esc_attr( strtolower( $fia_level ) ); ?>">
												<span class="fia-ev__letter"><?php echo esc_html( $fia_level ); ?></span>
												<span class="fia-ev__label"><?php echo esc_html( $fia_level_data['short'] ); ?></span>
											</span>
										<?php endif; ?>
									</td>
									<td class="fia-cell fia-cell--fit">
										<?php if ( $fia_in_fit ) : ?>
											<span class="fia-fitbadge fia-fitbadge--in">Trong FIT</span>
										<?php else : ?>
											<span class="fia-fitbadge fia-fitbadge--ref">Tham khảo</span>
										<?php endif; ?>
									</td>
									<td class="fia-cell fia-cell--summary">
										<p class="fia-summary"><?php echo esc_html( $fia_ing['summary'] ); ?></p>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<ul class="fia-cards">
					<?php foreach ( $fia_library as $fia_slug => $fia_ing ) : ?>
						<?php
						$fia_in_fit     = ! empty( $fia_ing['in_fit'] );
						$fia_level      = isset( $fia_ing['evidence_level'] ) ? (string) $fia_ing['evidence_level'] : 'E';
						$fia_level_data = isset( $fia_levels[ $fia_level ] ) ? $fia_levels[ $fia_level ] : null;
						$fia_ing_roles  = array_intersect_key( array_flip( (array) $fia_ing['roles'] ), $fia_roles );
						$fia_role_keys  = implode( ' ', array_keys( $fia_ing_roles ) );
						$fia_search     = $fia_ing['name'] . ' ' . $fia_ing['inci'] . ' ' . $fia_ing['summary'];
						?>
						<li class="fia-card <?php echo $fia_in_fit ? 'fia-card--fit' : 'fia-card--ref'; ?>" data-fia-entry="<?php echo esc_attr( $fia_slug ); ?>" data-fia-fit="<?php echo $fia_in_fit ? '1' : '0'; ?>" data-fia-roles="<?php echo esc_attr( $fia_role_keys ); ?>" data-fia-text="<?php echo esc_attr( $fia_search ); ?>">
							<header class="fia-card__head">
								<h3 class="fia-card__name">
									<?php if ( $fia_in_fit && 'publish' === ( get_page_by_path( 'thanh-phan/' . $fia_slug )->post_status ?? '' ) ) : ?>
										<a class="fia-link" href="<?php echo esc_url( fit_ingredient_url( $fia_slug ) ); ?>"><?php echo esc_html( $fia_ing['name'] ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $fia_ing['name'] ); ?>
									<?php endif; ?>
								</h3>
								<?php if ( $fia_level_data ) : ?>
									<span class="fia-ev fia-ev--<?php echo esc_attr( strtolower( $fia_level ) ); ?>">
										<span class="fia-ev__letter"><?php echo esc_html( $fia_level ); ?></span>
										<span class="fia-ev__label"><?php echo esc_html( $fia_level_data['short'] ); ?></span>
									</span>
								<?php endif; ?>
							</header>
							<p class="fia-card__inci"><?php echo esc_html( $fia_ing['inci'] !== $fia_ing['name'] ? $fia_ing['inci'] . ' · ' . $fia_ing['kind_label'] : $fia_ing['kind_label'] ); ?></p>
							<?php if ( ! $fia_in_fit ) : ?>
								<p class="fia-refnote">Chất tham khảo — không có trong sản phẩm FIT</p>
							<?php endif; ?>
							<div class="fia-card__meta">
								<?php if ( $fia_in_fit ) : ?>
									<span class="fia-fitbadge fia-fitbadge--in">Trong FIT</span>
								<?php else : ?>
									<span class="fia-fitbadge fia-fitbadge--ref">Tham khảo</span>
								<?php endif; ?>
								<?php foreach ( array_keys( $fia_ing_roles ) as $fia_role_slug ) : ?>
									<span class="fia-role"><?php echo esc_html( $fia_roles[ $fia_role_slug ] ); ?></span>
								<?php endforeach; ?>
							</div>
							<p class="fia-card__summary"><?php echo esc_html( $fia_ing['summary'] ); ?></p>
							<?php if ( $fia_in_fit && 'publish' === ( get_page_by_path( 'thanh-phan/' . $fia_slug )->post_status ?? '' ) ) : ?>
								<p class="fia-card__cta" aria-hidden="true">Xem trang chi tiết <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="fia-empty" data-fia-empty hidden>
					<p class="fia-empty__title">Không có chất nào khớp bộ lọc hiện tại.</p>
					<p class="fia-empty__hint">Thử từ khóa ngắn hơn, bỏ bớt vai trò đã chọn, hoặc quay lại toàn bộ bảng tra.</p>
					<button type="button" class="fia-reset" data-fia-reset>Xóa bộ lọc và tìm kiếm</button>
				</div>

				<aside class="fia-ladder" aria-labelledby="fia-ladder-title">
					<div class="fia-ladder__head">
						<h3 id="fia-ladder-title">Thang bằng chứng A–E</h3>
						<p class="fia-ladder__scale"><span>Mạnh nhất</span><span>Khiêm tốn dần</span></p>
					</div>
					<ol class="fia-ladder__steps">
						<?php foreach ( $fia_levels as $fia_lv => $fia_lv_data ) : ?>
							<li class="fia-ladder__step fia-ladder__step--<?php echo esc_attr( strtolower( $fia_lv ) ); ?>">
								<span class="fia-ev fia-ev--<?php echo esc_attr( strtolower( $fia_lv ) ); ?>">
									<span class="fia-ev__letter"><?php echo esc_html( $fia_lv ); ?></span>
									<span class="fia-ev__label"><?php echo esc_html( $fia_lv_data['short'] ); ?></span>
								</span>
								<span class="fia-ladder__name"><?php echo esc_html( $fia_lv_data['label'] ); ?></span>
								<span class="fia-ladder__note"><?php echo esc_html( $fia_lv_data['note'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ol>
					<p class="fia-ladder__honest">“Có nghiên cứu” không đồng nghĩa với “đã chứng minh hiệu quả” — mức bằng chứng cho biết chất đã được nghiên cứu <em>ở đâu và tới đâu</em>, không phải lời hứa về kết quả khi gội trên đầu. Đó là lý do FIT in rõ cả giới hạn của từng nghiên cứu.</p>
				</aside>
			</section>
			<?php endif; ?>

<?php fit_native_cut( 'steps' ); ?>
			<section class="fit-ingr-section" aria-labelledby="fit-ingr-steps-title">
				<h2 id="fit-ingr-steps-title">Đọc nhãn theo ba bước</h2>
				<ol class="fit-ingr-steps">
					<li>
						<h3>Mặt trước: tên, dòng hương, dung tích</h3>
						<p>Đọc đúng tên sản phẩm và phiên bản: “Active Shampoo” là dầu gội, “Active Conditioner” là dầu xả, “Phyto Boost” là serum. Hai chai cùng ghi Ginger vẫn là hai bước dùng khác nhau; cả bộ FIT đều 250&nbsp;ml/chai.</p>
					</li>
					<li>
						<h3>Mục Ingredients: tìm đúng cách viết</h3>
						<p>Tìm mục “Ingredients” hoặc “Thành phần” và đúng tên chất bạn đang hỏi (ví dụ: Panthenol, Caffeine). Tên mùi Ginger hay Oudwood không thay bảng INCI và không cho biết nồng độ của từng thành phần.</p>
					</li>
					<li>
						<h3>Hướng dẫn và lưu ý của đúng chai đó</h3>
						<p>Mỗi chai có cách dùng và lưu ý riêng. Khi dùng theo bộ, không áp hướng dẫn của dầu gội hay dầu xả cho serum — và ghi đủ tên trên nhãn khi nhờ FIT đối chiếu giúp.</p>
					</li>
				</ol>
			</section>

<?php fit_native_cut( 'lines' ); ?>
			<section class="fit-ingr-section" aria-labelledby="fit-ingr-lines-title">
				<h2 id="fit-ingr-lines-title">Điểm thành phần theo từng bước chăm sóc</h2>
				<div class="fit-ingr-lines">
					<article class="fit-ingr-line">
						<figure><img src="<?php echo esc_url( fit_asset_url( 'images/product-shampoo.webp' ) ); ?>" alt="Chai dầu gội FIT Active Shampoo" loading="lazy" decoding="async"></figure>
						<div>
							<h3>Bước 1 · Gội — Active Shampoo</h3>
							<p>Trong công thức Active Shampoo Ginger, FIT giới thiệu <strong>gừng, caffeine, panthenol (vitamin B5) và chiết xuất rễ maca</strong>. Khi chọn chai, hãy tìm đúng các tên này trong danh sách Ingredients trên nhãn thay vì chỉ dựa vào tên hương.</p>
							<p><a class="fit-text-link" href="<?php echo esc_url( fit_group_product_url( 'shampoo' ) ); ?>">Xem Active Shampoo <?php echo fit_icon( 'arrow' ); ?></a></p>
						</div>
					</article>
					<article class="fit-ingr-line">
						<figure><img src="<?php echo esc_url( fit_asset_url( 'images/product-conditioner.webp' ) ); ?>" alt="Chai dầu xả FIT Active Conditioner" loading="lazy" decoding="async"></figure>
						<div>
							<h3>Bước 2 · Xả — Active Conditioner</h3>
							<p>Dầu xả dùng sau bước gội và có danh sách thành phần riêng trên từng chai. Hãy đối chiếu INCI của đúng chai conditioner bạn chọn (Ginger hoặc Oudwood) — đừng dùng danh sách của dầu gội để suy ra thành phần của dầu xả.</p>
							<p><a class="fit-text-link" href="<?php echo esc_url( fit_group_product_url( 'conditioner' ) ); ?>">Xem Active Conditioner <?php echo fit_icon( 'arrow' ); ?></a></p>
						</div>
					</article>
					<article class="fit-ingr-line">
						<figure><img src="<?php echo esc_url( fit_asset_url( 'images/product-serum.webp' ) ); ?>" alt="Chai serum FIT Phyto Boost" loading="lazy" decoding="async"></figure>
						<div>
							<h3>Bước 3 · Dưỡng — Serum Phyto Boost</h3>
							<p>Serum là bước dưỡng sau gội và xả, với hướng dẫn dùng riêng trên chai. Đọc kỹ cách dùng, lưu ý và danh sách thành phần của Phyto Boost thay vì áp dụng hướng dẫn của hai chai còn lại trong bộ.</p>
							<p><a class="fit-text-link" href="<?php echo esc_url( fit_group_product_url( 'serum' ) ); ?>">Xem Serum Phyto Boost <?php echo fit_icon( 'arrow' ); ?></a></p>
						</div>
					</article>
				</div>
			</section>

<?php fit_native_cut( 'scent' ); ?>
			<section class="fit-ingr-section" aria-labelledby="fit-ingr-scent-title">
				<h2 id="fit-ingr-scent-title">Gừng và Trầm: khác hương, cùng quy trình</h2>
				<p>Gừng và Trầm Hương là hai phiên bản hương của cùng một quy trình gội — xả — dưỡng. Tên hương cho biết mùi bạn sẽ ngửi thấy, không thay cho bảng INCI; hãy đọc thành phần trên đúng chai của từng phiên bản.</p>
				<div class="fit-ingr-scents">
					<figure>
						<img src="<?php echo esc_url( fit_asset_url( 'images/aroma-ginger.webp' ) ); ?>" alt="Dầu gội FIT hương Gừng cùng củ gừng tươi" loading="lazy" decoding="async">
						<figcaption><strong>Hương Gừng</strong><span>Cay ấm, tươi mới</span></figcaption>
					</figure>
					<figure>
						<img src="<?php echo esc_url( fit_asset_url( 'images/aroma-oudwood.webp' ) ); ?>" alt="Bộ gội xả FIT hương Trầm và gỗ trầm" loading="lazy" decoding="async">
						<figcaption><strong>Trầm Hương</strong><span>Gỗ trầm lắng, thư thái</span></figcaption>
					</figure>
				</div>
				<p><a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh Gừng và Trầm <?php echo fit_icon( 'arrow' ); ?></a></p>
			</section>

<?php fit_native_cut( 'notes' ); ?>
			<section class="fit-ingr-section" aria-labelledby="fit-ingr-notes-title">
				<h2 id="fit-ingr-notes-title">Lưu ý khi sử dụng và bảo quản</h2>
				<ul class="fit-ingr-notes">
					<li><strong>Đọc nhãn trước mỗi lần dùng</strong> — đặc biệt khi chuyển sang phiên bản hương khác hoặc chai mới.</li>
					<li><strong>Tránh tiếp xúc trực tiếp với mắt</strong>; nếu sản phẩm dính vào mắt, rửa kỹ bằng nước sạch.</li>
					<li><strong>Ngừng dùng và hỏi FIT</strong> nếu xuất hiện kích ứng, ngứa rát bất thường khi sử dụng.</li>
					<li><strong>Để xa tầm tay trẻ em</strong>, bảo quản nơi khô ráo, thoáng mát, tránh ánh nắng trực tiếp.</li>
					<li><strong>Đối chiếu phiên bản và dung tích</strong> nếu thông tin trên web khác với chai thực tế trước khi chọn mua.</li>
				</ul>
			</section>

<?php fit_native_cut( 'faq' ); ?>
			<section class="fit-ingr-section" aria-labelledby="fit-ingr-faq-title">
				<h2 id="fit-ingr-faq-title">Câu hỏi thường gặp</h2>
				<div class="fit-accordion">
					<details>
						<summary>INCI là gì? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>INCI là cách liệt kê thành phần bằng tên khoa học quốc tế trên nhãn mỹ phẩm. Tìm đúng tên viết trong INCI (ví dụ Panthenol, Caffeine) thay vì tìm theo tên gọi thông thường hay tên hương.</p>
					</details>
					<details>
						<summary>Thứ tự thành phần trên nhãn nói lên điều gì? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>Thành phần thường được liệt kê theo thứ tự giảm dần về hàm lượng trong công thức. Thứ tự giúp so sánh tương đối giữa các chất trong cùng một chai, nhưng không cho biết con số nồng độ chính xác.</p>
					</details>
					<details>
						<summary>Thấy Panthenol hay Caffeine trên nhãn có nghĩa là nồng độ bao nhiêu? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>Việc một chất có mặt trong danh sách không cho biết nồng độ hay một kết quả cụ thể. FIT không công bố nồng độ từng thành phần trên website — hãy đối chiếu danh sách trên đúng chai bạn chọn.</p>
					</details>
					<details>
						<summary>Công thức có thể thay đổi giữa các phiên bản không? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>Nhà sản xuất có thể điều chỉnh công thức theo từng phiên bản. Nếu thông tin trên website và chai thực tế khác nhau, hãy đối chiếu lại tên, phiên bản, dung tích và hỏi FIT trước khi chọn mua.</p>
					</details>
					<details>
						<summary>Tôi nhạy cảm với hương liệu thì cần đọc kỹ phần nào? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>Đọc toàn bộ danh sách Ingredients và mục lưu ý trên đúng chai, chọn phiên bản hương phù hợp và ngừng dùng nếu xuất hiện kích ứng. Khi cần tư vấn thêm, gửi ảnh mặt sau chai cho FIT qua Zalo để được đối chiếu giúp.</p>
					</details>
				</div>
			</section>

			<p class="fit-ingr-disclaimer">Thông tin trên trang này chỉ để tham khảo cách đọc nhãn. Danh sách thành phần, hướng dẫn dùng và lưu ý in trên chai tại thời điểm mua là thông tin chuẩn cuối cùng.</p>

			<?php if ( trim( (string) get_the_content() ) ) : ?>
<?php fit_native_cut( 'content' ); ?>
				<div class="fe-story fe-story--contact">
					<aside class="fe-aside"><nav aria-label="Mục lục"></nav></aside>
					<div class="fe-text fit-prose"><?php the_content(); ?></div>
				</div>
			<?php endif; ?>
<?php fit_native_cut( '-body' ); ?>
		</article>
<?php fit_native_cut( 'help' ); ?>
		<?php get_template_part( 'template-parts/help-band' ); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
