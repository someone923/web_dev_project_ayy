<?php
//I think we don't need session here
$conn=mysqli_connect("localhost","root","","thedatabase");
$res=mysqli_query($conn,"SELECT * FROM module M JOIN examen E ON M.id_module=E.id_module");
?>

<!doctype html>
<html>
    <header>

    </header>
    <body>
        
<h1>The List of all the availabe exams</h1>
<h1>do not panic! :)</h1>
<ul>
<?php 
while($row=mysqli_fetch_assoc($res)){
echo "<li><a href='exam.php?exam_id={$row['id_examen']}'>{$row['titre']}</a><h3>module:{$row['titre']}</h3><p>description:{$row['description']}</p></li>";
}
?>
</ul>

    </body>
</html>