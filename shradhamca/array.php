<html>
<body>
<h2>Student Name Array</h2>

<?php
$name=["shradha","liya","mariya","mia","ammu"];
$t=$name;
echo "<h3>DISPLAYING USING print_r()</h3>";
print_r($name);
echo "<br><br>";

echo "<h3>sorting using asort()</h3>";
asort($name);
print_r($name);
echo "<br><br>";

echo "<h3>sorting using arsort()</h3>";
arsort($name);
print_r($name);



?>
</body>
</html>