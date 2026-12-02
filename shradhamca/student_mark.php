<html>
<body bgcolor="lightblue"><center>
<form  method="post" action= "">
<h1>STUDENT GRADE CARD</h1>

<label>Name: </label>
<input type="text" name="name" ><br><br>
<label>subject 1 mark: </label>
<input type="text" name="m1" ><br><br>
<label>subject 2 mark: </label>
<input type="text" name="m2" ><br><br>
<label>subject 3 mark: </label>
<input type="text" name="m3" ><br><br>
<label>subject 4 mark: </label>
<input type="text" name="m4" ><br><br>
<label>subject 5 mark: </label>
<input type="text" name="m5" ><br><br>
<button type="submit" name="submit">CALCULATE</button>

<?php
if(isset($_POST['submit']))
{
  $name=$_POST['name'];
  $s1=(int)$_POST['m1'];
  $s2=(int)$_POST['m2'];
  $s3=(int)$_POST['m3'];
  $s4=(int)$_POST['m4']; 
  $s5=(int)$_POST['m5'];

   
$total=$s1+$s2+$s3+$s4+$s5;
$avg=$total/5;


if($avg>=90)
{
$grade="A+";
}
elseif($avg>=80)
{
$grade="A";
}
elseif($avg>=70)
{
$grade="B+";
}
elseif($avg>=60)
{
$grade="B";
}
elseif($avg>=50)
{
$grade="C+";
}
elseif($avg>=40)
{
$grade="C";
}
else{
$grade="FAIL";
}
echo "<h2>Result</h2>";
echo "Name: ".$name."<br>";
echo "Total Marks: ".$total."<br>";
echo "Average: ".$avg."<br>";
echo "Grade: ".$grade."<br>";


}
?>

</form>
</center>
</body>
</html>