jQuery(document).ready(function($) {
    $('#contact-form').submit(function(e) {
        e.preventDefault();

        // Clear previous response message
        $('#response-message').html('');

        // Serialize form data
        var formData = $(this).serialize();

        // Add loading class to form
        $(this).addClass('loading');

        // AJAX request
        $.ajax({
            type: 'POST',
            url: contact_form_params.ajax_url,
            data: formData,
            dataType: 'json',
            success: function(response) {
                var $msg = $('<p></p>');
                if (response && response.success) {
                    $msg.addClass('text-success').text(response.data || 'Message sent successfully.');
                    $('#contact-form')[0].reset();
                } else {
                    $msg.addClass('text-danger').text((response && response.data) ? response.data : 'Unable to send message.');
                }
                $('#response-message').empty().append($msg);
            },
            error: function() {
                $('#response-message').empty().append(
                    $('<p class="text-danger"></p>').text('An error occurred. Please try again.')
                );
            },
            complete: function() {
                // Remove loading class from form
                $('#contact-form').removeClass('loading');
            }
        });
    });
});
