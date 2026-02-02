@extends('admin.master')
@section('content')
@section('title')
@lang('employee.employee_list')
@endsection
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
		   <ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
				<li>@yield('title')</li>
			</ol>
		</div>	
		<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
			<a href="{{ route('EmployeewiseEarnLeaveController.addemployeeleave') }}"  class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"> <i class="fa fa-plus-circle" aria-hidden="true"></i> Add Balance</a>
		</div>	
	</div>
<div class="row">
			<div class="col-sm-12">
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i> @yield('title')</div>
					<div class="panel-wrapper collapse in" aria-expanded="true">
						<div class="panel-body">
    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif
</div>
</div>
   <div class="table-responsive" >
    <table class="table table-hover manage-u-table" id="example1">
    <thead>
        <tr>
            <th>Employee Name</th>
            <th>Balance</th>
            <th>Action</th> <!-- New Column -->
        </tr>
    </thead>
    <tbody>
        @foreach($data as $record)
        @if(isset($record->employee->first_name))

            <tr>
                <td>{{ $record->employee->first_name }} {{ $record->employee->last_name }}</td>
                <td>{{ $record->balance }}</td>
                <td>
                    <a href="{{ route('EmployeewiseEarnLeaveController.edit', $record->earn_leave_rule_id) }}" class="btn btn-sm btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light" style="color:#fff">
                        <i class="fa fa-edit"></i> Edit
                    </a>
                </td>
            </tr>
            @endif
        @endforeach
    </tbody>
</table>
</div>

</div>

@endsection