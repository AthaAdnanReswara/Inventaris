<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Barang - Dashboard Inventaris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background-color: #f4f6f9;
      font-family: "Segoe UI", sans-serif;
    }

    /* Header */
    .header {
      background-color: #1e3d59;
      color: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
      margin-bottom: 30px;
    }

    /* Card */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .card-header {
      background: linear-gradient(135deg, #495057, #343a40);
      color: white;
      font-weight: bold;
      border-radius: 12px 12px 0 0;
    }

    .form-label {
      font-weight: 600;
    }

    /* Gambar seragam */
    .gambar-barang {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
      margin-bottom: 10px;
    }

    /* Tombol */
    .btn-primary {
      background-color: #1e3d59;
      border: none;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background-color: #162c40;
    }

    .btn-outline-dark {
      border-radius: 8px;
    }
  </style>
</head>

<body>

  <div class="container mt-5">
    <!-- Header -->
    <div class="header text-center">
      <h2 class="fw-bold mb-1"><i class="bi bi-pencil-square"></i> Edit Barang</h2>
      <p class="mb-0" style="opacity: 0.85;">Anda sedang mengubah data barang: <b>{{ $barang->nama }}</b></p>
    </div>

    <!-- Card Form -->
    <div class="card">
      <div class="card-header">
        <i class="bi bi-box"></i> Form Edit Barang
      </div>
      <form action="/mengelola_barang/update/{{ $barang->id }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
          <!-- Nama Barang -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-box-seam text-primary"></i> Nama Barang</label>
            <input type="text" name="nama" value="{{ $barang->nama }}" class="form-control rounded-3 shadow-sm" required>
          </div>

          <!-- Jumlah -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-123 text-success"></i> Jumlah</label>
            <input type="number" name="jumlah" value="{{ $barang->jumlah }}" class="form-control rounded-3 shadow-sm" required>
          </div>

          <!-- Tipe -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-tags text-warning"></i> Tipe</label>
            <input type="text" name="tipe" value="{{ $barang->tipe }}" class="form-control rounded-3 shadow-sm" required>
          </div>

          <!-- Gambar -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-image text-info"></i> Gambar</label><br>
            @if($barang->gambar)
              <img src="/uploads/{{ $barang->gambar }}" class="gambar-barang">
            @else
              <span class="text-muted fst-italic">Enggak Bergambar</span>
            @endif
            <input type="file" name="gambar" class="form-control mt-2 rounded-3 shadow-sm" >
            <small class="text-muted">Format: JPG, PNG, max 2MB</small>
          </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
          <a href="/mengelola_barang" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update Barang
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

</body>

</html>
