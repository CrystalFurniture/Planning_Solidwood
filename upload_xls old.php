<?php
//include the following 2 files
error_reporting(0);
require 'Classes/PHPExcel.php';
require_once 'Classes/PHPExcel/IOFactory.php';

include_once('conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}

global $uploadFilePath;


$target_dir = "/srv/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
// Check if image file is a actual image or fake image

function reArrayFiles(&$file_post)
{

    $file_ary = array();
    $file_count = count($file_post['name']);
    $file_keys = array_keys($file_post);

    for ($i=0; $i<$file_count; $i++) {
        foreach ($file_keys as $key) {
            $file_ary[$i][$key] = $file_post[$key][$i];
        }
    }

    return $file_ary;
}




if(isset($_POST["submit"]))
{

    $fileToUpload_list = reArrayFiles($_FILES['fileToUpload']);

    if(count($fileToUpload_list))
    {
        foreach ($fileToUpload_list as $key => $file)
        {

            $target_dir = "uploads/";
            //  $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
            $target_file = $target_dir . $file['name'];
            $uploadOk = 1;
            $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);

            //s echo " target_file = $target_file";



            // Check if file already exists
            if (file_exists($target_file)) {
                echo "Sorry, file already exists.";
                $uploadOk = 0;
            }

            if ($uploadOk == 1)
            {

                // if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
                if (move_uploaded_file($file["tmp_name"], $target_file))
                {
                    $path = $target_file;
                    $my_array = array();
                    $i = 1 ;
                    $objPHPExcel = PHPExcel_IOFactory::load($path);
                    foreach ($objPHPExcel->getWorksheetIterator() as $worksheet)
                    {
                        $worksheetTitle     = $worksheet->getTitle();
                        $highestRow         = $worksheet->getHighestRow(); // e.g. 10
                        $highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
                        $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
                        $nrColumns = ord($highestColumn) - 64;

                        //echo "highestColumnIndex = " . $highestColumnIndex ;

                        for ($row = 1; $row <= $highestRow; ++ $row) {
                            for ($col = 0; $col < $highestColumnIndex; ++ $col) {
                                $cell = $worksheet->getCellByColumnAndRow($col, $row);
                                $val = $cell->getValue();
                                $dataType = PHPExcel_Cell_DataType::dataTypeForValue($val);
                                $my_array[$row][$col] = $val;
                            }
                        }
                    }

                    //print_r($my_array);

                    $myerr = "";
                    $tmp = array();
                    $index = 0 ;

                    foreach ($my_array as $key => $value)
                    {

                        //if ($key !==1 && $tmp != $my_array[$key][1])
                        $my_sql = "SELECT * FROM ".PRODUCT_NAME." WHERE prod_name= '".$my_array[$key][1]."'";
                        // echo $my_sql."<br>";

                        $result_row=$mysqli->query($my_sql);

                        if ($row = $result_row->fetch_array()) {
                            $my_newsql =  "SELECT * FROM ".PRODUCT_DETAILS." Where prod_description = '".addslashes($my_array[$key][6])."' AND prod_width = '".$my_array[$key][9]."' AND prod_length = '".$my_array[$key][10] ."' AND prod_detail_id = '".$row['prod_id']."'";
                            //echo "sql = ".$myerr;
                            $resultset=$mysqli->query($my_newsql);
                            if ($row = $resultset->fetch_array()) {

                                //$myerr = "Product available in database."  ;

                            }else
                            {
                                $rotate = 1;
                                if ($my_array[$key][13] == "Yes")
                                {
                                    $rotate = 0 ;
                                }
                                $material_name = str_replace(' ', '',$my_array[$key][12]);

                                $stmt = $mysqli->prepare("INSERT INTO ".PRODUCT_DETAILS."(prod_detail_id,prod_part_id,prod_sub_assembly,prod_item_desc,
                                prod_colour,prod_description,
                                prod_copies,prod_thick,prod_width,prod_length,prod_material_type,prod_material_name,prod_can_rotate,prod_banding)

                                VALUES ((SELECT prod_id FROM product_name WHERE prod_name = ?),?,?,?,?,?,?,?,?,?,?,?,?,?)");

                                $stmt->bind_param('ssssssssssssss', $my_array[$key][1],$my_array[$key][2],$my_array[$key][3],$my_array[$key][4],
                                    $my_array[$key][5],$my_array[$key][6],$my_array[$key][7],$my_array[$key][8],$my_array[$key][9],$my_array[$key][10]
                                    ,$my_array[$key][11],$material_name,$rotate,$my_array[$key][14]
                                );
                                $stmt->execute();
                                $myerr = "File data loaded in database successfully."  ;

                                /* ------------------     End of else block         ----------------------*/
                            }

                            /* ------------------     End of product name if block         ----------------------*/

                        }else
                        {


                            if ($my_array[$key][1] !== null )
                            {



                                if ($key !==1 && !in_array($my_array[$key][1],$tmp))
                                {
                                    // $sql="INSERT INTO product_name(prod_name) VALUES ('".$my_array[$key][1]."')";
                                    // mysql_query($sql);

                                    $sql ="INSERT INTO ".PRODUCT_NAME."(prod_name) VALUES('".$my_array[$key][1]."')";
                                    $result = $mysqli->query($sql);
                                    $tmp[$index] = $my_array[$key][1];

                                    $index++;
                                }
                                $rotate = 1;
                                if ($my_array[$key][13] == "Yes")
                                {
                                    $rotate = 0 ;
                                }
                                $material_name = str_replace(' ', '',$my_array[$key][12]);
                                $stmt = $mysqli->prepare("INSERT INTO ".PRODUCT_DETAILS."(prod_detail_id,prod_part_id,prod_sub_assembly,prod_item_desc,
    prod_colour,prod_description,
    prod_copies,prod_thick,prod_width,prod_length,prod_material_type,prod_material_name,prod_can_rotate,prod_banding) 
  VALUES ((SELECT prod_id FROM product_name WHERE prod_name = ?),?,?,?,?,?,?,?,?,?,?,?,?,?)");
                                $stmt->bind_param('ssssssssssssss', $my_array[$key][1],$my_array[$key][2],$my_array[$key][3],$my_array[$key][4],
                                    $my_array[$key][5],$my_array[$key][6],$my_array[$key][7],$my_array[$key][8],$my_array[$key][9],$my_array[$key][10]
                                    ,$my_array[$key][11],$material_name,$rotate,$my_array[$key][14]);
                                $stmt->execute();
                                $myerr = "File data loaded in database successfully."  ;
                            }

                        }


                        /* ------------------     End of Loop block         ----------------------*/
                    }


                    // echo " Data uploaded in database . <br/> " ;


                }

            }

//echo "uploaded = ". $target_file;   

//move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file."/backup");
//rename($target_file, 'backup/abc'.$index.'.xls');

        }

    }


    unlink($target_file);


}


?>



<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

    <script type="text/javascript">



    </script>


    <style type="text/css">
        #upload_form{
            width: 450px;
            height: auto;
            border: 1px solid #ccc;
            display: block;
            -webkit-box-shadow: 1px 1px 6px 0px rgba(0,0,0,0.50);
            -moz-box-shadow: 1px 1px 6px 0px rgba(0,0,0,0.50);
            box-shadow: 1px 1px 6px 0px rgba(0,0,0,0.50);
            margin-top: 55px;
            font-size: 14px;
            padding-bottom: 15px;
            margin-left: 50px;
            height: 250px;
        }

        #menu_id_3{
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
    <h3>Upload Product Excel File
    </h3>


    <br><br>


    <div id="upload_form">
        <br><br>
        <form action="" method="post"  enctype="multipart/form-data" >

            <br>

            <table border="0" >
                <tr>
                    <td>
                        <!--  <input type="file" name="fileToUpload" id="fileToUpload"> -->
                        <input type="file" name="fileToUpload[]" id="fileToUpload" multiple="true">

                    </td>
                </tr>

                <tr>
                    <td style="
        height: 50px;"></td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" value="Upload" name="submit">

                    </td>

                </tr>

            </table>
            <br>
            <span id="my_msg"> <?php echo $myerr;  unset($my_array); $my_array=array(); ?> </span>


        </form>
    </div>


</div>


</body>
</html>






