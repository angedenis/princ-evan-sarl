<?php


	/***********************************************************************************************/
  
		session_start();
		session_destroy();				
						
					/*	//MARQUER LA DECONNECTIVITE
						$connect = $connexion->prepare("UPDATE utilisa SET connecte=0 WHERE coduser='$login'");
						$connect->execute();
						$connect->closeCursor();
						*/
						
					 
					
			
			 header("Location:../index.php?answer=deco");
		


?>