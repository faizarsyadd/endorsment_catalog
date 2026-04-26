<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleja | Endorsement Portal</title>
    <link rel="icon" href="assets/img/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    :root {
        --primary-hijau: #1b4d3e; /* Hijau Tua Koleja */
        --accent-hijau: #2ecc71;  /* Hijau Terang Akses */
        --dark-bg: #0f172a;       /* Background Utama Gelap */
        --dark-card: #1e293b;     /* Background Kartu/Box */
        --text-light: #f1f5f9;    /* Warna Teks Putih Terang */
        --text-muted: #94a3b8;    /* Warna Teks Abu-abu (untuk keterangan) */
    }

    body { 
        font-family: 'Poppins', sans-serif; 
        background-color: var(--dark-bg); 
        color: var(--text-light); /* Memastikan teks utama berwarna terang */
    }

    /* Memaksa Judul dan Paragraf agar berwarna terang */
    h1, h2, h3, h4, h5, h6, .fw-bold { 
        color: #ffffff !important; 
    }
    
    p, .text-muted { 
        color: var(--text-muted) !important; 
    }

    .navbar { 
        background: rgba(15, 23, 42, 0.9) !important; 
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    /* Memperbaiki warna link di Navbar */
    .nav-link {
        color: var(--text-light) !important;
    }

    .card-influencer { 
        border: none; 
        border-radius: 20px; 
        background: var(--dark-card); 
        transition: 0.3s;
        color: var(--text-light);
    }

    .card-influencer:hover { 
        transform: translateY(-10px); 
        box-shadow: 0 10px 30px rgba(46, 204, 113, 0.15); 
    }

    /* Memperbaiki warna input form agar teks yang diketik terlihat putih */
    .form-control {
        background: #334155 !important;
        border: 1px solid rgba(255,255,255,0.1) !important;
        color: #ffffff !important;
    }
    
    .form-control::placeholder {
        color: #94a3b8 !important;
    }

    .form-label {
        color: var(--text-light) !important;
    }

    .cat-item { 
        background: var(--dark-card); 
        color: var(--text-muted); 
        border: 1px solid rgba(255,255,255,0.1);
        padding: 8px 25px; 
        border-radius: 50px; 
        text-decoration: none;
        transition: 0.3s;
    }

    .cat-item.active { 
        background: var(--primary-hijau); 
        color: white !important; 
        border-color: var(--accent-hijau);
    }
</style>
</head>
<body>