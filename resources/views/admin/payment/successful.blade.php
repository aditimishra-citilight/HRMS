<html>
<head>
    <title>Smartvie About</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>    
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<!-- Include whatever JQuery which you are using -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="{!! asset('admin_assets/css/payment.css') !!}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
  <script
  src="https://code.jquery.com/jquery-3.6.4.min.js"
  integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8="
  crossorigin="anonymous"></script>
  <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:400,400i,700,900&display=swap" rel="stylesheet">
<style>
.verify-text {
    background-color: Green;
    color: #fff;
    padding: 3px;
    display: none;
    font-size: 16px;
}
p{
    font-size: 1.3em;
    text-align: justify;

}
.pricing-container {
    margin: 10em auto;
}
h1 {
          color: #88B04B;
          font-family: "Nunito Sans", "Helvetica Neue", sans-serif;
          font-weight: 900;
          font-size: 40px;
          margin-bottom: 10px;
        }
        p {
          color: #404F5E;
          font-family: "Nunito Sans", "Helvetica Neue", sans-serif;
          font-size:20px;
          margin: 0;
        }
      i {
        color: #9ABC66;
        font-size: 100px;
        line-height: 200px;
        margin-left:-15px;
      }
      .card {
        background: white;
        padding: 60px;
        border-radius: 4px;
        box-shadow: 0 2px 3px #C8D0D8;
        display: inline-block;
        margin: 0 auto;
      }
/* mobile breakpoint end */
    </style>
</head>
<body>
<header class="header-area ">
  <!-- site-navbar start -->
  <div class="navbar-area  fixed-top " >
    <div class="container">
      <nav class="site-navbar ">
        <!-- site logo -->
        <a href="{{URL::to('payment/')}}" class="site-logo"> <img src="https://hrm.citilight.co/admin_assets/img/smartvielogo.png" style="width:150px"/></a>

        <!-- site menu/nav -->
        <ul>
        <li><a href="{{URL::to('payment/aboutus')}}">about</a></li>
          <li><a href="{{URL::to('payment/')}}">pricing</a></li>
          <li><a href="{{URL::to('payment/contact')}}">contact</a></li>
        </ul>
        <ul>
          <li>
      
          <!-- <a href="#" id="btnlogin"><i class="fa fa-user"></i> Login</a></li>
          <li><a href="#" id="btn"><i class="fa fa-user-plus"></i> Register</a></li> -->
          </li>
        </ul>

        <!-- nav-toggler for mobile version only -->
        <button class="nav-toggler">
          <span></span>
        </button>
      </nav>
    </div>
  </div><!-- navbar-area end -->

  
</header>
<div class="pricing-container">
        <h1 style="text-align:center">Order {{$status}}</h1>
        
       @if($status === "Success")
       <div class="container" style="margin-top:5%;">
	<div class="row">
        <div class="col" style="box-shadow: 2px 2px 4px #000000;padding: 2%">
            <h2 class="text-center">YOUR ORDER SUCESSFUL</h2>
          <h3 class="text-center">Thank you for your payment</h3>
          
          <p class="text-center">Your order # is: {{$orderId}}</p>
            <center><div class="btn-group" style="margin-top:50px;">
                <a href="{{URL::to('payment/dashboard')}}" class="btn btn-lg btn-warning">CONTINUE</a>
            </div></center>
        </div>
	</div>
</div>

	@elseif($status === "Aborted")
  <div class="container" style="margin-top:5%;">
	<div class="row">
        <div class="col" style="box-shadow: 2px 2px 4px #000000;padding: 2%">
            <h2 class="text-center">YOUR ORDER CANCEL</h2>
          <h3 class="text-center">Hey! Looks like you canceled your payment.</h3>
          
          <p class="text-center">Your order # is:{{$orderId}}</p>
            <center><div class="btn-group" style="margin-top:50px;">
            <a href="{{URL::to('payment/dashboard')}}" class="btn btn-lg btn-warning">CONTINUE</a>
            </div></center>
        </div>
	</div>
</div>
	
	@elseif($status === "Failure")
	<div class="container" style="margin-top:5%;">
	<div class="row">
        <div class="col" style="box-shadow: 2px 2px 4px #000000;padding: 2%">
            <h2 class="text-center">YOUR ORDER DECLINED</h2>
          <h3 class="text-center">the transaction has been declined by your card or bank authority</h3>
          
          <p class="text-center">Your order # is: {{$orderId}}</p>
            <center><div class="btn-group" style="margin-top:50px;">
            <a href="{{URL::to('payment/dashboard')}}" class="btn btn-lg btn-warning">CONTINUE</a>
            </div></center>
        </div>
	</div>
</div>
	
   @elseif($status === "Invalid")
   <div class="container" style="margin-top:5%;">
	<div class="row">
        <div class="col" style="box-shadow: 2px 2px 4px #000000;padding: 2%">
            <h2 class="text-center">YOUR ORDER INVALID</h2>
          <h3 class="text-center">Invalid transaction</h3>
          
          <p class="text-center">Your order # is: {{$orderId}}</p>
            <center><div class="btn-group" style="margin-top:50px;">
            <a href="{{URL::to('payment/dashboard')}}" class="btn btn-lg btn-warning">CONTINUE</a>
            </div></center>
        </div>
	</div>
</div>
</div>
   
	
	@else
  <div class="container" style="margin-top:5%;">
	<div class="row">
        <div class="col" style="box-shadow: 2px 2px 4px #000000;padding: 2%">
            <h2 class="text-center">SECURITY ERROR</h2>
          <h3 class="text-center">Illegal access detected</h3>
          
          <p class="text-center">Your order # is: 100000023</p>
            <center><div class="btn-group" style="margin-top:50px;">
                <a href="#" class="btn btn-lg btn-warning">CONTINUE</a>
            </div></center>
        </div>
	</div>
</div>
	    
   @endif

    <div class="footer-basic">
        <footer>
            <ul class="list-inline">
            <li class="list-inline-item"><a href="{{URL::to('payment/termsandcondition')}}">Terms</a></li>
                <li class="list-inline-item"><a href="{{URL::to('payment/privacypolicy')}}">Privacy Policy</a></li>
                <li class="list-inline-item"><a href="{{URL::to('payment/cancellationandrefund')}}">Cancellation/Refund</a></li>
                <li class="list-inline-item"><a href=" https://merchant.razorpay.com/policy/MOdUKrqZHtudvl/shipping">Shiping</a></li>
               
            </ul>
            <p class="copyright">TAHINIUM TECHNOLOGIES PRIVATE LIMITED© <?php echo date("Y") ?> </p>
        </footer>
    </div>
</body>
</html>
