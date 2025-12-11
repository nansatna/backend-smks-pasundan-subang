<?php include("./controllers/login.php") ?>

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <div class="col-lg-8 d-none d-lg-block edu-visual">
            <div class="edu-overlay">
                <div class="fw-bold text-white mb-4">
                    <i class="fas fa-graduation-cap me-2"></i> SMKS PASUNDAN SUBANG CBT
                </div>
                
                <div class="exam-badge">
                    <i class="fas fa-calendar-check me-2"></i> Ujian Akhir Semester Genap
                </div>

                <h1 class="hero-title">Kejujuran Adalah <br>Kunci Kesuksesan</h1>
                <p class="hero-text mt-3">
                    Selamat datang di portal sistem ujian berbasis komputer SMKS Pasundan Subang. Pastikan koneksi internet Anda stabil dan berdoa sebelum memulai ujian
                </p>

            </div>
        </div>

        <div class="col-lg-4 col-12 login-section">
            <div class="login-card">
                
                <div class="text-center mb-4">
                    <div class="d-inline-block school-logo">
                        <i class="fas fa-school"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Sistem Ujian Berbasis Komputer</h4>
                </div>

                <form method='POST' autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">USERNAME</label>
                        <input type="text" class="form-control form-control-edu" name="User">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">PASSWORD</label>
                        <input type="password" class="form-control form-control-edu" name="Pwd">
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-cbt" name='Tombol' value="Masuk">
                            MASUK UJIAN <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                    
                    <div class="text-center">
                        <span class="text-decoration-none small text-muted">
                            version <?= $AppsVersion ?>
                        </span>
                        <div class="system-status">
                            <?= $SiteOwner ?> &copy; <?= $SiteYear ?>
                        </div>
                    </div>
                </form>
            </div>

            

        </div>
    </div>
</div>