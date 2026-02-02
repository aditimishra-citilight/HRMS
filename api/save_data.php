<?php
 include "config.php";

 //$fileName = $_FILES["file"]["tmp_name"];
 $fileName = "insert_employee.csv";
	          // $cityid = strtoupper(mysqli_real_escape_string($mysqli, $_POST["cityname"]));     

    
   
        $file = fopen($fileName, "r");
		     
		
        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		//	var_dump($column);
			$role_id = (mysqli_real_escape_string($mysqli,$column[1]));     
			$company_id = (mysqli_real_escape_string($mysqli,$column[0]));     
            $created_by = (mysqli_real_escape_string($mysqli,$column[2]));     
            $user_name = (mysqli_real_escape_string($mysqli,$column[3]));    
            $password = password_hash(mysqli_real_escape_string($mysqli,$column[4]), PASSWORD_DEFAULT);      
            $first_name = (mysqli_real_escape_string($mysqli,$column[5]));    
            $last_name = (mysqli_real_escape_string($mysqli,$column[6]));    
            $email = (mysqli_real_escape_string($mysqli,$column[7]));    
            $dep = trim(mysqli_real_escape_string($mysqli,$column[8]));  
            $des =trim(mysqli_real_escape_string($mysqli,$column[9])); 
            $doj =  date("Y/m/d",strtotime(mysqli_real_escape_string($mysqli,$column[10]))); 
            $dob =  date("Y-m-d",strtotime(mysqli_real_escape_string($mysqli,$column[11])));      
            $shift = (mysqli_real_escape_string($mysqli,$column[12]));      
            
            $fingersql="SELECT finger_id FROM employee   order by employee_id desc limit 1";
            $exec_sql=mysqli_query($mysqli,$fingersql)or die("errorfinger");
            $fetchdata=mysqli_fetch_array($exec_sql);
            $finger_id= $fetchdata['finger_id']+1;

            $sqluser="insert into user(role_id,company_id,user_name,password,created_by)values('$role_id',$company_id,'$user_name','$password','$created_by')";
            mysqli_query($mysqli,$sqluser);
            $usersql="SELECT user_id FROM user   order by user_id desc limit 1";
            $execu_sql=mysqli_query($mysqli,$usersql)or die("erroruser");
            $fetchdata_user=mysqli_fetch_array($execu_sql);
            $user_id= $fetchdata_user['user_id'];


            $depsql="SELECT `department_id` FROM `department` WHERE `department_name`='$dep' and `company_id`='$company_id'";
            $execdep_sql=mysqli_query($mysqli,$depsql)or die("errordep");
            $fetchdata_dep=mysqli_fetch_array($execdep_sql);
            $dep_id= $fetchdata_dep['department_id'];


            $dessql="SELECT `designation_id` FROM `designation` WHERE `designation_name`='$des' and `company_id`='$company_id'";
            $execdes_sql=mysqli_query($mysqli,$dessql)or die("errordes");
            $fetchdata_des=mysqli_fetch_array($execdes_sql);
            $des_id= $fetchdata_des['designation_id'];
            
                $sqlinsert="insert into employee(user_id,first_name,last_name,company_id,email,finger_id,department_id,designation_id,work_shift_id,date_of_joining,date_of_birth)values('$user_id','$first_name','$last_name','$company_id','$email','$finger_id','$dep_id','$des_id','$shift','$doj','$dob')";
                echo $sqlinsert;
                mysqli_query($mysqli,$sqlinsert)or die("error");
             
            //  $update=mysqli_query($mysqli,"update simmaster_31  set simno='$simno' where mobileno='$mobile'")or die(mysqli_error($mysqli));
		
   
		  var_dump($dessql);
		}