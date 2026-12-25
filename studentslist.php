<?php
//I think we don't need session here
$conn=mysqli_connect("localhost","root","","thedatabase");
$res=mysqli_query($conn,"SELECT * FROM utilisateur WHERE role='E'");
?>
<!doctype html>
<html>
    <header>

    </header>
    <body>
        
<h2>The List of all the registerd students</h2>
<ul>
<?php 
while($row=mysqli_fetch_assoc($res)){
echo "<li><a href='studentresults.php?id_etudiant={$row['id_utilisateur']}'>{$row["nom"]} {$row["prenom"]}</a></li>";
}
?>
</ul>

    </body>
</html>