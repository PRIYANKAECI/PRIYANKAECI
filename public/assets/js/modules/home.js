var Swipes = new Swiper('.swiper-container', {
    loop: true,
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev', },
    pagination: { el: '.swiper-pagination', },
	autoplay: { delay: 2000, disableOnInteraction: false, pauseOnMouseEnter: true, },
});
$(document).ready(function () {
  jQuery("#owl-galleryimages").owlCarousel({
    autoplay: true,
    rewind: false,
    margin: 7,
    loop: false,
    responsiveClass: true,
    autoHeight: true,
    autoplayTimeout: 7000,
    smartSpeed: 500,
    nav: true,
    navText: [
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg>',
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg>'],
    responsive: {
      0: { items: 1 }, 600: { items: 3 }, 1024: { items: 4 }, 1366: { items: 5 }
    }
  });
  jQuery("#owl-featured").owlCarousel({
    autoplay: true,
    rewind: false,
    margin: 20,
    loop: false,
    responsiveClass: true,
    autoHeight: true,
    autoplayTimeout: 7000,
    singleItem: true,
    smartSpeed: 500,
    nav: true,
    navText: [
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg>',
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg>'],
    responsive: {
      0: { items: 1 }, 600: { items: 1 }, 1024: { items: 1 }, 1366: { items: 1 }
    }
  });

  jQuery("#owl-whatsnew").owlCarousel({
    autoplay: true,
    rewind: false,
    margin: 20,
    loop: false,
    responsiveClass: true,
    autoHeight: true,
    autoplayTimeout: 7000,
    smartSpeed: 500,
    nav: true,
    navText: [
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg>',
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg>'],
    responsive: {
      0: { items: 1 }, 600: { items: 3 }, 1024: { items: 4 }, 1366: { items: 5 }
    }
  });

  jQuery("#owl-mostdownloaded").owlCarousel({
    autoplay: true,
    rewind: false,
    margin: 20,
    loop: false,
    responsiveClass: true,
    autoHeight: true,
    autoplayTimeout: 7000,
    smartSpeed: 500,
    nav: true,
    navText: [
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg>',
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg>'],
    responsive: {
      0: { items: 1 }, 600: { items: 3 }, 1024: { items: 4 }, 1366: { items: 5 }
    }
  });

  jQuery("#owl-thumbpreviews").owlCarousel({
    autoplay: true,
    rewind: false,
    margin: 10,
    dots: false,
    loop: false,
    responsiveClass: true,
    autoHeight: true,
    autoplayTimeout: 7000,
    smartSpeed: 500,
    nav: true,
    navText: [
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg>',
      '<svg width="20" height="80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg>'],
    responsive: {
      0: { items: 1 }, 600: { items: 3 }, 1024: { items: 4 }, 1366: { items: 7 }
    }
  });
});

function viewFiles(res) {
  var response = JSON.parse(res);
  if (response && response.length > 0) {
    var htm = '';
    $.each(response, function (k, v) {
      htm += '<div class="row" style="border-bottom:1px solid #ddd;padding:3px 0;color:#353c41;font-size:15px;">';
      htm += '<div class="col-md-10 pt-1">' + v.file_name + '<br/><small>' + v.file_size + '</small></div>';
      htm += '<div class="col-md-2"><p class="pull-right text-right mb-0" style="padding-top:12px;"><a href="' + dm + v.attachment + '" style="width:100%;background:#3e4148;color:#ffffff;font-size:13px;border-radius:0;padding:7px 18px;" title="Download" class="btn btn-success" download>Download</a></p></div>';
      htm += '</div>';
    });
  }
  $('#filesDownloadModal #download_files').html(htm);
  $('#filesDownloadModal').modal('show');
}

function viewFilesDeatailPage(r_id, modal_id) {
  if (r_id) {
    var dataObj = { "_token": $("input[name=_token]").val(), "r_id": r_id }
    $.ajax({
      type: 'POST',
      data: dataObj,
      url: dm + "/get-detail-downloads",
      success: function (response) {
        if (response.message == 'Success' && response.status == 200) {
          var resource_attachments = response.resource_attachments;
          if (resource_attachments.length > 0) {
            var htm = '';
            $.each(resource_attachments, function (k, v) {
              htm += '<div class="row mainRow">';
              htm += '<div class="col-md-10 pt-1">' + v.file_name + '<br/><small>' + v.file_size + '</small></div>';
              htm += '<div class="col-md-2 smallerDiv"><p class="smallerDivP pull-right text-right mb-0"><a href="' + dm + v.attachment + '" title="Download" class="btn btn-success smallerDivA" download>Download</a></p></div>';
              htm += '</div>';
            });
            $('#' + modal_id + ' #download_files').html(htm);
            $('#' + modal_id).modal('show');
          }
        }
      }
    });
  }
}
