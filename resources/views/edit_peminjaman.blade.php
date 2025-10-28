<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Peminjaman - Dashboard Inventaris</title>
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
      <h2 class="fw-bold mb-1"><i class="bi bi-pencil-square"></i> Edit Peminjaman</h2>
      <p class="mb-0" style="opacity: 0.85;">Anda sedang mengubah data barang: <b>{{ $peminjaman->nama }}</b></p>
    </div>

    <!-- Card Form -->
    <div class="card">
      <div class="card-header">
        <i class="bi bi-box"></i> Form Edit Peminjaman
      </div>
      <form action="/peminjaman/update/{{ $peminjaman->id }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
          <!-- nama barang -->
          <div class="mb-3">
            <label class="form-label fw-semibold text-dark">
              <i class="bi bi-box-seam me-2 text-primary"></i> Nama Barang
            </label>
            <select name="id_barang" class="form-select shadow-sm" required>
              <option value=""># Pilih Barang</option>
              @foreach($barang as $data)
              <option value="{{ $data->id }}">{{ $data->nama }}</option>
              @endforeach
            </select>
          </div>

          <!-- nama -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-person text-primary"></i> Nama </label>
            <input type="text" name="nama" value="{{ $peminjaman->nama }}" class="form-control rounded-3 shadow-sm" required>
          </div>

          <!-- Tanggal kembali -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-calendar-date text-success"></i> Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}" class="form-control rounded-3 shadow-sm" required>
          </div>

          <!-- Keperluan -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-journal-text text-warning"></i> Keperluan</label>
            <input type="text" name="keperluan" value="{{ $peminjaman->keperluan }}" class="form-control rounded-3 shadow-sm" required>
          </div>

          <!-- Telepon -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-telephone text-info"></i> Telepon</label>
            <input type="text" name="telepon" value="{{ $peminjaman->telepon }}" class="form-control rounded-3 shadow-sm" required>
          </div>

          <!-- Alamat -->
          <div class="mb-3">
            <label class="form-label"><i class="bi bi-geo-alt text-danger"></i> Alamat</label>
            <input type="text" name="alamat" value="{{ $peminjaman->alamat }}" class="form-control rounded-3 shadow-sm" required>
          </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
          <a href="/peminjaman" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update peminjaman
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

</body>

</html>
