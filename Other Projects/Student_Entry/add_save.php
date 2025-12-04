<html>
       <head>
	           <title>Add Save</title>
	   
	   </head>


        <body>
        <center>
	  <hr/>
	       <h1>Student Phone book</h1>
	 
	   <hr/>	   
			<?php

				     $v_studentname = $_POST['txtsname'];
	                 $v_address = $_POST['txtaddress'];
                     $v_contact = $_POST['txtcontact'];
	                 include("dbconnection.php");
                     $insertsql = "INSERT into tbl_stud(student_name,address,contactno) VALUES('$v_studentname','$v_address','$v_contact')";

                     if (mysqli_query($con, $insertsql)) 
					    {
                             echo "New record added successfully";
							
                        } 
							
						else {
                            echo "Error: " . $insertsql . "<br>" . mysqli_error($con);
                        } 
			
		      mysqli_close($con);
		
		 ?>	
			    <h1><?php echo $v_studentname;   ?></h1>	
				<h1><?php echo $v_address;   ?></h1>	
				<h1><?php echo $v_contact;   ?></h1>	
				
				<form action="index.php">
		         <input type=submit value="Back">
	           </form>
		</center>
		</body>
