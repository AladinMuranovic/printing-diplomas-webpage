<?php
include 'connection.php';
session_start();
$token=$_SESSION['razred'];
$SQL = "SELECT  r.* from $token r join učenici u on u.Matični_redni_broj=r.Matični_redni_broj order by u.prezime;";
$result = mysqli_query($conn,$SQL);
$result1 = mysqli_query($conn, "TRUNCATE TABLE $token;");

while($row = mysqli_fetch_assoc($result))
{
    $SQL4 = "INSERT into $token (Redni_broj, Matični_redni_broj, Maternji_jezik, Strani_jezik1, Strani_jezik2, Latinski_jezik, Matematika, Informatika, Fizika, Hemija_Kemija, Biologija, Historija_Povijest, Geografija, Muzička_kultura, Likovna_kultura, Tjelesni_odgoj, Fakultativni) VALUES ('NULL', '$row[Matični_redni_broj]', '$row[Maternji_jezik]', '$row[Strani_jezik1]', '$row[Strani_jezik2]', '$row[Latinski_jezik]', '$row[Matematika]', '$row[Informatika]', '$row[Fizika]', '$row[Hemija_Kemija]', '$row[Biologija]', '$row[Historija_Povijest]', '$row[Geografija]', '$row[Muzička_kultura]', '$row[Likovna_kultura]', '$row[Tjelesni_odgoj]', '$row[Fakultativni]');";
    $query = mysqli_query($conn,$SQL4);
}
?>