<?php
require('C:\xampp\htdocs\fpdf185\fpdf.php');
$pdf=new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->setTextColor(0,0,0);-
$pdf->setDrawColor(0, 0, 128);
$pdf->setLineWidth(1);
$pdf->Multicell(200,10,"Nature is the ultimate source of our living. Both living and non-living things include nature, and everyone is interdependent, which helps maintain the ecosystem. Plants, animals, and humans all depend on nature for their survival. It supplies oxygen, sunlight, soil, water, and other necessary components. But deforestation has been the primary cause of global warming, destroying nature. In addition to exploiting excessive natural resources, other industries pollute the environment with toxic gases and chemicals. It is now essential to reduce biological damage, reuse things, and recycle existing materials to create new ones. People from all over the world should join forces to relieve pressure on the environment and restore its balance. It is now the essential aim to serve nature with utmost care to save our nature from hazards and threats.",1);
$pdf->Image("rutu.jpg",30,150,150,100);
$pdf->output("Rutu.pdf","I");
?>