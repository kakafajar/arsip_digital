<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Disposisi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 800px; /* A4 width approx */
            margin: 0 auto;
            border: 1px solid #000;
        }
        .header {
            display: flex;
            border-bottom: 2px solid #000;
            padding: 10px;
            align-items: center;
        }
        .logo {
            width: 150px;
            margin-right: 20px;
        }
        .logo img {
            width: 100%;
        }
        .title {
            flex-grow: 1;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
        }
        .row {
            display: flex;
            border-bottom: 1px solid #000;
        }
        .col-label {
            width: 120px;
            padding: 5px;
            border-right: 1px solid #000;
            background-color: #f0f0f0;
        }
        .col-value {
            flex-grow: 1;
            padding: 5px;
        }
        .section-title {
            text-align: center;
            font-weight: bold;
            padding: 5px;
            border-bottom: 1px solid #000;
            background-color: #ddd;
        }
        .unit-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 10px;
            gap: 10px;
        }
        .unit-item {
            display: flex;
            align-items: center;
        }
        .checkbox {
            width: 15px;
            height: 15px;
            border: 1px solid #000;
            margin-right: 10px;
            display: inline-block;
        }
        .checked {
            background-color: #000; /* Simple checkmark simulation */
            position: relative;
        }
        .checked::after {
            content: '✔';
            position: absolute;
            color: white;
            top: -3px;
            left: 1px;
            font-size: 12px;
        }
        .disposisi-area {
            height: 300px; /* Large space for writing */
            border-bottom: 1px solid #000;
            padding: 10px;
        }
        .footer {
            padding: 10px;
            font-size: 10px;
        }
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <button class="no-print" onclick="window.print()" style="margin-bottom: 20px; padding: 10px 20px;">Cetak</button>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <!-- Using a placeholder or base64 if available, text for now -->
                <h1 style="color: #1f2937; font-size: 24px; margin: 0;">bulog</h1>
                <small>mengantarkan kebaikan</small>
            </div>
            <div class="title">
                LEMBAR DISPOSISI<br>
                PERUSAHAAN UMUM (PERUM) BULOG<br>
                KANTOR CABANG KARAWANG
            </div>
        </div>

        <!-- Meta Data -->
        <div class="row">
            <div class="col-label">No. Agenda</div>
            <div class="col-value">{{ $surat->id }}</div> <!-- Assuming ID is used as Agenda No -->
        </div>
        <div class="row">
            <div class="col-label">Asal Surat</div>
            <div class="col-value">{{ $surat->asal_surat }}</div>
        </div>
        <div class="row">
            <div class="col-label">No. Surat</div>
            <div class="col-value">{{ $surat->nomor_surat }}</div>
        </div>
        <div class="row">
            <div class="col-label">Tgl. Terima</div>
            <div class="col-value">{{ $surat->tanggal_terima }}</div>
        </div>
        <div class="row">
            <div class="col-label">Perihal</div>
            <div class="col-value">{{ $surat->perihal }}</div>
        </div>

        <!-- Unit Kerja -->
        <div class="section-title">UNIT KERJA</div>
        <div class="unit-grid">
            @foreach($units as $unit)
            <div class="unit-item">
                <div class="checkbox"></div>
                <span>{{ $unit->nama_unit }}</span>
            </div>
            @endforeach
        </div>

        <!-- Disposisi Area -->
        <div class="disposisi-area">
            <strong>DISPOSISI :</strong>
            <!-- Empty space for manual writing -->
        </div>

        <div class="footer">
            CATATAN :
        </div>
    </div>

    <script>
        window.onload = function() {
            // Optional: Auto print
            // window.print();
        }
    </script>
</body>
</html>
