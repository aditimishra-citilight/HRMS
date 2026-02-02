@extends('admin.paymentmaster')
@section('content')
@section('title','Recurring Invoice')
<style>
	.stamp {
  transform: rotate(12deg);
	color: #555;
	font-size: 2rem;
	font-weight: 700;
	border: 0.25rem solid #555;
	display: inline-block;
	padding: 0.25rem 1rem;
	text-transform: uppercase;
	border-radius: 1rem;
	font-family: 'Courier';
	-webkit-mask-image: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/8399/grunge.png');
  -webkit-mask-size: 944px 604px;
  mix-blend-mode: multiply;
}
.is-approved {
	color: #0A9928;
	border: 0.5rem solid #0A9928;
	-webkit-mask-position: 13rem 6rem;
	transform: rotate(-10deg);
  border-radius: 0;
} 
.error-message{
    background-color: red;
    color: #fff;
    padding: 3px;
    display: none;
    font-size: 16px;
  }
  .success-message{
    background-color: rgb(0, 255, 81);
    color: #fff;
    padding: 3px;
    display: none;
    font-size: 16px;
  }
	</style>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<!-- Include whatever JQuery which you are using -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
  <script
  src="https://code.jquery.com/jquery-3.6.4.min.js"
  integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8="
  crossorigin="anonymous"></script>
 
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
				<img src="{!! asset('admin_assets/img/loading.gif') !!}" style="width:150px"/>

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
						
						<hr>
					


						@if($results!='' )
						<div class="table-responsive">
							<table id="example" class="table table-bordered">
								<thead class="tr_header">
								<tr>
									<th style="width:100px;">@lang('common.serial')</th>
									<th>Date</th>
									<th>Recurring Id</th>
									<th>Amount</th>
									<th>Users</th>
									<th>Tender</th>
									<th>Payment Status</th>
								
								</tr>
								</thead>
								<tbody>
										{!! $sl=null !!}
										@foreach($results AS $value)
										<?php $package=$value->package_name."_".$value->sub_plan 
										
										?>
											<tr>
												<td style="width: 100px;">{!! ++$sl !!}</td>
												<td>{{date("d-m-Y H:i:s",strtotime($value->date))}}</td>
												<td>{{$value->recurring_number}}</td>
												<td>{{$value->amount}}</td>
												<td>{{$value->users}}</td>
                        <td>{{date("d-m-Y H:i:s",strtotime($value->date))}} to {{date("d-m-Y H:i:s",strtotime($value->date. ' + 30 days'))}}</td>
												<!-- <td><a href="{{route('payment.viewinvoice',$value->recurring_id)}}">View invoice</a></td> -->
												@if($value->status=="Pending")
												<td><button class="btn btn-success" onclick="orderId_genreate('{{ $package}}','{{ $value->plan_amount}}','{{ $value->amount}}','{{ $value->users}}','{{ $value->packages_id}}','{{ $value->recurring_id}}')">PayNow</button></td>
												@else
												<td ><span class="stamp is-approved">Paid</span></td>
												@endif
												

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

<script>
    function orderId_genreate(packagess,planamount,getamount,users,packages_id,recurring_id) {
      $("#loading").modal('show');
      getamt=planamount*users
    // var getamtwgst=calculate(packagess,getpackages)
    //  getamtwgst=getamtwgst+getamtwgst*.18;
    //  var qty=calculateqty(packagess,getpackages);

   
     // alert(getamt);
     var res="";
     order_id=orderid();
      var action = "{{ URL::to('payment/requestccavenuerecurring') }}";
      var redirect = "{{ URL::to('payment/paymentrecuuring') }}";
      var cancel = "{{ URL::to('payment/paymentrecuuring') }}";
      $.ajax({
          type: "POST",
            url: action,
          headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
         //   dataType: 'json',
            data: {
              "merchant_id":"2758031  ",
              "amount": getamount,
              "currency": "INR",
              "order_id": order_id,
              "redirect_url":redirect,
              "cancel_url" :cancel  ,
              "language":"EN",
              "merchant_param2":packagess+"#"+users+"#"+getamt+"#"+packages_id+"#"+recurring_id          
            },
            success: function(response) {
              $("#loading").modal('hide');
              $(".panel-body").html(response)
         // paymentpreview(getamtwgst,'AVIY99KH35BC64YICB',response,order_id)
        // Handle the response
       
        res=response;
     
     
        console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
    }
      });
  
  return res;
    }

	    function orderId_gen(packagess,planamount,getamount,users,packages_id,recurring_id) {
      $("#loading").modal('show');
    //  var getamt=calculate(packagess,getpackages)
  //   var getamtwgst=calculate(packagess,getpackages)/100
    // getamtwgst=getamtwgst+getamtwgst*.18;
   //  getamtwgst= getamtwgst*100;
     // alert(getamt);
	 getamt=planamount*users
     var res="";
      var action = "{{ URL::to('payment/orderapi') }}";
      $.ajax({
          type: "POST",
            url: action,
          headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
         //   dataType: 'json',
            data: {
                "_token": "{{ csrf_token() }}",
              "amount": getamount*100,
              
            
        
              
            },
            success: function(response) {
        // Handle the response
        res=response;
       payment(res,getamt,getamount*100,users,packagess,packages_id,recurring_id)
     
        console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
    }
      });
  
    }

	function payment(res,getamt,getamtwgst,users,packagess,packages_id,recurring_id)
  {
   
    
      // if("")
     
      // var packagess=document.getElementById('package').value;
      // var getpackages=document.getElementById('package_name').value;
     // var getamt=calculate(packagess,getpackages)
    // var qty=calculateqty(packagess,getpackages);
      var receipt= res;
	 // alert(getamt)
  // alert(receipt);
      var options = {
        key: "{{ env('RAZORPAY_KEY') }}",
        amount: getamtwgst,
        name: 'SmartVie',
        description: packagess+"#"+users+"#"+getamt*100+"#"+packages_id+"#"+recurring_id,
        order_id:receipt,

        
        image: 'https://hrm.citilight.co/admin_assets/img/smartvielogo.png',
        handler: SuccessHandler
      }
      $("#loading").modal('hide');
        window.r = new Razorpay(options);
        r.open()
     
  }
  function SuccessHandler(transaction) {
      $("#loading").modal('show');
        // You can write success code here. If you want to store some data in database.
       // $("#paymentDetail").removeAttr('style');
     //   $('#paymentID').text(transaction.razorpay_payment_id);
        // var paymentDate = new Date();
        // $('#paymentDate').text(
        //         padStart(paymentDate.getDate()) + '.' + padStart(paymentDate.getMonth() + 1) + '.' + paymentDate.getFullYear() + ' ' + padStart(paymentDate.getHours()) + ':' + padStart(paymentDate.getMinutes())
        //         );
       
        $.ajax({
            method: 'post',
            url: "{!!route('payment.dopayment_recurring')!!}",
            
            data: {
                "_token": "{{ csrf_token() }}",
                "razorpay_payment_id": transaction.razorpay_payment_id
			

            },
            success: function(response) {
        // Handle the response
        if(response=="1")
        {
			$("#loading").modal('hide');
       //   console.log(response);
		  swal({
                                        title: "Success!",
                                        text: "Your Payment successful.",
                                        type: "success"
									});
									
								}
							
        else {
        //  $("#payment_complete").modal('show');
        //  $("#payment-error").html("If payment failed its will refund in 5-7 working days")
        //  $("#loading").modal('hide');\
		$("#loading").modal('hide');
								
        
		swal({
                                        title: "Success!",
                                        text: "If payment failed its will refund in 5-7 working days",
                                        type: "error"
									});
		}
        console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
		$("#loading").modal('hide');
    }
        })
    }
    function orderid()
  {
    var min = 1000;
      var max = 10000
      var random = Math.floor(Math.random() * (max - min) + min);
      return random;
  }
	</script>
@endsection
