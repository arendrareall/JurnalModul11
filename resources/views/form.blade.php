<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Form Data Mahasiswa</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
    <div class='container'>
        <div class='row justify-content-center align-items-center min-vh-100'>
            <div class='col-md-5'>
                <div class='card shadow-sm'>
                    <div class='card-body p-4'>
                        <h4 class='card-title text-center mb-4'>Input Data Mahasiswa</h4>
                        <form method='POST' action='{{ route('simpan') }}'>
                            @csrf
                            <div class='mb-3'>
                                <label for='nama' class='form-label'>Nama</label>
                                <input type='text' name='nama' id='nama' value='{{ old('nama') }}'
                                    class='form-control @error('nama') is-invalid @enderror'>
                                @error('nama')
                                    <div class='invalid-feedback'>{{ $message }}</div>
                                @enderror
                            </div>
                            <div class='mb-3'>
                                <label for='nim' class='form-label'>NIM</label>
                                <input type='text' name='nim' id='nim' value='{{ old('nim') }}'
                                    class='form-control @error('nim') is-invalid @enderror'>
                                @error('nim')
                                    <div class='invalid-feedback'>{{ $message }}</div>
                                @enderror
                            </div>
                            <div class='d-grid'>
                                <button type='submit' class='btn btn-primary'>Simpan ke Session</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
