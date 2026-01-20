<!DOCTYPE html>
<html>
<head>
    <!-- <script type="text/javascript" src="js/jquery-1.10.2.js"></script>
     --><script type="text/javascript" src="jquery.js"></script>

    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <script type="text/javascript">

        $(document).ready(function() {

            $.ajax({url:"handler/print_log_file.php",type:"POST",success:function(result){
                console.log(result);
                $("#upload_form").html(result);

            }});

        });
    </script>


    <style type="text/css">
        #log_table{
            border: solid 1px #ddd;
            color: #666;
            font-size: 12px;
            width: 85%;
            font-family: lato;
            margin-left: 125px;
        }

        #log_table td{
            text-align: center;
        }

        #menu_id_6{
            background-color: #1AAE88;
        }

        .menu-items:hover{
            background-color: #1AAE88;
        }

    </style>

</head>
<body>

<?php include_once('LeftNavigation.php'); ?>


<div align = "center" id="containt">

    <br><br>

    <div id="upload_form">

    </div>

</div>

</body>
</html>
