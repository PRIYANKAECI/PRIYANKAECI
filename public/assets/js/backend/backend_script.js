$('#dom, #published_date').datepicker({ dateFormat: 'dd-mm-yy' });
if ( $('#resourceTypeID').val() && $('#resourceTypeID').val() != '' ){ $('#resourceTypeID').trigger('change'); }

$('#resourceeForm').submit(function() { if ( $('#resourceeForm').valid() ) { $(this).find("button[type='submit']").prop('disabled',true); } });
//
$('#bannerForm').submit(function() { if ( $('#bannerForm').valid() ) { $(this).find("button[type='submit']").prop('disabled',true); } });
//
$('#eventForm').submit(function() { if ( $('#eventForm').valid() ) { $(this).find("button[type='submit']").prop('disabled',true); } });
//
$('#galleryForm').submit(function() { if ( $('#galleryForm').valid() ) { $(this).find("button[type='submit']").prop('disabled',true); } });
//
$('#newsForm').submit(function() { if ( $('#newsForm').valid() ) { $(this).find("button[type='submit']").prop('disabled',true); } });
//
$('#tagForm').submit(function() { if ( $('#tagForm').valid() ) { $(this).find("button[type='submit']").prop('disabled',true); } });

$(document).on('click', '.js-resource-action', function (e) {
    e.preventDefault();
    //
    var id = $(this).data('id');
    var action = $(this).data('action');
    if ( action === 'soft-delete' ) { SoftDeleteResource(id); }
    else if ( action === 'approve' ) { approveResource(id); }
    else if ( action === 'unpublish' ) { backToUnpublishResource(id); }
    else if ( action === 'feature' ) { featureResource(id); }
    else if ( action === 'unfeature' ) { unFeatureResource(id); }
});

$(document).on('click', '#loadMoreResources', function (e) {
    e.preventDefault();
    loadMoreData();
});

function loadMoreData(){
    let loading = false;
    var last_ids = $('.ccode_val').map(function() { return this.value; }).get();
        let lastIds = last_ids;
        loading = true;
        $('#loadData').addClass('loadingClass');
        var uri = dm+'/admin/resources/list/load_more_data';
        var dataObj = { "_token": $("input[name=_token]").val(), "lst_ids": lastIds };
        $.ajax({
            url: uri,
            type: 'POST',
            data: dataObj,
            success: function ( res ) {
                if ( res ) { $('#mainResourcesTable tbody').append(res); } else { $(window).off('scroll'); }
                $('#loadData').removeClass('loadingClass');
                loading = false;
            }
        });
}

$("#event_photos").on("change", function () {
    var allowedExtensions = ["png", "jpeg", "jpg"];
    var files = this.files;
    var errorMessage = "";
    if (files.length === 0 || files.length > 5) { $(".eventerror").html("Invalid file!! Max. upto 5 files of upto 5 mb each is allowed. Please try again."); return; }
    var count = ( parseInt($('#prevAttachmentCount').val()) + parseInt(files.length) );
    if ( count > 5 ) { $(".eventerror").html("Invalid file!! Max. upto 5 files of upto 5 mb each is allowed. Please try again."); return; }
    var doc_img = dm+'/assets/images/document.png';
    var del_img = dm+'/assets/images/admin/delete.png';
    $.each(files, function (index, file) {
        var fileName = file.name;
        var fileExtension = fileName.split('.').pop().toLowerCase();
        if ( count <= 5 && file.size < 5349557 ){
            if ($.inArray(fileExtension, allowedExtensions) === -1) { errorMessage += "Invalid file type: " + fileName + "<br>"; }
            else {
                var reader = new FileReader();
                    reader.onload = function (e) {
                        $("<span class=\"pip\">" +
                         "<img class=\"imageThumb\" width=\"100px\" height=\"100px\" src=\"" + e.target.result + "\" title=\"" + e.target.result + "\"/>" +
                         "<br/><span class=\"remove\">" + "<img class=\"event-photo-del\" src=\"" + del_img + "\" title=\"Delete Image\" />" + "</span>" +
                         "</span>").appendTo("#event-photos-parent").click(function(){
                             $(this).find(".remove").parent(".pip").remove();
                             count--;
                        });
                        $('#prevAttachmentCount').val(count);
                    };
                reader.readAsDataURL(file);
            }
        } else {
            errorMessage += "Invalid file!! Max. upto 5 files of upto 20 mb each is allowed. Please try again.";
        }
    });
    if (errorMessage) { $(".eventerror").html(errorMessage); }
});

// $("#attachment").on("change", function () {
//     var allowedExtensions = ["pdf", "doc", "docx", "ppt", "pptx"];
//     var files = this.files;
//     var errorMessage = "";
//     if (files.length === 0 || files.length > 5) { $(".docerror").html("Invalid file!! Max. upto 5 files of upto 20 mb each is allowed. Please try again."); return; }
//     var count = ( parseInt($('#prevAttachmentCount').val()) + parseInt(files.length) );
//     if ( count > 5 ) { $(".docerror").html("Invalid file!! Max. upto 5 files of upto 20 mb each is allowed. Please try again."); return; }
//     var doc_img = dm+'/assets/images/document.png';
//     var del_img = dm+'/assets/images/admin/delete.png';
//     $.each(files, function (index, file) {
//         var fileName = file.name;
//         var fileExtension = fileName.split('.').pop().toLowerCase();
//         if ( count <= 5 && file.size < 20349557 ){
//             if ($.inArray(fileExtension, allowedExtensions) === -1) { errorMessage += "Invalid file type: " + fileName + "<br>"; }
//             else {
//                 var reader = new FileReader();
//                     reader.onload = function (e) {
//                         $("<span class=\"pip\">" + "<img class=\"imageThumb\" src=\""+doc_img+"\" title=\"" + file.name + "\"/>" + "<br/><span class=\"remove\">" + "<img class=\"attachment-del-img\" src=\""+del_img+"\" title=\"Delete Image\" />" + "</span>" + "</span>").appendTo("#resource-parent").click(function() { $(this).find(".remove").parent(".pip").remove(); count--; });
// 						$('#prevAttachmentCount').val(count);
//                     };
//                 reader.readAsDataURL(file);
//             }
//         } else {
//             errorMessage += "Invalid file!! Max. upto 5 files of upto 20 mb each is allowed. Please try again.";
//         }
//     });
//     if (errorMessage) { $(".docerror").html(errorMessage); }
// });

function onResourceTypeChange(){
    var r_id = $('#resourceTypeID').val();
    if ( r_id ){
        if ( r_id == 9 ){ $('#election_calendar').show(); }
        var dataObj = { "_token": $("input[name=_token]").val(), "r_id": r_id }
        var uri = ( ( typeof(dm) != "undefined" && dm !== null ) ? dm+"/admin/resources/get-resource-sub-categories" : "/admin/resources/get-resource-sub-categories" );
        $.ajax({
            type: 'POST',
            data: dataObj,
            url: uri,
            success: function(response) {
                if (response.message == 'Success' && response.status == 200) {
                    var resource_sub_categories = response.resource_sub_categories;
                    if ( resource_sub_categories.length > 0 ){
                        var htm = '';
                            htm+= '<option value="">Select Sub Category</option>';
                        $('#resourceTypeSubCatID').html('');
                        $.each( resource_sub_categories, function( k, v ) { htm+= '<option value="'+v.id+'">'+v.title+'</option>'; });
                        $('#resourceTypeSubCatID').html(htm);
                        $('#sub_categories').show();
                        if(window.location.href.indexOf("edit") > -1) { $('#resourceTypeSubCatID').val(rssc); }
                    }
                }
            }
        });
    }
}

function resource_delete(id) {
    var conf = confirm('Are you sure you want to delete this attachment?');
    if (!conf) return false;
    else {
        var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
        $.ajax({
            type: 'POST',
            data: dataObj,
            url: dm+"/admin/resources/delete-resource-attachment",
            success: function(response) {
                if (response.message == 'Success' && response.status == 200) {
                    $('#res-div-' + id).css("display", "none");
                    //window.location.reload();
                }
            }
        });
    }
}

$("#gallery_photos").on("change", function () {
    var allowedExtensions = ["png", "jpeg", "jpg"];
    var files = this.files;
    var errorMessage = "";
    if (files.length === 0 || files.length > 5) { $(".galleryerror").html("Invalid file!! Max. upto 5 files of upto 5 mb each is allowed. Please try again."); return; }
    var count = ( parseInt($('#prevAttachmentCount').val()) + parseInt(files.length) );
    if ( count > 5 ) { $(".galleryerror").html("Invalid file!! Max. upto 5 files of upto 5 mb each is allowed. Please try again."); return; }
    var doc_img = dm+'/assets/images/document.png';
    var del_img = dm+'/assets/images/admin/delete.png';
    $.each(files, function (index, file) {
        var fileName = file.name;
        var fileExtension = fileName.split('.').pop().toLowerCase();
        if ( count <= 5 && file.size < 5349557 ){
            if ($.inArray(fileExtension, allowedExtensions) === -1) { errorMessage += "Invalid file type: " + fileName + "<br>"; }
            else {
                var reader = new FileReader();
                    reader.onload = function (e) {
                        $("<span class=\"pip\">" +
                         "<img class=\"imageThumb\" width=\"100px\" height=\"100px\" src=\"" + e.target.result + "\" title=\"" + e.target.result + "\"/>" +
                         "<br/><span class=\"remove\">" + "<img class=\"gallery-del-img\" src=\"" + del_img + "\" title=\"Delete Image\" />" + "</span>" +
                         "</span>").appendTo("#gallery-photos-parent").click(function(){
                             $(this).find(".remove").parent(".pip").remove();
                             count--;
                        });
                        $('#prevAttachmentCount').val(count);
                    };
                reader.readAsDataURL(file);
            }
        } else {
            errorMessage += "Invalid file!! Max. upto 5 files of upto 20 mb each is allowed. Please try again.";
        }
    });
    if (errorMessage) { $(".galleryerror").html(errorMessage); }
});

// function readBannerImageURL(input){
//     var allowedExtensions = ["jpeg", "jpg", "png"];
//     var files = input.files;
//     var errorMessage = "";
//     if (files.length === 0) { return; }
//     var fileName = input.files[0].name;
//     var fileExtension = fileName.split('.').pop().toLowerCase();
//     if ($.inArray(fileExtension, allowedExtensions) === -1) { errorMessage += "Invalid file type: " + fileName + "<br>"; }
//     else {
//         var reader = new FileReader();
//             reader.onload = function (e) {
//                 $('.image_htm').html('<img class="banner-img-view" src="'+e.target.result+'" alt="Display Image" />');
//             };
//             reader.readAsDataURL(input.files[0]);
//     }
//     if (errorMessage) { $(".disimgerror").html(errorMessage); }
// }

function readResDisplayImageURL(input){
    var allowedExtensions = ["jpeg", "jpg", "png"];
    var files = input.files;
    var errorMessage = "";
    if (files.length === 0) { return; }
    var fileName = input.files[0].name;
    var fileExtension = fileName.split('.').pop().toLowerCase();
    if ($.inArray(fileExtension, allowedExtensions) === -1) { errorMessage += "Invalid file type: " + fileName + "<br>"; }
    else {
        var reader = new FileReader();
            reader.onload = function (e) {
                $('.image_htm').html('<img class="res-display-image" src="'+e.target.result+'" alt="Display Image" />');
            };
            reader.readAsDataURL(input.files[0]);
    }
    if (errorMessage) { $(".disimgerror").html(errorMessage); }
}

function confirm_delete(id) {
    var conf = confirm('Are you sure you want to delete this attachment?');
    if (!conf) return false;
    else {
        var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
        $.ajax({
            type: 'POST',
            data: dataObj,
            url: "delete-event-attachment",
            success: function(response) {
                if (response.message == 'Success' && response.status == 200) {
                    $('#' + id).css("display", "none");
                    //window.location.reload();
                }
            }
        });
    }
}
function confirm_gal_delete(id) {
    var conf = confirm('Are you sure you want to delete this attachment?');
    if (!conf) return false;
    else {
        var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
        $.ajax({
            type: 'POST',
            data: dataObj,
            url: "delete-gallery-attachment",
            success: function(response) {
                if (response.message == 'Success' && response.status == 200) {
                    $('#' + id).css("display", "none");
                    //window.location.reload();
                }
            }
        });
    }
}

//

function SoftDeleteResource(id){
    if ( id ){
        var conf = confirm('Are you sure you want to soft delete the selected record?');
        if (!conf) return false;
        else {
            $('#resource-actions-' + id).addClass('loadingClass');
            setTimeout(() => {
                var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
                $.ajax({
                    type: 'POST',
                    data: dataObj,
                    url: dm+"/admin/resources/soft_delete_resource",
                    success: function(response) {
                        if (response.message == 'Success' && response.status == 200) {
                            window.location.reload();
                        }
                    }
                });
            }, 1000);
        }
    }
}

function approveResource(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Resource as Approved?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: dm+"/admin/resources/approve-resource",
                success: function(response) {
                    if (response.message == 'Success' && response.status == 200) {
                        window.location.reload();
                    }
                }
            });
        }
    }
}

function backToUnpublishResource(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Resource as Un-Published?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: dm+"/admin/resources/unpublish-resource",
                success: function(response) {
                    if (response.message == 'Success' && response.status == 200) {
                        window.location.reload();
                    }
                }
            });
        }
    }
}

function approveBanner(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Banner as Approved?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: dm+"/admin/banner_images/approve-banner",
                success: function(response) {
                    if (response.message == 'Success' && response.status == 200) {
                        window.location.reload();
                    }
                }
            });
        }
    }
}

function backToUnpublishBanner(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Banner as Un-Published?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: dm+"/admin/banner_images/unpublish-banner",
                success: function(response) {
                    if (response.message == 'Success' && response.status == 200) {
                        window.location.reload();
                    }
                }
            });
        }
    }
}

function featureResource(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Resource as Featured?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: dm+"/admin/resources/feature-resource",
                success: function(response) {
                    if (response.message == 'Success' && response.status == 200) {
                        window.location.reload();
                    }
                }
            });
        }
    }
}

function unFeatureResource(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Resource as Un-Featured?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: dm+"/admin/resources/unfeature-resource",
                success: function(response) {
                    if (response.message == 'Success' && response.status == 200) {
                        window.location.reload();
                    }
                }
            });
        }
    }
}

//

function SoftDeleteEvent(id){
    if ( id ){
        var conf = confirm('Are you sure you want to soft delete the selected record?');
        if (!conf) return false;
        else {
            $('#event-actions-' + id).addClass('loadingClass');
            setTimeout(() => {
                var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
                $.ajax({
                    type: 'POST',
                    data: dataObj,
                    url: "soft_delete_event",
                    success: function(response) {
                        if (response.message == 'Success' && response.status == 200) {
                            window.location.reload();
                        }
                    }
                });
            }, 1000);
        }
    }
}

function approveEvent(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Event as Approved?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: "approve-event",
                success: function(response) {
                    if (response.message == 'Success' && response.status == 200) {
                        window.location.reload();
                    }
                }
            });
        }
    }
}

function backToUnpublishEvent(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Event as Un-Published?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: "unpublish-event",
                success: function(response) {
                    if (response.message == 'Success' && response.status == 200) {
                        window.location.reload();
                    }
                }
            });
        }
    }
}

//

function SoftDeleteMember(id){
    if ( id ){
        var conf = confirm('Are you sure you want to soft delete the selected record?');
        if (!conf) return false;
        else {
            $('#member-actions-' + id).addClass('loadingClass');
            setTimeout(() => {
                var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
                $.ajax({
                    type: 'POST',
                    data: dataObj,
                    url: "soft_delete_member",
                    success: function(response) { if (response.message == 'Success' && response.status == 200) { window.location.reload(); } }
                });
            }, 1000);
        }
    }
}

function approveMember(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Member Country as Approved?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: "approve-member",
                success: function(response) { if (response.message == 'Success' && response.status == 200) { window.location.reload(); } }
            });
        }
    }
}

function backToUnpublishMember(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Member as Un-Published?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: "unpublish-member",
                success: function(response) { if (response.message == 'Success' && response.status == 200) { window.location.reload(); } }
            });
        }
    }
}

//

function SoftDeleteTag(id){
    if ( id ){
        var conf = confirm('Are you sure you want to soft delete the selected record?');
        if (!conf) return false;
        else {
            $('#tag-actions-' + id).addClass('loadingClass');
            setTimeout(() => {
                var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
                $.ajax({
                    type: 'POST',
                    data: dataObj,
                    url: "soft_delete_tag",
                    success: function(response) { if (response.message == 'Success' && response.status == 200) { window.location.reload(); } }
                });
            }, 1000);
        }
    }
}

function approveTag(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Tag as Approved?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: "approve-tag",
                success: function(response) { if (response.message == 'Success' && response.status == 200) { window.location.reload(); } }
            });
        }
    }
}

function backToUnpublishTag(id){
    if ( id ){
        var conf = confirm('Are you sure you want to mark this Tag as Un-Published?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: "unpublish-tag",
                success: function(response) { if (response.message == 'Success' && response.status == 200) { window.location.reload(); } }
            });
        }
    }
}

$(document).ready(function(){
    //

    jQuery.validator.addMethod("maliciousCheck", function(value, element) {
        let subArr = [];
        var bad_words = ['select * from', '<script>', '</script>', 'sleep(', 'delete', 'insert into'];
        $.each( bad_words, function( i, v ) { var check_index = value.toLowerCase().indexOf(v); if( check_index !== -1 ){ subArr.push( v ); } });
        return this.optional(element) || subArr.length <= 0;
    }, "Invalid/Malicious Content Found!!");

    jQuery.validator.addMethod("allowedPasswordCharacters", function(value, element) {
        var checkedValue = $(element).data('allowed-password-valid');
        if (typeof checkedValue !== 'undefined') {
            return checkedValue === true;
        }

        return this.optional(element) || isAllowedPasswordCharacters(value);
    }, "Password can contain only letters, numbers, and these special characters: @ . _ - ");

    jQuery.validator.addMethod("strongPassword", function(value, element) {
        var checkedValue = $(element).data('strong-password-valid');
        if (typeof checkedValue !== 'undefined') {
            return checkedValue === true;
        }

        return this.optional(element) || isStrongPassword(value);
    }, "Please enter a strong password. Use at least 1 uppercase letter, 1 number, 1 special character and keep it minimum 8 characters long.");

    $( "#profileForm #name" ).on('keyup', function(){
		var name = $('#name').val();
		if ( name.length > 100 ){
			$('#nameErr').html('Maximum 100 characters are allowed');
			return false;
		} else {
			$('#nameErr').html('');
			return true;
		}
	});

	$('#profileForm #password').on('click', function(){
        $(this).removeAttr('readonly');
        $(this).val('');
        $(this).removeData('strong-password-valid');
        $(this).removeData('allowed-password-valid');
    });

    $("#profileForm").validate({
		ignore: [],
		rules: {
			name: { required: true, maxlength:100, maliciousCheck:true },
			email: { required: true, email: true, maliciousCheck:true },
			password: { required: true, minlength: 8, allowedPasswordCharacters: true, strongPassword: true },
			password_confirmation: { required: true, minlength: 8, equalTo: '#password' }
		},
		messages: {
			name: { required: "Please enter Name", },
			email:{ required: "Please enter a valid Email", },
			password: {
				required: "Please enter New Password",
				minlength: "Please enter a strong password. Use at least 1 uppercase letter, 1 number, 1 special character and keep it minimum 8 characters long.",
				allowedPasswordCharacters: "Password can contain only letters, numbers, and these special characters: @ . _ -",
                strongPassword: "Please enter a strong password. Use at least 1 uppercase letter, 1 number, 1 special character and keep it minimum 8 characters long."
			},
			password_confirmation:{ required: "Please confirm New Password", },
		},
		errorPlacement: function(error, element) { error.insertAfter(element); },
		submitHandler: function(form) { form.submit(); }
	});

	//
	$( "#userForm #name" ).on('keyup', function(){
		var name = $('#name').val();
		if ( name.length > 100 ){
			$('#nameErr').html('Maximum 100 characters are allowed');
			return false;
		} else {
			$('#nameErr').html('');
			return true;
		}
	});

	$('#userForm #password').on('click', function(){ $(this).removeAttr('readonly'); });

	$( "#userForm #mobile" ).on('keyup', function(){
		var mobile = $('#mobile').val();
		if ( mobile.length > 10 ){
			$('#mobErr').html('Please enter valid mobile');
			return false;
		} else {
			$('#mobErr').html('');
			return true;
		}
	});

	if ( reqSegm && reqSegm == 'edit' ){
		$("#userForm").validate({
			ignore: [],
			rules: {
				name: { required: true, maxlength:100, maliciousCheck:true },
				email: { required: true, email: true, maliciousCheck:true },
				mobile: { required: true, maxlength:10, number: true, maliciousCheck:true },
			},
			messages: {
				name: { required: "Please enter Name", },
				email:{ required: "Please enter a valid Email", },
				mobile: { required: "Please enter a valid Mobile", },
			},
			errorPlacement: function(error, element) { error.insertAfter(element); },
			submitHandler: function(form) { form.submit(); }
		});
	} else {
		$("#userForm").validate({
			ignore: [],
			rules: {
				name: { required: true, maxlength:100, maliciousCheck:true },
				email: { required: true, email: true, maliciousCheck:true },
				mobile: { required: true, maxlength:10, number: true, maliciousCheck:true },
				password: { required: true, minlength: 8, strongPassword: true },
			},
			messages: {
				name: { required: "Please enter Name", },
				email:{ required: "Please enter a valid Email", },
				mobile: { required: "Please enter a valid Mobile", },
				password: {
					required: "Please enter Password",
					minlength: "Please enter a strong password. Use at least 1 uppercase letter, 1 number, 1 special character and keep it minimum 8 characters long.",
				strongPassword: "Please enter a strong password. Use at least 1 uppercase letter, 1 number, 1 special character and keep it minimum 8 characters long."
				},
			},
			errorPlacement: function(error, element) { error.insertAfter(element); },
			submitHandler: function(form) { form.submit(); }
		});
	}

    $("#eventForm").validate({
        ignore: [],
        rules: {
            title: { required: true, },
            description: { required: true, },
            'tag_id[]': { required: true, },
            start_date: { required: true, },
            end_date: { required: true, },
            //'event_photos[]': { extension: "jpeg,jpg,png" }
        },
        messages: {
            title: { required: "Please enter Title", },
            description: { required: "Please enter Description", },
            'tag_id[]': { required: "Please select Tags" },
            start_date: { required: "Please select Start Date", },
            end_date: { required: "Please select End Date", },
            //'event_photos[]': { extension:"Please upload valid file of extension jpeg/jpg/png!" }
        },
        errorPlacement: function(error, element) {
            if ( element.attr("name") == "description" ) {
                error.insertAfter('#cke_description');
            } else if ( element.attr("id") == "tag_id" ){
                error.insertAfter('.SelectBox');
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form) {
            form.submit();
        }
    });

    $("#resourceeForm").validate({
        ignore: [],
        rules: {
            resource_type_id: { required: true, },
            election_calendar: { required: function(element) { return $("#resourceTypeID").val() == "9"; } },
            title: { required: true, },
            description: { required: true, },
            publication_date: { required: true, },
            'tag_id[]': { required: true, }
        },
        messages: {
            resource_type_id: { required: "Please select Resource Type" },
            election_calendar: { required: "Please select Election Calendar Type" },
            title: { required: "Please enter Title", },
            description: { required: "Please enter Description", },
            'tag_id[]': { required: "Please select Tags" },
            start_date: { required: "Please select Start Date", },
            end_date: { required: "Please select End Date", }
        },
        errorPlacement: function(error, element) {
            if ( element.attr("name") == "description" ) { error.insertAfter('#cke_description'); }
            else if ( element.attr("id") == "tag_id" ){ error.insertAfter('.SelectBox'); }
            else { error.insertAfter(element); }
        },
        submitHandler: function(form) { form.submit(); }
    });

    if(window.location.href.indexOf("edit") > -1) {
        $("#bannerForm").validate({
            ignore: [],
            rules: {
                title: { required: true, },
                description: { required: true, },
                date: { required: true, },
            },
            messages: {
                title: { required: "Please enter Title", },
                description: { required: "Please enter Description", },
                date: { required: "Please select Date", },
            },
            errorPlacement: function(error, element) {
                if ( element.attr("name") == "description" ) { error.insertAfter('#cke_description'); }
                else if ( element.attr("id") == "path" ){ error.insertAfter('.disimgerror'); }
                else { error.insertAfter(element); }
            },
            submitHandler: function(form) { form.submit(); }
        });
    } else {
        $("#bannerForm").validate({
            ignore: [],
            rules: {
                title: { required: true, },
                description: { required: true, },
                date: { required: true, },
                path: { required: true }
            },
            messages: {
                title: { required: "Please enter Title", },
                description: { required: "Please enter Description", },
                date: { required: "Please select Date", },
                path: { required: "Please upload a valid file"  }
            },
            errorPlacement: function(error, element) {
                if ( element.attr("name") == "description" ) { error.insertAfter('#cke_description'); }
                else if ( element.attr("id") == "path" ){ error.insertAfter('.disimgerror'); }
                else { error.insertAfter(element); }
            },
            submitHandler: function(form) { form.submit(); }
        });
    }

    $("#tagForm").validate({
        ignore: [],
        rules: { title: { required: true, }, },
        messages: { title: { required: "Please enter Title", }, },
        errorPlacement: function(error, element) { error.insertAfter(element); },
        submitHandler: function(form) { form.submit(); }
    });

    $("#meetingform").validate({
        ignore: [],
        rules: {
            name: { required: true, },
            dom: { required: true, },
            place: { required: true, },
            published_date: { required: true, },
            excerpt: { required: true, },

            },
        messages: {
            name: { required: "Enter Meeting  Title", },
            dom: { required: "Select Date of Meeting" },
            place: { required: "Enter Place of Meeting" },
            published_date: { required: "Enter Publised date" },
            excerpt: { required: "Enter short description of meeting" },

        },
        errorPlacement: function(error, element) {
            error.insertAfter(element);
        }
    });

    $("#memberForm").validate({
        ignore: [],
        rules: {
            title: { required: true, },
            description: { required: true, },
            'tags[]': { required: true, },
            //thumbnail: { required: true, extension: "jpeg,jpg,png" }
        },
        messages: {
            title: { required: "Please enter Title", },
            description: { required: "Please enter Description", },
            'tags[]': { required: "Please select Tags" },
            //thumbnail: { required: "Please upload a Thumbnail", extension:"Please upload valid file of extension jpeg/jpg/png!" }
        },
        errorPlacement: function(error, element) {
            if ( element.attr("name") == "description" ) {
                error.insertAfter('#cke_description');
            } else if ( element.attr("id") == "tag_id" ){
                error.insertAfter('.SelectBox');
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form) {
            form.submit();
        }
    });
    $("#galleryForm").validate({
        ignore: [],
        rules: {
            title: { required: true, },
            galdescription: { required: true, },
            'tag_id[]': { required: true, },
            event_date: { required: true, },
            //end_date: { required: true, },
            //'event_photos[]': { extension: "jpeg,jpg,png" }
        },
        messages: {
            title: { required: "Please enter Title", },
            galdescription: { required: "Please enter Description", },
            'tag_id[]': { required: "Please select Tags" },
            event_date: { required: "Please Enter date of Event", },
           // end_date: { required: "Please select End Date", },
            //'event_photos[]': { extension:"Please upload valid file of extension jpeg/jpg/png!" }
        },
        errorPlacement: function(error, element) {
            if ( element.attr("name") == "galdescription" ) {
                error.insertAfter('#cke_description');
            } else if ( element.attr("id") == "tag_id" ){
                error.insertAfter('.SelectBox');
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form) {
            form.submit();
        }
    });

    $("#newsForm").validate({
        ignore: [],
        rules: { name: { required: true, }, content: { required: true, }, 'tags[]': { required: true, }, },
        messages: { name: { required: "Please enter Title", }, content: { required: "Please enter Description", }, 'tags[]': { required: "Please select Tags" }, },
        errorPlacement: function(error, element) { error.insertAfter(element); },
        submitHandler: function(form) { form.submit(); }
    });

});
function filterRecords() {
    var filters = {};
    var search_text = $('#search_text').val();
    if ( search_text == '' ){
        $('#sr_err').show().html('Please provide a search criteria to proceed!!');
        return false;
    }
        filters.search_text = search_text;
    var a = JSON.stringify(filters);
    window.location.href = dm+"/admin/"+reqSegm+"/list/" + btoa(a);
}

function clearFilters() {
    $('#sr_err').hide();
    window.location.href = dm+"/admin/"+reqSegm+"/list";
}

function readMemberThumbnailURL(input) {
    if (input.files && input.files[0]) {
        $('.member_thumb_htm').html('');
        var reader = new FileReader();
            reader.onload = function (e) {
                $('.member_thumb_htm').html('<img class="mem-thumb-image" src="'+e.target.result+'" alt="Member Thumbnail" />');
            };
            reader.readAsDataURL(input.files[0]);
    }
}

$('.toggle-class').change(function() {
    var id = $(this).data('id');
    var status = $(this).prop('checked') == true ? 1 : 0;
    if ( id ){
        if( status == '1' ){
            var conf = confirm('Are you sure you want deactive selected gallery ?');
        } else {
            var conf = confirm('Are you sure you want activate selected gallery?');
        }
        if (!conf) return false;
        else {
            $('#gallery-actions-' + id).addClass('loadingClass');
            setTimeout(() => {
                var dataObj = { "_token": $("input[name=_token]").val(), "id": id,"status":status }
                $.ajax({
                    type: 'POST',
                    data: dataObj,
                    url: "soft_delete_gallery",
                    success: function(response) {
                        if (response.message == 'Success' && response.status == 200) { window.location.reload(); }
                    }
                });
            }, 1000);
        }
    }
});

function approveUser(id){
    if ( id ){
        var conf = confirm('Are you sure you want to activate this User?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: "approve-user",
                success: function(response) { if (response.message == 'Success' && response.status == 200) { window.location.reload(); } }
            });
        }
    }
}

function backToUnpublishUser(id){
    if ( id ){
        var conf = confirm('Are you sure you want to deactivate this User?');
        if (!conf) return false;
        else {
            var dataObj = { "_token": $("input[name=_token]").val(), "id": id }
            $.ajax({
                type: 'POST',
                data: dataObj,
                url: "unpublish-user",
                success: function(response) { if (response.message == 'Success' && response.status == 200) { window.location.reload(); } }
            });
        }
    }
}

function passwordValue(password) {
	$('#password').val(SHA256(password));
}

function isAllowedPasswordCharacters(password) {
    return /^[A-Za-z0-9@._-]+$/.test(password);
}

function isStrongPassword(password) {
    return password.length >= 8
        && /[A-Z]/.test(password)
        && /[0-9]/.test(password)
        && /[@._-]/.test(password);
}

function pPasswordValue(password) {
    //$('#password').val(SHA256(password));
    $('#password').data('allowed-password-valid', isAllowedPasswordCharacters(password));
    $('#password').data('strong-password-valid', isStrongPassword(password));

    var nonceValue = 'higstscure^&';
    var e = document.getElementById("password").value;
    var encrypted = CryptoJS.AES.encrypt(JSON.stringify(e), nonceValue, {format: CryptoJSAesJson}).toString();
    var dataObj = { "_token": $("input[name=_token]").val(), "e": btoa(encrypted) }

    $.ajax({
        type: 'POST',
        data: dataObj,
        cache: false,
        url: dm+"/admin/users/profile/en_p",
        success: function(response) {
            if (response.message == 'Success' && response.status == 200) {
                document.getElementById("password").value = response.e;
            }
        }
    });
}

function confirmPasswordValue(password){
    //$('#password_confirmation').val(SHA256(password));
    var nonceValue = 'higstscure^&';
    var e = document.getElementById("password_confirmation").value;
    var encrypted = CryptoJS.AES.encrypt(JSON.stringify(e), nonceValue, {format: CryptoJSAesJson}).toString();
    var dataObj = { "_token": $("input[name=_token]").val(), "e": btoa(encrypted) }
    $.ajax({
        type: 'POST',
        data: dataObj,
        cache: false,
        url: dm+"/admin/users/profile/en_p",
        success: function(response) { if (response.message == 'Success' && response.status == 200) { document.getElementById("password_confirmation").value = response.e; } }
    });
}
