<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .detail-row {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            width: 150px;
            color: #555;
        }
        .detail-value {
            flex: 1;
            color: #333;
        }
        .btn-back {
            display: inline-block;
            padding: 10px 30px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1><?= $title ?></h1>
        
        <div class="detail-row">
            <div class="detail-label">NIM</div>
            <div class="detail-value"><?= $mahasiswa['nim'] ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Nama</div>
            <div class="detail-value"><?= $mahasiswa['nama'] ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Email</div>
            <div class="detail-value"><?= $mahasiswa['email'] ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Jurusan</div>
            <div class="detail-value"><?= $mahasiswa['jurusan'] ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Alamat</div>
            <div class="detail-value"><?= $mahasiswa['alamat'] ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Tanggal Lahir</div>
            <div class="detail-value"><?= date('d F Y', strtotime($mahasiswa['tanggal_lahir'])) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Dibuat pada</div>
            <div class="detail-value"><?= date('d F Y H:i', strtotime($mahasiswa['created_at'])) ?></div>
        </div>
        
        <a href="/mahasiswa" class="btn-back">← Kembali ke Daftar</a>
    </div>
</body>
</html>