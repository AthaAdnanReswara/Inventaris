<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Pengembalian</title>

  <!-- Tambahkan jsPDF dan AutoTable -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

  <style>
    body { font-family: Arial, sans-serif; }
    .container { margin: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
    th { background-color: #0d6efd; color: white; }
    button { background: #0d6efd; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; }
    button:hover { background: #0b5ed7; }
  </style>
</head>
<body>

<div class="container">
  <h2>Kelola Pengembalian</h2>
  <p>Manajemen Data Pengembalian Barang</p>
  <button onclick="cetakLaporan()">+ Cetak Laporan</button>

  <table id="tabelPengembalian">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Nama Barang</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Dikembalikan</th>
        <th>Alamat</th>
        <th>Status</th>
      </tr>
    </thead>
    @foreach($pengembalian as $no=>$data)
    <tbody>
      <tr>
        <td>{{ $no+1 }}</td>
        <td>{{ $data->nama_peminjam }}</td>
        <td>{{ $data->barang->nama}}</td>
        <td>{{ $data->tanggal_pinjam}}</td>
        <td>{{ $data->tanggal_kembali}}</td>
        <td>{{ $data->dikembalikan}}</td>
        <td>{{ $data->alamat}}</td>
        <td>{{ $data->status}}</td>
      </tr>
    </tbody>
    @endforeach
  </table>
</div>

<script>
function cetakLaporan() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  // Judul laporan
  doc.setFontSize(16);
  doc.text("LAPORAN DATA PENGEMBALIAN BARANG", 14, 15);
  doc.setFontSize(11);
  doc.text("Tanggal Cetak: " + new Date().toLocaleDateString("id-ID"), 14, 22);
  doc.text("Sistem Manajemen Peminjaman & Pengembalian Barang", 14, 28);

  // Ambil data dari tabel
  const table = document.getElementById("tabelPengembalian");
  const body = [];
  for (let i = 1; i < table.rows.length; i++) {
    const row = [];
    for (let j = 0; j < table.rows[i].cells.length; j++) {
      row.push(table.rows[i].cells[j].innerText);
    }
    body.push(row);
  }

  // Masukkan tabel ke PDF
  doc.autoTable({
    head: [['#', 'Nama', 'Nama Barang', 'Tanggal Pinjam', 'Tanggal Kembali', 'Dikembalikan', 'Alamat', 'Status']],
    body: body,
    startY: 35,
    styles: { fontSize: 9 },
    headStyles: { fillColor: [13, 110, 253] }
  });

  // Tambahkan tanda tangan
  const finalY = doc.lastAutoTable.finalY + 15;
  doc.text("Mengetahui,", 150, finalY);
  doc.text("Petugas Inventaris", 150, finalY + 5);
  doc.text("(___________________)", 145, finalY + 25);

  // Simpan PDF
  doc.save("Laporan_Pengembalian.pdf");
}
</script>

</body>
</html>
