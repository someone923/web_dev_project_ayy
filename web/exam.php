<?php
session_start();
$conn=mysqli_connect("localhost","root","","thedatabase");
if(isset($_GET["exam_id"])){$exam_id=$_GET["exam_id"];
$_SESSION["id_examen"]=$_GET["exam_id"];
}
?>
<!doctype html>
<html>
    <header></header>
    <body>
        <form action="result.php" method="post">
    <?php 
     $res0=mysqli_query($conn,"SELECT * FROM resultat WHERE id_examen=$exam_id AND id_etudiant={$_SESSION["id_utilisateur"]}");
     $row0=mysqli_fetch_assoc($res0);
     if($row0!=null){
      echo "<h1>you have already submitted this exam</h1>";
      echo "<br>";
      echo "<a href='studentresults.php?spicified_exam=$exam_id&id_etudiant={$_SESSION['id_utilisateur']}'>See you result</a>";
     }else{
     $res1=mysqli_query($conn,"SELECT * FROM examen WHERE id_examen=$exam_id");
     $e_row=mysqli_fetch_assoc($res1);
     echo "<h1>{$e_row['titre']}</h1>";
     echo "<br>";
     echo "duration: {$e_row['duree']}min";
     $labeled=1;
     
     $res2=mysqli_query($conn,"SELECT * FROM question WHERE id_examen=$exam_id");
     while($q_row=mysqli_fetch_assoc($res2)){
     echo "<h3>q)-".nl2br($q_row['enonce'])."</h3>";
    
     $res3=mysqli_query($conn,"SELECT * FROM reponse WHERE id_question={$q_row['id_question']}");
     while($r_row=mysqli_fetch_assoc($res3)){
      echo  "<input type='radio' id='$labeled' name='{$q_row['id_question']}' value='{$r_row['id_reponse']}'>";
      echo "<label for='$labeled'>{$r_row['libelle']}</label>";
      echo "<br>";
     $labeled++;
     }
     }
     
     if(isset($_SESSION["role"]) && $_SESSION["role"]=="E"){
     echo "<h1>good luck!</h1>";
     echo "<h4>make sure to submit after you finish:</h4>";
     echo "<input type='submit'>";
     }
     }
    ?>
    
        </form>
    
    </body>
</html>