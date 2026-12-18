/**
 * Editor registration for the dynamic fit/products block.
 * Plain script (no build step): uses wp.* globals available in the
 * block editor. The frontend output is server-rendered; save() returns
 * null so the block stays dynamic and always shows live WooCommerce data.
 */
( function ( wp ) {
	'use strict';
	if ( ! wp || ! wp.blocks || ! wp.element ) {
		return;
	}
	var el = wp.element.createElement;
	var __ = ( wp.i18n && wp.i18n.__ ) || function ( text ) { return text; };
	var ServerSideRender =
		( wp.serverSideRender && wp.serverSideRender.default ) ||
		( wp.blockEditor && wp.blockEditor.ServerSideRender ) ||
		null;

	var attributes = {
		heading: { type: 'string', default: 'Sản phẩm FIT' },
		source: { type: 'string', enum: [ 'featured', 'catalog', 'category', 'manual' ], default: 'featured' },
		category: { type: 'string', default: '' },
		products: { type: 'array', items: { type: 'number' }, default: [] },
		columns: { type: 'number', default: 3, minimum: 1, maximum: 4 },
		limit: { type: 'number', default: 6, minimum: 1, maximum: 24 },
		order: { type: 'string', enum: [ 'keepThickFirst', 'priceAsc', 'priceDesc', 'titleAsc' ], default: 'keepThickFirst' },
		showDescription: { type: 'boolean', default: true },
		showBadges: { type: 'boolean', default: true },
		showViewAll: { type: 'boolean', default: true },
		align: { type: 'string', default: 'wide' },
	};

	function getOptions() {
		var localized = window.FIT_SHOP_EDITOR || {};
		return Array.isArray( localized.productOptions ) ? localized.productOptions : [];
	}

	wp.blocks.registerBlockType( 'fit/products', {
		title: __( 'Sản phẩm FIT', 'fit-shop' ),
		description: __( 'Danh sách sản phẩm FIT từ WooCommerce. Mặc định Serum Phyto Boost đứng đầu.' , 'fit-shop' ),
		icon: 'products',
		category: 'widgets',
		keywords: [ 'fit', 'woocommerce', 'phyto-boost' ],
		attributes: attributes,
		supports: { align: [ 'wide', 'full' ], html: false, anchor: true, className: true },
		edit: function ( props ) {
			var attrs = props.attributes;
			var setAttr = props.setAttributes;
			var controls = [];

			if ( wp.blockEditor && wp.blockEditor.InspectorControls && wp.components ) {
				var Components = wp.components;
				var InspectorControls = wp.blockEditor.InspectorControls;

				controls.push( el(
					InspectorControls,
					{ key: 'inspector' },
					el( Components.PanelBody, { title: __( 'Sản phẩm FIT', 'fit-shop' ) },
						el( Components.TextControl, {
							label: __( 'Tiêu đề mục', 'fit-shop' ),
							value: attrs.heading || '',
							onChange: function ( value ) { setAttr( { heading: value } ); },
						} ),
						el( Components.SelectControl, {
							label: __( 'Nguồn sản phẩm', 'fit-shop' ),
							value: attrs.source,
							options: [
								{ value: 'featured', label: __( 'Kệ nổi bật trang chủ — Serum, Gừng, Trầm', 'fit-shop' ) },
								{ value: 'catalog', label: __( 'Toàn bộ danh mục — Phyto Boost đầu tiên', 'fit-shop' ) },
								{ value: 'category', label: __( 'Theo danh mục', 'fit-shop' ) },
								{ value: 'manual', label: __( 'Chọn thủ công', 'fit-shop' ) },
							],
							onChange: function ( value ) { setAttr( { source: value } ); },
						} ),
						'category' === attrs.source ? el( Components.TextControl, {
							label: __( 'Slug danh mục (vd: serum, dau-goi, combo)', 'fit-shop' ),
							value: attrs.category || '',
							onChange: function ( value ) { setAttr( { category: value } ); },
						} ) : null,
						'manual' === attrs.source ? el( Components.BaseControl, {
							label: __( 'Sản phẩm', 'fit-shop' ),
							help: __( 'Giữ nguyên thứ tự đã chọn. Bỏ trống sẽ trở về danh mục mặc định.', 'fit-shop' ),
						}, getOptions().length ? getOptions().map( function ( option ) {
							var selected = ( attrs.products || [] ).indexOf( option.id ) !== -1;
							return el( Components.CheckboxControl, {
								key: 'fit-product-' + option.id,
								label: option.label + ( option.sku ? ' (' + option.sku + ')' : '' ),
								checked: selected,
								onChange: function ( checked ) {
									var next = ( attrs.products || [] ).slice();
									if ( checked ) {
										if ( next.indexOf( option.id ) === -1 ) { next.push( option.id ); }
									} else {
										next = next.filter( function ( id ) { return id !== option.id; } );
									}
									setAttr( { products: next } );
								},
							} );
						} ) : el( 'p', null, __( 'Chưa tải được danh sách sản phẩm.' , 'fit-shop' ) ) ) : null,
						el( Components.SelectControl, {
							label: __( 'Thứ tự', 'fit-shop' ),
							value: attrs.order,
							options: [
								{ value: 'keepThickFirst', label: __( 'Phyto Boost đầu tiên', 'fit-shop' ) },
								{ value: 'priceAsc', label: __( 'Giá tăng dần', 'fit-shop' ) },
								{ value: 'priceDesc', label: __( 'Giá giảm dần', 'fit-shop' ) },
								{ value: 'titleAsc', label: __( 'Tên A–Z', 'fit-shop' ) },
							],
							onChange: function ( value ) { setAttr( { order: value } ); },
						} ),
						el( Components.RangeControl, {
							label: __( 'Số cột', 'fit-shop' ),
							value: attrs.columns,
							min: 1,
							max: 4,
							onChange: function ( value ) { setAttr( { columns: value } ); },
						} ),
						el( Components.RangeControl, {
							label: __( 'Số sản phẩm tối đa', 'fit-shop' ),
							value: attrs.limit,
							min: 1,
							max: 24,
							onChange: function ( value ) { setAttr( { limit: value } ); },
						} ),
						el( Components.ToggleControl, {
							label: __( 'Hiện mô tả ngắn', 'fit-shop' ),
							checked: !! attrs.showDescription,
							onChange: function ( value ) { setAttr( { showDescription: value } ); },
						} ),
						el( Components.ToggleControl, {
							label: __( 'Hiện nhãn tiết kiệm / hết hàng', 'fit-shop' ),
							checked: !! attrs.showBadges,
							onChange: function ( value ) { setAttr( { showBadges: value } ); },
						} ),
						el( Components.ToggleControl, {
							label: __( 'Hiện liên kết “Xem tất cả sản phẩm”', 'fit-shop' ),
							checked: !! attrs.showViewAll,
							onChange: function ( value ) { setAttr( { showViewAll: value } ); },
						} )
					)
				) );
			}

			var preview = null;
			if ( ServerSideRender ) {
				preview = el( ServerSideRender, {
					block: 'fit/products',
					attributes: attrs,
				} );
			} else {
				preview = el( 'p', { className: 'fit-shop-block-fallback' },
					__('Sản phẩm FIT — xem trước trên trang. (ServerSideRender không khả dụng trong editor này.)', 'fit-shop')
				);
			}

			return el( wp.blockEditor && wp.blockEditor.BlockControls ? 'div' : 'div', null,
				controls,
				el( 'div', { className: 'fit-shop-products-preview' }, preview )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
