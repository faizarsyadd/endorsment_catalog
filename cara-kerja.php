<?php 
include 'database.php';
include 'partials/header.php'; 
include 'partials/navbar.php'; 
?>

<style>
    body { background-color: #0f172a; }
    
    .step-card {
        background: #1e293b;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .step-card:hover {
        transform: translateY(-10px);
        border-color: #3b82f6;
    }

    .step-number {
        width: 50px;
        height: 50px;
        background: #196b2b;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: bold;
        font-size: 1.2rem;
        margin-bottom: 20px;
        box-shadow: 0 0 20px rgba(49, 167, 75, 0.4);
    }

    .hero-section {
        padding: 100px 0 60px;
        background: radial-gradient(circle at top right, rgba(49, 167, 75, 0.1), transparent);
    }
</style>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="fw-bold text-white mb-3">Cara Kerja <span class="text-success">Koleja</span></h1>
        <p class="text-secondary mx-auto" style="max-width: 600px;">
            Mudah, cepat, dan transparan. Temukan influencer yang tepat untuk kampanye brand kamu hanya dalam hitungan menit.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="step-card p-4 h-100 text-center">
                <div class="step-number mx-auto">1</div>
                <h5 class="text-white fw-bold mb-3">Cari Influencer</h5>
                <p class="text-secondary small">Jelajahi berbagai kategori influencer dari TikTok, Instagram, hingga YouTube yang sesuai dengan target pasar brand kamu.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="step-card p-4 h-100 text-center">
                <div class="step-number mx-auto">2</div>
                <h5 class="text-white fw-bold mb-3">Pesan & Brief</h5>
                <p class="text-secondary small">Pilih paket layanan atau request rate card khusus. Isi brief kampanye dengan detail agar creator paham keinginanmu.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="step-card p-4 h-100 text-center">
                <div class="step-number mx-auto">3</div>
                <h5 class="text-white fw-bold mb-3">Pembayaran</h5>
                <p class="text-secondary small">Lakukan pembayaran melalui sistem invoice Koleja. Dan nomer rekening yg tertera di invoice setelah melakukan transfer harap cetak invoice dan kirim ke Whatsapp yg tertera di website</p>
            </div>
        </div>
    </div>

    <div class="mt-5 p-5 rounded-4 text-center" style="background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.3);">
        <h4 class="text-white fw-bold">Siap memulai kampanye pertama?</h4>
        <p class="text-secondary mb-4">Ribuan creator berbakat siap membantu meningkatkan brand awareness bisnis kamu.</p>
        <a href="index.php" class="btn btn-success px-5 rounded-pill fw-bold py-3">Mulai Cari Influencer</a>
    </div>
</div>

<?php include 'partials/footer.php'; ?>