@extends('admin.master')
@section('content')
@section('title','Salary Slip')



<style>
@media print
{
.noprint {display:none;}
}

body{  -webkit-print-color-adjust: exact !important;
}


}
tr td {
    color: black !important;
    padding: 0px 10px;
}
.div2
{
	border: 2px #000 solid;
    background-color:#fff";
	width:auto;
}
	.present{
		color: #7ace4c;
		font-weight: 700;
		cursor: pointer;
	}
	.absence{
		color: #f33155;
		font-weight: 700;
		cursor: pointer;
	}
	.leave{
		color: #41b3f9;
		font-weight: 700;
		cursor: pointer;
	}
	.bolt{
		font-weight: 700;
	}
	.normal{
		font-weight: Normal;
		
	}
	h3 {
    line-height: 10px;
    font-size: 17px;
}
</style>
<script>
    jQuery(function (){
        $("#attendanceSummaryReport").validate();
    });
	//window.print();
</script>
<div class="container-fluid">
	
<?php 
$totalDays = 0;
?>

	
						<div class="div2" style="border: 1px #000 solid;
    background-color:#fff">
					<table align="center" >
				<tr><td>			
					<h2 class='bolt' style="text-align:center;m"><img src='{{ asset("uploads/company_logo/".$printHead->company_logo) }}'/><br>{{$printHead->company_name}}</h2>
					<h4 class='bolt' style="text-align:center;m">{!!$printHead->address!!}</h4>
							</td></tr>
							</table>
								<div class="col-sm-12" style="border-bottom: 1px #000 solid;color:#fff">
								</div>
							<table align="center" >
				<tr><td>
						
						<h3 style="text-align:center;" class='bolt' id='tbl1'>Pay Slip {{date('M-Y',strtotime($month))}}</h3>
						</td></tr>
							</table>
							<div class="col-sm-12" style="border-bottom: 1px #000 solid;color:#fff">
								</div>
						<table align="center" >
				<tr><td>
						
						@foreach($results as $key => $value)
						<div class="col-sm-12" style=" solid;color:#fff">
						
						<h3 style="text-align:left;color:#000;padding-left: 33px;text-align:center;font-weight:bold">{{$key}}</h3>
						
					</td></tr>
							</table>
						<div style=";border-bottom:1px solid #000 ;text-align:center">
							</div>
						
						<table   align="center">
						<tr>
					<td class="col-sm-2 bolt" style="text-align:center">
					Emp_Code<br/>
						<span class="normal"style="text-align:center">{{$value[0]['emp_code']}}</span>
							</td>
												<td class="col-sm-2 bolt" style="text-align:center">

					Date of Joining
<br/>
						<span class="normal"style="text-align:center">{{date('d-m-Y',strtotime($value[0]['doj']))}}</span>
							</td>
												<td class="col-sm-2 bolt" style="text-align:center">

					Designation
<br/>
						<span class="normal"style="text-align:center">{{$value[0]['designation_name']}}</span>
							</td>
												<td class="col-sm-2 bolt" style="text-align:center">

					Department
<br/>
						<span class="normal"style="text-align:center">{{$value[0]['department_name']}}</span>
							</td>
							</tr>
							<tr>
								
					</tr>	
					
							<tr  style="margin-top:2px" >
							<br>
								<td class="col-sm-2 bolt" style="text-align:center">
					Payment Mode
					<br/>
						<span class="normal"style="text-align:center">Bank Transfer</span>

							</td>
												<td class="col-sm-2 bolt" style="text-align:center">

					Bank Name<br/>
					<span class="normal"style="text-align:center">{{$value[0]['bank_name']}}</span>

							</td>
												<td class="col-sm-2 bolt" style="text-align:center">

					Account Number<br/>
<span class="normal"style="text-align:center">{{$value[0]['account_number']}}</span>

							</td>
							<td class="col-sm-2 bolt" style="text-align:center">
					PAN Number
<br/>
<span class="normal"style="text-align:center">{{$value[0]['pan_number']}}</span>

							</td>
							</tr>
							</table>
							<table  align="center">
							<tr>

							<div style=";border-bottom:1px solid #000 ;text-align:center">
							</div>
	</tr>
			<table align="center" >
				<tr><td>

	
	<h3 style="text-align:center;font-weight:bold" class="bolt" id='tbl1'>Salary Detail</h3>

						</td>
					</tr>
					
					</table>
					<div style=";border-bottom:1px solid #000 ;text-align:center">
							</div>
							
				<table align="center" >	
	<tr >
	
			@php
										$sl = null;
										$totalPresent = 0;
										$totalab = 0;
										$totalGovDayWorked = 0;
										$totalleave= 0;
										$leaveData = [];
										$weekoff =0;
										$totalCol = 0;
										$gross_salary=0;
										$basic=0;
										$hra=0;
										$Conveyance=0;
										$uniform_allowance=0;
										$car_Maintenance_allowance=0;
										$mobile_internet_allowance=0;
										$special_allowance=0;
										$medical_allowance=0;
										$netpay=0;
										$pf=0;
										$esic=0;
										$pfc=0;
										$esicc=0;
										$ctc=0;
										$totaldd=0;
									@endphp
	@foreach($value as $v)
												@php
												
												//var_dump($v);
														if($sl == 1){
                                                 			$totalCol ++;
                                                 		}
                                                        if($v['attendance_status'] == 'present'){
                                                            if($v['gov_day_worked'] == 'yes'){
                                                                $totalGovDayWorked++;
                                                            }
                                                            $totalPresent++;
                                                           
                                                        }elseif($v['attendance_status'] == 'absence'){
															$totalab++;
                                                          
                                                        }elseif($v['attendance_status'] == 'leave'){
                                                            
															$totalleave++;
                                                            
                                                        }
														 elseif($v['attendance_status'] == 'holiday'){
                                                            
															$weekoff++;
                                                            
                                                        }
														
														
											@endphp
											@endforeach
											
											<?php 
											//var_dump($weekoff);
											$totaldd=$totalPresent+$totalleave+$weekoff;
											$salary=$value[0];
											?>
							<td class="col-sm-2 bolt" style="text-align:center">
					Month Days<br/>
					<?php $totalDays=0;?>
				@foreach($monthToDate as $head)
										
										<?php $totalDays++; ?>
												@endforeach
												<span class="normal">{{$totalDays}}	</span>			
							</td>
							<td class="col-sm-2 bolt" style="text-align:center">
					Working Days<br>
					<span class="normal" style="text-align:center">{{$totalPresent}}</div>
							
							</td>
							<td style="text-align:center" class="col-sm-2 bolt" >
					Loss of Pay<br>
					<span class="normal"style="text-align:center">{{$totalab}}</span>

							</td>
							<td  style="text-align:center" class="col-sm-2 bolt" >
					Paid Days<br/>
					<span class="normal"style="text-align:center">{{$totaldd}}</span>


							</td>
							
						</tr>
						
							<tr>
							
	</table>
	<div style=";border-bottom:1px solid #000 ;text-align:center">
	</div>
	
											<?php
											
											
											?>
												<div class="row" style="margin-top:10px;">
												<div class="col-sm-4 bolt" >
							
													<table style="text-align:center;float:left;margin-left: 48px;" align="center">
													<tr><th><u>PARTICULARS</u></th><td><u>EARNED</u></td></tr>
								<tr><th>@lang('salary_sheet.basic_salary') </th><td><?php  if(isset($salary['basic_salary'])){ 
									$basic=round($salary['basic_salary']/$totalDays*$totaldd);
									echo "&#8377;".$basic;
							}
											?></td></tr>
											
											
								<tr><th>@lang('salary_sheet.hra') </th><td><?php  if(isset($salary['hra'])){ 
									$hra=round($salary['hra']/$totalDays*$totaldd);
									echo "&#8377;".$hra;
							}
											?></td></tr>
							
							<tr><th>@lang('salary_sheet.Conveyance') </th><td><?php  if(isset($salary['Conveyance'])){ 
									$Conveyance=round($salary['Conveyance']/$totalDays*$totaldd);
									echo "&#8377;".$Conveyance;
							}
											?></td></tr>
											<tr><th>@lang('salary_sheet.uniform_allowance') </th><td><?php  if(isset($salary['uniform_allowance'])){ 
									$uniform_allowance=round($salary['uniform_allowance']/$totalDays*$totaldd);
									echo "&#8377;".$uniform_allowance;
							}
											?></td></tr>
												<tr><th>@lang('salary_sheet.mobile_internet_allowance') </th><td><?php  if(isset($salary['mobile_internet_allowance'])){ 
									$mobile_internet_allowance=round($salary['mobile_internet_allowance']/$totalDays*$totaldd);
									echo "&#8377;".$mobile_internet_allowance;
							}
											?></td></tr>
												<tr><th>@lang('salary_sheet.car_Maintenance_allowance') </th><td><?php  if(isset($salary['car_Maintenance_allowance'])){ 
									$car_Maintenance_allowance=round($salary['car_Maintenance_allowance']/$totalDays*$totaldd);
									echo "&#8377;".$car_Maintenance_allowance;
							}
											?></td></tr>
												<tr><th>@lang('salary_sheet.special_allowance') </th><td><?php  if(isset($salary['special_allowance'])){ 
									$special_allowance=round($salary['special_allowance']/$totalDays*$totaldd);
									echo "&#8377;".$special_allowance;
							}
											?></td></tr>
												<tr><th>@lang('salary_sheet.medical_allowance') </th><td><?php  if(isset($salary['medical_allowance'])){ 
									$medical_allowance=round($salary['medical_allowance']/$totalDays*$totaldd);
									echo "&#8377;".$medical_allowance;
							}
											?></td></tr>
											<tr><th>@lang('salary_sheet.education_allowance') </th><td><?php  if(isset($salary['education_allowance'])){ 
									$education_allowance=round($salary['education_allowance']/$totalDays*$totaldd);
									echo "&#8377;".$education_allowance;
							}
											?></td></tr>
												<tr><th></th><td><?php
							
											?></td></tr>
							<tr><th>@lang('salary_sheet.gross_salary') </th><td><?php  
							$gross_salary;
							if(isset($salary['gross_salary'])){ 
							$gross_salary=$basic+$hra+$Conveyance+$uniform_allowance+$mobile_internet_allowance+$car_Maintenance_allowance+$special_allowance+$medical_allowance+$education_allowance;
											echo "&#8377;".$gross_salary;
							
							}
											?></td></tr>
											
								</table>
								<div style='border-left: 2px #000 solid;height:240px;padding:10px;margin-left:30px; float:left'>
					



							</div>
								</div>
									<div class="col-sm-8 bolt" >
							<table style="margin-left:-20px">
							<tr>
							<th>EPFO</th>
							<td><?php 
$pf;	
if(isset($salary['provident_fund_d'])){
											
												// if($basic<15000)
														// {
															// $pf=$basic*.12;
														// }
														// else {
															// $pf=1800;
														// }
												echo "&#8377;".round($salary['provident_fund_d']);
}
												?></td>
							</tr>
							<tr>
							<th>ESIC</th>
							<td><?php 
$esic;	
if(isset($salary['esic_d'])){
											
												if($gross_salary<2100)
														{
															$esic=$gross_salary*.0075;
														}
														else {
															$esic=0;
														}
												echo "&#8377;".round($esic);
}
												?></td>
							</tr>
							<tr>
							<th>LWF</th>
							<td><?php if(isset($salary['labour_welfare_fund_d'])){
												
												
												echo "&#8377;".$salary['labour_welfare_fund_d'];
}
												?>
												
													
									<?php 
									
									?></td>
							</tr>
							<tr>
							<th>Total Deduction (B)</th>
							<td><?php 
							$dect=0;
							if(isset($salary['provident_fund_d'])){
									$dect=round($salary['provident_fund_d'])+round($esic)+$salary['labour_welfare_fund_d'];
									echo"&#8377;".$dect;
							}
									?></td>
							</tr>
								<tr>
							<th>Net Payable  (A-B)</th>
							<td><?php 
									
									$gross=$gross_salary-$dect;
									echo"&#8377;".$gross ?></td>
							</tr>
							<tr>
							<th>Net Payable (In Words)</th>
							<td></td>
							</tr>
							<tr>
							<td>		<?php
  /**
   * Created by PhpStorm.
   * User: sakthikarthi
   * Date: 9/22/14
   * Time: 11:26 AM
   * Converting Currency Numbers to words currency format
   */
$number = $gross_salary-$dect;
   $no = floor($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'one', '2' => 'two',
    '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
    '7' => 'seven', '8' => 'eight', '9' => 'nine',
    '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
    '13' => 'thirteen', '14' => 'fourteen',
    '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
    '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  echo  "Rupees ".$result;
 ?> </td>
							</tr>
							</table>
							
						</div>
							</div>
							
						
	<div class="col-sm-12 bolt" style='font-size:10px'>
	* This is computer generated statement, do not require signature

						@endforeach
						</div>	
						</div>
						</div>
						</div>
				
			
		</div>
	</div>
</div>
@endsection
<script>
function convertNumberToWords(amount) {
    var words = new Array();
    words[0] = '';
    words[1] = 'One';
    words[2] = 'Two';
    words[3] = 'Three';
    words[4] = 'Four';
    words[5] = 'Five';
    words[6] = 'Six';
    words[7] = 'Seven';
    words[8] = 'Eight';
    words[9] = 'Nine';
    words[10] = 'Ten';
    words[11] = 'Eleven';
    words[12] = 'Twelve';
    words[13] = 'Thirteen';
    words[14] = 'Fourteen';
    words[15] = 'Fifteen';
    words[16] = 'Sixteen';
    words[17] = 'Seventeen';
    words[18] = 'Eighteen';
    words[19] = 'Nineteen';
    words[20] = 'Twenty';
    words[30] = 'Thirty';
    words[40] = 'Forty';
    words[50] = 'Fifty';
    words[60] = 'Sixty';
    words[70] = 'Seventy';
    words[80] = 'Eighty';
    words[90] = 'Ninety';
    amount = amount.toString();
    var atemp = amount.split(".");
    var number = atemp[0].split(",").join("");
    var n_length = number.length;
    var words_string = "";
    if (n_length <= 9) {
        var n_array = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        var received_n_array = new Array();
        for (var i = 0; i < n_length; i++) {
            received_n_array[i] = number.substr(i, 1);
        }
        for (var i = 9 - n_length, j = 0; i < 9; i++, j++) {
            n_array[i] = received_n_array[j];
        }
        for (var i = 0, j = 1; i < 9; i++, j++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                if (n_array[i] == 1) {
                    n_array[j] = 10 + parseInt(n_array[j]);
                    n_array[i] = 0;
                }
            }
        }
        value = "";
        for (var i = 0; i < 9; i++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                value = n_array[i] * 10;
            } else {
                value = n_array[i];
            }
            if (value != 0) {
                words_string += words[value] + " ";
            }
            if ((i == 1 && value != 0) || (i == 0 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Crores ";
            }
            if ((i == 3 && value != 0) || (i == 2 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Lakhs ";
            }
            if ((i == 5 && value != 0) || (i == 4 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Thousand ";
            }
            if (i == 6 && value != 0 && (n_array[i + 1] != 0 && n_array[i + 2] != 0)) {
                words_string += "Hundred and ";
            } else if (i == 6 && value != 0) {
                words_string += "Hundred ";
            }
        }
        words_string = words_string.split("  ").join(" ");
    }
    return words_string;
}
</script>
<div class="noprint">
</div>


