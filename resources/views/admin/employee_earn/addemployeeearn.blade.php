@extends('admin.master')
@section('content')
@section('title')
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
					<li class="active breadcrumbColor"><a href="#"><i class="fa fa-home"></i> Add Earn Leave Balance</a></li>
					<li>@yield('title')</li>
				  
				</ol>
			</div>
			<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i>Add Earn Leave Balance</div>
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

                               <form method="POST" action="{{ route('employee_earn.add') }}">
    <div class="form-body">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="employee_id">@lang('common.employee_name')<span class="validateRq">*</span></label>
                    <select name="employee_id" id="employee_id" class="form-control" required>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->employee_id }}">{{ $emp->first_name }} {{ $emp->last_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div> <!-- Close first row -->

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="balance">Balance:</label>
                    <input type="number" name="balance" id="balance" class="form-control" min="1" required>
                </div>
            </div>
        </div> <!-- Close second row -->

        <div class="form-actions">
            <div class="row">
                <div class="col-md-6">
                    <button type="submit" id="formSubmit" class="btn btn-info">
                        <i class="fa fa-paper-plane"></i> Add
                    </button>
                </div>
            </div>
        </div>
    </div> <!-- Close form-body -->
</form>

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
           

            $(document).on("change",".application_from_date,.application_to_date  ",function(){

                var application_from_date  = $('.application_from_date ').val();
                var application_to_date  = $('.application_to_date ').val();
                var current  = $('#current ').val();
                var leave_id  = $('.leave_type_id ').val();
                var select_day  = $('.select_day').val();
				var first=parseDate(current) 
				var second=parseDate(application_from_date)
				var day;
				if(select_day==2)
				{
					if(application_from_date==application_to_date)
					{
						application_to_date=$('.application_from_date ').val();
						$('.application_to_date ').val(application_to_date);
					
						 $('.number_of_day').val("0.5");
                                $('body').find('#formSubmit').attr('disabled', false);
					}
						else {
					 $.toast({
                                    heading: 'Warning',
                                    text: 'From date and to date same in case of half day',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'warning',
                                    hideAfter: 3000,
                                    stack: 6
                                });
								application_to_date=$('.application_from_date ').val();
						$('.application_to_date ').val(application_to_date);
					
						}
						
				}
				else {
						
				

                if(application_from_date !='' && application_to_date!=''  ){
					//alert(select_day);
                    var action = "{{ URL::to('applyForLeave/applyForTotalNumberOfDays') }}";
                    $.ajax({
                        type: 'POST',
                        url: action,
                        data: {'application_from_date': application_from_date,'application_to_date': application_to_date,'_token': $('input[name=_token]').val(),'application_select_day':day,'leave_id':leave_id},
                        dataType: 'json',
                        success: function (data) {
							
                            var currentBalance =  $('.current_balance').val();
                            if(data > currentBalance){
                                $.toast({
                                    heading: 'Warning',
                                    text: 'You have to apply '+ $('.current_balance').val() +' days!',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'warning',
                                    hideAfter: 3000,
                                    stack: 6
                                });
                                $('body').find('#formSubmit').attr('disabled', true);
                                $('.number_of_day').val('');
                            }else if(data == 0){
								
                                $.toast({
                                    heading: 'Warning',
                                    text: 'You can not apply for leave !',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'warning',
                                    hideAfter: 3000,
                                    stack: 6
                                });
								
                                $('body').find('#formSubmit').attr('disabled', true);
                                $('.number_of_day').val('');
                            }else{
							//var days=datediff(first,second);
							var days=getday(first,second);
							//alert(data)
							

							if(leave_id==1||leave_id==4)
							{
								if(days>=3)
								{
									if(data<=3)
									{
								$('.number_of_day').val(data);
                                $('body').find('#formSubmit').attr('disabled', false);
								$('#Earned').html("");
									}
									else if(data>=4) 
									{
										if(days>=15)
										{
											$('.number_of_day').val(data);
											$('#Earned').html("");
											$('body').find('#formSubmit').attr('disabled', false);
										}
										else {
										
										$.toast({
                                    heading: 'Warning',
                                    text: 'You can not apply for earn leave please read earned leave policy !',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'warning',
                                    hideAfter: 3000,
                                    stack: 6
                                });
								$('#Earned').html("15 days advance");
								$('.number_of_day').val("");
								 $('body').find('#formSubmit').attr('disabled', true);
									}
									}
									else {
										
										$.toast({
                                    heading: 'Warning',
                                    text: 'You can not apply for earn leave please read earned leave policy !',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'warning',
                                    hideAfter: 3000,
                                    stack: 6
                                });
								$('#Earned').html("3 days advance");
								 $('body').find('#formSubmit').attr('disabled', true);
									}
								}
							}
							else  if(data>=4)
								{
									if(days==15)
									{
								$('.number_of_day').val(data);
                                $('body').find('#formSubmit').attr('disabled', false);
									}
									else {
										
										$.toast({
                                    heading: 'Warning',
                                    text: 'You can not apply for earn leave please read earn leave policy !',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'warning',
                                    hideAfter: 3000,
                                    stack: 6
                                });
								 $('body').find('#formSubmit').attr('disabled', true);
								 $('.number_of_day').val("");
									}
									
								}
								else 
								{
									
								// if(data =="no"){
								
                                // $.toast({
                                    // heading: 'Warning',
                                    // text: 'You can apply for earned leave for 3 days for 1 day or 2 days !',
                                    // position: 'top-right',
                                    // loaderBg: '#ff6849',
                                    // icon: 'warning',
                                    // hideAfter: 3000,
                                    // stack: 6
                                // });
                                // $('.number_of_day').val("");
                                // $('body').find('#formSubmit').attr('disabled', true);
                            // }
							  $('.number_of_day').val(data);
                                $('body').find('#formSubmit').attr('disabled', false);
							}
                        }
						}
                    });
                }else{
                    $('body').find('#formSubmit').attr('disabled', true);
                }
				}
            });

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
                                $('body').find('#formSubmit').attr('disabled', true);
                            }else{
								if(data=="no")
								{
									
									
								}
								 $(document).on("focus", ".application_from_date", function () {
			
									var currentYear = new Date().getFullYear();
						var startDate1, endDate;

			 if(leave_id==3)
			 {		var sickleave=$('.number_of_day').val(data);
				endDate = new Date(currentYear, 11, 31);
				startDate1 = new Date();
				  startDate1.setDate(startDate1.getDate()-30);
				  $(this).datepicker('setEndDate', endDate);
				  $(this).datepicker('setStartDate', startDate1);
				  if(sickleave>2)
				  {	
								$('.number_of_day').val(data);
                                $('body').find('#formSubmit').attr('disabled', false);
									
										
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
                                $('body').find('#formSubmit').attr('disabled', true);
			 }
				else {   
					$('.number_of_day').val(data);
                                $('body').find('#formSubmit').attr('disabled', false);
			 }
			 }
			
			  else if(leave_id==2)
			 {	
				startDate1 = new Date();
				endDate= new Date();
				startDate1.setDate(startDate1.getDate());
    endDate.setDate(startDate1.getDate()+1);
	$(this).datepicker('setEndDate', endDate);
	$(this).datepicker('setStartDate', startDate1);

			 }
			 else {
				startDate1 = new Date();
    endDate = new Date(currentYear, 11, 31);
	$(this).datepicker('setEndDate', endDate);
	$(this).datepicker('setStartDate', startDate1);

			 }
			
                $(this).datepicker({
                    format: 'mm/dd/yyyy',
                    todayHighlight: true,
                    clearBtn: true,
                    startDate: startDate1,
					endDate:endDate
                }).on('changeDate', function (e) {
                    $(this).datepicker('hide');
                });
            });
								$('.application_from_date ').val("");
								$('.application_to_date ').val("");
                                $('.current_balance').val(data);
                                $('body').find('#formSubmit').attr('disabled', false);
                            }
                        }
                    });
					 $(document).on("focus", ".application_to_date", function () {
						var currentYear = new Date().getFullYear();
						var startDate1, endDate;

			 if(leave_id==3)
			 {		var sickleave=$('.number_of_day').val(data);
				endDate = new Date(currentYear, 11, 31);
				startDate1 = new Date();
				  startDate1.setDate(startDate1.getDate()-30);
				  $(this).datepicker('setEndDate', endDate);
				  $(this).datepicker('setStartDate', startDate1);
				  if(sickleave>2)
				  {	
								$('.number_of_day').val(data);
                                $('body').find('#formSubmit').attr('disabled', false);
									
										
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
                                $('body').find('#formSubmit').attr('disabled', true);
			 }
				else {   
					$('.number_of_day').val(data);
                                $('body').find('#formSubmit').attr('disabled', false);
			 }
			 }
			
			  else if(leave_id==2)
			 {	
				startDate1 = new Date();
				endDate= new Date();
    startDate1.setDate(startDate1.getDate());
    endDate.setDate(startDate1.getDate()+1);
	$(this).datepicker('setStartDate', startDate1);
	$(this).datepicker('setEndDate', endDate);

			 }
			 else {
				startDate1 = new Date();
    endDate = new Date(currentYear, 11, 31);
	$(this).datepicker('setStartDate', startDate1);
	$(this).datepicker('setEndDate', endDate);

			 }
			
                $(this).datepicker({
                    format: 'mm/dd/yyyy',
                    todayHighlight: true,
                    clearBtn: true,
                    startDate: startDate1,
					endDate:endDate
                }).on('changeDate', function (e) {
                    $(this).datepicker('hide');
                });
           
                // $(this).datepicker({
                //     format: 'dd/mm/yyyy',
                //     todayHighlight: true,
                //     clearBtn: true,
                //     startDate: startDate1,
				// 	endDate:endDate
                // }).on('changeDate', function (e) {
                //     $(this).datepicker('hide');
                // });
				
            });
                }
				else{
                    $('body').find('#formSubmit').attr('disabled', true);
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
