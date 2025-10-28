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
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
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

    /* Tombol Returned (baru) */
    .btn-returned {
      background: linear-gradient(135deg, #1e3d59, #27496d);
      color: #fff;
      border: none;
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.3s ease;
    }

    .btn-returned:hover {
      background: linear-gradient(135deg, #27496d, #1e3d59);
      transform: translateY(-1px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      color: #fff;
    }

    .btn-returned i {
      font-size: 15px;
    }
  </style>
</head>
<body>

<div class="container-fluid mt-4">
  <!-- Header -->
  <div class="p-4 mb-4 text-center rounded shadow-sm" style="background-color: #1e3d59; color: white;">
    <h2 class="fw-bold mb-1"><i class="bi bi-box-seam"></i> Kelola Peminjaman</h2>
    <p class="mb-0" style="opacity: 0.8;">Manajemen Data Inventaris Barang</p>
  </div>

  <!-- Tabel -->
  <div class="card border-0 shadow rounded-3">
    <div class="card-body">
      <div class="d-flex justify-content-between mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
          <i class="bi bi-plus-lg"></i> Tambah Peminjam
        </button>
      </div>

      <table id="tabelBarang" class="table table-striped table-hover align-middle text-center">
        <thead style="background-color: #1e3d59; color: white;" class="table-dark">
          <tr>
            <th><i class="bi bi-hash"></i> No</th>
            <th><i class="bi bi-person-circle"></i> Nama Peminjam</th>
            <th><i class="bi bi-box-seam"></i> Nama Barang</th>
            <th><i class="bi bi-calendar-event"></i> Tanggal</th>
            <th><i class="bi bi-journal-text"></i> Keperluan</th>
            <th><i class="bi bi-telephone"></i> Telepon</th>
            <th><i class="bi bi-geo-alt"></i> Alamat</th>
            <th><i class="bi bi-gear"></i> Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($peminjaman as $no=>$data)
          <tr>
            <td>{{ $no+1 }}</td>
            <td>{{ $data->nama }}</td>
            <td>{{ $data->barang->nama}}</td>
            <td>{{ $data->tanggal_kembali}}</td>
            <td>{{ $data->keperluan}}</td>
            <td>{{ $data->telepon}}</td>
            <td>{{ $data->alamat}}</td>
            <td>
              <a href="/peminjaman/edit/{{ $data->id }}" class="btn btn-sm btn-warning text-white">
                <i class="bi bi-pencil"></i> Ubah
              </a>

              <form action="{{ route('peminjam.kembalikan', $data->id) }}" method="post" class="d-inline">
                @csrf
                <button class="btn-returned">
                  <i class="bi bi-arrow-clockwise"></i> Returned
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
          <i class="bi bi-plus-circle me-2 fs-5"></i> Tambah Peminjaman
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4">
        <form action="/peminjaman/tambah" method="post" class="needs-validation" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-box-seam me-2 text-primary"></i>Nama Barang</label>
            <select name="id_barang" class="custom-select mb-3" required>
              <option value=""># Pilih Barang</option>
              @foreach($barang as $data)
              <option value="{{ $data->id }}">{{ $data->nama }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-person-circle me-2 text-success"></i>Nama Peminjam</label>
            <input type="text" class="form-control rounded-3 shadow-sm" name="nama" placeholder="Masukkan Nama" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-calendar-event me-2 text-danger"></i>Tanggal Kembali</label>
            <input type="date" class="form-control rounded-3 shadow-sm" name="tanggal_kembali" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-journal-text me-2 text-warning"></i>Keperluan</label>
            <input type="text" class="form-control rounded-3 shadow-sm" name="keperluan" placeholder="Keperluan Anda" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-telephone me-2 text-info"></i>Telepon</label>
            <input type="text" class="form-control rounded-3 shadow-sm" name="telepon" placeholder="Nomor Telepon" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark"><i class="bi bi-geo-alt me-2 text-danger"></i>Alamat</label>
            <input type="text" class="form-control rounded-3 shadow-sm" name="alamat" placeholder="Masukkan alamat" required>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Close</button>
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
