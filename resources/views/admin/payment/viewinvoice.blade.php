<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">


<title>invoice</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style type="text/css">
    	body{margin-top:20px;
background-color:#eee;
}

.card {
    box-shadow: 0 20px 27px 0 rgb(0 0 0 / 5%);
}
.card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border: 0 solid rgba(0,0,0,.125);
    border-radius: 1rem;
}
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
    </style>
</head>
<body>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.1/css/all.min.css" integrity="sha256-2XFplPlrFClt0bIdPgpz8H7ojnk10H69xRqd9+uTShA=" crossorigin="anonymous" />
<div class="container">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<div class="invoice-title">
<h4 class="float-end font-size-15">
    @if($results->status=="Pending")
    
        <span class="badge bg-success font-size-12 ms-2">Pending</span>
    
    @else 
        <span class="stamp is-approved">Paid</span>
    
    @endif
    </h4>
<div class="mb-4">
<h2 class="mb-1 text-muted">
<img src="https://hrm.citilight.co/admin_assets/img/smartvielogo.png" style="width: 150px;"/><br/>    
TAHINIUM TECHNOLOGIES PVT LTD</h2>
</div>
<div class="text-muted">
<p class="mb-1">393 Wework Vijohn Tower Udyog Vihar Phase 3 Gurgoan 122016</p>
<p class="mb-1"><i class="uil uil-envelope-alt me-1"></i> <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="7b0302013b42434c55181416">info@citilight.co</a></p>
<p><i class="uil uil-phone me-1"></i></p>
</div>
</div>
<hr class="my-4">
<div class="row">
<div class="col">
<div class="text-muted">
<h5 class="font-size-16 mb-3">Billed To:</h5>
<h5 class="font-size-15 mb-2">{{$company['company_name']}}</h5>
<p class="mb-1">{{$company['company_address']}}</p>
<p class="mb-1"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="db8ba9bea8afb4b596b2b7b7bea99bbaa9b6a2a8aba2f5b8b4b6">{{$company['company_email']}}</a></p>
<p>{{$company['company_phone']}}</p>
</div>
</div>

<div class="col" style="text-align:right">
<div class="text-muted text-sm-end">
<div>
<h5 class="font-size-15 mb-1">Invoice No:</h5>
<p>#{{$results->recurring_number}}</p>
</div>
<div class="mt-4">
<h5 class="font-size-15 mb-1">Invoice Date:</h5>
<p>{{ date("d-m-Y",strtotime($results->date)) }}</p>
</div>
<div class="mt-4">
<h5 class="font-size-15 mb-1">Order No:</h5>
<p>#{{$results->orderid}}</p>
</div>
</div>
</div>

</div>

<div class="py-2">
<h5 class="font-size-15">Order Summary</h5>
<div class="table-responsive">
<table class="table align-middle table-nowrap table-centered mb-0">
<thead>
<tr>
<th style="width: 70px;">No.</th>
<th>Plan</th>
<th>Price</th>
<th>Users</th>
<th class="text-end" style="width: 120px;">Total</th>
</tr>
</thead>
<tbody>
<tr>
<th scope="row">01</th>
<td>
<div>
<h5 class="text-truncate font-size-14 mb-1">{{$results->package_name}}</h5>
<p class="text-muted mb-0">{{$results->sub_plan=="m"?"Monthly":"Yearly"}}</p>
</div>
</td>
<td>&#8377; {{$results->plan_amount}}</td>
<td>{{$results->users}}</td>
<td class="text-end">&#8377; {{$results->users * $results->plan_amount  }}</td>
</tr>


<th scope="row" colspan="4" class="text-end">Sub Total</th>
<td class="text-end">&#8377; {{$results->users * $results->plan_amount}}</td>
</tr>



<tr>
<th scope="row" colspan="4" class="border-0 text-end">
GST</th>
<?php 
$netamount=$results->users * $results->plan_amount;
$gst=$netamount*18;

$gst=$gst/100;
$amount=$netamount+$gst;
?>
<td class="border-0 text-end">&#8377; {{$gst}}</td>
</tr>

<tr>
<th scope="row" colspan="4" class="border-0 text-end">Total</th>
<td class="border-0 text-end"><h4 class="m-0 fw-semibold">&#8377; {{$amount}}</h4></td>
</tr>

</tbody>
</table>
</div>
<div class="d-print-none mt-4">
<div class="float-end">
<a href="javascript:window.print()" class="btn btn-success me-1"><i class="fa fa-print"></i></a>
<a href="#" class="btn btn-primary w-md">Send</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript">
	
</script>
</body>
</html>