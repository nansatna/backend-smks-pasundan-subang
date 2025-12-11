    
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-stat h-100 border-start border-4 border-primary">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <small class="text-muted fw-bold text-uppercase">Total Siswa</small>
                    <i class="bi bi-people fs-4 text-primary opacity-50"></i>
                </div>
                <h2 class="fw-bold text-dark mb-0">1,245</h2>
                <small class="text-success"><i class="bi bi-arrow-up"></i> +5 minggu ini</small>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-stat h-100 border-start border-4 border-success">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <small class="text-muted fw-bold text-uppercase">Guru / Pengawas</small>
                    <i class="bi bi-person-badge fs-4 text-success opacity-50"></i>
                </div>
                <h2 class="fw-bold text-dark mb-0">48</h2>
                <small class="text-muted">Aktif mengajar</small>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-stat h-100 border-start border-4 border-warning">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <small class="text-muted fw-bold text-uppercase">Bank Soal</small>
                    <i class="bi bi-stack fs-4 text-warning opacity-50"></i>
                </div>
                <h2 class="fw-bold text-dark mb-0">850</h2>
                <small class="text-muted">Paket soal tersedia</small>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card-stat h-100 border-start border-4 border-danger">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <small class="text-muted fw-bold text-uppercase">Ujian Aktif</small>
                    <div class="spinner-grow text-danger spinner-grow-sm" role="status"></div>
                </div>
                <h2 class="fw-bold text-dark mb-0">3</h2>
                <small class="text-danger">Sedang berlangsung</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-8">
            <div class="card-table h-100">
                <div class="p-4 border-bottom bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-check me-2 text-primary"></i> Jadwal Ujian Hari Ini</h6>
                        <small class="text-muted">Pantau token dan status ujian secara real-time</small>
                    </div>
                    <button class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah Jadwal</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase small text-muted">
                            <tr>
                                <th class="ps-4">Jam</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Token</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-primary-soft">
                                <td class="ps-4 fw-bold">07:30 - 09:00</td>
                                <td>
                                    <span class="d-block fw-bold text-dark">Matematika Wajib</span>
                                    <small class="text-muted">UAS Semester Ganjil</small>
                                </td>
                                <td><span class="badge bg-white text-dark border">XII-IPA-1</span></td>
                                <td><span class="badge bg-success">Sedang Berjalan</span></td>
                                <td class="text-end pe-4">
                                    <span class="badge bg-dark fs-6 font-monospace">XRT-99</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-bold">10:00 - 11:30</td>
                                <td>
                                    <span class="d-block fw-bold text-dark">Bahasa Inggris</span>
                                    <small class="text-muted">Kuis Harian</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">X-IPS-2</span></td>
                                <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-secondary py-0" style="font-size: 0.7rem;">Generate</button>
                                </td>
                            </tr>
                            <tr class="opacity-50">
                                <td class="ps-4 fw-bold">Kemarin</td>
                                <td>
                                    <span class="d-block fw-bold text-dark">Sejarah Indonesia</span>
                                    <small class="text-muted">Remedial</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">XI-UMUM</span></td>
                                <td><span class="badge bg-secondary">Selesai</span></td>
                                <td class="text-end pe-4 text-decoration-line-through">OFF-12</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            
            <div class="card-stat mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-hdd-rack me-2 text-danger"></i> Status Server</h6>
                    <small class="text-success fw-bold"><i class="bi bi-circle-fill" style="font-size: 8px;"></i> Online</small>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Beban CPU (User Login)</span>
                        <span class="fw-bold">45%</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 45%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Penyimpanan Soal (Gambar)</span>
                        <span class="fw-bold text-danger">85%</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-danger" style="width: 85%"></div>
                    </div>
                    <small class="text-danger" style="font-size: 0.7rem;">*Penyimpanan hampir penuh!</small>
                </div>
            </div>

            <div class="card-stat">
                <h6 class="fw-bold text-dark mb-3">Aksi Cepat</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <a href="/ktes/tes" class="btn btn-outline-light text-dark w-100 border py-2 text-start d-flex align-items-center">
                            <div class="bg-primary text-white rounded p-1 me-2"><i class="bi bi-plus"></i></div>
                            <small class="fw-bold">Buat Ujian</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="/kpengguna/siswa" class="btn btn-outline-light text-dark w-100 border py-2 text-start d-flex align-items-center">
                            <div class="bg-success text-white rounded p-1 me-2"><i class="bi bi-person-plus"></i></div>
                            <small class="fw-bold">Input Siswa</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="/ksoal/soal" class="btn btn-outline-light text-dark w-100 border py-2 text-start d-flex align-items-center">
                            <div class="bg-warning text-white rounded p-1 me-2"><i class="bi bi-upload"></i></div>
                            <small class="fw-bold">Impor Soal</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="/khasil/reset" class="btn btn-outline-light text-dark w-100 border py-2 text-start d-flex align-items-center">
                            <div class="bg-danger text-white rounded p-1 me-2"><i class="bi bi-arrow-counterclockwise"></i></div>
                            <small class="fw-bold">Reset Login</small>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card-table">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0">Log Aktivitas Sistem (Terakhir)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0" style="font-size: 0.9rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Waktu</th>
                                    <th>Pengguna</th>
                                    <th>Aksi</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4 text-muted">10:45:20</td>
                                    <td class="fw-bold text-primary">Siswa - Andi (X-1)</td>
                                    <td><span class="badge bg-success-soft text-success">Login</span></td>
                                    <td class="text-muted">Login berhasil dari IP 192.168.1.20</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 text-muted">10:42:10</td>
                                    <td class="fw-bold text-dark">Admin Utama</td>
                                    <td><span class="badge bg-warning-soft text-warning">Edit Soal</span></td>
                                    <td class="text-muted">Mengubah kunci jawaban Soal ID #552</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 text-muted">10:30:00</td>
                                    <td class="fw-bold text-primary">Siswa - Budi (XII-2)</td>
                                    <td><span class="badge bg-info-soft text-info">Selesai Ujian</span></td>
                                    <td class="text-muted">Menyelesaikan Matematika Wajib (Nilai: 85)</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 text-muted">10:15:00</td>
                                    <td class="fw-bold text-danger">System</td>
                                    <td><span class="badge bg-danger-soft text-danger">Error</span></td>
                                    <td class="text-muted">Gagal backup database otomatis (Disk Full)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
