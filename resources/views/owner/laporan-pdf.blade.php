<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Fauzan Net</title>
<style>
  @page { margin: 28px 32px; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
  h1 { font-size: 16px; margin: 0 0 2px; }
  h2 { font-size: 11.5px; margin: 16px 0 5px; color: #1e3a8a; }
  .redup { color: #64748b; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #cbd5e1; padding: 4px 6px; text-align: left; vertical-align: top; }
  th { background: #e2e8f0; font-size: 9.5px; }
  td.r, th.r { text-align: right; }
  .ringkas td { width: 25%; border: 1px solid #cbd5e1; padding: 7px 8px; }
  .ringkas .n { font-size: 13px; font-weight: bold; margin-top: 2px; }
  .kosong { color: #64748b; font-style: italic; }
  .foot { margin-top: 14px; font-size: 8.5px; color: #64748b; }
</style>
</head>
<body>
  <h1>Laporan Fauzan Net</h1>
  <div class="redup">PT FNI Teknologi Digital &middot; Periode {{ $rentangLabel }}</div>
  <div class="redup">Dicetak {{ $dicetak }}</div>

  <h2>Ringkasan</h2>
  <table class="ringkas">
    <tr>
      <td><div class="redup">Pendapatan kotor</div><div class="n">{{ $stat['pendapatan'] }}</div></td>
      <td><div class="redup">Refund dikembalikan</div><div class="n">{{ $stat['refund'] }}</div></td>
      <td><div class="redup">Pendapatan bersih</div><div class="n">{{ $stat['bersih'] }}</div></td>
      <td><div class="redup">Booking dibayar</div><div class="n">{{ $stat['booking'] }}</div></td>
    </tr>
  </table>

  <h2>Per layanan</h2>
  @if (count($layanan))
    <table>
      <tr><th>Layanan</th><th class="r">Jumlah booking</th><th class="r">Total</th></tr>
      @foreach ($layanan as $l)
        <tr><td>{{ $l['nama'] }}</td><td class="r">{{ $l['jumlah'] }}</td><td class="r">{{ $l['total'] }}</td></tr>
      @endforeach
    </table>
  @else
    <div class="kosong">Belum ada data pada periode ini.</div>
  @endif

  <h2>Metode pembayaran</h2>
  @if (count($metode))
    <table>
      <tr><th>Metode</th><th class="r">Jumlah transaksi</th><th class="r">Total</th></tr>
      @foreach ($metode as $m)
        <tr><td>{{ $m['nama'] }}</td><td class="r">{{ $m['jumlah'] }}</td><td class="r">{{ $m['total'] }}</td></tr>
      @endforeach
    </table>
  @else
    <div class="kosong">Belum ada data pada periode ini.</div>
  @endif

  <h2>Status booking (dibuat pada periode ini)</h2>
  <table>
    <tr><th>Status</th><th class="r">Jumlah</th></tr>
    @foreach ($statusBooking as $s)
      <tr><td>{{ $s['label'] }}</td><td class="r">{{ $s['jumlah'] }}</td></tr>
    @endforeach
  </table>

  <h2>Daftar transaksi</h2>
  @if (count($transaksi))
    <table>
      <tr><th>Waktu bayar</th><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Metode</th><th class="r">Jumlah</th></tr>
      @foreach ($transaksi as $t)
        <tr>
          <td>{{ $t['waktu'] }}</td><td>{{ $t['kode'] }}</td><td>{{ $t['pelanggan'] }}</td>
          <td>{{ $t['layanan'] }}</td><td>{{ $t['metode'] }}</td><td class="r">{{ $t['jumlah'] }}</td>
        </tr>
      @endforeach
    </table>
    @if (count($transaksi) >= 500)
      <div class="foot">Menampilkan 500 transaksi pertama. Gunakan unduhan CSV untuk data lengkap.</div>
    @endif
  @else
    <div class="kosong">Belum ada transaksi pada periode ini.</div>
  @endif

  <div class="foot">Dokumen ini dibuat otomatis oleh sistem reservasi Fauzan Net (prototipe).</div>
</body>
</html>