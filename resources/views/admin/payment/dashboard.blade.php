@extends('admin.paymentmaster')
@section('content')
@section('title','Dashboard')
<style>
	.user-box{
	border:1px solid #e0e0e0;
	border-radius:10px;
	}
.form-group
{
	text-align:center
}
.usersadddelete{
	cursor:pointer;
}
</style>
<div id="addusermodal" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="width:300px">
                <div class="modal-header">
                    <h2 class="modal-title">Add User</h2>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
				<div class="form-group">
        			<label for="email">Add user:</label><br>
                <input type="number" step="1" max="" value="1" name="quantity" id="quantity"  class="quantity-field">
				<br>
				<br>
				<input type="button" value="Add User" id="add-user" class="btn btn-success"> 

				</div>
                </div>
				
			
            </div>
        </div>
    </div>
	<div id="deleteusermodal" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="width:300px">
                <div class="modal-header">
                    <h2 class="modal-title">Add User</h2>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
				<div class="form-group">
        			<label for="email">Delete user:</label><br>
                <input type="number" step="1" max="" value="1" name="quantity" id="quantity"  class="quantity-field">
				<br>
				<br>
				<input type="button" value="Delete User" id="delete-user" class="btn btn-success"> 

				</div>
                </div>
				
			
            </div>
        </div>
    </div>
<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
		   <ol class="breadcrumb">
				<li class="active breadcrumbColor"><a href="{{ url('superadmin/admindashboard') }}"><i class="fa fa-home"></i>Dashboard</a></li>
				<li>@yield('title')</li>
			</ol>
		</div>	
		<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
		@if(isset($allUsers->company_name))
	
		@else
		<a href="{{URL::to('payment/addcmy')}}"  class="btn btn-success pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"> <i class="fa fa-plus-circle" aria-hidden="true"></i> Add Company</a>
 	
		@endif	
	</div>	
		
	</div>
                
	<div class="row">
		<div class="col-sm-12">
			<div class="panel panel-info">
				<div class="panel-heading"><i class="mdi mdi-table fa-fw"></i> @yield('title')</div>
				<div class="panel-wrapper collapse in" aria-expanded="true">
					<div class="panel-body">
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
						<!-- <div class="alert alert-danger alert-dismissable">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
								<i class="glyphicon glyphicon-remove"></i>&nbsp;<strong>Test</strong>
							</div> -->
							<div class="row">
        <div class="col-lg-2 col-sm-6 col-xs-12">
            <div class="white-box analytics-info user-box" >
                <h3 class="box-title"> <i class="fa fa-user" aria-hidden="true"></i> Users</h3>
				
				<ul class="list-inline">
                    <li>
					<h1> @if(isset($allUsers->employee_limit))  {{ $allUsers->employee_limit }} @else {{ 0 }}  @endif </h1>
						<a id="adduser" class="usersadddelete">Add User<a><br>
						<a id="deleteuser" class="usersadddelete">Delete User<a>
                    </li>
					
                </ul>
				 
            </div>
        </div>
		<div class="col-lg-2 col-sm-6 col-xs-12">
            <div class="white-box analytics-info user-box" >
                <h3 class="box-title"> <i class="fa fa-credit-card" aria-hidden="true"></i> Billing</h3>
                <ul class="list-inline">
                    <li>
					<h1>&#8377; @if(isset($amount->amount)) {!! $amount->amount !!}  @else {{ 0 }} @endif</h1>
					<a href="{{route('payment.recurringhistroy')}}" class="usersadddelete">Manage Biiling<a><br>
					<a href="{{route('payment.transaction')}}"  class="usersadddelete">Transaction<a>
                    </li>
					
                </ul>
            </div>
        </div>

       
</div>
						<div class="table-responsive">
							<table id="" class="table table-bordered">
								<thead class="tr_header">
									<tr>
										<th>S/L</th>
										<th>Company Name</th>
										<th> Users</th>
										<th> License Status</th>
										<th>Action</th>

									</tr>
								</thead>
								<tbody>
								@if(isset($allUsers))
								<tr>
								
										<td>1</td>
										<td>{{ $allUsers->company_name }}</td>
										<td>{{ $licence->users }}</td>
										@if((date("d-m-Y H:i:s"))>date("d-m-Y H:i:s",strtotime($licence->date. ' + 30 days')))
										<td>Active</td>
										@else
										<td>Inactive</td>
										@endif
									
										<!-- <td>	<a href="{!! route('payment.editcmy',$allUsers->company_id) !!}"  class="btn btn-success btn-xs btnColor">
													<i class="fa fa-pencil-square-o" aria-hidden="true"></i></a></td> -->
													<td>	<a href="{!! route('payment.editcmy',$allUsers->company_id) !!}"  class="btn btn-success btn-xs btnColor">
													Cancel Subscription</a></td>
									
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

<script>
	$(document).ready(function(){
        $("#adduser").click(function(){
			<?php if(isset($allUsers))
			{
				if($allUsers->employee_limit==0)
				{?>
					window.location.href="{{URL::to('payment/price')}}";
				<?php
				}
			else {
				?>
				$("#addusermodal").modal('show');
			<?php
			}
				?>
			
  
			<?php
			} 
			else  {
			?>
			swal({
                title: "Error",
                text: "Please add company first",
                type: "error",
                showCancelButton: false,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "OK",
                closeOnConfirm: false
            },
            function (isConfirm) {
                if (isConfirm) {
					window.location.href="{{URL::to('payment/dashboard')}}";
				}
			}
		);
          <?php }
		  ?>
        });
		$("#deleteuser").click(function(){
			<?php if(isset($allUsers))
			{
				if($allUsers->employee_limit==0)
				{?>
					window.location.href="{{URL::to('payment/price')}}";
					<?php
					}
					else{
						?>
						$("#deleteusermodal").modal('show');
					<?php }
				?>
				
	  
	   <?php
			} 
			else  {
			?>
			swal({
                title: "Error",
                text: "Please add company first",
                type: "error",
                showCancelButton: false,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "OK",
                closeOnConfirm: false
            },
            function (isConfirm) {
                if (isConfirm) {
					window.location.href="{{URL::to('payment/dashboard')}}";
				}
			}
		);
          <?php }
		  ?>
   });
		$("#add-user").click(function(){
			$quantity=$("#quantity").val();
			var action = "{{ URL::to('payment/add_user') }}";
      $.ajax({
          type: "POST",
            url: action,
         //   dataType: 'json',
            data: {
                "_token": "{{ csrf_token() }}",
              "quantity": $quantity,
              
            
        
              
            },
            success: function(response) {
        // Handle the response
				if(response==1)
				{
					swal({
                title: "Success",
                text: "Users add successfully",
                type: "success",
                showCancelButton: false,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "OK",
                closeOnConfirm: false
            },
            function (isConfirm) {
                if (isConfirm) {
					window.location.href="{{URL::to('payment/dashboard')}}";
				}
			}
		);
		
					
								
									
									
				}
				else {
					swal({
                                        title: "Error!",
                                        text: "Oops may be some issue please try again",
                                        type: "error"
									});
									$("#addusermodal").modal('hide');
				}
      
     
        console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
    }
      });
   });
   $("#delete-user").click(function(){
			$quantity=$("#quantity").val();
			var action = "{{ URL::to('payment/delete_user') }}";
      $.ajax({
          type: "POST",
            url: action,
         //   dataType: 'json',
            data: {
                "_token": "{{ csrf_token() }}",
              "quantity": $quantity,
              
            
        
              
            },
            success: function(response) {
        // Handle the response
				if(response==1)
				{
					swal({
                title: "Success",
                text: "Users deleted successfully",
                type: "success",
                showCancelButton: false,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "OK",
                closeOnConfirm: false
            },
            function (isConfirm) {
                if (isConfirm) {
					window.location.href="{{URL::to('payment/dashboard')}}";
				}
			}
		);
		
					
								
									
									
				}
				else {
					swal({
                                        title: "Error!",
                                        text: "Oops may be some issue please try again",
                                        type: "error"
									});
									$("#deleteusermodal").modal('hide');
				}
      
     
        console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
    }
      });
   });
	});
	</script>
@endsection
