<?php
include 'koneksi.php';

function getProfileData() {
    global $koneksi;
    
    // Query biodata
    $query_biodata = "SELECT * FROM biodata";
    $result_biodata = mysqli_query($koneksi, $query_biodata);

    // Query kontak
    $query_kontak = "SELECT * FROM kontak LIMIT 1";
    $result_kontak = mysqli_query($koneksi, $query_kontak);

    $default = array(
        // Biodata defaults
        'nama_depan' => '',
        'nama_belakang' => '',
        'email' => '',
        'hp' => '',
        // Kontak defaults
        'alamat' => '',
        'peta' => '', // Changed from maps_embed to peta
        'deskripsi_kontak' => ''
    );

    $data = $default;

    // Merge biodata if exists
    if ($result_biodata && mysqli_num_rows($result_biodata) > 0) {
        $biodata = mysqli_fetch_array($result_biodata, MYSQLI_ASSOC);
        $data = array_merge($data, $biodata);
    }

    // Merge kontak if exists
    if ($result_kontak && mysqli_num_rows($result_kontak) > 0) {
        $kontak = mysqli_fetch_array($result_kontak, MYSQLI_ASSOC);
        $data = array_merge($data, $kontak);
    }

    return $data;
}

// Message handling function
function saveMessage($post) {
    global $koneksi;
    
    if (isset($post['submit'])) {
        $nama_pengirim = mysqli_real_escape_string($koneksi, $post['nama_pengirim']);
        $email_pengirim = mysqli_real_escape_string($koneksi, $post['email_pengirim']);
        $judul_pesan = mysqli_real_escape_string($koneksi, $post['judul_pesan']);
        $pesan = mysqli_real_escape_string($koneksi, $post['pesan']);

        $query = "INSERT INTO pesan (nama_pengirim, email_pengirim, judul_pesan, pesan) 
                  VALUES ('$nama_pengirim', '$email_pengirim', '$judul_pesan', '$pesan')";

        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Message sent successfully!');
                    window.location.href='contact.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Error sending message!');
                    window.location.href='contact.php';
                  </script>";
        }
    }
}

// Update kontak peta
$update_peta_query = "UPDATE kontak SET peta = '<iframe src=\"https://www.google.com/maps/embed?pb=YOUR_EMBED_CODE\" width=\"100%\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>'";
mysqli_query($koneksi, $update_peta_query);
