<?php
/**
 * Ingredient detail pages — child pages of /thanh-phan/ (e.g. /thanh-phan/caffeine/).
 *
 * One data-driven template renders whichever ingredient the child page slug
 * names in the evidence library (inc/fit-ingredients-data.php). The library
 * separates what the evidence shows from what it does NOT show, so this
 * template always prints both: every study carries its limitation, the
 * say/avoid panel is a first-class section and reference entries
 * (in_fit = false) are labelled as not present in FIT products.
 * Unknown slugs degrade to a polite note plus the editor body — no fatal.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-pages fit-ingredient-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$fid_slug      = (string) get_post_field( 'post_name', get_queried_object_id() );
		$fid_ing       = fit_ingredient( $fid_slug );
		$fid_levels    = fit_ingredient_evidence_levels();
		$fid_roles_all = fit_ingredient_roles();
		$fid_steps     = fit_ingredient_product_steps();
		$fid_atlas_url = home_url( '/thanh-phan/' );
		?>

		<?php if ( is_array( $fid_ing ) ) : ?>
			<?php
			$fid_level      = isset( $fid_ing['evidence_level'] ) ? strtoupper( (string) $fid_ing['evidence_level'] ) : '';
			$fid_level_data = isset( $fid_levels[ $fid_level ] ) ? $fid_levels[ $fid_level ] : null;
			$fid_in_fit     = ! empty( $fid_ing['in_fit'] );
			$fid_products   = isset( $fid_ing['fit_products'] ) && is_array( $fid_ing['fit_products'] ) ? $fid_ing['fit_products'] : array();
			$fid_studies    = isset( $fid_ing['studies'] ) && is_array( $fid_ing['studies'] ) ? $fid_ing['studies'] : array();
			$fid_role_names = array();
			foreach ( (array) ( isset( $fid_ing['roles'] ) ? $fid_ing['roles'] : array() ) as $fid_role ) {
				$fid_role_names[] = isset( $fid_roles_all[ $fid_role ] ) ? $fid_roles_all[ $fid_role ] : (string) $fid_role;
			}
			$fid_related = array();
			foreach ( fit_ingredients_library() as $fid_rel_slug => $fid_rel ) {
				if ( $fid_rel_slug !== $fid_slug && ! empty( $fid_rel['in_fit'] ) ) {
					$fid_related[ $fid_rel_slug ] = $fid_rel;
				}
			}
			?>

<?php fit_native_cut( 'section49' ); ?>
			<section class="fid-hero" aria-labelledby="fid-title">
				<div class="fit-container fid-hero__grid">
					<div class="fid-hero__intro">
						<?php
						fit_breadcrumbs(
							array(
								array( 'Kiến thức', home_url( '/kien-thuc/' ) ),
								array( 'Thành phần', $fid_atlas_url ),
								array( $fid_ing['name'], null ),
							)
						);
						?>
						<p class="fid-eyebrow">Thư viện thành phần</p>
						<h1 id="fid-title" class="fid-hero__title">
							<?php echo esc_html( $fid_ing['name'] ); ?>
							<svg class="fid-hero__spark" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M20 4c1.2 8.2 2.6 10.4 5.5 12.6 2.4 1.8 6.3 2.6 10.5 3.2-8.4 1.3-10.7 2.9-12.8 6.3-1.5 2.5-2.2 6-2.9 9.9-1.5-8.4-3.1-10.8-6-12.9-2.3-1.7-6-2.4-10.1-3 8.3-1.4 10.4-3.1 12.4-6.6C17.6 10.9 18.6 7.4 20 4Z" fill="none"/></svg>
						</h1>
						<p class="fid-hero__meta">
							<?php if ( ! empty( $fid_ing['inci'] ) ) : ?>
								<span class="fid-inci"><span class="fid-inci__label">INCI</span> <?php echo esc_html( $fid_ing['inci'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $fid_ing['kind_label'] ) ) : ?>
								<span class="fid-kind"><?php echo esc_html( $fid_ing['kind_label'] ); ?></span>
							<?php endif; ?>
							<?php if ( $fid_level_data ) : ?>
								<span class="fid-level fid-level--<?php echo esc_attr( strtolower( $fid_level ) ); ?>"><b><?php echo esc_html( $fid_level ); ?></b> <?php echo esc_html( $fid_level_data['short'] ); ?></span>
							<?php endif; ?>
						</p>
						<?php if ( ! empty( $fid_ing['summary'] ) ) : ?>
							<p class="fid-hero__lead"><?php echo esc_html( $fid_ing['summary'] ); ?></p>
						<?php endif; ?>
					</div>

					<aside class="fid-plate" aria-label="<?php echo esc_attr( 'Hồ sơ nhanh: ' . $fid_ing['name'] ); ?>">
						<span class="fid-plate__ghost" aria-hidden="true"><?php echo esc_html( mb_substr( (string) $fid_ing['name'], 0, 1 ) ); ?></span>
						<p class="fid-plate__caption">Hồ sơ chất</p>
						<dl class="fid-plate__rows">
							<?php if ( ! empty( $fid_ing['inci'] ) ) : ?>
								<div class="fid-plate__row">
									<dt>Tên INCI</dt>
									<dd class="fid-plate__inci"><?php echo esc_html( $fid_ing['inci'] ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $fid_ing['kind_label'] ) ) : ?>
								<div class="fid-plate__row">
									<dt>Phân loại</dt>
									<dd><?php echo esc_html( $fid_ing['kind_label'] ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( $fid_role_names ) : ?>
								<div class="fid-plate__row">
									<dt>Vai trò</dt>
									<dd><?php echo esc_html( implode( ' · ', $fid_role_names ) ); ?></dd>
								</div>
							<?php endif; ?>
							<div class="fid-plate__row">
								<dt>Trong công thức FIT</dt>
								<dd><?php echo $fid_in_fit ? esc_html( 'Có' ) : esc_html( 'Không — chất tham khảo' ); ?></dd>
							</div>
							<?php if ( $fid_level_data ) : ?>
								<div class="fid-plate__row fid-plate__row--scale">
									<dt>Mức bằng chứng</dt>
									<dd>
										<ol class="fid-scale" aria-label="<?php echo esc_attr( 'Mức ' . $fid_level . ' trên thang bằng chứng A đến E, A mạnh nhất' ); ?>">
											<?php foreach ( array_keys( $fid_levels ) as $fid_scale_letter ) : ?>
												<li class="fid-scale__cell fid-scale__cell--<?php echo esc_attr( strtolower( $fid_scale_letter ) ); ?><?php echo $fid_scale_letter === $fid_level ? ' is-current' : ''; ?>"<?php echo $fid_scale_letter === $fid_level ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $fid_scale_letter ); ?></li>
											<?php endforeach; ?>
										</ol>
										<span class="fid-scale__note">A mạnh nhất · E tham khảo</span>
									</dd>
								</div>
							<?php endif; ?>
						</dl>
					</aside>
				</div>
			</section>

<?php fit_native_cut( 'section126' ); ?>
			<section class="fid-section fid-infit" aria-labelledby="fid-infit-title">
				<div class="fit-container">
					<header class="fid-section-head">
						<p class="fid-eyebrow">Trong sản phẩm FIT</p>
						<h2 id="fid-infit-title">Có trong FIT không</h2>
					</header>
					<?php if ( $fid_in_fit && $fid_products ) : ?>
						<div class="fid-infit__card fid-infit__card--yes">
							<p class="fid-infit__verdict"><span class="fid-infit__mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3.2c4.9.2 8.6 4.3 8.6 9 0 4.9-4 8.8-8.8 8.8-4.7 0-8.6-3.8-8.6-8.7 0-5 4-9 8.8-9.1Z" fill="none"/><path d="m8.2 12.3 2.6 2.7 5-5.4" fill="none"/></svg></span> Có — <?php echo esc_html( $fid_ing['name'] ); ?> hiện có trong công thức FIT được công bố, ở <?php echo 1 === count( $fid_products ) ? 'sản phẩm' : 'các sản phẩm'; ?> sau:</p>
							<ul class="fid-products">
								<?php foreach ( $fid_products as $fid_step => $fid_product_name ) : ?>
									<?php
									$fid_step_label = isset( $fid_steps[ $fid_step ] ) ? $fid_steps[ $fid_step ] : (string) $fid_step;
									?>
									<li class="fid-product">
										<div class="fid-product__info">
											<span class="fid-product__step"><?php echo esc_html( $fid_step_label ); ?></span>
											<span class="fid-product__name"><?php echo esc_html( $fid_product_name ); ?></span>
										</div>
										<a class="fid-product__link" href="<?php echo esc_url( fit_group_product_url( $fid_step ) ); ?>">Xem <?php echo esc_html( $fid_step_label ); ?> <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
									</li>
								<?php endforeach; ?>
							</ul>
							<p class="fid-infit__note">FIT không công bố nồng độ từng thành phần — hãy đối chiếu danh sách Ingredients trên đúng chai bạn chọn.</p>
						</div>
					<?php else : ?>
						<div class="fid-infit__card fid-infit__card--ref">
							<p class="fid-infit__verdict fid-infit__verdict--ref"><span class="fid-infit__mark fid-infit__mark--ref" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.6" fill="none"/><path d="M12 8v5" fill="none"/><path d="M12 16.2h.01" fill="none"/></svg></span> Chất tham khảo — hiện không có trong công thức FIT được công bố.</p>
							<p class="fid-infit__ref-note">Trang này thuộc thư viện thành phần mở của FIT: chất được đưa vào để so sánh và hiểu bối cảnh nghiên cứu, không phải thành phần trong sản phẩm FIT.</p>
							<p class="fid-infit__ref-back"><a class="fid-textlink" href="<?php echo esc_url( $fid_atlas_url ); ?>">Xem các chất có trong công thức FIT <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>
						</div>
					<?php endif; ?>
				</div>
			</section>

<?php fit_native_cut( 'section161' ); ?>
			<section class="fid-section fid-evidence" aria-labelledby="fid-evidence-title">
				<div class="fit-container">
					<header class="fid-section-head">
						<p class="fid-eyebrow">Thang bằng chứng từ A đến E</p>
						<h2 id="fid-evidence-title">Bằng chứng nghiên cứu</h2>
					</header>

					<?php if ( $fid_level_data ) : ?>
						<div class="fid-evidence__explainer">
							<p class="fid-evidence__level-line"><span class="fid-level fid-level--<?php echo esc_attr( strtolower( $fid_level ) ); ?>"><b><?php echo esc_html( $fid_level ); ?></b> <?php echo esc_html( $fid_level_data['short'] ); ?></span> <strong><?php echo esc_html( $fid_level_data['label'] ); ?></strong></p>
							<p class="fid-evidence__level-note"><?php echo esc_html( $fid_level_data['note'] ); ?></p>
							<?php if ( ! empty( $fid_ing['evidence_note'] ) && $fid_studies ) : ?>
								<p class="fid-evidence__note"><?php echo esc_html( $fid_ing['evidence_note'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php elseif ( ! empty( $fid_ing['evidence_note'] ) && $fid_studies ) : ?>
						<div class="fid-evidence__explainer">
							<p class="fid-evidence__note fid-evidence__note--solo"><?php echo esc_html( $fid_ing['evidence_note'] ); ?></p>
						</div>
					<?php endif; ?>

					<?php if ( $fid_studies ) : ?>
						<ol class="fid-studies">
							<?php $fid_study_no = 0; ?>
							<?php foreach ( $fid_studies as $fid_study ) : ?>
								<?php $fid_study_no++; ?>
								<li class="fid-study">
									<article class="fid-study__card">
										<?php
										$fid_chip_bits = array();
										if ( ! empty( $fid_study['year'] ) ) {
											$fid_chip_bits[] = (string) $fid_study['year'];
										}
										if ( ! empty( $fid_study['type'] ) ) {
											$fid_chip_bits[] = (string) $fid_study['type'];
										}
										?>
										<header class="fid-study__head">
											<span class="fid-study__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) $fid_study_no, 2, '0', STR_PAD_LEFT ) ); ?></span>
											<?php if ( $fid_chip_bits ) : ?>
												<span class="fid-study__chip"><?php echo esc_html( implode( ' · ', $fid_chip_bits ) ); ?></span>
											<?php endif; ?>
										</header>
										<?php if ( ! empty( $fid_study['model'] ) ) : ?>
											<p class="fid-study__model"><span>Mô hình</span><?php echo esc_html( $fid_study['model'] ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $fid_study['finding'] ) ) : ?>
											<p class="fid-study__finding"><?php echo esc_html( $fid_study['finding'] ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $fid_study['limitation'] ) ) : ?>
											<p class="fid-study__limit"><span>Giới hạn</span><?php echo esc_html( $fid_study['limitation'] ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $fid_study['url'] ) && ! empty( $fid_study['source'] ) ) : ?>
											<footer class="fid-study__foot">
												<a class="fid-study__source" href="<?php echo esc_url( $fid_study['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $fid_study['source'] ); ?><span class="fid-study__ext" aria-hidden="true">↗</span></a>
											</footer>
										<?php endif; ?>
									</article>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php else : ?>
						<div class="fid-evidence__empty">
							<p class="fid-evidence__empty-lead">Chưa có nghiên cứu trực tiếp nào được liệt kê cho chất này — đây cũng là thông tin quan trọng.</p>
							<?php if ( ! empty( $fid_ing['evidence_note'] ) ) : ?>
								<p class="fid-evidence__empty-note"><?php echo esc_html( $fid_ing['evidence_note'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<?php if ( ! empty( $fid_ing['say'] ) || ! empty( $fid_ing['avoid'] ) ) : ?>
<?php fit_native_cut( 'section234' ); ?>
				<section class="fid-section fid-honesty" aria-labelledby="fid-honesty-title">
					<div class="fit-container">
						<header class="fid-section-head">
							<p class="fid-eyebrow">Cam kết trung thực</p>
							<h2 id="fid-honesty-title">FIT nói thế nào — và không nói thế nào</h2>
						</header>
						<div class="fid-honesty__panel<?php echo empty( $fid_ing['say'] ) || empty( $fid_ing['avoid'] ) ? ' fid-honesty__panel--single' : ''; ?>">
							<?php if ( ! empty( $fid_ing['say'] ) ) : ?>
								<div class="fid-honesty__col fid-honesty__col--say">
									<h3><svg class="fid-honesty__icon fid-honesty__icon--say" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="8.8" fill="none"/><path d="m8.1 12.4 2.7 2.8 5.2-5.6" fill="none"/></svg> Những gì FIT nói</h3>
									<p><?php echo esc_html( $fid_ing['say'] ); ?></p>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $fid_ing['avoid'] ) ) : ?>
								<div class="fid-honesty__col fid-honesty__col--avoid">
									<h3><svg class="fid-honesty__icon fid-honesty__icon--avoid" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="8.8" fill="none"/><path d="M8 12h8" fill="none"/></svg> Những gì FIT không nói</h3>
									<p><?php echo esc_html( $fid_ing['avoid'] ); ?></p>
								</div>
							<?php endif; ?>
							<p class="fid-honesty__foot">Hai cột này luôn đi cùng nhau trên mọi trang chất của FIT — điều có bằng chứng nói rõ, điều chưa có bằng chứng không nói quá.</p>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $fid_ing['cautions'] ) ) : ?>
				<div class="fit-container">
					<aside class="fid-caution" aria-label="Lưu ý khi dùng">
						<svg class="fid-caution__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 4c.9 5.9 1.8 7.4 4 9 1.7 1.3 4.4 1.9 7.3 2.3-5.9 1-7.5 2.1-9 4.5-1 1.8-1.6 4.3-2 7-1.1-6-2.3-7.7-4.3-9.2-1.6-1.2-4.2-1.7-7-2.1 5.8-1 7.3-2.2 8.7-4.7C10.7 9 11.4 6.5 12 4Z" fill="none"/></svg>
						<p><strong>Lưu ý.</strong> <?php echo esc_html( $fid_ing['cautions'] ); ?></p>
					</aside>
				</div>
			<?php endif; ?>

			<?php if ( $fid_related ) : ?>
<?php fit_native_cut( 'section269' ); ?>
				<section class="fid-section fid-related" aria-labelledby="fid-related-title">
					<div class="fit-container">
						<header class="fid-section-head">
							<div>
								<p class="fid-eyebrow">Đọc tiếp</p>
								<h2 id="fid-related-title">Thành phần khác trong thư viện</h2>
							</div>
						</header>
						<ul class="fid-related__chips">
							<?php foreach ( $fid_related as $fid_rel_slug => $fid_rel ) : ?>
								<li><a class="fid-chip" href="<?php echo esc_url( fit_ingredient_url( $fid_rel_slug ) ); ?>"><?php echo esc_html( $fid_rel['name'] ); ?> <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</section>
			<?php endif; ?>

<?php fit_native_cut( 'section286' ); ?>
			<section class="fid-next" aria-labelledby="fid-next-title">
				<div class="fit-container">
					<p class="fid-back"><a class="fid-textlink" href="<?php echo esc_url( $fid_atlas_url ); ?>"><span aria-hidden="true">←</span> Về bảng tra thành phần</a></p>
					<div class="fid-next__strip">
						<div class="fid-next__intro">
							<p class="fid-eyebrow fid-eyebrow--light">Bước tiếp theo</p>
							<h2 id="fid-next-title">Hiểu chất xong, chọn đúng bước chăm sóc</h2>
							<p>Đọc thêm trong Kiến thức FIT, hoặc trả lời ba câu hỏi ngắn để xem quy trình nào hợp với tóc và da đầu của bạn.</p>
						</div>
						<div class="fid-next__links">
							<a class="fid-next__link" href="<?php echo esc_url( home_url( '/kien-thuc/' ) ); ?>">
								<span class="fid-next__link-title">Kiến thức chăm sóc tóc <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="fid-next__link-desc">Bài viết ngắn, dễ đối chiếu trước khi dùng.</span>
							</a>
							<a class="fid-next__link fid-next__link--quiz" href="<?php echo esc_url( fit_page_url( 'chon-san-pham' ) ); ?>">
								<span class="fid-next__link-title">Làm trắc nghiệm chọn sản phẩm <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="fid-next__link-desc">Ba câu hỏi ngắn về tóc và da đầu của bạn.</span>
							</a>
						</div>
					</div>
				</div>
			</section>

		<?php else : ?>

<?php fit_native_cut( 'section311' ); ?>
			<section class="fid-hero fid-hero--missing" aria-labelledby="fid-title">
				<div class="fit-container fid-hero__intro">
					<?php
					fit_breadcrumbs(
						array(
							array( 'Kiến thức', home_url( '/kien-thuc/' ) ),
							array( 'Thành phần', $fid_atlas_url ),
							array( get_the_title(), null ),
						)
					);
					?>
					<p class="fid-eyebrow">Thư viện thành phần</p>
					<h1 id="fid-title" class="fid-hero__title"><?php the_title(); ?></h1>
					<p class="fid-hero__lead">Chất này chưa có trong thư viện thành phần của FIT. Trang vẫn giữ nguyên nội dung biên tập bên dưới; trong lúc chờ cập nhật, anh/chị có thể tra các chất đã có hồ sơ đầy đủ trong bảng tra.</p>
					<p class="fid-back"><a class="fid-textlink" href="<?php echo esc_url( $fid_atlas_url ); ?>"><span aria-hidden="true">←</span> Về bảng tra thành phần</a></p>
				</div>
			</section>

		<?php endif; ?>

		<?php if ( trim( (string) get_the_content() ) ) : ?>
			<div class="fit-container fid-body">
				<div class="fit-prose"><?php the_content(); ?></div>
			</div>
		<?php endif; ?>

	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
