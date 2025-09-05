jQuery(document).ready( function($) {
	var $document  = $(document),
		$whats_new = $('#whats-new'),
		$greeting  = $('.activity-greeting'),
		$whats_new_submit = $('#aw-whats-new-submit'),
		$activity_stream  = $('#activity-stream'),
		$social_profiles  = $('#we_social_profiles');
	
	if( $greeting.length ) {
		$whats_new.attr('placeholder', $greeting.text());
		$greeting.hide();
	}
	
	$document.on('bp_share_activity_ajax_form', function(event, form) {
		var $greeting = $('.activity-greeting', form);
		
		if( $greeting.length ) {
			$('#whats-new', form).attr('placeholder', $greeting.text());
			$greeting.hide();
		}
	});
	
	if( $whats_new_submit.length ) {
		var $loader = $('<span class="whats-new-loading" id="whats-new-loading"><i class="fa fa-spinner fa-pulse"></i></span>');
		$whats_new_submit.after($loader);
	}
	
	/* @mention Compose Scrolling */
	if( $whats_new.length && bp_get_querystring('r') ) {
		$.scrollTo.window().stop(true).scrollTo( $whats_new, 500, {
			offset : -174,
			easing : 'swing'
		} );
	}
	
	function hide_activity_delete_link(i, item) {
		var $item = $(item),
			del   = $item.find('.delete-activity, .delete-activity-single'),
			menu, meta, dropdown, toggle, icon;
		
		if( del.length ) {
			menu = $item.find('.more-activity-meta .dropdown-menu');
			
			if( menu.length ) {
				menu.prepend(del);
			} else {
				meta     = $item.find('.activity-meta');
				dropdown = $('<div class="more-activity-meta dropdown"></div>');
				toggle   = $('<a class="dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup"true" aria-expanded="false"></a>');
				icon     = $('<i class="fa fa-angle-down"></i>,');
				menu     = $('<div class="dropdown-menu"></div>');
				
				meta.append(dropdown);
				toggle.append(icon);
				dropdown.append(toggle);
				dropdown.append(menu);
				menu.append(del);
			}
		}
	}
	
	if( $activity_stream.length ) {
		$activity_stream.children('.activity-item').each(hide_activity_delete_link);
	}
	
	if( typeof rtMedia_update_plupload_config != 'undefined' ) {
		$('#' + rtMedia_update_plupload_config.drop_element).on( 'drop', function() {
			$('#aw-whats-new-submit').prop('disabled', false);
			
			$whats_new.parent().addClass( 'active' );
			$( '#whats-new-content' ).addClass( 'active' );
	
			var $whats_new_form = $('form#whats-new-form'),
				$activity_all = $( '#activity-all' );
	
			if ( $whats_new_form.hasClass('submitted') ) {
				$whats_new_form.removeClass('submitted');
			}
	
			// Return to the 'All Members' tab and 'Everything' filter,
			// to avoid inconsistencies with the heartbeat integration
			if ( $activity_all.length  ) {
				if ( ! $activity_all.hasClass( 'selected' ) ) {
					// reset to everything
					$( '#activity-filter-select select' ).val( '-1' );
					$activity_all.children( 'a' ).trigger( 'click' );
				} else if ( '-1' !== $( '#activity-filter-select select' ).val() ) {
					$( '#activity-filter-select select' ).val( '-1' );
					$( '#activity-filter-select select' ).trigger( 'change' );
				}
			}
		});
	}
	
	$( '#whats-new-form' ).off('focusout');
	
	/* For the "What's New" form, do the following on focusout. */
	$('#whats-new-form').on('focusout', function(e) {
		var elem = $(this);
		
		// Let child hover actions passthrough.
		// This allows click events to go through without focusout.
		setTimeout( function () {
			if( elem.find(':hover').length ) {
				return;
			}
			
			// Do not slide up if textarea has content.
			if( '' !== $whats_new.val() ) {
				return;
			}
			
			if( $('#rtmedia_uploader_filelist').children().length ) {
				return;
			}
			
			if( $('#select2-drop-mask:hover').length ) {
				return;
			}
			
			$('#aw-whats-new-submit').prop( 'disabled', true );
			
			$( '#whats-new-content' ).removeClass( 'active' );
			$whats_new.parent().removeClass( 'active' );
		}, 0);
	});
	
	/* Stream event delegation */
	$('div.activity').on( 'click', '.activity-meta .embed', function(event) {
		event.preventDefault();
		
		var $container = $('<div class="wp-embed-share-dialog"></div>'),
			$overlay   = $('<div class="wp-embed-share-dialog-overlay"></div>'),
			$spinner   = $('<div class="wp-embed-share-dialog-spinner"></div>'),
			$body      = $('body'),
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
			action  : 'we_bp_embed_sharing_dialog',
			post_id : $(this).data('activity-id'),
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
	
	$document.on('enlightenment_bp_post_update', function(event, item ) {
		hide_activity_delete_link(0, item);
		
		if( typeof $.fn.select2 != 'undefined' ) {
			$('select', item).select2({
				minimumResultsForSearch: 33,
			});
		}
	});
	
	$document.on('enlightenment_bp_activity_get_older_updates enlightenment_bp_activity_load_newest_updates', function(event, items ) {
		items.each(hide_activity_delete_link);
		
		if( typeof $.fn.select2 != 'undefined' ) {
			$('select', items).select2({
				minimumResultsForSearch: 33,
			});
		}
	});
	
	
	
	/**** Activity Comments *******************************************************/
	/* Activity list event delegation */
	$('div.activity').on( 'click', function(event) {
		var target = $(event.target),
			form;
		
		if( target.hasClass('acomment-reply') || target.parent().hasClass('acomment-reply') ) {
			if ( target.parent().hasClass('acomment-reply') ) {
				target = target.parent();
			}
			
			form = $( '#ac-form-' + target.attr('id').split('-')[2] );
			
			$.scrollTo.window().stop(true).scrollTo( form, 500, {
				offset:-window.innerHeight / 2 + 40,
				easing:'swing'
			} );
		}
	});
	
	$('.field-visibility-settings label').on('click', function(event) {
		$(this).closest('.dropdown').children('.current-visibility-level').text( $(this).children('.field-visibility-text').text() );
	});
	
	if( $social_profiles.length && typeof $.fn.sortable != 'undefined' ) {
		$('.social-profiles', $social_profiles).sortable({
			items       : '.input-group',
			handle      : '.handle',
			placeholder : 'ui-state-highlight',
		});
		
		$('.social-profiles .handle', $social_profiles).disableSelection();
		
		$('.remove-link', $social_profiles).click(function(event) {
			event.preventDefault();
			
			if( $('.social-profiles .input-group', $social_profiles).length > 1 ) {
				$(this).parent().parent().remove();
			} else {
				$(this).parent().parent().children('.form-control').val('');
			}
		});
		
		$('.add-new-link', $social_profiles).click(function(event) {
			event.preventDefault();
			
			var $entry = $('.social-profiles .input-group', $social_profiles).first().clone();
			
			$entry.children('.form-control').val('');
			
			$entry.find('.remove-link').click(function(event) {
				event.preventDefault();
				
				if( $('.social-profiles .input-group', $social_profiles).length > 1 ) {
					$(this).parent().parent().remove();
				} else {
					$(this).parent().parent().find('.form-control').val('');
				}
			});
			
			$('.social-profiles', $social_profiles).append( $entry );
			
			$entry.find('.form-control').focus();
		});
	}
	
	$('.entry-favorite-link, .entry-unfavorite-link').on('click', function(event) {
		event.preventDefault();
		
		var target    = $(this),
			type      = target.hasClass('entry-favorite-link') ? 'fav' : 'unfav',
			parent_id = target.data('activity-id'),
			icon, count;
		
		target.addClass('loading');
		
		$.post( ajaxurl, {
			action: 'activity_mark_' + type,
			'cookie': bp_get_cookies(),
			'id': parent_id,
			from_blog_post: true,
		}, function(response) {
			target.removeClass('loading');
			
			if( 'fav' === type ) {
				response = response.replace(BP_DTheme.remove_fav, '');
				
				target.html(response);
				
				target.removeClass('entry-favorite-link');
				target.addClass('entry-unfavorite-link');
			} else {
				response = response.replace(BP_DTheme.mark_as_fav, '');
				
				target.html(response);
				
				target.removeClass('entry-unfavorite-link');
				target.addClass('entry-favorite-link');
			}
		});
	});
	
	if( typeof $.fn.bpShareActivity != 'undefined' ) {
		$('.entry-utility .entry-shares').each(function() {
			$(this).bpShareActivity({
				selector : '.entry-share-link',
				id       : $(this).children('.entry-share-link').data('activity-id'),
			});
		});
		
		$('.comment-footer').each(function() {
			$(this).bpShareActivity({
				selector : '.comment-share-link',
				id       : $(this).children('.comment-share-link').data('activity-id'),
			});
		});
	}
	
	$('.comment-favorite-link, .comment-unfavorite-link').on('click', function(event) {
		event.preventDefault();
		
		var target    = $(this),
			type      = target.hasClass('comment-favorite-link') ? 'fav' : 'unfav',
			parent_id = target.data('activity-id');
		
		target.addClass('loading');
		
		$.post( ajaxurl, {
			action: 'activity_mark_' + type,
			'cookie': bp_get_cookies(),
			'id': parent_id,
			from_blog_comment: true,
		}, function(response) {
			target.removeClass('loading');
			
			target.html(response);
			
			if( 'fav' === type ) {
				target.removeClass('comment-favorite-link');
				target.addClass('comment-unfavorite-link');
			} else {
				target.removeClass('comment-unfavorite-link');
				target.addClass('comment-favorite-link');
			}
		});
	});
	
	$.ajaxPrefilter(function( options, originalOptions, jqXHR ) {
		// Modify options, control originalOptions, store jqXHR, etc
		if( typeof originalOptions.data == 'undefined' ) {
			return true;
		}
		
		if( typeof originalOptions.data.action == 'undefined' ) {
			return true;
		}
		
		if( originalOptions.data.action == 'activity_mark_fav' || originalOptions.data.action == 'activity_mark_unfav' ) {
			if( typeof originalOptions.data.from_comment != 'undefined' && originalOptions.data.from_comment ) {
				return true;
			}
			
			if( typeof originalOptions.data.from_blog_post != 'undefined' && originalOptions.data.from_blog_post ) {
				return true;
			}
			
			if( typeof originalOptions.data.from_blog_comment != 'undefined' && originalOptions.data.from_blog_comment ) {
				return true;
			}
			
			options.success = function(response) {
				var type   = originalOptions.data.action == 'activity_mark_fav' ? 'fav' : 'unfav',
					target = $('#activity-' + originalOptions.data.id + ' .' + type);
				
				target.removeClass('loading');
				
				target.html(response).attr('title', 'fav' === type ? BP_DTheme.remove_fav : BP_DTheme.mark_as_fav);
		
				if ( 'fav' === type ) {
					if ( !$('.item-list-tabs #activity-favs-personal-li').length ) {
						if ( !$('.item-list-tabs #activity-favorites').length ) {
							$('.item-list-tabs ul #activity-mentions').before( '<li id="activity-favorites"><a href="#">' + BP_DTheme.my_favs + ' <span>0</span></a></li>');
						}
		
						$('.item-list-tabs ul #activity-favorites span').html( Number( $('.item-list-tabs ul #activity-favorites span').html() ) + 1 );
					}
		
					target.removeClass('fav');
					target.addClass('unfav');
		
				} else {
					target.removeClass('unfav');
					target.addClass('fav');
		
					$('.item-list-tabs ul #activity-favorites span').html( Number( $('.item-list-tabs ul #activity-favorites span').html() ) - 1 );
		
					if ( !Number( $('.item-list-tabs ul #activity-favorites span').html() ) ) {
						if ( $('.item-list-tabs ul #activity-favorites').hasClass('selected') ) {
							bp_activity_request( null, null );
						}
		
						$('.item-list-tabs ul #activity-favorites').remove();
					}
				}
		
				if ( 'activity-favorites' === $( '.item-list-tabs li.selected').attr('id') ) {
					target.closest( '.activity-item' ).slideUp( 100 );
				}
				
				var comment = $( '#acomment-' + originalOptions.data.id ),
					type, button;
				
				if( comment.length ) {
					type = originalOptions.data.action == 'activity_mark_fav' ? 'fav' : 'unfav';
					
					if ( 'fav' === type ) {
						button = comment.find('.acomment-options .acomment-fav');
						
						if( button.length ) {
							button.text(BP_DTheme.remove_fav);
							
							button.removeClass('acomment-fav');
							button.addClass('acomment-unfav');
						}
					} else {
						button = comment.find('.acomment-options .acomment-unfav');
						
						if( button.length ) {
							button.text(BP_DTheme.mark_as_fav);
							
							button.removeClass('acomment-unfav');
							button.addClass('acomment-fav');
						}
					}
				}
			}
		}
		
		if( originalOptions.data.action == 'members_filter' ) {
			var nav    = $('#subnav'),
				top    = nav.parent(),
				offset = top.offset().top - 154,
				target = $('div.' + originalOptions.data.object);
			
			target.fadeTo(100, .5, function() {
				/* animate to top if called from bottom pagination */
				if( nav.length && window.scrollY > offset ) {
					$('html,body').animate({scrollTop: offset});
				}
			});
			
			options.success = function(response) {
				target.html(response);
				target.fadeTo(100, 1);
				$('.item-list-tabs li.selected').removeClass('loading');
			}
		}
	});
});