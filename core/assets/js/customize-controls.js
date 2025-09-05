(function( exports, $ ) {
	"use strict";
	var api  = wp.customize,
		args = enlightenment_customize_controls_args;

	api.CheckboxesControl = api.Control.extend({
		ready: function() {
			var control    = this,
				checkboxes = this.container.find('input[type="checkbox"]'),
				values     = ['latin'];

			checkboxes.each(function() {
				$(this).on('change', function(event) {
					values = [];

					checkboxes.each(function() {
						if(this.checked) {
							values.push( $(this).val() );
						}
					});

					if( values.length == 0 ) {
						values = ['latin'];
					}

					control.setting.set( values );
				});
			});
		},
	});

	api.WebFontsControl = api.Control.extend({
		ready: function() {
			var control    = this,
				checkboxes = control.container.find('input[type="checkbox"]'),
				values     = args.web_fonts.local;

			args.web_fonts.fonts = $.extend({}, values);

			control.fontlist = control.container.find('.google-fonts-list');

			// control.setting.set( values );

			checkboxes.on('change', function(event) {
				values = {};

				control.fontlist.find('input[type="checkbox"]').each(function() {
					if( $(this).is(':checked') ) {
						var value = {};
						value[ this.value ] = args.web_fonts.local[ this.value ];
						$.extend(values, value);
					}
				});

				control.setting.set( values );
			});

			enlightenment_build_font_list( control );
		},
	});

	api.SliderControl = api.Control.extend({
		ready: function() {
			var control = this,
				slider  = this.container.find('.slider'),
				input   = this.container.find('input[type="hidden"]');

			slider.slider({
				value: 7,
				min:   1,
				max:   10,
				step:  1,
				slide: function(event, ui) {
					control.setting.set( ui.value );
				}
			});

			this.setting.bind( function ( value ) {
				input.val( value );
			});
		},
	});

	api.ExportControl = api.Control.extend({
		ready: function() {
			var control  = this,
				link     = this.container.find('a');

			link.on('click', function(event) {
				if ( ! api.state( 'saved' )() ) {
					link.attr('target', '_blank');
				} else {
					link.removeAttr('target');
				}
			});
		},
	});

	api.ImportControl = api.UploadControl.extend({

		/**
		 * Callback handler for when an attachment is selected in the media modal.
		 * Gets the selected image information, and sets it within the control.
		 */
		select: function() {
			// Get the attachment from the modal frame.
			var node,
				attachment = this.frame.state().get( 'selection' ).first().toJSON(),
				mejsSettings = window._wpmejsSettings || {},
				media = ['image', 'media', 'upload', 'background', 'cropped_image', 'site_icon', 'header'];

			this.params.attachment = attachment;

			$.get( attachment.url, function( data ) {
				api.control.each( function ( control ) {
					if( control.id in data ) {
						control.setting.set( data[ control.id ] );

						if( -1 !== $.inArray( control.params.type, media ) ) {
							control.params.attachment = control.params.defaultAttachment;
						}
					}
				} );
			} );

			// No need for audio/video previews.
			this.cleanupPlayer();
		},
	});

	api.ResetControl = api.Control.extend({
		ready: function() {
			var control  = this,
				button   = this.container.find('.reset-button'),
				section  = control.section(),
				media = ['image', 'media', 'upload', 'background', 'cropped_image', 'site_icon', 'header'];

			button.on('click', function(event) {
				event.preventDefault();
				event.stopPropagation();

				_.each( api.section( section ).controls(), function( control ) {
					control.setting.set( args.defaults[ control.id ] );

					if( -1 !== $.inArray( control.params.type, media ) ) {
						control.restoreDefault( event );
					}
				});
			});
		},
	});

	$.extend( api.controlConstructor, {
		slider:     api.SliderControl,
		checkboxes: api.CheckboxesControl,
		webfonts:   api.WebFontsControl,
		import:     api.ImportControl,
		export:     api.ExportControl,
		reset:      api.ResetControl,
	});

	api( 'subsets', function( value ) {
		value.bind( function( to ) {
			if( api.value('filter_by_subsets')() ) {
				var control = wp.customize.control( 'web_fonts' );
				enlightenment_build_font_list( control, true );
			}
		} );
	} );

	api( 'google_api_key', function( value ) {
		value.bind( function( to ) {
			var control = wp.customize.control( 'web_fonts' );
			enlightenment_build_font_list( control, true );
		} );
	} );

	api( 'filter_by_subsets', function( value ) {
		value.bind( function( to ) {
			var control = wp.customize.control( 'web_fonts' );
			enlightenment_build_font_list( control, true );
		} );
	} );

	api( 'sort_fonts_by', function( value ) {
		value.bind( function( to ) {
			var control = wp.customize.control( 'web_fonts' );
			enlightenment_build_font_list( control, true );
		} );
	} );

	api( 'web_fonts', function( value ) {
		value.bind( function( to ) {
			var options = {},
				option;

			$.each(args.web_fonts.safe_fonts, function( font, family ) {
				option = {};
				option[ font ] = family.replace(/"/g, '');
				$.extend( options, option );
			});

			$.each(to, function( font, atts ) {
				option = {};
				option[ font ] = atts.family + ', ' + atts.category;
				$.extend( options, option );
			});

			api.control.each( function ( control ) {
				if( control.params.type == 'font-family' ) {
					var select = control.container.find('select'),
						option;

					select.html('');
					$.each(options, function( value, label ) {
						option = $('<option></option>').attr('value', value).text(label);
						if( control.setting() == value ) {
							option.attr('selected', 'selected');
						}
						select.append( option );
					} );
				}
			} );
		} );
	} );

	api.bind( 'ready', function() {
		var body = $( 'body' );

		api.panel.each( function( panel ) {
			if( panel.id.indexOf( 'edit-template-' ) !== 0 ) {
				return true;
			}

			var template = panel.id.replace( 'edit-template-', '' );

			_.each( panel.sections(), function( section ) {
				var hook = section.id.replace( 'template-' + template + '-hook-', '' );

				_.each( section.controls(), function( control ) {
					var sidepanel = $( '#available-functions-template_hooks-' + template + '-' + hook ),
						available = sidepanel.children('.available-functions-list' ),
						hooked    = control.container.children('.hooked-functions-list');

					hooked.sortable( {
						items       : '> .function-tpl',
						handle      : '.function-top',
						axis        : 'y',
						tolerance   : 'pointer',
						update      : function() {
							control.setting( hooked.sortable( 'toArray', {
								attribute : 'data-function-name',
							} ).join( ',' ) );
						},
					} );

					hooked.on( 'click', '.move-function-down', function( event ) {
						event.preventDefault();

						var item   = $( this ).closest( '.function-tpl' ),
							widget = hooked.data( 'ui-sortable' );

						item.insertAfter( item.next() );

						hooked.trigger('sortupdate');
						widget._trigger( 'update', null, widget._uiHash( widget ) );
					} );

					hooked.on( 'click', '.move-function-up', function( event ) {
						event.preventDefault();

						var item   = $( this ).closest( '.function-tpl' ),
							widget = hooked.data( 'ui-sortable' );

						item.insertBefore( item.prev() );

						hooked.trigger('sortupdate');
						widget._trigger( 'update', null, widget._uiHash( widget ) );
					} );

					hooked.on( 'click', '.item-delete', function( event ) {
						event.preventDefault();

						var widget = hooked.data( 'ui-sortable' );

						$( this ).closest( '.function-tpl' ).appendTo( available );

						hooked.trigger('sortupdate');
						widget._trigger( 'update', null, widget._uiHash( widget ) );
					} );

					control.container.children( '.add-new-function' ).on( 'click', function( event ) {
						event.preventDefault();

						if( body.hasClass('hooking-template-functions') ) {
							body.removeClass('hooking-template-functions');
							sidepanel.removeClass('visible');
						} else {
							body.addClass('hooking-template-functions');
							sidepanel.addClass('visible');
						}
					} );

					control.container.children( '.reorder-functions' ).on( 'click', function( event ) {
						event.preventDefault();

						control.container.toggleClass('reordering');
					} );

					available.on('click', '.function-tpl', function( event ) {
						event.preventDefault();

						var widget = hooked.data( 'ui-sortable' );

						$(this).appendTo( hooked );

						hooked.trigger('sortupdate');
						widget._trigger( 'update', null, widget._uiHash( widget ) );
					} );
				} );
			} );
		} );

		api.previewer.bind( 'enlightenment-template-editor', function( settings ) {
			var template = settings.template;

			_.each( api.panel( 'edit-template-' + template ).sections(), function( section ) {
				_.each( section.controls(), function( control ) {
					var setting   = control.setting(),
						hook      = control.id.replace( 'template_hooks[' + template + '][', '' ).slice( 0, -1 ),
						functions = settings.hooks[ hook ],
						available = $('#available-functions-template_hooks-' + template + '-' + hook + ' .available-functions-list'),
						hooked    = control.container.children('.hooked-functions-list'),
						widget    = hooked.data( 'ui-sortable' );

					if( setting !== '' ) {
						return true;
					}

					if( functions.length ) {
						_.each( functions, function( func ) {
							available.children( '.function-tpl' ).each(function() {
								var self = $( this );

								if( self.data( 'function-name' ) == func ) {
									self.appendTo( hooked );
								}
							});
						} );

						hooked.removeClass( 'empty' );

						hooked.trigger( 'sortupdate' );
						widget._trigger( 'update', null, widget._uiHash( widget ) );
					}

					control.container.removeClass( 'loading' );
				} );
			} );
		} );
	} );

	function enlightenment_build_font_list( control, refresh ) {
		if( typeof control == 'undefined' ) {
			return;
		}

		if( typeof refresh == 'undefined' ) {
			refresh = false;
		}

		var google_api_key    = api.value('google_api_key')(),
			sort_fonts_by     = api.value('sort_fonts_by')(),
			filter_by_subsets = api.value('filter_by_subsets')(),
			subsets           = api.value('subsets')(),
			local             = args.web_fonts.local,
			checkboxes        = control.container.find('input[type="checkbox"]'),
			font, subset, cont, checkbox, label;

		if( refresh ) {
			control.fontlist.html('');

			for( var i in local ) {
				font = local[i];

				if( filter_by_subsets ) {
					cont = false;

					for( var j in subsets ) {
						subset = subsets[j];

						if( -1 === $.inArray( subset, font.subsets ) ) {
							cont = true;
						}
					}

					if( cont ) {
						continue;
					}
				}

				family = {};
				family[ font.family ] = {
					family:   font.family,
					category: font.category,
					variants: font.variants,
					subsets:  font.subsets,
				};

				$.extend(args.web_fonts.fonts, family);

				checkbox = $('<input type="checkbox" value="' + font.family + '" name="_customize-checkboxes-web_fonts[]" />');

				label = $('<label>' + font.family + '<br/></label>').prepend(checkbox);

				label.appendTo(control.fontlist);

				checkbox.on('change', function(event) {
					values = {};

					control.fontlist.find('input[type="checkbox"]').each(function() {
						if( $(this).is(':checked') ) {
							var value = {};
							value[ this.value ] = args.web_fonts.fonts[ this.value ];
							$.extend(values, value);
						}
					});

					control.setting.set( values );
				});
			}
		}

		if( api.value('google_api_key')() != '' ) {
			$.ajax('https://www.googleapis.com/webfonts/v1/webfonts?sort=' + sort_fonts_by + '&key=' + google_api_key, {
				success: function( data, statusText ) {
					var fonts = data.items,
						family;

					control.fontlist.find('h3').remove();

					for( var i in data.items ) {
						font = data.items[i];

						if( font.family in local ) {
							continue;
						}

						if( filter_by_subsets ) {
							cont = false;

							for( var j in subsets ) {
								subset = subsets[j];

								if( -1 === $.inArray( subset, font.subsets ) ) {
									cont = true;
								}
							}

							if( cont ) {
								continue;
							}
						}

						family = {};
						family[ font.family ] = {
							family:   font.family,
							category: font.category,
							variants: font.variants,
							subsets:  font.subsets,
						};

						$.extend(args.web_fonts.fonts, family);

						checkbox = $('<input type="checkbox" value="' + font.family + '" name="_customize-checkboxes-web_fonts[]" />');

						label = $('<label>' + font.family + '<br/></label>').prepend(checkbox);

						label.appendTo(control.fontlist);

						checkbox.on('change', function(event) {
							values = {};

							control.fontlist.find('input[type="checkbox"]').each(function() {
								if( $(this).is(':checked') ) {
									var value = {};
									value[ this.value ] = args.web_fonts.fonts[ this.value ];
									$.extend(values, value);
								}
							});

							control.setting.set( values );
						});
					}
				},
				error: function(data, status, error) {
					var h3 = control.fontlist.find('h3');
					if( h3.length == 0 ) {
						h3 = $('<h3></h3>');
						h3.appendTo(control.fontlist)
					}
					h3.html( args.web_fonts.ajaxerror );
				},
			});
		}
	}
})( wp, jQuery );
