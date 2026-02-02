@extends('admin.admin_master')
@section('content')
@section('title','Add Company')

	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
				<ol class="breadcrumb">
					<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> Dashboard</a></li>
					<li>@yield('title')</li>
				  
				</ol>
			</div>
			<div class="col-lg-9 col-md-8 col-sm-8 col-xs-12">
				<a href="{{route('superadmin.admindashboard')}}"  class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-list-ul" aria-hidden="true"></i>  View Company</a>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i> @yield('title')</div>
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
									<i class="glyphicon glyphicon-remove"></i>&nbsp;<strong>{{ session()->get('error') }}</strong>
								</div>
							@endif
						
								{{ Form::open(array('route' => 'superadmin.update',$company->company_id,'enctype'=>'multipart/form-data','id'=>'userForm')) }}
						
								<div class="form-body">
									<div class="row">
										
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Name<span class="validateRq">*</span></label>
												{!! Form::text('company_name', (isset($company->company_name)) ? $company->company_name:'',$attributes = array('class'=>'form-control required company_name','id'=>'company_name','placeholder'=>'Enter your Company Name')) !!}
											</div>
										</div>
                                        </div>
                                        <div class="row">
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Address<span class="validateRq">*</span></label>
												{!! Form::text('company_address',  (isset($company->company_address)) ? $company->company_address:'', $attributes = array('class'=>'form-control required company_address','id'=>'company_address','placeholder'=>'Enter your Company Address')) !!}
											</div>
										</div>
                                        </div>
                                        <div class="row">
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Email<span class="validateRq">*</span></label>
												{!! Form::text('company_email', (isset($company->company_email)) ? $company->company_email:'', $attributes = array('class'=>'form-control required company_address','id'=>'company_email','placeholder'=>'Enter your Company Email')) !!}
											</div>
										</div>
                                        </div>
                                        <div class="row">
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Phone<span class="validateRq">*</span></label>
												{!! Form::text('company_phone', (isset($company->company_phone)) ? $company->company_phone:'', $attributes = array('class'=>'form-control required company_phone','id'=>'company_phone','placeholder'=>'Enter your Company Phone')) !!}
											</div>
										</div>
                                        </div>
										<div class="row">
                                        <div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">User Name<span class="validateRq">*</span></label>
												{!! Form::text('user_name', (isset($userList->user_name)) ? $userList->user_name:'' ,$attributes = array('class'=>'form-control required user_name','id'=>'user_name','placeholder'=>'Enter your user name')) !!}
											</div>
										</div>
										</div>
									
										</div>
										<div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<label for="password">Password<span class="validateRq">*</span></label>
												<input type="password" class="form-control" required value="{{(isset($userList->password)) ? $userList->password:''}}" placeholder='Enter Password' name="password"/>
                                                <input type="hidden" name="role_id" value="13">
												<input type="hidden" name="user" value="<?php echo $userList->user_name ?>">
												<input type="hidden" name="status" value="<?php echo $userList->status ?>">
												<input type="hidden" name="id" value="{{$company->company_id}}">
                                            </div>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<label class="control-label col-md-4">Company Logo</label>
												
												
														{!! Form::file('attach_file',$attributes = array('class'=>'form-control')) !!}
												
												</div>
											
										</div>
									</div>
								
								<div class="row">
                                        <div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Status<span class="validateRq">*</span></label>
											  <select class="form-control" name='status'>
												<option value=1 @if($company->status == 1)  {{"selected"}} @endif >Active</option>
												<option value=2 @if($company->status == 2 ) {{"selected"}} @endif >Deactive</option>
													</select>
											</div>
										</div>
										</div>
										</div>
									<!-- <div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<label for="password_confirmation">Password Confirmation<span class="validateRq">*</span></label>
												{!! Form::password('password_confirmation', $attributes = array('class'=>'form-control required password_confirmation','id'=>'password_confirmation','placeholder'=>'Enter confirmation password')) !!}
												<input type="hidden" name="role_id" value="1">
												<input type="hidden" name="status" value="1">

											</div>
										</div>
                                        </div> -->
									
									
								<div class="form-actions">
									<div class="row">
										<div class="col-md-6">
											<button type="submit" class="btn btn-info btn_style"><i class="fa fa-check"></i> Submit</button>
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

