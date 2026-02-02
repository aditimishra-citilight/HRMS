@extends('admin.master')
@section('content')
@section('title')
@lang('payment.my_payroll')
@endsection
	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
			   <ol class="breadcrumb">
					<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
					<li>@yield('title')</li>
				</ol>
			</div>	

		</div>
					<div class="row">
							<div id="searchBox">
							
								<div class="col-md-1"></div>
								<div class="col-md-3">
									
								</div>
								<div class="col-md-3">
									<label class="control-label" for="email">@lang('common.month')<span class="validateRq">*</span></label>
									<div class="input-group">
										<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										<input type="text" class="form-control monthField required" readonly placeholder="@lang('common.month')"  name="month" id="monthField" value="@if(isset($month)) {{$month}}@else {{ date("Y-m") }} @endif">
									</div>
								</div>

								
								<div class="col-md-2">
									<div class="form-group">
										<a href="PaySummaryReportFormat/{{date('Y-m')}}/{{$empid}}" id="filter" style="margin-top: 25px; " class="btn btn-info "  >Generate Salary Slip</a>
									</div>
								</div>
								
							</div>
							</div>
		<div class="row" style="display:none">
			<div class="col-sm-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i>@lang('payment.my_payroll')</div>
					<div class="panel-wrapper collapse in" aria-expanded="true">
						<div class="panel-body">
						
							<div class="table-responsive">
								<table  id="" class="table table-bordered">
									<thead>
										 <tr class="tr_header" style="font-size: 12px">
										
											<th>@lang('common.employee_name')</th>
											<th>Basic Salary</th>
											<th>Conveyance</th>
											<th>Education Allowance</th>
											<th>Special Allowance</th>
											<th>Car Maintenance Allowance</th>
											<th>HRA</th>
											<th>Uniform Allowance</th>
											<th>Medical Allowance</th>
											<th>Mobile Internet Allowance</th>
											<th>Gross Salary</th>
											
											<th>Provident Fund</th>
											<th>Esic</th>
											<th>Labour Welfare fund</th>
											<th>CTC</th>
											<th>Net Pay</th>
											<th>Salary Slip</th>
										</tr>
									</thead>
									<tbody>
										@if(count($employeeList)>0)
											{!! $sl=null !!}
											
											<?php
											//var_dump($employeeList);
											$empid=$employeeList[0]->employee_id
											?>
												<tr>
												
													
													<td>@if(isset($employeeList[0]->first_name)){!!  $employeeList[0]->first_name !!} {{$employeeList[0]->last_name}}@endif</td>
													
													<td>@if(isset($salarypage[0]->basic_salary)){!!  $salarypage[0]->basic_salary !!}@endif</td>
													<td>@if(isset($salarypage[0]->Conveyance)){!!  $salarypage[0]->Conveyance !!}@endif</td>
													<td>@if(isset($salarypage[0]->education_allowance)){!!  $salarypage[0]->education_allowance !!}@endif</td>
													<td>@if(isset($salarypage[0]->special_allowance)){!!  $salarypage[0]->special_allowance !!}@endif</td>
													<td>@if(isset($salarypage[0]->car_Maintenance_allowance)){!!  $salarypage[0]->car_Maintenance_allowance !!}@endif</td>
													<td>@if(isset($salarypage[0]->hra)){!!  $salarypage[0]->hra !!}@endif</td>
													<td>@if(isset($salarypage[0]->uniform_allowance)){!!  $salarypage[0]->uniform_allowance !!}@endif</td>
													<td>@if(isset($salarypage[0]->medical_allowance)){!!  $salarypage[0]->medical_allowance !!}@endif</td>
														<td>@if(isset($salarypage[0]->mobile_internet_allowance)){!!  $salarypage[0]->mobile_internet_allowance !!}@endif</td>
													<td>@if(isset($salarypage[0]->gross_salary)){!!  $salarypage[0]->gross_salary !!}@endif</td>
												
													<td>@if(isset($salarypage[0]->provident_fund)){!!  $salarypage[0]->provident_fund !!}@endif</td>
													<td>@if(isset($salarypage[0]->esic)){!!  $salarypage[0]->esic !!}@endif</td>
													<td>@if(isset($salarypage[0]->labour_welfare_fund)){!!  $salarypage[0]->labour_welfare_fund !!}@endif</td>
													<td>@if(isset($salarypage[0]->ctc)){!!  $salarypage[0]->ctc !!}@endif</td>
													<td>@if(isset($salarypage[0]->net_pay)){!!  $salarypage[0]->net_pay !!}@endif</td>
													<td><a  id='sala' href="PaySummaryReportFormat/{{date('Y-m')}}/{{$empid}}">Salary Slip</a></td>
													

												</tr>
											
										@else
											<tr>
												<td colspan="9">@lang('common.no_data_available') ! </td>
											</tr>
										@endif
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
@section('page_scripts')
@section('page_scripts')

	<script>
	
        jQuery(function (){
			
           
	$("#monthField").change(function(){
	
		var month=$("#monthField").val();
		//	alert(month)
		  $("#filter").attr("href", "PaySummaryReportFormat/"+month+"/{{$empid}}");
		
  });
            
 
        });

		
function parseDate(str) {
    var mdy = str.split('/');
    return new Date(mdy[1], mdy[2]-1, mdy[0]);
}
function datediff(first,second) {
	
    // Take the difference between the dates and divide by milliseconds per day.
    // Round to nearest whole number to deal with DST.
    return Math.round((second-first)/(1000*60*60*24));
	
}
function getday(date1, date2) {
dt1 = new Date(date1);
dt2 = new Date(date2);
return Math.floor((Date.UTC(dt2.getFullYear(), dt2.getMonth(), dt2.getDate()) - Date.UTC(dt1.getFullYear(), dt1.getMonth(), dt1.getDate()) ) /(1000 * 60 * 60 * 24));
}

	</script>

@endsection

