<!DOCTYPE html>
<html>
<head>
    <title><?= isset($event) ? 'Edit' : 'Tambah' ?> Event</title>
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
            max-width: 500px;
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
            animation: fadeInDown 0.6s ease-out;
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            animation: slideUp 0.8s ease-out;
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
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
            animation: fadeInUp 0.8s ease-out;
            animation-fill-mode: both;
        }
        
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .form-group:nth-child(5) { animation-delay: 0.5s; }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .input-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
            outline: none;
        }
        
        .form-group input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        .form-group input:hover {
            border-color: #667eea;
        }
        
        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 18px;
            pointer-events: none;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus + .input-icon {
            color: #764ba2;
            transform: translateY(-50%) scale(1.1);
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }
        
        .btn-primary {
            flex: 1;
            padding: 15px 30px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            padding: 15px 30px;
            background: transparent;
            color: #667eea;
            border: 2px solid #667eea;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        /* Floating label effect */
        .floating-label {
            position: relative;
        }
        
        .floating-label input {
            padding-top: 25px;
            padding-bottom: 10px;
        }
        
        .floating-label label {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            transition: all 0.3s ease;
            pointer-events: none;
            background: white;
            padding: 0 5px;
            text-transform: none;
            letter-spacing: normal;
            font-weight: normal;
        }
        
        .floating-label input:focus + label,
        .floating-label input:not(:placeholder-shown) + label {
            top: 0;
            font-size: 12px;
            color: #667eea;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Ripple effect for button */
        .ripple {
            position: relative;
            overflow: hidden;
        }
        
        .ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .ripple:active::after {
            width: 300px;
            height: 300px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><?= isset($event) ? 'Edit' : 'Tambah' ?> Event</h2>
        </div>
        
        <div class="form-card">
            <form method="post" action="<?= isset($event) ? site_url('CrudJson/update/'.$event['no']) : site_url('CrudJson/simpan') ?>">
                <div class="form-group floating-label">
                    <input type="text" name="nama_event" value="<?= isset($event) ? $event['nama_event'] : '' ?>" required placeholder=" ">
                    <label>Nama Event</label>
                    <div class="input-icon">🎉</div>
                </div>

                <div class="form-group floating-label">
                    <input type="date" name="tanggal" value="<?= isset($event) ? $event['tanggal'] : '' ?>" required>
                    <label>Tanggal Event</label>
                    <div class="input-icon">📅</div>
                </div>

                <div class="form-group floating-label">
                    <input type="number" name="price" value="<?= isset($event) ? $event['price'] : '' ?>" required placeholder=" ">
                    <label>Harga Tiket</label>
                    <div class="input-icon">💰</div>
                </div>

                <div class="form-group floating-label">
                    <input type="text" name="tempat" value="<?= isset($event) ? $event['tempat'] : '' ?>" required placeholder=" ">
                    <label>Lokasi Event</label>
                    <div class="input-icon">📍</div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-primary ripple">Simpan Event</button>
                    <a href="<?= site_url('CrudJson') ?>" class="btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>