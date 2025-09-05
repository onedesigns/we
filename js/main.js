(function($) {
	window.wePlayer = function(mejs) {
		var audioCtx = new AudioContext();
		var source = audioCtx.createMediaElementSource(mejs);
		source.connect(audioCtx.destination);
		
		var wavesurfer = Object.create(WaveSurfer);
		
		wavesurfer.init({
		    container: document.querySelector('.waveform'),
		    backend: 'MediaElement',
		    audioContext: audioCtx,
		    //barWidth: 1,
		    height: 64,
		    //waveColor: 'rgba(0,0,0,.5)',
		    waveColor: 'rgba(255,87,34,.5)',
		    //progressColor: '#333',
		    progressColor: 'rgba(255,87,34,.75)',
		    cursorColor: 'rgba(255,255,255,0)',
		});
		
		wavesurfer.load(source.mediaElement.currentSrc);
		
		mejs.addEventListener('timeupdate', function() {
			var progress = this.currentTime / this.duration;
			
			wavesurfer.seekTo(progress);
		});
		
		wavesurfer.drawer.on('click', function (e, progress) {
			var currentTime = progress * mejs.duration;
			mejs.currentTime = currentTime;
		});
	}
})(jQuery);

jQuery(document).ready(function($) {
	var $body = $('body'),
		$navbar = $('.navbar'),
		$header = $('.page-header, .page .page .entry-header, .single .entry-header'),
		$nav = $('.secondary-navigation, .item-list-tabs, .tribe-events-filters-content, .entry-header .entry-utility'),
		$sticky = $('.stickit'),
		$stickyParent = $sticky.parent(),
		headerOffset = $header.outerHeight() - $nav.outerHeight(),
		vh = $(window).height(),
		lastScrollY = 0,
		top = false,
		topOffset = 0;
	
	window.addEventListener('resize', function(event) {
		vh = $(window).height();
	});
	
	/*var $navbarContainer     = $('.navbar .container'),
		$navbarSearchForm    = $('.navbar .search-form'),
		navbarElementsWidth  = 0,
		navbarContainerWidth = $navbarContainer.width();
	$navbarContainer.children().each(function() {
		var $this = $(this);
		if($this.height() == 0) {
			$this.children().each(function() {
				var $child = $(this);
				if( $child.css('position') != 'absolute' && $child.css('position') != 'fixed' ) {
					navbarElementsWidth += $child.outerWidth(true);
				}
			});
		} else {
			navbarElementsWidth += $this.outerWidth(true);
		}
	});
	navbarElementsWidth -= $navbarSearchForm.outerWidth();
	$navbarSearchForm.width(navbarContainerWidth - navbarElementsWidth - 53);
	$navbarSearchForm.addClass('visible');*/
	
	$('#header-account-login').on('shown.bs.dropdown', function() {
		$('#user_login').focus();
	});
	
	if( $nav.prop('clientHeight') < $nav.prop('scrollHeight') ) {
		var $menu = $nav.children('.menu');
		
		if( ! $('#more-links').length ) {
			$menu.append('<li id="more-links" class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#more-links">More</a><ul class="dropdown-menu"></ul></li>');
		}
		
		$($menu.children().not('#more-links').get().reverse()).each(function() {
			if( $nav.prop('clientHeight') < $nav.prop('scrollHeight') ) {
				$(this).prependTo('#more-links > .dropdown-menu');
			}
		});
		
		$('#more-links .dropdown').each(function() {
			$(this).removeClass('dropdown');
			$(this).addClass('dropdown-submenu');
		});
		
		$nav.css('overflow', 'visible');
	}
	
	$('.entry-embed-link').on('click', function(event) {
		event.preventDefault();
		
		var $container = $('<div class="wp-embed-share-dialog"></div>'),
			$overlay   = $('<div class="wp-embed-share-dialog-overlay"></div>'),
			$spinner   = $('<div class="wp-embed-share-dialog-spinner"></div>'),
			$dialog;
		
		$overlay.on('click', function(event) {
			$container.remove();
			
			$body.removeClass('wp-embed-share-dialog-active');
		});
		
		$(document).on('keyup', function(event) {
			if( event.keyCode !== 27 ) {
				return true;
			}
			
			$container.remove();
			
			$body.removeClass('wp-embed-share-dialog-active');
		});
		
		$spinner.html('<i class="fa fa-spinner fa-pulse"></i>');
		
		$overlay.append($spinner);
		
		$container.append($overlay);
		
		$body.addClass('wp-embed-share-dialog-active');
		
		$body.append($container);
		
		$.post(ajaxurl, {
			action  : 'we_embed_sharing_dialog',
			post_id : $(this).data('post-id'),
		}, function(response) {
			$dialog = $(response);
			
			$dialog.find('input, textarea').on('focus', function(event) {
				event.preventDefault();
				
				$(this).select();
			});
			
			$dialog.find('a[data-toggle="tab"]').on('shown.bs.tab', function(event) {
				$(event.target.getAttribute('href')).find('input, textarea').focus();
			});
			
			$spinner.remove();
			
			$container.append($dialog);
			
			$dialog.find('input').focus();
		});
	});
	
	$('#whats-new-textarea textarea').on('change keyup focus blur mousedown', function(event) {
		var val  = event.target.value;
		
		if( val == '' ) {
			$(this).removeClass( 'has-text' );
		} else {
			$(this).addClass( 'has-text' );
		}
	});
	
	$('.whats-new-post-format button').on('click', function(event) {
		event.preventDefault();
		
		$(this).parent().find('button').removeClass('active');
		$(this).addClass('active');
	});
	
	$('.ac-input').on('change cut paste drop keydown', function(event) {
		$this = $(this);
		
		if( this.clientHeight < this.scrollHeight ) {
			$this.css('height', this.scrollHeight);
		} else {
			while( this.clientHeight >= this.scrollHeight ) {
				$this.css('height', this.clientHeight - 22);
			}
			
			$this.css('height', this.scrollHeight);
		}
	});
	
	$('.ac-input').on('keydown', function(event) {
		if(event.keyCode === 13 && !event.altKey && !event.ctrlKey && !event.shiftKey) {
			event.preventDefault();
			$(this).parent().parent().find('input[name="ac_form_submit"]').click();
		}
	});
	
	var $rt_media_textarea = $('#rt_media_comment_form #comment_content');
	
	if( $rt_media_textarea.length ) {
		$rt_media_textarea.on('change cut paste drop keydown', function(event) {
			$this = $(this);
			
			if( this.clientHeight < this.scrollHeight ) {
				$this.css('height', this.scrollHeight);
			} else {
				while( this.clientHeight >= this.scrollHeight ) {
					$this.css('height', this.clientHeight - 22);
				}
				
				$this.css('height', this.scrollHeight);
			}
		});
		
		$rt_media_textarea.on('keydown', function(event) {
			if(event.keyCode === 13 && !event.altKey && !event.ctrlKey && !event.shiftKey) {
				event.preventDefault();
				$(this).parent().find('#rt_media_comment_submit').click();
			}
		});
	}
	
	if(typeof rtMediaHook !== 'undefined') {
		rtMediaHook.register('rtmedia_js_popup_after_content_added', function() {
			var /*$meta = jQuery('.mfp-container .mfp-content .rtm-single-meta'),*/
				$textarea = $('#rt_media_comment_form #comment_content');
			
			/*if( $meta.prop('scrollHeight') > $meta.prop('clientHeight') ) {
				$meta.addClass('rtm-single-meta-flexbox');
			}*/
			
			$textarea.on('change cut paste drop keydown', function(event) {
				$this = $(this);
				
				if( this.clientHeight < this.scrollHeight ) {
					$this.css('height', this.scrollHeight);
					
					//$('.rtm-single-meta-flexbox .rtmedia-item-comments').css('margin-bottom', );
				} else {
					while( this.clientHeight >= this.scrollHeight ) {
						$this.css('height', this.clientHeight - 22);
					}
					
					$this.css('height', this.scrollHeight);
				}
			});
			
			$textarea.on('keydown', function(event) {
				if(event.keyCode === 13 && !event.altKey && !event.ctrlKey && !event.shiftKey) {
					event.preventDefault();
					$(this).parent().find('#rt_media_comment_submit').click();
				}
			});
			
			return true;
		});
	}
	
	if( typeof $.fn.masonry != 'undefined' ) {
		$('.widget_latest_photos ul, .widget_user_friends ul').masonry({
			columnWidth  : 65,
			itemSelector : 'li',
		});
	}
	
	function weStickHeader() {
		if( window.scrollY + $navbar.outerHeight() >= headerOffset ) {
			$body.addClass('page-header-fixed');
		} else {
			$body.removeClass('page-header-fixed');
		}
	}
	
	/*$stickyParent.css('position', 'relative');
	
	$stickyParent.imagesLoaded(function() {
		$sticky.each(function() {
			var $this = $(this),
				$dummy = $('<div class="dummy"></div>'),
				rect = $(this).offset();
			
			if( typeof this.rect == 'undefined' ) {
				this.rect = rect;
			}
			
			$dummy.css({
				left: rect.left,
				top: 0,
				width: this.offsetWidth,
				height: this.offsetHeight
			});
			$this.after($dummy);
		});
	});
	
	function weStickColumns() {
		$sticky.each(function() {
			var $this = $(this),
				$dummy = $this.next('.dummy'),
				rect = $this.offset(),
				translateY;
			
			if( typeof this.rect == 'undefined' ) {
				this.rect = rect;
			}
			
			if( window.scrollY + vh > this.rect.top + this.offsetHeight ) {
				var css = {
					left: this.rect.left,
					bottom: 0,
					width: this.offsetWidth
				};
				css.position = 'fixed';
				$this.css(css);
				$dummy.addClass('stuck');
			} else {
				this.removeAttribute('style');
				$dummy.removeClass('stuck');
			}
		});
	}*/
	
	$sticky.stickyScroll({
		offsetTop    : 154,
		offsetBottom : 50,
	});
	
	/*$sticky.stick_in_parent({
		offset_top: 154,
		bottoming : false,
	});*/
	
	window.addEventListener('scroll', function(event) {
		requestAnimationFrame(weStickHeader);
//		requestAnimationFrame(weStickColumns);
		
		lastScrollY = window.scrollY;
	});
	
	$('.navbar-brand').hover(function() {
		$('.site-description').addClass('visible');
	}, function() {
		$('.site-description').removeClass('visible');
	});
	
	$('.more-link-collapse').on('click', function(event) {
		event.preventDefault();
		var $this = $(this),
			$parent = $this.parent(),
			$children = $parent.children(),
			height = 0;
		
		$this.remove();
		$children.each(function() {
			height += $(this).outerHeight(true);
		});
		$parent.css('max-height', height);
//		$parent.addClass('collapsed');
	});
	
	if( typeof enlightenment_modal_args != 'undefined' ) {
		$('#modal').on('show.bs.modal', function (event) {
			var $this = $(this);
			$.get(enlightenment_modal_args.ajaxurl, {}, function(data) {
				$('.modal-body', $this).html($(data).find('.entry-content').html());
			});
		});
	}
	
	$('.eventbrite-ticket-embed iframe').each(function() {
//		this.style.height = this.contentWindow.document.body.scrollHeight + 'px';
	});
	
//	$('span#activity-visibility').appendTo('div#whats-new-submit');
	
	$('.activity-comments .show-all a').on('click', function(event) {
		event.preventDefault();
		$(this).closest('.activity-comments').addClass('expanded');
	});
	
	$('.comment-form .comment-form-comment textarea').on('focus', function(event) {
		$this = $(this);
		$this.attr('placeholder', '');
		$this.closest('.comment-form').addClass('expanded');
	});
	
	if( typeof enlightenment_isotope_args != 'undefined' ) {
		var $container = $(enlightenment_isotope_args.container);
		delete enlightenment_isotope_args.container;
		
		$container.imagesLoaded( function() {
			$container.isotope(enlightenment_isotope_args);
		});
		
		$('.secondary-navigation a').on('click', function(event) {
			event.preventDefault();
			var $this = $(this),
				filterVal = $this.attr('data-filter');
			
			$('.secondary-navigation li').removeClass('active');
			$this.parent().addClass('active');
			
			$container.isotope({
				filter: function() {
					return $(this).find('.hentry').hasClass(filterVal);
				}
			});
		});
		
		$container.on('enlightenment_infinite_scroll enlightenment_ajax_navigation', function(event, items) {
			$container.imagesLoaded( function() {
				$container.isotope( 'appended', items );
			});
		});
	}
	
	if( typeof $.fn.select2 != 'undefined' ) {
		$('select').select2({
//			width: 150,
			minimumResultsForSearch: 33,
		});
		
		$(document).on('bp_share_activity_ajax_form', function(event, form) {
			$('select', form).select2({
				minimumResultsForSearch: 33,
			});
		});
	}
	
	/*$('.dropdown-toggle').each(function() {
		$(this).on('click', function(event) {
			event.preventDefault();
			$(this).parent().toggleClass('open');
		});
	});*/
	
	if( $('#product-navigation').length ) {
		$('body').scrollspy({
			target: '#product-navigation',
			offset: 154,
		});
	}
	
	$( document.body ).on( 'adding_to_cart', function(event, $thisbutton, data) {
		
	});
	
	$(document.body).on('added_to_cart', function(event) {
		var $count = $('.cart-contents-count'),
			count  = parseInt($count.text()) + 1;
		
		$count.text(count);
		$count.removeClass('empty');
		
		if( typeof enlightenment_masonry_args != 'undefined' ) {
			$(enlightenment_masonry_args.container).masonry('layout');
		}
	});
	
	if( typeof tribe_tmpl != 'undefined' ) {
		$('.tribe_events, .type-tribe_events').each(function() {
			var $this = $(this);
			
			if( $this.tribe_has_attr("data-tribejson") ) {
				var obj = $this.data('tribejson');
				$this.append( tribe_tmpl( 'tribe_tmpl_tooltip', obj ) );
			}
		});
	}
	
//	$('.sticky').Stickyfill();
});