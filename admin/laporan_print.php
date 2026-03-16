<?php
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();

include "koneksi.php";

$tanggal = $_GET['tanggal'];

$query = mysqli_query($koneksi,"
SELECT 
data_pegawai.nama,
data_pegawai.nip,
absen_masuk.tanggal,
absen_masuk.waktu,

CASE 
WHEN absen_masuk.nip IS NULL THEN 'Tidak Hadir'
ELSE 'Hadir'
END as status

FROM data_pegawai

LEFT JOIN absen_masuk
ON data_pegawai.nip = absen_masuk.nip
AND absen_masuk.tanggal='$tanggal'

ORDER BY data_pegawai.nama ASC
");

$html='
<h3 style="text-align:center;">LAPORAN ABSENSI PEGAWAI</h3>
<p style="text-align:center;">Tanggal : '.$tanggal.'</p>

<table border="1" width="100%" cellpadding="5" cellspacing="0">

<tr>
<th>No</th>
<th>Nama</th>
<th>NIP</th>
<th>Tanggal</th>
<th>Waktu</th>
<th>Status</th>
</tr>
';

$no=1;

while($data=mysqli_fetch_array($query)){

$html.='
<tr>
<td>'.$no++.'</td>
<td>'.$data['nama'].'</td>
<td>'.$data['nip'].'</td>
<td>'.$data['tanggal'].'</td>
<td>'.$data['waktu'].'</td>
<td>'.$data['status'].'</td>
</tr>
';
}

$html.='
</table>

<br><br><br>

<table width="100%">
<tr>
<td width="60%"></td>
<td align="center">

Mengetahui,<br>
Kepala Kantor<br><br><br><br>


_________________________

</td>
</tr>
</table>
';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream("laporan_absensi.pdf");

?>