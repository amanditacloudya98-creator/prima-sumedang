<?php

include 'koneksi.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Prima-Pelayanan masyarakat digital Sumedang">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Primasmd </title>

    <link rel="icon" href="img/core-img/favicon.ico">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/custom-override.css">
</head>
<body>
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
    </div>
    <header class="ve-header" id="ve-sticky">
        <div class="container-fluid ve-nav-wrap">
            <!-- Logo -->
            <div class="ve-logo">
                <a href="index.html">
                    <span class="ve-logo-icon"><Picture>P</Picture></span>
                    <span class="ve-logo-text">Prima<strong>Smd</strong></span>
                </a>
            </div>

            <!-- Nav Links -->
            <nav class="ve-nav">
                <ul>
                    <li><a href="index.html">Beranda</a></li>
                   
                    <li><a href="post.html">Layanan Instansi</a></li>
                    <li><a href="contact.php" class="active">Kotak Saran</a></li>
                    <li><a href="about.html">Tentang Aplikasi</a></li>
                </ul>
            </nav>

            <!-- CTA -->
            

            <!-- Mobile Toggle -->
            <button class="ve-toggler" id="ve-toggle">
                <span></span><span></span><span></span>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="ve-mobile-menu" id="ve-mobile-menu">
            <ul>
                    <li><a href="index.html" class="active">Beranda</a></li>
                   
                    <li><a href="post.html">Layanan Instansi</a></li>
                    <li><a href="contact.php">Kotak Saran</a></li>
                    <li><a href="about.html">Tentang Aplikasi</a></li>
            </ul>
        </div>
    </header>

  


</div>
    <section class="ve-page-hero" style="background-image:url(img/bg-img/INSUN.jpg);">
        <div class="ve-page-hero-overlay"></div>
        <div class="container ve-page-hero-content">
            <h1>Wadah <span>Aspirasi</span></h1>
            <nav aria-label="breadcrumb"><ol class="ve-breadcrumb"><li><a href="index.html">Beranda</a></li><li class="active">Kotak Saran</li></ol></nav>
        </div>
    </section>

<section class="ve-section ve-contact-section">
    <div class="container">
<section class="prima-ranking">

    <div class="ranking-header">
        <span>🏆 PELAYANAN PRIMA</span>
        <h2>Top 3 Indeks Kepuasan Instansi</h2>
        <p>Penilaian langsung dari masyarakat.</p>
    </div>

    <?php

    $ranking = mysqli_query($conn,"
        SELECT
        instansi,
        ROUND(AVG(rating),2) as skor,
        COUNT(*) as total
        FROM kotak_saran
        GROUP BY instansi
        ORDER BY skor DESC
        LIMIT 3
    ");

    ?>

    <div class="ranking-grid">

        <?php
        $no = 1;

        while($r = mysqli_fetch_assoc($ranking)){

            $persen = ($r['skor']/5)*100;

            $medali = "🏅";
            if($no==1) $medali="🥇";
            if($no==2) $medali="🥈";
            if($no==3) $medali="🥉";
        ?>

        <div class="ranking-card">

            <div class="ranking-top">

                <div class="medal">
                    <?= $medali ?>
                </div>

                <div class="score">
                    <?= $r['skor'] ?>
                </div>

            </div>

            <h4><?= strtoupper($r['instansi']) ?></h4>

            <p><?= $r['total'] ?> Penilaian</p>

            <div class="rating-bar">
                <div class="rating-fill" style="width:<?= $persen ?>%"></div>
            </div>

            <div class="rating-footer">
                <span>0</span>
                <span>5.0</span>
            </div>

        </div>

        <?php
        $no++;
        }
        ?>

    </div>

    <?php

    $totalFeedback = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT COUNT(*) total FROM kotak_saran")
    )['total'];

    $totalInstansi = mysqli_fetch_assoc(
        mysqli_query($conn,"
            SELECT COUNT(DISTINCT instansi) total
            FROM kotak_saran
        ")
    )['total'];

    $rataKepuasan = mysqli_fetch_assoc(
        mysqli_query($conn,"
            SELECT ROUND(AVG(rating),1) rata
            FROM kotak_saran
        ")
    )['rata'];

    ?>
     </div>

</section>

    <section class="ve-section ve-contact-section">
    <div class="container">

        <div class="ve-saran-box">

            <div class="ve-saran-header">
                <h2 style="text-align: center;">Kotak Saran</h2>
                <p style="text-align: center;">Berikan masukan dan saran untuk peningkatan kualitas layanan.</p>
            </div><br>

            <form class="ve-contact-form" action="simpan_saran.php" method="POST">

                <div class="ve-form-row">
                    <div class="ve-form-group">
                        <label>Usia</label>
                        <input type="number" name="usia" placeholder="Masukkan usia" required>
                    </div>

                    <div class="ve-form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Masukkan email" required>
                    </div>
                </div>

               <div class="ve-form-group">
    <label>Instansi</label>

    <select name="instansi" id="instansi" required>

        <option value="">Pilih Instansi</option>

        <option value="pendidikan">Dinas Pendidikan</option>

        <option value="kesehatan">Dinas Kesehatan</option>

        <option value="dpmptsp">Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu</option>

        <option value="dukcapil">Dinas Kependudukan dan Pencatatan Sipil</option>

        <option value="diskominfo">Dinas Komunikasi dan Informatika</option>

        <option value="pupr">Dinas Pekerjaan Umum dan Penataan Ruang</option>

        <option value="bkpsdm">Badan Kepegawaian dan Pengembangan SDM</option>

        <option value="bpbd">Badan Penanggulangan Bencana Daerah</option>

        <option value="samsat">SAMSAT</option>

        <option value="ketahananpangan">Dinas Ketahanan Pangan dan Perikanan</option>

        <option value="lingkunganhidup">Dinas Lingkungan Hidup dan Kehutanan</option>

        <option value="dpmd">Dinas Pemberdayaan Masyarakat dan Desa</option>

        <option value="dispora">Dinas Pemuda dan Olahraga</option>

        <option value="dishub">Dinas Perhubungan</option>

        <option value="dinsos">Dinas Sosial Pemberdayaan Perempuan dan Perlindungan Anak</option>

        <option value="disnaker">Dinas Tenaga Kerja dan Transmigrasi</option>

        <option value="inspektorat">Inspektorat Daerah</option>

        <option value="satpolpp">Satuan Polisi Pamong Praja</option>

        <option value="setda">Sekretariat Daerah</option>

        <option value="dprd">Sekretariat DPRD</option>

    </select>
</div>
                    <div class="ve-form-group">
    <label>Layanan</label>

    <select name="layanan" id="layanan" required>
        <option value="">Pilih Instansi Terlebih Dahulu</option>
    </select>
</div>
<div class="ve-form-group">
    <label>Penilaian Pelayanan</label>

    <select name="rating" required>
        <option value="">Pilih Penilaian</option>
        <option value="1">⭐ Sangat Buruk</option>
        <option value="2">⭐⭐ Buruk</option>
        <option value="3">⭐⭐⭐ Cukup</option>
        <option value="4">⭐⭐⭐⭐ Baik</option>
        <option value="5">⭐⭐⭐⭐⭐ Sangat Baik</option>
    </select>
</div>

                <div class="ve-form-group">
                    <label>Saran dan Masukan</label>
                    <textarea name="saran" rows="4"
                        placeholder="Tuliskan saran atau masukan Anda..."
                        required></textarea>
                </div>

                <button type="submit" class="ve-btn-primary">
                    Kirim Saran <i class="fa fa-paper-plane"></i>
                </button>

            </form>

        </div>

    </div>

</section>

<section>
    <div class="container">
   <div class="mini-stats">

        <div class="stat-card">
            <h3><?= $totalFeedback ?></h3>
            <p>Total Feedback</p>
        </div>

        <div class="stat-card">
            <h3><?= $totalInstansi ?></h3>
            <p>Instansi</p>
        </div>

        <div class="stat-card">
            <h3><?= $rataKepuasan ?></h3>
            <p>Rata-rata Kepuasan</p>
        </div>
        </div>

</section>

<section class="ve-section" style="padding-top:30px; padding-bottom:100px;">

    <div class="container">

        <div class="ve-saran-box">

            <div class="ve-saran-header">
                <h2 style="text-align:center;">Feedback Masyarakat</h2>
                <p style="text-align:center;">
                    Kritik dan saran yang telah diberikan masyarakat.
                </p>
            </div>

           <?php

function samarkanEmail($email){
    $pecah = explode('@', $email);

    if(count($pecah) != 2){
        return 'Anonim';
    }

    return substr($pecah[0],0,1)
           . str_repeat('*',8)
           . '@'
           . $pecah[1];
}

$query = mysqli_query($conn,"
    SELECT *
    FROM kotak_saran
    ORDER BY id DESC
    LIMIT 10
");

while($data = mysqli_fetch_assoc($query)){
?>

<div class="feedback-card">

    <div class="feedback-header">
        👤 <?= samarkanEmail($data['email']); ?>
    </div>

    <div class="feedback-detail">
        <span>
            <strong>Instansi:</strong>
            <?= htmlspecialchars($data['instansi']); ?>
        </span>

        <span>
            <strong>Layanan:</strong>
            <?= htmlspecialchars($data['layanan']); ?>
        </span>
    </div>

    <div class="feedback-content">
        <?= nl2br(htmlspecialchars($data['saran'])); ?>
    </div>

</div>

<?php } ?>

        </div>

    </div>

</section>

  

 

   

<footer class="ve-footer">
        <div class="container">
            <div class="row">
                <!-- Col 1: Brand -->
                <div class="col-12 col-sm-6 col-lg-4 mb-50">
                    <div class="ve-footer-brand">
                        <a href="index.html" class="ve-footer-logo">
                            <span class="ve-logo-icon">P</span>
                            <span class="ve-logo-text">Prima<strong>Smd</strong></span>
                        </a>
                        <p>Bersama PRIMA, Wujudkan Pelayanan Publik yang Unggul.</p>
                       
                    </div>
                </div>
                <!-- Col 2: Quick Links -->
                <div class="col-12 col-sm-6 col-lg-2 mb-50">
                    <h5 class="ve-footer-title">Navigasi</h5>
                    <ul class="ve-footer-links">
                        <li><a href="index.html">beranda</a></li>
                        <li><a href="post.html">Layanan Instansi</a></li>
                        <li><a href="contact.html">Kotak Saran</a></li>
                        <li><a href="about.html">Tentang Aplikasi</a></li>
                    </ul>
                </div>
                <!-- Col 3: Services -->
               
                <!-- Col 4: Contact -->
                <div class="col-12 col-sm-6 col-lg-3 mb-50">
                    <h5 class="ve-footer-title">Kontak</h5>
                    <ul class="ve-footer-contact">
                        <li><i class="fa fa-map-marker"></i> Jl. Prabu Gajah Agung No. 9</li>
                        <li><i class="fa fa-phone"></i> (0261) 201002</li>
                        <li><i class="fa fa-envelope"></i> info@sumedangkab.go.id</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="ve-footer-bottom">
            <div class="container">
                <div class="ve-footer-bottom-inner">
                    <p>Copyright &copy; <script>document.write(new Date().getFullYear());</script> Group 1 2B <a href="https://github.com/Rabina-Vishwakarma/" class="text-white" target="_blank"> Teori Organisasi</a></p>
                    
                </div>
            </div>
        </div>
    </footer>

    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/bootstrap/popper.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/plugins/plugins.js"></script>
    <script src="js/active.js"></script>
    <script src="js/vaultedge.js"></script>

    <script>

const layananData = {

    pendidikan: [
        "PPDB",
        "Legalisir Ijazah",
        "Mutasi Siswa",
        "Informasi Pendidikan"
    ],

    kesehatan: [
        "Pelayanan Puskesmas",
        "Vaksinasi",
        "Pelayanan Rumah Sakit",
        "Pengaduan Kesehatan"
    ],

    dpmptsp: [
        "Perizinan Usaha",
        "NIB",
        "Izin Bangunan",
        "Konsultasi Perizinan"
    ],

    dukcapil: [
        "Pembuatan KTP",
        "Pembuatan KK",
        "Akta Kelahiran",
        "Akta Kematian"
    ],

    diskominfo: [
        "Informasi Publik",
        "Pengaduan Website",
        "Media Center",
        "Layanan Internet"
    ],

    pupr: [
        "Pengaduan Jalan",
        "Drainase",
        "Izin Tata Ruang",
        "Infrastruktur"
    ],

    bkpsdm: [
        "Kepegawaian",
        "Mutasi ASN",
        "Pengembangan SDM",
        "Informasi ASN"
    ],

    bpbd: [
        "Laporan Bencana",
        "Evakuasi",
        "Mitigasi Bencana",
        "Bantuan Darurat"
    ],

    samsat: [
        "Pajak Kendaraan",
        "Balik Nama",
        "Mutasi Kendaraan",
        "STNK"
    ],

    ketahananpangan: [
        "Perikanan",
        "Ketahanan Pangan",
        "Bantuan Petani",
        "Penyuluhan"
    ],

    lingkunganhidup: [
        "Pengaduan Sampah",
        "Penebangan Pohon",
        "Lingkungan Hidup",
        "Kebersihan Kota"
    ],

    dpmd: [
        "Administrasi Desa",
        "Dana Desa",
        "BUMDes",
        "Pemberdayaan Masyarakat"
    ],

    dispora: [
        "Pembinaan Atlet",
        "Sarana Olahraga",
        "Kegiatan Pemuda",
        "Turnamen"
    ],

    dishub: [
        "Parkir",
        "Lampu Lalu Lintas",
        "Transportasi",
        "Trayek"
    ],

    dinsos: [
        "PKH",
        "Bansos",
        "Pelayanan Sosial",
        "Perlindungan Anak"
    ],

    disnaker: [
        "Kartu Kuning",
        "Lowongan Kerja",
        "Pelatihan Kerja",
        "Hubungan Industrial"
    ],

    inspektorat: [
        "Pengawasan",
        "Audit",
        "Pengaduan ASN",
        "Pemeriksaan"
    ],

    satpolpp: [
        "Ketertiban Umum",
        "Penegakan Perda",
        "Pengaduan Masyarakat",
        "Keamanan Lingkungan"
    ],

    setda: [
        "Administrasi Pemerintah",
        "Layanan Umum",
        "Surat Menyurat",
        "Informasi Daerah"
    ],

    dprd: [
        "Aspirasi Masyarakat",
        "Informasi DPRD",
        "Pengaduan",
        "Konsultasi"
    ]
};

const instansi = document.getElementById("instansi");
const layanan = document.getElementById("layanan");

instansi.addEventListener("change", function(){

    const pilihan = this.value;

    layanan.innerHTML =
        '<option value="">Pilih Layanan</option>';

    if(layananData[pilihan]){

        layananData[pilihan].forEach(function(item){

            const option =
                document.createElement("option");

            option.value = item;
            option.textContent = item;

            layanan.appendChild(option);

        });

    }

});

</script>
</body>
</html>