<?php
include 'db.php';

header("Content-type:text/csv");
header("Content-disposition:attachment; filename=plants.csv");

$output = fopen("php://output", 'w');
fputcsv($output, array("ID", "Plant Name", "Botanical Name", "Plant Category", "Selling Price", "Available Quantity", "Sunlight Requirement","Watering Frequency","Supplier Email","Added Date"));

$results = $conn->query("select * from plants");
while ($row = $results->fetch_assoc()) {
    fputcsv($output, $row);
}
