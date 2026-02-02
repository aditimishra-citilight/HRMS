@extends('admin.master')

@section('title')
    Edit Leave Balance
@endsection

@section('content')
<div class="container-fluid">
    <div class="row bg-title">
        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
            <ol class="breadcrumb">
                <li class="active breadcrumbColor">
                    <a href="#"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a>
                </li>
                <li>@yield('title')</li>
            </ol>
        </div>
        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
            <a href="{{ route('applyForLeave.index') }}" class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light">
                <i class="fa fa-list-ul" aria-hidden="true"></i> @lang('leave.view_leave_applicaiton')
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="mdi mdi-clipboard-text fa-fw"></i> @lang('leave.leave_application_form')
                </div>
                <div class="panel-wrapper collapse in" aria-expanded="true">
                    <div class="panel-body">
                    

                        <form method="POST" action="{{ route('EmployeewiseEarnLeaveController.update', $record->earn_leave_rule_id) }}">
                         
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Employee</label>
                                            <select name="employee_id" class="form-control" required disabled>
                                                @foreach($employees as $emp)
                                                    <option value="{{ $emp->employee_id }}" {{ $record->employee_id == $emp->employee_id ? 'selected' : '' }}>
                                                        {{ $emp->first_name }} {{ $emp->last_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Balance</label>
                                            <input type="number" name="balance" class="form-control" value="{{ $record->balance }}" required>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
