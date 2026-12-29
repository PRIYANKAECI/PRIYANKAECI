document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#login_via_ajax input').forEach(function (input) {
        input.addEventListener('dragenter', blockInputDrop);
        input.addEventListener('dragover', blockInputDrop);
        input.addEventListener('drop', blockInputDrop);
    });

    function blockInputDrop(event) {
        event.preventDefault();
        event.stopPropagation();
        return false;
    }
});

var loginPasswordPlain = '';

function setPasswordDisplayCaret(input, position) {
    setTimeout(function(){ input.setSelectionRange(position, position); }, 0);
}

function updatePasswordDisplay(input, value, caretPosition) {
    loginPasswordPlain = value;
    input.value = Array(value.length + 1).join('�');
    setPasswordDisplayCaret(input, caretPosition);
}

$('#login_secret_display').on('beforeinput', function(e){
    var inputEvent = e.originalEvent;
    if (!inputEvent || !inputEvent.inputType) { return; }

    e.preventDefault();
    var input = this;
    var start = input.selectionStart || 0;
    var end = input.selectionEnd || start;
    var value = loginPasswordPlain;
    var nextValue = value;
    var nextCaret = start;

    if (inputEvent.inputType === 'insertText') {
        var insertedText = inputEvent.data || '';
        nextValue = value.slice(0, start) + insertedText + value.slice(end);
        nextCaret = start + insertedText.length;
    } else if (inputEvent.inputType === 'deleteContentBackward') {
        if (start === end && start > 0) {
            nextValue = value.slice(0, start - 1) + value.slice(end);
            nextCaret = start - 1;
        } else {
            nextValue = value.slice(0, start) + value.slice(end);
            nextCaret = start;
        }
    } else if (inputEvent.inputType === 'deleteContentForward') {
        if (start === end) {
            nextValue = value.slice(0, start) + value.slice(end + 1);
        } else {
            nextValue = value.slice(0, start) + value.slice(end);
        }
        nextCaret = start;
    }

    updatePasswordDisplay(input, nextValue, nextCaret);
});

$('#login_secret_display').on('input', function(){
    if (this.value.indexOf('�') === -1) {
        updatePasswordDisplay(this, this.value, this.value.length);
    }
});

function encryptLoginPassword(callback){
	var nonceValue = 'higstscure^&';
    var encrypted = CryptoJS.AES.encrypt(JSON.stringify(loginPasswordPlain), nonceValue, {format: CryptoJSAesJson}).toString();
    var dataObj = { "_token": $("input[name=_token]").val(), "e": btoa(encrypted) }
    $.ajax({
        type: 'POST',
        data: dataObj,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        cache: false,
        xhrFields: { withCredentials: true },
        url: dm+"/admin/en_p",
        success: function(response) {
            if (response.message == 'Success' && response.status == 200) {
                document.getElementById("login_secret").value = response.e;
                if (typeof callback === 'function') { callback(); }
            } else {
                // fail-safe: re-enable submit button if encryption endpoint fails
                $('#login_via_ajax #subBtn').removeAttr('disabled').removeClass('loadingClass');
            }
        },
        error: function(xhr) {
            //console.error('en_p error', xhr.status, xhr.responseText);
            $('#login_via_ajax #subBtn').removeAttr('disabled').removeClass('loadingClass');
        }
    });
    // Debug helper: show token and cookies in console
    //console.log('CSRF meta:', $('meta[name="csrf-token"]').attr('content'));
    //console.log('Cookies:', document.cookie);
}

$('#otp').on('change', function(){
	var nonceValue = 'higstscure^&';
    var e = document.getElementById("otp").value;
    var encrypted = CryptoJS.AES.encrypt(JSON.stringify(e), nonceValue, {format: CryptoJSAesJson}).toString();
    var dataObj = { "_token": $("input[name=_token]").val(), "e": btoa(encrypted) }
    $.ajax({
        type: 'POST',
        data: dataObj,
        cache: false,
        xhrFields: { withCredentials: true },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        url: dm+"/admin/en_p",
        success: function(response) { if (response.message == 'Success' && response.status == 200) { document.getElementById("otp").value = response.e; } }
    });
});

function cryptoJsAesDecrypt(passphrase, jsonString) {
    var obj = JSON.parse(jsonString);
    var salt = CryptoJS.enc.Hex.parse(obj.s);
    var iv = CryptoJS.enc.Hex.parse(obj.iv);
    var ct = CryptoJS.enc.Base64.parse(obj.ct);
    var key = CryptoJS.EvpKDF(passphrase, salt, { keySize: 32 + 16, hasher: CryptoJS.algo.MD5, iterations: 1 });
    var aesKey = CryptoJS.lib.WordArray.create(key.words.slice(0, 8));   // 32 bytes
    var aesIv  = CryptoJS.lib.WordArray.create(key.words.slice(8, 12));  // 16 bytes
    var decrypted = CryptoJS.AES.decrypt( { ciphertext: ct }, aesKey, { iv: aesIv, mode: CryptoJS.mode.CBC, padding: CryptoJS.pad.Pkcs7 } );
    return decrypted.toString(CryptoJS.enc.Utf8);
}
$('#login_via_ajax.loginForm #subBtn').on('click', function(){
    $(this).prop('disabled', 'disabled').addClass('loadingClass');
    encryptLoginPassword(function(){
        $('#login_via_ajax')[0].submit();
    });
});
$('#login_via_ajax.otpForm #subBtn').on('click', function(){
    var otp = $('#otp').val();
    var captcha = $("#login_via_ajax.otpForm input[name='captcha']").val();
    //console.log( otp + ' ------------ !! I AM HERE !! ------- ' + captcha); return false;
    if ( otp && captcha ){
        $('#login_via_ajax.otpForm #subBtn').addClass('loadingClass');
        $('#login_via_ajax.otpForm #subBtn').prop('disabled',true);
        setTimeout(function () {
            var d_t = $('#d_t').val();
            var otp = $('#otp').val();
            var captcha = $("#login_via_ajax.otpForm input[name='captcha']").val();
            var data = { "d_t": d_t, "otp": otp, "captcha": captcha };
            var nonceValue = 'higstscure^&';
            var encrypted_data = CryptoJS.AES.encrypt(JSON.stringify(data), nonceValue, { format: CryptoJSAesJson }).toString();
            var dataObj = { "_token": $("input[name=_token]").val(), "d_t": encrypted_data }
            $.ajax({
                type: 'POST',
                data: dataObj,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: dm + "/admin/otpValidate",
                success: function (response) {
                    var dt = response.data;
                    var decrypted_data = cryptoJsAesDecrypt(nonceValue, dt);
                    if ( response.message == 'Success' && response.status == 200 && new RegExp("\\b200&Success\\b").test(decrypted_data) ) {
                        window.location = dm + '/admin/dashboard';
                    } else {
                        if ( new RegExp("\\b400&Not_Found\\b").test(decrypted_data) ) {
                            $('#otp_error').html('<p class="csp_css_18">Invalid OTP!! Please try again.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
                            $('#otp').val('');
                            $('#login_via_ajax.otpForm #subBtn').removeClass('loadingClass');
                            $('#login_via_ajax.otpForm #subBtn').removeAttr('disabled');
                            return false;
                        }
                        if ( new RegExp("\\b500&Failed\\b").test(decrypted_data) ) {
                            $('#otp_error').html('<p class="csp_css_18">Invalid OTP!! Please try again.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
                            $('#otp').val('');
                            $('#login_via_ajax.otpForm #subBtn').removeClass('loadingClass');
                            $('#login_via_ajax.otpForm #subBtn').removeAttr('disabled');
                            return false;
                        }
                        if ( new RegExp("\\b500&Invalid_Captcha\\b").test(decrypted_data) ) {
                            $('#otp_error').html('<p class="csp_css_18">Invalid Captcha!! Please try again.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
                            $('#otp').val('');
                            $('#login_via_ajax.otpForm #subBtn').removeClass('loadingClass');
                            $('#login_via_ajax.otpForm #subBtn').removeAttr('disabled');
                            return false;
                        }
                        if (new RegExp("\\b404&OTP_Expired\\b").test(decrypted_data)) {
                            $('#otp_error').html('<p class="csp_css_18">OTP Expired!! Please try again.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
                            $('#otp').val('');
                            $('#login_via_ajax.otpForm #subBtn').removeClass('loadingClass');
                            $('#login_via_ajax.otpForm #subBtn').removeAttr('disabled');
                            return false;
                        }
                    }
                    $('#login_via_ajax.otpForm #subBtn').removeAttr('disabled');
                    $('#login_via_ajax.otpForm #subBtn').removeClass('loadingClass');
                }
            });
        }, 2000);
    } else {
        $("#login_via_ajax.otpForm .otp-inp-grp").css({'border': '1px solid red', 'border-radius': '8px'});
        $("#login_via_ajax.otpForm input[name='captcha']").css({'border': '1px solid red'});
        $('#otp_error').html('<p class="csp_css_18">Please enter a valid OTP & Captcha.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
    }
});

$(".btn-refresh").click(function() {
    $.ajax({
		type: 'GET',
		url: dm+"/admin/refresh_captcha",
		success: function(data) {
			$(".captcha span").html(data.captcha);
        }
	});
});

$(".otp-refresh").click(function() {
    //$('.otp-refresh').addClass('smallLoadingClass');
    //$('.otp-refresh').addClass('disabled');
    $('#timerDiv').show();
    timer(60);
    setTimeout( function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: 'POST',
            url: dm+"/admin/refreshOtp",
            success: function( response ){
                var dt = response.data;
                var nonceValue = 'higstscure^&';
                var decrypted_data = cryptoJsAesDecrypt(nonceValue, dt);
                if ( response.message == 'Success' && response.status == 200 && new RegExp("\\b200&Success\\b").test(decrypted_data) ) {
                    $('.otp-refresh').removeClass('smallLoadingClass');
                    $('#otpSent').show().html('OTP Sent');
                } else {
                    if ( new RegExp("\\401&failed\\b").test(decrypted_data) ) {
                        $('#otp_error').html('<p class="csp_css_18">Something went wrong!! Please try again.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
                        $('#otp').val('');
                        $('.otp-refresh').removeClass('smallLoadingClass');
                        return false;
                    }
                    if ( new RegExp("\\b429&TooManyAttempts\\b").test(decrypted_data) ) {
                        $('#otp_error').html('<p class="csp_css_18">Too Many Attempts!! OTP resend is already in progress. Please wait.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
                        $('#otp').val('');
                        $('.otp-refresh').removeClass('smallLoadingClass');
                        return false;
                    }
                    if ( new RegExp("\\404&User_Not_Found\\b").test(decrypted_data) ) {
                        $('#otp_error').html('<p class="csp_css_18">Invalid Details Given!! Please try again.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
                        $('#otp').val('');
                        $('.otp-refresh').removeClass('smallLoadingClass');
                        return false;
                    }
                    if (new RegExp("\\500&Unable_To_Set_OTP\\b").test(decrypted_data)) {
                        $('#otp_error').html('<p class="csp_css_18">Unable to set OTP!! Please try again.</p>').css({'width': '100%','text-align': 'center','color': 'red'}).addClass('alert alert-danger red');
                        $('#otp').val('');
                        $('.otp-refresh').removeClass('smallLoadingClass');
                        return false;
                    }
                }
            }
        });
    }, 1000 );
});

let timerOn = true;
function timer(remaining) {
    var m = Math.floor(remaining / 60);
    var s = remaining % 60;
        m = m < 10 ? '0' + m : m;
        s = s < 10 ? '0' + s : s;
    document.getElementById('timer').innerHTML = m + ':' + s;
        remaining -= 1;
    if( remaining >= 0 && timerOn ) {
        setTimeout(function() {
            timer(remaining);
        }, 1000);
        return;
    }
    if(!timerOn) {
        // Do validate stuff here
        return;
    }
    // Do timeout stuff here
    $('.otp-refresh').removeClass('disabled');
    $('#timerDiv').hide();
    $('#otpSent').html('').hide();
}

$('#email').on('click focus', function () { $(this).removeAttr('readonly'); });
$('#login_via_ajax input[type="email"], #login_via_ajax input[type="password"], #login_via_ajax input[type="text"]').on('copy paste dragenter dragover drop', function (e) {
    e.preventDefault();
    e.stopPropagation();
});
$('#otp').on('copy paste', function (e) { e.preventDefault(); });
