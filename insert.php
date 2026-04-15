<?php
include 'connection.php';

$token = $_SESSION['razred'];
$SQL = "SELECT Matični_redni_broj from $token;";
$SQL1 = "SELECT Matični_redni_broj from učenici where Odjeljenje='$token'";
$rezultat = mysqli_query($conn,$SQL);
$rezultat1 = mysqli_query($conn, $SQL1);
$niz = Array();
$niz1 = Array();
$br1=0;
$br2=0;

while($row = mysqli_fetch_assoc($rezultat))
{
    
    $niz[$br1] = $row['Matični_redni_broj'];
    $br1++;
 
}
while($row1 = mysqli_fetch_assoc($rezultat1))
{
    
    $niz1[$br2]=$row1['Matični_redni_broj'];
    $br2++;
}

for($i=0; $i<$br2; $i++)
{ 
    $bru=0;
    for($j=0; $j<$br1; $j++)
    {
        if($niz1[$i]==$niz[$j])
        {
        $bru++;
        }
        
    }
    $temp=$niz1[$i];
    if($bru==0)
    {
       
                $SQL3 = "INSERT into $token (Redni_broj, Matični_redni_broj) values ('NULL', '$temp');";
        $rezultat = mysqli_query($conn,$SQL3);
    }
    
}
session_abort();

?>