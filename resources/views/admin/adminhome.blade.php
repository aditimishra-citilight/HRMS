@extends('admin.master')
@section('content')
@section('title')
@lang('dashboard.dashboard')
@endsection
<style>
    .dash_image {

        width: 60px;
    }

    @if(count($attendanceData) > 3) 
    tbody {
        display: block;
        height: 300px;
        overflow: auto;
    }

    thead,
    tbody tr {
        display: table;
        width: 100%;
        table-layout: fixed;
    }

    thead {
        width: calc(100% - 1em)
    }
    @media screen and (max-width: 768px) {
        thead,
    tbody tr {
        display: table;
        width: 100%;
        table-layout: auto;
    }
    }
    td { padding: 5px;
    white-space: normal; }
    @endif 
    @if(count($leaveApplication) >=1) .leaveApplication {
        overflow-x: hidden;
        height: 210px;
    }

    @endif 
    @if(count($notice) >=1) .noticeBord {
        overflow-x: hidden;
        height: 210px;
    }
    @endif

    .loader {
  border: 16px solid #f3f3f3;
  border-radius: 50%;
  border-top: 16px solid #3498db;
  width: 60px;
  height: 60px;
  position: absolute; /*Can also be `fixed`*/
        left: 0;
        right: 0;
        top: 0;
        bottom: 0;
        margin: auto;
  -webkit-animation: spin 2s linear infinite; /* Safari */
  animation: spin 2s linear infinite;
}

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
.cursor
{
    cursor:pointer
}
#showtable
{
    display:none;
}
</style>

<div class="container-fluid">
    <div class="row bg-title">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <ol class="breadcrumb">
                <li class="active breadcrumbColor"><a href="#"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
            </ol>
        </div>
    </div>
  
    <div class="row">
        <div class="col-lg-3 col-sm-6 col-xs-12">
            <div class="white-box analytics-info">
                <h3 class="box-title"> @lang('dashboard.total_employee') </h3>
                <ul class="list-inline two-part">
                    <li>
                        <img class="dash_image" src="{{ asset('admin_assets/img/employee.png') }}">
                    </li>
                    <li class="text-right"><i class="ti-arrow-up text-success"></i> <span class="counter text-success">{{$totalEmployee}}</span></li>
                </ul>
            </div>
        </div>

       <!-- <div class="col-lg-3 col-sm-6 col-xs-12">
            <div class="white-box analytics-info">
                <h3 class="box-title">@lang('dashboard.total_department')</h3>
                <ul class="list-inline two-part">
                    <li>
                        <img class="dash_image" src="{{ asset('admin_assets/img/department.png') }}">
                    </li>
                    <li class="text-right"><i class="ti-arrow-up text-purple"></i> <span class="counter text-purple">{{$totalDepartment}}</span></li>
                </ul>
            </div>
        </div>-->

        <div class="col-lg-3 col-sm-6 col-xs-12">
            <div class="white-box analytics-info cursor" id="presentclick" >
                <h3 class="box-title">@lang('dashboard.total_present')</h3>
                <ul class="list-inline two-part">
                    <li>
                        <img class="dash_image" src="{{ asset('admin_assets/img/present.png') }}">
                    </li>
                    <li class="text-right"><i class="ti-arrow-up text-info"></i> <span class="counter text-info">{{$totalAttendance}}</span></li>
                </ul>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-xs-12">
            <div class="white-box analytics-info">
                <h3 class="box-title">@lang('dashboard.total_leave')</h3>
                <ul class="list-inline two-part">
                    <li>
                        <img class="dash_image" src="{{ asset('admin_assets/img/approveleave.png') }}">
                    </li>
                    <li class="text-right"><i class="ti-arrow-up text-info"></i> <span class="counter text-info">{{$totalLeave}}</span></li>
                </ul>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-xs-12">
            <div class="white-box analytics-info cursor" id="absentclick">
                <h3 class="box-title">@lang('dashboard.total_absent')</h3>
                <ul class="list-inline two-part">
                    <li >
                        <img class="dash_image" src="{{ asset('admin_assets/img/absent.png') }}">
                    </li>
                    <li class="text-right"><i class="ti-arrow-down text-danger"></i> <span class="counter text-danger" id="absent">{{$totalAbsent}}</span></li>
                </ul>
            </div>
        </div>
    </div>
  
    <div class="row">
        <div class="col-md-12 col-lg-12 col-sm-12">
            <div class="panel">
                <div class="panel-heading" id="absattend"> @lang('dashboard.today_attendance') </div>
                <div class="table-responsive">
                    <table class="table table-hover manage-u-table" id="attenddata">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>@lang('dashboard.photo')</th>
                                <th>@lang('common.name')</th>
                                <th>@lang('dashboard.in_time')</th>
                                <th>@lang('dashboard.out_time')</th>
                                <th>@lang('dashboard.late')</th>
                            </tr>
                        </thead>
                        <tbody id="absentpeople">
                        
                            @if(count($attendanceData) > 0)
                            {{$dailyAttendanceSl =null }}
                            @foreach($attendanceData as $dailyAttendance)
                            <tr>
                                <td class="text-center">{{ ++$dailyAttendanceSl }}</td>
                                <td>
                                    @if($dailyAttendance->photo != '')
                                    <img style=" width: 70px; " src="{!! asset('uploads/employeePhoto/'.$dailyAttendance->photo) !!}" alt="user-img" class="img-circle">
                                    @else
                                    <img style=" width: 70px; " src="{!! asset('admin_assets/img/default.png') !!}" alt="user-img" class="img-circle">
                                    @endif
                                </td>
                                <td>{!!$dailyAttendance->fullName!!}
                                    <br /><span class="text-muted">{{$dailyAttendance->department_name}}</span>
                                </td>
                                <td>{{$dailyAttendance->in_time}} </td>
                                <td>
                                    <?php
                                    if ($dailyAttendance->out_time != '') {
                                        echo $dailyAttendance->out_time;
                                    } else {
                                        echo "--";
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    if (date('H:i', strtotime($dailyAttendance->totalLateTime)) != '00:00') {
                                        echo "<b style='color: red;'>" . date('H:i', strtotime($dailyAttendance->totalLateTime)) . "</b>";
                                    } else {
                                        echo "<b style='color: green'><i class='cr-icon glyphicon glyphicon-ok'></i></b>";
                                    }
                                    ?>

                                </td>

                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="8">@lang('common.no_data_available')</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
    
        <div class="col-lg-4 col-sm-6 col-xs-12">
            <div class="white-box analytics-info">
                <div class="loader"></div>
                <canvas id="myChart" height="200px"></canvas>
            </div>
        </div>
   
          
            <div class="col-lg-4 col-sm-6 col-xs-12">
                 <div class="white-box analytics-info">
                    <div class="loader"></div>
                 <canvas id="mispunch" height="200px"></canvas>
                </div>
            </div>
   
            <div class="col-lg-4 col-sm-6 col-xs-12">
                 <div class="white-box analytics-info">
                    <div class="loader"></div>
                 <canvas id="leave" height="200px"></canvas>
                </div>
            </div>
   
        
            </div>
    <div class="row">
        @if(count($leaveApplication) > 0)
        <div class="col-md-6 col-lg-6 col-sm-12">
            <div class="white-box">
                <h3 class="box-title">@lang('dashboard.recent_leave_application')</h3>
                <hr>
                <div class="leaveApplication">
                    @foreach($leaveApplication as $leaveApplication)
                    <div class="comment-center p-t-10 {{$leaveApplication->leave_application_id}}">
                        <div class="comment-body">
                            @if($leaveApplication->employee->photo !='')
                            <div class="user-img"> <img src="{!! asset('uploads/employeePhoto/'.$leaveApplication->employee->photo) !!}" alt="user" class="img-circle"></div>
                            @else
                            <div class="user-img"> <img src="{!! asset('admin_assets/img/default.png') !!}" alt="user" class="img-circle"></div>
                            @endif
                            <div class="mail-contnet">
                                @php
                                $d=strtotime($leaveApplication->created_at);
                                @endphp
                                <h5>{{$leaveApplication->employee->first_name}} {{$leaveApplication->employee->last_name}}</h5><span class="time">{{date(" d M Y h:i: a", $d)}}</span> <span class="label label-rouded label-info">PENDING</span>
                                <br /><span class="mail-desc" style="max-height: none">
                                    @lang('leave.leave_type') : {{$leaveApplication->leaveType->leave_type_name}}<br>
                                    @lang('leave.request_duration') : {{dateConvertDBtoForm($leaveApplication->application_from_date)}} To {{dateConvertDBtoForm($leaveApplication->application_to_date)}}<br>
                                    @lang('leave.number_of_day') : {{$leaveApplication->number_of_day}} <br>
                                    @lang('leave.purpose') : {{$leaveApplication->purpose}}
                                </span>
<a href="{{ url('requestedApplication/'.$leaveApplication->leave_application_id.'/viewDetails') }}" class=" btn btn-rounded btn-success btn-outline m-r-5">Take Action</a>
                                        <!--<a href="javacript:void(0)" data-status=2 data-leave_application_id="{{$leaveApplication->leave_application_id}}" class="btn remarksForLeave btn btn-rounded btn-success btn-outline m-r-5"><i class="ti-check text-success m-r-5"></i>@lang('common.approve')</a>
                                        <a href="javacript:void(0)"  data-status=3 data-leave_application_id="{{$leaveApplication->leave_application_id}}" class="btn-rounded remarksForLeave btn btn-danger btn-outline"><i class="ti-close text-danger m-r-5"></i> @lang('common.reject')</a>--></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

@if(count($holiday) > 0)
        <div class="col-md-6 col-lg-6 col-sm-12">
            <div class="white-box">
                <h3 class="box-title">Holiday this Week</h3>
                <hr>
                <div class="leaveApplication">
                    @foreach($holiday as $days)
                    <div class="comment-center p-t-10">
                        <div class="comment-body">
                         
                            <div class="mail-contnet">

                                @php
                                $holidaydate = $days->from_date;
                          
                                @endphp

                                <h5>{{ $days->comment }}</h5><span class="time">{{ date_format(date_create($holidaydate),"D dS F Y") }}</span>
                                <br />

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
      
    </div>
    <!-- up comming birthday  -->
    <div class="row">
        @if(count($upcoming_birtday) > 0)
        <div class="col-md-6 col-lg-6 col-sm-12">
            <div class="white-box">
                <h3 class="box-title">@lang('dashboard.upcoming_birthday')</h3>
                <hr>
                <div class="leaveApplication">
                    @foreach($upcoming_birtday as $employee_birthdate)
                    <div class="comment-center p-t-10">
                        <div class="comment-body">
                            @if($employee_birthdate->photo !='')
                            <div class="user-img"> <img src="{!! asset('uploads/employeePhoto/'.$employee_birthdate->photo) !!}" alt="user" class="img-circle"></div>
                            @else
                            <div class="user-img"> <img src="{!! asset('admin_assets/img/default.png') !!}" alt="user" class="img-circle"></div>
                            @endif
                            <div class="mail-contnet">

                                @php
                                // ORIGINAL: $date_of_birth = $employee_birthdate->date_of_birth;
                                // FIX: Added ?? '' to prevent error if date_of_birth is null
                                $date_of_birth = $employee_birthdate->date_of_birth ?? '';
                                // ORIGINAL: $separate_date = explode('-',$date_of_birth);
                                // FIX: Added empty check to prevent explode() on empty string, returns empty array if date is empty
                                $separate_date = !empty($date_of_birth) ? explode('-',$date_of_birth) : [];

                                // ORIGINAL: $date_current_year = date('Y').'-'.$separate_date[1].'-'.$separate_date[2];
                                // FIX: Added isset() checks for array indices [1] and [2] to prevent "Undefined array key" error in PHP 8.2
                                // Falls back to current date if array is empty or missing indices
                                $date_current_year = !empty($separate_date) && isset($separate_date[1]) && isset($separate_date[2]) ? date('Y').'-'.$separate_date[1].'-'.$separate_date[2] : date('Y-m-d');

                                $create_date = date_create($date_current_year);
                                @endphp

                                <h5>{{ $employee_birthdate->first_name }} {{$employee_birthdate->last_name}}</h5><span class="time">{{ date_format(date_create($employee_birthdate->date_of_birth),"D dS F Y") }}</span>
                                <br />

                                <span class="mail-desc">
                                    @if($date_current_year == date('Y-m-d'))
                                    <b>Today is
                                        @if($employee_birthdate->gender == 'Male')
                                        His @else
                                        Her
                                        @endif
                                        Birtday Wish
                                        @if($employee_birthdate->gender == 'Male')
                                        Him
                                        @else Her
                                        @endif</b>

                                    @else

                                    Wish
                                    @if($employee_birthdate->gender == 'Male')
                                    Him @else
                                    Her
                                    @endif
                                    on {{ date_format($create_date,"D dS F Y") }}



                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
		   @if(count($notice) > 0)
        <div class="col-md-6 col-lg-6 col-sm-12">
            <div class="white-box">
                <h3 class="box-title">@lang('dashboard.notice_board')</h3>
                <hr>
                <div class="noticeBord">
                    @foreach($notice as $row)
                    @php
                    $noticeDate=strtotime($row->publish_date);
                    @endphp
                    <div class="comment-center p-t-10">
                        <div class="comment-body">

                            <div class="user-img"><i style="font-size: 31px" class="fa fa-paper-plane text-info"></i></div>



                            <div class="mail-contnet">
                                <h5 class="text-danger">{{ substr($row->title,0,70)}}..</h5><span class="time">Published Date: {{date(" d M Y ", $noticeDate)}}</span>
                                <br /><span class="mail-desc">
                                    @lang('notice.description'): {!! substr($row->description,0,80)!!}..
                                </span>
                               <!-- <a href="{{url('notice/'.$row->notice_id)}}" class="btn m-r-5 btn-rounded btn-outline btn-info">@lang('common.read_more')</a>-->
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection


@section('page_scripts')
<link href="{!! asset('admin_assets/plugins/bower_components/news-Ticker-Plugin/css/site.css') !!}" rel="stylesheet" type="text/css" />
<script src="{!! asset('admin_assets/plugins/bower_components/news-Ticker-Plugin/scripts/jquery.bootstrap.newsbox.min.js') !!}"></script>

<script type="text/javascript">
    (function() {

        $(".demo1").bootstrapNews({
            newsPerPage: 2,
            autoplay: true,
            pauseOnHover: true,
            direction: 'up',
            newsTickerInterval: 4000,
            onToDo: function() {
                //console.log(this);
            }
        });

    })();

    $(document).on('click', '.remarksForLeave', function() {

        var actionTo = "{{ URL::to('approveOrRejectLeaveApplication') }}";
        var leave_application_id = $(this).attr('data-leave_application_id');
        var status = $(this).attr('data-status');

        if (status == 2) {
            var statusText = "Are you want to approve leave application?";
            var btnColor = "#2cabe3";
        } else {
            var statusText = "Are you want to reject leave application?";
            var btnColor = "red";
        }

        swal({
                title: "",
                text: statusText,
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: btnColor,
                confirmButtonText: "Yes",
                closeOnConfirm: false
            },
            function(isConfirm) {
                var token = '{{ csrf_token() }}';
                if (isConfirm) {
                    $.ajax({
                        type: 'POST',
                        url: actionTo,
                        data: {
                            leave_application_id: leave_application_id,
                            status: status,
                            _token: token
                        },
                        success: function(data) {
                            if (data == 'approve') {
                                swal({
                                        title: "Approved!",
                                        text: "Leave application approved.",
                                        type: "success"
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {
                                            $('.' + leave_application_id).fadeOut();
                                        }
                                    });

                            } else {
                                swal({
                                        title: "Rejected!",
                                        text: "Leave application rejected.",
                                        type: "success"
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {
                                            $('.' + leave_application_id).fadeOut();
                                        }
                                    });
                            }
                        }

                    });
                } else {
                    swal("Cancelled", "Your data is safe .", "error");
                }
            });
        return false;

    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
<script type="text/javascript">
let today = new Date();

const date = new Date();

let dd = today.getDate();
let mm = today.getMonth() + 1;
 
let yyyy = today.getFullYear();
 
if (dd < 10) {
    dd = '0' + dd;
}
if (mm < 10) {
    mm = '0' + mm;
}
today = dd + '/' + mm
$(document).ready(function() {
    
    $.ajax({
        type: "GET",
        url: "{{ URL::to('chart') }}",
        success: function (response) {
           console.log(response)
           
            var labelspresent = response.data.present.map(function (e) {
                return e.date
            })

            var datapresent = response.data.present.map(function (e) {
                return e.present
            })
            var labelsabsent = response.data.absent.map(function (e) {
                return e.date
            })
            var dataleave = response.data.leaveData.map(function (e) {
                return e.leave
            })
            var datapabsent = response.data.absent.map(function (e) {
                if(today==e.date)
                {
                  
                //    $("#absent").html(e.absent)
                }
                return e.absent
            })
            var attendance = document.getElementById("myChart");
            const ctx = attendance.getContext("2d");
            var mispunchs = document.getElementById("mispunch");
            const ctxmiss = mispunchs.getContext("2d");
            var leavech = document.getElementById("leave");
            const ctxleave = leavech.getContext("2d");

           // var ctx = $('#myChart');
            var absent;

            var background_1 = ctx.createLinearGradient(0, 0, 170, 600);
background_1.addColorStop(0, 'Brown');
background_1.addColorStop(1, 'Crimson');

var background_2 = ctx.createLinearGradient(0, 0, 170, 600);
background_2.addColorStop(0, 'DarkGreen');
background_2.addColorStop(1, 'green');
var background_3 = ctx.createLinearGradient(0, 0, 170, 600);
background_3.addColorStop(0, 'orange');
background_3.addColorStop(1, 'darkorange');

// miss punch data
var background_m = ctxmiss.createLinearGradient(0, 0, 170, 600);
background_m.addColorStop(0, 'blue');
background_m.addColorStop(1, 'skyblue');

// Leave data
var background_l = ctxmiss.createLinearGradient(0, 0, 170, 600);
background_l.addColorStop(0, 'green');
background_l.addColorStop(1, 'lightgreen');

var data = {
        labels : response.data.present.map(function (e) {
          d1 = new Date(e.newdate);
              if (isWeekend(d1)==true) {
                return "(Weekly Off) "+ e.date
            }
            else {
                return e.date
            }
                
            }),
        datasets : [
          {
            label : "Present",
            data : response.data.present.map(function (e) {
                
                return e.present
            }),
            backgroundColor : background_2,
            borderColor : "lightblue",
            fill : false,
            lineTension : 0,
            pointRadius : 5
          },
          {
            label : "Absent",
            data : response.data.absent.map(function (e) {
                 /* leave=response.data.leaveData.map(function (ex){
                    console.log(ex.leave);
                  
                if(ex.leave!=0 )
                {
                    
                absent=e.absent-ex.leave
                }
                else {
                    absent=e.absent
                }
                
                }); */
                return e.absent
            }),
            backgroundColor : background_3,
            borderColor : "Yellow",
            fill : false,
            lineTension : 0,
            pointRadius : 5
          },
          {
            label : "Late",
            data : response.data.late.map(function (e) {
                return e.late
            }),
            backgroundColor : background_1,
            borderColor : "lightred",
            fill : false,
            lineTension : 0,
            pointRadius : 5
          }
        ]
      };
      var missdata = {
        labels : response.data.misspunch.map(function (e) {
         // d1 = new Date(e.newdate);
           
                return e.date
            
                
            }),
      datasets : [
          {
            label : "Miss Punch",
            data : response.data.misspunch.map(function (e) {
                
                return e.misspunch
            }),
            backgroundColor : background_m,
            borderColor : "lightblue",
            fill : false,
            lineTension : 0,
            pointRadius : 5
          },
         
      ]
    };
    var leaveddata = {
        labels : response.data.leaveData.map(function (e) {
         // d1 = new Date(e.newdate);
           
                return e.date
            
                
            }),
      datasets : [
          {
            label : "Leave",
            data : response.data.leaveData.map(function (e) {
                
                return e.leave
            }),
            backgroundColor : background_l,
            borderColor : "lightblue",
            fill : false,
            lineTension : 0,
            pointRadius : 5
          },
         
      ]
    };
      const zoomOptions = {
  pan: {
    enabled: true,
    modifierKey: 'ctrl',
  },
  zoom: {
    drag: {
      enabled: true
    },
    mode: 'xy',
  },
};

      var options = {
        title : {
          display : true,
          position : "top",
          text : "Bar Graph",
          fontSize : 18,
          fontColor : "#111"
        },
        legend : {
          display : true,
          position : "bottom"
        }
      };
      var optionsmiss = {
        title : {
          display : true,
          position : "top",
          text : "Bar Graph",
          fontSize : 18,
          fontColor : "#111"
        },
        legend : {
          display : true,
          position : "Top"
        }
      };
      var chart = new Chart( ctx, {
        type : "bar",
        data : data,
        options: {
    responsive: true,
    scales: {
      x: {
        display: true,
        title: {
          display: true,
          text: 'Attendance Data',
          color: '#911',
          position: 'top',
          font: {
            family: 'Arial',
            size: 20,
            weight: 'bold',
            lineHeight: 1.2,
          },
          padding: {top: 20, left: 0, right: 0, bottom: 0}
        }
      },
    }
}

//miss punch chart
      } );
      var chart = new Chart( ctxmiss, {
        type : "bar",
        data : missdata,
        options: {
    responsive: true,
    scales: {
      x: {
        display: true,
        title: {
          display: true,
          text: 'Miss Punch Data',
          color: '#911',
          font: {
            family: 'Arial',
            size: 20,
            weight: 'bold',
            lineHeight: 1.2,
          },
          padding: {top: 20, left: 0, right: 0, bottom: 0}
        }
      },
      y:{
        min: 0,
        ticks: {
                stepSize: 1
            }
      }
    }
}
      } );

//leave chart
      var chart = new Chart( ctxleave, {
        type : "bar",
        data : leaveddata,
        options: {
    responsive: true,
    scales: {
      x: {
        display: true,
        title: {
          display: true,
          text: 'Leave Data',
          color: '#911',
          font: {
            family: 'Arial',
            size: 20,
            weight: 'bold',
            lineHeight: 1.2,
          },
          padding: {top: 20, left: 0, right: 0, bottom: 0}
        }
      },
      y:{
        min: 0,
        ticks: {
                stepSize: 1
            }
      }
    }
}
      } );
      

            /*var ctx1 = $('#myChart');
            /* var config1 = {
                type: 'bar',
                data: {
                    labels: labelspresent,
                    datasets: [{
                        label: 'Present',
                        data: attendanceData,
                        backgroundColor: 'rgba(35, 161, 121, 1)',

                    }]
                }
            };
            var chart = new Chart(ctx1, config1);
            var ctx2 = $('#Absent');
            var config2 = {
                type: 'bar',
                data: {
                    labels: labelsabsent,
                    datasets: [{
                        label: 'Absent',
                        data: datapabsent,
                        backgroundColor: 'rgba(244, 52, 33, 1);',

                    }]
                }
            };
            var chart = new Chart(ctx2, config2); */
            $(".loader").hide();
        },
        error: function(xhr) {
            console.log(xhr.responseJSON);
        }
    });
    $("#absentclick").click(function() {
    $.ajax({
        type: "GET",
        url: "{{ URL::to('absentdata') }}",
        dataType: 'json',
        success: function (response) {
            var i=0;
            
           var table = $('#attenddata tbody');
           $('#absattend').html("Today Absent")
         table.empty();
    
           var image;
       
            $.each(response, function(index, item) {
                
                while(i<=item.length)
                {
                if(item[i]?.photo==null)
                {
                    image="{{ asset('admin_assets/img/default.png') }}";
                    img= "<img style=' width: 70px; ' src='"+image+"' alt='user-img' class='img-circle'>"
                }
                else {
                    image="{{ url('uploads/employeePhoto') }}/"+item[i].photo
                    img= "<img style=' width: 70px; ' src='"+image+"' alt='user-img' class='img-circle'>"
                   
                }
              console.log(item[i].photo);
                var row = $('<tr>');
                row.append($('<td class="text-center">').text(i+1));
                row.append($('<td>').html(img));
                row.append($('<td>').html(item[i].fullName+"<br /><span class='text-muted'>"+item[i].department_name+"</span>"));
                row.append($('<td>').text('-'));
                row.append($('<td>').text('-'));
                row.append($('<td>').text('-'));
                table.append(row);
                i++;  
            } 
            });
        },
        error: function(error) {
            console.error('Error fetching JSON data:', error);
        }
        
    })
    });
    $("#presentclick").click(function() {
    $.ajax({
        type: "GET",
        url: "{{ URL::to('presentdata') }}",
        dataType: 'json',
        success: function (response) {
            var i=0;
           var table = $('#attenddata tbody');
           $('#absattend').html("Today Present")
         table.empty();
           var image;
            $.each(response, function(index, item) {
                while(i<=item.length)
                {
                if(item[i].photo==null)
                {
                    image="{{ asset('admin_assets/img/default.png') }}";
                    img= "<img style=' width: 70px; ' src='"+image+"' alt='user-img' class='img-circle'>"
                }
                else {
                    image="{{ url('uploads/employeePhoto') }}/"+item[i].photo
                    img= "<img style=' width: 70px; ' src='"+image+"' alt='user-img' class='img-circle'>"
                   
                }
                if (changeTimeFormat(item[i].totalLateTime)!= '00:00') {
                                        totallate ="<b style='color: red;'>"+changeTimeFormat(item[i].totalLateTime)+"</b>";
                                    } else {
                                        totallate ="<b style='color: green'><i class='cr-icon glyphicon glyphicon-ok'></i></b>";
                                    }
              console.log(item[i].fullName);
                var row = $('<tr>');
                row.append($('<td class="text-center">').text(i+1));
                row.append($('<td>').html(img));
                row.append($('<td>').html(item[i].fullName+"<br /><span class='text-muted'>"+item[i].department_name+"</span>"));
                row.append($('<td>').text(item[i].in_time));
                row.append($('<td>').text(item[i].out_time));
                row.append($('<td>').html(totallate));
                table.append(row);
                i++;  
            } 
            });
        },
        error: function(error) {
            console.error('Error fetching JSON data:', error);
        }
        
    })
    });
  });
  function isWeekend(date = new Date()) {
  return date.getDay() === 6 ;
}
function absentdata()
{
    
}
function changeTimeFormat(originalTime) {
            var timeParts = originalTime.split(':');
            var hours = timeParts[0];
            var minutes = timeParts[1];
            return hours + ':' + minutes;
        }
</script>
@endsection