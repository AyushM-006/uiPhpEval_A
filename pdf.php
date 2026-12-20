<?php
include 'db.php';
require 'vendor/autoload.php';

$results = $conn->query("select * from plants");

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->setFont('helvetica', 'B', 14);

$html = '
<table border="1" cellpadding="1">
    <tr>
        <td>ID</td>
                         <td >Plant Name</td>
                            <td >Botanical Name</td>
                            <td >Plant Category</td>
                            <td >Selling Price</td>
                            <td >Quantity</td>
                            <td >Sunlight Requirement</td>
                            <td >Watering Frequency</td>
                            <td >Supplier Email</td>
                            <td >Added Date</td>
    </tr>
';
while ($row = $results->fetch_assoc()) {
    $html .= '
    <tr>
        <td>' . $row["id"] . '</td>
        <td>' . $row["plant_name"] . '</td>
        <td>' . $row["botanical_name"] . '</td>
        <td>' . $row["plant_category"] . '</td>
        <td>' . $row["price"] . '</td>
        <td>' . $row["quantity"] . '</td>
        <td>' . $row["sunlight_requirement"] . '</td>
        <td>' . $row["watering_frequency"] . '</td>
        <td>' . $row["supplier_email"] . '</td>
        <td>' . $row["added_date"] . '</td>
    </tr>
';
}

$html .= '</table>';
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output();
