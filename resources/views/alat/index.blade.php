<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Alat Medis</title>

  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body { padding: 20px; background-color: #f8f9fa; }
    table th, table td { vertical-align: middle !important; }
  </style>
</head>
<body>

<div class="container">
  <h1 class="mb-4">Data Alat Medis</h1>

  <a href="/alat/create" class="btn btn-primary mb-3">Tambah Data</a>

  <table class="table table-bordered table-striped table-hover bg-white">
    <thead class="table-dark">
      <tr>
        <th>Nama Alat</th>
        <th>Merk</th>
        <th>Nomor Seri</th>
        <th>Tahun</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($alat as $a)
      <tr>
        <td>{{ $a->nama_alat }}</td>
        <td>{{ $a->merk }}</td>
        <td>{{ $a->nomor_seri }}</td>
        <td>{{ $a->tahun }}</td>
        <td>
          <a href="/alat/{{ $a->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
          
          <form action="/alat/{{ $a->id }}" method="POST" style="display:inline-block;" onsubmit="return confirmDelete(event)">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<!-- Bootstrap JS CDN + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function confirmDelete(e) {
    if(!confirm('Apakah kamu yakin ingin menghapus data ini?')) {
      e.preventDefault();
      return false;
    }
    return true;
  }
</script>

</body>
</html>
