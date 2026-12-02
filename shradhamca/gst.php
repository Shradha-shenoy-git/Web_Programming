<html>
<body bgcolor="green">
<center>
<form method="post" action="">
<h1>GST Calculator</h1>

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

if($amt>=1000)
{
$gst=$amt*20/100;
}
elseif($amt>=500 && $amt<1000)
{
$gst=$amt*10/100;
}
elseif($amt>=100 && $amt<500)
{
$gst=$amt*5/100;
}
else{
   echo "No GST Applied";
$gst=0;
}
$payable=$amt+$gst;

echo "<h2>Bill Details</h2>";
echo "Customer Name:".$name ."<br>";
echo "Purchase amount: ".$amt. "<br>";
echo "GST amount:".$gst."<br>";
echo "Amount to be paid:".$payable."<br>";
}
?>
</form>
</center>
</body>
</html>

