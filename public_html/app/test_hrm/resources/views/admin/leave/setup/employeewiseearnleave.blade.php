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
				<li> @lang('leave.Opening_Balance')</li>
			</ol>
		</div>

	</div>

	<div class="row">
		<div class="col-sm-12">
			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i>@lang('leave.Opening_Balance')</div>
				<div class="panel-wrapper collapse in" aria-expanded="true">
					<div class="panel-body">
						<div class="row">
							<div id="searchBox">
								{{ Form::open(array('route' => 'leaveReport.leaveReport','id'=>'leaveReport')) }}
								<div class="col-md-1"></div>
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
									<div class="col-md-3">
									<label class="control-label" for="email">Opening Balance<span class="validateRq">*</span></label>
									<div class="input-group">
										
										<input type="text" class="form-control "  placeholder="Opening Balance"  name="Opening_Balance" value="0">
									</div>
								</div>
									<div class="col-md-3">
									<div class="form-group">
										<input type="submit" id="filter" style="margin-top: 25px; width: 100px;" class="btn btn-info " value="Update">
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

<script type="text/javascript">
        $(document).ready(function(){
 
            $('#employee_id').change(function(){ 
                var id=$(this).val();
                $.ajax({
                    url : "<?php echo site_url('product/get_sub_category');?>",
                    method : "POST",
                    data : {id: id},
                    async : true,
                    dataType : 'json',
                    success: function(data){
                      
 
                    }
                });
                return false;
            }); 
             
        });
    </script>
