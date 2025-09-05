<?php

function enlightenment_entry_gallery( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'entry-gallery',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_entry_gallery_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	global $more;
	$more    = true;
	$content = get_the_content();
	$more    = false;

	$output = enlightenment_open_tag( $args['container'], $args['container_class'] );
	if( preg_match( '/\[(\[?)(gallery)(?![\w-])([^\]\/]*(?:\/(?!\])[^\]\/]*)*?)(?:(\/)\]|\](?:([^\[]*+(?:\[(?!\/\2\])[^\[]*+)*+)\[\/\2\])?)(\]?)/s', $content, $matches ) ) {
		$output .= do_shortcode( $matches[0] );
	}
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_entry_gallery', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_entry_image( $args = null ) {
	$defaults = array(
		'container'       => 'figure',
		'container_class' => 'entry-media',
		'caption_tag'     => 'figcaption',
		'caption_class'   => 'entry-media-caption',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_entry_gallery_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output = enlightenment_open_tag( $args['container'], $args['container_class'] );
	if( has_post_thumbnail() ) {
		$attachment = get_post( get_post_thumbnail_id() );
		$image      = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );

		$output .= '<a href="' . esc_url( $image[0] ) . '" title="' . the_title_attribute( array( 'echo' => false ) ) . '" rel="attachment">';
		$output .= wp_get_attachment_image( $attachment->ID, apply_filters( 'post_thumbnail_size', 'post-thumbnail' ), false );//, $attr );
		$output .= '</a>';
	} else {
		// Retrieve the last image attached to the post
		$attachments = get_posts( array(
			'numberposts'    => 1,
			'post_type'      => 'attachment',
			'post_mime_type' => 'image',
			'post_parent'    => get_the_ID()
		) );

		if( false !== enlightenment_get_first_caption() ) {
			$output .= enlightenment_get_first_caption();
		} elseif( count( $attachments ) ) {
			$attachment = $attachments[0];

			if( isset( $attachment ) && ! post_password_required() ) {
				$image = wp_get_attachment_image_src( $attachment->ID, 'full' );

				$output .= '<a href="' . esc_url( $image[0] ) . '" title="' . the_title_attribute( array( 'echo' => false ) ) . '"  rel="attachment">';
				$output .= wp_get_attachment_image( $attachment->ID, apply_filters( 'post_thumbnail_size', 'post-thumbnail' ) );
				$output .= '</a>';

				if( '' != $attachment->post_excerpt ) {
					$output .= enlightenment_open_tag( $args['caption_tag'], $args['caption_class'] );
					$output .= $attachment->post_excerpt;
					$output .= enlightenment_close_tag( $args['caption_tag'] );
				}
			}
		} elseif( false !== enlightenment_get_first_image() ) {
			$image = enlightenment_get_first_image();

			if( false === $image[1] ) {
				$image[1] = 580;
			}

			if( false === $image[2] ) {
				$image[2] = 360;
			}

			$output .= '<a href="' . esc_url( $image[0] ) . '" title="' . the_title_attribute( array( 'echo' => false ) ) . '"  rel="attachment">';
			$output .= '<img src="' . esc_url( $image[0] ) . '" alt="' . the_title_attribute( array( 'echo' => false ) ) . '" width="' . esc_attr( $image[1] ) . '" height="' . esc_attr( $image[2] ) . '" />';
			$output .= '</a>';
		}
	}
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_entry_image', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_entry_blockquote( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'entry-media',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_entry_blockquote_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output = '';

	global $more;
	$more    = true;
	$content = apply_filters( 'the_content', get_the_content( '', true ) );
	$more    = false;
	if( '' != $content ) {
		$document = new DOMDocument();
		libxml_use_internal_errors( true );
		$document->loadHTML( mb_convert_encoding( $content, 'html-entities', 'utf-8' ) );
		libxml_clear_errors();

		$blockquotes = $document->getElementsByTagName( 'blockquote' );

		if( ! empty( $blockquotes ) ) {
			$blockquote = $blockquotes->item(0);
			$document   = new DOMDocument();
			$document->appendChild( $document->importNode( $blockquote, true ) );

			$output .= enlightenment_open_tag( $args['container'], $args['container_class'] );
			$output .= $document->saveHTML();
			$output .= enlightenment_close_tag( $args['container'] );
		}
	}

	$output = apply_filters( 'enlightenment_entry_blockquote', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_entry_author_avatar( $args = null ) {
	$defaults = array(
		'container'       => 'figure',
		'container_class' => 'entry-author',
		'archive_link'    => true,
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_entry_blockquote_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output = enlightenment_open_tag( $args['container'], $args['container_class'] );

	if( $args['archive_link'] ) {
		$output .= '<a href="' . get_author_posts_url( get_the_author_meta( 'ID' ) ) . '">';
	}

	$output .= get_avatar( get_the_author_meta( 'ID' ), 78 );

	if( $args['archive_link'] ) {
		$output .= '</a>';
	}

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_entry_blockquote', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_entry_video( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'entry-attachment',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_entry_video_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	global $more;
	$more    = true;
	$content = get_the_content();
	$more    = false;
	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	if( preg_match( '/\[(\[?)(video)(?![\w-])([^\]\/]*(?:\/(?!\])[^\]\/]*)*?)(?:(\/)\]|\](?:([^\[]*+(?:\[(?!\/\2\])[^\[]*+)*+)\[\/\2\])?)(\]?)/s', $content, $matches ) ) {
		$output .= do_shortcode( $matches[0] );
	} else {
		$output .= enlightenment_get_first_embed();
	}

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_entry_video', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_entry_audio( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'entry-attachment',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_entry_audio_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	global $more;
	$more    = true;
	$content = get_the_content();
	$more    = false;
	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	if( preg_match( '/\[(\[?)(audio)(?![\w-])([^\]\/]*(?:\/(?!\])[^\]\/]*)*?)(?:(\/)\]|\](?:([^\[]*+(?:\[(?!\/\2\])[^\[]*+)*+)\[\/\2\])?)(\]?)/s', $content, $matches ) ) {
		$output .= do_shortcode( $matches[0] );
	} else {
		$output .= enlightenment_get_first_embed();
	}

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_entry_audio', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}
