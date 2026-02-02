@extends('admin.master')
@section('content')
@section('title')
@lang('attendance.expense')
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
								{{ Form::open(array('route' => 'expsnsevisit.expense','id'=>'Misspunchreport')) }}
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
                                            <th>Expense Type</th>
                                            <th>Date</th>
											<th>Total Amount</th>
                                            <th>Amount Paid by Employee</th>
                                            <th>Travel by</th>
                                            <th>Start City</th>
                                            <th>Destination City</th>
                                            <th>Food Type</th>
                                            <th>File</th>
											
                                          
				
                                            
                                        </tr>
									</thead>
									<tbody>
										{!! $sl=null !!}
										@foreach($results AS $value)
											<tr>
												<td style="width: 100px;">{!! ++$sl !!}</td>
												<td>
													@if(isset($value->name)) {!! $value->name !!} @endif
													
												</td>
                                                <td>
													@if(isset($value->expense_type)) {!! $value->expense_type !!} @endif
													
												</td>
											
												<td>
                                                @if($value->checoutdate!='0000-00-00')
                                               Checkin : {!! dateConvertDBtoForm($value->checkindate) !!} <br> Checkout:  {!! dateConvertDBtoForm($value->checoutdate) !!} 
													@else 
                                                    {!! dateConvertDBtoForm($value->checkindate) !!} 
                                                    @endif
												</td>
                                                <td>
													@if(isset($value->totalbillamount)) {!! $value->totalbillamount !!} @endif
													
												</td>
                                                <td>
													@if(isset($value->amountpaid)) {!! $value->amountpaid !!} @endif
													
												</td>
                                                <td>
													@if(isset($value->travel_by)) {!! $value->travel_by !!} @endif
													
												</td>
                                                <td>
													@if(isset($value->startcity)) {!! $value->startcity !!} @endif
													
												</td>
                                                <td>
													@if(isset($value->endcity)) {!! $value->endcity !!} @endif
													
												</td>
                                                <td>
													@if(isset($value->food_type)) {!! $value->food_type !!} @endif
													
												</td>
                                                <td>
                                              @if(($value->fileupload!=""))
                                                <a href="#" id="pop" onclick='viewimage("<?php echo $value->fileupload ?>")'>
                                                   
                                                        View Image
                                                    </a>
											@endif

											
												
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
