<?php
$current_url = "/$pages/$files";


$MenuAdmin = [
    // [
    //     "icon" => "bi bi-house-door-fill", // Untuk halaman utama
    //     "title" => "Beranda",
    //     "link"  => "/",
    //     "submenu" => []
    // ],
    [
        "icon" => "bi bi-people-fill", // Untuk manajemen orang/pengguna
        "title" => "Pengguna",
        "link"  => "#",
        "submenu" => [
            ["title" => "Administrator","link" => "/kpengguna/admin"],
            ["title" => "Guru","link" => "/kpengguna/guru"],
            ["title" => "Siswa","link" => "/kpengguna/siswa"],
            ["title" => "Sandi Siswa","link" => "/kpengguna/siswa-sandi"]
        ]
    ],
    [
        "icon" => "bi bi-bookmark-fill", // Untuk mengelompokkan
        "title" => "Kelompok",
        "link"  => "#",
        "submenu" => [
            ["title" => "Kelompok","link" => "/kkelompok/kelompok"],
            ["title" => "Siswa","link" => "/kkelompok/siswa"]
        ]
    ],
    [
        "icon" => "bi bi-file-earmark-check-fill", // Untuk tes/ujian
        "title" => "Tes",
        "link"  => "#",
        "submenu" => [
            ["title" => "Tes","link" => "/ktes/tes"],
            ["title" => "Sesi","link" => "/ktes/sesi"]
        ]
    ],
    [
        "icon" => "bi bi-patch-question-fill", // Untuk soal/pertanyaan
        "title" => "Soal",
        "link"  => "#",
        "submenu" => [
            ["title" => "Tes","link" => "/ksoal/soal"],
            ["title" => "Sesi","link" => "/ksoal/tes"]
        ]
    ],
    [
        "icon" => "bi bi-bar-chart-fill", // Untuk hasil/analisis
        "title" => "Hasil",
        "link"  => "#",
        "submenu" => [
            ["title" => "Hasil","link" => "/khasil/hasil"],
            ["title" => "Reset","link" => "/khasil/reset"]
        ]
    ],
    [
        "icon" => "bi bi-pencil-square", // Untuk proses ujian yang sedang berjalan
        "title" => "Ujian",
        "link"  => "#",
        "submenu" => [
            ["title" => "Belum","link" => "/ujian/belum"],
            ["title" => "Mengerjakan","link" => "/ujian/sedang"],
            ["title" => "Selesai","link" => "/ujian/selesai"]
        ]
    ],
    [
        "icon" => "bi bi-journal-text", // Untuk catatan/log aktivitas
        "title" => "Log",
        "link"  => "#",
        "submenu" => [
            ["title" => "Administrator","link" => "/klog/admin"],
            ["title" => "Guru","link" => "/klog/guru"],
            ["title" => "Siswa","link" => "/klog/siswa"],
            ["title" => "Sandi Siswa","link" => "/klog/pengunjung"]
        ]
    ]
];


    // Fungsi untuk membuat ID unik yang aman (menghilangkan spasi)
    function create_unique_id($title) {
        return 'submenu' . str_replace(' ', '', $title);
    }


?>

<ul class="nav flex-column" id="sidebarAccordion">
    <?php 
    foreach ($MenuAdmin as $m): 
        $unique_id = create_unique_id($m['title']);
        $is_parent_active = false; // Flag untuk mengecek apakah sub-menu aktif
    ?> 
        <?php if (empty($m["submenu"])): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($m['link'] == $current_url) ? 'active' : '' ?>" href="<?= $m['link'] ?>">
                    <i class="<?= $m['icon'] ?>"></i> <?= $m['title'] ?>
                </a>
            </li>
        <?php else: ?>
            
            <?php
            // **LANGKAH 1: Cek apakah ada submenu yang aktif**
            foreach ($m['submenu'] as $sub) {
                if ($sub['link'] == $current_url) {
                    $is_parent_active = true;
                    break;
                }
            }

            // Tentukan class dan atribut berdasarkan hasil cek
            $parent_class = $is_parent_active ? 'active' : '';
            $collapse_class = $is_parent_active ? 'show' : '';
            $aria_expanded = $is_parent_active ? 'true' : 'false';
            ?>
            
            <li class="nav-item">
                <a class="nav-link <?= $parent_class ?>" href="#<?= $unique_id ?>" data-bs-toggle="collapse" role="button" aria-expanded="<?= $aria_expanded ?>">
                    <i class="<?= $m['icon'] ?>"></i> 
                    <span class="me-auto"><?= $m['title'] ?></span>
                    <i class="bi bi-chevron-down"></i>
                </a>

                <div class="collapse <?= $collapse_class ?>" id="<?= $unique_id ?>" data-bs-parent="#sidebarAccordion">
                    <ul class="nav flex-column submenu">
                        <?php foreach ($m['submenu'] as $sub): ?>
                            <?php $sub_active_class = ($sub['link'] == $current_url) ? 'active' : ''; ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $sub_active_class ?>" href="<?= $sub['link'] ?>"><?= $sub['title'] ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>


<ul class="nav flex-column">
        
        <li class="nav-item">
            <a class="nav-link" href="#submenuTransaksi" data-bs-toggle="collapse" role="button" aria-expanded="false">
                <i class="bi bi-cart-fill"></i> 
                <span class="me-auto">Transaksi</span>
                <i class="bi bi-chevron-down"></i>
            </a>

            <div class="collapse show" id="submenuTransaksi">
                <ul class="nav flex-column submenu">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pesanan Baru</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Riwayat Order</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Invoice</a>
                    </li>
                </ul>
            </div>
        </li>
                            </ul>
<!--
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-box-seam-fill"></i> Produk
            </a>
        </li>
    </ul>

    <div class="nav-title">Pengguna</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-people-fill"></i> Pelanggan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-person-badge-fill"></i> Karyawan
            </a>
        </li>
    </ul>
-->