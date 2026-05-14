<?php
$lastName = $_POST["lastName"];
$secondLastName = $_POST["secondLastName"];
$name = $_POST["name"];
$nit = $_POST["nit"];
$tel = $_POST["tel"];
$fij = $_POST["fij"];
$email = $_POST["email"];
$ciudad = $_POST["ciudad"];
$dir = $_POST["dir"];
$birthday = $_POST["birthday"];

if(!empty($_POST)){	
    if($lastName != "" && $nit != "" && $tel != "" && $email != ""){   
        include ("conect.php");	
		
        $sql_query = "SELECT * FROM listado WHERE nit = $nit";
        $query_exist = $con->query($sql_query);
        if($query_exist->num_rows>0){
            while ($row = mysqli_fetch_array($query_exist)){
                $nit_exist = $row["nit"];
                if($nit_exist =! ""){
                    print "<script>alert(\"Gracias ya estas ingresado.\");window.location='../index.php';</script>";                    
                }                     
            }           
        }else{
			$fecha = date("Y-m-d");           
            include ("conect.php");	
            $sql = "INSERT INTO listado (nombres, apellido1, apellido2, cedula, celular, fijo, correo,ciudad,fecha_registro) 
						VALUES ('$name', '$lastName', '$secondLastName', $nit, $tel, '$fij', '$email', '$ciudad','$fecha');";
            //die($sql);
            $query = $con->query($sql);
            if($query!=null){
                print "<script>alert(\"Se envio el formulario correctamente.\");window.location='../index.php';</script>";    
					mail("$email","asunto","Este es el cuerpo del mensaje");
            }else{
                print "<script>alert(\"No se pudo agregar por favor verifica los datos.\");window.location='../index.php';</script>";
            }
        }  
              
    } 
}
?>