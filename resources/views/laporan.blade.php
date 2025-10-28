<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Peminjaman & Pengembalian</title>

  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- jsPDF & AutoTable -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      background-color: #f4f6f9;
      font-family: "Inter", sans-serif;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    thead th {
      text-transform: uppercase;
      font-size: 13px;
      letter-spacing: 0.5px;
      font-weight: bold;
    }

    .table thead {
      background-color: #1e3d59;
      color: white;
    }

    .chart-container {
      background-color: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
      height: 280px;
    }

    .btn-primary {
      background-color: #1e3d59;
      border: none;
    }

    .btn-primary:hover {
      background-color: #2d557a;
    }

    .btn-bottom {
      display: flex;
      justify-content: center;
      margin-top: 30px;
      margin-bottom: 30px;
    }
  </style>
</head>

<body>

  <div class="container-fluid mt-4">
    <!-- HEADER -->
    <div class="p-4 mb-4 text-center rounded shadow-sm" style="background-color: #1e3d59; color: white;">
      <h2 class="fw-bold mb-1"><i class="bi bi-bar-chart-line"></i> Laporan Peminjaman & Pengembalian</h2>
      <p class="mb-0" style="opacity: 0.8;">Sistem Manajemen Barang — Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    </div>

    <!-- GRAFIK -->
    <div class="chart-container">
      <canvas id="chartPinjamKembali"></canvas>
    </div>

    <!-- TOMBOL CETAK -->
    <div class="d-flex justify-content-end mb-3">
      <button class="btn btn-primary" onclick="cetakLaporan()">
        <i class="bi bi-file-earmark-pdf"></i> Cetak Laporan
      </button>
    </div>

    <!-- RINGKASAN TABEL -->
    <div class="card mt-4">
      <div class="card-body">
        <h5 class="fw-bold text-center mb-3" style="color:#1e3d59;">
          <i class="bi bi-table"></i> Ringkasan Data Bulanan
        </h5>

        <div class="table-responsive">
          <table id="tabelRingkasan" class="table table-bordered align-middle text-center shadow-sm"
            style="border-radius:12px; overflow:hidden;">
            <thead style="background-color:#1e3d59; color:white;">
              <tr>
                <th class="p-2">Bulan</th>
                <th class="p-2">Total Peminjaman</th>
                <th class="p-2">Total Pengembalian</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($labels as $i => $label)
              <tr style="background-color: {{ $loop->odd ? '#f8f9fa' : '#ffffff' }}">
                <td class="p-2 fw-semibold text-dark">{{ $label }}</td>
                <td class="p-2 text-primary fw-bold">{{ $dataPeminjaman[$i] }}</td>
                <td class="p-2 text-success fw-bold">{{ $dataPengembalian[$i] }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- TOMBOL KEMBALI DI PALING BAWAH -->
    <div class="btn-bottom">
      <a href="/dashboard" class="btn btn-outline-dark px-4 py-2">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
      </a>
    </div>

  </div>

  <!-- SCRIPT GRAFIK + CETAK -->
  <script>
    const labels = @json($labels);
    const dataPinjam = @json($dataPeminjaman);
    const dataKembali = @json($dataPengembalian);

    // Grafik hanya menampilkan 2 dataset: Peminjaman dan Pengembalian
    const ctx = document.getElementById('chartPinjamKembali').getContext('2d');
    const chart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [
          {
            label: 'Peminjaman',
            data: dataPinjam,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1,
            borderRadius: 6,
          },
          {
            label: 'Pengembalian',
            data: dataKembali,
            backgroundColor: 'rgba(75, 192, 75, 0.7)',
            borderColor: 'rgba(75, 192, 75, 1)',
            borderWidth: 1,
            borderRadius: 6,
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: true, position: 'bottom' },
          title: { display: true, text: 'Grafik Peminjaman dan Pengembalian Barang per Bulan' }
        },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1 } },
          x: { grid: { display: false } }
        }
      }
    });

    // === FUNGSI CETAK LAPORAN PDF ===
    async function cetakLaporan() {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF('p', 'mm', 'a4');

      // Header laporan
      doc.setFontSize(16);
      doc.text("LAPORAN PEMINJAMAN & PENGEMBALIAN BARANG", 14, 15);
      doc.setFontSize(11);
      doc.text("Tanggal Cetak: " + new Date().toLocaleDateString("id-ID"), 14, 22);
      doc.text("Sistem Manajemen Barang", 14, 28);

      // Gambar grafik dari canvas Chart.js
      const canvas = document.getElementById("chartPinjamKembali");
      const imgData = canvas.toDataURL("image/png", 1.0);
      doc.addImage(imgData, "PNG", 15, 35, 180, 70);

      // Ambil data tabel
      const table = document.getElementById("tabelRingkasan");
      const body = [];
      for (let i = 1; i < table.rows.length; i++) {
        const row = [];
        for (let j = 0; j < table.rows[i].cells.length; j++) {
          row.push(table.rows[i].cells[j].innerText);
        }
        body.push(row);
      }

      // Cetak tabel ke PDF
      doc.autoTable({
        head: [['Bulan', 'Tanggal Pinjam', 'Tanggal Kembali', 'Total Peminjaman', 'Total Pengembalian']],
        body: body,
        startY: 110,
        styles: { fontSize: 9 },
        headStyles: { fillColor: [30, 61, 89], fontStyle: 'bold' }
      });

      // Tanda tangan
      const finalY = doc.lastAutoTable.finalY + 15;
      doc.text("Mengetahui,", 150, finalY);
      doc.text("Petugas Inventaris", 150, finalY + 5);
      doc.text("(___________________)", 145, finalY + 25);

      doc.save("Laporan_Peminjaman_Pengembalian.pdf");
    }
  </script>

</body>

</html>
