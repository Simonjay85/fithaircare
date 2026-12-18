/**
 * FIT Interactions — block editor support (unbundled, wp.* globals).
 * Quiz and ritual use ServerSideRender previews with inspector fields.
 * FAQ edits natively with InnerBlocks (fit/faq-item children).
 * Attributes must stay in sync with each block.json.
 */
(function () {
	'use strict';
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var RichText = wp.blockEditor.RichText;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var SelectControl = wp.components.SelectControl;
	var ServerSideRender = wp.serverSideRender && (wp.serverSideRender.default || wp.serverSideRender);

	var ICON_BG = '#082B25';
	var ICON_FG = '#D7C49E';

	function ssrNote() {
		return el(
			'p',
			{ className: 'fitx-editor-note' },
			__('Xem trước trực tiếp. Quiz, tabs và accordion hoạt động đầy đủ trên trang thật.', 'fit-haircare')
		);
	}

	function textField(props, attr, label) {
		return el(TextControl, {
			key: attr,
			label: label,
			value: props.attributes[attr] || '',
			onChange: function (value) {
				var next = {};
				next[attr] = value;
				props.setAttributes(next);
			},
		});
	}

	function QuizEdit(props) {
		var blockProps = useBlockProps();
		return el(
			'div',
			blockProps,
			el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __('Nội dung quiz', 'fit-haircare'), initialOpen: true },
					textField(props, 'heading', __('Tiêu đề', 'fit-haircare')),
					textField(props, 'intro', __('Giới thiệu', 'fit-haircare')),
					textField(props, 'step1Question', __('Câu hỏi bước 1', 'fit-haircare')),
					textField(props, 'step2Question', __('Câu hỏi bước 2', 'fit-haircare')),
					textField(props, 'step3Question', __('Câu hỏi bước 3', 'fit-haircare'))
				)
			),
			ssrNote(),
			el(ServerSideRender, { block: 'fit/hair-quiz', attributes: props.attributes })
		);
	}

	function RitualEdit(props) {
		var blockProps = useBlockProps();
		return el(
			'div',
			blockProps,
			el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __('Nội dung ritual', 'fit-haircare'), initialOpen: true },
					textField(props, 'heading', __('Tiêu đề', 'fit-haircare')),
					el(SelectControl, {
						label: __('Tab mở mặc định', 'fit-haircare'),
						value: props.attributes.defaultTab || 'serum',
						options: [
							{ value: 'shampoo', label: __('01 · Gội', 'fit-haircare') },
							{ value: 'conditioner', label: __('02 · Xả', 'fit-haircare') },
							{ value: 'serum', label: __('03 · Dưỡng', 'fit-haircare') },
						],
						onChange: function (value) {
							props.setAttributes({ defaultTab: value });
						},
					})
				)
			),
			ssrNote(),
			el(ServerSideRender, { block: 'fit/ritual', attributes: props.attributes })
		);
	}

	function FaqEdit(props) {
		var blockProps = useBlockProps({ className: 'fitx fitx-faq' });
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		return el(
			'div',
			blockProps,
			el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __('Liên hệ', 'fit-haircare'), initialOpen: true },
					textField(props, 'contactLabel', __('Nhãn liên hệ', 'fit-haircare')),
					textField(props, 'contactUrl', __('Đường dẫn liên hệ (tương đối)', 'fit-haircare'))
				)
			),
			el(
				'div',
				{ className: 'fitx-faq__grid' },
				el(
					'div',
					{ className: 'fitx-faq__intro' },
					el(RichText, {
						tagName: 'h2',
						value: attributes.heading || '',
						placeholder: __('Câu hỏi thường gặp', 'fit-haircare'),
						onChange: function (value) {
							setAttributes({ heading: value });
						},
					}),
					el(RichText, {
						tagName: 'p',
						value: attributes.intro || '',
						placeholder: __('Giới thiệu ngắn…', 'fit-haircare'),
						onChange: function (value) {
							setAttributes({ intro: value });
						},
					})
				),
				el(
					'div',
					{ className: 'fitx-faq__list' },
					el(InnerBlocks, {
						allowedBlocks: ['fit/faq-item'],
						orientation: 'vertical',
						template: [
							[
								'fit/faq-item',
								{ question: __('Phyto Boost dùng khi nào?', 'fit-haircare') },
								[['core/paragraph', { content: __('Serum Phyto Boost dùng sáng và tối, massage nhẹ nhàng lên da đầu sau bước gội và xả.', 'fit-haircare') }]],
							],
							[
								'fit/faq-item',
								{ question: __('Dùng cho tóc dầu được không?', 'fit-haircare') },
								[['core/paragraph', { content: __('Được. Dầu gội và dầu xả Active dùng hằng ngày được; serum thoa trực tiếp lên da đầu, không cần xả lại.', 'fit-haircare') }]],
							],
							[
								'fit/faq-item',
								{ question: __('Nên kết hợp những sản phẩm nào?', 'fit-haircare') },
								[['core/paragraph', { content: __('Quy trình đầy đủ gồm ba bước: dầu gội Active, dầu xả Active và serum Phyto Boost.', 'fit-haircare') }]],
							],
						],
					})
				)
			)
		);
	}

	function FaqItemEdit(props) {
		var blockProps = useBlockProps({ className: 'fitx-faq__item' });
		return el(
			'div',
			blockProps,
			el(RichText, {
				tagName: 'p',
				className: 'fitx-faq__button',
				value: props.attributes.question || '',
				placeholder: __('Nhập câu hỏi…', 'fit-haircare'),
				onChange: function (value) {
					props.setAttributes({ question: value });
				},
			}),
			el(InnerBlocks, {
				template: [['core/paragraph', { content: __('Nhập câu trả lời…', 'fit-haircare') }]],
				defaultBlock: 'core/paragraph',
			})
		);
	}

	registerBlockType('fit/hair-quiz', {
		apiVersion: 2,
		title: __('FIT: Hair Quiz', 'fit-haircare'),
		category: 'fit-interactions',
		icon: {
			src: "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><rect x='4' y='3' width='16' height='18' fill='none' stroke='currentColor' stroke-width='2'/><path d='M8 12l3 3 5-6' fill='none' stroke='currentColor' stroke-width='2'/></svg>",
			background: ICON_BG,
			foreground: ICON_FG,
		},
		description: __('Quiz 3 bước tìm lộ trình chăm sóc tóc.', 'fit-haircare'),
		keywords: [__('quiz', 'fit-haircare'), __('liệu trình', 'fit-haircare')],
		attributes: {
			heading: { type: 'string', default: __('Tìm liệu trình phù hợp', 'fit-haircare') },
			intro: { type: 'string', default: __('Chỉ cần 3 câu hỏi ngắn về tình trạng tóc và da đầu của bạn.', 'fit-haircare') },
			step1Question: { type: 'string', default: __('Bạn thấy tóc thưa ở đâu?', 'fit-haircare') },
			step2Question: { type: 'string', default: __('Mức độ rụng của bạn thế nào?', 'fit-haircare') },
			step3Question: { type: 'string', default: __('Da đầu của bạn thuộc loại nào?', 'fit-haircare') },
		},
		supports: { align: ['wide', 'full'], anchor: true, html: false },
		edit: QuizEdit,
		save: function () {
			return null;
		},
	});

	registerBlockType('fit/ritual', {
		apiVersion: 2,
		title: __('FIT: Ritual 3 bước', 'fit-haircare'),
		category: 'fit-interactions',
		icon: {
			src: "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><rect x='3' y='5' width='5' height='14' fill='currentColor'/><rect x='10' y='5' width='5' height='14' fill='currentColor' opacity='.65'/><rect x='17' y='5' width='4' height='14' fill='currentColor' opacity='.35'/></svg>",
			background: ICON_BG,
			foreground: ICON_FG,
		},
		description: __('Ba bước Gội – Xả – Dưỡng dạng tabs.', 'fit-haircare'),
		keywords: [__('ritual', 'fit-haircare'), __('quy trình', 'fit-haircare')],
		attributes: {
			heading: { type: 'string', default: __('Ba bước chăm sóc tóc', 'fit-haircare') },
			defaultTab: { type: 'string', enum: ['shampoo', 'conditioner', 'serum'], default: 'serum' },
		},
		supports: { align: ['wide', 'full'], anchor: true, html: false },
		edit: RitualEdit,
		save: function () {
			return null;
		},
	});

	registerBlockType('fit/faq', {
		apiVersion: 2,
		title: __('FIT: FAQ', 'fit-haircare'),
		category: 'fit-interactions',
		icon: {
			src: "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><rect x='4' y='4' width='16' height='16' fill='none' stroke='currentColor' stroke-width='2'/><path d='M10 9a2 2 0 1 1 3 1.6c-.7.3-1 .8-1 1.4' fill='none' stroke='currentColor' stroke-width='2'/><circle cx='12' cy='16.5' r='1.1' fill='currentColor'/></svg>",
			background: ICON_BG,
			foreground: ICON_FG,
		},
		description: __('Câu hỏi thường gặp dạng accordion.', 'fit-haircare'),
		keywords: [__('faq', 'fit-haircare'), __('câu hỏi', 'fit-haircare')],
		attributes: {
			heading: { type: 'string', default: __('Câu hỏi thường gặp', 'fit-haircare') },
			intro: { type: 'string', default: __('Đội ngũ FIT sẽ giúp bạn đối chiếu sản phẩm và cách dùng.', 'fit-haircare') },
			contactLabel: { type: 'string', default: __('Liên hệ FIT', 'fit-haircare') },
			contactUrl: { type: 'string', default: '/lien-he/' },
		},
		supports: { align: ['wide', 'full'], anchor: true, html: false },
		edit: FaqEdit,
		save: function () {
			return null;
		},
	});

	registerBlockType('fit/faq-item', {
		apiVersion: 2,
		title: __('FIT: FAQ Item', 'fit-haircare'),
		category: 'fit-interactions',
		parent: ['fit/faq'],
		icon: {
			src: "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><rect x='4' y='4' width='16' height='16' fill='none' stroke='currentColor' stroke-width='2'/><path d='M12 8v8M8 12h8' stroke='currentColor' stroke-width='2'/></svg>",
			background: ICON_BG,
			foreground: ICON_FG,
		},
		description: __('Một câu hỏi trong khối FAQ.', 'fit-haircare'),
		keywords: [__('faq', 'fit-haircare')],
		attributes: {
			question: { type: 'string', default: '' },
		},
		supports: { html: false },
		edit: FaqItemEdit,
		save: function () {
			return null;
		},
	});
})();

