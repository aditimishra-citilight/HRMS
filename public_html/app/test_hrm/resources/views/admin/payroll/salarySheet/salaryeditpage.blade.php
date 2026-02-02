{@extends('admin.master')
@section('content')
@section('title')
@lang('salary_sheet.generate_salary_sheet')
@endsection
<style>
	.table>tbody>tr>td {
		padding: 5px 7px;
	}
	.address{
		margin-top: 22px;
	}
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
	.icon-question {
		color: #7460ee;
		font-size: 16px;
		vertical-align: text-bottom;
	}

</style>
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
			<ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
				<li>Salary Setup</li>

			</ol>
		</div>
		<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
			<a href="{{route('generateSalarySheet.setupsalary')}}"  class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-list-ul" aria-hidden="true"></i> Salary Setup</a>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i> Salary Setup</div>
				<div class="panel-wrapper collapse in" aria-expanded="true">
					<div class="panel-body">
						@if($errors->any())
							<div class="alert alert-danger alert-dismissible" role="alert">
								<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
								@foreach($errors->all() as $error)
									<strong>{!! $error !!}</strong><br>
								@endforeach
							</div>
						@endif
						@if(session()->has('success'))
							<div class="alert alert-success alert-dismissable">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
								<i class="cr-icon glyphicon glyphicon-ok"></i>&nbsp;<strong>{{ session()->get('success') }}</strong>
							</div>
						@endif
						@if(session()->has('error'))
							<div class="alert alert-danger alert-dismissable">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
								&nbsp;<strong>{{ session()->get('error') }}</strong>
							</div>
						@endif
						{{ Form::open(array('route' => 'generateSalarySheet.EmployeeSalarypage','method'=>'GET','id'=>'EmployeeSalarypage')) }}
						<div class="form-body">
							<div class="row">
								<div class="col-md-offset-2 col-md-3">
									<div class="form-group employeeName">
										<label for="exampleInput">@lang('common.employee')<span class="validateRq">*</span></label>
										{{ Form::select('employee_id',$employeeList, (isset($employee_id)) ? $employee_id : '', array('class' => 'form-control employee_id select2 required')) }}
									</div>
								</div>
							
								<div class="col-md-2">
									<div class="form-group">
										<button type="submit" class="btn btn-info " style="margin-top: 24px"> Setup</button>
									</div>
								</div>
							</div>
						</div>
						{{ Form::close() }}
					</div>
				</div>
			</div>
			@php
				$netSalary = 0;
				$totalOvertimeAmount = 0;
				$totalDeduction = 0;
				$sumOfTotalDeduction = 0;
			@endphp
			@if(isset($employeeDetails) || isset($allowances)||isset($salarypage))

				@php
					//$gross_salary = $employeeGrossSalary;
					$basic_salary = $employeeDetails->payGrade->basic_salary;
					

				@endphp

			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i> @lang('salary_sheet.salary_sheet') </div>
				<div class="panel-wrapper collapse in" aria-expanded="true">
{{ Form::open(array('route' => 'saveEmployeeSalaryDetails.salarystore')) }}
					<div class="panel-body" style="    padding: 18px 49px;">
						<br>
							<table class="table table-bordered table-hover table-striped">
										<tbody>
											<tr>
												<td class="col-md-6">@lang('common.name') :</td>
												<td class="col-md-6"><b>{{$employeeDetails->first_name}} {{$employeeDetails->last_name}}</b></td>
											</tr>
											<tr>
												<td>@lang('employee.department') :</td>
												<td><b>@if(isset($employeeDetails->department->department_name)) {{$employeeDetails->department->department_name}} @endif</b></td>
											</tr>
											<tr>
												<td>@lang('employee.designation') :</td>
												<td><b>@if(isset($employeeDetails->designation->designation_name)) {{$employeeDetails->designation->designation_name}} @endif</b></td>
											</tr>
											<tr>
												<td>@lang('employee.date_of_joining') : </td>
												<td><b> {{date(" d-M-Y", strtotime($employeeDetails->date_of_joining))}}</b></td>
											</tr>
										
										
										</tbody>
									</table>
						<div class="row" style="border: 1px solid #ddd;padding: 26px 9px">
								<div class="col-md-6">
							<div class="row">
								<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.basic_salary')</label>
							

								<input type="text" class="form-control basic_salary" name="basic_salary" id="basic_salary" value="{{ $salarypage->basic_salary }} " tabindex=1>
							
							</div>
							</div>
								<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.Conveyance')</label>
								<input type="text" class="form-control Conveyance" name="Conveyance" id="Conveyance" value="{{ $salarypage->Conveyance }}" tabindex=2>
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.education_allowance')</label>
								<input type="text" class="form-control education_allowance" id='education_allowance' name="education_allowance" value="{{ $salarypage->education_allowance }}"	 tabindex=3>
							</div>
							</div>	
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.special_allowance')</label>
								<input type="text" class="form-control special_allowance"  id="special_allowance" name="special_allowance" value="{{ $salarypage->special_allowance }}"tabindex=4>
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.car_Maintenance_allowance')</label>
								<input type="text" class="form-control car_Maintenance_allowance" name="car_Maintenance_allowance"   value="{{ $salarypage->car_Maintenance_allowance }}" id="car_Maintenance_allowance" value="" tabindex=5>
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.bonus')</label>
								<input type="text" class="form-control bonus" name="bonus"   value="{{ $salarypage->car_Maintenance_allowance }}" id="bonus" value="" tabindex=6>
							</div>
							</div>
							<div class="col-md-12" >
							<div class="panel-heading"><i class="mdi mdi-add-text fa-fw"></i> @lang('salary_sheet.addition_contribution')</div>
							<br>
							</div>
								<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.provident_fund')</label>
								<input type="text" class="form-control provident_fund" name="provident_fund" id="provident_fund" value="{{ $salarypage->provident_fund }}" tabindex=12>
							</div>
							</div>	
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.esic')</label>
								<input type="text" class="form-control esic" id="esic" name="esic" value="{{ $salarypage->esic }}"tabindex=13>
							</div>
							</div>	
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.labour_welfare_fund')</label>
								<input type="text" class="form-control labour_welfare_fund" id="labour_welfare_fund" name="labour_welfare_fund" value="{{ $salarypage->labour_welfare_fund }}" tabindex=14 onblur="cal_ctc()">
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.ctc')</label>
								<input type="text" class="form-control ctc" name="ctc" id="ctc" value="{{ $salarypage->ctc }}" tabindex=15 onclick="cal_ctc()" readonly>
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.from_date')</label>
								<?php 
								$from_date;
								if($salarypage->from_date!="0000-00-00")
								{
								$from_date=date("d/m/Y",strtotime($salarypage->from_date));
								}
								else {
									$from_date="";
								}
								//echo $salarypage->from_date;
								//$from_date=date("d/m/Y",strtotime($salarypage->from_date)) ?>
								<input type="text" class="form-control dateField valid" id="date" name="from_date" value="{{ $from_date }}"   tabindex=21  readonly>
							</div>
							</div>
							</div>
								</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.hra')</label>
								<input type="text" class="form-control hra" name="hra" id="hra" value="{{ $salarypage->hra }}"tabindex=7>
							</div>
							</div>
								<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.uniform_allowance')</label>
								<input type="text" class="form-control uniform_allowance"  id="uniform_allowance" name="uniform_allowance" value="{{ $salarypage->uniform_allowance }}" tabindex=8>
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.medical_allowance')</label>
								<input type="text" class="form-control medical_allowance"  id="medical_allowance" name="medical_allowance" value="{{ $salarypage->medical_allowance }}" tabindex=9>
							</div>
							</div>	
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.mobile_internet_allowance')</label>
								<input type="text" class="form-control mobile_internet_allowance" id="mobile_internet_allowance" name="mobile_internet_allowance" value="{{ $salarypage->mobile_internet_allowance }}" onblur="cal_gross_salary()" tabindex=10> 
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.gross_salary')</label>
								<input type="text" class="form-control gross_salary"  onclick="cal_gross_salary()"name="gross_salary" id="gross_salary" value="{{ $salarypage->gross_salary }}"  tabindex=11 readonly>
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label"></label>
								<label for="recipient-name" class="control-label">&nbsp;</label>
								
							</div>
							</div>
							<div class="col-md-12" style="margin-top:37px">
							<div class="panel-heading"><i class="mdi mdi-add-text fa-fw"></i> @lang('salary_sheet.deduction_contribution')</div>
							<br>
							</div>
								<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.provident_fund')</label>
								<input type="text" class="form-control provident_fund" name="provident_fund_d" id="provident_fund_d" value="{{ $salarypage->provident_fund_d }}"  tabindex=16>
							</div>
							</div>	
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.esic')</label>
								<input type="text" class="form-control esic" name="esic_d"  id="esic_d" value="{{ $salarypage->esic_d }}"  tabindex=17>
							</div>
							</div>	
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.labour_welfare_fund')</label>
								<input type="text" class="form-control labour_welfare_fund" name="labour_welfare_fund_d" value="{{ $salarypage->labour_welfare_fund_d }}"   id="labour_welfare_fund_d"  tabindex=18 onblur="cal_netpay()">
							</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.net_pay')</label>
								<input type="text" class="form-control net_pay" id="net_pay" name="net_pay" value="{{ $salarypage->net_pay }}"   tabindex=19 onclick="cal_netpay()" readonly>
							</div>
							</div>
						<div class="col-md-12">
								<div class="form-group">
								<label for="recipient-name" class="control-label">@lang('salary_sheet.to_date')</label>
								<?php 
								if($salarypage->to_date=="" || $salarypage->to_date=="0000-00-00")
								{
								
								$todate="";
								}
								else {
									$todate=date("d/m/Y",strtotime($salarypage->to_date));
								}?>
								<input type="text" class="form-control dateField required valid"  name="to_date" value="{{ $todate }}"   tabindex=21  readonly>
							</div>
							</div>
							</div>
								</div>
							<div class="col-md-12">
								<div class="form-group">
										<label for="exampleInput">@lang('designation.designation_name')<span class="validateRq">*</span></label>
										<select name="designation" class="form-control department_id select2" required tabindex=22>
											<option value="">--- @lang('common.please_select') ---</option>
											@foreach($designationList as $value)
												<option value="{{$value->designation_id}}" @if($value->designation_id == $salarypage->designation ) {{"selected"}} @endif>{{$value->designation_name}}</option>
											@endforeach
										</select>
									</div>
							</div>

								<input type="hidden"  class="form-control total_deduction" name="total_deduction"  id="total_deduction" value="">
								<input type="hidden"  class="form-control total_deduction" name="total_allowance" id="total_allowances" value="">
								<input type="hidden" name="employee_id" value="{{ $_GET['employee_id'] }}">
									<input type="hidden" name="id" value="{{ $_GET['id'] }}">
								

								
						<br>
						<div class="col-md-12 text-center">
							<div class="form-group">
								<button type="submit" class="btn btn-info btn_style"><i class="fa fa-check"></i> @lang('common.save')</button>
							</div>
						</div>
					</div>
					{{ Form::close() }}
				</div>
			</div>
			
		</div>
	
											@endif
	</div>
	
	
</div>
@endsection

@section('page_scripts')

	<script type="text/javascript">
        jQuery(function(){
            $("#calculateEmployeeSalaryForm").validate();
			
			
			
        });
		function cal_gross_salary()
		{
			var basic_salary=Number($("#basic_salary").val());
			var Conveyance=Number($("#Conveyance").val());
			var education_allowance=Number($("#education_allowance").val());
			var special_allowance=Number($("#special_allowance").val());
			var car_Maintenance_allowance=Number($("#car_Maintenance_allowance").val());
			var hra=Number($("#hra").val());
			var uniform_allowance=Number($("#uniform_allowance").val());
			var medical_allowance=Number($("#medical_allowance").val());
			var mobile_internet_allowance=Number($("#mobile_internet_allowance").val());
			var bonus=Number($("#bonus").val());
			//		alert(basic_salary+""+""+Conveyance+""+""+education_allowance+""+""+special_allowance+""+""+car_Maintenance_allowance+""+""+hra+""+""+medical_allowance+""+""+mobile_internet_allowance);
		var sum_component=basic_salary+Conveyance+education_allowance+special_allowance+car_Maintenance_allowance+hra+medical_allowance+mobile_internet_allowance+uniform_allowance
			var totalallow=Conveyance+education_allowance+special_allowance+car_Maintenance_allowance+hra+medical_allowance+mobile_internet_allowance+uniform_allowance+bonus
			$("#total_allowances").val(totalallow);
			$("#gross_salary").val(sum_component);
			
			if(basic_salary>15000)
			{
					$("#provident_fund").val("1800");
					$("#provident_fund_d").val("1800");
			}
			else {
				var pf=Math.round(basic_salary*.12);
				$("#provident_fund").val(pf);
				$("#provident_fund_d").val(pf);
			}
			var gross_salary=$("#gross_salary").val()
			if(gross_salary<21000)
			{
			var pf=Math.round(gross_salary*.0325);
			var esc=Math.round(gross_salary*.0075);
					//alert("ddd");
					$("#esic").val(pf);
					$("#esic_d").val(esc);
			}
		else
			{
				$("#esic").val("0");
					$("#esic_d").val("0");
				
			}
			$("#labour_welfare_fund").val("50");
			$("#labour_welfare_fund_d").val("25");
			
		}
		function cal_ctc()
		{
			var gross_salary=Number($("#gross_salary").val());
			var provident_fund=Number($("#provident_fund").val());
			var esic=Number($("#esic").val());
			var lwf=Number($("#labour_welfare_fund").val());
			var ctc=$("#ctc").val();
			
			//		alert(basic_salary+""+""+Conveyance+""+""+education_allowance+""+""+special_allowance+""+""+car_Maintenance_allowance+""+""+hra+""+""+medical_allowance+""+""+mobile_internet_allowance);
			var ctc_cal=gross_salary+provident_fund+esic+lwf
			
		$("#ctc").val(Math.round(ctc_cal));
		}
		
		function cal_netpay()
		{
			var gross_salary=Number($("#gross_salary").val());
			var provident_fund=Number($("#provident_fund_d").val());
			var esic=Number($("#esic_d").val());
			var lwf=Number($("#labour_welfare_fund_d").val());
			//var ctc=$("#netSalary").val();
			
			//		alert(basic_salary+""+""+Conveyance+""+""+education_allowance+""+""+special_allowance+""+""+car_Maintenance_allowance+""+""+hra+""+""+medical_allowance+""+""+mobile_internet_allowance);
			var ctc_net=gross_salary-provident_fund-esic-lwf;
			var total_deduction=provident_fund+esic+lwf
		$("#total_deduction").val(Math.round(total_deduction));
		$("#net_pay").val(Math.round(ctc_net));
		}
		
	</script>
@endsection
