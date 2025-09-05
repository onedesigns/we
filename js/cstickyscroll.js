(function( $ ) {
	"use strict";
	
	$.fn.stickyScroll = function( options ) {
		var $items        = $(this),
			$window       = $(window),
			$document     = $(document),
			scrollTop     = 0,
			lastScrollTop = 0,
			ticking       = false;
		
		$items.each(function() {
			var $this = $(this);
			
			this.stickTo  = 'scroll';
			
			this.originalWidth  = $this.outerWidth();
			this.originalHeight = $this.outerWidth();
			this.originalLeft   = $this.offset().left;
			
			$this.parent().css('position', 'relative');
			
			this.helper = $('<div></div>');
			
			this.helper.css({
				position : $this.css('position'),
				float    : $this.css('float'),
				width    : $this.outerWidth(),
				height   : $this.outerHeight(),
			});
		});
		
		function _stickyScrollUnstick( $this ) {
			if ( ! isSticky ) {
				return;
			}
			
			stickTo = 'scroll';
			isSticky = false;
			
			$this.css({
				position : '',
				top      : '',
				left     : '',
				bottom   : '',
				width    : '',
			});
		}
		
		function _stickyScrollAnimate() {
			scrollTop = window.scrollY;
			
			$items.each(function() {
				var $this = $(this),
					isSticky      = false,
					stickTo       = 'scroll',
					offsetY       = 0,
					settings      = {
						parent       : this.parentNode,
						innerScroll  : true,
						stickyClass  : '',
						offsetTop    : 0,
						offsetBottom : 0, //$this.offset().top + $this.outerHeight(),
						helper       : '',
					};
				
				if( options ) {
					$.extend( settings, options );
				}
				
				if( $this.outerHeight() + settings.offsetTop <= $window.height() ) {
					/*if ( ! this.isSticky ) {
						return;
					}
					
					this.isSticky = false;
					this.stickTo = 'scroll';
					
					$this.css({
						position : '',
						top      : '',
						left     : '',
						bottom   : '',
						width    : '',
					});
					
					$(this.helper).remove();*/
					//_stickyScrollUnstick( $this );
					
					if( scrollTop > lastScrollTop ) {
						/*if( this.stickTo == 'bottom' ) {
							this.stickTo = 'scroll';
							offsetY      = $this.offset().top - $(this.helper).offset().top;
							
							$this.css({
								position : 'absolute',
								top      : offsetY,
								left     : this.originalLeft - $this.parent().offset().left,
								bottom   : '',
								width    : this.originalWidth,
							});
						} else */if( this.stickTo != 'top' && $this.offset().top - settings.offsetTop < scrollTop && $this.parent().offset().top + $this.parent().outerHeight() > scrollTop + $window.height()  ) {
							this.stickTo = 'top';
		
							$this.css({
								position : 'fixed',
								top      : settings.offsetTop,
								left     : this.originalLeft,
								bottom   : '',
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						//} else if( this.stickTo == 'top' && $this.parent().offset().top + $this.parent().outerHeight() <= scrollTop + $window.height() ) {
						} else if( this.stickTo == 'top' && $this.offset().top + $this.outerHeight() >= $this.parent().offset().top + $this.parent().outerHeight() ) {
							this.stickTo = 'scroll';
							offsetY      = $this.offset().top - $(this.helper).offset().top;
		
							$this.css({
								position : 'absolute',
								top      : offsetY,//'',
								left     : this.originalLeft - $this.parent().offset().left,
								bottom   : '',//0,
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						}
					} else if( scrollTop < lastScrollTop ) {
						if( this.stickTo != 'top' && $this.offset().top >= scrollTop + settings.offsetTop && $this.offset().top > $this.parent().offset().top ) {
							this.stickTo = 'top';
		
							$this.css({
								position : 'fixed',
								top      : settings.offsetTop,
								left     : this.originalLeft,
								bottom   : '',
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						} else if( this.stickTo == 'top' && $this.parent().offset().top >= scrollTop + settings.offsetTop ) {
							this.stickTo  = 'scroll';
							this.isSticky = false;
							
							$this.css({
								position : '',
								top      : '',
								left     : '',
								bottom   : '',
								width    : '',
							});
							
							$(this.helper).remove();
						}
					}
					
					return;
				}
				
				this.isSticky = true;
				
				if( $this.outerHeight() + settings.offsetTop > $window.height() ) {
					/*if( scrollTop < 0 ) {
						if ( this.stickTo != 'top' ) {
							this.stickTo = 'top';
							
							$this.css({
								position : 'fixed',
								top      : settings.offsetTop,
								bottom   : '',
							});
						}
						
						return;
					} else */ //if( scrollTop + $window.height() > $document.height() - settings.offsetBottom ) {
					/*if( scrollTop + $window.height() - settings.offsetBottom > $this.parent().offset().top + $this.parent().outerHeight() ) {
						if ( this.stickTo != 'bottom' ) {
							this.stickTo = 'bottom';
							
							$this.css({
								position : 'fixed',
								top      : '',
								left     : this.originalLeft,
								bottom   : settings.offsetBottom,
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						}
						
						return;
					}*/
					
					if( scrollTop > lastScrollTop ) {
						if( this.stickTo == 'top' ) {
							this.stickTo = 'scroll';
							//offsetY      = $this.offset().top - ( scrollTop - lastScrollTop );
							offsetY      = $this.offset().top - $(this.helper).offset().top;
							
							/*if( offsetY + $this.outerHeight() < scrollTop + $window.height() ) {
								offsetY = scrollTop + $window.height() - $this.outerHeight();
							}*/
							
							$this.css({
								position : 'absolute',
								top      : offsetY,
								left     : this.originalLeft - $this.parent().offset().left,
								bottom   : '',
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						} else if( this.stickTo != 'bottom' && $this.offset().top + $this.outerHeight() < scrollTop + $window.height() - settings.offsetBottom && $this.parent().offset().top + $this.parent().outerHeight() + settings.offsetBottom > scrollTop + $window.height() ) {
							this.stickTo = 'bottom';
		
							$this.css({
								position : 'fixed',
								top      : '',
								left     : this.originalLeft,
								bottom   : settings.offsetBottom,
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						} else if( this.stickTo == 'bottom'/*== 'bottom'*/ && $this.parent().offset().top + $this.parent().outerHeight() + settings.offsetBottom < scrollTop + $window.height() ) {
							this.stickTo = 'scroll';
							//offsetY      = $this.offset().top - $(this.helper).offset().top;
							offsetY      = $this.offset().top - $(this.helper).offset().top;
		
							$this.css({
								position : 'absolute',
								top      : offsetY,
								left     : this.originalLeft - $this.parent().offset().left,
								bottom   : '',//0,
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						}
					} else if( scrollTop < lastScrollTop ) {
						if( this.stickTo == 'bottom' ) {
							this.stickTo = 'scroll';
							//offsetY      = settings.offsetTop + ( lastScrollTop - scrollTop );
							offsetY      = $this.offset().top - $(this.helper).offset().top;
		
							/*if( offsetY + $this.outerHeight() > scrollTop + $window.height() ) {
								offsetY = scrollTop;
							}*/
		
							$this.css({
								position : 'absolute',
								top      : offsetY,
								left     : this.originalLeft - $this.parent().offset().left,
								bottom   : '',
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						//} else if( this.stickTo != 'top' && $this.offset().top >= scrollTop + $this.outerHeight() ) {
						} else if( this.stickTo != 'top' && $this.offset().top >= scrollTop + settings.offsetTop && $this.offset().top > $this.parent().offset().top ) {
							this.stickTo = 'top';
		
							$this.css({
								position : 'fixed',
								top      : settings.offsetTop,
								left     : this.originalLeft,
								bottom   : '',
								width    : this.originalWidth,
							});
							
							$(this.helper).insertBefore( $this );
						} else if( this.stickTo == 'top' && $this.parent().offset().top >= scrollTop + settings.offsetTop ) {
							this.stickTo  = 'scroll';
							this.isSticky = false;
							
							$this.css({
								position : '',
								top      : '',
								left     : '',
								bottom   : '',
								width    : '',
							});
							
							$(this.helper).remove();
						}
					}
				}
			});
			
			ticking = false;
			
//			window.requestAnimationFrame( _stickyScrollAnimate );
		}
		
		function _stickyScroll() {
			if( ! ticking ) {
				window.requestAnimationFrame( _stickyScrollAnimate );
				
				ticking = true;
			}
			
			lastScrollTop = scrollTop;
		}
		
		$window.on( 'scroll', _stickyScroll );
	}
})( jQuery );