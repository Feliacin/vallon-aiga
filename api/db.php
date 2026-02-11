<?php

// Connexion sur Laragon
$host = 'localhost';
$db   = 'vallon_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Connexion sur OVH
// $host = 'vallongdb.mysql.db';
// $db   = 'vallongdb';
// $user = 'vallongdb';
// $pass = 'JeanYves12';
// $charset = 'utf8mb4';



try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}


// On place la fonction ici pour qu'elle soit accessible partout
function formatDateRange($start, $end = null) {
    if (!$start) return "Date à définir";
    $mois = [1=>'janv', 2=>'fév', 3=>'mars', 4=>'avr', 5=>'mai', 6=>'juin', 7=>'juil', 8=>'août', 9=>'sept', 10=>'oct', 11=>'nov', 12=>'déc'];
    
    $tsStart = strtotime($start);
    $tsEnd   = $end ? strtotime($end) : $tsStart;
    
    $dStart = date('j', $tsStart); $mStart = date('n', $tsStart); $yStart = date('Y', $tsStart);
    $dEnd = date('j', $tsEnd);     $mEnd = date('n', $tsEnd);     $yEnd = date('Y', $tsEnd);

    if ($tsStart == $tsEnd) return "$dStart " . $mois[$mStart] . " $yStart";
    if ($mStart == $mEnd && $yStart == $yEnd) return "$dStart-$dEnd " . $mois[$mStart] . " $yStart";
    if ($yStart == $yEnd) return "$dStart " . $mois[$mStart] . " - $dEnd " . $mois[$mEnd] . " $yStart";
    return "$dStart " . $mois[$mStart] . " $yStart - $dEnd " . $mois[$mEnd] . " $yEnd";
}
?>