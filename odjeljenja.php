<?php
include 'connection.php';
if(isset($_POST['back']))
{
    header("Location:admin.php");
}
$odjeljenja = Array("a", "b", "c", "d");

function postoji($k)
{
include 'connection.php';
$rez = mysqli_query($conn,"SELECT * FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_NAME = '$k';");
if(mysqli_num_rows($rez)>0)
return "da";
else
return "ne";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="main.css?v=<?php echo time(); ?>">
</head>
<body>
    <form action='' method="POST">
<button type='submit' name='back' class='back'>&larr;</button>
<table>
    <thead>
        <th>Odjeljenje</th>
        <th>Da li postoji u bazi podataka?</th>
</thead>
<tbody>
    <?php
    for($i = 0; $i<4; $i++){
        for($j=0; $j<4; $j++)
        {
            $temp = ($i+1).$odjeljenja[$j];
            echo "<tr><td>$temp</td><td>".postoji($temp)."</td></tr>";
        }
    }
    ?>
</form>
</body>
</html>