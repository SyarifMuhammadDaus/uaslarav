<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Alat Medis</title>

  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body { padding: 20px; background-color: #f8f9fa; }
    .card { max-width: 600px; margin: auto; }
  </style>
</head>
<body>

<div class="container">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h3 class="mb-0">Tambah Alat Medis</h3>
    </div>
    <div class="card-body">
      <form action="/alat" method="POST">
        @csrf
        <div class="mb-3">
          <label class="form-label">Nama Alat</label>
          <input name="nama_alat" class="form-control" placeholder="Nama Alat" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Merk</label>
          <input name="merk" class="form-control" placeholder="Merk" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nomor Seri</label>
          <input name="nomor_seri" class="form-control" placeholder="Nomor Seri" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Tahun</label>
          <input name="tahun" class="form-control" placeholder="Tahun" type="number" required>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="/alat" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
