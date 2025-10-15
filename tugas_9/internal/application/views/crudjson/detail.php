<!DOCTYPE html>
<html>
<head>
    <title>Detail Event</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            max-width: 600px;
            width: 100%;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            color: white;
        }
        
        .header h2 {
            font-size: 2.5rem;
            font-weight: 300;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .event-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .event-item {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding: 15px;
            border-radius: 12px;
            background: rgba(102, 126, 234, 0.05);
            transition: all 0.3s ease;
        }
        
        .event-item:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: translateX(5px);
        }
        
        .event-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            color: white;
            font-size: 20px;
            flex-shrink: 0;
        }
        
        .event-content {
            flex: 1;
        }
        
        .event-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .event-value {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }
        
        .event-value.price {
            color: #27ae60;
            font-size: 24px;
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            padding: 15px 30px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 30px;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        .back-button::before {
            content: '←';
            margin-right: 10px;
            font-size: 18px;
        }
        
        .not-found {
            text-align: center;
            color: white;
            font-size: 18px;
        }
        
        .not-found h3 {
            margin-bottom: 20px;
            font-size: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Detail Event</h2>
        </div>

        <?php if (isset($event)) : ?>
            <div class="event-card">
                <div class="event-item">
                    <div class="event-icon">#</div>
                    <div class="event-content">
                        <div class="event-label">Nomor</div>
                        <div class="event-value"><?= $event['no'] ?></div>
                    </div>
                </div>
                
                <div class="event-item">
                    <div class="event-icon">🎉</div>
                    <div class="event-content">
                        <div class="event-label">Nama Event</div>
                        <div class="event-value"><?= $event['nama_event'] ?></div>
                    </div>
                </div>
                
                <div class="event-item">
                    <div class="event-icon">📅</div>
                    <div class="event-content">
                        <div class="event-label">Tanggal</div>
                        <div class="event-value"><?= date('d F Y', strtotime($event['tanggal'])) ?></div>
                    </div>
                </div>
                
                <div class="event-item">
                    <div class="event-icon">💰</div>
                    <div class="event-content">
                        <div class="event-label">Harga Tiket</div>
                        <div class="event-value price">Rp <?= number_format($event['price'], 0, ',', '.') ?></div>
                    </div>
                </div>
                
                <div class="event-item">
                    <div class="event-icon">📍</div>
                    <div class="event-content">
                        <div class="event-label">Lokasi</div>
                        <div class="event-value"><?= $event['tempat'] ?></div>
                    </div>
                </div>
                
                <a href="<?= site_url('CrudJson') ?>" class="back-button">Kembali ke Daftar</a>
            </div>
        <?php else : ?>
            <div class="event-card not-found">
                <h3>Data Tidak Ditemukan</h3>
                <p>Maaf, data event yang Anda cari tidak tersedia.</p>
                <a href="<?= site_url('CrudJson') ?>" class="back-button">Kembali</a>
            </div>
        <?php endif ?>
    </div>
</body>
</html>