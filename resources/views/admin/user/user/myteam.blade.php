@extends('admin.master')
@section('content')
@section('title')

@lang('employee.myteam')

@endsection
<style>
	.panel-custom {
		background-color: #F1F1F1;
		box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
		padding: 10px 15px;
	}
	.item{
		padding: 13px 21px;
	}
    .tab {
  overflow: hidden;
  border: 1px solid #ccc;
  background-color: #f1f1f1;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #ccc;
}

/* Style the tab content */
.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-top: none;
}
</style>
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
		   <ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('dashboard') }}"><i class="fa fa-home"></i> @lang('dashboard.dashboard')</a></li>
				<li>My Team</li>
			</ol>
		</div>	

	</div>
                
	<div class="row">
		<div class="col-sm-12">
			<div class="panel panel-info"><div class="panel-heading"><i class="mdi mdi-table fa-fw"></i> 
@lang('employee.myteam')</div>
<!-- <div class="tab">
  <button class="tablinks" onclick="openCity(event, 'teamname')">MyTeam</button>
  <button class="tablinks" onclick="openCity(event, 'Paris')">My Team report</button>
</div> -->
				<div class="panel-wrapper collapse in" aria-expanded="true">
					<div class="panel-body">
						<div class="panel-body">
							<div class="">
							
							



								<!----------------------
                                'ACADEMIC QUALIFICATION:
                                ------------------------>
								<div class="education_qualification" id="teamname">
									<section class="content">
										<div class="row">
											<div class="col-xs-12">
												<div class="panel-custom">
													<h3 class="panel-title"><i class="fa fa-users"></i>  @lang('employee.teaminfo')</h3>
												</div>
												<div class="box">
													<div class="box-body">
														<table id="example1" class="table table-bordered table-hover">
															<thead class="education_lable">
															<tr>
																<th>@lang('employee.name')</th>
                                                                <th>@lang('employee.designation')</th>
															
															</tr>
															</thead>
															<tbody class="education_lable">
																@if(count($employeeInfo) > 0)
																	@foreach($employeeInfo as $info)
																	<tr>
																		<td>{{$info->first_name}} {{$info->last_name}}</td>
																		<td>{{$info->designation->designation_name}}</td>
																	
																	</tr>
																	@endforeach
																	@else
																	
																@endif
															</tbody>
														</table>
													</div>
												</div>
											</div>
										</div>
									</section>
									<br>
								</div>

					

							</div>
						</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
<script>
function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}
</script>