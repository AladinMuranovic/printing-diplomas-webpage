<?php
function ocjena($a)
{
    if($a>=4.50)
    {
    $uspijeh="odličnim";
    }
    else if($a<4.50 && $a>=3.50)
    {
        $uspijeh="vrlo dobrim";
    }
    else if($a<3.50 && $a>=2.50)
    {
        $uspijeh="dobrim";
    }
    else if($a<2.50 && $a>=1.50)
    {
        $uspijeh="dovoljnim";
    }
    else
    {
        $uspijeh="nedovoljnim";
    }
    return $uspijeh; 
}
$datum1 = date('Y');
$datum2 = $datum1-1;
include 'connection.php';
include 'datum.php';
session_start();
$br=1;
$temp = $_SESSION['ucenik'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT Odjeljenje, Smjer, Fakultativni from učenici where Matični_redni_broj = '$temp'"));
$raz = $row['Odjeljenje'];
$newrow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from $row[Odjeljenje] where Matični_redni_broj='$temp';"));
    
 $newrow1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from printanje where Odjeljenje='$raz';"));
 $newrow2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from učenici where Matični_redni_broj='$temp'; "));
 if($raz[0]==4)
 {
    $razred="četvrti(IV)";
 }
if($row['Odjeljenje'][0]=="4" and $row['Smjer']="računarsko-informatički")
{
    if($row['Fakultativni']=="Vjeronauka")
    {
    
    $sum = number_format($newrow['Maternji_jezik'],2)+number_format($newrow['Strani_jezik1'],2)+number_format($newrow['Strani_jezik2'],2)+number_format($newrow['Matematika'],2)+number_format($newrow['OOM'],2)+number_format($newrow['IsiBP'],2)+number_format($newrow['Računarske_mreže'],2)+number_format($newrow['Web_dizajn'],2)+number_format($newrow['Web_tehnologije'],2)+number_format($newrow['Filozofija'],2)+number_format($newrow['Tjelesni_odgoj'],2)+number_format($newrow['Fakultativni'],2);
    $avg = $sum/12.0;
   
    $content = '<div class="container">
                <div class="container1">
                <div class="naslovi">
                <h1> BOSNA I HERCEGOVINA </h1>
                <p class="prvipodnaslov"> FEDERACIJA BOSNE I HERCEGOVINE</p>
                </div>
                <div id="vrh">
                <p class="vrh">KANTON</p> <span class="podvučeno1">Unsko-sanski</span>
                <p class="vrh">NAZIV GIMNAZIJE</p> <span class="podvučeno1">JU Gimnazija "Bihać</span>
                
                <p class="vrh">u <span class="podvučeno2">Bihaću</span></p>
                </div> 
                <div class="logo1">
                <img src="pozadine/GrbBiH.png">
                </div>
                <div class="absolutni">
                <p>Školska <span class="podebljano">'.$datum2.'/'.$datum1.'</span>.godina</p>
                </div>
                <br><br>
                <div class="naslovi2">
                <h1>SVJEDODŽBA</h1>
                <p class="drugipodnaslov">O ZAVRŠENOM RAZREDU</p>
                </div>
                <br>
                <div class="main">
                <p class="maintekst">Prezime i ime učenika</p> <span class="podvučeno">'.$newrow2['Prezime'].' '.$newrow2['Ime'].'</span> <p class="maintekst">sin</p> <span class="podvučeno">'.$newrow2['Roditelji'].'</span> <p class="maintekst">rođen</p><span class="podvučeno">'.$newrow2['Dan_rodjenja'].'. '.$newrow2['Mjesec_rodjenja'].'a '.$newrow2['Godina_rodjenja'].'. </span> <p class="maintekst">godine u</p> <span class="podvučeno">'.$newrow2['Mjesto_rodjenja'].'</span> <p class="maintekst">Općina</p> <span class="podvučeno">'.$newrow2['Opcina'].'</span> <p class="maintekst">Država</p> <span class="podvučeno">'.$newrow2['Drzava'].'</span> <p class="maintekst">državljanin</p> <span class="podvučeno">'.$newrow2['Drzavljanin'].'</span> <p class="maintekst">pohađao je</p> <span class="podvučeno"> '.$datum2.'/'.$datum1.'. </span> <p class="maintekst">godine</p> <span class="podvučeno">prvi</span><p class="maintekst">put</p><span class="podvučeno">'.$razred.'</span> <p class="maintekst">razred gimnazije -</p> <span class="podvučeno">'.$newrow2['Smjer'].'</span> <p class="maintekstkraj">smjer i pokazao svoj uspjeh</p>
                </div>
                <br><br>
                <div class="trecipodnaslovp">
                <p class="trecipodnaslov">NASTAVNI PREDMETI</p>
                </div>
                <table>
                
                <tr><td class="glavni">'.$newrow2['Maternji_jezik'].'</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Maternji_jezik']).' <div class="right">('.$newrow['Maternji_jezik'].')</div></td></tr>
                <td class="glavni">'.$newrow2['Strani_jezik1'].'</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Strani_jezik1']).' <div class="right">('.$newrow['Strani_jezik1'].')</div></td></tr>
                <td class="glavni">'.$newrow2['Strani_jezik2'].'</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Strani_jezik2']).' <div class="right">('.$newrow['Strani_jezik2'].')</div></td></tr>
                <td class="glavni">Matematika</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Matematika']).' <div class="right">('.$newrow['Matematika'].')</div></td></tr>
                <td class="glavni">Odabrane oblasti matematike</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['OOM']).' <div class="right">('.$newrow['OOM'].')</div></td></tr>
                <td class="glavni">Informacioni sistemi i baze podataka</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['IsiBP']).' <div class="right">('.$newrow['IsiBP'].')</div></td></tr>
                <td class="glavni">Računarske mreže</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Računarske_mreže']).' <div class="right">('.$newrow['Računarske_mreže'].')</div></td></tr>
                <td class="glavni">Web dizajn</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Web_dizajn']).' <div class="right">('.$newrow['Web_dizajn'].')</div></td></tr>
                <td class="glavni">Web tehnologije</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Web_tehnologije']).' <div class="right">('.$newrow['Web_tehnologije'].')</div></td></tr>
                <td class="glavni">Filozofija</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Filozofija']).' <div class="right">('.$newrow['Filozofija'].')</div></td></tr>
                <td class="glavni">Tjelesni odgoj</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Tjelesni_odgoj']).' <div class="right">('.$newrow['Tjelesni_odgoj'].')</div></td></tr>
                <td class="glavni">'.$newrow2['Fakultativni'].'</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Fakultativni']).' <div class="right">('.$newrow['Fakultativni'].')</div></td></tr>
               
                    

                </table>
                <div class="pod">
                <p class="podtekst">Vladanje</p><span class="podvučeno3">primjereno</span></p>
                <p class="podtekst2">Prema tome učenik je s </p><span class="podvučeno4"> '.ocjena($avg).'</span> <span class="podvučeno4">('.round($avg,2).')</span><p class"podtekst2">uspjehom završio</p> <span class="podvučeno4">'.$razred.'</span> <p class="podtekst2">razred</p>.
                
                <p class="podtekst3">Ova škola upisana je u Registar srednjih škola pod brojem</p> <span class="podvučeno5">1</span> <p class="podtekst4">od</p> <span class="podvučeno6"> 25. aprila 2014.</span>
                </div>
                <br><br>
                <div class="container2">
                <div class="prvidio">
                <p class="podtekst5">Djelovodni broj</p> <span class="podvučeno7">'.$br.'</span>
                <p class="podtekst5">U</p><span class="podvučeno7">Bihaću, '.$dan.'.'.$mjesec1.' '.$godina.'.</span> <p class="podtekst5">godine</p></p>
                
                </div>
                <div class="drugidio">
                <p class="podtekst6">Redni broj u matičnoj knjizi</p> <span class="podvučeno8">'.$newrow2['Matični_redni_broj'].'</span>
                </div>
                </div>
                <div class="wrapper">
                <div class="container3">
                <p>Razrednik</p>
                <span class="podvučeno"></span>
                <p>/'.$newrow1['Razrednik'].'/</p>
                </div>
                <div class="container4">
                <p>DIREKTOR ŠKOLE</p>
                <span class="podvučeno"></span>
                <p>/Jasmina Midžić/</p>
                </div>
                </div>
                <div class="container5">
                <p class="dno">BROJČANE OCJENE SU: odličan(5), vrlo dobar(4), dobar(3), dovoljan(2) i nedovoljan(1).</p>
                <p class="dno">OCJENE IZ VLADANJA SU : primjereno, vrlo dobro, dobro, zadovoljava i loše.</p>
                </div>

                '
                ;
    }
    else
    {
        $sum = number_format($newrow['Maternji_jezik'],2)+number_format($newrow['Strani_jezik1'],2)+number_format($newrow['Strani_jezik2'],2)+number_format($newrow['Matematika'],2)+number_format($newrow['OOM'],2)+number_format($newrow['IsiBP'],2)+number_format($newrow['Računarske_mreže'],2)+number_format($newrow['Web_dizajn'],2)+number_format($newrow['Web_tehnologije'],2)+number_format($newrow['Filozofija'],2)+number_format($newrow['Tjelesni_odgoj'],2);
        $avg = $sum/11.0;
        $content = '<div class="container">
        <div class="container1">
        <div class="naslovi">
        <h1> BOSNA I HERCEGOVINA </h1>
        <p class="prvipodnaslov"> FEDERACIJA BOSNE I HERCEGOVINE</p>
        </div>
        <div id="vrh">
        <p class="vrh">KANTON</p> <span class="podvučeno1">Unsko-sanski</span>
        <p class="vrh">NAZIV GIMNAZIJE</p> <span class="podvučeno1">JU Gimnazija "Bihać</span>
        
        <p class="vrh">u <span class="podvučeno2">Bihaću</span></p>
        </div> 
        <div class="logo1">
        <img src="pozadine/GrbBiH.png">
        </div>
        <div class="absolutni">
        <p>Školska <span class="podebljano">'.$datum2.'/'.$datum1.'</span>.godina</p>
        </div>
        <br><br>
        <div class="naslovi2">
        <h1>SVJEDODŽBA</h1>
        <p class="drugipodnaslov">O ZAVRŠENOM RAZREDU</p>
        </div>
        <br>
        <div class="main">
        <p class="maintekst">Prezime i ime učenika</p> <span class="podvučeno">'.$newrow2['Prezime'].' '.$newrow2['Ime'].'</span> <p class="maintekst">sin</p> <span class="podvučeno">'.$newrow2['Roditelji'].'</span> <p class="maintekst">rođen</p><span class="podvučeno">'.$newrow2['Dan_rodjenja'].'. '.$newrow2['Mjesec_rodjenja'].'a '.$newrow2['Godina_rodjenja'].'. </span> <p class="maintekst">godine u</p> <span class="podvučeno">'.$newrow2['Mjesto_rodjenja'].'</span> <p class="maintekst">Općina</p> <span class="podvučeno">'.$newrow2['Opcina'].'</span> <p class="maintekst">Država</p> <span class="podvučeno">'.$newrow2['Drzava'].'</span> <p class="maintekst">državljanin</p> <span class="podvučeno">'.$newrow2['Drzavljanin'].'</span> <p class="maintekst">pohađao je</p> <span class="podvučeno"> '.$datum2.'/'.$datum1.'. </span> <p class="maintekst">godine</p> <span class="podvučeno">prvi</span><p class="maintekst">put</p><span class="podvučeno">'.$razred.'</span> <p class="maintekst">razred gimnazije -</p> <span class="podvučeno">'.$newrow2['Smjer'].'</span> <p class="maintekstkraj">smjer i pokazao svoj uspjeh</p>
        </div>
        <br><br>
        <div class="trecipodnaslovp">
        <p class="trecipodnaslov">NASTAVNI PREDMETI</p>
        </div>
        <table>
        
        <tr><td class="glavni">'.$newrow2['Maternji_jezik'].'</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Maternji_jezik']).' <div class="right">('.$newrow['Maternji_jezik'].')</div></td></tr>
        <td class="glavni">'.$newrow2['Strani_jezik1'].'</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Strani_jezik1']).' <div class="right">('.$newrow['Strani_jezik1'].')</div></td></tr>
        <td class="glavni">'.$newrow2['Strani_jezik2'].'</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Strani_jezik2']).' <div class="right">('.$newrow['Strani_jezik2'].')</div></td></tr>
        <td class="glavni">Matematika</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Matematika']).' <div class="right">('.$newrow['Matematika'].')</div></td></tr>
        <td class="glavni">Odabrane oblasti matematike</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['OOM']).' <div class="right">('.$newrow['OOM'].')</div></td></tr>
        <td class="glavni">Informacioni sistemi i baze podataka</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['IsiBP']).' <div class="right">('.$newrow['IsiBP'].')</div></td></tr>
        <td class="glavni">Računarske mreže</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Računarske_mreže']).' <div class="right">('.$newrow['Računarske_mreže'].')</div></td></tr>
        <td class="glavni">Web dizajn</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Web_dizajn']).' <div class="right">('.$newrow['Web_dizajn'].')</div></td></tr>
        <td class="glavni">Web tehnologije</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Web_tehnologije']).' <div class="right">('.$newrow['Web_tehnologije'].')</div></td></tr>
        <td class="glavni">Filozofija</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Filozofija']).' <div class="right">('.$newrow['Filozofija'].')</div></td></tr>
        <td class="glavni">Tjelesni odgoj</td><td class="prazno"> </td><td class="sporedni">'.ocjena($newrow['Tjelesni_odgoj']).' <div class="right">('.$newrow['Tjelesni_odgoj'].')</div></td></tr>
        <td class="glavni"><i class="fa-sharp fa-solid fa-slash fa-rotate-90"></i></td><td class="prazno"> </td><td class="sporedni"><i class="fa-sharp fa-solid fa-slash fa-rotate-90"></i></td></tr>
       
            

        </table>
        <div class="pod">
        <p class="podtekst">Vladanje</p><span class="podvučeno3">primjereno</span></p>
        <p class="podtekst2">Prema tome učenik je s </p><span class="podvučeno4"> '.ocjena($avg).'</span> <span class="podvučeno4">('.round($avg,2).')</span><p class"podtekst2">uspjehom završio</p> <span class="podvučeno4">'.$razred.'</span> <p class="podtekst2">razred</p>.
        
        <p class="podtekst3">Ova škola upisana je u Registar srednjih škola pod brojem</p> <span class="podvučeno5">1</span> <p class="podtekst4">od</p> <span class="podvučeno6"> 25. aprila 2014.</span>
        </div>
        <br><br>
        <div class="container2">
        <div class="prvidio">
        <p class="podtekst5">Djelovodni broj</p> <span class="podvučeno7">'.$br.'</span>
        <p class="podtekst5">U</p><span class="podvučeno7">Bihaću, '.$dan.'.'.$mjesec1.' '.$godina.'.</span> <p class="podtekst5">godine</p></p>
        
        </div>
        <div class="drugidio">
        <p class="podtekst6">Redni broj u matičnoj knjizi</p> <span class="podvučeno8">'.$newrow2['Matični_redni_broj'].'</span>
        </div>
        </div>
        <div class="wrapper">
        <div class="container3">
        <p>Razrednik</p>
        <span class="podvučeno"></span>
        <p>/'.$newrow1['Razrednik'].'/</p>
        </div>
        <div class="container4">
        <p>DIREKTOR ŠKOLE</p>
        <span class="podvučeno"></span>
        <p>/Jasmina Midžić/</p>
        </div>
        </div>
        <div class="container5">
        <p class="dno">BROJČANE OCJENE SU: odličan(5), vrlo dobar(4), dobar(3), dovoljan(2) i nedovoljan(1).</p>
        <p class="dno">OCJENE IZ VLADANJA SU : primjereno, vrlo dobro, dobro, zadovoljava i loše.</p>
        </div>

        ';

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="print.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Printanje</title>
</head>
<body>
    
    <?php
    echo $content;
    ?>
    
    <button onclick="Printanje()" id="printbutton">Print</button>

</body>
<script type="text/javascript">
    function Printanje(){
        window.print();
    }
</script>
</html>