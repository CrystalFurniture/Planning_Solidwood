<?php
@session_start();

if(empty($_SESSION['login_user'])){
    
    $msg	=	base64_encode(serialize("Please Login To Access"));

    header("location:index.php?msg=$msg");
}


?>