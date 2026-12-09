<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">

  <title>
    Rekapitulasi {{ $jenisIzin }} - {{ $bulan }} {{ $tahun }}
  </title>

  <style>
    @page {
      margin: 90px 45px 60px 45px;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 9pt;
      color: #1f2933;
      line-height: 1.4;
    }

    /* ===== KOP SURAT ===== */
    .kop {
      width: 100%;
      border-collapse: collapse;
    }

    .kop td {
      border: none;
      padding: 0;
      vertical-align: middle;
    }

    .kop .logo {
      width: 70px;
      text-align: center;
    }

    .kop .logo img {
      width: 62px;
      height: auto;
    }

    .kop .identitas {
      text-align: center;
    }

    .kop .instansi {
      font-size: 10pt;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .kop .sekolah {
      font-size: 15pt;
      font-weight: bold;
      color: #087f3f;
      text-transform: uppercase;
      margin: 2px 0;
    }

    .kop .alamat {
      font-size: 8pt;
      color: #52606d;
    }

    .garis-kop {
      border-top: 3px solid #087f3f;
      border-bottom: 1px solid #087f3f;
      height: 2px;
      margin: 8px 0 14px 0;
    }

    /* ===== JUDUL ===== */
    .judul {
      text-align: center;
      margin-bottom: 14px;
    }

    .judul h2 {
      margin: 0;
      font-size: 13pt;
      text-transform: uppercase;
      text-decoration: underline;
      letter-spacing: 0.5px;
    }

    .judul p {
      margin: 4px 0 0 0;
      font-size: 9pt;
      color: #52606d;
    }

    /* ===== INFORMASI LAPORAN ===== */
    table.plain {
      width: 100%;
      border-collapse: collapse;
    }

    table.plain td {
      border: none;
      padding: 2px 0;
    }

    table.info td.label {
      width: 110px;
    }

    table.info td.sep {
      width: 10px;
    }

    /* ===== BLOK SISWA ===== */
    .siswa {
      margin-bottom: 18px;
    }

    .siswa-head {
      background-color: #087f3f;
      color: #ffffff;
      padding: 6px 10px;
      font-size: 9.5pt;
      font-weight: bold;
      page-break-after: avoid;
    }

    table.data {
      width: 100%;
      border-collapse: collapse;
    }

    table.data th,
    table.data td {
      border: 1px solid #c4ccd4;
      padding: 5px 6px;
      text-align: left;
      vertical-align: top;
      font-size: 8.5pt;
    }

    table.data th {
      background-color: #e3f1e8;
      color: #0b5c2e;
      font-size: 8pt;
      text-transform: uppercase;
      text-align: center;
    }

    table.data tbody tr:nth-child(even) td {
      background-color: #f8faf9;
    }

    table.data tr {
      page-break-inside: avoid;
    }

    thead {
      display: table-header-group;
    }

    .center {
      text-align: center !important;
    }

    /* ===== RINGKASAN ===== */
    table.ringkasan th,
    table.ringkasan td {
      text-align: center;
    }

    table.ringkasan td {
      font-weight: bold;
      font-size: 9.5pt;
    }

    table.ringkasan .total {
      background-color: #f1f3f5;
      color: #087f3f;
    }

    .detail-label {
      margin: 8px 0 3px 0;
      font-size: 8pt;
      font-weight: bold;
      color: #52606d;
      text-transform: uppercase;
    }

    /* ===== STATUS ===== */
    .status {
      font-weight: bold;
      font-size: 8pt;
    }

    .status-approved,
    .status-completed {
      color: #087f3f;
    }

    .status-rejected,
    .status-late {
      color: #c0392b;
    }

    .status-pending {
      color: #b7791f;
    }

    .status-outside {
      color: #2471a3;
    }

    .kosong {
      text-align: center;
      color: #7b8794;
      font-style: italic;
    }
  </style>
</head>

<body>

  {{-- ===== KOP SURAT ===== --}}
  <table class="kop">
    <tr>

      <td class="logo">
        <img src="{{ public_path('assets/img/logo-2.jpg') }}" alt="Logo">
      </td>

      <td class="identitas">

        <div class="sekolah">
          SMA PGRI Cikampek
        </div>

        <div class="alamat">
          Jl. Ir. H. Juanda, Jomin Barat, Kecamatan Kotabaru,
          Kabupaten Karawang, Jawa Barat 41374
          <br>
        </div>

      </td>

      <td class="logo"></td>

    </tr>
  </table>

  <div class="garis-kop"></div>


  {{-- ===== JUDUL ===== --}}
  <div class="judul">

    <h2>
      Rekapitulasi {{ $jenisIzin }}
    </h2>

    <p>
      Periode {{ $bulan }} {{ $tahun }}
    </p>

  </div>


  {{-- ===== INFORMASI LAPORAN ===== --}}
  <table class="plain info">

    <tr>
      <td class="label">Periode Laporan</td>
      <td class="sep">:</td>
      <td>{{ $bulan }} {{ $tahun }}</td>
    </tr>

    <tr>
      <td class="label">Jenis Izin</td>
      <td class="sep">:</td>
      <td>{{ $jenisIzin }}</td>
    </tr>

    <tr>
      <td class="label">Tanggal Cetak</td>
      <td class="sep">:</td>
      <td>
        {{ now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
      </td>
    </tr>

  </table>


  {{-- ===== DATA PER SISWA ===== --}}
  @foreach ($rekap as $item)

  <div class="siswa">

    {{-- Nama Siswa --}}
    <div class="siswa-head">
      {{ $loop->iteration }}. {{ $item['user']->name }}
    </div>


    {{-- Ringkasan Izin --}}
    <table class="data ringkasan">

      <tr>

        @if ($jenisIzin !== 'Izin Keluar')
        <th>Izin Masuk</th>
        @endif

        @if ($jenisIzin !== 'Izin Masuk')
        <th>Izin Keluar</th>
        @endif

        <th>Total Izin</th>

      </tr>

      <tr>

        @if ($jenisIzin !== 'Izin Keluar')
        <td>
          {{ $item['izin_masuk'] }}
        </td>
        @endif

        @if ($jenisIzin !== 'Izin Masuk')
        <td>
          {{ $item['izin_keluar'] }}
        </td>
        @endif

        <td class="total">
          {{ $item['total'] }}
        </td>

      </tr>

    </table>


    {{-- Detail Riwayat --}}
    <div class="detail-label">
      Riwayat Perizinan
    </div>

    <table class="data">

      <thead>
        <tr>

          <th style="width: 6%;">
            No
          </th>

          <th style="width: 20%;">
            Tanggal
          </th>

          <th style="width: 16%;">
            Jenis Izin
          </th>

          <th>
            Alasan
          </th>

          <th style="width: 20%;">
            Status
          </th>

        </tr>
      </thead>

      <tbody>

        @forelse ($item['detail'] as $detail)

        @php

        $status = strtolower($detail['status']);

        [$labelStatus, $kelas] = match ($status) {

        'pending' => [
        'Menunggu Persetujuan',
        'status-pending'
        ],

        'approved' => [
        'Disetujui',
        'status-approved'
        ],

        'rejected' => [
        'Ditolak',
        'status-rejected'
        ],

        'outside' => [
        'Sedang Keluar',
        'status-outside'
        ],

        'completed' => [
        'Kembali',
        'status-completed'
        ],

        'late' => [
        'Terlambat',
        'status-late'
        ],

        'selesai' => [
        'Selesai',
        'status-completed'
        ],

        default => [
        ucfirst($status),
        'status-pending'
        ],

        };

        @endphp

        <tr>

          <td class="center">
            {{ $loop->iteration }}
          </td>

          <td>
            {{ $detail['tanggal']->format('d-m-Y H:i') }}
          </td>

          <td>
            {{ $detail['jenis'] }}
          </td>

          <td>
            {{ $detail['alasan'] }}
          </td>

          <td class="center">
            <span class="status {{ $kelas }}">
              {{ $labelStatus }}
            </span>
          </td>

        </tr>

        @empty

        <tr>
          <td colspan="5" class="kosong">
            Tidak ada riwayat izin.
          </td>
        </tr>

        @endforelse

      </tbody>

    </table>

  </div>

  @endforeach


  {{-- ===== FOOTER & NOMOR HALAMAN ===== --}}
  <script type="text/php">

    if (isset($pdf)) {

            $font = $fontMetrics->getFont("DejaVu Sans", "normal");

            $color = [0.38, 0.42, 0.48];

            $pdf->page_text(
                45,
                810,
                "Dicetak melalui Sistem Informasi E-Izin Sekolah",
                $font,
                7.5,
                $color
            );

            $pdf->page_text(
                470,
                810,
                "Halaman {PAGE_NUM} dari {PAGE_COUNT}",
                $font,
                7.5,
                $color
            );

        }

    </script>

</body>

</html>