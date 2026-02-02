<style>
.verify-text {
    background-color: Green;
    color: #fff;
    padding: 3px;
    display: none;
    font-size: 16px;
}
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
  font-size:14px
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}
.btn-info {
    color: #fff;
    background-color: #17a2b8;
    border-color: #17a2b8;
    font-size: 14px;
}
/* mobile breakpoint end */
    </style>




<form method="post" name="customerData" action="https://test.ccavenue.com/transaction/transaction.do?command=initiateTransaction">
			<table width="40%" height="100" class="" id="customers">
            <input type="hidden" name="encRequest" value="{{$encRequest}}"/>
            <input type="hidden" name="access_code" value="{{$access_code}}"/>
				</tr>
				
				<tr>
					<td>Order Id	:</td><td>{{$order_id}}</td>
				</tr>
				<tr>
					<td>Amount	:</td><td>&#8377;{{$amount}}</td>
				</tr>
				<tr>
					<td>Currency	:</td><td>INR</td>
				</tr>
		     	
		        	<td></td><td><INPUT TYPE="submit" class="btn btn-info" value="Submit"></td>
		        </tr>
	      	</table>
	      </form>