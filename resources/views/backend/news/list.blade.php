<!DOCTYPE HTML>
<script src="{{ URL::asset('assets/js/backend/jquery.min.js') }}"></script>
@extends('admin_layout.master', ['pageSlug' => 'list'])
@push('css')
	<link href="{{ URL::asset('assets/css/dataTables.dataTables.min.css') }}" rel="stylesheet" />
	<link href="{{ URL::asset('assets/css/backend/backend_style.css') }}" rel="stylesheet" />
	<style>	
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            #background-color: #ccc;
            background-color: #d62c2c;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #2196F3;
        }

        input:focus+.slider {
            box-shadow: 0 0 1px #2196F3;
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }
    

</style>
@endpush

@section('content')
 <div class="row">
		
		<div class="col-12 grid-margin">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="{{ url('/dashboard') }}">Dashboard</a>
				</li>
				<li class="breadcrumb-item">
					<a href="{{url('admin/news/newslist')}}">All News</a>
				</li>
				<li class="breadcrumb-item active">All News List </li>
			</ol>
			<table  id="myTable" class="display">
				<thead style="background:#fff;">
				   <tr>
					<th style="color: #000;font-weight: 500;width:5%;">S.No.</th>
					<th style="color: #000;font-weight: 500;width:10%;">News of title </th>
					<th style="color: #000;font-weight: 500;width:20%;">Content </th>
					<th style="color: #000;font-weight: 500;width:20%;">Published_date </th>
					<th style="color: #000;font-weight: 500;width:15%;"> status </th>
					<th style="color: #000;font-weight: 500;width:15%;">Actions</th>
					<th style="color: #000;font-weight: 500;width:15%;">Edit/Update</th>
				   </tr>
				</thead> 
				<tbody>
				   {{ csrf_field() }}
				  
				   @if ( isset($adminnewslist) && count($adminnewslist) > 0 )
					   @php $a=0; @endphp
					  
		        	@foreach( $adminnewslist as $k => $v )
						   <tr>
							   <td>{{ $a+1+(( ( (isset($_GET['page'])) ? $_GET['page'] : 1 )-1)*10) }}.</td>
							   <td>{{ $v['title'] }}</td>
							   <td>{{ $v['content'] }}</td>
							   <td>{{ $v['news_published_date'] }}</td>
							   <td style="width: 10%;">
								@php $news_id = encrypt_decrypt('encrypt', $v['id']); @endphp
								@if( $v['status'] == 1 )
								Active												
								@else																
							In-active
								@endif
							</td>
							<td class="action-btns" id="news-actions-{{ encrypt_decrypt('encrypt', $v['id']) }}" class="text-center">
								<label class="switch">
									@php $id = encrypt_decrypt('encrypt', $v['id']); @endphp
									<input data-id="{{$id}}" class="toggle-class"  type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active" data-off="InActive" {{ $v->status ? 'checked' : '' }}>
									<span class="slider round"></span>
								</label>
							</td>
							   <td><a href="{{ url('/admin/news/get-edit-news') }}/{{$v['encrypted_id']}}" title="Edit News" class="actions list-actions">Edit News</a>
			</td>
							  
							  
						 </tr>

						   @php $a++; @endphp
					   @endforeach
				   @endif
			   </tbody>
		   </table>
			

			
    </div>
</div>
@endsection
<script type="text/javascript">
	$(document).ready( function () {
		$('#myTable').DataTable( {			
    select: true
} );
		
	} );
	   
		
	</script>
@push('js')

    <script src="{{ URL::asset('assets/js/backend/plugins/chartjs.min.js') }}"></script>
	<script src="{{ URL::asset('assets/js/dataTables.min.js') }}"></script>
	<script>
	
		$(function() {
			$('.toggle-class').change(function() {
				var id = $(this).data('id');
				var status = $(this).prop('checked') == true ? 1 : 0;
		if ( id ){
			if(status=='1'){
			var conf = confirm('Are you sure you want activate selected News Ticker ?');
			}else{ var conf = confirm('Are you sure you want deactive selected News Ticker?');}
			if (!conf) return false;
			else {
				$('#news-actions-' + id).addClass('loadingClass');
				setTimeout(() => {
					 var dataObj = { "_token": $("input[name=_token]").val(), "id": id,"status":status }
					
					$.ajax({
						type: 'POST',
						data: dataObj,
						url: "soft_delete_news",
						success: function(response) {
							if (response.message == 'Success' && response.status == 200) {
								window.location.reload();
							}
						}
					});
				}, 1000);
			}
		}
	})
	
	})
		 
	</script>
@endpush





