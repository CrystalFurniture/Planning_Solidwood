<?php
//error_reporting(0);
require_once "dbHandlerMysqli.php";
global $db;

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->getPlanList();

//print_r($data);

/*foreach ($data as $key => $value) {
    echo  $key ."<br>" ;
    $i= 0 ;
  foreach ($value as $key => $val) {
      echo  $val ."<br>" ;
   
  }
}
*/

?>
<!DOCTYPE html>
<html>
<head>
    <title>Crystal Furniture</title>

    <style type="text/css">

    </style>

    <script type="text/javascript" src="../js/jquery-1.10.2.js"></script>
    <script type="text/javascript" src="../js/get_edit.js"></script>

    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../css/bootstrap-responsive.css">
    <link rel="stylesheet" type="text/css" href="../css/bootstrap-responsive.min.css">
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../css/pop_up.css">
    <link rel="stylesheet" type="text/css" href="../css/order_module.css">
    <script src="../js/jquery-1.11.1.min.js"></script>
    <!--    <script src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"></script>-->


</head>
<body>


<?php include_once('../LeftNavigation.php'); ?>

<br/>
<center>
    <div id="navcontainer" class="groupSelectList" style="width:500px;" >
        <ul id="plan_layout_ul">
            <?php

            foreach ($data as $key => $value)
            {

            ?>

            <li class="plan_layout_li">
                <a class="plan_layout_a">
                    <?php echo $key ?>
                </a>
                <ul class="names">
                    <?php

                    foreach ($value as $plan) {

                        ?>



                        <li><a href="#">
                                <?php  echo $plan ; ?>
                            </a> </li>
                    <?php
                    }  // inner loop end here ?>

                </ul>

                <?php } // outer loop end here
                ?>

            </li>
        </ul>
    </div>
</center>





<script type="text/javascript">
    function my_function(arg)
    {// console.log("dwld arg =" + arg);
        alert("hi");
        window.location.href = "download.php?filename="+arg;
    }

    $(document).ready(function(){

    });​
</script>



</body>
</html>