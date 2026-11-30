<html>
<head>
<title>cricketers Details</title>
</head>
<body>
<h2>List of cricket players</h2>
<?php
$cricketers=array("Virat Kohli","Rohit Sharma","Shubman Gill");
echo "<table border=1>";
echo "<tr>";
echo "<th>Sl.No: </th>";
echo "<th>Name:</th>";
echo "</tr>";
for($i=0;$i<count($cricketers);$i++)
{
echo "<tr>";
echo "<td>".($i+1)."</td>";
echo "<td>".$cricketers[$i]."</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>

