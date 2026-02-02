@extends('admin.master')
@section('content')
@section('title')
@lang('attendance.daily_attendance')
@endsection
<script>
    jQuery(function (){
        $("#dailyAttendanceReport").validate();
    });

</script>
	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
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
							<div id="searchBox" >
                            <div class="col-md-1"></div>
                            {{ Form::open(array('route' => 'dailyAttendance.dailyAttendance','id'=>'dailyAttendanceReport','class'=>'form-horizontal')) }}
                                <div class="form-group">
                                    <label class="control-label col-sm-2" for="email">@lang('common.date')<span class="validateRq">*</span>:</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control dateField" required readonly placeholder="@lang('common.date')" id="date" name="date" value="@if(isset($formData)) {{$formData}}@else {{ dateConvertDBtoForm(date('Y-m-d')) }} @endif">
                                    </div>
                                    <div class="col-sm-3">
                                        <input type="submit" id="filter" style="margin-top: 2px; width: 100px;" class="btn btn-info " value="@lang('common.filter')">
                                    </div>
                                </div>
                            {{ Form::close() }}
                        </div>
                        <hr>
							@if(count($results) > 0)
								<h4 class="text-right">
									@if(isset($formData))
										<a target="_blank" class="btn btn-success" style="color: #fff" href="{{ URL('downloadDailyAttendance/'.dateConvertFormtoDB($formData))}}"><i class="fa fa-download fa-lg" aria-hidden="true"></i> @lang('common.dwonload') PDF</a>
									<a href="#" class="export"><button type="button" class="btn btn-default btn-lg"><span class="glyphicon glyphicon-download-alt"></span> Export Table data into Excel
	</button></a>
									@else
										<a class="btn btn-success" style="color: #fff" href="{{ URL('downloadDailyAttendance/'.date('Y-m-d') )}}"><i class="fa fa-download fa-lg" aria-hidden="true"></i> @lang('common.dwonload') PDF</a>
									<a href="#" class="export"><button type="button" class="btn btn-default btn-lg"><span class="glyphicon glyphicon-download-alt"></span> Export Table data into Excel
	</button></a>
									@endif
								</h4>
							@endif
							<div class="table-responsive">
								<table id="" class="table table-bordered">
									<thead class="tr_header">
										<tr>
											<th style="width:100px;">@lang('common.serial')</th>
											<th>@lang('common.date')</th>
											<th>@lang('common.employee_name')</th>
											<th>@lang('attendance.in_time')</th>
											<th>@lang('attendance.out_time')</th>
											<th>@lang('attendance.working_time')</th>
											<th>@lang('attendance.late')</th>
											<th>@lang('attendance.late_time')</th>
											<th>@lang('attendance.location')</th>
											<th>Map</th>
										</tr>
									</thead>
									<tbody>
									@if(count($results) > 0)
										@foreach($results AS $key=>$data)
											<tr>
												<td colspan="9"><strong>{{$key}}</strong></td>
											</tr>
											@foreach($data as $key1=>$value)
												<tr>
													<td>{{++$key1}}</td>
													<td>{{$value->date}}</td>
													<td>{{$value->fullName}}</td>
													<td>{{$value->in_time}}</td>
													<td>
														@php
															if ($value->out_time != '') {
																echo $value->out_time;
															} else {
																echo "--";
															}
														@endphp
													</td>

													<td>
														 @php
															if ($value->working_time != '00:00:00') {
																echo date('H:i', strtotime($value->working_time));
															} else {
																echo 'One Time Punch';
															}
														 @endphp
													</td>
													<td>
														@php
															if($value->ifLate == "Yes"){
																echo "<b style='color: red'>".$value->ifLate."</b>";
															}else{
																echo "No";
															}
														@endphp
													</td>
													<td>
														@php
															if (date('H:i', strtotime($value->totalLateTime)) != '00:00') {
																echo date('H:i', strtotime($value->totalLateTime));
															}else{
															   echo "--";
															}
														@endphp
													</td>
													<td>
														@php
															echo $value->location;
															
														@endphp
													</td>
													<td>
														<div class="mapouter"><div class="gmap_canvas"><iframe 
  width="300" 
  height="170" 
  frameborder="0" 
  scrolling="no" 
  marginheight="0" 
  marginwidth="0" 
  src="https://maps.google.com/maps?q=@php echo $value->latloc  @endphp,@php echo $value->lonloc  @endphp&hl=en&z=14&amp;output=embed"
 >
 </iframe></div>
													</td>
												</tr>
											@endforeach
										@endforeach
									@else
										<tr>
											<td colspan="9">@lang('common.no_data_available') !</td>
										</tr>
                                	@endif
                            </tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	
@endsection
<link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<script type="text/javascript">
$(document).ready(function () {

    function exportTableToCSV($table, filename) {

        var $rows = $table.find('tr:has(td)'),

            // Temporary delimiter characters unlikely to be typed by keyboard
            // This is to avoid accidentally splitting the actual contents
            tmpColDelim = String.fromCharCode(11), // vertical tab character
            tmpRowDelim = String.fromCharCode(0), // null character

            // actual delimiter characters for CSV format
            colDelim = '","',
            rowDelim = '"\r\n"',

            // Grab text from table into CSV formatted string
            csv = '"' + $rows.map(function (i, row) {
                var $row = $(row),
                    $cols = $row.find('td');

                return $cols.map(function (j, col) {
                    var $col = $(col),
                        text = $col.text();

                    return text.replace('"', '""'); // escape double quotes

                }).get().join(tmpColDelim);

            }).get().join(tmpRowDelim)
                .split(tmpRowDelim).join(rowDelim)
                .split(tmpColDelim).join(colDelim) + '"',

            // Data URI
            csvData = 'data:application/csv;charset=utf-8,' + encodeURIComponent(csv);

        $(this)
            .attr({
            'download': filename,
                'href': csvData,
                'target': '_blank'
        });
    }

    // This must be a hyperlink
    $(".export").on('click', function (event) {
        // CSV
        exportTableToCSV.apply(this, [$('.table-responsive>table'), 'export.csv']);
        
        // IF CSV, don't do event.preventDefault() or return false
        // We actually need this to be a typical hyperlink
    });
});
    </script>
