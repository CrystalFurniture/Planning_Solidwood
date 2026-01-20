<?php 
//$file = file_get_contents("log_update.txt");
$fh = fopen("log_update.txt", 'r');
    $pageText = fread($fh, 25000);

    $option = "<tr>
<td> <span> Date And Time </span> </td>
<td> <span> Product Name </span> </td>
<td> <span> Item Name </span> </td>
<td> <span> Colour </span> </td>
  <td> <span>Part id </span> </td>
   <td> <span>Sub. Assembly </span> </td>
   <td> <span>Description </span> </td>
<td><span>Copies</span></td>
<td><span>Thick</span></td>
<td><span>Width</span></td>
<td><span>Length</span></td>
<td><span>Material Type</span></td>
<td><span>Material Name</span></td>
<td><span>Can Rotate</span></td>
<td><span>Banding</span></td>
</tr>";


    echo "<table border=\"1\" id=\"log_table\" >".$option.nl2br($pageText)."</table>" ;

    	
    	

	//explode("=",nl2br($pageText));

// print_r (explode("=",$file));

/*$handle = fopen("log_update.txt", "r");
if ($handle) {
    while (($line = fgets($handle)) !== false) {

    	//var_dump($line);


    	print_r(explode("=",$file));

    	echo "<br>";
        
    }
} else {
    // error opening the file.
} 
fclose($handle);
*/

 ?>