<?php 
 function ConectarBD(){
 	session_start();
 	$link=mysqli_connect('localhost','root','','mi_base');
 	if(mysqli_errno($link)){
 		echo "ERROR fallo al conectar:".mysqli_connect_error();
 	}
 	return $link;
}
 ?>