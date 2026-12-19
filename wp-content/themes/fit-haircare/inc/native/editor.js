/* global wp, fitStudio */
(function (wp) {
	'use strict';
	const { createElement: el, Fragment, useEffect, useState, useRef } = wp.element;
	const { registerBlockType } = wp.blocks;
	const { InnerBlocks, useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } = wp.blockEditor;
	const { Button, PanelBody, TextControl, TextareaControl, SelectControl, ToggleControl, Spinner } = wp.components;
	const config = window.fitStudio || { urls: {}, contexts: {}, styles: [] };
	const attributes = { area: {type:'string'}, route:{type:'string'}, changes:{type:'object',default:{}} };
	const requests = new Map();
	const common = { apiVersion:3, category:'theme', attributes, supports:{html:false,inserter:false,reusable:false} };
	const label = attrs => attrs.metadata?.name || attrs.area;
	const box = {border:'1px solid #b4c9c1',borderRadius:'6px',overflow:'hidden',background:'#fafaf7',color:'#082b25',margin:'6px 0'};
	const titleStyle = {padding:'10px 16px',font:'600 14px/1.5 system-ui',background:'#e8f1ed',color:'#082b25',margin:0};
	registerBlockType('fit/frame', {
		...common, title:'FIT · Bố cục', icon:'layout',
		edit({attributes: attrs}) {
			return el('div',useBlockProps({style:{padding:'5px 0',minHeight:38}}),
				el('div',{style:{...titleStyle,background:'#082b25',color:'#fff'}},label(attrs)),
				el(InnerBlocks,{templateLock:false,renderAppender:InnerBlocks.ButtonBlockAppender}));
		},
		save(){ return el(InnerBlocks.Content); }
	});

	function load(url, area, changes) {
		if (!url || !config.nonce) return Promise.reject();
		const dest = new URL(url, location.origin);
		if (dest.origin !== location.origin) return Promise.reject();
		dest.searchParams.set('fit-editor-view','1');
		const update = Object.keys(changes).length > 0;
		if (!update && requests.has(url)) return requests.get(url);
		const request = fetch(dest, {
			headers:{'X-Fit-Layout':config.nonce}, credentials:'same-origin',cache:'no-store',
			method:update?'POST':'GET',body:update ? new URLSearchParams({fit_area:area,fit_values:JSON.stringify(changes)}) : undefined
		}).then(res=>res.json()).then(data=>{
			if(!data.sections) throw Error();
			return data;
		}).catch(error=>{requests.delete(url);throw error;});
		if(!update) requests.set(url,request);
		return request;
	}
	function Preview({entry, classes, area}) {
		const ref = useRef();
		const [height,resize] = useState(150);
		const styles = config.styles.map(url => '<link rel="stylesheet" href="'+encodeURI(url)+'">').join('');
		const wrap = entry.prefix || '';
		const doc = '<!doctype html><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="default-src &apos;none&apos;; img-src &apos;self&apos; data:; style-src &apos;self&apos; &apos;unsafe-inline&apos;; font-src &apos;self&apos; data:; base-uri &apos;none&apos;; form-action &apos;none&apos;">'+styles+
			'<style>html,body,main{min-height:0!important;margin:0!important;padding:0!important;overflow:hidden}body{display:flow-root}.fit-site-header{position:static!important}.fhm-quiz{display:block!important}*{animation:none!important;transition:none!important}.fit-mobile-menu{display:block!important}img{opacity:1!important}</style><body class="'+classes.replace(/[^a-z0-9 _-]/gi,'').replace('admin-bar','')+'">'+wrap+entry.html.replace(/loading="lazy"/g,'loading="eager"')+'</body>';
		return el('iframe',{ref,title:'Xem trước '+area,srcDoc:doc,sandbox:'allow-same-origin',tabIndex:-1,inert:true,
			style:{pointerEvents:'none',width:'100%',display:'block',border:0,height:height+'px'},
			onLoad:()=>{const body=ref.current?.contentDocument?.body;if(body)resize(Math.max(55,Math.min(560,body.getBoundingClientRect().height+4)));}});
	}
	function Section({attributes:attrs, setAttributes, isSelected}) {
		const {route,area,changes={}} = attrs;
		const id = route+'/'+area;
		const contexts = config.contexts[route]||[];
		const [url,pick] = useState(config.urls[route]);
		const [preview,show] = useState(null);
		const [error,fail] = useState(false);
		const [local,setLocal] = useState(['single-product','single','page','fit-guide'].includes(route));
		const [query,search] = useState('');
		const node = useRef(null);
		const [visible,setVisible]=useState(false);
		const props=useBlockProps({ref:node,style:box});
		useEffect(()=>{
			if(!node.current || !window.IntersectionObserver){setVisible(true);return;}
			const observer=new IntersectionObserver(es=>{ if(es.some(e=>e.isIntersecting)){setVisible(true);observer.disconnect();} },{rootMargin:'500px'});
			observer.observe(node.current);
			return ()=>observer.disconnect();
		},[]);
		const enabled = isSelected || visible;
		useEffect(()=>{
			if(!enabled) return;
			let alive=true;
			const timer=setTimeout(()=>{
				load(url,id,changes).then(data=>{
					if(alive){show(data);fail(false);}
				},()=>{if(alive)fail(true);});
			},Object.keys(changes).length?420:20);
			return ()=>{alive=false;clearTimeout(timer);};
		},[enabled,url,id,JSON.stringify(changes)]);
		const entry=preview?.sections[id];
		const fields=Object.entries(entry?.fields||{});
		const owner=entry?.focus||config.owners?.[route];
		const dynamic=['transaction','reviews','content','primary'].includes(area);
		const msg=route==='fit-checkout' && !entry ? 'Để xem bản thanh toán, thêm một sản phẩm vào giỏ ở tab khác rồi tải lại trình chỉnh sửa. Không cần đặt đơn.' : dynamic?'Nội dung đến từ trang, bài viết hoặc WooCommerce. Sửa trong trình biên tập tương ứng.':
			'Phần này hiển thị theo dữ liệu và điều kiện của trang. Có thể thêm khối Gutenberg phía trước hoặc sau.';
		const change=(key,value)=>{
			const next={...changes};
			if(value===undefined)delete next[key];else next[key]=value;
			setAttributes({changes:next});
		};
		const field=([key,info])=>{
			const k=local && entry.focus ? entry.focus+':'+key : key;
			const val=changes[k]??changes[key]??info.value;
			const reset=changes[k]!==undefined?el(Button,{variant:'link',onClick:()=>change(k,undefined)},'Khôi phục mặc định'):null;
			const cp={label:info.label,value:val,onChange:text=>change(k,text),__nextHasNoMarginBottom:true};
			const editor=info.type==='image'?el(Fragment,null,
				el('p',null,info.label),el('img',{src:val,alt:'',style:{width:'100%',maxHeight:124,objectFit:'contain',background:'#eee'}}),
				el(MediaUploadCheck,null,el(MediaUpload,{allowedTypes:['image'],onSelect:media=>change(k,media.url),render:({open})=>el(Button,{variant:'secondary',onClick:open},'Thay ảnh')}))):
				info.type==='link'?el(TextControl,{...cp,type:'text'}):el(TextareaControl,{...cp,rows:val.length>65?5:2});
			return el('div',{key:k,style:{marginBottom:14}},editor,reset);
		};
		const panel=isSelected && el(InspectorControls,null,el(PanelBody,{title:label(attrs),initialOpen:true},
			contexts.length>1 && el(SelectControl,{label:'Xem theo trang',options:contexts,value:url,onChange:value=>{show(null);pick(value);}}),
			!!entry?.focus && contexts.length>1 && el(ToggleControl,{label:'Chỉ sửa trang đang xem',checked:local,onChange:setLocal}),
			dynamic && el('p',null,msg),
			owner>0 && el('a',{href:config.editor+'?post='+owner+'&action=edit',target:'_blank',rel:'noopener'},'Mở nội dung gốc ↗'),
			id==='front-page/products' && [0,1,2,3].map(index=>el(SelectControl,{
				key:index,label:'Sản phẩm '+(index+1),value:String(changes.shelf?.[index]||''),
				options:[{label:'Theo mặc định của FIT',value:''},...config.products.map(x=>({label:x.label,value:String(x.id)}))],
				onChange:value=>change('shelf',{...changes.shelf,[index]:Number(value)})
			})),
			fields.length>7 && el(TextControl,{label:'Tìm nội dung trong khối',value:query,onChange:search}),
			...fields.filter(([,x])=>(x.value+' '+x.label).toLowerCase().includes(query.toLowerCase())).map(field),
			!!Object.keys(changes).length && el(Button,{variant:'secondary',onClick:()=>setAttributes({changes:{}})},'Đặt lại phần này')));
		return el(Fragment,null,panel,el('div',props,
			el('div',{style:titleStyle},label(attrs),isSelected?' · Chỉnh trong thanh bên':''),
			entry?.html?.trim()?el(Preview,{entry,classes:preview.classes,area}):
			el('div',{style:{padding:14,font:'14px/1.5 system-ui'}},error || preview || !enabled ? msg : el(Spinner))));
	}
	registerBlockType('fit/section',{...common,title:'FIT · Thành phần',icon:'screenoptions',edit:Section,save:()=>null});
})(window.wp);
