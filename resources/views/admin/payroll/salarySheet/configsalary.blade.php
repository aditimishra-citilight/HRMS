@extends('admin.master')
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
						{{ Form::open(array('route' => 'generateSalarySheet.setupsalary','method'=>'post')) }}
						<div class="form-body">
							<div class="row">
								<div class="col-md-offset-2 col-md-3">
									<div class="form-group employeeName">
										<label for="exampleInput">@lang('common.employee')<span class="validateRq">*</span></label>
										<select class="form-control employee_id select2 required" required name="employee_id">
											<option value="">---- @lang('common.please_select') ----</option>
											@foreach($employeeList as $value)
												<option value="{{$value->employee_id}}" @if($value->employee_id == $employee_id) {{"selected"}} @endif>{{$value->first_name}} {{$value->last_name}}</option>
											@endforeach
										</select>
									</div>
									</div>
								
							
								<div class="col-md-2">
									<div class="form-group">
									<a href="EmployeeSalarypage?employee_id={{$employee_id}}&id=0" class="btn btn-info " style="margin-top: 24px;color:white" id="create">Create</a>

										<button type="submit" class="btn btn-info " style="margin-top: 24px">Search</button>

									
									</div>
								</div>
							</div>
						</div>
						{{ Form::close() }}
					</div>
					  @if(!empty($results))
					<div class="row">
			<div class="col-sm-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i>Employee Data</div>
					<div class="panel-wrapper collapse in" aria-expanded="true">
						<div class="panel-body">
						
						<div class="form-body">
						
							<!--<a href="EmployeeSalarypage?employee_id=<?php echo $empid ?>" class="btn btn-info " style="margin-top: 24px;color:white">Create</a>-->
					
							<div class="table-responsive">
								<table  id="" class="table table-bordered">
									<thead>
										 <tr class="tr_header" style="font-size: 12px">
										
											<th style="width:100px;">@lang('common.serial')</th>
											<th>@lang('common.employee_name')</th>
											<th>Designation</th>
											<th>From Date</th>
											<th>To Date</th>
											<th>Edit</th>
										</tr>
									</thead>
									<tbody>
									@if(isset($employeeDetails))
										 @if(count($results) > 0)
                                            {{$sl=null}}
                                            @foreach($results as $value)
                                            <tr>
                                                <td>{{++$sl}}</td>
                                               <td ><b>{{$employeeDetails->first_name}} {{$employeeDetails->last_name}}</b></td>
                                               <td ><b>{{$value->designation_name}}</b></td>
                                               <td ><b>{{$value->from_date}}</b></td>
                                               <td ><b>{{$value->to_date}}</b></td>
                                               <td class=><a href="EmployeeSalarypage?employee_id=<?php echo $empid ?>&id={{$value->salary_details_id}}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a></td>
                                            
                                            </tr>
                                           	 @endforeach
                                        @else
                                            <tr>
                                                <td colspan="8">@lang('common.no_data_available') !</td>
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
		  @endif
				</div>
			</div>

	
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
			//		alert(basic_salary+""+""+Conveyance+""+""+education_allowance+""+""+special_allowance+""+""+car_Maintenance_allowance+""+""+hra+""+""+medical_allowance+""+""+mobile_internet_allowance);
			var sum_component=basic_salary+Conveyance+education_allowance+special_allowance+car_Maintenance_allowance+hra+medical_allowance+mobile_internet_allowance
			var totalallow=Conveyance+education_allowance+special_allowance+car_Maintenance_allowance+hra+medical_allowance+mobile_internet_allowance
			$("#total_allowances").val(totalallow);
			var gross_salary=$("#gross_salary").val(sum_component);
			if(basic_salary>15000)
			{
					$("#provident_fund").val("1800");
					$("#provident_fund_d").val("1800");
			}
			else {
				var pf=basic_salary*.12;
				$("#provident_fund").val(pf);
				$("#provident_fund_d").val(pf);
			}
			if(gross_salary<21000)
			{
			var pf=gross_salary*.0325;
			var esc=gross_salary*.0075;

					$("#esic").val(pf);
					$("#esic_d").val(esc);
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
			
		$("#ctc").val(ctc_cal);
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
		$("#total_deduction").val(total_deduction);
		$("#net_pay").val(ctc_net);
		}
		 jQuery(function (){
		$(".employee_id").change(function(){
			var emp=$(".employee_id").val()
			  $("#create").attr("href", "EmployeeSalarypage?employee_id="+emp+"&id=0");
		});
            
 
        });

	</script>
@endsection
