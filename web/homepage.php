<?php
session_start();
$conn=mysqli_connect("localhost","root","","thedatabase");?>
<!doctype html>
<html>
  <head>

    <title>Quizzy | Homepage</title>

    <link rel="icon" href="resources/img/icon.png">
    <link rel="stylesheet" href="css/main.css">

  </head>
  <body>
    <header>
    <?php
    if(isset($_SESSION["id_utilisateur"])){
   echo <<<HTML
     <div class="profileline">
       <a id="transfer" href='logout.php'>Log Out</a>
     </div>
   HTML;
   }else{
   echo "<a href='login.html'>LOG IN</a>";
     echo "<br>";
   echo "<a href='signup.html'>SIGN UP</a>";
   }
   echo "</header>";
   echo "<main>";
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
    <footer>

      <h2>(the footer)Thanks for visiting quizzy!</h2>
      <p>if you encounter any issues, please contact the developement team:</p>
      <p class="contactinfo">yassin@quizzy.net</p>
      <p class="contactinfo">abdurahman@quizzy.net</p>
      <p class="contactinfo">haidoussiyusuf@quizzy.net</p>

    </footer>
  </body>
</html>
