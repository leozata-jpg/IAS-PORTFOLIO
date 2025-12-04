<html>
    <head>
	    <title>Edit View</title>
	</head>

    <body>
	<center>
	<hr/>
	       <h1>Student Phone book</h1>
	<hr/>
     <?php
	    include("dbconnection.php");
        $v_id = $_GET['idnumber'];
		
		$retrivesql = "SELECT * from tbl_stud where id='$v_id'";
        $result = $con->query($retrivesql);
		 
		 while($row = mysqli_fetch_array( $result )) 
		 {
			 $v_id = $row['id'];
			 $v_student = $row['student_name'];
		     $v_address = $row['address'];
			 $v_contact = $row['contactno'];
			 
		 }

	
	 ?>
	  <form action="edit_save.php" method=POST>
	 
	     <table border="1">
		 
		 	    <tr>  
					<th>ID:</th>
					<td><input type="hidden"  name="txtid"  value="<?php echo $v_id ?>"><?php echo $v_id ?></td>
			   </tr>
			    <tr>
					<th>Student Name:</th>
					<td><input type="text" name="txtsname" value="<?php echo $v_student ?>"></td>
			   </tr>
			   <tr>
				    <th>Address:</th>
					<td><input type="text" name="txtaddress" value="<?php echo $v_address ?>"></td>
				</tr>
				<tr>
				<th>Contact Number:</th>
				     <td><input type="text" name="txtcontact" value="<?php echo $v_contact ?>"></td>
				</tr>
						   
				<tr>
					<td></td>
				    <td><input type="submit" value="Update Record"></td>
			    </tr>
	    </table>
	 
	 </form>
	 
	 
	 
	 
	 
	 
	 
	 
	 
	<form action="index.php">
		<input type=submit value="Back">
	</form>
   </center>
   </body>
   
   
</html>