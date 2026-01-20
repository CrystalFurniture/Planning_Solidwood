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


$fp = fopen('handler/count.txt', 'c+');
flock($fp, LOCK_EX);

$count = (int)fread($fp, filesize('handler/count.txt'));
ftruncate($fp, 0);
fseek($fp, 0);
fwrite($fp, $count + 1);

flock($fp, LOCK_UN);
fclose($fp);
$variable_from_file = (int)file_get_contents('handler/count.txt');

$genrate_num = (int)file_get_contents('handler/count.txt');
$genrate_num = "_".$genrate_num;

global $uploadFilePath;
$target_dir = "/srv/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
// Check if image file is a actual image or fake image
if(isset($_POST["submit"]))
{
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "Sorry, file already exists.";
        $uploadOk = 0;
    }
    if ($uploadOk == 1)
    {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
        {
            $path = $target_file;
            $my_array = array();
            $i = 1 ;
            $objPHPExcel = PHPExcel_IOFactory::load($path);
            foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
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

//  print_r($my_array); 

            $myerr = "";

            $index = 1 ;


            $objPHPExcel = new PHPExcel();
            $objPHPExcel->getProperties()->setCreator("Tacktile System")
                ->setLastModifiedBy("Tacksys")
                ->setTitle("Sticker Excel Document")
                ->setSubject("Sticker xls")
                ->setDescription("Document for sticker excel,generated using PHP classes.")
                ->setKeywords("office PHPExcel php")
                ->setCategory("Sticker file");


            foreach ($my_array as $key => $value)
            {
                if($key > 2 )
                {  /*----------  start key condition here ---------------*/


                    $UNIX_DATE = ($value[0] - 25569) * 86400;
                    $ord_date = gmdate("m/d/Y", $UNIX_DATE);

                    for ($i=1; $i <= $value[5] ; $i++) {




                        $objPHPExcel->setActiveSheetIndex(0)
                            ->setCellValue('A'.$index, 'Seller')
                            ->setCellValue('B'.$index, 'CRYSTAL FURNITURE INDUSTRIES')
                            ->setCellValue('C'.$index, 'Order Date')
                            ->setCellValue('D'.$index, $ord_date);
                        $index = $objPHPExcel->getActiveSheet()->getHighestRow()+1;

                        $objPHPExcel->getActiveSheet()->SetCellValue('A'.$index, 'PO NO#');
                        $objPHPExcel->getActiveSheet()->SetCellValue('B'.$index, $value[2]);

                        $index = $objPHPExcel->getActiveSheet()->getHighestRow()+1;

                        $objPHPExcel->getActiveSheet()->SetCellValue('A'.$index, 'Customer');
                        $objPHPExcel->getActiveSheet()->SetCellValue('B'.$index, $value[7]);

                        $index = $objPHPExcel->getActiveSheet()->getHighestRow()+1;

                        $objPHPExcel->getActiveSheet()->SetCellValue('A'.$index, 'OrderNo');
                        $objPHPExcel->getActiveSheet()->SetCellValue('B'.$index, 'Pepperfry Sku');
                        $objPHPExcel->getActiveSheet()->SetCellValue('C'.$index, 'Product name');
                        $objPHPExcel->getActiveSheet()->SetCellValue('D'.$index, 'Vendor Sku');
                        $objPHPExcel->getActiveSheet()->SetCellValue('E'.$index, 'QTY');
                        $objPHPExcel->getActiveSheet()->SetCellValue('F'.$index, 'Box');

                        $index = $objPHPExcel->getActiveSheet()->getHighestRow()+1;

                        $objPHPExcel->getActiveSheet()->SetCellValue('A'.$index, substr($value[1],0,stripos($value[1], "-")));
                        $objPHPExcel->getActiveSheet()->SetCellValue('B'.$index, $value[1]);
                        $objPHPExcel->getActiveSheet()->SetCellValue('C'.$index, $value[4]);
                        $objPHPExcel->getActiveSheet()->SetCellValue('D'.$index, $value[4]);
                        $objPHPExcel->getActiveSheet()->SetCellValue('E'.$index, $value[3]);
                        $objPHPExcel->getActiveSheet()->SetCellValue('F'.$index, $i ."of". $value[5]);

                        $index = $objPHPExcel->getActiveSheet()->getHighestRow()+2;
                    } /* -----    end of inner loop         -----------*/





                } /*----------  end of key condition here ---------------*/

                $index++;

                /* ------------------     End of Loop block         ----------------------*/
            }

            $objPHPExcel->getActiveSheet()->setTitle('Simple');
            $objPHPExcel->setActiveSheetIndex(0);

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
            chmod(__FILE__, 0755);

            $objWriter->save(str_replace('sticker.php',
                "sticker_files/sticker".$genrate_num.".xls",__FILE__));

            $myerr = "sticker".$genrate_num.".xls";

        }

    }

//echo "uploaded = ". $target_file;   

//move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file."/backup");
//rename($target_file, 'backup/abc'.$index.'.xls');

    unlink($target_file);


}


?>



<!DOCTYPE html>
<html>
<head>
    <title>Crystal Furniture</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/sticker.css">
    <link rel="stylesheet" type="text/css" href="css/pop_up.css">

    <script src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    <style type="text/css">
        #check1{
            width: 250px;
            height: 50px;
        }
    </style>


    <script type="text/javascript">
        $(function() {

            /*    $.ajax({url:"handler/get_delete_sticker_file.php",type:"GET",success:function(result){
             // console.log(result);
             // $("#check").html(result);
             }});
             */

        });



        function my_function(arg)
        {  //console.log("dwld arg =" + arg);

            $.ajax({url:"db_handler/set_delete_plan_files.php",
                type:"POST",
                data : {
                    plan_file_name : arg,
                },

                success:function(result){
                    console.log("result abcd = "+result);
                    window.location.href = "download_sticker_file.php?filename="+arg;
                }
            });
        }








    </script>
    <style type="text/css">

        .edit_item_img{
            visibility: hidden;
        }

        #menu_id_11{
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
    <h3>Upload Sticker Order List
    </h3>


    <br><br>


    <div id="upload_form">
        <br><br>
        <form action="" method="post"  enctype="multipart/form-data" >

            <br>

            <table border="0" >
                <tr>
                    <td>
                        <input type="file" name="fileToUpload" id="fileToUpload">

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
            <table id="check1">
                <tr>
                    <td>
            <span  class="file_span_class" onclick="my_function('<?php echo $myerr;   ?> ')" id="my_msg"> 
              <?php echo $myerr; ?> </span>

                    </td>
                </tr>
            </table>

        </form>
    </div>
</div>
</body>
</html>
