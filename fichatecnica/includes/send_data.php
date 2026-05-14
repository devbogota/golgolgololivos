<?php

$lastName = $_POST["lastName"];
$secondLastName = $_POST["secondLastName"];
$name = $_POST["name"];
$nit = $_POST["nit"];
$tel = $_POST["tel"];
$email = $_POST["email"];
$dir = $_POST["dir"];
$birthday = $_POST["birthday"];

if(!empty($_POST)){	
    if($lastName != "" && $nit != "" && $tel != "" && $email != ""){   
        include ("conect.php");	
        $sql_query = "SELECT * FROM clients WHERE nit = $nit";
        $query_exist = $con->query($sql_query);
        if($query_exist->num_rows>0){
            while ($row = mysqli_fetch_array($query_exist)){
                $nit_exist = $row["nit"];
                if($nit_exist =! ""){
                    print "<script>alert(\"Gracias ya haz participado.\");window.location='../index.php';</script>";                    
                }                     
            }           
        }else{            
            include ("conect.php");	
            $sql = "INSERT INTO clients (name, lastName, secondLastName, nit, tel, email, birthday) VALUES ('$name', '$lastName', '$secondLastName', $nit, $tel, '$email', '$birthday');";
            //die($sql);
            $query = $con->query($sql);
            if($query!=null){
                print "<script>alert(\"Agregado exitosamente.\");window.location='../index.php';</script>";
            }else{
                print "<script>alert(\"No se pudo agregar.\");window.location='../index.php';</script>";
            }
        }  
              
    } 
}
?>