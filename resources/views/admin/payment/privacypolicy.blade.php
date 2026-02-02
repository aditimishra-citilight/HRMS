<html>
<head>
    <title>Smartvie Payment</title>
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
        <h1>Privacy Policy for SmartVie Payment Gateway</h1>
        <p>Effective Date: 08 Aug 2023</p>
  

    <main>
        <section>
            <h2>Information We Collect:</h2>
            <p>a. Personal Information: We may collect personal information such as your name, email address, contact number, and billing information when you sign up for and use the Payment Gateway.</p>
            <p>b. Transaction Information: We collect information related to your payment transactions, including payment details, transaction amounts, and timestamps.</p>
            <p>c. Device and Log Information: We may automatically collect information about your device, browser type, IP address, and log files when you access or use the Payment Gateway.</p>
        </section>

        <section>
            <h2>Use of Information:</h2>
            <p>a. We use the collected information to provide and improve the Payment Gateway's functionality, process payments, and communicate with you about your transactions.</p>
            <p>b. We may use your email address to send you important notices, updates, and marketing communications related to the Payment Gateway. You can opt-out of marketing communications at any time.</p>
            <p>c. We may use aggregated and anonymized data for analytical and statistical purposes to improve the Payment Gateway's performance and functionality.</p>
        </section>

        <section>
            <h2>Information Sharing:</h2>
            <p>a. We do not sell, rent, or lease your personal information to third parties.</p>
            <p>b. We may share your information with trusted third-party service providers who assist us in providing and improving the Payment Gateway's functionality. These service providers are contractually obligated to handle your information securely and in accordance with applicable privacy laws.</p>
            <p>c. We may disclose your information if required by law, court order, or governmental regulation, or if we believe such disclosure is necessary to protect our rights, property, or safety, or the rights, property, or safety of others.</p>
        </section>

        <!-- Add more sections as needed -->

    </main>

    <p>
        <p>Contact Us: If you have any questions, concerns, or requests regarding this Privacy Policy or the handling of your personal information, please contact us at <a href="mailto:payment@citilight.co">payment@citilight.co</a></p>
        <p>By using the SmartVie Payment Gateway, you acknowledge that you have read, understood, and consent to the practices described in this Privacy Policy.</p>
</p>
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
