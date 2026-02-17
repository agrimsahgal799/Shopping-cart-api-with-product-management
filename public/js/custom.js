var baseURL = window.location.origin;
// console.log(baseURL);

$(document).ready(function(){

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var swalObj = {
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 4000,
        color: '#ffffff',
        iconColor: '#ffffff'
    }

    var swalSuccess = {
        icon: "success",
        background: '#238a10'
    }

    var swalError = {
        icon: "error",
        background: '#dc3545',
    }
    
    $('#discount_status').change(function(){
        var thisVal = $(this).val();
        if(thisVal == 'yes'){
            $('#discount-wrap').removeClass('d-none');
        }
        else{
            $('#discount-wrap').addClass('d-none');
        }
    });

    let skuTimer = null;
    let skuRequest = null;    

    $('#pname').on('input', function(e){
        clearTimeout(skuTimer);

        var thisVal = $(this).val().trim();
        var action = $(this).data('action');

        if(thisVal === ''){
            $('#sku').val('');
            if(skuRequest){
                skuRequest.abort();
                skuRequest = null;
            }
            return;
        }

        skuTimer = setTimeout(function(){

            if(skuRequest){
                skuRequest.abort();
            }

            skuRequest = $.ajax({
                url: baseURL+'/admin/getUniqueSKU/'+encodeURIComponent(thisVal),
                method: 'GET',
                success:function(res){
                    console.log(res);
                    
                    if ($('#pname').val().trim() === '') return;
                    
                    if(action === 'create' || action === 'edit'){
                        $('#sku').val(res);
                    }
                },
                error:function(err){
                    if (err.statusText !== 'abort') {
                        console.error(err);
                    }
                }
            });
        }, 500);
    });

    $('.viewUser').on('click', function(){
        let userid = $(this).data('user');

        $.ajax({
            url: baseURL+'/admin/users/'+encodeURIComponent(userid),
            method: 'GET',
            success:function(res){
                console.log(res);
                $('#userName').html(res.user.name);
                $('#userEmail').html(res.user.email);
            },
            error:function(err){
                console.error(err);
            }
        });

        $('#viewUserBackdrop').modal('show');
    });

    $('.order-status').on('change', function(e){
        var thisSelect = $(this);
        var selectedValue = $(thisSelect).attr('data-selected');
        // console.log('selectedValue', selectedValue)
        var thisVal = $(thisSelect).val();
        // console.log('thisVal:', thisVal);
        const orderId = $(thisSelect).attr('data-id');

        if(selectedValue!=thisVal){

            Swal.fire({
                text: "Do you really want to change the order status?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Cancel`,
                allowOutsideClick: false,
                width: '20em',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-primary me-2',
                    denyButton: 'btn btn-danger'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    console.log('update status');

                    $.ajax({
                        url: baseURL+'/admin/orders/update',
                        method: 'POST',
                        data: {
                            _token : $('meta[name="csrf-token"]').attr('content'),
                            order_id: orderId, 
                            status: thisVal
                        },
                        success:function(res){
                            console.log(res);
                            if(res.error){
                                Swal.fire({
                                    ...swalObj,
                                    ...swalError,
                                    text: res.message
                                });
                            }
                            else{
                                Swal.fire({
                                    ...swalObj,
                                    ...swalSuccess,
                                    text: res.message,
                                });
                                $(thisSelect).attr('data-selected', thisVal);
                            }
                        },
                        error:function(err){
                            Swal.fire({
                                ...swalObj,
                                ...swalError,
                                text: err
                            });
                        }
                    });
                }
                else{
                    $(this).val(selectedValue);
                    return false;
                }
            });
        }
    })

    $('#removeImg').on('click', function(){
        // console.log('remove');
        $('#old-image').hide();
        $(this).prop('disabled', true);
        $('#undoImg').prop('disabled', false);
        $(document).find('input[name="remove_image"]').val('true');
    });

    $('#undoImg').on('click', function(){
        // console.log('undo');
        $('#old-image').show();
        $('#removeImg').prop('disabled', false);
        $(this).prop('disabled', true);
        $(document).find('input[name="remove_image"]').val('false');
    });

    $(document).on('submit', 'form', function () {

        let $form = $(this);
        let $submitBtn = $form.find('button[type="submit"], input[type="submit"]');

        // Disable all submit buttons inside the form
        $submitBtn.prop('disabled', true);

        // Optional: Change button text
        $submitBtn.each(function () {
            let $btn = $(this);

            if ($btn.is('button')) {
                $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
            }

            if ($btn.is('input')) {
                // $btn.data('original-text', $btn.val());
                $btn.val('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
            }
        });

    });

});