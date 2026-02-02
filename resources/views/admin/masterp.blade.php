<html>
<head>
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{!! asset('admin_assets/img/favicon.ico') !!}" type="image/x-icon"/>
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
.footer{
  max-width: 1140px;
  margin: 0 auto;
  height: 55px;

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
          <div class="dropdown">
            <div class="dropbtn">
  <a href="#" class="fa fa-user-circle-o">
</a> 
</div>
  <div class="dropdown-content">
    @if($sub_id!="")
    <a href="{{ URL::to('payment/dashboard')}}"  >My account</a>
    @else
  <a href="#"  id="btnlogin">Login</a>
  @endif
  </div>
</div>  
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



    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>.
    <script>
        $(document).ready(function($){
	//hide the subtle gradient layer (.pricing-list > li::after) when pricing table has been scrolled to the end (mobile version only)
	checkScrolling($('.pricing-body'));
	$(window).on('resize', function(){
		window.requestAnimationFrame(function(){checkScrolling($('.pricing-body'))});
	});
	$('.pricing-body').on('scroll', function(){ 
		var selected = $(this);
		window.requestAnimationFrame(function(){checkScrolling(selected)});
	});

	function checkScrolling(tables){
		tables.each(function(){
			var table= $(this),
				totalTableWidth = parseInt(table.children('.pricing-features').width()),
		 		tableViewport = parseInt(table.width());
			if( table.scrollLeft() >= totalTableWidth - tableViewport -1 ) {
				table.parent('li').addClass('is-ended');
			} else {
				table.parent('li').removeClass('is-ended');
			}
		});
	}

	//switch from monthly to annual pricing tables
	bouncy_filter($('.pricing-container'));

	function bouncy_filter(container) {
		container.each(function(){
			var pricing_table = $(this);
			var filter_list_container = pricing_table.children('.pricing-switcher'),
				filter_radios = filter_list_container.find('input[type="radio"]'),
				pricing_table_wrapper = pricing_table.find('.pricing-wrapper');

			//store pricing table items
			var table_elements = {};
			filter_radios.each(function(){
				var filter_type = $(this).val();
				table_elements[filter_type] = pricing_table_wrapper.find('li[data-type="'+filter_type+'"]');
			});

			//detect input change event
			filter_radios.on('change', function(event){
				event.preventDefault();
				//detect which radio input item was checked
				var selected_filter = $(event.target).val();

				//give higher z-index to the pricing table items selected by the radio input
				show_selected_items(table_elements[selected_filter]);

				//rotate each pricing-wrapper 
				//at the end of the animation hide the not-selected pricing tables and rotate back the .pricing-wrapper
				
				if( !Modernizr.cssanimations ) {
					hide_not_selected_items(table_elements, selected_filter);
					pricing_table_wrapper.removeClass('is-switched');
				} else {
					pricing_table_wrapper.addClass('is-switched').eq(0).one('webkitAnimationEnd oanimationend msAnimationEnd animationend', function() {		
						hide_not_selected_items(table_elements, selected_filter);
						pricing_table_wrapper.removeClass('is-switched');
						//change rotation direction if .pricing-list has the .bounce-invert class
						if(pricing_table.find('.pricing-list').hasClass('bounce-invert')) pricing_table_wrapper.toggleClass('reverse-animation');
					});
				}
			});
		});
	}
	function show_selected_items(selected_elements) {
		selected_elements.addClass('is-selected');
	}

	function hide_not_selected_items(table_containers, filter) {
		$.each(table_containers, function(key, value){
	  		if ( key != filter ) {	
				$(this).removeClass('is-visible is-selected').addClass('is-hidden');

			} else {
				$(this).addClass('is-visible').removeClass('is-hidden is-selected');
			}
		});
	}
});
function incrementValue(e) {
  e.preventDefault();
  var fieldName = $(e.target).data('field');
  var parent = $(e.target).closest('div');
  var currentVal = parseInt(parent.find('input[name=' + fieldName + ']').val(), 10);

  if (!isNaN(currentVal)) {
    parent.find('input[name=' + fieldName + ']').val(currentVal + 1);
  } else {
    parent.find('input[name=' + fieldName + ']').val(0);
  }
  
}

function decrementValue(e) {
  e.preventDefault();
  var fieldName = $(e.target).data('field');
  var parent = $(e.target).closest('div');
  var currentVal = parseInt(parent.find('input[name=' + fieldName + ']').val(), 10);

  if (!isNaN(currentVal) && currentVal > 0) {
    parent.find('input[name=' + fieldName + ']').val(currentVal - 1);
  } else {
    parent.find('input[name=' + fieldName + ']').val(0);
  }
 

}

$('.input-groups').on('click', '.button-plus', function(e) {
  incrementValue(e);
});

$('.input-groups').on('click', '.button-minus', function(e) {
  decrementValue(e);
});

        </script>
<script>
    $('#rzp-footer-form').submit(function (e) {
        var button = $(this).find('button');
        var parent = $(this);
        button.attr('disabled', 'true').html('Please Wait...');
        $.ajax({
            method: 'get',
            url: this.action,
            data: $(this).serialize(),
            complete: function (r) {
                console.log('complete');
                console.log(r);
            }
        })
        return false;
    })
</script>

<script>
    function padStart(str) {
        return ('0' + str).slice(-2)
    }
    function orderId_genreate(packagess,getpackages,package_id) {
      $("#loading").modal('show');
      var getamt=calculate(packagess,getpackages)
     var getamtwgst=calculate(packagess,getpackages)
     getamtwgst=getamtwgst+getamtwgst*.18;
     var qty=calculateqty(packagess,getpackages);

   
     // alert(getamt);
     var res="";
     order_id=orderid();
      var action = "{{ URL::to('payment/requestccavenue') }}";
      var redirect = "{{ URL::to('payment/paymentstatus') }}";
      var cancel = "{{ URL::to('payment/paymentstatus') }}";
      $.ajax({
          type: "POST",
            url: action,
          headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
         //   dataType: 'json',
            data: {
              "merchant_id":"2758031  ",
              "amount": getamtwgst,
              "currency": "INR",
              "order_id": order_id,
              "redirect_url":redirect,
              "cancel_url" :cancel  ,
              "language":"EN",
              "merchant_param2":packagess+"#"+qty+"#"+getamt+"#"+package_id           
            },
            success: function(response) {
              $("#loading").modal('hide');
              $(".pricing-container").html(response)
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

    function paymentpreview(amount,access_code,encRequest,order_id)
  {
    var action = "{{ URL::to('payment/paymentdetail') }}";

    $.ajax({
          type: "POST",
            url: action,
          headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
         //   dataType: 'json',
            data: {
              "amount": amount,
              "access_code": "INR",
              "encRequest": encRequest,
              "order_id": order_id,
              
            

              
            
        
              
            },
            success: function(response) {
        // Handle the response
       
        res=response;
       // window.location.href ="{{ URL::to('payment/paymentdetails') }}"+"?amount="+getamtwgst+"&access_code=AVIY99KH35BC64YICB&encRequest="+res+"&order_id="order_id;
     
        console.log(response);
    },
          });
      
  }
    function demoSuccessHandler(transaction) {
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
            url: "{!!route('payment.dopayment')!!}",
            
            data: {
                "_token": "{{ csrf_token() }}",
                "razorpay_payment_id": transaction.razorpay_payment_id

            },
            success: function(response) {
        // Handle the response
        if(response=="1")
        {
          console.log(response);
          $("#payment_complete").modal('show');
         $("#payment-success").html("Payment Successful")
          /$("#loading").modal('hide');
          }

        else {
         $("#payment_complete").modal('show');
         $("#payment-error").html("If payment failed its will refund in 5-7 working days")
         $("#loading").modal('hide');
        }
        console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
    }
        })
    }
    function store_user() {
  
    }



  function calculate(getpackages,packagess)
  {
   // alert(packagess+" "+getpackages)
   // var getpackages=document.getElementById('package_name').value;
 // var packagess=document.getElementById('package').value;
  if(getpackages==packagess+"_m")
  {
 
    //alert('price_'+getpackages);
      var getprice=Number(document.getElementById('price_'+getpackages).value);
      packages=packagess+"_package_m";
  }
  else {
    var getprice=Number(document.getElementById('price_'+getpackages).value);
    packages=packagess+"_package_y";
  }
  var currentVal=Number(document.getElementById('quantity_'+getpackages).value);
  var getamount=currentVal*getprice;
  document.getElementById( packages ).value=getamount;

  return getamount;
  }
  function calculateqty(getpackages,packagess)
  {
   // alert(packagess+" "+getpackages)
   // var getpackages=document.getElementById('package_name').value;
 // var packagess=document.getElementById('package').value;
  if(getpackages==packagess+"_m")
  {
 
    //alert('price_'+getpackages);
      var getprice=Number(document.getElementById('price_'+getpackages).value);
      packages=packagess+"_package_m";
  }
  else {
    var getprice=Number(document.getElementById('price_'+getpackages).value);
    packages=packagess+"_package_y";
  }
  var currentVal=Number(document.getElementById('quantity_'+getpackages).value);
  var getamount=currentVal*getprice;
  document.getElementById( packages ).value=getamount;

  return currentVal;
  }


  
</script>
<script>
 
 
  
  function payment(res,getamt,getamtwgst,packagess,getpackages,package_id)
  {
   
    
      // if("")
     
      // var packagess=document.getElementById('package').value;
      // var getpackages=document.getElementById('package_name').value;
     // var getamt=calculate(packagess,getpackages)
     var qty=calculateqty(packagess,getpackages);
      var receipt= res;
   //alert($receipt);
      var options = {
        key: "{{ env('RAZORPAY_KEY') }}",
        amount: getamtwgst,
        name: 'SmartVie',
        description: packagess+"#"+qty+"#"+getamt+"#"+package_id,
        order_id:receipt,

        
        image: 'https://hrm.citilight.co/admin_assets/img/smartvielogo.png',
        handler: demoSuccessHandler
      }
      $("#loading").modal('hide');
        window.r = new Razorpay(options);
        r.open()
     
  }
  const characters ='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';

function generateString(length) {
    let result = ' ';
    const charactersLength = characters.length;
    for ( let i = 0; i < length; i++ ) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
    }

    return result;
}

	// define all UI variable
const navToggler = document.querySelector('.nav-toggler');
const navMenu = document.querySelector('.site-navbar ul');
const navLinks = document.querySelectorAll('.site-navbar a');

// load all event listners
allEventListners();

// functions of all event listners
function allEventListners() {
  // toggler icon click event
  navToggler.addEventListener('click', togglerClick);
  // nav links click event
  navLinks.forEach( elem => elem.addEventListener('click', navLinkClick));
}

// togglerClick function
function togglerClick() {
  navToggler.classList.toggle('toggler-open');
  navMenu.classList.toggle('open');
}

// navLinkClick function
function navLinkClick() {
  if(navMenu.classList.contains('open')) {
    navToggler.click();
  }
}
function IsEmail(email) {
            var regex =
/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            if (!regex.test(email)) {
                return false;
            }
            else {
                return true;
            }
        }
$(document).ready(function(){
        $("#btn").click(function(){
          $("#LoginModal").modal('hide');
            $("#myModal").modal('show');
        });
        $("#btnlogin").click(function(){
            $("#LoginModal").modal('show');
        });
        $("#signlogin").click(function(){
          $("#myModal").modal('hide');
            $("#LoginModal").modal('show');
        });
        $(".pricing").click(function(){
            $("#LoginModal").modal('show');
        });
        $("#verifywindow").click(function(){
          var user_email=$("#email_user").val();  
          const partialEmail = user_email.replace(/(\w{3})[\w.-]+@([\w.]+\w)/, "$1***@$2")
          $("#myModal").modal('hide');
          $("#verify-text").show();
          $("#verify-text").html("Verification code sent to "+partialEmail)
          $("#verify").modal('show');
        });
        
        $("#reg").click(function(){
        var action = "{{ URL::to('payment/store') }}";
          var user_pass=$("#reg_pass").val();
          var user_email=$("#email_user").val();
          var name=$("#name").val();
          var company_name=$("#cmyname").val();
          if(user_pass=="")
          {
            $("#account-text").show();
            $("#account-text").html("Password is required")
            return false;
          }
          if(user_email=="")
          {
            $("#account-text").show();
            $("#account-text").html("Email is required")
            return false;
          }
          if (IsEmail(user_email) == false) {
            $("#account-text").show();
            $("#account-text").html("Email is required")
                    return false;
                }
          
          if(name=="")
          {
            $("#account-text").show();
            $("#account-text").html("Name is required")
            return false;
          }
          if(company_name=="")
          {
            $("#account-text").show();
            $("#account-text").html("Company Name is required")
            return false;
          }
        $.ajax({
          type: "POST",
            url: action,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            dataType: 'json',
            data: {
              
                "user_pass": user_pass,
                "user_email": user_email,
                "name": name,
                "company_name": company_name,
              
            },
            success: function(response) {
        // Handle the response
        if(response=="1")
        {
          const partialEmail = user_email.replace(/(\w{3})[\w.-]+@([\w.]+\w)/, "$1***@$2")
          $("#myModal").modal('hide');
          $("#verify-text").show();
          $("#verify-text").html("Verification code sent to "+partialEmail)
          $("#verify").modal('show');
        }
        else if(response=="3") {
          $("#account-text").show();
          $("#account-text").html("Email already exist please try again")

        }
        else if(response=="2") {
          $("#account-verify").show()
        
        }
        else {
          $("#account-text").show();
          $("#account-text").html("Server error please try again")
        }
       // console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
    }
        })
      });
  
     
  });
  $(document).ready(function(){
    $("#verify_email").click(function(){
        var action = "{{ URL::to('payment/verify_email') }}";
        var user_email=$("#email_user").val();
        var Vemail=$("#Vemail").val();
        $.ajax({
          type: "POST",
            url: action,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            dataType: 'json',
            data: {
              
                "code": Vemail,
                "email": user_email,
        
              
            },
            success: function(response) {
        // Handle the response
        if(response=="1")
        {
          $("#verify").modal('hide');
          $("#LoginModal").modal('show');
        }
        
        else if(response=="3") {
          $("#error").show();
          $("#error").html("server error try again");
        }
        else {
          $("#error").show();
          $("#error").html("Verification code not match");
          
        }
       // console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
    }
      });
  });
  });
  $(document).ready(function(){
    $("#login_btn").click(function(){
        var action = "{{ URL::to('payment/login') }}";
        var login_email=$("#login_email").val();
        var login_pass=$("#login_pass").val();
        if(login_pass=="")
          {
            $("#login-text").show();
            $("#login-text").html("Password is required")
            return false;
          }
          if(login_email=="")
          {
            $("#account-text").show();
            $("#login-text").html("Email is required")
            return false;
          }
          if (IsEmail(login_email) == false) {
            $("#login-text").show();
              $("#login-text").html("Email is required")
                    return false;
                }
        $.ajax({
          type: "POST",
            url: action,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            dataType: 'json',
            data: {
              
                "login_email": login_email,
                "login_pass": login_pass,
        
              
            },
            success: function(response) {
        // Handle the response
        if(response=="1")
        {
          $("#login-text").modal('hide');
          location.href="{{ URL::to('payment/dashboard') }}"
        }
        
        else if(response=="3") {
          $("#login-text").show();
          $("#login-text").html("server error try again");
        }
        else {
          $("#login-text").show();
          $("#login-text").html("Username and password not match");
          
        }
       // console.log(response);
    },
    error: function(error) {
        // Handle any errors
        console.log(error);
    }
      });
  });
  });

  function orderid()
  {
    var min = 1000;
      var max = 10000
      var random = Math.floor(Math.random() * (max - min) + min);
      return random;
  }
</script>
<div id="page-wrapper">
        @yield('content')
        <div class="footer-basic">
        <footer class="footer" >
            <div class="row">
                <div class="col">
            <ul class="list-inline">
            <li class="list-inline-item"><a href="{{URL::to('payment/termsandcondition')}}">Terms</a></li>
                <li class="list-inline-item"><a href="{{URL::to('payment/privacypolicy')}}">Privacy Policy</a></li>
                <li class="list-inline-item"><a href="{{URL::to('payment/cancellationandrefund')}}">Cancellation/Refund</a></li>
                <!-- <li class="list-inline-item"><a href=" https://merchant.razorpay.com/policy/MOdUKrqZHtudvl/shipping">Shiping</a></li> -->
               
            </ul>
            </div>
            <div class="col">
            <div class="col">
            <ul class="list-inline">
            <li class="list-inline-item"><a href="https://www.citilight.co"><?php echo date("Y") ?>©TAHINIUM TECHNOLOGIES PRIVATE LIMITED  </a></li>
                 
            </ul>
            <p class="copyright"></p>
            </div>
        </footer>
    </div>
    </div>
    
</body>
</html>