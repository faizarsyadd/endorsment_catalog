<?php 
include 'database.php';
include 'partials/header.php'; 

// Proteksi akses langsung
if ($_SERVER['REQUEST_METHOD'] != 'POST') { 
    echo "<script>window.location='index.php';</script>"; 
    exit; 
}

// Tangkap Data dari influencers.php
$brand = mysqli_real_escape_string($conn, $_POST['brand']);
$brief = mysqli_real_escape_string($conn, $_POST['brief']);
$nama_inf = htmlspecialchars($_POST['nama_inf']);
$harga = (int)$_POST['harga_inf'];
$inv_no = "INV/" . date('Ymd') . "/KOLEJA/" . strtoupper(substr(md5(time()), 0, 4));
?>

<style>
    /* =========================
       INVOICE WRAPPER
    ========================= */
    .invoice-wrapper {
        background: #ffffff !important;
        color: #000000 !important;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        border: 1px solid #e5e7eb;
    }

    /* =========================
       HEADER
    ========================= */
    .invoice-header {
        background: #1b4d3e !important;
        color: #ffffff !important;
        padding: 32px 40px;
    }

    .invoice-header h1,
    .invoice-header h2,
    .invoice-header h3,
    .invoice-header p,
    .invoice-header span {
        color: #ffffff !important;
        margin: 0;
    }

    /* =========================
       BODY
    ========================= */
    .invoice-body {
        padding: 32px 40px;
        background: #ffffff !important;
    }

    .invoice-body h1,
    .invoice-body h5,
    .invoice-body h6,
    .invoice-body span,
    .invoice-body p,
    .invoice-body td,
    .invoice-body th {
        color: #000000 !important;
    }

    /* =========================
       STATUS BADGE
    ========================= */
    .status-badge {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        color: #ffffff !important;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    /* =========================
       TABLE
    ========================= */
    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .table-custom thead {
        background: #f8fafc !important;
    }

    .table-custom th {
        color: #000000 !important;
        font-weight: 600;
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-custom td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    /* =========================
       BRIEF SECTION
    ========================= */
    .brief-section {
        background: #f1f5f9 !important;
        border-left: 4px solid #1b4d3e;
        padding: 16px 20px;
        border-radius: 0 8px 8px 0;
    }

    /* =========================
       TEXT UTILITIES
    ========================= */
    .text-success {
        color: #198754 !important;
        font-weight: 500;
    }

    .text-muted {
        color: #64748b !important;
    }

    /* =========================
       ANTI TABRAKAN TEXT
    ========================= */
    .invoice-body span {
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    /* =========================
       PRINT MODE (FIX UTAMA)
    ========================= */
    @media print {

        body {
            background: #ffffff !important;
        }

        .no-print,
        nav,
        footer {
            display: none !important;
        }

        .invoice-wrapper {
            box-shadow: none;
            border: 1px solid #e2e8f0;
            width: 100% !important;
            border-radius: 0;
        }

        .invoice-header {
            padding: 20px;
        }

        .invoice-body {
            padding: 20px;
        }

        /* 🔥 FIX: GRID BOOTSTRAP BIAR GA TABRAKAN */
        .invoice-body .row {
            display: flex !important;
            flex-wrap: nowrap !important;
        }

        .invoice-body .col-4 {
            width: 33.3333% !important;
            max-width: 33.3333% !important;
            flex: 0 0 33.3333% !important;
        }

        .invoice-body .col-4 span {
            display: block;
        }

        .invoice-body .col-4.text-end {
            text-align: right !important;
        }
    }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="index.php" class="btn btn-outline-light rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
            <i class="fas fa-file-pdf me-2"></i> Download / Cetak PDF
        </button>
    </div>

    <div class="invoice-wrapper mx-auto" style="max-width: 850px;">
        <div class="invoice-header d-flex justify-content-between align-items-center">
            <div>
                <span class="status-badge mb-2 d-inline-block">OFFICIAL INVOICE</span>
                <h1 class="fw-bold mb-0 text-white" style="letter-spacing: -1px;">KOLEJA</h1>
                <p class="small mb-0 text-white opacity-75">Marketplace Endorsement No. 1</p>
            </div>
            <div class="text-end text-white">
                <h5 class="fw-bold mb-0 text-white">Koleja Management</h5>
                <p class="small mb-0 text-white opacity-75">Admin Support: +62 812-3456-789</p>
                <p class="small mb-0 text-white opacity-75">Depok, Jawa Barat, Indonesia</p>
            </div>
        </div>

        <div class="invoice-body">
            <div class="row mb-5">
                <div class="col-4">
                    <label class="text-muted small text-uppercase fw-bold mb-1 d-block">Invoice No</label>
                    <span class="fw-bold"><?= $inv_no ?></span>
                </div>
                <div class="col-4">
                    <label class="text-muted small text-uppercase fw-bold mb-1 d-block">Tanggal Terbit</label>
                    <span class="fw-bold"><?= date('d F Y') ?></span>
                </div>
                <div class="col-4 text-end">
                    <label class="text-muted small text-uppercase fw-bold mb-1 d-block">Metode Pembayaran</label>
                    <span class="fw-bold text-success">Bank Transfer (BCA)</span>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-6">
                    <label class="text-muted small text-uppercase fw-bold mb-2 d-block">Ditagihkan Kepada:</label>
                    <h5 class="fw-bold mb-1"><?= $brand ?></h5>
                    <p class="text-muted small">Klien Partner Koleja</p>
                </div>
                <div class="col-6 text-end">
                    <label class="text-muted small text-uppercase fw-bold mb-2 d-block">Influencer:</label>
                    <h5 class="fw-bold mb-1"><?= $nama_inf ?></h5>
                    <p class="text-muted small">Tiktok Content Creator</p>
                </div>
            </div>

            <div class="table-responsive mb-5">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th class="py-3 border-0">Deskripsi Layanan</th>
                            <th class="py-3 border-0 text-center">Qty</th>
                            <th class="py-3 border-0 text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="py-4">
                                <h6 class="fw-bold mb-1">Jasa Endorsement Video TikTok</h6>
                                <p class="small text-muted mb-0">Produksi konten original durasi 15-30 detik, termasuk 3x revisi.</p>
                            </td>
                            <td class="py-4 text-center">1</td>
                            <td class="py-4 text-end fw-bold">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-end py-3 fw-bold">Grand Total</td>
                            <td class="text-end py-3 fw-bold text-success h4">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="brief-section mb-5">
                <h6 class="fw-bold mb-3"><i class="fas fa-bullhorn me-2 text-success"></i> Campaign Brief & Instructions:</h6>
                <p class="small mb-0" style="line-height: 1.8; font-style: italic; color: #000 !important;">
                    "<?= nl2br($brief) ?>"
                </p>
            </div>

        <div class="footer-note">
                <div class="row align-items-center">
                    <div class="col-7">
                        <p class="fw-bold mb-1 text-dark">Informasi Penting:</p>
                        <ul class="ps-3 mb-0 text-dark">
                            <li>Harap lakukan transfer ke Rek. BCA 123456789 a/n <b>RumahKode.id</b>.</li>
                            <li>Kirim bukti transfer melalui WhatsApp Official kami.</li>
                            <li>Influencer akan mulai memproses konten setelah pembayaran diverifikasi.</li>
                        </ul>
                    </div>
                    <div class="col-5 text-center">
                        <p class="small mb-4 text-dark">Authorized by Koleja</p>
                        <h6 class="fw-bold text-dark border-top border-dark pt-2 d-inline-block px-4">Financial Dept.</h6>
                    </div>
                </div>
            </div>
        </div> </div> <div class="mt-5 no-print text-center">
        <a href="https://api.whatsapp.com/send?phone=628123456789&text=..." target="_blank" class="btn btn-success btn-lg rounded-pill px-5 fw-bold shadow-lg">
            <i class="fab fa-whatsapp me-2"></i> Kirim Bukti Transfer via WhatsApp
        </a>
    </div>

</div> <?php include 'partials/footer.php'; ?>