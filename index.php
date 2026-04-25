<?php 
include 'database.php';
include 'partials/header.php'; 
include 'partials/navbar.php'; 

// 1. Ambil data dari URL untuk fitur Filter & Search
$search   = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$category = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : 'All';

// 2. Query Dinamis
$query = "SELECT * FROM influencers WHERE 1=1";

if (!empty($search)) {
    $query .= " AND nama LIKE '%$search%'";
}

if ($category != 'All') {
    $query .= " AND kategori = '$category'";
}

$result = mysqli_query($conn, $query);
?>

<div class="py-5 text-center shadow-lg" style="background: linear-gradient(135deg, #1b4d3e 0%, #0f172a 100%); color: white;">
    <div class="container py-4">
        <h2 class="fw-bold mb-3 text-white">Temukan Creator Terpopuler untuk Brandmu!</h2>
        <p class="text-white-50 mb-4">Cari influencer yang tepat untuk meningkatkan penjualan produkmu.</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="index.php" method="GET">
                    <div class="input-group mb-3 shadow-lg rounded-pill overflow-hidden border-0">
                        <span class="input-group-text bg-white border-0 ps-4">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-0 py-3 px-2" 
                            placeholder="Cari nama influencer..." value="<?= htmlspecialchars($search) ?>"
                            style="background: white !important; color: #333 !important;">
                        <button class="btn btn-success px-4 fw-bold" type="submit" style="background: #2ecc71; border: none;">CARI</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0 text-white">Kategori Pilihan</h5>
        <?php if($category != 'All' || !empty($search)): ?>
            <a href="index.php" class="text-success text-decoration-none small">Hapus Semua Filter</a>
        <?php endif; ?>
    </div>
    
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 mb-5">
        <?php
        $categories = [
            ['id' => 'All', 'label' => 'Semua', 'img' => 'assets/img/all.png'],
            ['id' => 'Sport', 'label' => 'Sport', 'img' => 'assets/img/sport.png'],
            ['id' => 'Entertainment', 'label' => 'Entertainment', 'img' => 'assets/img/entertainment.png'],
            ['id' => 'Beauty', 'label' => 'Beauty', 'img' => 'assets/img/beauty.png'],
            ['id' => 'Casual', 'label' => 'Casual', 'img' => 'assets/img/casual.png'],
        ];
        
        foreach($categories as $c): 
            $isActive = ($category == $c['id']);
        ?>
        <div class="col">
            <a href="index.php?cat=<?= urlencode($c['id']) ?>" class="text-decoration-none">
                <div class="rounded-4 position-relative overflow-hidden shadow-sm category-box" 
                    style="height: 100px; border: <?= $isActive ? '3px solid #2ecc71' : '1px solid rgba(255,255,255,0.1)' ?>;">
                    <img src="<?= $c['img'] ?>" class="w-100 h-100 object-fit-cover <?= $isActive ? '' : 'brightness-50' ?>">
                    <div class="position-absolute top-50 start-50 translate-middle w-100 text-center">
                        <span class="fw-bold small text-white"><?= $c['label'] ?></span>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <h5 class="fw-bold mb-4 text-white">Creator Pilihan KOLEJA</h5>
    
    <div class="row g-4">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($inf = mysqli_fetch_assoc($result)):
        ?>
        <div class="col-md-3">
            <a href="influencers.php?id=<?= $inf['id'] ?>" class="text-decoration-none">
                <div class="card card-influencer h-100 border-0 shadow-sm overflow-hidden">
                    <div class="position-relative">
                        <img src="<?= $inf['foto'] ?>" class="card-img-top" style="height: 250px; object-fit: cover;">
                        <span class="position-absolute top-0 end-0 m-2 badge bg-dark bg-opacity-75 small px-3">
                            <i class="fas fa-star text-warning me-1"></i> 5.0
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold text-white mb-2"><?= htmlspecialchars($inf['nama']) ?></h6>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-light text-dark small me-2">
                                <i class="fab fa-tiktok me-1 text-primary"></i> <?= $inf['followers'] ?>
                            </span>
                        </div>
                        <div class="small text-muted mb-1">
                            <i class="fas fa-map-marker-alt text-success me-1"></i> Jakarta, Dki Jakarta
                        </div>
                        <div class="pt-2 border-top border-secondary border-opacity-25 mt-3">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Mulai dari</small>
                            <span class="fw-bold text-success h5">Rp <?= number_format($inf['harga'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <?php 
            endwhile; 
        } else {
            echo '<div class="col-12 text-center py-5"><h5 class="text-muted">Influencer tidak ditemukan...</h5></div>';
        }
        ?>
    </div>
</div>

<style>
    .brightness-50 { filter: brightness(0.4); transition: 0.3s; }
    .object-fit-cover { object-fit: cover; }
    .category-box { transition: 0.3s; background: #1e293b; }
    .category-box:hover { transform: translateY(-3px); }
    .category-box:hover img { filter: brightness(0.7); }
    .card-influencer { transition: transform 0.3s; background: #1e293b; }
    .card-influencer:hover { transform: translateY(-8px); box-shadow: 0 10px 30px rgba(46, 204, 113, 0.2); }
</style>

<?php include 'partials/footer.php'; ?>