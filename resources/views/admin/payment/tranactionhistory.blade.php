@extends('admin.paymentmaster')
@section('content')
@section('title','Transaction')
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
		   <ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('superadmin/admindashboard') }}"><i class="fa fa-home"></i>Dashboard</a></li>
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
							<div id="searchBox">
								{{ Form::open(array('route' => 'payment.transaction','id'=>'transaction')) }}
								<div class="col-md-1"></div>

								<div class="col-md-3">
									<label class="control-label" for="email">@lang('common.from_date')<span class="validateRq">*</span></label>
									<div class="input-group">
										<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										<input type="text" class="form-control dateField required" readonly placeholder="@lang('common.from_date')"  name="from_date" value="@if(isset($from_date)) {{$from_date}}@else {{ dateConvertDBtoForm(date('Y-m-01')) }} @endif">
									</div>
								</div>

								<div class="col-md-3">
									<label class="control-label" for="email">@lang('common.to_date')<span class="validateRq">*</span></label>
									<div class="input-group">
										<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										<input type="text" class="form-control dateField required" readonly placeholder="@lang('common.to_date')"  name="to_date" value="@if(isset($to_date)) {{$to_date}}@else {{ dateConvertDBtoForm( date("Y-m-t", strtotime(date('Y-m-01')))) }} @endif">
									</div>
								</div>
								<div class="col-md-2">
									<div class="form-group">
										<input type="submit" id="filter" style="margin-top: 25px; width: 100px;" class="btn btn-info " value="@lang('common.filter')">
									</div>
								</div>
								{{ Form::close() }}
							</div>
							</div>
						<hr>
					


						@if($results!='' )
						<div class="table-responsive">
							<table id="example" class="table table-bordered">
								<thead class="tr_header">
								<tr>
									<th style="width:100px;">@lang('common.serial')</th>
									<th>Date</th>
									<th>Transaction Id</th>
									<th>Order Id</th>
									<th>Package name</th>
                                    <th>Plan</th>
									<th>Amount</th>
									<th>Users</th>
									<th>Method</th>
									<th>Status</th>
									
								</tr>
								</thead>
								<tbody>
										{!! $sl=null !!}
										@foreach($results AS $value)
											<tr>
												<td style="width: 100px;">{!! ++$sl !!}</td>
												<td>{{date("d-m-Y H:i:s",strtotime($value->razor_created))}}</td>
												<td>{{$value->razorpaytrans_id}}</td>
												<td>{{$value->orderid}}</td>
												<td>{{$value->package_name}}</td>
												@if($value->sub_plan=='m')
												<td>Monthly</td>
												@else 
												<td>Yearly</td>
												@endif
												<td><i class="mdi mdi-currency-inr" data-icon="v"></i>{{$value->amount}}</td>
												<td>{{$value->noofuser}}</td>
												<td>{{$value->method}}</td>
												<td>
												@if($value->status=='Success')
												<p class="btn btn-success">{{$value->status}}</p>
												@else 	
												<p class="btn btn-warning">{{$value->status}}</p>
												@endif
												</td>

							 </tr>
										@endforeach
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
