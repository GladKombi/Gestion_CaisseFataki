<?php
	#Demarer la session
	session_start();
	try {
		$connexion=new PDO('mysql:dbname=caisse_Fataki; host=localhost', 'root', '');
	} catch (Exception $e) {
		print $e->getMessage();
	}
