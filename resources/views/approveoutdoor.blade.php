<div style="border:1px solid grey; padding:50px" >
<h2 >Outdoor Request {{  $status }}</h2>
<hr/> 
<p style=" font-size:14px">Hi {{  $name }}
<br><br/>
Your outdoor request has been {{  $status }}.
</p>
<h3>Outdoor  Details</h3>
<hr/>
<p style=" font-size:14px"><span style="font-style:bold">Request Date</span> : {{ $frmdate }}<br/><br/>
<span style="font-style:bold">Outdoor Date</span> : {{ $todate }}<br/><br/>
<span style="font-style:bold">Time</span> : {{ $miss_punch_in_time }}  to {{ $miss_punch_out_time }}<br/><br/>
<span style="font-style:bold">Reason/Purpose</span> : {{ $remarks }}.<br/><br/>
<span style="font-style:bold">Remark by reporting manager</span> : {{ $oremark }}<br/> 
</p>

</div>