<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $peta = mysqli_real_escape_string($koneksi, $_POST['peta']);
    $deskripsi_kontak = mysqli_real_escape_string($koneksi, $_POST['deskripsi_kontak']);

    // Check if record exists
    $check_query = "SELECT id FROM kontak LIMIT 1";
    $result = mysqli_query($koneksi, $check_query);

    if (mysqli_num_rows($result) > 0) {
        // Update existing record
        $row = mysqli_fetch_assoc($result);
        $query = "UPDATE kontak SET 
                  alamat = '$alamat',
                  peta = '$peta',
                  deskripsi_kontak = '$deskripsi_kontak'
                  WHERE id = {$row['id']}";
    } else {
        // Insert new record
        $query = "INSERT INTO kontak (alamat, peta, deskripsi_kontak) 
                  VALUES ('$alamat', '$peta', '$deskripsi_kontak')";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Contact information saved successfully!');
                window.location.href='../contact.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: " . mysqli_error($koneksi) . "');
                window.location.href='../contact.php';
              </script>";
    }
}
?>