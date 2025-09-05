(function($) {
	var $document = $(document);

	function widget_form( $widget ) {
		var $container          = $widget.children('.widget-inside').children('form').children('.widget-content'),
			$type               = $container.children('.type'),
			$query              = $container.children('.query'),
			$post_types         = $container.children('.post-types'),
			$post_type          = $container.children('.post-type'),
			$page               = $container.children('.page'),
			$pages              = $container.children('.pages'),
			$image_gallery      = $container.children('.image-gallery'),
			$author             = $container.children('.author'),
			$taxonomy           = $container.children('.taxonomy'),
			$term               = $container.children('.term'),
			$posts_count        = $container.children('.posts-count'),
			$lead_posts         = $container.children('.lead-posts'),
			$archive_link       = $container.children('.archive-link'),
			$archive_link_label = $container.children('.archive-link-label'),
			widget_id           = $container.children('.widget_number');

		$type.find('select').on('change', function() {
			var val = $(this).val();

			if( val == 'slider' || val == 'carousel' ) {
				$lead_posts.hide();
			} else {
				var query = $query.find('select').val();

				if( query == 'post_type' || query == 'page' ) {
					$lead_posts.hide();
				} else {
					$lead_posts.show();
				}
			}
		});

		$query.find('select').on('change', function() {
			var val  = $(this).val();
			var type = $type.find('select').val();

			if( val == 'sticky_posts' ) {
				$post_types.hide();
				$post_type.hide();
				$page.hide();
				$pages.hide();
				$image_gallery.hide();
				$author.hide();
				$taxonomy.hide();
				$term.hide();
				$posts_count.hide();
				$archive_link.hide();
				$archive_link_label.hide();

				if( type != 'slider' && type != 'carousel' ) {
					$lead_posts.show();
				}
			} else if( val == 'post_type_archive' ) {
				$post_types.show();
				$post_type.hide();
				$page.hide();
				$pages.hide();
				$image_gallery.hide();
				$author.hide();
				$taxonomy.hide();
				$term.hide();
				$posts_count.show();
				$archive_link.show();

				if( type != 'slider' && type != 'carousel' ) {
					$lead_posts.show();
				}

				if( $archive_link.find('input').is(':checked') ) {
					$archive_link_label.show();
				}
			} else if( val == 'post_type' ) {
				$post_types.show();
				$post_type.show();
				$page.hide();
				$pages.hide();
				$image_gallery.hide();
				$author.hide();
				$taxonomy.hide();
				$term.hide();
				$posts_count.hide();
				$lead_posts.hide();
				$archive_link.hide();
				$archive_link_label.hide();
			} else if( val == 'page' ) {
				$post_types.hide();
				$post_type.hide();
				$page.show();
				$pages.hide();
				$image_gallery.hide();
				$author.hide();
				$taxonomy.hide();
				$term.hide();
				$posts_count.hide();
				$lead_posts.hide();
				$archive_link.hide();
				$archive_link_label.hide();
			} else if( val == 'pages' ) {
				$post_types.hide();
				$post_type.hide();
				$page.hide();
				$pages.show();
				$image_gallery.hide();
				$author.hide();
				$taxonomy.hide();
				$term.hide();
				$posts_count.hide();
				$archive_link.hide();
				$archive_link_label.hide();

				if( type != 'slider' && type != 'carousel' ) {
					$lead_posts.show();
				}
			} else if( val == 'gallery' ) {
				$post_types.hide();
				$post_type.hide();
				$page.hide();
				$pages.hide();
				$image_gallery.show();
				$author.hide();
				$taxonomy.hide();
				$term.hide();
				$posts_count.hide();
				$archive_link.hide();
				$archive_link_label.hide();

				if( type != 'slider' && type != 'carousel' ) {
					$lead_posts.show();
				}
			} else if( val == 'author' ) {
				$post_types.hide();
				$post_type.hide();
				$page.hide();
				$pages.hide();
				$image_gallery.hide();
				$author.show();
				$taxonomy.hide();
				$term.hide();
				$posts_count.show();
				$archive_link.show();

				if( type != 'slider' && type != 'carousel' ) {
					$lead_posts.show();
				}

				if( $archive_link.find('input').is(':checked') ) {
					$archive_link_label.show();
				}
			} else if( val == 'taxonomy' ) {
				$post_types.hide();
				$post_type.hide();
				$page.hide();
				$pages.hide();
				$image_gallery.hide();
				$author.hide();
				$taxonomy.show();
				$term.show();
				$posts_count.show();
				$archive_link.show();

				if( type != 'slider' && type != 'carousel' ) {
					$lead_posts.show();
				}

				if( $archive_link.find('input').is(':checked') ) {
					$archive_link_label.show();
				}
			}
		});

		$post_types.find('select').on('change', function() {
			var $post_s = $post_type.find('select'),
				data    = {
				action    : 'enlightenment_ajax_get_post_types',
				post_type : $(this).val(),
				name      : 'widget-enlightenment-custom-query[' + widget_id + '][p]',
				id        : 'widget-enlightenment-custom-query-' + widget_id + '-p',
				value     : $post_s.val(),
			}

			$.post(ajaxurl, data, function(r) {
				var html = document.createElement( 'div' );

				$(html).html(r);
				$post_s.html( $( 'select', $(html) ).html() );
			});
		});

		$taxonomy.find('select').on('change', function() {
			var $term_s = $term.find('select'),
				data    = {
				action   : 'enlightenment_ajax_get_terms',
				taxonomy : $('.taxonomy select', container).val(),
				name     : 'widget-enlightenment-custom-query[' + widget_id + '][term]',
				id       : 'widget-enlightenment-custom-query-' + widget_id + '-term',
				value    : $term_s.val(),
			}

			$.post(ajaxurl, data, function(r) {
				var html = document.createElement( 'div' );

				$(html).html(r);
				$term.remove();
				$taxonomy.after( $(html).html() );
				$term = $container.children('.term');
			});
		});

		$archive_link.find('input').each(function() {
			var query = $query.find('select').val();

			if( query == 'post_type_archive' || query == 'author' || query == 'taxonomy' ) {
				if( $(this).is(':checked') ) {
					$archive_link_label.show();
				} else {
					$archive_link_label.hide();
				}
			}
		});

		$archive_link.find('input').on('change', function() {
			if( $(this).is(':checked') ) {
				$archive_link_label.show();
			} else {
				$archive_link_label.hide();
			}
		});
	}

	$document.ready(function() {
		$('#widgets-right .widget[id*="enlightenment-custom-query"]').each(function() {
			widget_form( $(this) );
		});
	});

	$document.on('widget-added', function(event, $widget) {
		if( $widget.attr('id').indexOf('enlightenment-custom-query') != -1 ) {
			widget_form( $widget );
		}
	});
})(jQuery);
