<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dispensasi Akademik</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
        }

        .first-line {
            text-indent: 1.2cm;
            text-align: justify;
        }

        .justify {
            text-align: justify;
            text-justify: inter-word;
        }

        @page {
            size: A4;
            margin: 2.5cm;
        }

        @media print {
            body {
                font-family: "Times New Roman", Times, serif;
                margin: 0 !important;
            }

            .card {
                border: none;
            }

            .card-header {
                display: none;
            }

            .not-printable {
                display: none;
            }

            .print-p0 {
                padding: 0 !important;
            }

            .container {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
            }

            .row {
                margin: 0 !important;
            }

            .col-lg-8,
            .pc-12 {
                width: 100% !important;
                flex: 0 0 100% !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row mt-5">
            <div class="col-lg-6 not-printable">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h5 class="card-title text-white">Dispensasi Akademik</h5>
                    </div>
                    <div class="card-body">
                        <form action="/dispensasi/store" method="post">
                            <div class="form-group">
                                <label for="name">Nama PIC</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="event">Nama Kegiatan</label>
                                <input type="text" class="form-control" id="event" name="event" placeholder="Indonesia Berkarakter" required>
                            </div>
                            <div class="form-group">
                                <label for="date">Waktu Kegiatan (Hari, Tanggal)</label>
                                <input type="text" class="form-control" id="date" name="date" placeholder="Rabu, 11 Januari 2026" required>
                            </div>
                            <div class="form-group">
                                <label for="time">Waktu (dalam jam)</label>
                                <input type="text" class="form-control" id="time" name="time" placeholder="08.00 WIB - Selesai" required>
                            </div>
                            <div class="form-group">
                                <label for="place">Tempat</label>
                                <input type="text" class="form-control" id="place" name="place" placeholder="SD Tunas Metropolitan" required>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 pc-12">
                <div class="card">
                    <div class="card-body p-5 print-p0">
                        <div class="letter">
                            <h5 class="text-center">INTERNAL MEMO</h5>
                            <table>
                                <tr>
                                    <td>Nomor</td>
                                    <td style="width: 3rem;"></td>
                                    <td>:</td>
                                    <td class="letter_number">001/Int.Memo/Akademik-Dispen/<?= date("m") === '01' ? 'I' : (date("m") === '02' ? 'II' : (date("m") === '03' ? 'III' : (date("m") === '04' ? 'IV' : (date("m") === '05' ? 'V' : (date("m") === '06' ? 'VI' : (date("m") === '07' ? 'VII' : (date("m") === '08' ? 'VIII' : (date("m") === '09' ? 'IX' : (date("m") === '10' ? 'X' : (date("m") === '11' ? 'XI' : 'XII')))))))))) ?>/<?= date("Y") ?></td>
                                </tr>
                                <tr>
                                    <td>Kepada</td>
                                    <td style="width: 3rem;"></td>
                                    <td>:</td>
                                    <td class="letter_recipient">Seluruh Guru Mata Pelajaran</td>
                                </tr>
                                <tr>
                                    <td class="align-top">CC</td>
                                    <td class="align-top" style="width: 3rem;"></td>
                                    <td class="align-top">:</td>
                                    <td class="letter_cc justify">Dr. Darmawan Sunarja, Drs., MM.Par., Suharti, SE., Ony Dina Maharani, M.Pd.</td>
                                </tr>
                                <tr>
                                    <td>Perihal</td>
                                    <td style="width: 3rem;"></td>
                                    <td>:</td>
                                    <td class="letter_subject"></td>
                                </tr>
                            </table>
                            <hr class="border border-1 opacity-100 border-dark">
                            <p class="letter_content">
                                Dengan hormat,
                            </p>
                            <p class="text-justify first-line">
                                Sehubungan dengan Internal Memo nomor 001/Int.Memo/Akademik-Dispen/<?= date("m") === '01' ? 'I' : (date("m") === '02' ? 'II' : (date("m") === '03' ? 'III' : (date("m") === '04' ? 'IV' : (date("m") === '05' ? 'V' : (date("m") === '06' ? 'VI' : (date("m") === '07' ? 'VII' : (date("m") === '08' ? 'VIII' : (date("m") === '09' ? 'IX' : (date("m") === '10' ? 'X' : (date("m") === '11' ? 'XI' : 'XII')))))))))) ?>/<?= date("Y") ?> perihal Izin dispensasi kegiatan <b class="subject"></b> maka dengan ini kami informasikan dispensasi siswa pada:
                            </p>
                            <table>
                                <tr>
                                    <td>Hari/Tanggal</td>
                                    <td style="width: 1rem;"></td>
                                    <td>:</td>
                                    <td class="date">Rabu, 11 Januari 2026</td>
                                </tr>
                                <tr>
                                    <td>Waktu</td>
                                    <td style="width: 1rem;"></td>
                                    <td>:</td>
                                    <td class="time">08.00 WIB - Selesai</td>
                                </tr>
                                <tr>
                                    <td>Tempat</td>
                                    <td style="width: 1rem;"></td>
                                    <td>:</td>
                                    <td class="place">SD Tunas Metropolitan</td>
                                </tr>
                            </table>
                            <p class="text-justify first-line">
                                Demikian internal memo ini disampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.
                            </p>
                            <div class="signature text-end">
                                <p class="text-end" style="margin-bottom: 5rem !important;">
                                    Bogor, <?= date("d F Y") ?>
                                    <br>
                                    Ketua Bidang Akademik
                                </p>
                                <p class="fw-bold text-end"><u>Asri Maharani, S.Pd</u></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        $("#event").on("input", function() {
            $(".letter_subject").text($(this).val() || "Dispensasi Akademik");
            $(".subject").text($(this).val() || "Dispensasi Akademik");
        });

        $("#date").on("input", function() {
            $(".date").text($(this).val());
        });

        $("#time").on("input", function() {
            $(".time").text($(this).val());
        });

        $("#place").on("input", function() {
            $(".place").text($(this).val());
        });

    </script>
</body>

</html>