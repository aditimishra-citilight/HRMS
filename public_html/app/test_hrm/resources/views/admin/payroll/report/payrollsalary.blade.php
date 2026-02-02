@extends('admin.master')
@section('content')
@section('title','Payroll List')


	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
			   <ol class="breadcrumb">
					<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
					<li>Payroll List</li>
				</ol>
			</div>	

		</div>	{{ Form::open(array('route' => 'PayrollSalary.PayrollSalary','id'=>'PayrollSalary')) }}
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
										<button type="Submit"  style="margin-top: 25px; " class="btn btn-info "  >Submit</button>
									</div>
								</div>
								
							</div>
							</div>
							{{ Form::close() }}
							 @if(!empty($salarypage))
		<div class="row">
			<div class="col-sm-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i>Payroll List</div>
					<div class="panel-wrapper collapse in" aria-expanded="true">
						<div class="panel-body">
							
							<div class="table-responsive">
								<table  id="example" class="table table-bordered display">
									<thead>
										 <tr class="tr_header">
										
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
										</tr>
									</thead>
									<tbody>
										@if(count($salarypage)>0)
											{!! $sl=null !!}
												@foreach($salarypage as $salary)
												
												<tr>
												
													
													<td>@if(isset($salary->first_name)){!!  $salary->first_name !!} {{$salary->last_name}}@endif</td>
													
													<td>@if(isset($salary->basic_salary)){!!  $salary->basic_salary !!}@endif</td>
													<td>@if(isset($salary->Conveyance)){!!  $salary->Conveyance !!}@endif</td>
													<td>@if(isset($salary->education_allowance)){!!  $salary->education_allowance !!}@endif</td>
													<td>@if(isset($salary->special_allowance)){!!  $salary->special_allowance !!}@endif</td>
													<td>@if(isset($salary->car_Maintenance_allowance)){!!  $salary->car_Maintenance_allowance !!}@endif</td>
													<td>@if(isset($salary->hra)){!!  $salary->hra !!}@endif</td>
													<td>@if(isset($salary->uniform_allowance)){!!  $salary->uniform_allowance !!}@endif</td>
													<td>@if(isset($salary->medical_allowance)){!!  $salary->medical_allowance !!}@endif</td>
														<td>@if(isset($salary->mobile_internet_allowance)){!!  $salary->mobile_internet_allowance !!}@endif</td>
													<td>@if(isset($salary->gross_salary)){!!  $salary->gross_salary !!}@endif</td>
												
													<td>@if(isset($salary->provident_fund)){!!  $salary->provident_fund !!}@endif</td>
													<td>@if(isset($salary->esic)){!!  $salary->esic !!}@endif</td>
													<td>@if(isset($salary->labour_welfare_fund)){!!  $salary->labour_welfare_fund !!}@endif</td>
													<td>@if(isset($salary->ctc)){!!  $salary->ctc !!}@endif</td>
													<td>@if(isset($salary->net_pay)){!!  $salary->net_pay !!}@endif</td>
													

												</tr>
											@endforeach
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
		  @endif

	</div>
@endsection




