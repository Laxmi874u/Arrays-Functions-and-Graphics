<?php
require('C:\xampp\htdocs\fpdf184\fpdf.php');
$pdf=new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',20);
$pdf->cell(80,10,"I am Farkande Rutuja",1,true);
$pdf->output("Rutu.pdf","I");
?>