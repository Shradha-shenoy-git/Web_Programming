<html>
<head>
<title>Attendence</title>
</head>
<body>
<table border=1>
<tr>
<th>ATTENDENCE PERCENTAGE</th>
<th>SCORE</th>
</tr>
<tr>
<td>91-100</td>
<td>8</td>
</tr>
<tr>
<td>87-90</td>
<td>7</td>
</tr>
<tr>
<td>83-86</td>
<td>5</td>
</tr>
<tr>
<td>79-82</td>
<td>3</td>
</tr>
<tr>
<td>75-78</td>
<td>1</td>
</tr>
</table>

<form method="Post" action="">
Name:<input name="name">
Percentage:<input name="percentage">
<button type="submit">SEND</button>
</form>

<?php
$name=$_POST['name']??"";
$attper=(int)($_POST['percentage']??"");
echo "Name:-".$name;
if($attper>=91)
{echo  "<br>".$attper."=Attendence marks 8 Marks";}
elseif($attper>=86&&$attper<=91)
{echo  "<br>".$attper."=Attendence marks 7 Marks";}
elseif($attper>=83&&$attper<=85)
{echo  "<br>".$attper."=Attendence marks 5 Marks";}
elseif($attper>=79&&$attper<=82)
{echo  "<br>".$attper."=Attendence marks 3 Marks";}
elseif($attper>=75&&$attper<=78)
{echo  "<br>".$attper."=Attendence marks 1 Marks";}
else
{echo "<br>".$attper."=Attendence mark 0 marks";}
?>
</body>
</html>




