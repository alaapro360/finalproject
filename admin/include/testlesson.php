<?php

require('../html/dbconnect.php');
$id=1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
//$id=1;

if(isset($_GET['con'],$_GET['id']))
                {
                    
                    $id=$_GET['id'];
                    echo $id;
                    $sql="select * from lessons where course_id=? and id=?" ;
                    $stm = $con->prepare($sql);
                    $stm->execute(array(2,$id));
                    if($stm->rowCount())
                    {
                        foreach ($stm->fetchAll() as $row) 
                    {
                    
                        $row=$stm->fetch() ;
                        $id = $row['id'];
                        $name = $row['name'];
                        $id=$row['id']+1 ;
                        //print_r($r[0]);
                    
                  
                
    


                
    ?>
    <?php
        echo $name;
            
    ?>
    <a href="testlesson.php?action=conn&id=<?php echo $id; ?>">go</a>
    <?php
    }}}
    ?>
</body>
</html>