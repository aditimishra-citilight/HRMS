@extends('admin.master')
@section('content')
@section('title')
@lang('attendance.dailyvisit')
@endsection
<style>
	.employeeName{
		position: relative;
	}
	#employee_id-error{
		position: absolute;
		top: 66px;
		left: 0;
		width: 100%he;
		width: 100%;
		height: 100%;
	}
		/*
		tbody {
			display:block;
			height:500px;
			overflow:auto;
		}
		thead, tbody tr {
			display:table;
			width:100%;
			table-layout:fixed;
		}
		thead {
			width: calc( 100% - 1em )
		}*/


</style>
<script>
    jQuery(function (){
        $("#monthlyAttendance").validate();
     });

</script>
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
			<ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
				<li>@yield('title')</li>
			</ol>
		</div>

	</div>

	<div class="row">
		<div class="col-sm-12">
			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i>@yield('title')</div>
				<div class="panel-wrapper collapse in" aria-expanded="true">
					<div class="panel-body">
						<div class="row">
							<div id="searchBox">
								{{ Form::open(array('route' => 'expsnsevisit.dailyvisit','id'=>'Misspunchreport')) }}
								<div class="col-md-1"></div>
								
								</div>
								<div class="col-md-3">
									<label class="control-label" for="email">@lang('common.from_date')<span class="validateRq">*</span></label>
									<div class="input-group">
										<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										<input type="text" class="form-control dateField required" readonly placeholder="@lang('common.from_date')"  name="from_date" value="@if(isset($from_date)) {{$from_date}}@else {{ dateConvertDBtoForm(date('Y-m-01')) }} @endif">
									</div>
								</div> 

								<div class="col-md-3">
									<label class="control-label" for="email">@lang('common.to_date')<span class="validateRq">*</span></label>
									<div class="input-group">
										<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										<input type="text" class="form-control dateField required" readonly placeholder="@lang('common.to_date')"  name="to_date" value="@if(isset($to_date)) {{$to_date}}@else {{ dateConvertDBtoForm( date("Y-m-t", strtotime(date('Y-m-01')))) }} @endif">
									</div>
								</div>
								<div class="col-md-2">
									<div class="form-group">
										<input type="submit" id="filter" style="margin-top: 25px; width: 100px;" class="btn btn-info " value="@lang('common.filter')">
									</div>
								</div>
								{{ Form::close() }}
							</div>
							</div>
						<hr>
						

						
                        <div class="table-responsive">
                        <table class="table table-hover manage-u-table" id="example">
									<thead >
                                         <tr>
                                            <th>#</th>
                                            <th>@lang('common.employee_name')</th>
                                            <th>Visit Type</th>
											<th>Visit With</th>
                                            <th>Visit Meeting Done</th>
                                            <th>Customer Name</th>
                                            <th>Mobile No of Customer</th>
                                            <th>Any order Received</th>
                                            <th>Clinic or Shop name</th>
                                            <th>Degree</th>
                                            <th>Email of Customer</th>
                                            <th>Area Name</th>
                                            <th>Existing Dealer / Supplier Name</th>
                                            <th>City</th>
                                            <th>Receptionist- Assistant contact number</th>
                                            <th>Comments</th>
                                            <th>BusinessCard</th>
                                            <th>Location</th>
											
                                          
				
                                            
                                        </tr>
									</thead>
									<tbody>
										{!! $sl=null !!}
										@foreach($results AS $value)
											<tr>
												<td style="width: 100px;">{!! ++$sl !!}</td>
												<td>
													@if(isset($value->first_name)) {!! $value->first_name !!} @endif
                                                    @if(isset($value->last_name)) {!! $value->last_name !!} @endif
													
												</td>
                                                <td>
													 {!! $value->visit_type !!} 
													
												</td>
                                                <td>
												{!! $value->visit_with !!} 
												</td>
											
                                                <td>
												 {!! $value->visit_meeting !!} 
													
												</td>
                                                <td>
												 {!! $value->customer_name !!}
													
												</td>
                                                <td>
												 {!! $value->mobile_customer !!}
													
												</td>

                                                <td>
													{!! $value->order_received !!}
													
												</td>
                                                <td>
													 {!! $value->clinic_shopname !!}
													
												</td>
                                                <td>
												{!! $value->degree !!}
													
												</td>
                                                <td>
												 {!! $value->email_customer !!} 
													
												</td>
                                                <td>
												 {!! $value->area !!}
													
												</td>
                                                <td>
													 {!! $value->dealer !!} 
													
												</td>
                                                <td>
													 {!! $value->city !!} 
													
												</td>
                                                <td>
												 {!! $value->recep !!}
													
												</td>

                                               
                                                <td>
												 {!! $value->comments !!}
													
												</td>
                                                <td>
                                              @if(isset($value->business_card))
                                                <a href="#" id="pop" onclick='viewimage("<?php echo $value->business_card ?>")'>
                                                   
                                                        View Image
                                                    </a>
											@endif
												</td>
                                                <td>
												<a href="http://www.google.com/maps/place/ {!! $value->lat !!}, {!! $value->lng !!}" title="View on Map" style="font-size: 37px;" target="_blank"><i class="fa fa-map-marker"></i></a>
													
												</td>

												

											
												
											</tr>
										@endforeach
									</tbody>
								</table>
						</div>
					
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection

