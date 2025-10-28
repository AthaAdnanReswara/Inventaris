<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Inventaris</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #2b5876, #4e4376);
      color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dashboard-container {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      padding: 40px 60px;
      width: 90%;
      max-width: 1100px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      backdrop-filter: blur(8px);
      text-align: center;
    }

    h1, h2 {
      font-weight: 600;
    }

    .menu-card {
      background: rgba(255,255,255,0.15);
      border: none;
      border-radius: 16px;
      transition: transform 0.3s ease, background 0.3s ease;
      cursor: pointer;
      color: white;
      padding: 25px 10px;
      height: 180px; /* tinggi sama untuk semua card */
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .menu-card:hover {
      transform: translateY(-8px);
      background: rgba(255,255,255,0.25);
    }

    .menu-card img {
      width: 90px;
      height: 90px;
      object-fit: contain; /* jaga proporsi gambar */
      margin-bottom: 10px;
    }

    .menu-card h4 {
      font-weight: 500;
      font-size: 1.1rem;
    }

    .logout-btn {
      border-radius: 30px;
      padding: 10px 25px;
      margin-top: 30px;
    }

    footer {
      margin-top: 40px;
      color: #ccc;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <div class="dashboard-container">
    <h1>Halo, {{ Auth::user()->name }}</h1>
    <h2 class="mb-5">Selamat datang di Inventaris Saya</h2>

    <div class="row justify-content-center g-4">
      <div class="col-md-3 col-sm-6">
        <a href="/mengelola_barang" class="text-decoration-none text-white">
          <div class="card menu-card">
            <img src="/Gambar/mengelola_barang.png" alt="">
            <h4>Mengelola Barang</h4>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/peminjaman" class="text-decoration-none text-white">
          <div class="card menu-card">
            <img src="/Gambar/peminjaman_barang.png" alt="">
            <h4>Peminjaman Barang</h4>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/pengembalian" class="text-decoration-none text-white">
          <div class="card menu-card">
            <img src="/Gambar/pengembalian_barang.png" alt="">
            <h4>Pengembalian Barang</h4>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/laporan" class="text-decoration-none text-white">
          <div class="card menu-card">
            <img src="/Gambar/laporan_barang.png" alt="">
            <h4>Laporan Barang</h4>
          </div>
        </a>
      </div>
    </div>

    <form action="/logout" method="POST">
      @csrf
      <button class="btn btn-outline-light logout-btn">Logout</button>
    </form>

    <footer>
      <p>© 2025 Sistem Inventaris Sekolah • Dibuat dengan ❤️ oleh Tim PPLG</p>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
