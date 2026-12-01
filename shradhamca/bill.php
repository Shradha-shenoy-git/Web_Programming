<html>
<body>
  <form method="post"><center>
<h1>Electricity Bill Calculation</h1>
<bg color="yellow">
<table border=1>
<tr>
<th>UNIT</th>
<th>RATE</th>
</tr>
<tr>
<td>Upto 100</td>
<td>1.50</td>
</tr>
<tr>
<td>101-200</td>
<td>2.50</td>
</tr>
<tr>
<td>201-300</td>
<td>4.00</td>
</tr>
<tr>
<td>above 300</td>
<td>5.00</td>
</tr>
</table>

<label>Enter the consumption Unit</label>
<input type="number" name="cu">
<input type="submit" value="calculate">
<br><br>

<?php
if(isset($_POST['cu']))
{
	
$unit=$_POST['cu'];

if($unit<=100){
	$bill=$unit*1.50;
}
elseif($unit>=101 && $unit<=200){
	$bill=150+($unit-100)*2.50;}

elseif($unit>=201 && $unit<=300){
	$bill=400+($unit-200)*4.00;}

else {
	$bill=800+($unit-300)*5.00;}


	
echo "Total Units:$unit <br>";
echo "Electricity bill: $bill<br>";
}

?>
</center>
</form>
</body>
</html>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        