@extends('admin.master')
@section('content')
@section('title','Requested Application Details')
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
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i>Application Details</div>
					<div class="panel-wrapper collapse in" aria-expanded="true">
						<div class="panel-body">
							<div class="row">
                             <div class="col-md-12">
                                 <h3 class="box-title">Employee Miss Punch Application Status Update</h3>
                                 <hr>
                                 <div class="form-group">
                                     @if(isset($results->employee->photo) && $results->employee->photo !='')
                                        <img style="width: 70px;margin: 0 auto" class="profile-user-img img-responsive img-circle" src="{!! asset('uploads/employeePhoto/'.$results->employee->photo) !!}" alt="User profile picture">
                                     @else
                                         <img style="width: 70px;margin: 0 auto" class="profile-user-img img-responsive img-circle" src="{!! asset('admin_assets/img/default.png') !!}" alt="User profile picture">
                                     @endif
                                     <p class="text-center" style=" margin-top: 5px;font-size: 18px;"><b> @if(isset($results->employee->designation->designation_name)){{$results->employee->designation->designation_name}}@endif</b></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-md-6 col-sm-6">Employee Name :</label>
                                     <p class="col-md-6 col-sm-6">
                                         @if(isset($results->employee->first_name)){{$results->employee->first_name}}@endif
                                         @if(isset($results->employee->last_name)){{$results->employee->last_name}}@endif
                                     </p>
                                 </div>
                               
                           
                                <hr>
                                 {{ Form::open(array('route' => array('outdoorapplication.update', $results->id), 'method' => 'PUT','files' => 'true','id' => 'leaveApproveOrRejectForm')) }}
                                 {!! Form::hidden('employee_id',(isset($results)) ? $results->employee_id:'',$attributes = array('class'=>'employee_id')) !!}
                                 {!! Form::hidden('finger_id',(isset($results)) ? $results->finger_id:'',$attributes = array('class'=>'finger_id')) !!}
                                 {!! Form::hidden('supervisor_id',(isset($results)) ? $results->supervisor_id:'',$attributes = array('class'=>'supervisor_id')) !!}
                                
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Request Date :</label>
                                     <p class="col-sm-8"><input type="text" readonly class="form-control" name="request_date" value="@if(isset($results->request_date)){{ dateConvertDBtoForm($results->request_date)  }}@endif"></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Outdoor Date :</label>
                                     <p class="col-sm-8"><input type="text" readonly class="form-control" name="miss_punch_date" value="@if(isset($results->miss_punch_date)){{ $results->miss_punch_date }}@endif"></p>
                                 </div>
                               
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Outdoor In Time :</label>
                                     <p class="col-sm-8"><input type="text" readonly class="form-control"   name="miss_punch_in_time" value="@if(isset($results->miss_punch_out_time)){{ $results->miss_punch_in_time }}  @endif"></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Outdoor Out Time :</label>
                                     <p class="col-sm-8"><input type="text" readonly class="form-control" name="miss_punch_out_time" value="@if(isset($results->miss_punch_out_time)){{ $results->miss_punch_out_time }}  @endif"></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Outdoor Location :</label>
                                     <p class="col-sm-8"><input type="text" readonly class="form-control"  name="Location" value="@if(isset($results->Location)){{ $results->Location }}  @endif"></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Remark/Purpose by employee</label>
                                     <p class="col-sm-8"><input type="text" readonly class="form-control" name="remarks" value="@if(isset($results->remark)){{ $results->remark }}@endif"></p>
                                 </div>
        
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4">Remarks :</label>
                                     <p class="col-sm-8"><textarea class="form-control" cols="10" rows="6" name="oremarks" required placeholder="Enter remarks....." ></textarea></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4"></label>
                                     <p class="col-sm-8">
                                            <button type="submit" name="status" class="btn btn-info btn_style" value="2">Approve</button>
                                            <button type="submit" name="status" class="btn btn-danger btn_style" value="3"> Reject</button>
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


