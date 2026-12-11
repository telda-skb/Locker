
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

        /* ==============================
           HEADER TELKOM
        ============================== */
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

        .logo-telkom {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 55px;
            height: 38px;
            object-fit: contain;
        }

        /* ==============================
           INFORMASI SURAT
        ============================== */
        .table-info {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .table-info td {
            padding: 5px 5px;
            vertical-align: top;
            line-height: 1.4;
        }

        .table-info td.label {
            font-weight: bold;
            overflow-wrap: break-word;
        }

        .table-info td.separator {
            text-align: center;
            padding-left: 0;
            padding-right: 0;
        }

        .table-info td.value {
            overflow-wrap: anywhere;
            word-break: normal;
        }

        /* ==============================
           TABEL DISPOSISI
        ============================== */
        .table-grid {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        .table-grid th,
        .table-grid td {
            width: 50%;
            border: 1px solid #000;
            padding: 9px 10px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .table-grid th {
            width: 50%;
            height: 32px;
            background-color: #f2f2f2;
            text-align: center;
            text-transform: uppercase;
            font-size: 11px;
            vertical-align: middle;
        }

        /* Area isi disposisi sama tinggi */
        .table-grid .content-cell {
            width: 50%;
            height: 120px;
            line-height: 1.5;
        }

        /* Isi disposisi */
        .disposisi-item {
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1px dashed #ddd;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .disposisi-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        /* Baris paraf */
        .table-grid .label-paraf {
            width: 50%;
            height: 32px;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
        }

        .table-grid .box-paraf {
            width: 50%;
            height: 65px;
        }

        /* ==============================
           TOMBOL CETAK
        ============================== */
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

        /* ==============================
           RESPONSIVE
        ============================== */
        @media screen and (max-width: 600px) {
            .page-container {
                padding: 20px 15px;
            }

            .table-info {
                font-size: 11px;
            }

            .table-info td {
                padding: 5px 3px;
            }

            .table-grid {
                font-size: 11px;
            }

            .table-grid th {
                font-size: 10px;
            }

            .header-surat h2 {
                font-size: 14px;
            }

            .header-surat h3 {
                font-size: 11px;
            }

            .logo-telkom {
                width: 42px;
                height: 32px;
            }
        }

        /* ==============================
           PENGATURAN CETAK
        ============================== */
        @media print {

            @page {
                margin: 10mm;
            }

            body {
                background: none;
                padding: 0;
            }

            .page-container {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 10px;
                box-shadow: none;
                border-radius: 0;
            }

            .btn-print {
                display: none;
            }

            .header-surat,
            .table-grid th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .logo-telkom {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .table-grid {
                page-break-inside: avoid;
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

            $listDispo = $suratMasuk->disposisi
                ?? $suratMasuk->disposisis
                ?? collect();
        @endphp

        <table class="table-info">

            <colgroup>
                <col style="width: 22%;">
                <col style="width: 2%;">
                <col style="width: 28%;">
                <col style="width: 22%;">
                <col style="width: 2%;">
                <col style="width: 24%;">
            </colgroup>

            <!-- NOMOR AGENDA DAN TANGGAL DITERIMA -->
            <tr>
                <td class="label">Nomor Agenda</td>
                <td class="separator">:</td>
                <td class="value">
                    {{ $suratMasuk->nomor_agenda ?? $suratMasuk->no_agenda ?? '-' }}
                </td>

                <td class="label">Tanggal Diterima</td>
                <td class="separator">:</td>
                <td class="value">
                    {{ $tglDiterima ? \Carbon\Carbon::parse($tglDiterima)->format('d-m-Y') : '-' }}
                </td>
            </tr>

            <!-- NOMOR SURAT DAN SIFAT SURAT -->
            <tr>
                <td class="label">Nomor Surat</td>
                <td class="separator">:</td>
                <td class="value">
                    {{ $suratMasuk->nomor_surat ?? $suratMasuk->no_surat ?? '-' }}
                </td>

                <td class="label">Sifat Surat</td>
                <td class="separator">:</td>
                <td class="value">
                    <strong style="text-transform: uppercase;">
                        {{ $suratMasuk->sifat ?? 'Biasa' }}
                    </strong>
                </td>
            </tr>

            <!-- ASAL INSTANSI -->
            <tr>
                <td class="label">Asal Instansi / Pengirim</td>
                <td class="separator">:</td>
                <td class="value" colspan="4">
                    {{ $namaInstansi }}
                </td>
            </tr>

            <!-- PERIHAL -->
            <tr>
                <td class="label">Perihal</td>
                <td class="separator">:</td>
                <td class="value" colspan="4">
                    <strong>
                        {{ $suratMasuk->perihal ?? '-' }}
                    </strong>
                </td>
            </tr>

        </table>

        <!-- TABEL DISPOSISI -->
        <table class="table-grid">

            <colgroup>
                <col style="width: 50%;">
                <col style="width: 50%;">
            </colgroup>

            <!-- JUDUL KOLOM -->
            <tr>
                <th>Diteruskan Kepada Yth:</th>
                <th>Dengan Hormat Catatan / Instruksi:</th>
            </tr>

            <!-- ISI DISPOSISI -->
            <tr>

                <!-- KOLOM TUJUAN -->
                <td class="content-cell">

                    @if($listDispo->count() > 0)

                        @foreach($listDispo as $d)
                            <div class="disposisi-item">
                                <strong>
                                    ☑ {{ $d->tujuan->name ?? $d->tujuan_nama ?? 'Staf Terkait' }}
                                </strong>
                            </div>
                        @endforeach

                    @endif

                </td>

                <!-- KOLOM CATATAN -->
                <td class="content-cell">

                    @if($listDispo->count() > 0)

                        @foreach($listDispo as $d)
                            <div class="disposisi-item">
                                <span>{{ $d->catatan ?? '-' }}</span>
                            </div>
                        @endforeach

                    @endif

                </td>

            </tr>

            <!-- LABEL PARAF -->
            <tr>
                <td class="label-paraf">
                    Paraf Pimpinan
                </td>

                <td class="label-paraf">
                    Tanggal / Tanda Tangan
                </td>
            </tr>

            <!-- KOTAK TANDA TANGAN -->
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
