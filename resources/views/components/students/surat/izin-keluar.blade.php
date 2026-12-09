<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Surat Izin Keluar</title>

  <style>
    @page {
      /* Lebar 58mm dan tinggi auto agar kertas thermal terpotong pas sesuai panjang konten */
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
      /* Lebar optimal di dalam area cetak 58mm */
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

    .qr-section {
      text-align: center;
      margin-top: 4px;
    }

    .qr-section p {
      font-size: 8px;
      margin: 3px 0 0;
    }

    .qr {
      border-collapse: collapse;
      margin: 0 auto;
    }

    .qr td {
      padding: 0;
      font-size: 0;
      line-height: 0;
      background: #fff;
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
  </style>

  @php
  $quiet = 1;
  $n = $matrix->getWidth();
  // Ukuran sel QR disesuaikan agar pas di kertas 58mm (~120px)
  $size = max(2, (int) floor(120 / ($n + 2 * $quiet)));
  @endphp

</head>

<body>
  <div class="receipt">

    <div class="sekolah">SMA PGRI Cikampek</div>
    <div class="judul">SURAT IZIN KELUAR</div>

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
        <td>Alasan</td>
        <td>:</td>
        <td>{{ $izin->alasan }}</td>
      </tr>
      <tr>
        <td>Waktu</td>
        <td>:</td>
        <td>{{ $izin->created_at->format('d/m/Y H:i') }}</td>
      </tr>
      <tr>
        <td>Durasi</td>
        <td>:</td>
        <td>{{ $izin->durasi_izin }} menit</td>
      </tr>
      <tr>
        <td>Disetujui</td>
        <td>:</td>
        <td>{{ $izin->guru?->name ?? '-' }}</td>
      </tr>
    </table>

    <div class="separator"></div>

    <div class="qr-section">
      <table class="qr" cellspacing="0" cellpadding="0">
        @for ($y = -$quiet; $y < $n + $quiet; $y++) <tr>
          @for ($x = -$quiet; $x < $n + $quiet; $x++) @php $dark=$x>= 0 && $y >= 0 && $x < $n && $y < $n && $matrix->
              get($x, $y) === 1;
              @endphp
              <td width="{{ $size }}" height="{{ $size }}" bgcolor="{{ $dark ? '#000000' : '#ffffff' }}"
                style="width: {{ $size }}px; height: {{ $size }}px; padding: 0; font-size: 0; line-height: 0; background: {{ $dark ? '#000' : '#fff' }};">
              </td>
              @endfor
              </tr>
              @endfor
      </table>

      <p>Scan QR Code kepada petugas</p>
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