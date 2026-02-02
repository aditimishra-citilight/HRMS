@extends('admin.masterp')
@section('content')
@section('title','Home')
    <div id="loading" class="modal fade" tabindex="-1"data-bs-backdrop="static" 
            data-bs-keyboard="false" 
            tabindex="-1"
            aria-labelledby="aboutUsLabel" 
            aria-hidden="true">
        <div class="modal-dialog"> 
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Loading</h5>
                </div>
                <div class="modal-body">
                <div class="spinner-border"></div>

                <br>


                </div>
              
            </div>
        </div>
    </div>
    <div id="payment_complete" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Message</h2>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                <p id="payment-success"  class="success-message"></p>
                <p id="payment-error"  class="error-message"></p>
                <br>


        <a href="{{ URL::to('payment/dashboard') }}" class="btn btn-primary">OK</a>
                </div>
              
            </div>
        </div>
    </div>
    <div id="verify" class="modal fade" tabindex="-1" >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Verification</h2>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                <p id="verify-text" class="verify-text" ></p>
                <p id="error"  class="error-message"></p>
                <br>
<div class="form-group">
       
        <label for="email">Code:</label>
        <input type="text" id="Vemail" name="Vemail" class="form-control" required>
</div>

        <input type="submit"  id ="verify_email" class="btnclass" value="Verify">
                </div>
              
            </div>
        </div>
    </div>
  <div id="myModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Create Account</h2>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <p id="account-text" class="error-message"></p>
                <p id="account-verify" class="error-message">Email adderss already exist please <a id="verifywindow">click here</a> to verify </p>
                <div class="modal-body">
      <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" class="form-control" required>
</div>
<div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email_user" name="email_user" class="form-control" required>
</div>
<div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="reg_pass" name="reg_pass" class="form-control" required>
</div>

<div class="form-group">
        <label for="password">Company Name:</label>
        <input type="text" id="cmyname" name="cmyname" class="form-control" required>
</div>
        
        <input type="submit" value="Submit" id="reg" class="btnclass">
        <div class="modal-footer">
<a href="#" id="signlogin" class="btnclass">Login</a>
</div>
                </div>
              
            </div>
        </div>
    </div>
    <div id="LoginModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Login</h2>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                <p id="login-text" class="error-message"></p><br>
     
<div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="login_email" name="login_email" class="form-control" required>
</div>
<div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="login_pass" name="login_pass" class="form-control" required>
</div>


        
        <input type="submit" value="Login" id="login_btn" class="btnclass"> 
    
     <br>
        <div class="row">
        <div class="col">
<a href="#" id="btnfort" class="btnclass">Forgot Password</a>
</div>
          <div class="col" style="text-align:right"> 
<a href="#" id="btn" class="btnclass" > Create an account</a>
</div>
     
                </div>
              
            </div>
        </div>
    </div>
    <div class="row">
		<div class="col-sm-12">
			<div class="panel panel-info">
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
</div>
</div>
</div>
</div>
</div>
</div>
<div class="pricing-container">
		<div class="pricing-switcher">
			<p class="fieldset">
				<input type="radio" name="duration-1" value="monthly" id="monthly-1" checked>
				<label for="monthly-1">Monthly</label>
				<input type="radio" name="duration-1" value="yearly" id="yearly-1">
				<label for="yearly-1" class="yearly">Yearly</label>
				<span class="switch"></span>
			</p>
		</div>
		<ul class="pricing-list bounce-invert">
      @foreach($basic as $plan)
      <?php 
      $val=($plan->monthly*$plan->discount_monthly)/100;
      $value=$plan->monthly-$val;
      $valyearly=($plan->yearly*$plan->discount_yearly)/100;
      $value_yearly=$plan->yearly-$valyearly;
      ?>
    <li>
    <div class="ribbon"><span>Discount </span></div>
				<ul class="pricing-wrapper">
					<li data-type="monthly" class="is-visible">
				
						<header class="pricing-header">
							<h2>{{$plan->package_name}}</h2>
							<div class="price">
								<!-- <span class="currency">&#8377;</span> -->
								<span class="promo">&#8377;{{$plan->monthly}}</span>
								<span class="value">&#8377;{{ $value}}</span>
								<span class="duration">user</span>
								<span class="duration">mo</span>
                <input type="hidden" id="price_{{$plan->package_name}}_m"  value="{{$value}}"/>
                <input type="hidden" id="package_name_{{$plan->package_name}}_m" value="{{$plan->package_name}}_m"/>
                <input type="hidden" id="package_{{$plan->package_name}}_m" value="{{$plan->package_name}}"/>
                
                <input type="hidden" id="{{$plan->package_name}}_package_m" value="{{ $value}}"/>
							</div>
						</header>
						<div class="pricing-body">
						<ul class="list-group ">
						<li>    <div class="input-groups">
  <input type="button" value="-" class="button-minus" data-field="quantity">
  <input type="number" step="1" max="" value="1" name="quantity" id="quantity_{{$plan->package_name}}_m"  class="quantity-field">
  <input type="button" value="+" class="button-plus" data-field="quantity">
</div>
</li>
</li>		
<?php  
$module = explode(',',$plan->module_name);

?>
@foreach($module as $modulename)
{!!$modulename!!}

@endforeach
  
<!--   
            		<li><em class="green">&#10003;</em> Employee Management</li>
								<li><em class="green">&#10003;</em> Attendance Management</li>
								<li><em class="green">&#10003;</em> Miss punch Management</li>
								<li><em class="green">&#10003;</em> Outdoor Managemnent</li>
								<li><em class="green">&#10003;</em> Leave Managemnent</li>
								<li><em class="red">&#10005;</em> Payroll Managemnent</li>
								<li><em class="green">&#10003;</em> Notice Managemnent</li>
								<li><em class="red">&#10005;</em> Policy Managemnent</li>
								<li><em class="green">&#10003;</em> Reports</li> -->
								
							</ul>
						</div>
						<footer class="pricing-footer">
            @if($sub_id!="")
            <a class="select"  id="{{$plan->package_name}}_m" onclick="orderId_genreate('{{$plan->package_name}}_m','{{$plan->package_name}}','{{$plan->package_id}}')">Select</a>
            @else 
              <a class="select pricing"  >Sign Up/Login</a>
              @endif
						</footer>
					</li>
					<li data-type="yearly" class="is-hidden">
						<header class="pricing-header">
            <h2>{{$plan->package_name}}</h2>
							<div class="price">
								<!-- <span class="currency">&#8377;</span> -->
								<span class="promo">&#8377;{{$plan->yearly}}</span>
								<span class="value">&#8377;{{$value_yearly}}</span>
								<span class="duration">user</span>
								<span class="duration">yr</span>
                <input type="hidden" id="price_{{$plan->package_name}}_y" value="{{$value_yearly}}"/>
                <input type="hidden" id="package_name_{{$plan->package_name}}_y" value="{{$plan->package_name}}_y"/>
                <input type="hidden" id="package_{{$plan->package_name}}_y" value="{{$plan->package_name}}"/>
                <input type="hidden" id="{{$plan->package_name}}_package_y" value="{$value_yearly}}"/>
							</div>
						</header>
						<div class="pricing-body">
							<ul class="list-group ">
							<li>    <div class="input-groups">
  <input type="button" value="-" class="button-minus" data-field="quantity">
  <input type="number" step="1" max="" value="1" name="quantity" id="quantity_{{$plan->package_name}}_y" class="quantity-field">
  <input type="button" value="+" class="button-plus" data-field="quantity">
</div>
</li>	

<?php  
$module = explode(',',$plan->module_name);

?>
@foreach($module as $modulename)
{!!$modulename!!}

@endforeach
	<!-- <li><em class="green">&#10003;</em> Employee Management</li>
								<li><em class="green">&#10003;</em> Attendance Management</li>
								<li><em class="green">&#10003;</em> Miss punch Management</li>
								<li><em class="green">&#10003;</em> Outdoor Managemnent</li>
								<li><em class="green">&#10003;</em> Leave Managemnent</li>
								<li><em class="red">&#10005;</em> Payroll Managemnent</li>
								<li><em class="green">&#10003;</em> Notice Managemnent</li>
								<li><em class="red">&#10005;</em> Policy Managemnent</li>
								<li><em class="green">&#10003;</em> Reports</li> -->
							</ul>
						</div>
						<footer class="pricing-footer">
            @if($sub_id!="")
							<a class="select" id="{{$plan->package_name}}_y" onclick="orderId_genreate('{{$plan->package_name}}_y','{{$plan->package_name}}')">Select</a>
              @else 
              <a class="select pricing"  >Sign Up/Login</a>
              @endif
						</footer>
					</li>
				</ul>
			</li>
      @endforeach
		</ul>
	</div>
    </div>
    @endsection