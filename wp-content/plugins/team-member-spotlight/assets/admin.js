jQuery(function($){
    const $form = $('#tms-add-form');
    const $msg  = $('#tms-form-msg');
    const $tbody= $('#tms-table-body');

    $form.on('submit', function(e){
        e.preventDefault();

        $msg.removeClass('tms-error tms-success').text('');

        const data = {
            action: 'tms_add_member',
            nonce: TMS_AJAX.nonce,
            member_name: $('#tms_member_name').val(),
            position: $('#tms_position').val(),
            bio: $('#tms_bio').val(),
            featured_until: $('#tms_featured_until').val()
        };

        $.post(TMS_AJAX.ajax_url, data, function(res){
            if (res && res.success) {
                $msg.addClass('tms-success').text(res.data.message);
                if (res.data.row_html) {
                    $tbody.prepend(res.data.row_html);
                }
                // reset form
                $form[0].reset();
            } else {
                let msg = (res && res.data && res.data.message) ? res.data.message : 'Error';
                $msg.addClass('tms-error').text(msg);
            }
        }).fail(function(){
            $msg.addClass('tms-error').text('Request failed.');
        });
    });
});
