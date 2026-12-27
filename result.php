<?php
session_start();
$conn=mysqli_connect("localhost","root","","thedatabase");
//filling the table "reponse_etudiant"
$res1=mysqli_query($conn,"SELECT * FROM question WHERE id_examen={$_SESSION["id_examen"]}");
while($q_row=mysqli_fetch_assoc($res1)){
$question_id=$q_row["id_question"];
if(isset($_POST[$question_id])){
mysqli_query($conn,"INSERT INTO reponse_etudiant (id_etudiant,id_question,id_reponse) VALUES ({$_SESSION['id_utilisateur']},$question_id,{$_POST[$question_id]})");
}
}

//filling the resultat table
$res2=mysqli_query($conn,"SELECT * FROM reponse_etudiant RE JOIN reponse R ON RE.id_reponse=R.id_reponse JOIN question Q ON R.id_question=Q.id_question WHERE Q.id_examen={$_SESSION['id_examen']} AND RE.id_etudiant={$_SESSION['id_utilisateur']}");
$nombre_correctes=0;
$note_obtenue=0;
$d=date("Y-m-d");
while($row=mysqli_fetch_assoc($res2)){
if($row["est_correcte"]=="T"){
$nombre_correctes++;
$note_obtenue+=(float)$row["bareme"];
}
}
mysqli_query($conn,"INSERT INTO resultat (id_etudiant,id_examen,nombre_correctes,note_obtenue,date_soumission) VALUES ({$_SESSION['id_utilisateur']},{$_SESSION["id_examen"]},$nombre_correctes,$note_obtenue,$d)");
header("Location: examspage.php");
   exit();
?>