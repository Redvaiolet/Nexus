<?php
//perpunim_porosie.php -> perdoret per te perditesuar stokun e produkteve ne databaze,kur perdoruesi ben nje porosi
//home.js -> perdoret per te marre te dhenat e produkteve nga databaza dhe per te perditesuar stokun e produkteve ne JS (te lexuara nga db) dhe per te shfaqur produktet ne faqe web te perditesuara

// fillimi i sesionit per te mbajtur te dhenat e perdoruesit
session_start();
// perfshirja e skedarit per lidhjen me databazen
include 'db.php';

// vendosja e header per pergjigje JSON
header('Content-Type: application/json');

// marrja e te dhenave JSON nga kerkesa POST
$te_dhenat_json = file_get_contents('php://input');
$te_dhenat = json_decode($te_dhenat_json, true);

// kontrolli nese te dhenat jane te vlefshme/shporat nuk eshte bosh
if (!$te_dhenat || !isset($te_dhenat['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid data received.']);//shfaq mesazh gb kur nuk arriti te marre te dhenat nga JS(frontend,sepse dueht ta dije db se cfare ka ne shporte,perndryshe nuk e njeh ndryshimet qe behen ne JS)
    exit();
}

$shporta = $te_dhenat['cart'];//merr te dhenat e shportes nga JS

// kontrolli nese shporta eshte bosh
if (empty($shporta)) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty.']);
    exit();
}

// fillimi i transaksionit per te garantuar integritetin e te dhenave
mysqli_begin_transaction($con); //lidhjem e db

try {
    foreach ($shporta as $artikulli) {
        $id = mysqli_real_escape_string($con, $artikulli['id']);
        $sasia = mysqli_real_escape_string($con, $artikulli['qty']);

        // kontrolli i stokut aktual ne databaze
        $kerkesa_kontrollit = "SELECT stock, name FROM products WHERE id = '$id'";
        $rezultati = mysqli_query($con, $kerkesa_kontrollit);
        $rreshti = mysqli_fetch_assoc($rezultati);

        if (!$rreshti) {//nese nuk e gjen produktin
            throw new Exception("Product not found (ID: $id)");
        }

        // kontrolli nese ka mjaftueshem stok(u gjet produkti,tani duhet te kontrollojme stokun,nuk duhet te jete me i vogel se sasia e porositur)
        if ($rreshti['stock'] < $sasia) {
            throw new Exception("Insufficient stock for " . $rreshti['name'] . ". Available: " . $rreshti['stock']);
        }

        // zbritja e sasise nga stoku (kur kemi sasi te mjaftueshme)
        $kerkesa_perditesimit = "UPDATE products SET stock = stock - '$sasia' WHERE id = '$id'";
        if (!mysqli_query($con, $kerkesa_perditesimit)) { //nqs nuk arrin te perditesoj stokun
            throw new Exception("Error updating stock for " . $rreshti['name']);
        }
    }

    // perfundimi me sukses i transaksionit
    mysqli_commit($con);
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    // kthimi ne gjendjen e meparshme ne rast gabimi dhe kodi sql nuk perditeson stokun,gjithashtu edhe nqs ndodh ndonje gabim ne ndonje produkt,kodi ndalon dhe nuk perditeson asnje produkt
    mysqli_rollback($con);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);//shfaqim mesazhin e gabimit
}
?>
