@extends('admin.master')
@section('content')
@section('title')
@lang('attendance.miss_punch_attendance')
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
								{{ Form::open(array('route' => 'misspunch.MisspunchReport','id'=>'Misspunchreport')) }}
								<div class="col-md-1"></div>
								<div class="col-md-3">
									<div class="form-group employeeName">
										<label class="control-label" for="email">@lang('common.employee')<span class="validateRq">*</span></label>
										<select class="form-control employee_id select2"  name="employee_id">
											<option value="">---- @lang('common.please_select') ----</option>
											@foreach($employeeList as $value)
												<option value="{{$value->employee_id}}"  @if(@$value->employee_id == $employee_id) {{"selected"}} @endif> {{$value->first_name}} {{$value->last_name}}</option>
											@endforeach
										</select>
									</div>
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
								<table  id="example" class="table table-bordered display">
									<thead >
                                         <tr>
                                            <th>S/L</th>
                                            <th>@lang('common.employee_name')</th>
                                            <th>@lang('attendance.miss_punch_type')</th>
                                            <th>@lang('attendance.miss_punch_date')</th>
                                            <th>@lang('attendance.miss_punch_time')</th>
                                            <th>@lang('attendance.miss_punch_request')</th>
                                            <th>@lang('common.status')</th>
                                          
                                        </tr>
									</thead>
									<tbody>
										{!! $sl=null !!}
										@foreach($results AS $value)
											<tr>
												<td style="width: 100px;">{!! ++$sl !!}</td>
												<td>
													@if(isset($value->employee->first_name)) {!! $value->employee->first_name !!} @endif
													@if(isset($value->employee->last_name)) {!! $value->employee->last_name !!} @endif
												</td>
												<td>
													@if(isset($value->miss_punch_type)) {!! $value->miss_punch_type !!} @endif
												</td>
												<td>
													 {!! dateConvertDBtoForm($value->miss_punch_date) !!}
													
												</td>
												<td>
													{!! $value->miss_punch_time !!} 
													
												</td>
												<td>
													 {!! dateConvertDBtoForm($value->request_date) !!}
													
												</td>
												
												@if($value->status == 1)
													<td  style="width: 100px;">
														<span class="label label-warning">@lang('common.pending')</span>
													</td>
												@elseif($value->status == 2)
													<td  style="width: 100px;">
														<span class="label label-success">@lang('common.approved')</span>
													</td>
												@else
													<td  style="width: 100px;">
														<span class="label label-danger">@lang('common.rejected')</span>
													</td>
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
