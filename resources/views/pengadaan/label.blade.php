<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 14px 10px; }
    * { box-sizing: border-box; }
    body { font-family: 'Times New Roman', serif; font-size: 11px; margin: 0; }

    table.grid { width: 100%; border-collapse: collapse; }
    table.grid > tbody > tr > td { width: 50%; padding: 0 6px 10px 6px; vertical-align: top; }

    .card { border: 1px solid #000; width: 100%; border-collapse: collapse; }
    .card td { border: 1px solid #000; padding: 3px 5px; }

    .logo-cell { width: 52px; text-align: center; vertical-align: middle; }
    .logo-cell img { width: 44px; height: auto; }

    .title-cell {
        text-align: center; vertical-align: middle;
        font-weight: bold; font-size: 10px; line-height: 1.15;
    }

    .field-label {
        text-align: center; font-weight: bold; font-style: italic;
        font-size: 9px; vertical-align: middle;
    }

    .field-value {
        vertical-align: middle; padding: 6px 5px;
        font-size: 11px;
    }

    .field-value.kode { }
    .field-value.no { text-align: center; font-weight: bold; }

    .ruangan-row td {
        text-align: left; font-size: 10px;
        background: #F5F5F5;
    }
    .ruangan-row .ruangan-label { font-weight: bold; font-style: italic; }

    .qr-cell { width: 60px; text-align: center; vertical-align: middle; padding: 4px; }
    .qr-cell img, .qr-cell svg { width: 52px; height: 52px; }
</style>
</head>
<body>

<table class="grid">
    <tbody>
    @foreach ($labels->chunk(2) as $pair)
        <tr>
        @foreach ($pair as $label)
            <td>
                <table class="card">
                    <tr>
                        <td class="logo-cell" rowspan="2">
                            <img src="{{ public_path('img/logo-kiri.png') }}">
                        </td>
                        <td class="title-cell" colspan="2">
                            Pusat Pendidikan Pelatihan<br>BMN dan Pengembangan Profesi
                        </td>
                        <td class="logo-cell" rowspan="2">
                            <img src="{{ public_path('img/logo-kanan.png') }}">
                        </td>
                    </tr>
                    <tr>
                        <td class="field-label" style="width:62%">Nama Barang/Perolehan/SR/Tahun</td>
                        <td class="field-label" style="width:18%">No urut</td>
                    </tr>
                    <tr>
                        <td class="field-value kode" colspan="2">{{ $label->kode_label }}</td>
                        <td class="field-value no">{{ str_pad($label->urutan, 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="qr-cell" rowspan="1">
                            @php
                                $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->margin(0)
                                    ->generate(url('/l/' . $label->id));
                                $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
                            @endphp
                            <img src="{{ $qrDataUri }}" style="width:52px;height:52px">
                        </td>
                    </tr>
                    <tr class="ruangan-row">
                        <td colspan="4">
                            <span class="ruangan-label">Ruangan:</span>
                            {{ $label->ruangan->nama_ruangan ?? $pengadaan->ruangan->nama_ruangan ?? '-' }}
                        </td>
                    </tr>
                </table>
            </td>
        @endforeach
        @if ($pair->count() < 2)
            <td></td>
        @endif
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>