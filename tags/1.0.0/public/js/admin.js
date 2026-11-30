jQuery(document).ready(function ($) {

    let running = false;

    $('#picvop-start-bulk').on('click', function () {

        if (running) return;

        running = true;

        $('#picvop-progress').html(picvop_ajax.messages.starting);

        function processBatch() {

            $.ajax({
                url: picvop_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'picvop_bulk_optimize',
                    nonce: picvop_ajax.nonce
                },
                success: function (response) {
                    
                    $('#picvop-progress').removeClass('error success loading');

                    if (!response.success) {
                        $('#picvop-progress').html(picvop_ajax.messages.error_prefix + ' ' + response.data);
                        $('#picvop-progress').addClass('error').removeClass('loading');
                        running = false;
                        return;
                    }

                    if (response.data.done) {
                        $('#picvop-progress').html(response.data.message);
                        $('#picvop-progress').addClass('success').removeClass('loading');
                        running = false;
                    } else {
                        $('#picvop-progress').html(response.data.message);
                        $('#picvop-progress').addClass('loading');
                        processBatch();
                    }
                },
                error: function () {

                    $('#picvop-progress').html(picvop_ajax.messages.ajax_failed);
                    running = false;
                }
            });
        }

        processBatch();
    });

});