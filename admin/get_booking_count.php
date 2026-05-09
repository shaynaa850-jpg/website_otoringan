<?php
include '../pengaturan/koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT id_booking
    FROM booking
    ORDER BY id_booking ASC
");

$data = [];
$counter = 1;

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = [
        "label" => "Booking ke-" . $counter,
        "total" => $counter
    ];
    $counter++;
}

echo json_encode($data);
?>
