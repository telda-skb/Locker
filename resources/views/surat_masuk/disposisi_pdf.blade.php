
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Disposisi - {{ $suratMasuk->nomor_agenda ?? 'Surat' }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif, Arial, sans-serif;
            color: #000;
            background-color: #555;
            margin: 0;
            padding: 10px;
        }

        .page-container {
            max-width: 700px;
            margin: 0 auto;
            background: #fff;
            padding: 25px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            border-radius: 4px;
        }

        /* HEADER TELKOM */
        .header-surat {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 65px;
            border-bottom: 2.5px double #000;
            padding: 5px 65px 12px;
            margin-bottom: 15px;
        }

        .header-judul {
            text-align: center;
            width: 100%;
        }

        .header-surat h2 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-surat h3 {
            margin: 4px 0 0 0;
            font-size: 13px;
            font-weight: normal;
        }

        /* LOGO TELKOM SEBELAH KANAN */
        .logo-telkom {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 55px;
            height: 38px;
            object-fit: contain;
        }

        /* INFORMASI SURAT */
        .table-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .table-info td {
            padding: 4px 6px;
            vertical-align: top;
        }

        .table-info td.label {
            width: 32%;
            font-weight: bold;
        }

        /* TABEL DISPOSISI */
        .table-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        .table-grid th,
        .table-grid td {
            border: 1px solid #000;
            padding: 8px 10px;
            vertical-align: top;
        }

        .table-grid th {
            background-color: #f2f2f2;
            text-align: center;
            text-transform: uppercase;
            font-size: 11px;
        }

        .content-cell {
            height: 120px;
        }

        .disposisi-item {
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1px dashed #e2e8f0;
        }

        .disposisi-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .box-paraf {
            height: 60px;
        }

        /* TOMBOL CETAK */
        .btn-print {
            text-align: center;
            margin-top: 20px;
        }

        .btn-print button {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .btn-print button:hover {
            background-color: #1d4ed8;
        }

        /* PENGATURAN CETAK */
        @media print {
            @page {
                margin: 10mm;
            }

            body {
                background: none;
                padding: 0;
            }

            .page-container {
                max-width: 100%;
                box-shadow: none;
                border-radius: 0;
                padding: 10px;
            }

            .btn-print {
                display: none;
            }

            .header-surat {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .logo-telkom {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <div class="page-container">

        <!-- HEADER TELKOM WITEL SUKABUMI -->
        <div class="header-surat">

            <div class="header-judul">
                <h2>TELKOM WITEL SUKABUMI</h2>
                <h3>LEMBAR DISPOSISI SURAT MASUK</h3>
            </div>

            <img
                src="{{ asset('images/logo-telkom.webp') }}"
                alt="Logo Telkom Indonesia"
                class="logo-telkom"
            >

        </div>

        <!-- INFORMASI SURAT -->
        @php
            $tglDiterima = $suratMasuk->tanggal_diterima
                ?? $suratMasuk->tgl_diterima
                ?? $suratMasuk->created_at
                ?? null;

            $namaInstansi = $suratMasuk->instansi->nama_instansi
                ?? $suratMasuk->nama_instansi
                ?? $suratMasuk->pengirim
                ?? '-';
        @endphp

        <table class="table-info">
            <tr>
                <td class="label">Nomor Agenda</td>
                <td>: {{ $suratMasuk->nomor_agenda ?? $suratMasuk->no_agenda ?? '-' }}</td>

                <td class="label">Tanggal Diterima</td>
                <td>: {{ $tglDiterima ? \Carbon\Carbon::parse($tglDiterima)->format('d-m-Y') : '-' }}</td>
            </tr>

            <tr>
                <td class="label">Nomor Surat</td>
                <td>: {{ $suratMasuk->nomor_surat ?? $suratMasuk->no_surat ?? '-' }}</td>

                <td class="label">Sifat Surat</td>
                <td>:
                    <span style="font-weight: bold; text-transform: uppercase;">
                        {{ $suratMasuk->sifat ?? 'Biasa' }}
                    </span>
                </td>
            </tr>

            <tr>
                <td class="label">Asal Instansi / Pengirim</td>
                <td colspan="3">: {{ $namaInstansi }}</td>
            </tr>

            <tr>
                <td class="label">Perihal</td>
                <td colspan="3">: <strong>{{ $suratMasuk->perihal ?? '-' }}</strong></td>
            </tr>
        </table>

        <!-- KOTAK ISI DISPOSISI -->
        <table class="table-grid">

            <tr>
                <th style="width: 50%;">Diteruskan Kepada Yth:</th>
                <th style="width: 50%;">Dengan Hormat Catatan / Instruksi:</th>
            </tr>

            <tr>
                <td class="content-cell">

                    @php
                        $listDispo = $suratMasuk->disposisi
                            ?? $suratMasuk->disposisis
                            ?? collect();
                    @endphp

                    @if($listDispo->count() > 0)

                        @foreach($listDispo as $d)
                            <div class="disposisi-item">
                                <strong>
                                    ☑ {{ $d->tujuan->name ?? $d->tujuan_nama ?? 'Staf Terkait' }}
                                </strong>
                            </div>
                        @endforeach

                    @else

                        <div style="color: #666; font-style: italic;">
                            ( Belum ada disposisi tercatat )
                        </div>

                    @endif

                </td>

                <td class="content-cell">

                    @if($listDispo->count() > 0)

                        @foreach($listDispo as $d)
                            <div class="disposisi-item">
                                <span>{{ $d->catatan ?? '-' }}</span>
                            </div>
                        @endforeach

                    @else

                        <div style="color: #666; font-style: italic;">
                            -
                        </div>

                    @endif

                </td>
            </tr>

            <!-- BARIS PENANDATANGAN -->
            <tr>
                <td style="text-align: center; font-weight: bold;">
                    Paraf Pimpinan
                </td>

                <td style="text-align: center; font-weight: bold;">
                    Tanggal / Tanda Tangan
                </td>
            </tr>

            <tr>
                <td class="box-paraf"></td>
                <td class="box-paraf"></td>
            </tr>

        </table>

        <!-- TOMBOL CETAK -->
        <div class="btn-print">
            <button onclick="window.print()">
                🖨 Cetak Lembar Disposisi
            </button>
        </div>

    </div>

</body>
</html>
