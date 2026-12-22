<?php
session_start();

$conn=mysqli_connect("localhost","root","","thedatabase");
$res=mysqli_query($conn,"SELECT * FROM utilisateur WHERE email='{$_POST["email"]}' AND mot_de_passe='{$_POST["mot_de_passe"]}'");
$row=mysqli_fetch_assoc($res);

if($row==null){
echo "an error occured,try again or sign up if you don't have an account";
}else{

$_SESSION["id_utilisateur"]=$row["id_utilisateur"];

if($row["role"]=="E"){$_SESSION["role"]="E";}
else{$_SESSION["role"]="A";}

header("Location: homepage.php");
   exit();

}
?>