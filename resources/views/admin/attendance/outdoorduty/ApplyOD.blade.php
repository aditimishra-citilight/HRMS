@extends('admin.master')
@section('content')
@section('title','Employee Miss Punch Application Details')
	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
				<ol class="breadcrumb">
					<li class="active breadcrumbColor"><a href="#"><i class="fa fa-home"></i> Dashboard</a></li>
					<li>@yield('title')</li>
				  
				</ol>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
                <?php
                
                ?>
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i>Application Details</div>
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
							<div class="row">
                             <div class="col-md-12">
                                 <h3 class="box-title">Employee Outdoor Application Details</h3>
                                 <hr>
                                
                                 <div class="form-group">
                                     @if(isset($getEmployeeInfo->photo) && $getEmployeeInfo->photo !='')
                                        <img style="width: 70px;margin: 0 auto" class="profile-user-img img-responsive img-circle" src="{!! asset('uploads/employeePhoto/'.$getEmployeeInfo->photo) !!}" alt="User profile picture">
                                     @else
                                         <img style="width: 70px;margin: 0 auto" class="profile-user-img img-responsive img-circle" src="{!! asset('admin_assets/img/default.png') !!}" alt="User profile picture">
                                     @endif
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-md-4 col-sm-4">Employee Name :</label>
                                     <p class="col-md-6 col-sm-6"><b>
                                         @if(isset($getEmployeeInfo->first_name)){{$getEmployeeInfo->first_name}}@endif
                                         @if(isset($getEmployeeInfo->last_name)){{$getEmployeeInfo->last_name}}@endif
                                    </b></p>
                                 </div>
                               
                                <hr>
                                 {{ Form::open(array('route' => 'outdoor.store','enctype'=>'multipart/form-data','id'=>'Applymisspunch')) }}

                                
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Request Date :</label>
                                     <p class="col-sm-8"><input type="text"  readonly class="form-control" name="request_date" value="{{date('Y-m-d')}}"></p>
                                 </div>
                                 <div class="form-group">
                            
                                 {!! Form::hidden('employee_id',(isset($getEmployeeInfo)) ? $getEmployeeInfo->employee_id:'',$attributes = array('class'=>'employee_id')) !!}
                                 {!! Form::hidden('finger_id',(isset($getEmployeeInfo)) ? $getEmployeeInfo->finger_id:'',$attributes = array('class'=>'finger_id')) !!}
                                 {!! Form::hidden('supervisor_id',(isset($getEmployeeInfo)) ? $getEmployeeInfo->supervisor_id:'',$attributes = array('class'=>'supervisor_id')) !!}
                                 </div>
                               
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Outdoor Date :</label>
                                            
                                     <p class="col-sm-8"><input type="text"  class="form-control dateField"  name="miss_punch_date" id='miss_punch_date' required></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Ourdoor In :</label>
                                    
                                     <div class="col-sm-8">
															
															<div class="bootstrap-timepicker">
															
																<input class="form-control timePicker" type="text" placeholder="Outdoor In time" name="miss_punch_in_time" required  readonly >
															</div>
														</div>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Ourdoor Out :</label>
                                    
                                     <div class="col-sm-8">
															
															<div class="bootstrap-timepicker">
															
																<input class="form-control timePicker" type="text" placeholder="Outdoor Out time" name="miss_punch_out_time" required  readonly >
															</div>
														</div>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 "> Outdoor Location :</label>
                                            
                                     <p class="col-sm-8"><input type="text"  class="form-control"  name="Location" id='Location' required></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4">Purpose/Remarks :</label>
                                     <p class="col-sm-8"><textarea class="form-control" cols="10" rows="6" name="remarks" required placeholder="Enter remarks....." ></textarea></p>
                                 </div>
                               <p>;&nbsp</p>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4"></label>
                                     <p class="col-sm-8">
                                            <button type="submit" name="status" class="btn btn-info btn_style" >Save</button>
                                           
                                     </p>
                                 </div>
                                 {{ Form::close() }}
                                 
                             </div>
                         </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script>
    var date=new Date(); 
 var firstDay=new Date(date.getFullYear(), date.getMonth(), 1); 
 $(document).on("focus", "#miss_punch_date", function () {
                $(this).datepicker({
                    format: 'dd/mm/yyyy',
                    todayHighlight: true,
                    showOtherMonths: false,
                    selectOtherMonths: false,
                    startDate:firstDay,    
                    clearBtn: true,
                    endDate: new Date(),
                }).on('changeDate', function (e) {
                    $(this).datepicker('hide');
                });
            });
</script>


