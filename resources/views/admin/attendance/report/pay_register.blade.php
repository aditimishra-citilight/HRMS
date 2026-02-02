@extends('admin.master')
@section('content')
@section('title')
@lang('attendance.attendance_summary_report')
@lang('salary_sheet.salary_sheet')
@endsection
<style>
	.present{
		color: #7ace4c;
		font-weight: 700;
		cursor: pointer;
	}
	.absence{
		color: #f33155;
		font-weight: 700;
		cursor: pointer;
	}
	.leave{
		color: #41b3f9;
		font-weight: 700;
		cursor: pointer;
	}
	.bolt{
		font-weight: 700;
	}
</style>
<script>
    jQuery(function (){
        $("#attendanceSummaryReport").validate();
    });
</script>
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
			<ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
				<li>Pay Register</li>
			</ol>
		</div>

	</div>
<?php 
$totalDays = 0;
?>
	<div class="row">
		<div class="col-sm-12">
			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i>Pay Register</div>
				<div class="panel-wrapper collapse in" aria-expanded="true">
					<div class="panel-body">
						<div class="row">
							<div id="searchBox">
								{{ Form::open(array('route' => 'paySummaryReport.PayregisterReport','id'=>'paySummaryReport')) }}
								<div class="col-md-3"></div>

								<div class="col-md-4">
									<label class="control-label" for="email">@lang('common.month')<span class="validateRq">*</span></label>
									<div class="input-group">
										<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										<input type="text" class="form-control monthField required" readonly placeholder="@lang('common.month')"  name="month" value="@if(isset($month)) {{$month}}@else {{ date("Y-m") }} @endif">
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
						@if(count($results) > 0)
							<h4 class="text-right">
								@if(isset($month))
									<a target="_blank" class="btn btn-success" style="color: #fff" href="{{ URL('downloadAttendanceSummaryReport/'.$month)}}"><i class="fa fa-download fa-lg" aria-hidden="true"></i> @lang('common.download') PDF</a>
								@else
									<a class="btn btn-success" style="color: #fff" href="{{ URL('downloadAttendanceSummaryReport/'.date('Y-m') )}}"><i class="fa fa-download fa-lg" aria-hidden="true"></i> @lang('common.download') PDF</a>
								@endif
							</h4>
						@endif
						<div class="table-responsive">
							<table  class="table table-bordered table-striped table-hover">
								<thead>
									<tr>
										<th>@lang('common.serial')</th>
										<th></th>
										<th></th>
										<th>@lang('common.year')</th>
										<th colspan="0" class="totalCol">@lang('common.month')</th>
									</tr>
									<tr>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>@if(isset($month)) @php

                                              $exp = explode('-',$month);
                                              echo  $exp[0] ;
										 @endphp @else {{ date("Y") }}  @endif</th>
										<th>{{$monthName}}</th>
										@foreach($monthToDate as $head)
											
											<th>{{$head['day_name']}}</th>
										@endforeach
										
										<th>Payable Days </th>
										<th>Paid Days </th>
										<th>@lang('salary_sheet.basic_salary') </th>
										<th>@lang('salary_sheet.hra') </th>
										<th>@lang('salary_sheet.Conveyance') </th>
										<th>@lang('salary_sheet.uniform_allowance') </th>
										<th>@lang('salary_sheet.mobile_internet_allowance') </th>
										<th>@lang('salary_sheet.car_Maintenance_allowance') </th>
										<th>@lang('salary_sheet.special_allowance') </th>
										<th>@lang('salary_sheet.medical_allowance') </th>
										<th>@lang('salary_sheet.education_allowance') </th>
										<th>@lang('salary_sheet.gross_salary') </th>
										<th>LWF </th>
										<th>PF Employee </th>
										<th>ESI Employee </th>
										<th>Total Tax </th>
										<th>Net Payable </th>
										<th>LWF </th>
										<th>PF Employer </th>
										<th>ESI Employer </th>
										<th>Cost to Company</th>
										<!--<th>Total Leave</th>
										<th>@lang('attendance.day_of_worked')</th>
										<th>@lang('attendance.gov_day_work') </th>-->
									
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>#</td>
										<th>Emp_Code</th>
										<th>@lang('common.name')</th>
										<th>Department</th>
										<th>Location</th>
										@foreach($monthToDate as $head)
										
										<?php $totalDays++; ?>
											<th>{{$head['day']}}
											
											</th>
											
										@endforeach
										
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										<th>#</th>
										
									</tr>

									@php
										$sl = null;
										$totalPresent = 0;
										$totalGovDayWorked = 0;
										$totalleave= 0;
										$leaveData = [];
									
										$totalCol = 0;
										$gross_salary=0;
										$basic=0;
										$hra=0;
										$Conveyance=0;
										$uniform_allowance=0;
										$car_Maintenance_allowance=0;
										$mobile_internet_allowance=0;
										$special_allowance=0;
										$medical_allowance=0;
										$netpay=0;
										$pf=0;
										$esic=0;
										$pfc=0;
										$esicc=0;
										$ctc=0;
										$weekoff=0;
										$totaldd=0;
									@endphp
									@foreach($results as $key => $value)
									 
										<tr>
											<td>{{++$sl}}</td>
											<td>{{$value[0]['emp_code']}}</td>
											<td><a href='PaySummaryReportFormat/{{$month}}/{{$value[0]['employee_id']}}'>{{$key}}</a></td>
											<td>{{$value[0]['designation_name']}}</td>
											<td>{{$value[0]['location']}}</td>
											@foreach($value as $v)
											
												@php
												//var_dump($v['attendance_status']);
														if($sl == 1){
                                                 			$totalCol ++;
                                                 		}
														
                                                        if($v['attendance_status'] == 'present'){
                                                            if($v['gov_day_worked'] == 'yes'){
                                                                $totalGovDayWorked++;
                                                            }
														
															
                                                            $totalPresent++;
                                                            echo  "<td><span class='present' title='Present'>P</span></td>";
                                                        }elseif($v['attendance_status'] == 'absence'){
                                                            echo  "<td><span class='absence' title='Absence'>A</span></td>";
                                                        }
														elseif($v['attendance_status'] == 'leave')
														{
                                                            $leaveData[$key][$v['leave_type']][] = $v['leave_type'];
															$totalleave++;
                                                            echo  "<td><span class='leave' title='Leave'>L</span></td>";
                                                        }
														 
													
														else{
                                                            $status=$v['holiday'];
															$weekoff++;

                                                            echo  "<td>$status</td>";
                                                        }
														
														
														
														
											@endphp
											@endforeach
											<?php
											//var_dump($weekoff);
											$totaldd=$totalPresent+$totalleave+$weekoff;
											$salary=$value[0];
											echo  "<td>$totalDays</td>";
											echo  "<td>$totaldd</td>";
											
											?>
											<?php if(isset($salary['basic_salary'])){ 
											$basic=round($salary['basic_salary']);
											echo"<td>$basic</td>"; } ?>
											<?php if(isset($salary['hra'])){ 
											$hra=round($salary['hra']/$totalDays*$totaldd);
											echo"<td>".$hra."</td>"; } ?>
											<?php if(isset($salary['Conveyance'])){ 
											$Conveyance=round($salary['Conveyance']/$totalDays*$totaldd);
											
											echo"<td>".$Conveyance."</td>"; } ?>
											<?php if(isset($salary['uniform_allowance']))
											{
												$uniform_allowance=round($salary['uniform_allowance']/$totalDays*$totaldd);
											echo"<td>".$uniform_allowance."</td>"; 
												
												} ?>
											<?php if(isset($salary['mobile_internet_allowance'])){
											$mobile_internet_allowance=round($salary['mobile_internet_allowance']/$totalDays*$totaldd);
												echo"<td>".$salary['mobile_internet_allowance']."</td>"; } ?>
												
											<?php if(isset($salary['car_Maintenance_allowance'])){ 
											$car_Maintenance_allowance=round($salary['car_Maintenance_allowance']/$totalDays*$totaldd);
											
											echo"<td>".$car_Maintenance_allowance."</td>"; } ?>
											
											<?php if(isset($salary['special_allowance'])){ 
											
											$special_allowance=round($salary['special_allowance']/$totalDays*$totaldd);
											echo"<td>".$special_allowance."</td>"; } ?>
											
											<?php if(isset($salary['medical_allowance'])){ 
											$medical_allowance=round($salary['medical_allowance']/$totalDays*$totaldd);
											
											
											echo"<td>".$medical_allowance."</td>"; } ?>
											
											
											<?php if(isset($salary['education_allowance'])){
										$education_allowance=round($salary['education_allowance']/$totalDays*$totaldd);
												echo"<td>".$education_allowance."</td>"; } ?>
											
											<?php if(isset($salary['gross_salary'])){ 
											
											$gross_salary=$basic+$hra+$Conveyance+$uniform_allowance+$mobile_internet_allowance+$car_Maintenance_allowance+$special_allowance+$medical_allowance+$education_allowance;
											echo"<td>".$gross_salary."</td>"; } ?>
											<?php if(isset($salary['labour_welfare_fund_d'])){ echo"<td>".$salary['labour_welfare_fund_d']."</td>"; } ?>
											<?php if(isset($salary['provident_fund_d'])){
												
												if($basic<15000)
												{
													$pf=$gross_salary*.125;
												}
												else {
													$pf=1800;
												}

												echo"<td>".round($salary['provident_fund_d'])."</td>"; } ?>
											<?php if(isset($salary['esic_d']))
											
														// if($gross_salary<2100)
														// {
															// $esic=$gross_salary*.0075;
														// }
														// else {
															// $esic=0;
														// }
											
											{ echo"<td>".round($salary['esic_d'])."</td>"; } ?>
											<?php if(isset($salary['esic_d'])){ echo"<td></td>"; } ?>
											<?php if(isset($salary['net_pay'])){ 
											
											$netpay=$gross_salary-$salary['esic_d']-$salary['labour_welfare_fund_d']-$salary['provident_fund_d'];
											
											echo"<td>".$netpay."</td>"; } ?>
											<?php if(isset($salary['labour_welfare_fund'])){ 
										
											echo"<td>".$salary['labour_welfare_fund']."</td>"; } ?>
											
											<?php if(isset($salary['provident_fund'])){
												if($basic<15000)
												{
													$pfc=$gross_salary*.125;
												}
												else {
													$pfc=1800;
												}
											
											echo"<td>".round($salary['provident_fund'])."</td>"; } ?>
											<?php if(isset($salary['esic'])){ 
											
											
														if($gross_salary<2100)
														{
															$esicc=$gross_salary*.0075;
														}
														else {
															$esicc=0;
														}
											
											echo"<td>".round($esicc)."</td>"; } ?>
											<?php if(isset($salary['ctc'])){ 
											$ctc=$gross_salary+$salary['provident_fund']+$esicc+$salary['labour_welfare_fund'];
											echo"<td>".round($ctc)."</td>"; } ?>
										
											
											
											
											<!--<td><span class="bolt">{{$totalleave}}</span></td>
											<td><span class="bolt">{{$totalPresent}}</span></td>
											<td><span class="bolt">{{$totalGovDayWorked}}</span></td>-->
											@php
                                                 $totalPresent = 0;
                                                 $totalGovDayWorked = 0;
                                                 $weekoff = 0;
												 $totalleave=0;
                                                
                                                

											@endphp
										</tr>
									@endforeach
									<script>
										{!!"$('.totalCol').attr('colspan',$totalCol+22);" !!}
									</script>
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


