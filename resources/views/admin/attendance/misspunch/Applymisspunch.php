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
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i>Application Details</div>
					<div class="panel-wrapper collapse in" aria-expanded="true">
						<div class="panel-body">
							<div class="row">
                             <div class="col-md-12">
                                 <h3 class="box-title">Employee Miss Punch Application Details</h3>
                                 <hr>
                                 <div class="form-group">
                                     @if(isset($results->photo) && $results->photo !='')
                                        <img style="width: 70px;margin: 0 auto" class="profile-user-img img-responsive img-circle" src="{!! asset('uploads/employeePhoto/'.$results->employee->photo) !!}" alt="User profile picture">
                                     @else
                                         <img style="width: 70px;margin: 0 auto" class="profile-user-img img-responsive img-circle" src="{!! asset('admin_assets/img/default.png') !!}" alt="User profile picture">
                                     @endif
                                     <p class="text-center" style=" margin-top: 5px;font-size: 18px;"><b> @if(isset($results->designation->designation_name)){{$results->designation->designation_name}}@endif</b></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-md-6 col-sm-6">Employee Name :</label>
                                     <p class="col-md-6 col-sm-6">
                                         @if(isset($results->first_name)){{$results->first_name}}@endif
                                         @if(isset($results->employee->last_name)){{$results->employee->last_name}}@endif
                                     </p>
                                 </div>
                               
                                <hr>
                                 {{ Form::open(array('route' => array('misspunch.store'), 'method' => 'POST','files' => 'true','id' => 'leaveApproveOrRejectForm')) }}

                                
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Request Date :</label>
                                     <p class="col-sm-8"><input type="text"  readonly class="form-control" ></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Miss Punch Type(In,Out) :</label>
                                     <p class="col-sm-8"><input type="text"  class="form-control" placeholder="Enter IN or OUT"> </p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Miss Punch Date :</label>
                                     <p class="col-sm-8"><input type="text"  class="form-control" ></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4 ">Miss Punch Time :</label>
                                     <p class="col-sm-8"><input type="text"  class="form-control"></p>
                                 </div>
        
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4">Remarks :</label>
                                     <p class="col-sm-8"><textarea class="form-control" cols="10" rows="6" name="remarks" required placeholder="Enter remarks....." ></textarea></p>
                                 </div>
                                 <div class="form-group">
                                     <label for="inputEmail3" class="col-sm-4"></label>
                                     <p class="col-sm-8">
                                            <button type="submit" name="status" class="btn btn-info btn_style" value="2">Save</button>
                                           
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


