<?php

$conn=mysqli_connect("localhost","root","","thedatabase");


if(isset($_GET["id_etudiant"])){
  $id_etudiant=$_GET["id_etudiant"];
}
$res1=mysqli_query($conn,"SELECT * FROM utilisateur WHERE id_utilisateur=$id_etudiant");
if(isset($_GET["spicified_exam"])){
  $spicified_exam=$_GET["spicified_exam"];
  $res2=mysqli_query($conn,"SELECT * FROM module M JOIN examen E ON M.id_module=E.id_module JOIN resultat R ON E.id_examen=R.id_examen WHERE R.id_etudiant=$id_etudiant AND R.id_examen=$spicified_exam");
}else{
$res2=mysqli_query($conn,"SELECT * FROM module M JOIN examen E ON M.id_module=E.id_module JOIN resultat R ON E.id_examen=R.id_examen WHERE R.id_etudiant=$id_etudiant");
}

?>
<!doctype html>
<html>
    <header>

    </header>
    <body>
        <?php 
        $row1=mysqli_fetch_assoc($res1);
        echo "<h1>{$row1['nom']} {$row1['prenom']}</h1>";
       echo "<table border='1'>";
       echo "<tr>";
       echo "<th>module</th>";
       echo "<th>examen</th>";
       echo "<th>nombre_correctes</th>";
       echo "<th>note/20</th>";
       echo "<th>date</th>";
       echo "</tr>";
       while($row2=mysqli_fetch_assoc($res2)){
       echo "<tr>";
       echo "<td>{$row2['nom_module']}</td>";
       echo "<td>{$row2['titre']}</td>";
       echo "<td>{$row2['nombre_correctes']}</td>";
       echo "<td>{$row2['note_obtenue']}</td>";
       echo "<td>{$row2['date_soumission']}</th>";
       echo "</tr>";
       }
       echo "</table>";
       ?>
       
       
    </body>
</html>