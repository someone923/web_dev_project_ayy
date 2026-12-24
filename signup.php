<?php
session_start();

$conn=mysqli_connect("localhost","root","","thedatabase");
//id is auto increment
$res1=mysqli_query($conn,"INSERT INTO utilisateur (nom,prenom,email,mot_de_passe,role) VALUES('{$_POST["nom"]}','{$_POST["prenom"]}','{$_POST["email"]}','{$_POST["mot_de_passe"]}','E')");
//get the generated id
$res2=mysqli_query($conn,"SELECT id_utilisateur FROM utilisateur WHERE email='{$_POST["email"]}' AND mot_de_passe='{$_POST["mot_de_passe"]}'");
$row=mysqli_fetch_assoc($res2);
//all what we need is the id and the role
$_SESSION["id_utilisateur"]=$row["id_utilisateur"];
//E means etudiant A means administrateur
$_SESSION["role"]='E';
header("Location: homepage.php");
   exit();
?>