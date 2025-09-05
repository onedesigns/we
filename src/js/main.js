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
		$header = $('.page-header, .single-product .entry-header, .single-post .entry-header, .single-audio .entry-header, .single-video .entry-header, .single-topic .entry-header, .single-jetpack-portfolio .entry-header, .single-tribe_events .entry-header'),
		$nav = $('.blog-navigation, .profile-navigation, .shop-navigation, .product-navigation, .entry-utility'),
		$sticky = $('.sticky'),
		$stickyParent = $sticky.parent(),
		headerOffset = $header.outerHeight() - $nav.outerHeight(),
		vh = $(window).height(),
		lastScrollY = 0,
		top = false,
		topOffset = 0;
		
	window.addEventListener('resize', function(event) {
		vh = $(window).height();
	});
	
	$('.whats-new-post-format button').on('click', function(event) {
		event.preventDefault();
		
		$(this).parent().find('button').removeClass('active');
		$(this).addClass('active');
	});
	
	function weStickHeader() {
		if( window.scrollY + $navbar.outerHeight() >= headerOffset ) {
			$body.addClass('page-header-fixed');
		} else {
			$body.removeClass('page-header-fixed');
		}
	}
	
	$stickyParent.css('position', 'relative');
	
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
	}
	
	window.addEventListener('scroll', function(event) {
		requestAnimationFrame(weStickHeader);
		requestAnimationFrame(weStickColumns);
		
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
		var container = enlightenment_isotope_args.container;
		delete enlightenment_isotope_args.container;
		
		$(container).imagesLoaded( function() {
			$(container).isotope(enlightenment_isotope_args);
		});
		
		$('.blog-navigation a').on('click', function(event) {
			event.preventDefault();
			var $this = $(this),
				filterVal = $this.attr('data-filter');
			
			$('.blog-navigation li').removeClass('active');
			$this.parent().addClass('active');
			
			$(container).isotope({
				filter: function() {
					return $(this).find('.hentry').hasClass(filterVal);
				}
			});
		});
	}
	
//	$('.sticky').Stickyfill();
});