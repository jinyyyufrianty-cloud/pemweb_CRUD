<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Mahasiswa - Query Builder</title>
    <style>
        body { font-family: sans-serif; padding: 30px; max-width: 900px; margin: auto; }
        form.kotak-form { background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button, a.btn { padding: 8px 14px; cursor: pointer; border: none; border-radius: 4px; color: white; text-decoration: none; font-size: 13px; display: inline-block; }
        .btn-tambah { background: #28a745; }
        .btn-update { background: #007bff; }
        .btn-edit { background: #f0ad4e; color: black !important; padding: 5px 10px; }
        .btn-hapus { background: #dc3545; padding: 5px 10px; }
        .btn-batal { background: #6c757d; }
        .info-total { background: #e0f7ff; border-left: 4px solid #00bfff; padding: 10px 15px; margin-bottom: 15px; font-weight: bold; color: #005f80; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        
        /* Warna judul tabel biru cerah sesuai pilihan */
        th {
            background-color: #00bfff;
            color: #ffffff;
        }
        
        /* Efek warna lembut saat baris disorot kursor */
        tbody tr:hover {
            background-color: #e0f7ff;
        }
    </style>
</head>
<body>

    <h2>{{ $editData ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru' }}</h2>

    <form class="kotak-form" action="{{ $editData ? '/mahasiswa/update/' . $editData->id : '/mahasiswa/tambah' }}" method="POST">
        @csrf
        <input type="text" name="nim" placeholder="NIM" value="{{ $editData->nim ?? '' }}" required>
        <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ $editData->nama ?? '' }}" required>
        <input type="text" name="jurusan" placeholder="Jurusan" value="{{ $editData->jurusan ?? '' }}" required>
        <input type="number" name="angkatan" placeholder="Angkatan" value="{{ $editData->angkatan ?? '' }}" required>

        @if ($editData)
            <button type="submit" class="btn-update">Simpan Perubahan</button>
            <a href="/tabel-mahasiswa" class="btn btn-batal">Batal</a>
        @else
            <button type="submit" class="btn-tambah">+ Simpan</button>
        @endif
    </form>

    <h2>Daftar Mahasiswa</h2>

    <div class="info-total">
        Total Mahasiswa: {{ $total }} orang
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $index => $mhs)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->jurusan }}</td>
                <td>{{ $mhs->angkatan }}</td>
                <td>
                    <a href="/mahasiswa/edit/{{ $mhs->id }}" class="btn btn-edit">Edit</a>
                    <a href="/mahasiswa/hapus/{{ $mhs->id }}" class="btn btn-hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>