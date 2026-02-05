<?php 
	class verificarCon{
		private $us;
		private $co;
		function __construct($u=string,$c=string){
			include 'conectar.php';
			$us=$u;
			$co=$c;
			$coon=ConectarBD();
		}
		function accion(){
			if($sql2=mysqli_query($conn,"SELECT * FROM mi_base WHERE nombreusuario='$us' AND clave='$co'")){
				$_SESSION['id']=$sql2['id'];
				if($_SESSION['id']=='MOZO'){
					$url='IdexMozo.php';
				}else if($_SESSION['id']=='COCINERO'){
					$url='Cocinero.php';
			    }else if($_SESSION['id']=='BARTENDER'){
					$url='bartender.php';
			    }else if($_SESSION['id']=='CAJERO'){
			    	$url='cajero.php';
			    }
			    header('Location:.'.$url.'');
			}else
			   $_SESSION['error_login']='Usuario u/y contraseña incorrecto';
			   header('Location:Index.php');
		}
	}
 ?>