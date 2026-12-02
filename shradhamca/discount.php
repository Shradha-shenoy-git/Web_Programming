<html>
<body bgcolor="pink">
<center>
<form method="post" action="">
<h1>Discount Calculator</h1>

<label>Name of the customer</label>
<input type="text" name="name" ><br><br>

<label>Amount</label>
<input type="text" name="amt" >

<button type="submit"  name="submit">submit</button>
</form>
</html>

<?php
if(isset($_POST['submit']))
{
	$name=$_POST['name'];
	$amt=$_POST['amt'];

if($amt>=10000)
{
$disc=$amt*20/100;
}
elseif($amt>=5000 && $amt<=9000)
{
$disc=$amt*10/100;
}
elseif($amt>=1000 && $amt<=4000)
{
$disc=$amt*5/100;
}
else{
   echo "No Discount";
}
$payable=$amt-$disc;

echo "<h2>Bill Details</h2>";
echo "Customer Name:".$name ."<br>";
echo "Purchase amount: ".$amt. "<br>";
echo "Discount amount:".$disc."<br>";
echo "Amount to be paid:".$payable."<br>";
}
?>
</form>
</center>
</body>
</html>

