@extends('admin.master')
@section('content')
@section('title')
@lang('attendance.attendance_selfie')
@endsection
	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
			   <ol class="breadcrumb">
					<li class="active breadcrumbColor"><a href="#"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
					<li>@yield('title')</li>
				</ol>
			</div>	
			<!--<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
				<a href="{{ route('applyForLeave.create') }}"  class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"> <i class="fa fa-plus-circle" aria-hidden="true"></i> @lang('leave.apply_for_leave')</a>
			</div>	-->
			<!-- <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
				<a href="{{ route('applyForLeave.create') }}"  class="btn btn-success pull-right m-l-20  waves-effect waves-light"> <i class="fa fa-plus-circle" aria-hidden="true"></i> @lang('attendance.add_miss_punch')</a>
			</div>	 -->
		</div>
					
		<div class="row">
			<div class="col-sm-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i> @yield('title')</div>
					<div class="panel-wrapper collapse in" aria-expanded="true">
						<div class="panel-body">
							@if(session()->has('success'))
								<div class="alert alert-success alert-dismissable">
									<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
									<i class="cr-icon glyphicon glyphicon-ok"></i>&nbsp;<strong>{{ session()->get('success') }}</strong>
								</div>
							@endif
							@if(session()->has('error'))
								<div class="alert alert-danger alert-dismissable">
									<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
									<i class="glyphicon glyphicon-remove"></i>&nbsp;<strong>{{ session()->get('error') }}</strong>
								</div>
							@endif
							<div class="">
								<table class="table table-hover manage-u-table">
									<thead >
                                         <tr>
                                            <th>#</th>
                                            <th>@lang('common.employee_name')</th>
                                            <th>Attendance date time</th>
                                            <th>Employee Selife</th>
									
                                           
                                            <th>@lang('common.status')</th>
                                           <th>Action</th>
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
													 {!! $value->in_out_time !!}
													
												</td>
											
												<td>
												@if(($value->Memoinfo!=""))
                                                <a href="#" id="pop" onclick='viewimage("<?php echo $value->Memoinfo ?>")'>
                                                   
                                                        View Image
                                                    </a>
											@endif
													
												</td>
											

												@if($value->check_type == 0)
													<td  style="width: 100px;">
														<span class="label label-warning">@lang('common.pending')</span>
													</td>
											
													@elseif($value->check_type == 1)
													<td  style="width: 100px;">
														<span class="label label-success">@lang('common.approve')</span>
													</td>
												@else
													<td  style="width: 100px;">
														<span class="label label-danger">@lang('common.rejected')</span>
													</td>
												@endif
											
										
                                            <td>
                                                   
											@if($value->check_type == 0)
                                                        <a href="{{ route('selifeattendance.update',['id'=>$value->employee_attendance_id,'status'=>'1']) }}" title="View leave details!" class="btn btn-success btn-md btnColor">
                                                            Approve
                                                        </a>
												<a href="{{ route('selifeattendance.update',['id'=>$value->employee_attendance_id,'status'=>'0']) }}" title="View leave details!" class="btn btn-warning btn-md btnColor">
                                                            Reject
                                                        </a>
														@endif		
												
                                                </td>
                                            </tr>
										@endforeach
									</tbody>
								</table>
								<div class="text-center">
									
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
