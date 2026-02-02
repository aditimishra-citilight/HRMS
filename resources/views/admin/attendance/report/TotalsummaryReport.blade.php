@extends('admin.master')
@section('content')
@section('title')
@lang('attendance.attendance_total_summary_report')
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
	@media print {
        table {
          page-break-inside: avoid;
        }
        thead {
          display: table-header-group;
        }
      }
	  @media print {
    table {
        border: solid #000 !important;
        border-width: 1px 0 0 1px !important;
    }
    th, td {
        border: solid #000 !important;
        border-width: 0 1px 1px 0 !important;
    }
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
								{{ Form::open(array('route' => 'attendanceSummaryReport.attendancetotalSummaryReport','id'=>'attendanceSummaryReport')) }}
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
						@if(isset($debugSample) && $debugSample)
							<div class="alert alert-info" style="margin-bottom:15px;">
								<strong>Data verification (backend sample)</strong> — First employee: <strong>{{ $debugSample['employee'] }}</strong><br>
								Total Working days (backend): <strong>{{ $debugSample['workindays'] }}</strong> &nbsp;|&nbsp;
								Month Days: <strong>{{ $debugSample['monthdays'] }}</strong> &nbsp;|&nbsp;
								Present: <strong>{{ $debugSample['present'] }}</strong> &nbsp;|&nbsp;
								Absence: <strong>{{ $debugSample['absence'] }}</strong> &nbsp;|&nbsp;
								Leave: <strong>{{ $debugSample['leave'] }}</strong> &nbsp;|&nbsp;
								Rows (days): {{ $debugSample['total_rows'] }}<br>
								<small>Remove <code>?debug=1</code> from URL when done.</small>
							</div>
						@endif
						@if(count($results) > 0)
							<!-- <h4 class="text-right">
								@if(isset($month))
									<a target="_blank" class="btn btn-success" style="color: #fff" href="{{ URL('downloadAttendanceSummaryReport/'.$month)}}"><i class="fa fa-download fa-lg" aria-hidden="true"></i> @lang('common.download') PDF</a>
								@else
									<a class="btn btn-success" style="color: #fff" href="{{ URL('downloadAttendanceSummaryReport/'.date('Y-m') )}}"><i class="fa fa-download fa-lg" aria-hidden="true"></i> @lang('common.download') PDF</a>
								@endif
							</h4> -->
						@endif
						<div class="table-responsive">
							<table  class="table table-bordered table-striped table-hover"  id="example">
								<thead>
									<tr>
										<th>@lang('common.serial')</th>
										<th>@lang('common.year')/@lang('common.month')</th>	<th>@if(isset($month)) @php

$exp = explode('-',$month);
echo  $exp[0]."/".$monthName ;
@endphp @else {{ date("Y") }}/{{$monthName}}  @endif</th>
									</tr>
									<tr>
								
									

										<th>#</th>
										<th>@lang('common.name')</th>
										<th>@lang('employee.designation')</th>
										<th>@lang('attendance.payroll_Company')</th>
										<th>Month Days</th>
										<th>@lang('attendance.total_working_days') </th>
										<th>@lang('attendance.total_present') </th>
										<th>@lang('attendance.total_absence') </th>
										<th>@lang('attendance.total_leaves')</th>
										<th>@lang('attendance.total_paid')</th>
										<th>Compoff</th>

										<th>@lang('attendance.total_late') </th>
									
										<!-- <th>Total Going early </th> -->
										<th>@lang('attendance.total_miss_punch')</th>
										<!-- <th>@lang('attendance.total_extra_punch')</th> -->
									
									</tr>
								</thead>
								<tbody>
								

									@php
										$sl = null;
										$totalPresent = 0;
										$totalabsent=0;
										$totalleave=0;
										$totallate=0;
										$totalearlylive=0;
										$totalcount=0;
										$misspunch=0;
										$totalGovDayWorked = 0;
										$weekoff=0;
										$leaveData = [];
										$totalCol = 0;
										$totaldays=0;
										$totalmdays=0;
										$cmyname;
										$totalpaid=0;
									@endphp
									
									@foreach($results as $key => $value)
									
										<tr>
											<td>{{++$sl}}</td>
											<td>{{$key}}</td>
											<td>{{$value[0]['designation_name']}}</td>
										
											@foreach($value as $v)
										
												@php
												$cmyname=$v['employee_payroll'];
												$totaldays=$v['workindays'];
												$totalmdays=$v['monthdays'];
														if($sl == 1){
                                                 			$totalCol ++;
                                                 		}
                                                        if($v['attendance_status'] == 'present'){
                                                            if($v['gov_day_worked'] == 'yes'){
                                                                $totalGovDayWorked++;

                                                            }
															
															$intime=date('h:i:s',strtotime($v['intime']));
															$outtime=date('H:i:s',strtotime($v['out_time']));
															$end_time=date('H:i:s',strtotime($v['end_time']));
															$start_time=date('H:i:s',strtotime($v['start_time']));
															$starttime = strtotime($start_time); 
															$endtime = strtotime($end_time); 
															$from_time = strtotime($outtime); 
															$to_time = strtotime($intime); 
															$diff_minutes = round(abs($from_time - $to_time) / 60,2);
															$diff_shift = round(abs($starttime - $endtime) / 60,2);
															$diff_early = round(abs($from_time - $endtime) / 60,2);
															$diifearly=abs($diff_minutes-$diff_shift);
														
															if($intime>$v['latetime']&& $diff_minutes<$diff_shift)
															{
																$totallate++;
															}
															if($diff_minutes<=$diff_shift)
															{

																$totalearlylive++;
															}
															if($v['out_time']==0 || $intime==$outtime )
															{

																$misspunch++;
															}
															$totalPresent++;                                      
                                                        }
														elseif($v['attendance_status'] == 'absence')
														{
															$totalabsent++;
                                                          
                                                        }elseif($v['attendance_status'] == 'leave'){
                                                            $leaveData[$key][$v['leave_type']][] = $v['leave_type'];
															$totalleave++;
                                                       
                                                        }else{
															$status=$v['holiday'];
														
                                                        }
													
												@endphp
											
											@endforeach
											@php
											@endphp
											
											<td>{{$cmyname}}</td>
											<td><span class="bolt">{{$totalmdays}}</span></td>
											<td><span class="bolt">{{$totaldays}}</span></td>
											
											@php
											$totalP=0;
											$totalpnew=0;
											$totalpnew=$totalPresent+$totalleave;
											$totalget=0;
											if($totalpnew>$totaldays)
											{
												//echo "newtotal".$totalpnew;
												$totalget=($totalpnew-$totaldays)+$totalabsent;
												$totalPresent=$totalPresent-$totalget;
											}
											if($totalPresent>$totaldays)
											{
												$totalP=$totalPresent-$totaldays-$totalleave;
												#$totalP=$totalPresent-$totaldays;
												
												$totalPresent=$totaldays-$totalabsent-$totalleave;
											}
										
											$totalpaid=0;
											$jdate=date("d",strtotime($v['joining_date']));
										//	echo "Days:".$jdate;
											$jadate=date("Y-m",strtotime($v['joining_date']));
											if($totalPresent!=0){
											   $totalpaid=$totalmdays-$totalabsent;
											   if($jadate==date("Y-".$v['monthcom']))
											{
												$totalpaid=$totalmdays-$jdate;//$totalPresent;
											}
											else if($totalPresent<$totalabsent){
												$totalpaid=$jdate-$totalPresent;//$totalPresent;
											}
											}
											
											#$totalP=$totaldays-$totalabsent;
											$totalP=$totaldays-$totalabsent-$totalleave;
											if($totaldays==$totalabsent)
										
										
											
											@endphp
											
											<td><span class="bolt">{{$totalPresent}}</span></td>
											<td><span class="bolt">{{$totalabsent}}</span></td>
											<td><span class="bolt">{{$totalleave}}</span></td>
											<td><span class="bolt">{{$totalpaid}}</span></td>
											<td><span class="bolt">{{$totalget}}</span></td>
											<td><span class="bolt">{{$totallate}}</span></td>	
											
											
											<td><span class="bolt">{{$misspunch}}</span></td>
											<!-- <td><span class="bolt">{{$totalP}}</span></td> -->
											<!-- <td><span class="bolt">
											@if($totalearlylive>2)
														
															
															
											{{$totalearlylive}}
														
										@endif
										</span></td> -->
										
									
										
											@php
                                                 $totalPresent = 0;
												 $totalabsent = 0;
												 $totalleave = 0;
												 $totallate=0;
												 $totalearlylive=0;
												 $totalcount=0;
												 $misspunch=0;
												 $weekoff=0;
												 $totalpaid=0;
                                                 $totalGovDayWorked = 0;

											@endphp
										</tr>
									@endforeach
									<script>
										{!!"$('.totalCol').attr('colspan',$totalCol+3);" !!}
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


