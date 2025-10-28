<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Barang</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
    }
    .gambar-barang {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    thead th {
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: 0.5px;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<div class="container-fluid mt-4">
  <!-- Header -->
  <div class="p-4 mb-4 text-center rounded shadow-sm" style="background-color: #1e3d59; color: white;">
    <h2 class="fw-bold mb-1"><i class="bi bi-box-seam"></i> Kelola Barang</h2>
    <p class="mb-0" style="opacity: 0.8;">Manajemen Data Inventaris Barang</p>
  </div>

  <!-- Tabel -->
  <div class="card border-0 shadow rounded-3">
    <div class="card-body">
      <div class="d-flex justify-content-between mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
          <i class="bi bi-plus-lg"></i> Tambah Barang
        </button>
      </div>

      <table id="tabelBarang" class="table table-striped table-hover align-middle text-center">
        <thead style="background-color: #1e3d59; color: white;" class="table-dark">
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Tipe</th>
            <th>Gambar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($barang as $no=>$data)
          <tr>
            <td>{{ $no+1 }}</td>
            <td>{{ $data->nama }}</td>
            <td>{{ $data->jumlah }}</td>
            <td>{{ $data->tipe }}</td>
            <td>
              @if($data->gambar)
                <img src="/uploads/{{ $data->gambar }}" class="gambar-barang img-thumbnail">
              @else
                <span class="text-muted fst-italic">Enggak Bergambar</span>
              @endif
            </td>
            <td>
              <form action="/mengelola_barang/delete/{{ $data->id }}" method="post" class="d-inline">
                @csrf
                <a href="/mengelola_barang/edit/{{ $data->id }}" class="btn btn-sm btn-warning text-white">
                  <i class="bi bi-pencil"></i> Ubah
                </a>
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

<!-- Modal Tambah Barang -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg border-0 rounded-4" style="background:#f8f9fa; color:#212529;">
      <div class="modal-header rounded-top-4" style="background:linear-gradient(135deg,#495057,#343a40); color:white;">
        <h5 class="modal-title fw-bold d-flex align-items-center" id="tambahModalLabel">
          <i class="bi bi-plus-circle me-2 fs-5"></i> Tambah Barang
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4">
        <form action="/mengelola_barang/tambah" method="post" class="needs-validation" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-box-seam me-2 text-primary"></i>Nama Barang</label>
            <input type="text" class="form-control rounded-3 shadow-sm" name="nama" id="nama" placeholder="Masukkan nama barang" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-123 me-2 text-success"></i>Jumlah</label>
            <input type="number" class="form-control rounded-3 shadow-sm" name="jumlah" id="jumlah" placeholder="Masukkan jumlah" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-tags me-2 text-warning"></i>Tipe</label>
            <input type="text" class="form-control rounded-3 shadow-sm" name="tipe" id="tipe" placeholder="Masukkan tipe barang" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-image me-2 text-info"></i>Upload Gambar</label>
            <input type="file" class="form-control rounded-3 shadow-sm" name="gambar" id="gambar" accept="image/*" required>
            <small class="text-muted">Format: JPG, PNG, max 2MB</small>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-dark">
              <i class="bi bi-save me-2"></i> Simpan Data
            </button>
          </div>
        </form>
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
