<div style="border:1px solid grey; padding:50px" >
<h2 >Leave Request {{  $status }}</h2>
<hr/> 
<p style=" font-size:14px">Hi {{  $name }}
<br><br/>
Your leave request has been {{  $status }}.
</p>
<h3>Leave Request Details</h3>
<hr/>
<p style=" font-size:14px"><span style="font-style:bold">From Date</span> : {{ $frmdate }}<br/><br/>
<span style="font-style:bold">To Date</span> : {{ $todate }}<br/><br/>
<span style="font-style:bold">Duration</span> : {{ $duration }} day<br/><br/>
<span style="font-style:bold">Approved By</span> :{{ $appdis }}<br/><br/>
<span style="font-style:bold">Leave Request Type</span> : {{ $leave_name }}<br/><br/>
<span style="font-style:bold">Reason</span> : {{ $purpose }}.<br/><br/>
<span style="font-style:bold">Remark</span> : {{ $remark }}<br/> 
</p>

</div>