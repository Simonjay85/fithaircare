/* FIT Haircare: product gallery, scent swatches, quantity steppers, mobile buy bar, article contents. */
jQuery( function ( $ ) {
	'use strict';
	var L = window.FIT_PRODUCT || {};

	/* Quantity steppers (product form and cart table). */
	function initSteppers( scope ) {
		$( scope ).find( '.quantity' ).each( function () {
			var box = this;
			var input = box.querySelector( 'input.qty' );
			/* FIT Shop owns the native cart-form stepper when its assets are active. */
			var fitShopOwnsForm = window.FIT_SHOP && box.closest( 'form.cart, .woocommerce-cart-form' );
			if ( ! input || box.classList.contains( 'fit-qty' ) || input.dataset.fitShopStepper === '1' || fitShopOwnsForm || input.type === 'hidden' ) {
				return;
			}
			box.classList.add( 'fit-qty' );
			function make( dir, label, path ) {
				var b = document.createElement( 'button' );
				b.type = 'button';
				b.className = 'fit-qty__btn fit-qty__btn--' + dir;
				b.setAttribute( 'aria-label', label );
				b.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' + path + '"/></svg>';
				b.addEventListener( 'click', function () {
					if ( input.disabled ) {
						return;
					}
					var step = parseFloat( input.step ) || 1;
					var min = input.min !== '' ? parseFloat( input.min ) : 0;
					var max = input.max !== '' ? parseFloat( input.max ) : Infinity;
					var val = parseFloat( input.value ) || 0;
					val = dir === 'up' ? Math.min( max, val + step ) : Math.max( min, val - step );
					input.value = val;
					input.dispatchEvent( new Event( 'input', { bubbles: true } ) );
					input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
				} );
				return b;
			}
			input.insertAdjacentElement( 'beforebegin', make( 'down', 'Giảm số lượng', 'M5 12h14' ) );
			input.insertAdjacentElement( 'afterend', make( 'up', 'Tăng số lượng', 'M12 5v14M5 12h14' ) );
		} );
	}
	initSteppers( document );
	$( document.body ).on( 'updated_wc_div updated_cart_totals', function () {
		initSteppers( document );
	} );

	var root = document.querySelector( '.fit-product-page' );

	/* Gallery thumbnails + zoom dialog. */
	var photo = root && root.querySelector( '.fe-photo' );
	if ( photo ) {
		var zoom = root.querySelector( '.fe-zoom' );
		var strip = root.querySelectorAll( '.fe-strip button' );
		strip.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				strip.forEach( function ( x ) {
					x.setAttribute( 'aria-pressed', x === b ? 'true' : 'false' );
				} );
				var img = b.querySelector( 'img' ).cloneNode();
				img.loading = 'eager';
				img.alt = photo.querySelector( 'img' ).alt;
				photo.querySelector( 'img' ).replaceWith( img );
			} );
		} );
		if ( zoom && typeof zoom.showModal === 'function' ) {
			photo.addEventListener( 'click', function () {
				var old = zoom.querySelector( 'img' );
				if ( old ) {
					old.remove();
				}
				zoom.append( photo.querySelector( 'img' ).cloneNode() );
				zoom.showModal();
			} );
			zoom.addEventListener( 'click', function () {
				zoom.close();
			} );
		}
	}

	/* Scent swatches with selected and sold-out states. */
	var form = root && root.querySelector( 'form.variations_form' );
	var note = root && root.querySelector( '[data-fit-stock-note]' );
	var addBtn = root && root.querySelector( '.single_add_to_cart_button' );
	var addLabel = addBtn ? addBtn.textContent : '';

	function setNote( html ) {
		if ( ! note ) {
			return;
		}
		note.innerHTML = html || '';
		note.hidden = ! html;
	}

	if ( form ) {
		var variations = [];
		try {
			variations = JSON.parse( form.getAttribute( 'data-product_variations' ) || '[]' ) || [];
		} catch ( e ) {
			variations = [];
		}
		var selects = form.querySelectorAll( '.variations select' );
		var sel = form.querySelector( 'select[name=attribute_pa_dong]' ) || ( selects.length === 1 ? selects[ 0 ] : null );
		var box = root.querySelector( '.fe-choices' );
		var allSoldOut = Array.isArray( variations ) && variations.length > 0 && variations.every( function ( v ) {
			return ! v.is_in_stock;
		} );
		var stockOf = function ( value ) {
			if ( ! Array.isArray( variations ) || ! sel ) {
				return true;
			}
			var key = sel.getAttribute( 'data-attribute_name' ) || sel.name;
			var match = variations.filter( function ( v ) {
				return v.attributes && ( v.attributes[ key ] === value || v.attributes[ key ] === '' );
			} );
			return ! match.length || match.some( function ( v ) {
				return v.is_in_stock;
			} );
		};

		if ( sel && selects.length === 1 && box ) {
			var wrap = box.querySelector( '.fe-options' );
			var buttons = Array.prototype.slice.call( sel.options ).filter( function ( o ) {
				return o.value;
			} ).map( function ( o ) {
				var b = document.createElement( 'button' );
				var inStock = stockOf( o.value );
				b.type = 'button';
				b.value = o.value;
				b.className = 'fe-swatch fe-swatch--' + o.value + ( inStock ? '' : ' is-sold-out' );
				b.innerHTML = '<span class="fe-swatch__dot" aria-hidden="true"></span><span class="fe-swatch__name"></span>' + ( inStock ? '' : '<span class="fe-swatch__flag"></span>' );
				b.querySelector( '.fe-swatch__name' ).textContent = ( L.labels && L.labels[ o.value ] ) || o.text;
				if ( ! inStock ) {
					b.querySelector( '.fe-swatch__flag' ).textContent = L.soldOut || 'Tạm hết hàng';
					b.disabled = true;
					b.setAttribute( 'aria-disabled', 'true' );
				}
				b.addEventListener( 'click', function () {
					if ( b.disabled ) {
						return;
					}
					$( sel ).val( sel.value === b.value ? '' : b.value ).trigger( 'change' );
				} );
				wrap.appendChild( b );
				return b;
			} );
			if ( buttons.length ) {
				box.hidden = false;
				var table = sel.closest( 'table' );
				if ( table ) {
					table.hidden = true;
				}
				var update = function () {
					buttons.forEach( function ( b ) {
						var option = Array.prototype.slice.call( sel.options ).find( function ( o ) {
							return o.value === b.value;
						} );
						var soldOut = b.classList.contains( 'is-sold-out' );
						b.setAttribute( 'aria-pressed', sel.value === b.value ? 'true' : 'false' );
						b.disabled = soldOut || ! option || option.disabled;
					} );
				};
				$( form ).on( 'woocommerce_update_variation_values reset_data found_variation change', update );
				update();
			}
		}

		/* Sold-out products: disable add to cart and say why, instead of the browser alert. */
		var applySoldOut = function () {
			if ( ! addBtn ) {
				return;
			}
			addBtn.classList.add( 'disabled', 'fit-sold-out' );
			addBtn.setAttribute( 'aria-disabled', 'true' );
			addBtn.textContent = L.soldOut || 'Tạm hết hàng';
			var qty = form.querySelector( '.quantity' );
			if ( qty ) {
				qty.classList.add( 'is-disabled' );
				var q = qty.querySelector( 'input' );
				if ( q ) {
					q.disabled = true;
				}
			}
			setNote( ( L.allSoldOut || 'Sản phẩm đang tạm hết hàng.' ) + ( L.zalo ? ' <a href="' + L.zalo + '" target="_blank" rel="noopener">Nhắn Zalo</a>' : '' ) );
		};
		if ( allSoldOut ) {
			applySoldOut();
			$( form ).on( 'reset_data hide_variation show_variation', function () {
				window.setTimeout( applySoldOut, 0 );
			} );
		} else {
			$( form ).on( 'found_variation', function ( e, v ) {
				setNote( v && ! v.is_in_stock ? L.scentSoldOut : '' );
			} );
			$( form ).on( 'reset_data', function () {
				setNote( '' );
			} );
		}

		/* Intercept clicks on a disabled add-to-cart before WooCommerce shows window.alert(). */
		form.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest && e.target.closest( '.single_add_to_cart_button' );
			if ( ! btn || ! btn.classList.contains( 'disabled' ) ) {
				return;
			}
			e.preventDefault();
			e.stopPropagation();
			if ( allSoldOut ) {
				applySoldOut();
			} else if ( btn.classList.contains( 'wc-variation-selection-needed' ) ) {
				setNote( L.chooseScent || 'Vui lòng chọn hương trước khi thêm vào giỏ.' );
				if ( box ) {
					box.classList.add( 'is-attention' );
					window.setTimeout( function () {
						box.classList.remove( 'is-attention' );
					}, 1200 );
				}
			} else {
				setNote( L.scentSoldOut || 'Phiên bản này đang tạm hết hàng.' );
			}
		}, true );
	}

	/* Mobile sticky buy bar. */
	var bar = root && root.querySelector( '[data-fit-buybar]' );
	var area = root && root.querySelector( '[data-fit-cart-area]' );
	if ( bar && area && 'IntersectionObserver' in window ) {
		var action = bar.querySelector( '[data-fit-buybar-action]' );
		new IntersectionObserver( function ( entries ) {
			var e = entries[ 0 ];
			var passed = ! e.isIntersecting && e.boundingClientRect.top < 0;
			bar.hidden = false;
			bar.classList.toggle( 'is-visible', passed );
			document.body.classList.toggle( 'fit-has-buybar', passed );
		} ).observe( area );
		if ( action ) {
			action.addEventListener( 'click', function () {
				var target = addBtn;
				var needsChoice = form && addBtn && addBtn.classList.contains( 'disabled' );
				if ( ! target || needsChoice ) {
					area.scrollIntoView( { behavior: 'smooth', block: 'center' } );
					if ( target ) {
						target.click();
					}
					return;
				}
				target.click();
			} );
		}
	}

	/* Scent band cards: pick a scent, then jump back to the buy box. */
	var scentChoices = root ? root.querySelector( '.fe-choices' ) : null;
	var scentCards = root ? root.querySelectorAll( '[data-fit-scent-card]' ) : [];
	var cartArea = root ? root.querySelector( '[data-fit-cart-area]' ) : null;
	if ( scentChoices && scentCards.length ) {
		function syncScentCards() {
			Array.prototype.forEach.call( scentCards, function ( card ) {
				var value = card.getAttribute( 'data-fit-scent-card' );
				var sw = scentChoices.querySelector( '.fe-swatch--' + value );
				var pressed = !! sw && sw.getAttribute( 'aria-pressed' ) === 'true';
				card.classList.toggle( 'is-selected', pressed );
				var pickBtn = card.querySelector( '[data-fit-scent-pick]' );
				if ( pickBtn ) {
					var name = 'ginger' === value ? 'Gừng' : 'Trầm';
					pickBtn.setAttribute( 'aria-pressed', pressed ? 'true' : 'false' );
					pickBtn.disabled = ! sw || sw.disabled;
					pickBtn.textContent = ( pressed ? 'Đã chọn hương ' : 'Chọn hương ' ) + name;
				}
			} );
		}
		Array.prototype.forEach.call( scentCards, function ( card ) {
			var pickBtn = card.querySelector( '[data-fit-scent-pick]' );
			if ( ! pickBtn ) {
				return;
			}
			pickBtn.addEventListener( 'click', function () {
				var sw = scentChoices.querySelector( '.fe-swatch--' + pickBtn.getAttribute( 'data-fit-scent-pick' ) );
				if ( sw && ! sw.disabled && sw.getAttribute( 'aria-pressed' ) !== 'true' ) {
					sw.click();
				}
				if ( cartArea ) {
					cartArea.scrollIntoView( { behavior: 'smooth', block: 'center' } );
				}
			} );
		} );
		if ( form ) {
			$( form ).on( 'change found_variation reset_data woocommerce_update_variation_values', function () {
				window.setTimeout( syncScentCards, 0 );
			} );
		}
		syncScentCards();
	}

	/* Article / page table of contents and reading progress. */
	var article = document.querySelector( '.fit-edition .fe-text' );
	if ( article ) {
		var nav = document.querySelector( '.fit-edition .fe-aside nav' );
		var progress = document.querySelector( '.fit-edition .fe-progress' );
		var heads = Array.prototype.slice.call( article.querySelectorAll( 'h2' ) );
		var links = [];
		if ( nav && heads.length >= 2 ) {
			heads.forEach( function ( h, i ) {
				if ( ! h.id ) {
					h.id = 'muc-' + ( i + 1 );
				}
				var a = document.createElement( 'a' );
				a.textContent = h.textContent;
				a.href = '#' + h.id;
				nav.appendChild( a );
				links.push( [ a, h ] );
			} );
			nav.insertAdjacentHTML( 'afterbegin', '<p class="fe-aside__title">Trong bài này</p>' );
			nav.closest( '.fe-story' ).classList.add( 'has-toc' );
		}
		var tick = function () {
			if ( links.length ) {
				var active = links.filter( function ( pair ) {
					return pair[ 1 ].getBoundingClientRect().top < 160;
				} ).pop() || links[ 0 ];
				links.forEach( function ( pair ) {
					pair[ 0 ].classList.toggle( 'active', pair === active );
				} );
			}
			if ( progress ) {
				var end = article.getBoundingClientRect().bottom + window.scrollY - window.innerHeight * 0.55;
				progress.style.transform = 'scaleX(' + Math.min( 1, Math.max( 0, window.scrollY / Math.max( 1, end ) ) ) + ')';
			}
		};
		window.addEventListener( 'scroll', tick, { passive: true } );
		tick();
		var copy = document.querySelector( '.fit-edition .fe-copy' );
		if ( copy ) {
			copy.hidden = false;
			copy.addEventListener( 'click', function () {
				var url = window.location.href.split( '#' )[ 0 ];
				if ( navigator.clipboard ) {
					navigator.clipboard.writeText( url ).then( function () {
						copy.textContent = 'Đã sao chép liên kết';
					}, function () {
						window.prompt( 'Sao chép liên kết', url );
					} );
				} else {
					window.prompt( 'Sao chép liên kết', url );
				}
			} );
		}
	}
} );
