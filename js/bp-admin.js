jQuery(document).ready(function($) {
	var $mb = $('#we_social_profiles');
	
	$('.social-profiles', $mb).sortable({
		items       : 'p',
		handle      : '.handle',
		placeholder : 'ui-state-highlight',
	});
	
	$('.social-profiles .handle', $mb).disableSelection();
	
	$('.remove-link', $mb).click(function(event) {
		event.preventDefault();
		
		if( $('.social-profiles p', $mb).length > 1 ) {
			$(this).parent().remove();
		} else {
			$(this).parent().find('input[type="text"]').val('');
		}
	});
	
	$('.add-new-link', $mb).click(function(event) {
		event.preventDefault();
		
		var $entry = $('.social-profiles p', $mb).first().clone();
		
		$entry.find('input[type="text"]').val('');
		
		$entry.find('.remove-link').click(function(event) {
			event.preventDefault();
			
			if( $('.social-profiles p', $mb).length > 1 ) {
				$(this).parent().remove();
			} else {
				$(this).parent().find('input[type="text"]').val('');
			}
		});
		
		$('.social-profiles', $mb).append( $entry );
		
		$entry.find('input[type="text"]').focus();
	});
});