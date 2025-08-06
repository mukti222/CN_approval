<style>
    .nomor, table, th, td {
        font-size: 8px;
        font-family: sans-serif;
    }
    td {
        text-align: center;
    }
    .blankspace {width:10px; }
    .approval-table {
        table-layout: fixed;
    }
    .approval-table td {
        width: 100px;
        max-width: 100px;
        word-break: break-word;
        overflow-wrap: break-word;
        text-align: center;
        vertical-align: middle;
        /* font-size : 6px !important ; */
    }
    .name {
        font-size : 6px !important ;
    }
</style>

<div class="container">
    <h3 style="text-align: center; margin: 0px !important;">FORM USULAN CN</h3>
    <p class="nomor" style="margin:0; font-size:10px; text-align:center;"><b>No: {{ $ucn->no }}</b></p>
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--====================== Informasi Pelanggan ===================  --}}
    <div border='1' style=" width:90%;margin-top:10px; margin-left:0;">
      <p style="  padding-left:5px; padding:1px; border:1px solid black; margin:0; font-weight:bold; font-size:12px;">Informasi Pelanggan</p>
    </div>
    <div style=" padding-right: 60%; padding-left: 5%; ">
        <table style="border-collapse: collapse; width:100%;" cellpadding="5" cellspacing="0">
            <tbody>
                <tr style="padding:0; margin:0;">
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; width:100px; padding:2px 0 2px 0; margin:0;">Nama Pelanggan</td>
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; padding:2px 0 2px 0; margin:0;">: {{ $ucn->nama_pelanggan }}</td>
                </tr>
                <tr style="padding:0; margin:0;">
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; width:100px; padding:0 0 2px 0; margin:0;">Tanggal Pengajuan</td>
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; padding:0 0 2px 0; margin:0;">
                        : {{ \Carbon\Carbon::parse($ucn->tanggal_pengajuan)->format('d/m/Y') }}
                    </td>
                </tr>
                @php
                    function bulanIndonesia($periode) {
                        $bulan = [
                            '01' => 'JANUARI',
                            '02' => 'FEBRUARI',
                            '03' => 'MARET',
                            '04' => 'APRIL',
                            '05' => 'MEI',
                            '06' => 'JUNI',
                            '07' => 'JULI',
                            '08' => 'AGUSTUS',
                            '09' => 'SEPTEMBER',
                            '10' => 'OKTOBER',
                            '11' => 'NOVEMBER',
                            '12' => 'DESEMBER',
                        ];
                        if (!$periode) return '';
                        $parts = explode('-', $periode);
                        if(count($parts) == 2) {
                            $tahun = $parts[0];
                            $bln = $parts[1];
                            return (isset($bulan[$bln]) ? $bulan[$bln] : $bln) . ' ' . $tahun;
                        }
                        return $periode;
                    }
                @endphp
                <tr style="padding:0; margin:0;">
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; padding:0 0 2px 0; margin:0;">Periode CN</td>
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; padding:0 0 2px 0; margin:0;">: {{ bulanIndonesia($ucn->periode_awal) }} - {{ bulanIndonesia($ucn->periode_akhir) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
{{--====================== END of Informasi Pelanggan ===================  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--====================== Table informasi Produk CN ====================  --}}
    <div style="width:90%; margin-top:10px; margin-left:0;">
        <p style="padding-left:5px; padding:1px; border-left:1px solid black; border-top:none; border-right:none; border-bottom:none; margin:0; font-weight:bold; font-size:12px;">
            Informasi Produk, Harga, dan CN
        </p>
    </div>
    <table style="border-collapse: collapse; width:100%; border:1px solid black;" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th style="border:1px solid black;">No</th>
                <th style="border:1px solid black;">LOB</th>
                <th style="border:1px solid black; white-space:nowrap;">Kode Produk</th>
                <th style="border:1px solid black;">Nama Produk</th>
                <th style="border:1px solid black; white-space:nowrap;">HET (Excl)</th>
                <th style="border:1px solid black;">Harga Khusus (Excl)</th>
                <th style="border:1px solid black;">HET vs HK (%)</th>
                <th style="border:1px solid black; white-space:nowrap;">CN / Unit (Rp)</th>
                <th style="border:1px solid black; white-space:nowrap;">HET vs </br> Harga Akhir (%)</th>
                <th style="border:1px solid black; white-space:nowrap;">Harga Akhir </br> (HK - CN)</th>
                <th style="border:1px solid black;">Keterangan (Jika ada Bonus)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ucn_informasi_produk_hargadan_cn as $i => $produk)
            <tr>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap;">{{ $i+1 }}</td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap;">{{ $produk->lob }}</td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap;">{{ $produk->kode_produk }}</td>
                <td style="border:1px solid black; padding:1px 10px; height:3px; white-space:nowrap;">Kalvidog Kalvidog Kalvidog</td>
                {{-- <td style="height:10px; white-space:nowrap; border:0;">{{ $produk->nama_produk }}</td> --}}
                <td style="border:1px solid black; padding:1px; height:3px; font-size:8px; line-height:1; white-space:nowrap; text-align:right;">
                    {{ number_format($produk->het, 0, ',', '.') }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ number_format($produk->harga_khusus, 0, ',', '.') }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ number_format($produk->het_vs_hk, 2, ',', '.') }}%
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ number_format($produk->cn, 0, ',', '.') }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ number_format($produk->het_vs_harga_akhir, 2, ',', '.') }}%
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ number_format($produk->harga_akhir, 0, ',', '.') }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px;">{{ $produk->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
{{-- ===================== End of Table informasi produk CN=============== --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--====================== Informasi Penerima ===================  --}}
    <div border='1' style=" width:90%;margin-top:10px; margin-left:0;">
      <p style="  padding-left:5px; padding:1px; border:1px solid black; margin:0; font-weight:bold; font-size:12px;">Informasi Penerima CN :</p>
    </div>
    <div style=" padding-right: 60%; padding-left: 5%; ">
        <table style="border-collapse: collapse; width:100%;" cellpadding="5" cellspacing="0">
            <tbody>
                <tr style="padding:0; margin:0;">
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; width:100px; padding:2px 0 2px 0; margin:0;">Nama</td>
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; padding:2px 0 2px 0; margin:0;">: {{ $ucn-> penerima_nama }}</td>
                </tr>
                <tr style="padding:0; margin:0;">
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; width:100px; padding:2px 0 2px 0; margin:0;">Jabatan</td>
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; padding:2px 0 2px 0; margin:0;">: {{ $ucn-> penerima_jabatan }}</td>
                </tr>
                <tr style="padding:0; margin:0;">
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; width:100px; padding:2px 0 2px 0; margin:0;">No Telp</td>
                    <td style="text-align:left; white-space:nowrap; font-weight:bold; padding:2px 0 2px 0; margin:0;">: {{ $ucn-> penerima_nohp }}</td>
                </tr>
            </tbody>
        </table>
    </div>
{{--======================= End Infrmasi Penerima ===================== --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--====================== Alasan/ Keterangan CN ===================  --}}
 <div border='1' style=" width:90%;margin-top:10px; margin-left:0;">
    <p style="  padding-left:5px; padding:1px; border:1px solid black; margin:0; font-weight:bold; font-size:12px;">Alasan / Keterangan CN :</p>
  </div>
  <div style=" padding-left: 5%; ">
      <table style="border-collapse: collapse; width:100%;" cellpadding="5" cellspacing="0">
          <tbody>
              <tr style="padding:0; margin:0;">
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:100px; padding:2px 0 2px 0; margin:0;">Alasan Pemberian CN :</td>
                  {{-- <td style="text-align:left; white-space:nowrap; padding:2px 0 2px 0; margin:0;">: {{ $ucn-> alasan_pemberian_cn  }}</td> --}}
              </tr>
              <tr style="padding:0; margin:0;">
                  <td colspan="2" style="text-align:left; white-space:normal; padding:2px 0 2px 0; margin:0;">
                      {{ $ucn-> alasan_pemberian_cn ? $ucn-> alasan_pemberian_cn : '-' }}
                  </td>
              </tr>
          </tbody>
      </table>
  </div>
{{--======================= End Infrmasi Penerima ===================== --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--====================== Syarat dan Ketentuan  ===================  --}}
 <div border='1' style=" width:90%;margin-top:10px; margin-left:0;">
    <p style="  padding-left:5px; padding:1px; border:1px solid black; margin:0; font-weight:bold; font-size:12px;">Syarat & Ketentuan / Pernyataan :</p>
  </div>
  <div style=" padding-right: 60%; padding-left: 5%; ">
      <table style="border-collapse: collapse; width:100%;" cellpadding="5" cellspacing="0">
          <tbody>
              <tr style="padding:0; margin:0;">
                  <td style="text-align:left; white-space:nowrap; width:100px; padding:2px 0 2px 0; margin:0;">1. Faktur pencairan yang bisa diklaim untuk pengajuan UPCN adalah maksimal 12 bulan setelah tanggal faktur dan wajib sudah lunas (validated team FA).
                  </br>&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-weight:bold; text-decoration:underline;">Apabila lebih dari 12 bulan maka dianggap hangus dan tidak bisa diusulkan sebagai UPCN.</span>
                  </td>
              </tr>
              <tr style="padding:0; margin:0;">
                <td style="text-align:left; white-space:nowrap; width:100px; padding:2px 0 2px 0; margin:0;">2. Jika ada PKS (Perjanjian Kerja Sama) harus dilampirkan
                  </td>
              </tr>
              <tr style="padding:0; margin:0;">
                <td style="text-align:left; white-space:nowrap; width:100px; padding:2px 0 2px 0; margin:0;">
                  3. Jika ada perubahan penerima CN harus diusulkan kembali
                </td>
              </tr>
          </tbody>
      </table>
  </div>
{{--======================= End Infrmasi Penerima ===================== --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======  --}}
{{--======================--}}
<div border='1' style=" width:90%;margin-top:10px; margin-left:0;">
    <p style="  padding-left:5px; padding:1px; border:1px solid black; margin:0; font-weight:bold; font-size:12px;">Persetujuan dan Verifikasi</p>
</div>
{{-- approval table v2 mengikuti upcn --}}
<div style="width:80%; margin-top: 30px; margin-left: 70px;">
    <table class="approval-table" style="width: 100%; border-collapse: collapse; margin: 0 auto;">
        <tr>
            <td colspan="2" style="border:1px solid black; border-bottom:0px; text-align:center; font-weight:bold;">Mengusulkan</td>
            <td class="blankspace"></td>
            <td colspan="2" style="border:1px solid black; border-bottom:0px; text-align:center; font-weight:bold;">Menyetujui</td>
            <td class="blankspace"></td>
            <td colspan="2" style="border:1px solid black; border-bottom:0px; text-align:center; font-weight:bold;">Mengetahui</td>
        </tr>
        <tr>
            <!-- Mengusulkan -->
            <td style="height:50px; border:1px solid black; border-bottom:0px;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            <td style="height:50px; border:1px solid black; border-bottom:0px;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            <td class="blankspace"></td>
            <!-- Menyetujui -->
            <td style="height:50px; border:1px solid black; border-bottom:0px;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            <td style="height:50px; border:1px solid black; border-bottom:0px;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            <td class="blankspace"></td>
            <!-- Mengetahui -->
            <td style="height:50px; border:1px solid black; border-bottom:0px;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            <td style="height:50px; border:1px solid black; border-bottom:0px;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
        </tr>
        <tr>
            <!-- Nama-nama user by role -->
            <td class="name" style="border-left:1px solid black; border-right:1px solid black; border-top:0px; border-bottom:0px;">
                <u>{{ $users_by_role['AE'] ?? 'N/A' }} haryo mukti wibowo</u>
            </td>
            <td class="name" style="border-left:1px solid black; border-right:1px solid black; border-top:0px; border-bottom:0px;">
                <u>{{ $users_by_role['AS'] ?? 'N/A' }}</u>
            </td>
            <td class="blankspace"></td>
            <td class="name" style="border-left:1px solid black; border-right:1px solid black; border-top:0px; border-bottom:0px;">
                <u>{{ $users_by_role['RAM'] ?? 'N/A' }}haryo mukti wibowo</u>
            </td>
            <td class="name" style="border-left:1px solid black; border-right:1px solid black; border-top:0px; border-bottom:0px;">
                <u>{{ $users_by_role['PE'] ?? 'N/A' }}</u>
            </td>
            <td class="blankspace"></td>
            <td class="name" style="border-left:1px solid black; border-right:1px solid black; border-top:0px; border-bottom:0px;">
                <u>{{ $users_by_role['SM'] ?? 'N/A' }}</u>
            </td>
            <td class="name" style="border-left:1px solid black; border-right:1px solid black; border-top:0px; border-bottom:0px;">
                <u>{{ $users_by_role['CGM'] ?? 'N/A' }}haryo mukti wibowo</u>
            </td>
        </tr>
        <tr>
            <!-- Label Role -->
            <td style="border:1px solid black; border-top:0px;">AE</td>
            <td style="border:1px solid black; border-top:0px;">AS</td>
            <td class="blankspace"></td>
            <td style="border:1px solid black; border-top:0px;">RAM</td>
            <td style="border:1px solid black; border-top:0px;">PE</td>
            <td class="blankspace"></td>
            <td style="border:1px solid black; border-top:0px;">SM</td>
            <td style="border:1px solid black; border-top:0px;">CGM</td>
        </tr>
    </table>
</div>

</div>