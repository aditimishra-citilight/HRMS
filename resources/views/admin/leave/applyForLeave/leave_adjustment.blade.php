@extends('admin.master')
@section('content')
@section('title')
@lang('leave.leave_adjustment')
@endsection
<style>
	.datepicker table tr td.disabled, .datepicker table tr td.disabled:hover {
		background: none;
		color: red !important;
		cursor: default;
	}
	td{
		color:black !important;
	}
</style>
@php 
function daysdiff()
{
	$dstartsm = strtotime(date('d-m-Y'));
	
				$dvalue = strtotime(date('d-m-Y'));
			//echo $formatDate; $day1=strtotime($todate);
			//$day2=strtotime($value);
			$frmtodiff = $dvalue - $dstartsm;
			return $fromto=round($frmtodiff / (60 * 60 * 48));
			
}	
@endphp
	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
				<ol class="breadcrumb">
					<li class="active breadcrumbColor"><a href="#"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
					<li>@yield('title')</li>
				  
				</ol>
			</div>
			<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
				<a href="{{route('applyForLeave.index')}}"  class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-list-ul" aria-hidden="true"></i>  @lang('leave.view_leave_applicaiton')</a>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i>@lang('leave.leave_adjustment')</div>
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
								<strong>{{ session()->get('error') }}</strong>
							</div>
						@endif

						{{{ Form::open(array('route' => 'applyForLeave.store_adjust','id'=>'leaveReport')) }}}
							<div class="form-body">
								<div class="row"> 
									<div class="col-md-4">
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
									<div class="col-md-4">
										<div class="form-group">
											<label for="exampleInput">@lang('leave.leave_type')<span class="validateRq">*</span></label>
											{{ Form::select('leave_type_id',$leaveTypeList, Input::old('leave_type_id'), array('class' => 'form-control leave_type_id select2 required')) }}
											<label id="Earned"></label>
										</div>
									</div>
									
									<div class="col-md-4">
										<div class="form-group">
											<label for="exampleInput">@lang('leave.current_balance')<span class="validateRq">*</span></label>
											{!! Form::text('','', $attributes = array('class'=>'form-control current_balance','readonly'=>'readonly','placeholder'=>__('leave.current_balance'))) !!}
										</div>
									</div>
								</div>
								
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label for="exampleInput">@lang('leave.number_of_day')<span class="validateRq">*</span></label>
											{!! Form::text('number_of_day','', $attributes = array('class'=>'form-control number_of_day','placeholder'=>__('leave.number_of_day'))) !!}
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="exampleInput">@lang('leave.purpose')<span class="validateRq">*</span></label>
											{!! Form::textarea('purpose', Input::old('purpose'), $attributes = array('class'=>'form-control purpose','id'=>'purpose','placeholder'=>__('leave.purpose'),'cols'=>'30','rows'=>'3')) !!}
										</div>
									</div>
									
								</div>
							</div>
							<div class="form-actions">
								<div class="row">
									<div class="col-md-6">
										<button type="submit" id="formSubmit" class="btn btn-info "><i class="fa fa-paper-plane"></i>Update</button>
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

@section('page_scripts')

	<script>
	
        jQuery(function (){
			 var leave_id;
           


            $(document).on("change",".leave_type_id  ",function(){
                var leave_type_id  = $('.leave_type_id ').val();
                leave_id  = $('.leave_type_id ').val();
                var employee_id  = $('.employee_id ').val();
                if(leave_type_id !='' && employee_id !='') {
                    var action = "{{ URL::to('applyForLeave/getEmployeeLeaveBalance') }}";
                    $.ajax({
                        type: 'POST',
                        url: action,
                        data: {'leave_type_id': leave_type_id,'employee_id': employee_id,'_token': $('input[name=_token]').val()},
                        dataType: 'json',
                        success: function (data) {
                            if(data == 0){
                                $.toast({
                                    heading: 'Warning',
                                    text: 'You have no leave balance !',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'warning',
                                    hideAfter: 3000,
                                    stack: 6
                                });
								
                                $('.current_balance').val(data);
                               // $('body').find('#formSubmit').attr('disabled', true);
                            }else{
								if(data=="no")
								{
									
									
								}
								 $(document).on("focus", ".application_from_date", function () {
			
			startDate1=new Date();
			
			 if(leave_id==3)
			 {		var sickleave=$('.number_of_day').val(data);
				  startDate1.setDate(startDate1.getDate()-30);
				  if(sickleave>2)
				  {	
								$('.number_of_day').val(data);
                               // $('body').find('#formSubmit').attr('disabled', false);
									
										
										$.toast({
                                    heading: 'Warning',
                                    text: 'You can not apply for Sick leave',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'warning',
                                    hideAfter: 3000,
                                    stack: 6
                                });
								$('.number_of_day').val(data);
                                //$('body').find('#formSubmit').attr('disabled', true);
			 }
				else {
					$('.number_of_day').val(data);
                                //$('body').find('#formSubmit').attr('disabled', false);
			 }
			 }
			  else if(leave_id==2)
			 {	
				startDate1.setDate(startDate1.getDate()-1);
			 }
			 else {
				 startDate1=new Date();
			 }
			 
                $(this).datepicker({
                    format: 'dd/mm/yyyy',
                    todayHighlight: true,
                    clearBtn: true,
                    startDate: startDate1,
                }).on('changeDate', function (e) {
                    $(this).datepicker('hide');
                });
            });
								$('.application_from_date ').val("");
								$('.application_to_date ').val("");
                                $('.current_balance').val(data);
                               // $('body').find('#formSubmit').attr('disabled', false);
                            }
                        }
                    });
					 $(document).on("focus", ".application_to_date", function () {
                $(this).datepicker({
                    format: 'dd/mm/yyyy',
                    todayHighlight: true,
                    clearBtn: true,
                    startDate: startDate1,
                }).on('changeDate', function (e) {
                    $(this).datepicker('hide');
                });
            });
                }else{
                 //   $('body').find('#formSubmit').attr('disabled', true);
                    $.toast({
                        heading: 'Warning',
                        text: 'Please select leave type !',
                        position: 'top-right',
                        loaderBg: '#ff6849',
                        icon: 'warning',
                        hideAfter: 3000,
                        stack: 6
                    });
                    $('.current_balance').val('');
                }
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
