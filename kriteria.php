<!DOCTYPE html>
<html>
    <head>
         <title>Hasil Kriteria Kelulusan</title>
    </head>
    
    <body bgcolor="#FFFFFF">
        <font size="4" color="#2F446D">

    <?php
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $bind = $_POST['bind'];
    $bing = $_POST['bing'];
    $mat = $_POST['mat'];
    $ipas = $_POST['ipas'];
    $daskom = $_POST['daskom'];

    $jumlah = $bind + $bing + $mat + $ipas + $daskom;
    $rata_rata = $jumlah / 5;

    if (
         $bind >= 75 &&
         $bing >= 75 &&
         $mat >= 75 &&
         $ipas >= 75 &&
         $daskom >= 75 &&
         $rata_rata >= 75
    ){
        $status = "LULUS";
    } else {
        $status = "TIDAK LULUS";
    };
?>

<h2 align="center">HASIL LAPORAN NILAI</h2>

<table align="center" border="1" cellpadding="8" width="400">
    <tr>
        <td bgcolor="#e6eaf1">Nama</td>
        <td><?php echo $nama; ?></td>
    </tr>
    <tr>
        <td bgcolor="#e6eaf1">NISN</td>
        <td><?php echo $nisn; ?></td>
    </tr>
    <tr>
        <td bgcolor="#e6eaf1">B. Indonesia</td>
        <td><?php echo $bind; ?></td>
    </tr>
    <tr>
        <td bgcolor="#e6eaf1">B. Inggris</td>
        <td><?php echo $bing; ?></td>
    </tr>
    <tr>
        <td bgcolor="#e6eaf1">Matematika</td>
        <td><?php echo $mat; ?></td>
    </tr>
    <tr>
        <td bgcolor="#e6eaf1">IPAS</td>
        <td><?php echo $ipas; ?></td>
    </tr>
    <tr>
        <td bgcolor="#e6eaf1">Daskom</td>
        <td><?php echo $daskom; ?></td>
    </tr>
    <tr>
        <td bgcolor="#e6eaf1">Rata-rata</td>
        <td><?php echo $rata_rata; ?></td>
    </tr>
    <tr>
        <td bgcolor="#e6eaf1">Status</td>
        <td><?php echo $status; ?></td>
    </tr>
</table>

<br>
<center>
    <a href="form_kriteria.html">Kembali</a>
</center>
</font>
</body>
</html>



