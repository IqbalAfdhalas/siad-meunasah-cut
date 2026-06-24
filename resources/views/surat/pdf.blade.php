<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>{{ $arsip->nomor_surat }}</title>
    <style>
        * { font-family: DejaVu Serif, serif; }
        body { font-size: 12pt; color: #000; margin: 0; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 4px; }
        .kop .l1 { font-size: 13pt; font-weight: bold; letter-spacing: .5px; }
        .kop .l2 { font-size: 15pt; font-weight: bold; }
        .kop .l3 { font-size: 11pt; }
        .judul { text-align: center; font-weight: bold; text-decoration: underline; font-size: 13pt; margin: 22px 0 2px; }
        .nomor { text-align: center; font-size: 11pt; margin-bottom: 22px; }
        p { line-height: 1.6; text-align: justify; margin: 0 0 10px; }
        table.data { margin: 8px 0 8px 24px; font-size: 12pt; }
        table.data td { padding: 2px 0; vertical-align: top; }
        table.data td.k { width: 150px; }
        table.data td.s { width: 14px; }
        .ttd { margin-top: 30px; width: 100%; }
        .ttd td { vertical-align: top; font-size: 12pt; }
        .ttd .sp { height: 70px; }
    </style>
</head>
<body>
    @php($p = $arsip->pengajuan)
    <div class="kop">
        <div class="l1">PEMERINTAH KABUPATEN ACEH BESAR</div>
        <div class="l1">KECAMATAN LHOKNGA</div>
        <div class="l2">GAMPONG MEUNASAH CUT</div>
        <div class="l3">Alamat: Gampong Meunasah Cut, Kec. Lhoknga, Kab. Aceh Besar</div>
    </div>

    <div class="judul">{{ strtoupper($p?->jenisSurat?->nama_surat ?? 'SURAT KETERANGAN') }}</div>
    <div class="nomor">Nomor: {{ $arsip->nomor_surat }}</div>

    <p>Yang bertanda tangan di bawah ini Keuchik Gampong Meunasah Cut, Kecamatan Lhoknga, Kabupaten Aceh Besar, dengan ini menerangkan bahwa:</p>

    <table class="data">
        <tr><td class="k">Nama</td><td class="s">:</td><td>{{ $p?->user?->nama }}</td></tr>
        <tr><td class="k">NIK</td><td class="s">:</td><td>{{ $p?->user?->nik }}</td></tr>
        <tr><td class="k">Alamat</td><td class="s">:</td><td>{{ $p?->user?->alamat ?: '-' }}</td></tr>
    </table>

    <p>Adalah benar warga Gampong Meunasah Cut. Surat keterangan ini diberikan untuk keperluan
        <strong>{{ $p?->keperluan }}</strong>.@if($p?->keterangan) {{ $p->keterangan }}@endif
    </p>

    <p>Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>

    <table class="ttd">
        <tr>
            <td style="width:55%;"></td>
            <td style="text-align:center;">
                Meunasah Cut, {{ \Illuminate\Support\Carbon::parse($arsip->tanggal_surat)->translatedFormat('d F Y') }}<br>
                Keuchik Gampong Meunasah Cut
                <div class="sp"></div>
                <strong><u>(.............................)</u></strong>
            </td>
        </tr>
    </table>
</body>
</html>
