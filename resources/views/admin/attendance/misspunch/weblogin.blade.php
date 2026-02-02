@extends('admin.master')
@section('content')
@section('title','Employee Miss Punch Application Details')
	<div class="container-fluid">
		<div class="row bg-title">
			<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
				<ol class="breadcrumb">
					<li class="active breadcrumbColor"><a href="#"><i class="fa fa-home"></i> Dashboard</a></li>
					<li>@yield('title')</li>
				  
				</ol>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
                <?php
                
                ?>
				<div class="panel panel-info">
					<div class="panel-heading"><i class="mdi mdi-clipboard-text fa-fw"></i>Application Details</div>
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
								<strong>{{ session()->get('error') }}</strong>
							</div>
						@endif
							<div class="row">
                             <div class="col-md-12">
                                 <h3 class="box-title">Employee Web Login  Details</h3>
                                 <hr>
                                
                               
                                 <div class="form-group">
                                 <div class="row">
                                 <div class="col-sm-4">		
                                     <label for="inputEmail3" >Employee Name :</label>
                                        </div>
                                     <p class="col-md-6 col-sm-6" style=" text-transform: capitalize;"><b>
                                         @if(isset($getEmployeeInfo->first_name)){{$getEmployeeInfo->first_name}}@endif
                                         @if(isset($getEmployeeInfo->last_name)){{$getEmployeeInfo->last_name}}@endif
                                    </b></p>
                                 </div>
                                 </div>
                                <hr>
                                 {{ Form::open(array('route' => 'misspunch.store','enctype'=>'multipart/form-data','id'=>'Applymisspunch')) }}

                               
                                 <div class="form-group">
                            
                                 {!! Form::hidden('employee_id',(isset($getEmployeeInfo)) ? $getEmployeeInfo->employee_id:'',$attributes = array('class'=>'employee_id')) !!}
                                 {!! Form::hidden('work_shift_id',(isset($getEmployeeInfo)) ? $getEmployeeInfo->work_shift_id:'',$attributes = array('id'=>'work_shift_id')) !!}
                                 {!! Form::hidden('finger_id',(isset($getEmployeeInfo)) ? $getEmployeeInfo->finger_id:'',$attributes = array('class'=>'finger_id')) !!}
                              
                             
                                 </div>
                                 <div class="form-group">
                                  
                                    <div class="row">
                                   
															
                                    <div class="col-sm-4">					
                                     <label for="inputEmail3">Today Date :</label>  
                                        </div>
                                    <div class="col-sm-4">	
                                    <input class="form-control col-sm-4" type="text" placeholder="Today Date" id="today"  required  readonly  >
                                    </div>
															</div>
													
                                 </div>
                                 <div class="form-group">
                                 <div class="row">
                                   
															
                                   <div class="col-sm-4">					
                                    <label for="inputEmail3">Clock In Date :</label>  
                                    </div>
                                   <div class="col-sm-4">	
                                   <input class="form-control col-sm-4" type="text"  required  readonly   id="currenttime">
                                   </div>
                                   <div class="col-sm-4">	
                                   <button type="button" name="clockin" id="clockin" class="btn btn-info btn_style" >Clock In</button>
                                   </div>
                                 </div>
                                    
                            
                                                     
                                 </div>
                                 <div class="form-group">
                                 <div class="row">
                                   
															
                                   <div class="col-sm-4">					
                                    <label for="inputEmail3">Clock Out Date :</label>  
                                    </div>
                                   <div class="col-sm-4">	
                                   <input class="form-control col-sm-4" type="text"  required  readonly   id="currenttimeout">
                                   </div>
                                   <div class="col-sm-4">	
                                   <button type="submit" name="status" id="status" class="btn btn-info btn_style" >Clock Out</button>
                                   </div>
                                 </div>
                                    
                            
                                                     
                                 </div>
                                 <div class="form-group">
                                 <div class="row">
                                   
                                 <div class="col-sm-4">					
                                    <label for="inputEmail3">Location  :</label>  
                                    </div>			
                                   	
                                   <div class="col-sm-2">	
                                 <input class="form-control col-sm-2" type="text" id="lat"  required  readonly  >
                                    </div>
                                    <div class="col-sm-2">	
                                   <input class="form-control col-sm-2" type="text"  id="long"  required  readonly  >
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
		</div>
	</div>
@endsection
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script>
    var date=new Date(); 
 var firstDay=new Date(date.getFullYear(), date.getMonth(), 1); 
 $(document).on("focus", "#miss_punch_date", function () {
                $(this).datepicker({
                    format: 'dd/mm/yyyy',
                    todayHighlight: true,
                    showOtherMonths: false,
                    selectOtherMonths: false,
                    startDate:firstDay,    
                    clearBtn: true,
                    endDate: new Date(),
                }).on('changeDate', function (e) {
                    $(this).datepicker('hide');
                });
                $("#status").submit(function (e) {

//stop submitting the form to see the disabled button effect
e.preventDefault();
alert("sss");
//disable the submit button
$("#status").attr("disabled", true);


return true;

});
            });

            $(document).ready(function() {
        function updateTime() {
            const now = new Date();
            const time = now.toLocaleTimeString();
            $("#currenttime").val(time);
            $("#currenttimeout").val(time);
            
        }

        // Update the time once at the start
        updateTime();

        // Update the time every second
        setInterval(updateTime, 1000);
        function showDate() {
            const now = new Date();
            const date = now.toLocaleDateString();  // Format the date as per local settings
            $("#today").val(date);
        }

        // Show the current date on page load
        showDate();

        function showPosition(position) {
        const latitude = position.coords.latitude;
        const longitude = position.coords.longitude;
        $("#lat").val(latitude);
        $("#long").val(longitude);
     
    }

    function showError(error) {
        switch(error.code) {
            case error.PERMISSION_DENIED:
                document.getElementById("location").innerHTML = "User denied the request for Geolocation.";
                break;
            case error.POSITION_UNAVAILABLE:
                document.getElementById("location").innerHTML = "Location information is unavailable.";
                break;
            case error.TIMEOUT:
                document.getElementById("location").innerHTML = "The request to get user location timed out.";
                break;
            case error.UNKNOWN_ERROR:
                document.getElementById("location").innerHTML = "An unknown error occurred.";
                break;
        }
    }
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            document.getElementById("location").innerHTML = "Geolocation is not supported by this browser.";
        }
    }
    getLocation();

    $("#clockin").click(function() {

    var workshift=$("#work_shift_id").val()
    var lat=$("#lat").val();
    var long=$("#long").val();
    const data = "work_shift_id="+workshift+"&lat="+lat+"&long"+long;
    $.ajax({
                url: "/api/workshift",  // Replace with your server URL
                type: "POST",
                data: data,
                success: function(response) {
                    alert(response)
                //    $("#response").text("Response from server: " + response);
                },
                error: function(xhr, status, error) {
                   // $("#response").text("Error: " + error);
                }
            });
        });
    });
</script>


