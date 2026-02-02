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
        <h1>Intelligent solutions for sustainable cities</h1>
        <p>Revolutionizing HR Management for Enhanced Efficiency</p>
    <p>

    We at CITiLIGHT are driven by our mission to create sustainable, connected, and intelligent environments in cities and buildings. Through our cutting-edge hardware and software solutions, we empower governments, building owners, and facility managers to transform their spaces. Our dedicated teams, comprising skilled professionals from various disciplines, collaborate closely to deliver state-of-the-art technology that enhances safety, reduces energy consumption, and improves operational efficiency.We are committed to providing customized solutions that address the unique needs of each project, ensuring client satisfaction and success. By staying at the forefront of emerging trends and technologies in the smart building and smart lighting market, we continue to drive innovation and shape the future of urban and building infrastructure. Together, we are CITiLIGHT, on a mission to create sustainable and intelligent environments that enrich lives and communities.
   <br/> <a href="https://www.citilight.co" target="_blank">Click here</a> for more details   
</p>
    <main>
        <section class="feature">
            <h2>Employee Management</h2>
            <p>Efficiently manage employee data with our centralized module. Store personal details, employment history, and more in one location.</p>
        </section>

        <section class="feature">
            <h2>Leave Management</h2>
            <p>Simplify leave tracking and approvals. Submit, review, and update leave requests seamlessly, keeping operations smooth.</p>
        </section>

        <section class="feature">
            <h2>Payroll Management</h2>
            <p>Automate payroll processing with accuracy. Calculate salaries, deductions, taxes, and generate pay slips effortlessly.</p>
        </section>

        <section class="feature">
            <h2>Shift Management</h2>
            <p>Efficiently manage employee schedules. Create, assign, and modify shifts seamlessly, avoiding conflicts and confusion.</p>
        </section>

        <section class="feature">
            <h2>Notice Management</h2>
            <p>Engage employees with important updates. Create and distribute company-wide announcements and notifications.</p>
        </section>

        <section class="feature">
            <h2>Policy Management</h2>
            <p>Centralize company policies and procedures. Store, update, and distribute policies to maintain compliance and adherence.</p>
        </section>

        <section class="feature">
            <h2>Miss Punch Management</h2>
            <p>Monitor attendance accurately. Track and address instances of missed punches, late arrivals, and early departures.</p>
        </section>

        <section class="feature">
            <h2>Outdoor Duty Management</h2>
            <p>Efficiently manage remote tasks and assignments. Assign tasks, track progress, and ensure workflow management.</p>
        </section>

        <section class="feature">
            <h2>Reports</h2>
            <p>Leverage data insights. Generate reports on HR metrics such as attendance, leave, payroll, and performance.</p>
        </section>
    </main>

  
        <p>Transform your HR processes with SmartVie HRM Web Application. Elevate efficiency, productivity, and workforce potential.</p>
        <p>Join the HR management revolution today!</p>
    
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
