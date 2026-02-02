@extends('admin.master')
@section('content')
@section('title')
@lang('setting.general_settings')
@endsection
<link rel="stylesheet" href="{!! asset('admin_assets/plugins/bower_components/html5-editor/bootstrap-wysihtml5.css')!!}" />
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
		   <ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
				<li>@yield('title')</li>
			</ol>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i>@yield('title')</div>
				<div class="panel-wrapper collapse in" aria-expanded="true">
					<div class="panel-body">

						<div class="form-body">
							<section class="m-t-40">
								<div class="sttabs tabs-style-iconbox">
									<nav>
										<ul>
											<li><a href="#section-iconbox-1" class="sticon ti-settings"><span>Company Setting</span></a></li>
											<li><a href="#section-iconbox-2" class="sticon ti-settings"><span>@lang('setting.print_head_settings')</span></a></li>
									<!-- 		<li><a href="#section-iconbox-2" class="sticon ti-settings"><span>Settings</span></a></li>
											<li><a href="#section-iconbox-4" class="sticon ti-settings"><span>Settings</span></a></li> -->
										</ul>
									</nav>
									<div class="content-wrap">
										<section id="section-iconbox-1">
												{{ Form::open(array('route' => array('generalSettings.update',$company->company_id), 'enctype'=>'multipart/form-data','method' => 'PUT','files' => 'true','id' => 'companyAddressForm','class' => 'form-horizontal')) }}
											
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
												<div class="row">
										
										<div class="col-md-4">
											<div class="form-group">
											  <label for="exampleInput">Company Name<span class="validateRq">*</span></label>
												{!! Form::text('company_name', (isset($company->company_name)) ? $company->company_name:'',$attributes = array('class'=>'form-control required  company_name','readonly','id'=>'company_name','placeholder'=>'Enter your Company Name')) !!}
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
											<label for="exampleInput">Company Logo</label>
												
												
														{!! Form::file('attach_file',$attributes = array('class'=>'form-control')) !!}
												
												</div>
											
										</div>
									</div>
								
												<div class="form-actions">
													<div class="row">
														<div class="col-md-12 text-center">

															<button type="submit" class="btn btn-info btn_style"><i class="fa fa-check"></i>  @lang('common.update') </button>
														</div>
													</div>
												</div>
											{{ Form::close() }}
										</section>
										<section id="section-iconbox-2">
											@if($printHeadData)
												{{ Form::open(array('route' => array('printHeadSettings.update', $printHeadData->print_head_setting_id), 'method' => 'PUT','files' => 'true','id' => 'printHeadSettingsForm','class' => 'form-horizontal')) }}
											@else
												{{ Form::open(array('route' => 'printHeadSettings.store','enctype'=>'multipart/form-data','id'=>'printHeadSettings','class' => 'form-horizontal')) }}
											@endif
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
											<div class="form-group">
												<textarea class="textarea_editor2 form-control" rows="20" name="description" placeholder="Enter text ...">@if($printHeadData) {{ $printHeadData->description }} @else {{old('description')}}@endif</textarea>
												@if ($errors->has('description'))
													<span class="help-block">
															<strong style="color: red">{{ $errors->first('description') }}</strong>
														</span>
												@endif
											</div>
											<div class="form-actions">
												<div class="row">
													<div class="col-md-12 text-center">

														<button type="submit" class="btn btn-info btn_style"><i class="fa fa-check"></i> @if($printHeadData) @lang('common.update') @else @lang('common.save') @endif</button>
													</div>
												</div>
											</div>
											{{ Form::close() }}
										</section>
										<!-- <section id="section-iconbox-3">
											<h2>......................</h2></section>
										<section id="section-iconbox-4">
											<h2>......................</h2></section>
										<section id="section-iconbox-5">
											<h2>......................</h2></section> -->
									</div>
									<!-- /content -->
								</div>
								<!-- /tabs -->
							</section>

						</div>


					</div>
				</div>
			</div>
		</div>
	</div>
</div>


@endsection

@section('page_scripts')
	<script src="{!! asset('admin_assets/js/cbpFWTabs.js')!!}"></script>
	<script src="{!! asset('admin_assets/plugins/bower_components/html5-editor/wysihtml5-0.3.0.js')!!}"></script>
	<script src="{!! asset('admin_assets/plugins/bower_components/html5-editor/bootstrap-wysihtml5.js')!!}"></script>

	<script type="text/javascript">
        (function() {
            $('.textarea_editor').wysihtml5();
            $('.textarea_editor2').wysihtml5();

            [].slice.call(document.querySelectorAll('.sttabs')).forEach(function(el) {
                new CBPFWTabs(el);
            });
        })();
	</script>
@endsection
