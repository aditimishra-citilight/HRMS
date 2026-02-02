@extends('admin.master')
@section('content')

@section('title')

@if(isset($editModeData))
@lang('work_shift.edit_work_shift')
	
@else
  @lang('work_shift.add_work_shift')
@endif

@endsection

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />

    <style type="text/css">
      
    </style>
	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
				<ol class="breadcrumb">
					<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
					<li>@yield('title')</li>
				  
				</ol>
			</div>
			<div class="col-lg-9 col-md-8 col-sm-8 col-xs-12">
				<a href="{{route('weekly.index')}}"  class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-list-ul" aria-hidden="true"></i>Weekly off</a>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i>@yield('title')</div>
					<div class="panel-wrapper collapse in" aria-expanded="true">
						<div class="panel-body">
							@if(isset($editModeData))
								{{ Form::model($editModeData, array('route' => array('weekly.update', $editModeData->weekoff_id), 'method' => 'PUT','files' => 'true','id' => 'workShiftForm','class' => 'form-horizontal')) }}
							@else
								{{ Form::open(array('route' => 'weekly.store','enctype'=>'multipart/form-data','id'=>'workShiftForm','class' => 'form-horizontal')) }}
							@endif
							
								<div class="form-body">
									<div class="row">
										<div class="col-md-offset-2 col-md-6">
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
													<i class="glyphicon glyphicon-remove"></i>&nbsp;<strong>{{ session()->get('error') }}</strong>
												</div>
											@endif
										</div>
									</div>
									<div class="row">
										<div class="col-md-8">
											<div class="form-group">
												<label class="control-label col-md-4">Weekoff Name<span class="validateRq">*</span></label>
												<div class="col-md-8">
												{!! Form::text('weekoff_name',(isset($editModeData)) ? $editModeData->weekoff_name :  Input::old('weekoff_name'), $attributes = array('class'=>'form-control','id'=>'weekoff_name','placeholder'=>__('Weekoff name'))) !!}

                           								
                                    </div>
											</div>
										</div>
									</div>
                                    <div class="row">
										<div class="col-md-8">
											<div class="form-group">
												<label class="control-label col-md-4">Employee Name<span class="validateRq">*</span></label>
												<div class="col-md-8">
                                                <select class="selectpicker form-control" multiple data-live-search="true" name="employee_id[]" multiple data-actions-box="true">
												<?php if((isset($editModeData))) { $employeelis = explode(',' ,$editModeData->employee_id);  }
											
												  ?>
 
												@foreach($employeeList as $employee )
                                  <option value="{{$employee->employee_id}}"  @if((isset($editModeData)))  @if(in_array($employee->employee_id, $employeelis)) {{"selected"}} @endif @endif> {{$employee->first_name}} {{$employee->last_name}}</option>
                                  @endforeach			
                                </select>	
                           								
                                    </div>
											</div>
										</div>
									</div>
								
									<div class="row">
										<div class="col-md-8">
											<div class="form-group">
												<label class="control-label col-md-4">@lang('work_shift.week_off')<span class="validateRq">*</span></label>
												<div class="col-md-8">
                                                <select class="selectpicker form-control" multiple data-live-search="true" name="weekoff_day[]"  multiple data-actions-box="true">
                                                <?php if((isset($editModeData))) { $HiddenProducts = explode(',' ,$editModeData->weekoff_day);  }  ?>
												@foreach($shifts as $shift )

                                  <option value="{{$shift->id}}"  @if((isset($editModeData))) @if(in_array($shift->id, $HiddenProducts)) {{"selected"}} @endif  @endif>{{$shift->week_name}}</option>
                                  @endforeach			
                                </select>	
                           								
                                    </div>
											</div>
										</div>
									</div>
								
									<div class="row">
										<div class="col-md-8">
											<div class="form-group">
												<label class="control-label col-md-4">@lang('work_shift.start_date')<span class="validateRq">*</span></label>
												<div class="col-md-8">
													<div class="input-group">
														<div class="input-group-addon">
															<i class="fa fa-calendar"></i>
														</div>
														<div class="bootstrap-timepicker">
															{!! Form::text('start_date',(isset($editModeData)) ? date("d-m-Y", strtotime($editModeData->start_date)) :  Input::old('start_date'), $attributes = array('class'=>'form-control dateField','id'=>'timepicker','placeholder'=>__('work_shift.start_date'))) !!}
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-8">
											<div class="form-group">
												<label class="control-label col-md-4">@lang('work_shift.end_date')<span class="validateRq">*</span></label>
												<div class="col-md-8">
													<div class="input-group">
														<div class="input-group-addon">
															<i class="fa fa-calendar"></i>
														</div>
														<div class="bootstrap-timepicker">
															{!! Form::text('end_date',(isset($editModeData)) ? date("d-m-Y", strtotime($editModeData->end_date)) :  Input::old('end_date'), $attributes = array('class'=>'form-control dateField','id'=>'timepicker','placeholder'=>__('work_shift.end_date'))) !!}
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								
								<div class="form-actions">
									<div class="row">
										<div class="col-md-8">
											<div class="row">
												<div class="col-md-offset-4 col-md-8">
													@if(isset($editModeData))
														<button type="submit" class="btn btn-info btn_style"><i class="fa fa-pencil"></i> @lang('common.update')</button>
													@else
														<button type="submit" class="btn btn-info btn_style"><i class="fa fa-check"></i> @lang('common.save')</button>
													@endif
												</div>
											</div>
										</div>
									</div>
								</div>
							{{ Form::close() }}
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection


