@extends('admin.master')
@section('content')
@section('title')
@lang('leave.allemployeeLeavereport')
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
				<li>@yield('title')</li>
			</ol>
		</div>

	</div>

	<div class="row">
		<div class="col-sm-12">
			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i>@yield('title')</div>
				<div class="panel-wrapper collapse in" aria-expanded="true">
					<div class="panel-body">
						<div class="row">
						
							</div>
						<hr>
					
                        @if(!empty($response))
                            <div class="table-responsive">
                                <table id="example" class="table table-bordered">
                                    <thead class="tr_header">
                                    <tr>
                                        <th style="width:100px;">@lang('common.serial')</th>
                                        <th>@lang('common.employee_name')</th>
                                        <th>Earn Leave</th>
                                        <th>Casual Leave</th>
                                        <th>Sick Leave</th>
                                        <th>Compoff Leave</th>

                                    </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($response) > 0)
                                            {{$sl=null}}
                                         
                                            @foreach($response as $value)
                                         
                                            <tr>
                                            <td>{{++$sl}}</td>
                                                <td>{{ucwords($value['name'])}}</td>
                                                <td>{{$value['Earn_balance']}}</td>
                                                <td>{{$value['Causal_balance']}}</td>
                                                <td>{{$value['sickbalance']}}</td>
                                                <td>{{$value['Compoff_balance']}}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="8">@lang('common.no_data_available') !</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        @endif
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
