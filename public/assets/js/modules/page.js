function loadMoreResources(){
    let loading = false;
    var last_ids = $('.ccodef_val').map(function() { return this.value; }).get();
        let lastIds = last_ids;
        loading = true;
        $('#loadData').addClass('loadingClass');
        var sub_uri_1 = ( ( rti && rti!='' ) ? '/'+rti : '' );
        var sub_uri_2 = ( ( sci && sci!='' ) ? '/'+sci : '' );
        var sub_uri_3 = ( ( ecl && ecl!='' ) ? '/'+ecl : '' );
        var uri = dm+'/resources/load_more_data'+sub_uri_1+sub_uri_2+sub_uri_3;
        var dataObj = { "_token": $("input[name=_token]").val(), "lst_ids": lastIds, "rti": rti, "sci": sci, "ecl": ecl };
        $.ajax({
            url: uri,
            type: 'POST',
            data: dataObj,
            success: function ( res ) { 
                if ( res ) { $('#mainResourcesDiv').append(res); } else { $(window).off('scroll'); }
                $('#loadData').removeClass('loadingClass');
                loading = false;
            }
        });
}

function filterEvents() {
    var filters = {};
    var s_t = $('#s_t').val();
    var s_m = $('#s_m').val();
    var s_y = $('#s_y').val();
    if ( s_t == '' && s_m == '' && s_y == '' ){
        $('#sr_err').show().html('Please provide a search criteria to proceed!!');
        return false;
    }
        filters.s_t = s_t;
        filters.s_m = s_m;
        filters.s_y = s_y;
    var a = JSON.stringify(filters);
    window.location.href = dm+"/events/" + btoa(a);
}

function clearFilters() {
    $('#sr_err').hide();
    window.location.href = dm+"/events";
}

function filterRecords() {
    var filters = {};
    var s_b = $('#s_b').val();
    var sy_b = $('#sy_b').val();
    var ey_b = $('#ey_b').val();
    var s_t = $('#s_t').val();
    var tg_d = $('#tg_d').val();
    var r_t = $('#r_t').val();
    if ( s_b == '' && sy_b == '' && ey_b == '' && s_t == '' && tg_d == '' && r_t == '' ){
        $('#sr_err').show().html('Please provide a search criteria to proceed!!');
        return false;
    }
        filters.s_b = s_b;
        filters.sy_b = sy_b;
        filters.ey_b = ey_b;
        filters.s_t = s_t;
        filters.tg_d = tg_d;
        filters.r_t = r_t;
    var a = JSON.stringify(filters);
    window.location.href = dm+"/global-search/" + btoa(a);
}

function clearGlobalFilters() {
    $('#sr_err').hide();
    window.location.href = dm+"/";
}

function increaseDownloadCount(rs_id, rt_id, ra_id){
    if ( rs_id && rt_id ){
        var dataObj = { "_token": $("input[name=_token]").val(), "rs_id" : rs_id, "rt_id": rt_id, "ra_id" : ra_id }
        $.ajax({
            type: 'POST',
            data: dataObj,
            url: dm+"/increase-downloads-count",
            success: function(response) {
                if (response.message == 'Success' && response.status == 200) {
                    //if ( response.is_single_file != '' && response.is_single_file == 1 ){
                        var fileURL = response.file_path;
                        var filename = fileURL.substring(fileURL.lastIndexOf('/')+1);
                        download_file(response.file_path, filename);
                        setTimeout(function(){ reloadCounts(); }, 1000);
                    //}
                }
            }
        });
    }
}

function download_file(fileURL, fileName) {
    if ( !window.ActiveXObject ) {
        var save = document.createElement('a');
            save.href = fileURL;
            save.target = '_blank';
        var filename = fileURL.substring(fileURL.lastIndexOf('/')+1);
            save.download = fileName || filename;
	    if ( navigator.userAgent.toLowerCase().match(/(ipad|iphone|safari)/) && navigator.userAgent.search("Chrome") < 0) { document.location = save.href; } 
        else {
		    var evt = new MouseEvent('click', { 'view': window, 'bubbles': true, 'cancelable': false });
		        save.dispatchEvent(evt);
		    (window.URL || window.webkitURL).revokeObjectURL(save.href);
		}	
    } else if ( !! window.ActiveXObject && document.execCommand ) {
        var _window = window.open(fileURL, '_blank');
            _window.document.close();
            _window.document.execCommand('SaveAs', true, fileName || fileURL)
            _window.close();
    }
}

function reloadCounts(){
    if( $('#single_detail_page .right-div-details').is(':visible') ){
        $("#single_detail_page .right-div-details").load(" #single_detail_page .right-div-details > *");
    }
}