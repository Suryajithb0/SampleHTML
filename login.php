<?php
$name = $_POST['uname'];
$pass = $_POST['pwd'];
$qr = "INSERT INTO students VALUES('$name','$pass')";
$con = mysql_connect("localhost","root","");
mysql_select_db("SJCD");
mysql_query($qr);
echo "Data inserted successfully.";
?>