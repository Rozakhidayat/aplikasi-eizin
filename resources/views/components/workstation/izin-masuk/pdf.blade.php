<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Surat Izin Masuk</title>

  <style>
    @page {
      /* Lebar 58mm dan tinggi auto agar kertas thermal terpotong pas */
      size: 58mm auto;
      margin: 2mm;
    }

    * {
      box-sizing: border-box;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      font-size: 10px;
      line-height: 1.25;
      color: #000;
      background: #fff;
    }

    .receipt {
      width: 50mm;
      margin: 0 auto;
    }

    .sekolah {
      text-align: center;
      font-weight: bold;
      font-size: 11px;
    }

    .judul {
      text-align: center;
      font-weight: bold;
      font-size: 10px;
      margin-top: 2px;
    }

    .separator {
      border-top: 1px dashed #000;
      margin: 4px 0;
    }

    .data {
      width: 100%;
      border-collapse: collapse;
    }

    .data td {
      padding: 1px 0;
      vertical-align: top;
      font-size: 10px;
    }

    .data td:first-child {
      width: 28%;
    }

    .data td:nth-child(2) {
      width: 4%;
    }

    .data td:last-child {
      width: 68%;
      font-weight: bold;
      word-wrap: break-word;
    }

    .keterangan {
      text-align: center;
      font-size: 9px;
      margin-top: 4px;
      font-style: italic;
    }

    .petugas {
      text-align: center;
      font-size: 8px;
      margin-top: 4px;
    }

    .petugas .nama {
      font-weight: bold;
      font-size: 9px;
    }

    .petugas p {
      margin: 2px 0 0;
      font-size: 7px;
      color: #333;
    }
  </style>
</head>

<body>
  <div class="receipt">

    <div class="sekolah">SMA PGRI Cikampek</div>
    <div class="judul">SURAT IZIN MASUK</div>

    <div class="separator"></div>

    <table class="data">
      <tr>
        <td>Nama</td>
        <td>:</td>
        <td>{{ $izin->user->name }}</td>
      </tr>
      <tr>
        <td>Kelas</td>
        <td>:</td>
        <td>{{ $izin->user->kelas ?? '-' }}</td>
      </tr>
      <tr>
        <td>Tanggal</td>
        <td>:</td>
        <td>{{ $izin->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
      </tr>
      <tr>
        <td>Alasan</td>
        <td>:</td>
        <td>{{ $izin->alasan }}</td>
      </tr>
      <tr>
        <td>Waktu Pemeriksaan</td>
        <td>:</td>
        <td>{{ \Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
      </tr>
    </table>

    <div class="separator"></div>

    <div class="keterangan">
      Siswa telah diperiksa dan diizinkan masuk ke lingkungan sekolah.
    </div>

    <div class="separator"></div>

    <div class="petugas">
      Petugas: <span class="nama">
        {{ $izin->workstation?->name ?? '-' }}
      </span>
      <p>
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
      </p>
    </div>

  </div>
</body>

</html>