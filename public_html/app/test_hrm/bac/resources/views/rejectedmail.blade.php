<div style="border:1px solid grey;  padding:50px" >
<h2 style="border-bottom:1px solid grey" >Leave Request {{  $status }}</h2>
<p style=" font-size:14px">Hi {{  $name }}
<br><br/>
Your leave request has been Rejected.
<h3 style="border-bottom:1px solid grey">Leave Request Details</h3>

<p style=" font-size:14px"><span >From Date</span> : {{ $frmdate }}<br/>
<span style="font-style:bold">To Date</span> : {{ $todate }}<br/><br/>
<span style="font-style:bold">Duration</span> : {{ $duration }} day<br/><br/>
<span style="font-style:bold">Rejected By</span> :{{ $appdis }}<br/><br/>
<span style="font-style:bold">Leave Request Type</span> : {{ $leave_name }}<br/><br/>
<span style="font-style:bold">Reason</span> : {{ $purpose }}.<br/><br/>
<span style="font-style:bold">Reject Reason</span> : {{ $remark }}<br/> 
</p>

</div>