<style>
    .nomor, table, th, td {
        font-size: 8px;
        font-family: sans-serif;
    }
    td {
        text-align: center;
    }
    table.upcn_sales td {
        padding: 5px !important;
        font-size: 6px !important;
    }
    table.info_penerima td {        font-size: 6px !important;

    }
    table.header td{        font-size: 6px !important;}

    table.approval-table td{        font-size: 6px !important;

    }
</style>
<div class="container">
    <p style="padding-bottom:5px ; text-align: center; margin: 0px !important; font-size: xx-small; font-weight: bolder;">
        FORM USULAN UPCN
    </p>
{{--====================== HEADER ===================  --}}
    <div style="">
        <table class="header" style="border-collapse: collapse; width:100%;" cellpadding="5" cellspacing="0">
            <tbody>
                <tr style="padding:0; margin:0; background-color: #fff;">
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">Sektor</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->sektor }}</td>
                    <td class='blank' style="width:50%; background-color: #fff;"></td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">Cabang</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->cabang }}</td>
                </tr>
                <tr style="padding:0; margin:0; background-color: #fff;">
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">No. Outlet</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->nomeroutlet }}</td>
                    <td class='blank' style="background-color: #fff;"></td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">Nama AS</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->namaas }}</td>
                </tr>
                <tr style="padding:0; margin:0; background-color: #fff;">
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px;   margin:0; background-color: #fff;">Nama Outlet</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">:  {{ $upcn->namaoutlet }}</td>
                    <td class='blank' style="background-color: #fff;"></td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">Nama AE/Rayon</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->namaae }}</td>
                </tr>
                <tr style="padding:0; margin:0; background-color: #fff;">
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">Alamat</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->alamat }}</td>
                    <td class='blank' style="background-color: #fff;"></td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;"></td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;"></td>
                </tr>
                <tr style="padding:0; margin:0; background-color: #fff;">
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">Kota</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->kota }}</td>
                    <td class='blank' style="background-color: #fff;"></td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;"></td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;"></td>
                </tr>
                <tr style="padding:0; margin:0; background-color: #fff;">
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">Telp/HP</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->telp }}</td>
                    <td class='blank' style="background-color: #fff;"></td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; width:100px; padding:0px; margin:0; background-color: #fff;">Rencana Transfer</td>
                    <td style="text-align:left; white-space:nowrap !important; font-weight:bold; padding:0px; margin:0; background-color: #fff;">: {{ $upcn->rencanatransfer }}</td>
                </tr>
            </tbody>
        </table>
    </div>
{{--====================== END HEADER ===================  --}}
{{----}}
{{----}}
{{----}}
{{----}}
{{----}}
{{----}}
{{--====================== Table Laporan Sales ====================  --}}
    <div style="width:90%; margin-top:10px; margin-left:0;">
        <p style="padding-left:5px; font-size: x-small; padding:1px; border-left:1px solid black; border-top:none; border-right:none; border-bottom:none; margin:0; font-weight:bold; font-size:12px;">
            Laporan Sales
        </p>
    </div>
    <table class='upcn_sales' style="border-collapse: collapse; width:100%; border:1px solid black;" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th style="border:1px solid black;">No</th>
                <th style="border:1px solid black;">Tgl/Bulan/Tahun</th>
                <th style="border:1px solid black;">Kode Produk</th>
                <th style="border:1px solid black;">Nama Produk</th>
                <th style="border:1px solid black;">No Faktur</th>
                <th style="border:1px solid black;">Unit</th>
                <th style="border:1px solid black;">Harga Khusus</th>
                <th style="border:1px solid black;">Total Sales</th>
                <th style="border:1px solid black;">CN/Unit (Rp)</th>
                <th style="border:1px solid black;">Total CN (Rp)</th>
                <th style="border:1px solid black;">Tanggal Lunas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($upcn_sales as $i => $sales)
            <tr>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap;">{{ $i+1 }}</td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap;">{{ $sales->tanggal }}</td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap;">{{ $sales->kode_produk }}</td>
                <td style="border:1px solid black; padding:1px 10px; height:3px; white-space:nowrap; text-align:left;">{{ $sales->nama_produk }}</td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap;">{{ $sales->no_faktur }}</td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ is_numeric($sales->unit) ? number_format((float)$sales->unit, 0, ',', '.') : $sales->unit }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ is_numeric($sales->harga_khusus) ? number_format((float)$sales->harga_khusus, 0, ',', '.') : $sales->harga_khusus }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ is_numeric($sales->total_sales) ? number_format((float)$sales->total_sales, 0, ',', '.') : $sales->total_sales }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ is_numeric($sales->cn_per_unit) ? number_format((float)$sales->cn_per_unit, 0, ',', '.') : $sales->cn_per_unit }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap; text-align:right;">
                    {{ is_numeric($sales->total_cn) ? number_format((float)$sales->total_cn, 0, ',', '.') : $sales->total_cn }}
                </td>
                <td style="border:1px solid black; padding:1px; height:3px; white-space:nowrap;">{{ $sales->tanggal_lunas }}</td>
            </tr>
            @endforeach
            {{-- tr total di PrintUPCN --}}
            @php
                $total_unit = $upcn_sales->sum(function($item) { return is_numeric($item->unit) ? (float)$item->unit : 0; });
                $total_harga_khusus = $upcn_sales->sum(function($item) { return is_numeric($item->harga_khusus) ? (float)$item->harga_khusus : 0; });
                $total_total_sales = $upcn_sales->sum(function($item) { return is_numeric($item->total_sales) ? (float)$item->total_sales : 0; });
                $total_cn_per_unit = $upcn_sales->sum(function($item) { return is_numeric($item->cn_per_unit) ? (float)$item->cn_per_unit : 0; });
                $total_total_cn = $upcn_sales->sum(function($item) { return is_numeric($item->total_cn) ? (float)$item->total_cn : 0; });
            @endphp
            <tr style="font-weight:bold;">
                <td colspan="5" style="border:1px solid black; text-align:right;">TOTAL(Rp)</td>
                <td style="border:1px solid black; text-align:right;"></td>
                <td style="border:1px solid black; text-align:right;"></td>
                <td style="border:1px solid black; text-align:right;">{{ number_format($total_total_sales, 0, ',', '.') }}</td>
                <td style="border:1px solid black; text-align:right;">{{ number_format($total_cn_per_unit, 0, ',', '.') }}</td>
                <td style="border:1px solid black; text-align:right;">{{ number_format($total_total_cn, 0, ',', '.') }}</td>
                <td style="border:1px solid black;"></td>
            </tr>
        </tbody>
    </table>
{{-- ===================== End of Table Laporan Sales ================ --}}
{{----}}
{{----}}
{{----}}
{{----}}
{{----}}
{{----}}
{{--====================== Informasi Penerima ===================  --}}
  <div style="">
      <table class="info_penerima" style="border-collapse: collapse; width:100%; border: 1px solid black; margin-top: 30px;" cellpadding="5" cellspacing="0">
          <tbody>
              <tr style="padding:0; margin:0;">
                  <td colspan="4" style="padding-left: 2px; text-align:left; white-space:nowrap; font-weight:bold; font-size:8px; font-family:sans-serif; padding:2px 1px 1px 2px; margin:0;">
                      <u>Catatan PENTING</u>
                  </td>
                  <td style="padding:2px 1px 1px 2px; margin:0; width : 30%;"></td>
                  <td style="text-align:left; font-weight:bold; padding:2px 1px 1px 2px; margin:0;">Lampiran</td>
              </tr>
              <tr style="padding:0; margin:0;">
                  <td colspan="4" style="text-align:left; white-space:nowrap; font-weight:bold; font-size:8px; font-family:sans-serif; padding:2px 1px 1px 2px; margin:0;">
                      <u>
                        Penerima
                      </u>
                  </td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="text-align:left; padding:2px 1px 1px 2px; margin:0;">1. SPK Update</td>
              </tr>
              <tr style="padding:0; margin:0;">
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:60px; padding:2px 1px 1px 2px; margin:0;">
                    <u>
                    Nama</u>
                  </td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:10px; padding:2px 1px 1px 2px; margin:0;">:</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:120px; padding:2px 1px 1px 2px; margin:0;">{{ $upcn->penerima_nama }}</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:80px; padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="text-align:left; padding:2px 1px 1px 2px; margin:0;">2. Form Usulan CN</td>
              </tr>
              <tr style="padding:0; margin:0;">
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:60px; padding:2px 1px 1px 2px; margin:0;"><u> Bank</u></td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:10px; padding:2px 1px 1px 2px; margin:0;">:</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:120px; padding:2px 1px 1px 2px; margin:0;">{{ $upcn->penerima_bank }}</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:80px; padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="text-align:left; padding:2px 1px 1px 2px; margin:0;">3. KTP Penerima CN</td>
              </tr>
              <tr style="padding:0; margin:0;">
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:60px; padding:2px 1px 1px 2px; margin:0;"><u> No. Rekening</u></td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:10px; padding:2px 1px 1px 2px; margin:0;">:</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:120px; padding:2px 1px 1px 2px; margin:0;">{{ $upcn->penerima_norek }}</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:80px; padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="text-align:left; padding:2px 1px 1px 2px; margin:0;">4. Surat Perjanjian Kerja Sama (PKS) jika ada</td>
              </tr>
              <tr style="padding:0; margin:0;">
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:60px; padding:2px 1px 1px 2px; margin:0;"><u> Jabatan</u></td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:10px; padding:2px 1px 1px 2px; margin:0;">:</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:120px; padding:2px 1px 1px 2px; margin:0;">{{ $upcn->penerima_jabatan }}</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:80px; padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
              </tr>
              <tr style="padding:0; margin:0;">
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:60px; padding:2px 1px 1px 2px; margin:0;">No. HP</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:10px; padding:2px 1px 1px 2px; margin:0;">:</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:120px; padding:2px 1px 1px 2px; margin:0;">{{ $upcn->penerima_nohp }}</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:80px; padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
              </tr>
              <tr style="padding:0; margin:0;">
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:60px; padding:2px 1px 1px 2px; margin:0;">Nominal CN</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:10px; padding:2px 1px 1px 2px; margin:0;">:</td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:120px; padding:2px 1px 1px 2px; margin:0;">
                      {{ is_numeric($upcn->penerima_nominal_cn) ? number_format((float)$upcn->penerima_nominal_cn, 0, ',', '.') : $upcn->penerima_nominal_cn }}
                  </td>
                  <td style="text-align:left; white-space:nowrap; font-weight:bold; width:80px; padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
                  <td style="padding:2px 1px 1px 2px; margin:0;"></td>
              </tr>
              <tr style="padding:0; margin:0 ;height: 20px;">
                <td style="height: 20px; text-align:left; white-space:nowrap; font-weight:bold; width:60px; padding:2px 1px 1px 2px; margin:0;"></td>
                <td style="text-align:left; white-space:nowrap; font-weight:bold; width:10px; padding:2px 1px 1px 2px; margin:0;"></td>
                <td style="text-align:left; white-space:nowrap; font-weight:bold; width:120px; padding:2px 1px 1px 2px; margin:0;">
                </td>
                <td style="text-align:left; white-space:nowrap; font-weight:bold; width:80px; padding:2px 1px 1px 2px; margin:0;"></td>
                <td style="padding:2px 1px 1px 2px; margin:0;"></td>
                <td style="padding:2px 1px 1px 2px; margin:0;"></td>
            </tr>
          </tbody>
      </table>
  </div>
{{--======================= End Informasi Penerima ===================== --}}

{{--======================--}}
{{-- approval table --}}
<div style="width:100%; margin-top: 30px; ">
    <table class="approval-table" style="width: 100%; border-collapse: collapse; margin: 0 auto;">
        <tr>
            <td colspan="2" style="width:300px; border:1px solid black; border-bottom:0px; text-align:center; font-weight:bold;">Menyetujui,</td>
            <td colspan="2" style="width:300px; border:1px solid black; border-bottom:0px; text-align:center; font-weight:bold;">Mengetahui,</td>
            <td colspan="3" style="border:1px solid black; border-bottom:0px; text-align:center; font-weight:bold;">Divalidasi oleh,</td>
            <td colspan="3" style="border:1px solid black; border-bottom:0px; text-align:center; font-weight:bold;">Pemohon</td>
        </tr>
        <tr>
            {{-- FAM --}}
            <td style="height:50px; border-left:1px solid black; border-right:0px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- cgm --}}
            <td style="height:50px; border-left:0px solid black; border-right:1px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- sm --}}
            <td style="height:50px; border-left:1px solid black; border-right:0px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- pe --}}
            <td style="height:50px; border-left:0px solid black; border-right:1px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- ar --}}
            <td style="height:50px; border-left:1px solid black; border-right:0px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- sso --}}
            <td style="height:50px; border-left:0px solid black; border-right:0px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- ms --}}
            <td style="height:50px; border-left:0px solid black; border-right:1px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- ram --}}
            <td style="height:50px; border-left:1px solid black; border-right:0px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- as --}}
            <td style="height:50px; border-left:0px solid black; border-right:0px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
            {{-- ae --}}
            <td style="height:50px; border-left:0px solid black; border-right:1px solid black; border-top:0px solid black; border-bottom:none; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('assets/img/approved.png') }}" alt="Approved" style="width:60px; height:30px;">
            </td>
        </tr>
        <tr>
            {{-- FAM --}}
            <td style="border-left:1px solid black; border-right:0px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{-- {{ $users_by_role['FAM'] ?? 'N/A' }} --}} Haryo Mukti Wibowo Mukti</span>
            </td>
            {{-- cgm --}}
            <td style="border-left:0px solid black; border-right:1px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['CGM'] ?? 'N/A' }}</span>
            </td>
            {{-- sm --}}
            <td style="border-left:1px solid black; border-right:0px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['SM'] ?? 'N/A' }}</span>
            </td>
            {{-- pe --}}
            <td style="border-left:0px solid black; border-right:1px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['PE'] ?? 'N/A' }}</span>
            </td>
            {{-- ar --}}
            <td style="border-left:1px solid black; border-right:0px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['AR'] ?? 'N/A' }}</span>
            </td>
            {{-- sso --}}
            <td style="border-left:0px solid black; border-right:0px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['SSO'] ?? 'N/A' }}</span>
            </td>
            {{-- ms --}}
            <td style="border-left:0px solid black; border-right:1px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['MS'] ?? 'N/A' }}</span>
            </td>
            {{-- ram --}}
            <td style="border-left:1px solid black; border-right:0px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['RAM'] ?? 'N/A' }}</span>
            </td>
            {{-- as --}}
            <td style="border-left:0px solid black; border-right:0px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['AS'] ?? 'N/A' }}</span>
            </td>
            {{-- ae --}}
            <td style="border-left:0px solid black; border-right:1px solid black; border-bottom:0px solid black; border-top:none;">
                <span style="text-decoration: underline;">{{ $users_by_role['AE'] ?? 'N/A' }}</span>
            </td>
        </tr>
        <tr>
            <td style="border-left:1px solid black; border-right:0px solid black; border-bottom:1px solid black; border-top:none;">
                FAM
            </td>
            <td style="border-left:0px solid black; border-right:1px solid black; border-bottom:1px solid black; border-top:none;">
                CGM
            </td>
            <td style="border-left:1px solid black; border-right:0px solid black; border-bottom:1px solid black; border-top:none;">
                SM
            </td>
            <td style="border-left:0px solid black; border-right:1px solid black; border-bottom:1px solid black; border-top:none;">
                PE
            </td>
            <td style="border-left:1px solid black; border-right:0px solid black; border-bottom:1px solid black; border-top:none;">
                AR
            </td>
            <td style="border-left:0px solid black; border-right:0px solid black; border-bottom:1px solid black; border-top:none;">
                SSO
            </td>
            <td style="border-left:0px solid black; border-right:1px solid black; border-bottom:1px solid black; border-top:none;">
                MS
            </td>
            <td style="border-left:1px solid black; border-right:0px solid black; border-bottom:1px solid black; border-top:none;">
                RAM
            </td>
            <td style="border-left:0px solid black; border-right:0px solid black; border-bottom:1px solid black; border-top:none;">
                AS
            </td>
            <td style="border-left:0px solid black; border-right:1px solid black; border-bottom:1px solid black; border-top:none;">
                AE
            </td>
        </tr>
        
    </table>
</div>


</div>