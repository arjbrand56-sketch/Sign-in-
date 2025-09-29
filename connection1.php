


<?php

$servername="localhost";
$username="root";
$pass="";
$dataname="form1";
$connected=mysqli_connect($servername,$username,$pass,$dataname);
if($connected){
    echo "";
}else{
    echo "Disocnnected!";
}



?>