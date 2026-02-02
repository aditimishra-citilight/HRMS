@extends('admin.paymentmaster')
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
				<a href="{{URL::to('payment/dashboard')}}"  class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-list-ul" aria-hidden="true"></i>  View Company</a>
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
						
								{{ Form::open(array('route' => 'payment.add_store','enctype'=>'multipart/form-data','id'=>'userForm')) }}
						
								<div class="form-body">
									<div class="row">
										
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Name<span class="validateRq">*</span></label>
												{!! Form::text('company_name', (isset($adminuser->company_name)) ? $adminuser->company_name:'', $attributes = array('class'=>'form-control required company_name','id'=>'company_name','placeholder'=>'Enter your Company Name')) !!}
											</div>
										</div>
                                        </div>
                                        <div class="row">
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Address<span class="validateRq">*</span></label>
												{!! Form::text('company_address', Input::old('company_address'), $attributes = array('class'=>'form-control required company_address','id'=>'company_address','placeholder'=>'Enter your Company Address')) !!}
											</div>
										</div>
                                        </div>
                                        <div class="row">
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Email<span class="validateRq">*</span></label>
												{!! Form::email('company_email', Input::old('company_email'), $attributes = array('class'=>'form-control required company_address','id'=>'company_email','placeholder'=>'Enter your Company Email')) !!}
											</div>
										</div>
                                        </div>
                                        <div class="row">
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Phone<span class="validateRq">*</span></label>
												{!! Form::number('company_phone', Input::old('company_email'), $attributes = array('class'=>'form-control required company_phone','id'=>'company_phone','placeholder'=>'Enter your Company Phone')) !!}
											</div>
										</div>
                                        </div>
										<div class="row">
                                        <div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">User Name<span class="validateRq">*</span></label>
												{!! Form::text('user_name', Input::old('user_name'), $attributes = array('class'=>'form-control required user_name','id'=>'user_name','placeholder'=>'Enter your user name')) !!}
												<input type="text"  name="company" id="company" class="form-control" readonly />
											</div>
											
										</div>
										</div>
										<div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<label for="password">Password<span class="validateRq">*</span></label>
												{!! Form::password('password', $attributes = array('class'=>'form-control required password','id'=>'password','placeholder'=>'Enter Password')) !!}
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<label for="password_confirmation">Password Confirmation<span class="validateRq">*</span></label>
												{!! Form::password('password_confirmation', $attributes = array('class'=>'form-control required password_confirmation','id'=>'password_confirmation','placeholder'=>'Enter confirmation password')) !!}
												<input type="hidden" name="role_id" value="13">
												<input type="hidden" name="status" value="1">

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
								</div>
									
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<!-- $cmyname=explode(" ",strtolower($company->company_name));

companyname="@".strtolower($cmyname[0]);  -->
<script>
	$(document).ready(function(){
		var cmyname=$("#company_name").val().split(" ");
 $("#company").val("@"+cmyname[0].toLowerCase())
	$("#company_name").blur(function(){
	var cmyname=$("#company_name").val().split(" ");
 $("#company").val("@"+cmyname[0].toLowerCase())
});
});
	</script>