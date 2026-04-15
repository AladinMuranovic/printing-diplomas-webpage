<?php
include 'connection.php';
session_start();
$token=$_SESSION['razred'];
$SQL = "SELECT  r.* from $token r join učenici u on u.Matični_redni_broj=r.Matični_redni_broj order by u.prezime;";
$result = mysqli_query($conn,$SQL);
$result1 = mysqli_query($conn, "TRUNCATE TABLE $token;");

while($row = mysqli_fetch_assoc($result))
{
    $SQL4 = "INSERT into $token (Redni_broj, Matični_redni_broj, Maternji_jezik, Strani_jezik1, Strani_jezik2, Matematika, OOM, IsiBP, Računarske_mreže, Web_dizajn, Web_tehnologije, Filozofija, Tjelesni_odgoj, Fakultativni) VALUES ('NULL', '$row[Matični_redni_broj]', '$row[Maternji_jezik]', '$row[Strani_jezik1]', '$row[Strani_jezik2]', '$row[Matematika]', '$row[OOM]', '$row[IsiBP]', '$row[Računarske_mreže]', '$row[Web_dizajn]', '$row[Web_tehnologije]', '$row[Filozofija]', '$row[Tjelesni_odgoj]', '$row[Fakultativni]');";
    $query = mysqli_query($conn,$SQL4);
}
?>