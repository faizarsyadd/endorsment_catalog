<?php 
include 'database.php';
include 'partials/header.php'; 
include 'partials/navbar.php'; 

// Mengambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = mysqli_query($conn, "SELECT * FROM influencers WHERE id = $id");
$inf = mysqli_fetch_assoc($query);

if (!$inf) { 
    echo "<script>alert('Influencer tidak ditemukan!'); window.location='index.php';</script>";
    exit; 
}

// Logika Foto (URL atau Lokal)
// Logika Foto (Auto-fix untuk double path assets/img/)
$foto_raw = trim($inf['foto']);
if (strpos($foto_raw, 'http') === 0) {
    $foto_display = $foto_raw;
} elseif (strpos($foto_raw, 'assets/img/') === 0) {
    // Jika di DB sudah ada kata 'assets/img/', langsung pakai saja
    $foto_display = $foto_raw;
} else {
    // Jika di DB cuma nama file, baru tambahkan foldernya
    $foto_display = "assets/img/" . $foto_raw;
}
$id_influencer = $_GET['id']; 

// 1. Ambil data brands menggunakan variabel $inf (bukan $row)
$brand_list = isset($inf['brands']) ? $inf['brands'] : ''; 

// 2. Pecah string menjadi array, tapi cek dulu apakah ada isinya
// Jika kosong, berikan array kosong [] agar count() tidak error
$brands = (!empty($brand_list)) ? explode(',', $brand_list) : [];

// Query untuk mengambil testimoni khusus influencer ini saja
$query_testi = mysqli_query($conn, "SELECT * FROM testimoni WHERE influencer_id = '$id_influencer' ORDER BY tanggal DESC");
?>

<style>
/* Tampilan Box Rate Card di Halaman Influencer */
.rate-card-box {
    background: #1e293b !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    border-radius: 16px;
    padding: 24px;
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.rate-card-box:hover {
    border-color: #3b82f6 !important;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}

/* Modal Request Rate Card - FULL DARK */
#modalRequestRate .modal-content {
    background-color: #1e293b !important;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

#modalRequestRate .form-control {
    background-color: #0f172a !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    color: #ffffff !important;
}

/* Label Tipe Rate Card */
.type-label {
    background: #0f172a;
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
}


.brand-history-card {
    transition: all 0.3s ease;
}
.brand-history-card:hover {
    background: rgba(255,255,255,0.04) !important;
    transform: translateY(-5px);
}
.brand-badge {
    transition: all 0.2s ease;
    cursor: default;
}
.brand-badge:hover {
    background: #6366f1 !important;
    color: white !important;
}
/* line */
/* Styling dasar untuk tab */
.custom-tab {
    position: relative;
    transition: color 0.3s ease;
    border-bottom: 3px solid transparent !important; /* Garis default transparan */
}

/* Saat tab aktif (di-klik) */
.custom-tab.active {
    color: #6366f1 !important; /* Warna teks biru */
    border-bottom: 3px solid #6366f1 !important; /* Garis biru muncul */
}

/* Efek hover (saat kursor mendekat tapi belum klik) */
.custom-tab:hover {
    color: #6366f1;
}


.type-selector input[type="radio"]:checked + .type-label {
    border-color: #3b82f6;
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.btn-close-white {
    filter: invert(1) grayscale(100%) brightness(200%);
}
</style>

<div class="container py-5">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="index.php" class="text-success text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-muted" aria-current="page"><?= $inf['nama'] ?></li>
      </ol>
    </nav>

    <div class="row align-items-center mb-5">
        <div class="col-md-3 text-center">
            <img src="<?= $foto_display ?>" class="rounded-4 shadow-lg mb-3" style="width: 200px; height: 200px; object-fit: cover; border: 4px solid #2ecc71;">
        </div>
        <div class="col-md-6">
            <h1 class="fw-bold text-white mb-1"><?= $inf['nama'] ?></h1>
            <p class="text-muted mb-2"><i class="fas fa-map-marker-alt text-success me-2"></i> Jakarta · <span class="badge bg-primary text-white">Digital Creator</span></p>
            <p class="text-muted small"><?= $inf['nama'] ?> as Content Creator TikTok, Number #1 in Indonesia</p>
            
            <div class="d-flex gap-4 mt-4 text-center">
                <div>
                    <h6 class="fw-bold text-white mb-0">★ 5</h6>
                    <small class="text-muted">92 Review</small>
                </div>
                <div class="border-start ps-4">
                    <h6 class="fw-bold text-white mb-0">92 Kali</h6>
                    <small class="text-muted">Endorse</small>
                </div>
                <div class="border-start ps-4">
                    <h6 class="fw-bold text-white mb-0"><?= $inf['followers'] ?></h6>
                    <small class="text-muted">Followers</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 rounded-4 shadow-sm" style="background: #1e293b; border: 1px solid rgba(255,255,255,0.1);">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                        <i class="fas fa-paper-plane text-primary"></i>
                    </div>
                    <p class="text-white small fw-bold mb-0">Butuh konten khusus?</p>
                </div>
                <button class="btn btn-outline-primary w-100 rounded-pill py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalRequestRate">Request Rate Card</button>
            </div>
        </div>
    </div>

    <div class="mb-4">
    <ul class="nav nav-tabs border-0 gap-4" id="influencerTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold border-0 bg-transparent py-2 px-0 custom-tab" 
                    id="tiktok-tab" data-bs-toggle="tab" data-bs-target="#tiktok-content" 
                    type="button" role="tab" style="color: #6366f1;">
                Tiktok
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold text-muted border-0 bg-transparent py-2 px-0 custom-tab" 
                    id="rating-tab" data-bs-toggle="tab" data-bs-target="#rating-content" 
                    type="button" role="tab">
                Rating
            </button>
        </li>
    </ul>
</div>

<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="tiktok-content" role="tabpanel">
        <p class="text-white-50 mt-3 small">Menampilkan portofolio konten TikTok...</p>
    </div>

    <div class="tab-pane fade" id="rating-content" role="tabpanel">
    <div class="mt-4">
        <h6 class="fw-bold mb-3 text-white">Apa Kata Mereka?</h6>
        
        <?php 
        if(mysqli_num_rows($query_testi) > 0) {
            while($testi = mysqli_fetch_assoc($query_testi)) { 
        ?>
            <div class="card border-0 shadow-sm p-3 mb-3" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1) !important;">
                <div class="d-flex justify-content-between">
                    <span class="fw-bold text-white"><?= $testi['nama_klien']; ?></span>
                    <span class="text-warning">
                        <?php for($i=1; $i<=$testi['bintang']; $i++) { echo "★"; } ?>
                    </span>
                </div>
                <p class="small text-white-50 mb-0">"<?= $testi['ulasan']; ?>"</p>
                <small class="text-muted" style="font-size: 10px;"><?= date('d M Y', strtotime($testi['tanggal'])); ?></small>
            </div>
        <?php 
            } 
        } else {
            echo '<p class="text-white-50 small">Belum ada ulasan untuk influencer ini.</p>';
        }
        ?>
    </div>
</div>
</div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 p-4 rounded-4 h-100 shadow-sm" style="background: #1e293b;">
                <div class="d-flex align-items-center mb-3">
                    <img src="<?= $foto_display ?>" class="rounded-circle me-2" style="width: 35px; height: 35px; object-fit: cover;">
                    <span class="text-white small fw-bold">@<?= strtolower(str_replace(' ', '', $inf['nama'])) ?></span>
                    <span class="ms-auto text-muted small"><?= $inf['followers'] ?> Followers</span>
                </div>
                <h6 class="fw-bold text-white mb-3">Video - Durasi 15 Detik</h6>
                <div class="row g-2 mb-4">
                    <div class="col-6 small text-muted"><i class="fas fa-file-signature me-2 text-success"></i> Bisa stitch</div>
                    <div class="col-6 small text-muted"><i class="fas fa-users me-2 text-success"></i> Bisa duet</div>
                    <div class="col-6 small text-muted"><i class="fas fa-bullhorn me-2 text-success"></i> Promotional</div>
                    <div class="col-6 small text-muted"><i class="fas fa-edit me-2 text-success"></i> 3x Revisi</div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-secondary border-opacity-25">
                    <h4 class="fw-bold text-success mb-0">Rp <?= number_format($inf['harga'], 0, ',', '.') ?></h4>
                    <button class="btn btn-primary px-4 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#briefModal">Pesan Sekarang</button>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="rate-card-box">
                <h6 class="fw-bold text-white mb-3">Live Streaming</h6>
                <p class="small text-secondary mb-4">Kamu dapat ajukan request rate card khusus untuk layanan Live ini.</p>
                <button type="button" class="btn btn-outline-primary mt-auto rounded-pill" 
                        data-bs-toggle="modal" data-bs-target="#modalRequestRate" onclick="setService('Live')">
                    Request Rate Card
                </button>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="rate-card-box">
                <h6 class="fw-bold text-white mb-3">Story / Image Content</h6>
                <p class="small text-secondary mb-4">Butuh postingan konten gambar atau story? Klik untuk request harganya.</p>
                <button type="button" class="btn btn-outline-primary mt-auto rounded-pill" 
                        data-bs-toggle="modal" data-bs-target="#modalRequestRate" onclick="setService('Story')">
                    Request Rate Card
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="briefModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4" style="background: #1e293b; color: white;">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold">Detail Campaign & Brief</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="invoice.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="nama_inf" value="<?= $inf['nama'] ?>">
                    <input type="hidden" name="harga_inf" value="<?= $inf['harga'] ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Brand / Bisnis</label>
                        <input type="text" name="brand" class="form-control" placeholder="Contoh: Koleja Coffee" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Brief Kampanye</label>
                        <textarea name="brief" class="form-control" rows="4" placeholder="Apa pesan yang ingin disampaikan?" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success w-100 py-3 rounded-pill fw-bold">Cetak Invoice & Brief</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRequestRate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold mx-auto text-white">Request Rate Card</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-4 p-3 rounded-3" style="background: rgba(255,255,255,0.05);">
                    <img src="<?= $foto_display ?>" class="rounded-3 me-3" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #3b82f6;">
                    <div>
                        <h6 class="fw-bold mb-0 text-white"><?= $inf['nama'] ?></h6>
                        <p class="small mb-0 text-secondary">Kirim request rate card khusus untuk creator ini.</p>
                    </div>
                </div>

                <form id="formRequestWA">
                    <label class="small fw-bold mb-2 text-white">Tipe rate card <span class="text-danger">*</span></label>
                    <div class="row g-2 mb-4 type-selector">
                        <div class="col-3"><input type="radio" name="tipe" id="typeVideo" value="Video"><label class="type-label small" for="typeVideo">Video</label></div>
                        <div class="col-3"><input type="radio" name="tipe" id="typeLive" value="Live"><label class="type-label small" for="typeLive">Live</label></div>
                        <div class="col-3"><input type="radio" name="tipe" id="typeStory" value="Story"><label class="type-label small" for="typeStory">Story</label></div>
                        <div class="col-3"><input type="radio" name="tipe" id="typeImage" value="Image"><label class="type-label small" for="typeImage">Image</label></div>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold mb-2 text-white">Detail SOW <span class="text-danger">*</span></label>
                        <textarea id="detailSOW" class="form-control rounded-3" rows="4" placeholder="Sebutkan detail kebutuhan Anda..."></textarea>
                        <div class="d-flex justify-content-between mt-1">
                            <span style="font-size: 10px; color: #64748b;">Min. 20 Characters</span>
                            <span style="font-size: 10px; color: #64748b;" id="charCount">0/1000</span>
                        </div>
                    </div>

                    <button type="button" onclick="sendToWA()" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow">Kirim ke WhatsApp</button>
                </form>
            </div>
    </div>
    </div> 
</div>
<div class="mt-5 mb-5 p-4 rounded-4 brand-history-card">
    
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="text-white fw-bold mb-0 d-flex align-items-center">
            <i class="fas fa-history text-primary me-2"></i> 
            Brand History
        </h6>
        <span class="badge bg-primary-subtle text-primary small px-3 py-2">
            <?= count($brands); ?> Brands
        </span>
    </div>

    <p class="text-muted small mb-4">
        Telah bekerja sama dengan berbagai brand ternama dalam kampanye digital:
    </p>

    <div class="d-flex flex-wrap gap-2 brand-list">
        <?php 
        $brand_list = $inf['brands']; 
        $brands = explode(',', $brand_list); 
        
        foreach($brands as $brand) : 
        ?>
            <span class="brand-badge">
                <i class="fas fa-check-circle me-1"></i> 
                <?= trim($brand); ?>
            </span>
        <?php endforeach; ?>
    </div>

</div>

<div class="row g-4"></div>


<script>
// Fungsi WhatsApp
function sendToWA() {
    const tipe = document.querySelector('input[name="tipe"]:checked')?.value;
    const sow = document.getElementById('detailSOW').value;
    const creator = "<?= $inf['nama'] ?>";
    
    if(!tipe || sow.length < 20) {
        alert("Pilih tipe dan isi detail SOW (min. 20 karakter)!");
        return;
    }

    const phone = "+6285813613313"; 
    const message = `*REQUEST RATE CARD - KOLEJA*\n\n` +
                    `*Creator:* ${creator}\n` +
                    `*Layanan:* ${tipe}\n` +
                    `*Detail SOW:* ${sow}\n\n` +
                    `Mohon dibantu prosesnya, Admin.`;
    
    window.open(`https://api.whatsapp.com/send?phone=${phone}&text=${encodeURIComponent(message)}`, '_blank');
}

// Service Selector Logic
function setService(serviceType) {
    document.querySelectorAll('.type-selector input').forEach(radio => {
        if(radio.value === serviceType) radio.checked = true;
    });
}

// Character Counter
document.getElementById('detailSOW').addEventListener('input', function() {
    document.getElementById('charCount').innerText = this.value.length + "/1000";
});
</script>

<?php include 'partials/footer.php'; ?>