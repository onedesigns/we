jQuery(document).ready(function($) {
	var $form = $('#whats-new-form');
	
	if( 0 === $form.length ) {
		return false;
	}
	
	var events   = $._data($form.get(0), 'events'),
		handlers = [];
	
	if( typeof events.focusout != 'undefined' ) {
		$.each(events.focusout, function(key, value) {
			handlers.push(value.handler);
		});
	}
	
	function bp_scrape_url(event) {
		var $this = $(this),
			urls  = $this.val().match(/(https?:\/\/[^\s]+)/g);
		
		if( urls != null ) {
			$this.off('keyup', bp_scrape_url);
			$form.off('focusout');
			
			if( typeof objUploadView != 'undefined' ) {
				$('#rtmedia-add-media-button-post-update').hide();
				objUploadView.uploader.disableBrowse();
			}
			
			var url = urls[0],
				$loading = $('<span class="bp-url-scraper-loading" id="bp-url-scraper-loading"><i class="fa fa-spinner fa-pulse"></i></span>');
			
			$('#whats-new-submit').append($loading);
			
			$loading.addClass('loading');
			
			$.post(bp_url_scraper.ajaxurl, {
				action : 'bp_url_scraper',
				url    : url,
				width  : bp_url_scraper.width,
			}, function(data) {
				if( typeof data.url != 'undfined' ) {
					var $container  = $('<div class="bp-url-scraper" id="bp-url-scraper"></div>'),
						$remove     = $('<span class="bp-url-scraper-remove" id="bp-url-scraper-remove"></span>'),
						$inputembed = $('<input type="hidden" id="bp-url-scraper-embed" name="bp_url_scraper[embed]" value="0" />'),
						$inputimage = $('<input type="hidden" id="bp-url-scraper-image" name="bp_url_scraper[image]" value="" />'),
						$inputtitle = $('<input type="hidden" id="bp-url-scraper-title" name="bp_url_scraper[title]" value="" />'),
						$inputdesc  = $('<input type="hidden" id="bp-url-scraper-desc" name="bp_url_scraper[desc]" value="" />'),
						$inputurl   = $('<input type="hidden" id="bp-url-scraper-url" name="bp_url_scraper[url]" value="" />');
					
					$this.after($container);
					
					$container.on('drop', function(event) {
						event.preventDefault();
						event.stopPropagation();
						
						$this.removeClass('rtm-drag-drop-active');
						$this.removeAttr('style');
						$('#rtm-drop-files-title').hide();
					});
					
					$remove.on('click', function() {
						bp_scrape_url_destroy();
						
						$('#whats-new').focus();
					});
					
					$form.append($inputembed);
					$form.append($inputimage);
					$form.append($inputtitle);
					$form.append($inputdesc);
					$form.append($inputurl);
					
					$inputurl.val(data.url);
					
					if( data.embed ) {
						var $preview = $('<div class="bp-url-scraper-embed-container"></div>');
						
						$inputembed.val(1);
						
						$preview.html(data.embed);
						
						$preview.append( $remove );
						
						$container.append( $preview );
						
						if( typeof $.fn.fitVids != 'undefined' ) {
							$preview.fitVids();
						}
						
						$loading.removeClass('loading');
						$container.addClass('loaded');
						$container.css('max-height', 'none');
					} else {
						var $preview = $('<div class="bp-url-scraper-preview-container"></div>'),
							$images  = $('<div class="bp-url-scraper-preview-images"></div>'),
							$thumbs  = $('<div class="bp-url-scraper-preview-thumbs"></div>'),
							$title   = $('<h2 class="bp-url-scraper-preview-title"></h2>'),
							$desc    = $('<div class="bp-url-scraper-preview-description"></div>'),
							$url     = $('<a class="bp-url-scraper-preview-url" target="_blank"></a>');
						
						$inputtitle.val(data.title);
						$inputdesc.val(data.desc);
						
						$title.html( data.title );
						$desc.html( data.desc );
						$url.attr( 'href', data.url );
						$url.html( data.url );
						
						if( data.images.length ) {
							$preview.append( $images );
							$preview.append( $thumbs );
						}
						
						$preview.append( $title );
						$preview.append( $desc );
						$preview.append( $url );
						
						$preview.append( $remove );
						
						$container.append( $preview );
						
						var images = [],
							thumbs = [];
						
						if( data.images.length ) {
							var loaded = 0;
							
							$.each(data.images, function(i, src) {
								var image = new Image();
								
								image.onload = function() {
									loaded++;
									
									if( this.width >= 470 && this.height >= 245 ) {
										images.push(this);
									} else if( this.width >= 150 && this.height >= 150 ) {
										thumbs.push(this);
									}
									
									if( loaded == data.images.length ) {
										if( images.length ) {
											var bkgd = 'url(%s)';
											
											$inputimage.val(images[0].src);
											
											if( images.length > 1 ) {
												var $cont = $('<div class="bp-url-scraper-images-container"></div>'),
													$nav  = $('<ul class="bp-url-scraper-images-nav"></ul>'),
													$next = $('<li class="bp-url-scraper-next-image"><a href="#"></a></li>'),
													$prev = $('<li class="bp-url-scraper-prev-image"><a href="#"></a></li>');
												
												if( images.length > 5 ) {
													images = images.slice(0, 5);
												}
												
												$.each(images, function(i, image) {
													var $image = $('<div class="bp-url-scraper-preview-image"></div>');
													
													$image.css({
														backgroundImage : bkgd.replace('%s', image.src),
														width           : $images.outerWidth(),
														left            : i * $images.outerWidth(),
													});
													
													$cont.append($image);
												});
												
												$nav.append( $prev );
												$nav.append( $next );
												$images.append( $cont );
												$images.append( $nav );
												
												var contwidth  = images.length * $images.outerWidth(),
													curimage   = 0,
													translatex = 0;
												
												$cont.css('width', contwidth);
												
												$next.on('click', function(event) {
													event.preventDefault();
													
													curimage++;
													
													if( curimage == images.length) {
														curimage = 0;
													}
													
													$inputimage.val(images[curimage].src);
													
													translatex = -curimage * $images.outerWidth();
													
													$cont.css('transform', 'translate3d(' + translatex + 'px, 0, 0)');
												});
												
												$prev.on('click', function(event) {
													event.preventDefault();
													
													curimage--;
													
													if( curimage < 0) {
														curimage = images.length - 1;
													}
													
													$inputimage.val(images[curimage].src);
													
													translatex = -curimage * $images.outerWidth();
													
													$cont.css('transform', 'translate3d(' + translatex + 'px, 0, 0)');
												});
											} else {
												var $image = $('<div class="bp-url-scraper-preview-image"></div>');
												
												$image.css('background-image', bkgd.replace('%s', images[0].src));
												
												$images.append($image);
											}
											
											$thumbs.remove();
											
											$loading.removeClass('loading');
											$container.addClass('loaded');
											$container.css('max-height', $container.prop('scrollHeight'));
										} else if( thumbs.length ) {
											var bkgd  = 'url(%s)';
											
											$inputimage.val(thumbs[0].src);
											
											if( thumbs.length > 1 ) {
												var $cont = $('<div class="bp-url-scraper-thumbs-container"></div>'),
													$nav  = $('<ul class="bp-url-scraper-thumbs-nav"></ul>'),
													$next = $('<li class="bp-url-scraper-next-thumb"><a href="#"></a></li>'),
													$prev = $('<li class="bp-url-scraper-prev-thumb"><a href="#"></a></li>');
												
												if( thumbs.length > 5 ) {
													thumbs = thumbs.slice(0, 5);
												}
												
												$.each(thumbs, function(i, thumb) {
													var $thumb = $('<div class="bp-url-scraper-preview-thumb"></div>');
													
													$thumb.css('background-image', bkgd.replace('%s', thumb.src));
													
													$cont.append($thumb);
												});
												
												$nav.append( $prev );
												$nav.append( $next );
												$thumbs.append( $cont );
												$thumbs.append( $nav );
												
												var contwidth  = thumbs.length * 150,
													curthumb   = 0,
													translatex = 0;
												
												$cont.css('width', contwidth);
												
												$next.on('click', function(event) {
													event.preventDefault();
													
													curthumb++;
													
													if( curthumb == thumbs.length) {
														curthumb = 0;
													}
													
													$inputimage.val(thumbs[curthumb].src);
													
													translatex = -curthumb * 150;
													
													$cont.css('transform', 'translate3d(' + translatex + 'px, 0, 0)');
												});
												
												$prev.on('click', function(event) {
													event.preventDefault();
													
													curthumb--;
													
													if( curthumb < 0) {
														curthumb = thumbs.length - 1;
													}
													
													$inputimage.val(thumbs[curthumb].src);
													
													translatex = -curthumb * 150;
													
													$cont.css('transform', 'translate3d(' + translatex + 'px, 0, 0)');
												});
											} else {
												var $thumb = $('<div class="bp-url-scraper-preview-thumb"></div>');
												
												$thumb.css('background-image', bkgd.replace('%s', thumbs[0].src));
												
												$thumbs.append($thumb);
											}
											
											$images.remove();
											
											$loading.removeClass('loading');
											$container.addClass('loaded');
											$container.css('max-height', $container.prop('scrollHeight'));
										} else {
											$thumbs.remove();
											$images.remove();
											
											$loading.removeClass('loading');
											$container.addClass('loaded');
											$container.css('max-height', $container.prop('scrollHeight'));
										}
									}
								}
								
								image.src = src;
							});
						} else {
							$loading.removeClass('loading');
							$container.addClass('loaded');
							$container.css('max-height', $container.prop('scrollHeight'));
						}
					}
				} else {
					$loading.removeClass('loading');
				}
			});
		}
	}
	
	$('#whats-new').on('keyup', bp_scrape_url);
	
	function bp_scrape_url_destroy() {
		var $scraper = $('#bp-url-scraper');
		
		if( $scraper.length ) {
			$scraper.removeClass('loaded');
			$scraper.css('max-height', '');
			
			$('#bp-url-scraper-loading').remove();
			$('#bp-url-scraper-embed').remove();
			$('#bp-url-scraper-image').remove();
			$('#bp-url-scraper-title').remove();
			$('#bp-url-scraper-desc').remove();
			$('#bp-url-scraper-url').remove();
			
			setTimeout(function() {
				$scraper.remove();
				
				$.each(handlers, function(key, handler) {
					$form.on('focusout', handler);
				});
				
				if( typeof objUploadView != 'undefined' ) {
					$('#rtmedia-add-media-button-post-update').show();
					objUploadView.uploader.disableBrowse(false);
				}
			}, 250);
		}
	}
	
	function bp_scrape_url_confirm_rtmedia_drop(event) {
		var $scraper  = $('#bp-url-scraper'),
			$textarea = $('#whats-new');
		
		if( $scraper.length ) {
			if( confirm(bp_url_scraper.dropmsg) ) {
				bp_scrape_url_destroy();
			} else {
				event.preventDefault();
				event.stopPropagation();
				
				$textarea.removeClass('rtm-drag-drop-active');
				$textarea.removeAttr('style');
				$('#rtm-drop-files-title').hide();
			}
		} else {
			$textarea.off('keyup', bp_scrape_url);
		}
	}
	
	if( typeof rtmedia_bp_enable_activity != 'undefined' && rtmedia_bp_enable_activity == '1' ) {
		$('#whats-new').on('drop', bp_scrape_url_confirm_rtmedia_drop);
	}
	
	if( typeof objUploadView != 'undefined' ) {
		objUploadView.uploader.bind( 'FilesAdded', function(uploader, files) {
			$('#whats-new').off('keyup', bp_scrape_url);
		});
	}
	
	$.ajaxPrefilter(function( options, originalOptions, jqXHR ) {
		// Modify options, control originalOptions, store jqXHR, etc
		if( typeof originalOptions.data != 'undefined' && typeof originalOptions.data.action != 'undefined' && originalOptions.data.action == 'post_update' ) {
			var $inputurl = $('#bp-url-scraper-url');
			
			if( $inputurl.length && options.data.indexOf('bp_url_scraper') == -1 ) {
				var $inputembed = $('#bp-url-scraper-embed'),
					$inputimage = $('#bp-url-scraper-image'),
					$inputtitle = $('#bp-url-scraper-title'),
					$inputdesc  = $('#bp-url-scraper-desc');
				
				options.data += '&' + encodeURIComponent( 'bp_url_scraper[embed]' ) + '=' + encodeURIComponent( $inputembed.val() );
				options.data += '&' + encodeURIComponent( 'bp_url_scraper[image]' ) + '=' + encodeURIComponent( $inputimage.val() );
				options.data += '&' + encodeURIComponent( 'bp_url_scraper[title]' ) + '=' + encodeURIComponent( $inputtitle.val() );
				options.data += '&' + encodeURIComponent( 'bp_url_scraper[desc]' ) + '=' + encodeURIComponent( $inputdesc.val() );
				options.data += '&' + encodeURIComponent( 'bp_url_scraper[url]' ) + '=' + encodeURIComponent( $inputurl.val() );
			}
			
			if( $inputurl.length && options.data.indexOf('&content=&') != -1 ) {
				options.data = options.data.replace('&content=&', '&content=' + encodeURIComponent( '<!-- BP URL Scraper Placeholder Text -->' ) + '&');
			}
			
			var optsuccess  = options.success,
				origsuccess = originalOptions.success;
			
			options.success = function(data) {
				if(optsuccess != origsuccess) {
					optsuccess(data);
				} else {
					origsuccess(data);
				}
				
				bp_scrape_url_destroy();
				
				setTimeout(function() {
					$('#whats-new').on('keyup', bp_scrape_url);
				}, 250);
			}
		}
	});
});