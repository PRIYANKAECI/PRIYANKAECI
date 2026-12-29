<!DOCTYPE HTML>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
@push('css')
	<link href="{{ URL::asset('assets/css/dataTables.dataTables.min.css') }}" rel="stylesheet" />
	<link href="{{ URL::asset('assets/css/backend/backend_style.css') }}" rel="stylesheet" />
@endpush

@extends('admin_layout.master', ['pageSlug' => 'dashboard'])

@section('content')



    <div class="row">
		
		<div class="col-12 grid-margin">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="{{ url('/dashboard') }}">Dashboard</a>
				</li>
				<li class="breadcrumb-item">
					<a href="{{url('admin/meetings/linklist')}}">All Meetings Link</a>
				</li>
				<li class="breadcrumb-item active">All Meeting Link List </li>
			</ol>
			<table  id="myTable" class="display">
				<thead style="background:#fff;">
				   <tr>
					  <th style="color: #000;font-weight: 500;width:5%;">S.No.</th>
					  <th style="color: #000;font-weight: 500;width:10%;">Meeting Link Name </th>
					  <th style="color: #000;font-weight: 500;width:20%;">Meeting Name</th>
					  <th style="color: #000;font-weight: 500;width:15%;"> Actions </th>
				   </tr>
				</thead> 
				<tbody>
				   {{ csrf_field() }}
				  
				   @if ( isset($adminmeetinglinklist) && count($adminmeetinglinklist) > 0 )
					   @php $a=0; @endphp
					  
		        	@foreach( $adminmeetinglinklist as $k => $v )
						   <tr>
							   <td>{{ $a+1+(( ( (isset($_GET['page'])) ? $_GET['page'] : 1 )-1)*10) }}.</td>
							   <td>{{ $v['name'] }}</td>
							   <td>{{ $v['meeting_id'] }}</td>
							   
							   <td><a href="{{ url('/admin/meetings/get-edit-meeting-link') }}/{{$v['encrypted_id']}}" title="Edit Meeting" class="actions list-actions">Edit Meeting</a>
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

@endpush





