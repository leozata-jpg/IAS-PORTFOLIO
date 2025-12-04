<html>
       <head>
	           <title>Update</title>
	   
	   </head>


        <body>
		<center>
		<hr/>
	       <h1>Student Phone book</h1>
	    <hr/>
		       <?php			   
			         $v_id = $_POST['txtid'];
			   	     $v_studentname = $_POST['txtsname'];
	                 $v_address = $_POST ['txtaddress'];
                     $v_contact = $_POST['txtcontact'];	   
					 
					 include("dbconnection.php");
					 $updatesql = "UPDATE tbl_stud SET student_name='$v_studentname', address='$v_address', contactno='$v_contact' WHERE id='$v_id'";
					 
				         if (mysqli_query($con, $updatesql)) 
					    {
                             echo "Record update successfully";
							
                        } 
							
						else {
                            echo "Error: " . $updatesql . "<br>" . mysqli_error($con);
                        } 

                    $con->close();
					 	 
			   ?>
			   
			    <h1><?php echo $v_studentname;   ?></h1>	
				<h1><?php echo $v_address;   ?></h1>	
				<h1><?php echo $v_contact;   ?></h1>	
				
				
				<form action="index.php">
		         <input type=submit value="Back">
	           </form>
		</center>
		</body>












</html>