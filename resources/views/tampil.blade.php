<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Data Mahasiswa</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
    <div class='container'>
        <div class='row justify-content-center align-items-center min-vh-100'>
            <div class='col-md-5'>
                <div class='card shadow-sm'>
                    <div class='card-body p-4'>
                        <h4 class='card-title text-center mb-4'>Data dari Session</h4>
                        <table class='table table-bordered'>
                            <tr>
                                <th style='width:30%'>Nama</th>
                                <td>{{ $nama }}</td>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <td>{{ $nim }}</td>
                            </tr>
                        </table>
                        <div class='d-flex justify-content-between'>
                            <a href='{{ route('form') }}' class='btn btn-outline-primary'>Ubah Data</a>
                            <a href='{{ route('hapus') }}' class='btn btn-outline-danger'>Hapus Session</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
