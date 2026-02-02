<html>
<head>
    <title>Smartvie Terms and Conditions</title>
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
        <h1>Terms and Conditions for SmartVie Payment Gateway</h1>

    <main>
        <section>
            <h2>Agreement Overview</h2>
            <p>These Terms and Conditions ("Agreement") govern your use of the SmartVie Payment Gateway ("Payment Gateway") provided by SmartVie. By accessing or using the Payment Gateway, you agree to be bound by this Agreement. If you do not agree with any part of this Agreement, you should not proceed with using the Payment Gateway.</p>
        </section>

        <section>
            <h2>Payment Processing</h2>
            <p>a. The Payment Gateway enables you to accept online payments from customers using various payment methods.</p>
            <p>b. SmartVie is not responsible for the actual processing of payments. We act solely as a facilitator, transmitting payment information to the appropriate payment service provider.</p>
            <p>c. SmartVie does not guarantee the availability, security, or accuracy of any payment service provider.</p>
        </section>

        <section>
            <h2>Fees</h2>
            <p>a. SmartVie may charge fees for the use of the Payment Gateway. Details of the applicable fees can be found in our pricing documentation or agreement.</p>
            <p>b. You are responsible for paying all applicable fees and any additional charges incurred for using the Payment Gateway.</p>
        </section>

        <!-- Include the rest of the sections -->

    </main>

        <p>Please read this Agreement carefully before using the SmartVie Payment Gateway. By accessing or using the Payment Gateway, you acknowledge that you have read, understood, and agree to be bound by this Agreement.</p>
    </div>
    <div class="footer-basic">
        <footer>
            <ul class="list-inline">
            <li class="list-inline-item"><a href="{{URL::to('payment/termsandcondition')}}">Terms</a></li>
                <li class="list-inline-item"><a href="{{URL::to('payment/privacypolicy')}}">Privacy Policy</a></li>
                <li class="list-inline-item"><a href="{{URL::to('payment/cancellationandrefund')}}">Cancellation/Refund</a></li>
                <!-- <li class="list-inline-item"><a href=" https://merchant.razorpay.com/policy/MOdUKrqZHtudvl/shipping">Shiping</a></li> -->
               
            </ul>
            <p class="copyright">TAHINIUM TECHNOLOGIES PRIVATE LIMITED© <?php echo date("Y") ?> </p>
        </footer>
    </div>
</body>
</html>
