<?php
session_start();
$conn=mysqli_connect("localhost","root","","thedatabase");?>
<!doctype html>
<html>
    
    <body>
    <?php
    if(isset($_SESSION["id_utilisateur"])){
   echo "<a href='logout.php'>log out</a>";
   }else{
   echo "<a href='web/login.html'>LOG IN</a>";
     echo "<br>";
   echo "<a href='web/signup.html'>SIGN UP</a>";
   }
    if(isset($_SESSION["id_utilisateur"])){
  
    $res=mysqli_query($conn,"SELECT * FROM utilisateur WHERE id_utilisateur='{$_SESSION["id_utilisateur"]}'");
    $row=mysqli_fetch_assoc($res);
    echo "<h2>Welcome again {$row["nom"]} {$row["prenom"]}</h2>";

    }else{
     echo "<h2>Welcome to quizzy!</h2>";
    }
?>
<h3>description here</h3>
<?php
//students and admins can view the exams
if(isset($_SESSION["id_utilisateur"])){
  
    echo "<a href='examspage.php'>View Exams</a>";
echo "<br>";

    }
//an admin can see the students list
if(isset($_SESSION["role"]) && $_SESSION["role"]=="A"){
echo "<a href='studentslist.php'>Students List</a>";
}
if(isset($_SESSION["role"]) && $_SESSION["role"]=="E"){
echo "<a href='studentresults.php?id_etudiant={$_SESSION['id_utilisateur']}'>My Results</a>";
}
?>
<h2>(the footer)Thanks for visiting quizzy!</h2>
<p>if you encounter any issues, please contact the developement team:</p>
<p>Yacine@gmail.com</p>
<p>Abderrahmane@gmail.com</p>
<p>Youcef@gmail.com</p>
    </body>
</html>
