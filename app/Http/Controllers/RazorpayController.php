<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Session;
use Redirect;
use Illuminate\Support\Facades\DB;
use App\Model\Subscription;
use App\User;
use App\Model\Employee;
use App\Model\CompanyMaster;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\MailController;
use App\Model\Transaction;
use App\Model\Recurring;
use DateTime;

class RazorpayController extends Controller
{
  
    public function __construct(MailController $mailcontroller){
        $this->MailController = $mailcontroller;
      }
    public function index()
    {        
     
        $sub_id=session('payment_session_data.sub_id');
        $red="red";
        $green="green";
        //['data' => $roleList]
        $basic=DB::table('packages_permission')
                        ->select(DB::raw("packages.package_id,packages.package_name,packages.monthly, packages.discount_monthly,packages.yearly,packages.discount_yearly,GROUP_CONCAT(IF(packages_permission.permission=1,CONCAT('<li><em class=$green>&#10003; </em>', package_module.module_name,'</li>'),CONCAT('<li><em class=$red>&#10005; </em>', package_module.module_name,'</li>')) ORDER BY packages_permission.permission DESC,package_module.module_name ASC) as module_name " ))
                        ->join('packages', 'packages_permission.package_name', '=', 'packages.package_id')
                        ->join('package_module', 'packages_permission.package_module', '=', 'package_module.id')
                        ->groupBy('packages_permission.package_name')
                     //   ->orderBy('package_module.module_name','desc')
                        ->get();
        // $exc=DB::table('packages_permission')
        //                 ->select(DB::raw('packages.package_name,package_module.module_name,packages_permission.permission'))
        //                 ->join('packages', 'packages_permission.package_name', '=', 'packages.package_id')
        //                 ->join('package_module', 'packages_permission.package_module', '=', 'package_module.id')
        //                 ->where('packages.package_id', '=', '2')->get();
        // $pro=DB::table('packages_permission')
        //                 ->select(DB::raw('packages.package_name,package_module.module_name,packages_permission.permission'))
        //                 ->join('packages', 'packages_permission.package_name', '=', 'packages.package_id')
        //                 ->join('package_module', 'packages_permission.package_module', '=', 'package_module.id')
        //                 ->where('packages.package_id', '=', '3')->get();
             //   var_dump($basic);
       return view('admin.payment.index',['basic' => $basic,'sub_id' => $sub_id]);
    }
    public function upgrades()
    {
        $sub_id=session('payment_session_data.sub_id');
        $red="red";
        $green="green";
        //['data' => $roleList]
        $basic=DB::table('packages_permission')
                        ->select(DB::raw("packages.package_id,packages.package_name,packages.monthly, packages.discount_monthly,packages.yearly,packages.discount_yearly,GROUP_CONCAT(IF(packages_permission.permission=1,CONCAT('<li><em class=$green>&#10003; </em>', package_module.module_name,'</li>'),CONCAT('<li><em class=$red>&#10005; </em>', package_module.module_name,'</li>')) ORDER BY packages_permission.permission DESC,package_module.module_name ASC) as module_name " ))
                        ->join('packages', 'packages_permission.package_name', '=', 'packages.package_id')
                        ->join('package_module', 'packages_permission.package_module', '=', 'package_module.id')
                        ->groupBy('packages_permission.package_name')
                     //   ->orderBy('package_module.module_name','desc')
                        ->get();
                        return view('admin.payment.upgrade',['basic' => $basic,'sub_id' => $sub_id]);
    }
    public function prcing()
    {        
        if(session('payment_session_data.cmyid')=="")
        {
            return redirect()->intended(url('/payment/addcmy'));
        }
        $sub_id=session('payment_session_data.sub_id');
        $red="red";
        $green="green";
        //['data' => $roleList]
        $basic=DB::table('packages_permission')
                        ->select(DB::raw("packages.package_id,packages.package_name,packages.monthly, packages.discount_monthly,packages.yearly,packages.discount_yearly,GROUP_CONCAT(IF(packages_permission.permission=1,CONCAT('<li><em class=$green>&#10003; </em>', package_module.module_name,'</li>'),CONCAT('<li><em class=$red>&#10005; </em>', package_module.module_name,'</li>')) ORDER BY packages_permission.permission DESC,package_module.module_name ASC) as module_name " ))
                        ->join('packages', 'packages_permission.package_name', '=', 'packages.package_id')
                        ->join('package_module', 'packages_permission.package_module', '=', 'package_module.id')
                        ->groupBy('packages_permission.package_name')
                     //   ->orderBy('package_module.module_name','desc')
                        ->get();
        // $exc=DB::table('packages_permission')
        //                 ->select(DB::raw('packages.package_name,package_module.module_name,packages_permission.permission'))
        //                 ->join('packages', 'packages_permission.package_name', '=', 'packages.package_id')
        //                 ->join('package_module', 'packages_permission.package_module', '=', 'package_module.id')
        //                 ->where('packages.package_id', '=', '2')->get();
        // $pro=DB::table('packages_permission')
        //                 ->select(DB::raw('packages.package_name,package_module.module_name,packages_permission.permission'))
        //                 ->join('packages', 'packages_permission.package_name', '=', 'packages.package_id')
        //                 ->join('package_module', 'packages_permission.package_module', '=', 'package_module.id')
        //                 ->where('packages.package_id', '=', '3')->get();
             //   var_dump($basic);
       return view('admin.payment.index',['basic' => $basic,'sub_id' => $sub_id]);
    }

    public function privacy()
    { 
        return view('admin.payment.privacypolicy');

    }
    public function terms()
    { 
        return view('admin.payment.termscondition');

    }
    public function about()
    { 
        return view('admin.payment.aboutus');

    }
    public function contact()
    { 
        return view('admin.payment.contact');

    }
    
    public function cancellation()
    { 
        return view('admin.payment.cancellationrefund');

    }
    public function orderapi(Request $request)
    {        
        $RAZORPAY_SECRET="lUEDGDZ45NH1qPBzLHjDtbT4";
        $RAZORPAY_KEY="rzp_test_07K8xDEdQ78raH";
     //  echo $RAZORPAY_SECRET;
           $input = $request->all();        
        $api = new Api($RAZORPAY_KEY, $RAZORPAY_SECRET);
     
      
       
          $order =$api->order->create(array('receipt' => 'recp1292', 'amount' => $input['amount'], 'currency' => 'INR')); // Creates order

       // var_dump($order);
         return $order['id'];
    }
    public function requestccavenue(Request $request)
    {
        $working_key='35BB63849B5102F6C0A026A61A5565E1';//Shared by CCAVENUES
        $access_code='AVBH01KH37BS34HBSB';//Shared by CCAVENUES
        $merchant_data='';
        $amount=$request->amount;
        $order_id=$request->order_id;
        $cmy= CompanyMaster::where('company_id',session('payment_session_data.cmyid'))->first();
       // $this->request = array_merge($this->request, $request);
       $data = $request->all();
       $data['billing_name']=$cmy['company_name'];
       $data['billing_address']=$cmy['company_name'];
       $data['billing_tel']=$cmy['company_phone'];
       $data['billing_email']=$cmy['company_email'];
        foreach ($data  as $key => $value) {
            $merchant_data .= $key . '=' . $value . '&';
        }

        $encRequest=RazorpayController::encrypt($merchant_data, $working_key);
        $desc = explode("#",$data['merchant_param2']);
        $p_amount= $desc[2];
        $p_amount= $p_amount/$desc[1];
        $plan= explode("_", $desc[0]);
        $dt=date('Y-m-d H:i:s');
        $test = DB::insert("insert into transaction(package_name,amount,noofuser,sub_plan,razorpaytrans_id,orderid,method,status,razor_created,company_id,plan_amount,netamount,GST)values(?,?,?,?,?,?,?,?,?,?,?,?,?)",
        [$plan[0],$amount,$desc[1],$plan[1],"",$order_id,"","Pending", $dt,session('payment_session_data.cmyid'),$p_amount,$desc[2],18]);
        // $this->encRequest = $this->encrypt($this->merchantData, $this->workingKey);
        //RazorpayController::paymentdetails($amount, $access_code,$encRequest,$order_id);
       // redirect()->route('payment/paymentdetails');
        return \Redirect::route('payment.paymentdetails', [$amount,$access_code,$encRequest,$order_id]);
       //return $encRequest

    
    }
    public function requestccavenuerecurring(Request $request)
    {
        $working_key='35BB63849B5102F6C0A026A61A5565E1';//Shared by CCAVENUES
        $access_code='AVBH01KH37BS34HBSB';//Shared by CCAVENUES
        $merchant_data='';
        $amount=$request->amount;
        $order_id=$request->order_id;
        $cmy= CompanyMaster::where('company_id',session('payment_session_data.cmyid'))->first();
       // $this->request = array_merge($this->request, $request);
       $data = $request->all();
       $data['billing_name']=$cmy['company_name'];
       $data['billing_address']=$cmy['company_name'];
       $data['billing_tel']=$cmy['company_phone'];
       $data['billing_email']=$cmy['company_email'];
        foreach ($data  as $key => $value) {
            $merchant_data .= $key . '=' . $value . '&';
        }

        $encRequest=RazorpayController::encrypt($merchant_data, $working_key);
        $desc = explode("#",$data['merchant_param2']);
        $p_amount= $desc[2];
        $p_amount= $p_amount/$desc[1];
        $plan= explode("_", $desc[0]);
        $dt=date('Y-m-d H:i:s');
        $test = DB::insert("insert into transaction(package_name,amount,noofuser,sub_plan,razorpaytrans_id,orderid,method,status,razor_created,company_id,plan_amount,netamount,GST)values(?,?,?,?,?,?,?,?,?,?,?,?,?)",
        [$plan[0],$amount,$desc[1],$plan[1],"",$order_id,"","Pending", $dt,session('payment_session_data.cmyid'),$p_amount,$desc[2],18]);
        // $this->encRequest = $this->encrypt($this->merchantData, $this->workingKey);
        //RazorpayController::paymentdetails($amount, $access_code,$encRequest,$order_id);
       // redirect()->route('payment/paymentdetails');
        return \Redirect::route('payment.paymentdetails', [$amount,$access_code,$encRequest,$order_id]);
       //return $encRequest

    
    }
    public function paymentdetails($amount,$access_code,$encRequest,$order_id)
    {
       //echo $amount;
        
        return view('admin.payment.paymentpreview',['amount'=>$amount,"access_code"=>$access_code,"encRequest"=>$encRequest,"order_id"=>$order_id]);
    }
    public function paymentsuccessful(Request $request)
    {
        $working_key='35BB63849B5102F6C0A026A61A5565E1';//Shared by CCAVENUES
       //echo $amount;
       $encResponse = $request->encResp;

       $rcvdString = RazorpayController::decrypt($encResponse, $working_key);
      // var_dump( $rcvdString);
       // Preparing decrypted data
	$order_status = "";
    $paymentId="";
    $amount="";
    $currency = "";
    $status = "";
    $orderId = "";
    $invoiceId ="";
    $method = "";
    $created_at ="";
    $description ="";
	$decryptValues = explode('&', $rcvdString);
	$dataSize = sizeof($decryptValues);
       // Process the decrypted data
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information = explode('=', $decryptValues[$i]);
        if($i == 0)
		{
			$orderId = $information[1];
		}
        if($i == 5)
		{
			$method = $information[1];
		}
        if($i == 2)
		{
			$paymentId = $information[1];
		}
		if($i == 3)
		{
			$status = $information[1];
		}
        if($i == 10)
		{
			$amount = $information[1];
		}
        if($i == 27)
		{
			$description = $information[1];
		}
        if($i == 40)
		{
			$created_at = $information[1];
		}
	}
   
 //   $amount=number_format($amount, 2, '.', ' ');
    $currency = "INR";
  
  //  $dt = new DateTime("@$created_at");  // convert UNIX timestamp to PHP DateTime
    $dt=date('Y-m-d H:i:s');
   // var_dump($description);
    //  $dt->format('Y-m-d H:i:s'); 
    $desc = explode("#",$description);
    $p_amount= $desc[2];
    $p_amount= $p_amount/$desc[1];
    $plan= explode("_", $desc[0]);

    if($status === "Success")
    {
    $test = DB::update(DB::raw('UPDATE transaction SET razorpaytrans_id='."'".$paymentId."'". ',status='."'".$status."'".',method='."'".$method."'". 'WHERE orderid ='."'".$orderId."'"));
    $test = DB::update(DB::raw('UPDATE company_master SET employee_limit='."'".$desc[1]."'".'WHERE company_id ='."'".session('payment_session_data.cmyid')."'"));
    $recurrings=DB::table("recurring_payment")->where('company_id',session('payment_session_data.cmyid'))->orderby('recurring_id','Desc')->first();
    $recurringcount=DB::table("recurring_payment")->where('company_id',session('payment_session_data.cmyid'))->orderby('recurring_id','Desc')->get();
    $code=rand(10000,100000);
    
    $recurring="TR_".$code;
    if($plan[1]='m')
    {
        if(count($recurringcount)==0)
        {
    $recurring_date=date('Y-m-d H:i:s', strtotime($dt. ' + 30 days'));
    $recurringtransaction=date('Y-m-d H:i:s', strtotime($dt));
        }
        else {
            $recurring_date=date('Y-m-d H:i:s', strtotime($recurrings->date. ' + 30 days'));
        }
    }
    else {
        if(count($recurringcount)==0)
        {
    $recurring_date=date('Y-m-d H:i:s', strtotime($dt. ' + 365 days'));
    $recurringtransaction=date('Y-m-d H:i:s', strtotime($dt));
        }
        else {
        $recurring_date=date('Y-m-d H:i:s', strtotime($recurrings->date. ' + 365 days'));
        }
    }
    $order=rand(10000,100000);
    if(count($recurringcount)==0)
    {
    DB::insert("insert into recurring_payment(recurring_number,amount,users,date,company_id,status,trans_id,orderid,packages_id,package_name,plan_amount,sub_plan)values(?,?,?,?,?,?,?,?,?,?,?,?)",
    [$recurring,$amount,$desc[1], $recurringtransaction,session('payment_session_data.cmyid'),'Paid', $paymentId,$order,$desc[3],$plan[0], $p_amount,$plan[1]]);
    }
    DB::insert("insert into recurring_payment(recurring_number,amount,users,date,company_id,status,trans_id,orderid,packages_id,package_name,plan_amount,sub_plan)values(?,?,?,?,?,?,?,?,?,?,?,?)",
    [$recurring,$amount,$desc[1], $recurring_date,session('payment_session_data.cmyid'),'Pending', $paymentId,$order,$desc[3],$plan[0], $p_amount,$plan[1]]);
}
    // Show user order message / response
        // if($status === "Success")
        // {
        //     echo "Thank you for shopping with us. Your payment is processed successfully.";
        // }
        // else if($status === "Aborted")
        // {
        //     echo "Hey! Looks like you canceled your payment.";
        // }
        // else if($status === "Failure")
        // {
        //     echo "Thank you for shopping with us. However, the transaction has been declined by your card or bank authority.";
        // }
        // else if($status === "Invalid")
        // {
        //     echo "Invalid transaction";
        // }
        // else
        // {
        //     die("Security Error. Illegal access detected");
        // }      
      // parse_str($rcvdString, $decResponse);
      
      return view('admin.payment.successful',["status"=>$status,'orderId'=>$orderId]);
    }
    public function paymentrecuuring(Request $request)
    {
        $working_key='35BB63849B5102F6C0A026A61A5565E1';//Shared by CCAVENUES
       //echo $amount;
       $encResponse = $request->encResp;

       $rcvdString = RazorpayController::decrypt($encResponse, $working_key);
      // var_dump( $rcvdString);
       // Preparing decrypted data
	$order_status = "";
    $paymentId="";
    $amount="";
    $currency = "";
    $status = "";
    $orderId = "";
    $invoiceId ="";
    $method = "";
    $created_at ="";
    $description ="";
	$decryptValues = explode('&', $rcvdString);
	$dataSize = sizeof($decryptValues);
       // Process the decrypted data
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information = explode('=', $decryptValues[$i]);
        if($i == 0)
		{
			$orderId = $information[1];
		}
        if($i == 5)
		{
			$method = $information[1];
		}
        if($i == 2)
		{
			$paymentId = $information[1];
		}
		if($i == 3)
		{
			$status = $information[1];
		}
        if($i == 10)
		{
			$amount = $information[1];
		}
        if($i == 27)
		{
			$description = $information[1];
		}
        if($i == 40)
		{
			$created_at = $information[1];
		}
	}
   
 //   $amount=number_format($amount, 2, '.', ' ');
    $currency = "INR";
  
  //  $dt = new DateTime("@$created_at");  // convert UNIX timestamp to PHP DateTime
    $dt=date('Y-m-d H:i:s');
  //  var_dump($description);
    //  $dt->format('Y-m-d H:i:s'); 
    $desc = explode("#",$description);
    $p_amount= $desc[2];
  //  echo   $p_amount;
    //$p_amount= $p_amount/$desc[1];
   // $amount= $amount*$desc[1];
    $amountgst=($p_amount*18)/100;
    $amountgst= $p_amount+$amountgst;
    $amtgst=number_format($amountgst, 2, '.', ' ');
    $plan= explode("_", $desc[0]);
    $recurringuser=DB::table("recurring_payment")->where('company_id',session('payment_session_data.cmyid'))->orderby('recurring_id','Desc')->first();

    if($status === "Success")
    {
        $user = Recurring::find($desc[4]);
        $user->update(['status' => 'Paid']);
        $test = DB::update(DB::raw('UPDATE transaction SET razorpaytrans_id='."'".$paymentId."'". ',status='."'".$status."'".',method='."'".$method."'". 'WHERE orderid ='."'".$orderId."'"));
        $test = DB::update(DB::raw('UPDATE company_master SET employee_limit='."'".$desc[1]."'".'WHERE company_id ='."'".session('payment_session_data.cmyid')."'"));
    $code=rand(10000,100000);
    
    $recurring="TR_".$code;
    if($plan[1]='m')
    {
    $recurring_date=date('Y-m-d H:i:s', strtotime($recurringuser->date. ' + 30 days'));
    }
    else {
        $recurring_date=date('Y-m-d H:i:s', strtotime($recurringuser->date. ' + 365 days'));
    }
    $order=rand(10000,100000);
    DB::insert("insert into recurring_payment(recurring_number,amount,users,date,company_id,status,trans_id,orderid,packages_id,package_name,plan_amount,sub_plan)values(?,?,?,?,?,?,?,?,?,?,?,?)",
    [$recurring,$amtgst,$desc[1], $recurring_date,session('payment_session_data.cmyid'),'Pending', $paymentId,$order,$desc[3],$plan[0], $p_amount,$plan[1]]);
}
    // Show user order message / response
        // if($status === "Success")
        // {
        //     echo "Thank you for shopping with us. Your payment is processed successfully.";
        // }
        // else if($status === "Aborted")
        // {
        //     echo "Hey! Looks like you canceled your payment.";
        // }
        // else if($status === "Failure")
        // {
        //     echo "Thank you for shopping with us. However, the transaction has been declined by your card or bank authority.";
        // }
        // else if($status === "Invalid")
        // {
        //     echo "Invalid transaction";
        // }
        // else
        // {
        //     die("Security Error. Illegal access detected");
        // }      
      // parse_str($rcvdString, $decResponse);
            
      return view('admin.payment.successful',["status"=>$status,'orderId'=>$orderId]);
    }
    public function paymentfailed()
    {
       //echo $amount;
        
        return view('admin.payment.Failed');
    }
    public function dopayment(Request $request) {
        $RAZORPAY_SECRET="lUEDGDZ45NH1qPBzLHjDtbT4";
        $RAZORPAY_KEY="rzp_test_07K8xDEdQ78raH";
        $api = new Api($RAZORPAY_KEY, $RAZORPAY_SECRET);
        //Input items of form
        $input = $request->all();
        $payment_status="";
        $payment = $api->payment->fetch($request->input('razorpay_payment_id'));
        // Please check browser console.
        if (!empty($payment) && $payment['status'] == 'captured') {
            $paymentId = $payment['id'];
            $amount = $payment['amount']/100;
            $amount=number_format($amount, 2, '.', ' ');
            $currency = $payment['currency'];
            $status = $payment['status'];
            $entity = $payment['entity'];
            $orderId = $payment['order_id'];
            $invoiceId = $payment['invoice_id'];
            $method = $payment['method'];
            $created_at = $payment['created_at'];
          //  $dt = new DateTime("@$created_at");  // convert UNIX timestamp to PHP DateTime
            $dt=date('Y-m-d H:i:s', $created_at);
            //  $dt->format('Y-m-d H:i:s'); 
            $desc = explode("#",$payment['description']);
            $p_amount= $desc[2]/100;
            $p_amount= $p_amount/$desc[1];
            $plan= explode("_", $desc[0]);

            $test = DB::insert("insert into transaction(package_name,amount,noofuser,sub_plan,razorpaytrans_id,orderid,method,status,razor_created,company_id,plan_amount,netamount,GST)values(?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [$plan[0],$amount,$desc[1],$plan[1],$paymentId,$orderId,$method,$status, $dt,session('payment_session_data.cmyid'),$p_amount,$desc[2]/100,18]);
            $trans_id =  DB::getPdo()->lastInsertId();
            $test = DB::update(DB::raw('UPDATE company_master SET employee_limit='."'".$desc[1]."'".'WHERE company_id ='."'".session('payment_session_data.cmyid')."'"));
            $code=rand(10000,100000);
            
            $recurring="TR_".$code;
            if($plan[1]='m')
            {
            $recurring_date=date('Y-m-d H:i:s', strtotime($dt. ' + 30 days'));
            }
            else {
                $recurring_date=date('Y-m-d H:i:s', strtotime($dt. ' + 365 days'));
            }
            $order=rand(10000,100000);
            DB::insert("insert into recurring_payment(recurring_number,amount,users,date,company_id,status,trans_id,orderid,packages_id,package_name,plan_amount,sub_plan)values(?,?,?,?,?,?,?,?,?,?,?,?)",
            [$recurring,$amount,$desc[1], $recurring_date,session('payment_session_data.cmyid'),'Pending', $trans_id,$order,$desc[3],$plan[0], $p_amount,$plan[1]]);
            $payment_status="1";
        }
        else {
            
            $payment_status="0";
        }
           

        return  $payment_status;
       
    }
    public function add_user(Request $request) {

        $trans= Transaction::where('company_id',session('payment_session_data.cmyid'))
        ->where('status','Success')
        ->orderBy('trans_id','DESC')->first();
        $recurr = Recurring::where('company_id',session('payment_session_data.cmyid'))
        ->orderBy('recurring_id','DESC')->first();
        $freq;
        if($trans->sub_plan=="m")
        {
            $recurring_date=date('Y-m-d H:i:s', strtotime($trans->razor_created. ' + 30 days'));
            $freq=30;
        }
        else {
            $recurring_date=date('Y-m-d H:i:s', strtotime($trans->razor_created. ' + 365 days'));
            $freq=360;
        }
        $allUsers = CompanyMaster::where('company_id',session('payment_session_data.cmyid'))->first();

        $quantity=$request->quantity;
        $quantity1= $allUsers->employee_limit+ $quantity;
        $amount=$recurr->plan_amount;
        $gstamount=$recurr->amount;
        $date=new DateTime($recurr->date);
        $todaydate=new DateTime(date('Y-m-d h:i:s'));
       $days_last = $todaydate->diff($date);
      //  echo $days_last->format('%a days');
        $remainingdays= $days_last->format('%a');
        $onedayamount= $amount/$freq;
        $newuseramount=$onedayamount*$remainingdays;
        $amount=$newuseramount*$quantity;
        $amtgst=($amount*18)/100;
        $amtgst= $amtgst+$amount;
        $amtgst= $amtgst+$gstamount;
        $amtgst=number_format($amtgst, 2, '.', ' ');
       $test = DB::update(DB::raw('UPDATE company_master SET employee_limit='."'".$quantity1."'".'WHERE company_id ='."'".session('payment_session_data.cmyid')."'"));
       $recurring = DB::update(DB::raw('UPDATE recurring_payment SET users='."'".$quantity1."'".',amount='."'".$amtgst."'".'WHERE company_id ='."'".session('payment_session_data.cmyid')."' and  date>=Now() "));
       $response=1;
        if($recurring)
        {
            $response=1;
        }
        else {
            $response=2;
        }
        return $response;
  //  echo $amtgst;
        }
        public function delete_user(Request $request) {

            $trans= Transaction::where('company_id',session('payment_session_data.cmyid'))
            ->orderBy('trans_id','DESC')->first();
            if($trans->sub_plan=="m")
            {
                $recurring_date=date('Y-m-d H:i:s', strtotime($trans->razor_created. ' + 30 days'));
            }
            else {
                $recurring_date=date('Y-m-d H:i:s', strtotime($trans->razor_created. ' + 365 days'));
            }
            $allUsers = CompanyMaster::where('company_id',session('payment_session_data.cmyid'))->first();
    
            $quantity=$request->quantity;
            $quantity= $allUsers->employee_limit- $quantity;
            $amount=$trans->plan_amount*$quantity;
            $amtgst=($amount*18)/100;
            $amtgst= $amtgst+$amount;
            $amtgst=number_format($amtgst, 2, '.', ' ');
            $test = DB::update(DB::raw('UPDATE company_master SET employee_limit='."'".$quantity."'".'WHERE company_id ='."'".session('payment_session_data.cmyid')."'"));
            $recurring = DB::update(DB::raw('UPDATE recurring_payment SET users='."'".$quantity."'".',amount='."'".$amtgst."'".'WHERE company_id ='."'".session('payment_session_data.cmyid')."' and  date>=Now() "));
           $response=1;
            if($recurring)
            {
                $response=1;
            }
            else {
                $response=2;
            }
            return $response;
            }
   public function dopayment_recurring(Request $request) {
    $RAZORPAY_SECRET="lUEDGDZ45NH1qPBzLHjDtbT4";
    $RAZORPAY_KEY="rzp_test_07K8xDEdQ78raH";
        $api = new Api($RAZORPAY_KEY, $RAZORPAY_SECRET);
        //Input items of form
        $input = $request->all();
        $payment_status="";
        $payment = $api->payment->fetch($request->input('razorpay_payment_id'));
        // Please check browser console.
        if (!empty($payment) && $payment['status'] == 'captured') {
            $paymentId = $payment['id'];
            $amount = $payment['amount']/100;
            $amount=number_format($amount, 2, '.', ' ');
            $currency = $payment['currency'];
            $status = $payment['status'];
            $entity = $payment['entity'];
            $orderId = $payment['order_id'];
            $invoiceId = $payment['invoice_id'];
            $method = $payment['method'];
            $created_at = $payment['created_at'];
          //  $dt = new DateTime("@$created_at");  // convert UNIX timestamp to PHP DateTime
            $dt=date('Y-m-d H:i:s', $created_at);
            //  $dt->format('Y-m-d H:i:s'); 
            $desc = explode("#",$payment['description']);
            $p_amount= $desc[2]/100;
            $p_amount= $p_amount/$desc[1];
            $plan= explode("_", $desc[0]);
            $user = Recurring::find($desc[4]);
            $user->update(['status' => 'Paid']);
            $test = DB::insert("insert into transaction(package_name,amount,noofuser,sub_plan,razorpaytrans_id,orderid,method,status,razor_created,company_id,plan_amount,netamount,GST)values(?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [$plan[0],$amount,$desc[1],$plan[1],$paymentId,$orderId,$method,$status, $dt,session('payment_session_data.cmyid'),$p_amount,$desc[2]/100,18]);
            $trans_id =  DB::getPdo()->lastInsertId();
            $test = DB::update(DB::raw('UPDATE company_master SET employee_limit='."'".$desc[1]."'".'WHERE company_id ='."'".session('payment_session_data.cmyid')."'"));
            $code=rand(10000,100000);
            
            $recurring="TR_".$code;
            if($plan[1]='m')
            {
            $recurring_date=date('Y-m-d H:i:s', strtotime($dt. ' + 30 days'));
            }
            else {
                $recurring_date=date('Y-m-d H:i:s', strtotime($dt. ' + 365 days'));
            }
            $order=rand(10000,100000);
            DB::insert("insert into recurring_payment(recurring_number,amount,users,date,company_id,status,trans_id,orderid,packages_id,package_name,plan_amount,sub_plan)values(?,?,?,?,?,?,?,?,?,?,?,?)",
            [$recurring,$amount,$desc[1], $recurring_date,session('payment_session_data.cmyid'),'Pending', $trans_id,$order,$desc[3],$plan[0], $p_amount,$plan[1]]);
            $payment_status="1";
        }
        else {
            
            $payment_status="0";
        }
           

        return  $payment_status;
       
    }

    public function store(Request $request){
        $input = $request->all();
       try{
        $input['user_pass'] = Hash::make($request->user_pass);
        $email=  $input['user_email'];
        $name=  $input['name'];
        $code=rand(10000,100000);
        $subs = Subscription::where('user_email', $email)
        ->first();
        $allUsers = Subscription::where('user_email', $email)
        ->get();
      //  $account_exist = DB::select("select count(*) as email from subscription where user_email='$email'");
       // var_dump( $account_exist['email']);
        if( count( $allUsers)==0 )
        {
        $parentData=Subscription::create($input);
       $mailsend=$this->MailController->emailverify($name,$email, $code);
        $verify = DB::table('verify_token')->selectRaw("email")
        ->where('email', '=', $email)
        ->get();
        if(count( $verify)==1 )
        {
           
         $test = DB::update(DB::raw('UPDATE verify_token SET code='."'". $code."'".'WHERE email ='."'".$email."'"));
     //    var_dump("update");
     //    var_dump($test);
        }
        else{
    $test = DB::insert("insert into verify_token(email,code)values(?,?)",
        [$email, $code]);
     //    var_dump($test);
        }

    
        //var_dump($parentData);
        $bug = 0;
       }
       else if( $subs->verify==0)
       {
        $mailsend=$this->MailController->emailverify($name,$email, $code);
        $verify = DB::table('verify_token')->selectRaw("email")
        ->where('email', '=', $email)
        ->get();
        if(count( $verify)==1 )
        {
           
         $test = DB::update(DB::raw('UPDATE verify_token SET code='."'". $code."'".'WHERE email ='."'".$email."'"));
     //    var_dump("update");
     //    var_dump($test);
        }
        else{
    $test = DB::insert("insert into verify_token(email,code)values(?,?)",
        [$email, $code]);
     //    var_dump($test);
        }
        $bug = 2;
       }
       else {
        $bug = 3;
       }
    }
       catch (\Exception $e) 
        {
            $bug = 1;
             //var_dump($parentData);
         var_dump($e->getMessage());
        }

        if($bug==0){
            echo json_encode("1");
        } 
        else if($bug==3){
            echo json_encode("3");
        }
        else if($bug==2){
            echo json_encode("2");
        }
        else {
            echo json_encode("0");
        }
    
    }
    public function verify_email(Request $request){
        $input = $request->all();
        $code= $input['code'];
        $email= $input['email'];
       try{
        $verify = DB::table('verify_token')->selectRaw("code")
        ->where('email', '=', $email)
        ->first();
       // var_dump($code);
        if($verify->code== $code)
        {
            $test = DB::update(DB::raw('UPDATE subscription SET verify=1 WHERE user_email ='."'".$email."'"));
        $bug = 0;
       }
       else {
        $bug = 1;
       }
    }
       catch (\Exception $e) 
        {
            $bug = 3;
             //var_dump($parentData);
         var_dump($e->getMessage());
        }

        if($bug==0){
            echo json_encode("1");
        } else {
            echo json_encode("0");
        }
    
    }

     

    public function Auth (Request $request){
        $adminuser= Subscription::where('user_email',$request->login_email)
         ->first();
        
        
       if(Hash::check($request->login_pass, $adminuser->user_pass))
       {
       
         //var_dump();
          $user_data = [
     
           "sub_id"   => $adminuser->id,
           
       ];
         
         
        session()->put('payment_session_data', $user_data);
        echo json_encode("1");
       }
       else {
        echo json_encode("0");
       }
    }
    public function dashboard (){
        if(session('payment_session_data.sub_id')=="")
        {
            return redirect()->intended(url('/payment'));
        }
        $results=[];
        $adminuser= Subscription::where('id',session('payment_session_data.sub_id'))->first();
        $allUsers = CompanyMaster::where('company_name',$adminuser->company_name)->first();
        session()->put('payment_session_data.cmyname', $adminuser->company_name);
       if(isset($allUsers))
       {
        session()->put('payment_session_data.cmyid', $allUsers->company_id);
       
        $trans= Transaction::where('company_id',session('payment_session_data.cmyid'))
        ->orderBy('trans_id','DESC')->first();
        $recurring_date;
      if(isset($trans->sub_plan))
      {
        if($trans->sub_plan=="m")
        {
            $recurring_date=date('Y-m-d H:i:s', strtotime($trans->razor_created. ' + 30 days'));
        }
        else {
            $recurring_date=date('Y-m-d H:i:s', strtotime($trans->razor_created. ' + 365 days'));
        }
    
        $licence= Recurring::where('company_id',session('payment_session_data.cmyid'))
        ->where('status',"=" ,'Paid')
        ->orderby('recurring_id','desc')
        ->first();
        $amount = Recurring::selectRaw('sum(amount) as amount')->where('company_id',session('payment_session_data.cmyid'))
        ->where('status',"=" ,'Pending')
        ->first();
    }
       //var_dump($licence);
return view('admin.payment.dashboard',['allUsers'=>$allUsers,"amount"=>$amount,'licence'=>$licence]);
}
else {
        return view('admin.payment.addCompany',['adminuser'=>$adminuser,"amount"=>$amount]);
}
    }
    public function create_cmy(){
        if(session('payment_session_data.sub_id')=="")
        {
            return redirect()->intended(url('/payment'));
        }
        $adminuser= Subscription::where('id',session('payment_session_data.sub_id'))->first();
        return view('admin.payment.addCompany',['adminuser'=>$adminuser]);
    }

    public function editcmy($id){
        if(session('payment_session_data.sub_id')=="")
        {
            return redirect()->intended(url('/payment'));
        }
        $editModeData =CompanyMaster::FindOrFail($id);
        $userList = User::where('company_id', $editModeData->company_id)->first();

        $data = [
            'userList'          =>$userList,
            'company'          =>$editModeData,
        ];        

        //var_dump( $userList->user_name);exit;
        return view('admin.payment.editCompany',$data);
    }
    public function add_store(Request $request){

      
        $file 	= $request->file('attach_file');
        $allUsers = User::where('user_name', $request->user_name)->get();
        $input = $request->all();
        if(count($allUsers)>=1)
        {
            return back()->with('error', 'User name already exist please try again');
        }
        if($file){
            $fileName = md5(str_random(30).time().'_'.$request->file('attach_file')).'.'.$request->file('attach_file')->getClientOriginalExtension();
            $request->file('attach_file')->move('uploads/company_logo/',$fileName);
            $input['company_logo'] = $fileName;
           // echo $input['company_logo']; exit;
        }
        try{
           
         //   $input = $request->all();
         //Insert into Company Master
         $input['status']=0;
            $parentData=CompanyMaster::create($input);
          
            $employeeAccountDataFormat  = RazorpayController::makeEmployeeAccountDataFormat($request->all());
            //User table insertion
            $employeeAccountDataFormat['company_id'] = $parentData->company_id;
            $employeeAccountDataFormat['user_name']=$employeeAccountDataFormat['user_name'].$request->company;
            session()->put('payment_session_data.cmyid', $parentData->company_id);
            session()->put('payment_session_data.cmyname', $parentData->company_name);
            $parent = User::create($employeeAccountDataFormat);
            $allUsers = User::where('company_id', $parentData->company_id)->first();


            //insert Employee Table

            $results = Employee::orderBy('employee_id', 'DESC')->first();
                $finger_id= $results->finger_id+1;
            $test = DB::insert("insert into employee(user_id,first_name,company_id,email,finger_id)values(?,?,?,?,?)",
            [$allUsers->user_id,"$allUsers->user_name","$parentData->company_id","$request->company_email",$finger_id]);
            $bug = 0;
        }
        catch(\Exception $e){
            echo $e->getMessage();exit;
        $bug = 1;
        }

        if($bug==0){
         return redirect('payment/dashboard')->with('success', 'Company added successfully saved. Please login again ');

        } else {
           return redirect('payment/dashboard')->with('error', 'Something error found !, Please try again.');
        }
    }
    public function update(Request $request){

        $file 	= $request->file('attach_file');
        $data =CompanyMaster::FindOrFail( $request->id);
        
        $input = $request->all();
        if($file){
            $fileName = md5(str_random(30).time().'_'.$request->file('attach_file')).'.'.$request->file('attach_file')->getClientOriginalExtension();
            $request->file('attach_file')->move('uploads/company_logo/',$fileName);
            $input['company_logo'] = $fileName;
           // echo $input['company_logo']; exit;
        }
        try{
            $id=$data->company_id;
            $allUsers = User::where('company_id', $data->company_id)->first();
            if($allUsers->password==$request->password)
            {
               // var_dump('UPDATE user SET user_name='."'".$request->user_name."'".'WHERE user_name ='."'".$request->user."'");exit;
                $test = DB::update(DB::raw('UPDATE user SET user_name='."'".$request->user_name."'".',status='."'".$request->status."'" .'WHERE user_name ='."'".$request->user."'"));
            }
            else {
                $password=Hash::make($request->password);
                $test = DB::update(DB::raw('UPDATE user SET user_name='."'".$request->user_name."'".',password='."'".$password."'" .',status='."'".$request->status."'" .'WHERE user_name ='."'".$request->user."'"));
            }
            
           
            $data->update($input);
            $bug = 0;
        }
        catch(\Exception $e){
            echo $e;exit;
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return redirect('payment/dashboard')->with('success', 'Company updated successfully');
   
           } else {
              return redirect('payment/dashboard')->with('error', 'Something error found !, Please try again.');
           }
    }
    public function transctionhistroy(Request $request)
    {
        if(session('payment_session_data.sub_id')=="")
        {
            return redirect()->intended(url('/payment'));
        }
          if(session('payment_session_data.cmyid')=="")
        {
            return redirect()->intended(url('/payment/addcmy'));
        }
        $startDate=dateConvertFormtoDB($request->from_date);
        $endDate=dateConvertFormtoDB($request->to_date);

        		
        $results = Transaction::where('company_id',session('payment_session_data.cmyid'))
        ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
        ->orderBy('trans_id','DESC')->get();
       // var_dump($results);
        return view('admin.payment.tranactionhistory',['results'=> $results,'form_date'=> ($request->from_date),'to_date'=> ($request->to_date)]);

    }
    public function recurringhistroy(Request $request)
    {
        if(session('payment_session_data.sub_id')=="")
        {
            return redirect()->intended(url('/payment'));
        }
        if(session('payment_session_data.cmyid')=="")
        {
            return redirect()->intended(url('/payment/addcmy'));
        }
        $trans= Transaction::where('company_id',session('payment_session_data.cmyid'))
        ->orderBy('trans_id','DESC')->first();
        // if(isset($trans)
        // if($trans->sub_plan=="m")
        // {
        //     $recurring_date=date('Y-m-d', strtotime($trans->razor_created. ' + 30 days'));
        // }
        // else {
        //     $recurring_date=date('Y-m-d', strtotime($trans->razor_created. ' + 365 days'));
        // }
        		
        $results = Recurring::where('company_id',session('payment_session_data.cmyid'))
        ->where('date','>=',date('Y-m-d H:i:s'))
        ->orderBy('recurring_id','DESC')->get();

       //var_dump($recurring_date);
        return view('admin.payment.recurringpayment',['results'=> $results,'form_date'=> ($request->from_date),'to_date'=> ($request->to_date)]);

    }
    public function viewinvoice($recurring_id)
    {
        if(session('payment_session_data.sub_id')=="")
        {
            return redirect()->intended(url('/payment'));
        }
        $results =Recurring::FindOrFail($recurring_id);
        $company =CompanyMaster::where('company_id',session('payment_session_data.cmyid'))->first();
        $transaction =Transaction::where('trans_id', $results->trans_id)->first();

        //    var_dump($company);

        return view('admin.payment.viewinvoice',["results"=>$results,"company"=>$company,'transaction'=> $transaction]);

    }
 
    public function makeEmployeeAccountDataFormat($data,$action = false){
        $employeeAccountData['role_id']     = $data['role_id'];
        if($action != 'update'){
            $employeeAccountData['password']    = Hash::make($data['password']);
        }
        $employeeAccountData['user_name']   = $data['user_name'];
        $employeeAccountData['status']      = $data['status'];
        $employeeAccountData['created_by']  =session('payment_session_data.sub_id');
        $employeeAccountData['updated_by']  =session('payment_session_data.sub_id');

        return $employeeAccountData;
    }
    public function logout(){
        session()->put('payment_session_data.sub_id', "");
        return redirect(url('/payment'))->with('success','logout successful ..!');
    }
    function recurring($n) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
     
        for ($i = 0; $i < $n; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomString .= $characters[$index];
        }
     
        return $randomString;
    }
    public function encrypt($plainText, $key)
    {
        $key = $this->hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        $encryptedText = bin2hex($openMode);
        return $encryptedText;
    }
    public function decrypt($encryptedText, $key)
    {
        $key = $this->hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $encryptedText = $this->hextobin($encryptedText);
        $decryptedText = openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        return $decryptedText;
    }

    /**
     * Padding function
     * @param $plainText string
     * @param $blockSize integer
     * @return string
     */
    public function pkcs5_pad($plainText, $blockSize)
    {
        $pad = $blockSize - (strlen($plainText) % $blockSize);
        return $plainText . str_repeat(chr($pad), $pad);
    }

    /**
     * Function to convert hexadecimal to binary
     * @param $hexString
     * @return string
     */
    public function hextobin($hexString)
    {
        $length = strlen($hexString);
        $binString = "";
        $count = 0;
        while ($count < $length) {
            $subString = substr($hexString, $count, 2);
            $packedString = pack("H*", $subString);
            if ($count == 0) {
                $binString = $packedString;
            } else {
                $binString .= $packedString;
            }

            $count += 2;
        }
        return $binString;
    }
}



?>