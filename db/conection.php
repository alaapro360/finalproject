<?php
//connect to database
//('database Type:host=localost;dbname=',user,password)

$dns='mysql:host=localhost;dbname=e_learning';
$user='root';
$pass='';
$option=array(
    PDO::MYSQL_ATTR_INIT_COMMAND =>'SET NAMES utf8',
);
try{
//echo 'conection susessfuly';
$con=new PDO($dns,$user,$pass,$option);

}
catch(PDOException $e)
{
    echo $e->getMessage();
}


?>