<html>
    <head>
	    <title>Delete</title>
	</head>

    <body>
	<center>
     <hr/>
	       <h1>Student Phone book</h1>
	<hr/>
     <?php
	    include("dbconnection.php");
        $v_id = $_GET['idnumber'];
		
		$sql = "delete from tbl_stud where id='$v_id'";

		if ($con->query($sql) === TRUE) {
			echo "Record deleted successfully";
		} else {
			echo "Error deleting record: " . $con->error;
		}

		$con->close();
		
	
	 ?>
	<form action="index.php">
		<input type=submit value="Back">
	</form>
   </center>
   </body>
   
   
</html>
