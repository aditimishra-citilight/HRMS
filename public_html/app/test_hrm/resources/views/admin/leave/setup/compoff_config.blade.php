@extends('admin.master')
@section('content')
@section('title')
@lang('leave.employee_leave_report')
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

</style>
<script>
    jQuery(function (){
        $("#leaveReport").validate();
     });

</script>
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
			<ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
				<li> Compoff Credit</li>
			</ol>
		</div>

	</div>

	<div class="row">
		<div class="col-sm-12">
			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i>Compoff Credit</div>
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
						<div class="row">
							<div id="searchBox">
								{{ Form::open(array('route' => 'compoff.Compoffstore','id'=>'compoffsave')) }}
								<div class="col-md-3">
									<div class="form-group employeeName">
										<label class="control-label" for="email">@lang('common.employee_name')<span class="validateRq">*</span></label>
										<select class="form-control employee_id select2 required" required name="employee_id" id="employee_id">
											<option value="">---- @lang('common.please_select') ----</option>
											@foreach($employeeList as $value)
												<option value="{{$value->employee_id}}">{{$value->first_name}} {{$value->last_name}}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="col-md-3">
									<label for="exampleInput">Credit<span class="validateRq">*</span></label>
										<div class="input-group">
											
										<input type="number" class="form-control"  name="credit"   placeholder="Credit" style="
    width: 271px;
">
										</div>
									</div>
								</div>
								<div class="col-md-3 ">
										<label for="exampleInput">@lang('common.from_date')<span class="validateRq">*</span></label>
										<div class="input-group">
											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
											{!! Form::text('from_date',Input::old('from_date'), $attributes = array('class'=>'form-control dateField','readonly'=>'readonly','placeholder'=>__('common.from_date'))) !!}
										</div>
									</div>
									<div class="col-md-3 ">
										<label for="exampleInput">@lang('common.to_date')<span class="validateRq">*</span></label>
										<div class="input-group">
											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
											{!! Form::text('to_date',Input::old('to_date'), $attributes = array('class'=>'form-control dateField','readonly'=>'readonly','placeholder'=>__('common.to_date'))) !!}
										</div>
									</div>
									</div>
									<div class="row">
									<div class="col-md-3">
									<label for="exampleInput">Remark<span class="validateRq">*</span></label>
										<div class="input-group">
									<textarea class="form-control"   name="Remark" style="width: 271px;"></textarea>
									</div>
									</div>
										<div class="col-md-6">
									<div class="form-group">
										<input type="submit" id="filter" style="margin-top: 25px; width: 100px;" class="btn btn-info " value="Save">
									</div>
								</div>
								{{ Form::close() }}
							</div>
							</div>
						<hr>
						
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

