<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peminjaman Barang</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f9;
    }

    thead th {
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: 0.5px;
    }

    .custom-select {
      appearance: none;
      background-color: #fff;
      border: 1px solid #ced4da;
      border-radius: 10px;
      padding: 10px 40px 10px 15px;
      font-size: 15px;
      font-weight: 500;
      color: #212529;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
      transition: all 0.2s ease-in-out;
      width: 100%;
      cursor: pointer;
      background-image: url("data:image/svg+xml;utf8,<svg fill='gray' height='20' viewBox='0 0 20 20' width='20' xmlns='http://www.w3.org/2000/svg'><path d='M5.516 7.548l4.484 4.955 4.484-4.955L16 9l-6 6-6-6z'/></svg>");
      background-repeat: no-repeat;
      background-position: right 12px center;
      background-size: 18px;
    }

    .custom-select:focus {
      border-color: #1e3d59;
      outline: none;
      box-shadow: 0 0 0 0.25rem rgba(30, 61, 89, 0.25);
    }

    /* Tombol Cetak Laporan */
    .btn-cetak {
      background: linear-gradient(135deg, #1e3d59, #27496d);
      color: #fff;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 12px;
      border: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .btn-cetak:hover {
      background: linear-gradient(135deg, #27496d, #1e3d59);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
      color: #fff;
      text-decoration: none;
    }

    .btn-cetak:active {
      transform: translateY(0);
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>
<body>

<div class="container-fluid mt-4">
  <!-- Header -->
  <div class="p-4 mb-4 text-center rounded shadow-sm" style="background-color: #1e3d59; color: white;">
    <h2 class="fw-bold mb-1"><i class="bi bi-box-seam"></i> Kelola Pengembalian</h2>
    <p class="mb-0" style="opacity: 0.8;">Manajemen Data Pengembalian Barang</p>
  </div>

  <!-- Tabel -->
  <div class="card border-0 shadow rounded-3">
    <div class="card-body">
      <div class="d-flex justify-content-between mb-3">
        <a href="/cetak_laporan" class="btn-cetak">
          <i class="bi bi-printer"></i> Cetak Laporan
        </a>
      </div>

      <table id="tabelBarang" class="table table-striped table-hover align-middle text-center">
        <thead style="background-color: #1e3d59; color: white;" class="table-dark">
          <tr>
            <th><i class="bi bi-hash"></i> No</th>
            <th><i class="bi bi-person-circle"></i> Nama</th>
            <th><i class="bi bi-box-seam"></i> Nama Barang</th>
            <th><i class="bi bi-calendar-event"></i> Tanggal Pinjam</th>
            <th><i class="bi bi-journal-text"></i> Tanggal Kembali</th>
            <th><i class="bi bi-telephone"></i> Dikembalikan</th>
            <th><i class="bi bi-geo-alt"></i> Alamat</th>
            <th><i class="bi bi-geo-alt"></i> Status</th>
            <th><i class="bi bi-gear"></i> Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pengembalian as $no=>$data)
          <tr>
            <td>{{ $no+1 }}</td>
            <td>{{ $data->nama_peminjam }}</td>
            <td>{{ $data->barang->nama}}</td>
            <td>{{ $data->tanggal_pinjam}}</td>
            <td>{{ $data->tanggal_kembali}}</td>
            <td>{{ $data->tanggal_dikembalikan}}</td>
            <td>{{ $data->alamat}}</td>
            <td>{{ $data->status}}</td>
            <td>
              <form action="/pengembalian/delete/{{ $data->id }}" method="post" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini ?')">
                  <i class="bi bi-trash"></i> Hapus
                </button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div class="d-flex justify-content-between mb-3">
        <a href="/dashboard" class="btn btn-outline-dark">
          <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
  Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: "{{ session('success') }}",
      showConfirmButton: false,
      timer: 2100
  });
</script>
@endif

@if(session('error'))
<script>
  Swal.fire({
      icon: 'error',
      title: 'Gagal!',
      text: "{{ session('error') }}",
      showConfirmButton: false,
      timer: 2100
  });
</script>
@endif

</body>
</html>
