<html>
   <body>
      Part 1 </br> </br>
      <?php
         $marks = array( 
            "mohammad" => array (
               "physics" => 35,
               "maths" => 30,	
               "chemistry" => 39
            ),
            
            "qadir" => array (
               "physics" => 30,
               "maths" => 32,
               "chemistry" => 29
            ),
            
            "zara" => array (
               "physics" => 31,
               "maths" => 22,
               "chemistry" => 39
            )
         );
         print_r($marks);
         /* Accessing multi-dimensional array values */
         $keys = array_keys($marks);
         for($i = 0; $i < count($marks); $i++) {
             echo $keys[$i] . " Scored <br>";
                foreach($marks[$keys[$i]] as $key => $value) {
                    echo $key . " : " . $value . "\t";
                }
                echo "<br>";
                         
             
         }
         
         
       /*  echo "Marks for mohammad in physics : " ;
         echo $marks['mohammad']['physics'] . "<br />"; 
         
         echo "Marks for qadir in maths : ";
         echo $marks['qadir']['maths'] . "<br />"; 
         
         echo "Marks for zara in chemistry : " ;
         echo $marks['zara']['chemistry'] . "<br />"; */
      ?>
   
   </body>
</html>








 </br> </br>Part 2 </br> </br>
<?php

$array = array(
    array('name', 'age', 'gender' ),
    array('Ian', 24, 'male'),
    array('Janice', 21, 'female')
);

$fields = implode(', ', array_shift($array));

$values = array();
foreach ($array as $rowValues) {
    foreach ($rowValues as $key => $value) {
         $rowValues[$key] = mysql_real_escape_string($rowValues[$key]);
    }

    $values[] = "(" . implode(', ', $rowValues) . ")";
}

echo implode (', ', $values)


?>




 </br> </br>Part 3 </br>
<?php

$array = array(
    array(
	'name'=>'Ian',
	'age'=>24, 
	'gender'=>'male'),
    array(
	'name'=>'Janice', 
	'age'=>21, 
	'gender'=>'female')
);

//$fields = implode(',', array_shift($array));

$values = array();
 //$keys = array_keys($array);
    foreach ($array as $rowValues) {
       foreach ($rowValues as $key => $value) {
       echo $key . " : " . $value . "\t";
	   }

    $values[] = "(" . implode(', ', $rowValues) . ")";
	}

$result = implode (', ', $values);

echo $result;




		
		$somerar=15;

function ad_it () {

GLOBAL $somevar;

$somerar++ ;

echo "somerar is $somerar";

}

?>


<script>

var path = document.URL;
alert(path);
</script>