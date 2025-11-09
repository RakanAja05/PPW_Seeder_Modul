<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Baru Ditambahkan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 0 0 5px 5px;
        }
        .book-info {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #4CAF50;
            border-radius: 3px;
        }
        .book-info p {
            margin: 8px 0;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #777;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Buku Baru Ditambahkan!</h1>
    </div>
    
    <div class="content">
        <p>Halo,</p>
        <p>Kami dengan senang hati memberitahukan bahwa buku baru telah ditambahkan ke dalam sistem Toko Buku.</p>
        
        <div class="book-info">
            <h2 style="margin-top: 0; color: #4CAF50;">Detail Buku</h2>
            <p><span class="label">Judul:</span> {{ $buku->judul_buku }}</p>
            <p><span class="label">Penulis:</span> {{ $buku->penulis }}</p>
            <p><span class="label">Harga:</span> Rp{{ number_format($buku->harga, 0, ',', '.') }}</p>
            <p><span class="label">Tanggal Terbit:</span> {{ \Carbon\Carbon::parse($buku->tanggal_terbit)->format('d F Y') }}</p>
        </div>
        
        <p>Terima kasih telah menggunakan sistem Toko Buku kami.</p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim secara otomatis oleh sistem Toko Buku.</p>
        <p>&copy; {{ date('Y') }} Toko Buku. All rights reserved.</p>
    </div>
</body>
</html>
