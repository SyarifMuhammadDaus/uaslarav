<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Alat Medis</title>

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
    <div class="card-header bg-warning text-dark">
      <h3 class="mb-0">Edit Alat Medis</h3>
    </div>
    <div class="card-body">
      <form action="/alat/{{ $alat->id }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label">Nama Alat</label>
          <input name="nama_alat" value="{{ $alat->nama_alat }}" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Merk</label>
          <input name="merk" value="{{ $alat->merk }}" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nomor Seri</label>
          <input name="nomor_seri" value="{{ $alat->nomor_seri }}" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Tahun</label>
          <input name="tahun" value="{{ $alat->tahun }}" class="form-control" type="number" required>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="/alat" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
