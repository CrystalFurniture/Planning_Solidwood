<?php
/**
 * PHPExcel - Excel data import to MySQL database script example
 * ==============================================================================
 * 
 * @version v1.0: PHPExcel_excel_to_mysql_demo.php 2016/03/03
 * @copyright Copyright (c) 2016, http://www.ilovephp.net
 * @author Sagar Deshmukh <sagarsdeshmukh91@gmail.com>
 * @SourceOfPHPExcel https://github.com/PHPOffice/PHPExcel, https://sourceforge.net/projects/phpexcelreader/
 * ==============================================================================
 *
 */
 include('conn.php');
 include("includes/session.php"); 

	if(isset($_POST['submit'])){
		
		
	$updateQuery  =  mysqli_query($conn,"UPDATE plan_tbl SET priority='".$_POST['priority']."' WHERE plan_id='".$_POST['plan_id']."'");
	if($updateQuery)
	{
		$sucmsg	=	base64_encode(serialize("Priority updated successfully!"));
		header("Location:priority.php?sucmsg=$sucmsg");
		exit;
	}
	else
	{
		$errmsg	=	base64_encode(serialize("Error updating Priority ! Please Try Again"));
			header("Location:priority.php?errmsg=$errmsg");
		exit;
	}	

		
		
	}


?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Crystal Furniture</title>
	
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>

	  <link rel="stylesheet" type="text/css" href="css/jquery.dataTables.min.css">
	  <link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
	  <link rel="stylesheet" type="text/css" href="css/buttons.dataTables.min.css">

<style>


 /* Style the tab */
.tab {
  overflow: hidden;
  border: 1px solid #ccc;
  background-color: #f1f1f1;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #ccc;
}


.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-top: none;
}
table.dataTable {
    width: 100% !important;
}


</style>

	
</head>
  <body class="">
    <div class="page">
      <div class="page-main">

<!--- NAV BAR -->

<?php include 'nav.php'; ?>

<!--- NAV BAR END-->


	  <div class="my-3 my-md-5">
          <div class="container">
            <div class="page-header">
			  
			 <a href="index.php" >
			 <h1 class="page-title" style="padding-right: 20px;">
					<i class="fa fa-home" aria-hidden="true"></i>
              </h1>
			  </a>

              <h1 class="page-title">
                Change Priority
              </h1>
            </div>

				<div id="Unassigned"	>
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="unassign" data-page-length='100' >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Plan No</th>
                          <th>Priority</th>
                          <th>Action</th>
                          
                        </tr>
                      </thead>
                      <tbody>
					  <?php
					  $i = 1;
					  $result = mysqli_query($conn,"SELECT * FROM plan_tbl order by plan_id DESC");
						
						while ($sql = mysqli_fetch_array($result)) {
					?>
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $i++; ?></span>
                            </div>
                          </td>
						<form class="form-horizontal" method="POST" >
                          <td>
                             <div style="text-transform:Capitalize"><?php echo $sql["plan_num"] ?></div> 
							 
							 <input type="hidden" name="plan_id" value="<?php echo $sql["plan_id"] ?>" />
                          </td>
                          
                          
						   <td>
							  <div style="text-transform:Capitalize">
							  <span style="display: none;"><?= $sql['priority'] ?> </span>
							  
							  <select class="form-control" name="priority">
								<option value="0" <?php if ($sql['priority'] == 0) echo "selected='selected'";?>>High</option>
								<option value="1" <?php if ($sql['priority'] == 1) echo "selected='selected'";?> >Medium</option>
								<option value="2" <?php if ($sql['priority'] == 2) echo "selected='selected'";?> >Normal</option>
							  </select>
							</div>
                          </td>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <input class="btn btn-success" type="submit" name="submit" value="Update" >
                            </div>
                          </td>
						</form>

                        </tr>
						
						<?php } ?>

                      </tbody>
                    </table>
                  </div>
                </div>
 				</div>

			
            <div class="row row-cards row-deck">
          </div>
        </div>
      </div>

  
<script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.colVis.min.js"></script>
  
  

  <script>
 

 $(document).ready(function() {
    $('#unassign').DataTable( {
        dom: 'Bfrtip',
		"columnDefs": [
				{ "searchable": true
				}
			  ],
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [ 0, ':visible' ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 3 ]
                }
            }/* ,
            'colvis' */
        ]
    } );
} );


  </script>

  </body>
</html>
</html>