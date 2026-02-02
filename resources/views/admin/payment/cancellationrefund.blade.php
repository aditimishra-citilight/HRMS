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
        <h1>Cancellation and Refund Policy for SmartVie Payment Gateway</h1>
        <p>Effective Date: 08 Aug 2023 </p>

    <main>
        <section>
            <h2>Cancellation of Payment Gateway Service</h2>
            <p>a. You may request the cancellation of the Payment Gateway service at any time by contacting our support team or following the cancellation process outlined in your account settings.</p>
            <p>b. Upon cancellation, your access to the Payment Gateway and related services will be terminated, and you will no longer be billed for the service.</p>
        </section>

        <section>
            <h2>Refunds</h2>
            <p>a. Subscription Fees: If you cancel the Payment Gateway service before the end of your billing cycle, you may be eligible for a prorated refund of any unused portion of your subscription fees.</p>
            <p>b. Transaction Fees: Transaction fees charged for completed payment transactions are non-refundable.</p>
            <p>c. Third-Party Fees: SmartVie is not responsible for any fees or charges imposed by third-party payment service providers, and such fees are non-refundable.</p>
        </section>

        <section>
            <h2>Refund Request Procedure</h2>
            <p>a. To request a refund, you must contact our support team and mail to <a href="mailto:payment@citilight.co">payment@citilight.co</a> within 7-8 Days from the date of cancellation.</p>
            <p>b. You may be required to provide relevant information and documentation to support your refund request.</p>
        </section>

        <!-- Include the rest of the sections -->

    </main>

        <p>By using the SmartVie Payment Gateway, you acknowledge that you have read, understood, and agree to the terms and conditions outlined in this Cancellation and Refund Policy.</p>
</div>
        <div class="footer-basic">
        <footer>
            <ul class="list-inline">
            <li class="list-inline-item"><a href="{{URL::to('payment/termsandcondition')}}">Terms</a></li>
                <li class="list-inline-item"><a href="{{URL::to('payment/privacypolicy')}}">Privacy Policy</a></li>
                <li class="list-inline-item"><a href="{{URL::to('payment/cancellationandrefund')}}">Cancellation/Refund</a></li>
            </ul>
            <p class="copyright">TAHINIUM TECHNOLOGIES PRIVATE LIMITED© <?php echo date("Y") ?> </p>
        </footer>
    </div>
</body>
</html>
