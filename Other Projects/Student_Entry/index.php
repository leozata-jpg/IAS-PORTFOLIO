<html>
  <head>
      <title>View</title>
  </head>
   <?php
   
     include("dbconnection.php");
     $retrivesql = "SELECT * from tbl_stud";
     $result = $con->query($retrivesql);
   
   ?>
   
   
   
     <center>
	 <hr/>
	       <h1>Student Phone book</h1>
	 
	 <hr/>
       <table border="1">
                 <tr>
				      <th>No</th>
				      <th>Student Name</th>
					  <th>Address</th>
					  <th>Contactno</th>
					  <th colspan="2">Actions</th>
				 </tr>
				 
				 <?php
				  if ($result->num_rows > 0) {
				      while($row = mysqli_fetch_array( $result )) 
					   {
                        echo"   
						 <tr>
						       <td>$row[id]</td>
						       <td>$row[student_name]</td>
							   <td>$row[address]</td>
							   <td>$row[contactno]</td>
							   <td><a href=edit.php?idnumber=$row[id]>Edit</td>
							   <td><a href=delete.php?idnumber=$row[id]>Delete</td>
						 </tr>";

					   } 
					  
				  }
				 
				  mysqli_close($con);
				 ?>
				 
      </table>
	  
	 <form action="add.php">
		<input type=submit value="New">
	</form>
      </center>
   </body>


</html>