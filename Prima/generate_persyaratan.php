<?php

include 'koneksi.php';

$syarat = [

        'Pelayanan KTP Elektronik' => [
            'Fotokopi Kartu Keluarga',
            'Usia minimal 17 tahun',
            'Mengisi formulir permohonan'
        ],

        'Pelayanan Kartu Keluarga' => [
            'Fotokopi KTP Kepala Keluarga',
            'Fotokopi Buku Nikah',
            'Mengisi formulir permohonan'
        ],

        'Penerbitan Akta Kelahiran' => [
            'Surat Keterangan Kelahiran',
            'Fotokopi KK',
            'Fotokopi KTP Orang Tua'
        ],

        'Penerbitan Akta Kematian' => [
            'Surat Keterangan Kematian',
            'Fotokopi KK',
            'Fotokopi KTP Pelapor'
        ],
        'Pelayanan kesehatan masyarakat' => [
'KTP atau Identitas Diri',
'Kartu BPJS (jika ada)',
'Mengambil nomor antrean'
],

'Pembinaan puskesmas' => [
'Surat permohonan',
'Data fasilitas kesehatan',
'Dokumen pendukung'
],

'Pengendalian penyakit' => [
'Laporan kasus',
'Identitas pelapor',
'Dokumen kesehatan terkait'
],

'Promosi kesehatan' => [
'Surat permohonan kegiatan',
'Proposal kegiatan',
'Data peserta'
],

'Pelayanan perizinan usaha' => [
'KTP Pemohon',
'NPWP',
'Dokumen usaha'
],

'Promosi investasi' => [
'Proposal investasi',
'Profil perusahaan',
'Data usaha'
],

'Pendampingan investor' => [
'Surat permohonan',
'Data perusahaan',
'Dokumen investasi'
],

'Pelayanan OSS' => [
'NIK',
'Email aktif',
'Nomor HP aktif'
],

'Pengelolaan website pemerintah' => [
'Surat permohonan',
'Data konten',
'Dokumen pendukung'
],

'Pengelolaan data statistik' => [
'Data statistik',
'Surat pengantar',
'Dokumen pendukung'
],

'Keamanan informasi' => [
'Surat permohonan',
'Laporan keamanan',
'Dokumen sistem'
],

'Layanan informasi publik' => [
'KTP Pemohon',
'Formulir permohonan informasi',
'Alamat email'
],

'Pembangunan jalan' => [
'Usulan pembangunan',
'Dokumen lokasi',
'Persetujuan terkait'
],

'Pengelolaan irigasi' => [
'Surat permohonan',
'Data lokasi',
'Dokumen teknis'
],

'Penataan ruang' => [
'Site plan',
'Dokumen kepemilikan lahan',
'KTP Pemohon'
],

'Pemeliharaan infrastruktur' => [
'Laporan kerusakan',
'Foto lokasi',
'Data pendukung'
],

'Pembinaan sekolah' => [
'Surat permohonan',
'Data sekolah',
'Dokumen pendukung'
],

'Peningkatan mutu pendidikan' => [
'Proposal program',
'Data sekolah',
'Laporan kegiatan'
],

'Pengembangan tenaga pendidik' => [
'Data guru',
'Surat tugas',
'Dokumen pendukung'
],

'Penyelenggaraan pendidikan dasar' => [
'Dokumen sekolah',
'Data peserta didik',
'Surat pengajuan'
],

'Manajemen ASN' => [
'SK Pegawai',
'KTP',
'Data kepegawaian'
],

'Pengembangan kompetensi' => [
'Surat tugas',
'Data pegawai',
'Dokumen pelatihan'
],

'Mutasi pegawai' => [
'Surat usulan',
'SK terakhir',
'Data kepegawaian'
],

'Penilaian kinerja ASN' => [
'SKP',
'Laporan kinerja',
'Data pendukung'
],

'Mitigasi bencana' => [
'Surat permohonan',
'Data wilayah',
'Dokumen pendukung'
],

'Kesiapsiagaan' => [
'Proposal kegiatan',
'Data peserta',
'Surat pengantar'
],

'Tanggap darurat' => [
'Laporan kejadian',
'Dokumentasi',
'Data lokasi'
],

'Rehabilitasi pasca bencana' => [
'Laporan kerusakan',
'Foto lokasi',
'Dokumen pendukung'
],

'Penyusunan anggaran' => [
'Rencana anggaran',
'Dokumen kegiatan',
'Data pendukung'
],

'Pengelolaan aset daerah' => [
'Data aset',
'Dokumen kepemilikan',
'Berita acara'
],

'Pelaporan keuangan' => [
'Laporan keuangan',
'Bukti transaksi',
'Dokumen pendukung'
],

'Pengawasan anggaran' => [
'Dokumen anggaran',
'Laporan realisasi',
'Data pendukung'
],

'Penyusunan RPJMD' => [
'Dokumen perencanaan',
'Data pembangunan',
'Usulan program'
],

'Perencanaan pembangunan' => [
'Usulan kegiatan',
'Data pendukung',
'Dokumen perencanaan'
],

'Evaluasi program' => [
'Laporan kegiatan',
'Data capaian',
'Dokumen evaluasi'
],

'Pengendalian pembangunan' => [
'Laporan progres',
'Dokumen proyek',
'Data pendukung'
],

'Pengembangan pertanian' => [
'KTP Petani',
'Data lahan',
'Surat permohonan'
],

'Ketahanan pangan' => [
'Data kelompok tani',
'Proposal kegiatan',
'Dokumen pendukung'
],

'Pembinaan petani' => [
'Data petani',
'Surat permohonan',
'Dokumen pendukung'
],

'Pengawasan pangan' => [
'Data usaha',
'Izin usaha',
'Dokumen produk'
],

'Pengelolaan lingkungan' => [
'Surat permohonan',
'Dokumen lingkungan',
'Data lokasi'
],

'Pengawasan limbah' => [
'Data perusahaan',
'Dokumen limbah',
'Laporan kegiatan'
],

'Konservasi hutan' => [
'Surat permohonan',
'Data kawasan',
'Dokumen pendukung'
],

'Pengendalian pencemaran' => [
'Laporan pencemaran',
'Foto lokasi',
'Data pendukung'
],

'Pembinaan desa' => [
'Surat permohonan',
'Data desa',
'Dokumen pendukung'
],

'Pengelolaan dana desa' => [
'APBDes',
'Laporan realisasi',
'Dokumen pendukung'
],

'Pemberdayaan masyarakat' => [
'Proposal kegiatan',
'Data peserta',
'Surat pengantar'
],

'Penguatan kelembagaan desa' => [
'Data lembaga',
'Surat permohonan',
'Dokumen pendukung'
],

'Pembinaan olahraga' => [
'Data atlet',
'Surat permohonan',
'Dokumen pendukung'
],

'Pengembangan kepemudaan' => [
'Proposal kegiatan',
'Data peserta',
'Surat pengantar'
],

'Fasilitasi event olahraga' => [
'Proposal kegiatan',
'Jadwal kegiatan',
'Data peserta'
],

'Pembinaan atlet' => [
'Data atlet',
'Surat rekomendasi',
'Dokumen pendukung'
],

'Manajemen lalu lintas' => [
'Surat permohonan',
'Data lokasi',
'Dokumen pendukung'
],

'Pengujian kendaraan' => [
'STNK',
'KTP Pemilik',
'Kendaraan yang diuji'
],

'Terminal dan parkir' => [
'Surat permohonan',
'Data lokasi',
'Dokumen pendukung'
],

'Keselamatan transportasi' => [
'Surat permohonan',
'Data kendaraan',
'Dokumen pendukung'
],

'Pelayanan sosial' => [
'KTP',
'Kartu Keluarga',
'Surat Keterangan'
],

'Perlindungan perempuan' => [
'KTP',
'Laporan kejadian',
'Dokumen pendukung'
],

'Perlindungan anak' => [
'Kartu Keluarga',
'Laporan kejadian',
'Dokumen pendukung'
],

'Penanggulangan kemiskinan' => [
'KTP',
'Kartu Keluarga',
'Surat Keterangan Tidak Mampu'
],

'Pelatihan kerja' => [
'KTP',
'Ijazah terakhir',
'Pas foto'
],

'Penempatan tenaga kerja' => [
'KTP',
'CV',
'Ijazah'
],

'Hubungan industrial' => [
'Surat permohonan',
'Data perusahaan',
'Dokumen pendukung'
],

'Transmigrasi' => [
'KTP',
'Kartu Keluarga',
'Surat permohonan'
],

'Pajak kendaraan' => [
'STNK',
'KTP Pemilik',
'BPKB'
],

'STNK' => [
'KTP Pemilik',
'BPKB',
'Kendaraan terkait'
],

'BBNKB' => [
'KTP',
'BPKB',
'Kwitansi jual beli'
],

'Administrasi kendaraan' => [
'STNK',
'KTP',
'Dokumen kendaraan'
],

'Audit internal' => [
'Dokumen kegiatan',
'Laporan keuangan',
'Data pendukung'
],

'Monitoring program' => [
'Laporan kegiatan',
'Dokumen program',
'Data pendukung'
],

'Evaluasi kinerja' => [
'Laporan kinerja',
'Dokumen pendukung',
'Data evaluasi'
],

'Pengawasan daerah' => [
'Dokumen kegiatan',
'Laporan pelaksanaan',
'Data pendukung'
],

'Penegakan Perda' => [
'Laporan pelanggaran',
'Bukti pendukung',
'Identitas pelapor'
],

'Ketertiban umum' => [
'Laporan masyarakat',
'Dokumentasi',
'Data lokasi'
],

'Pengamanan kegiatan' => [
'Surat permohonan',
'Jadwal kegiatan',
'Data peserta'
],

'Pembinaan masyarakat' => [
'Proposal kegiatan',
'Data peserta',
'Dokumen pendukung'
],

'Koordinasi perangkat daerah' => [
'Surat permohonan',
'Dokumen terkait',
'Data pendukung'
],

'Administrasi pemerintahan' => [
'Surat permohonan',
'Dokumen administrasi',
'Data pendukung'
],

'Penyusunan kebijakan' => [
'Naskah akademik',
'Dokumen pendukung',
'Data terkait'
],

'Pelayanan sekretariat' => [
'Surat permohonan',
'Dokumen pendukung',
'Identitas pemohon'
],

'Legislasi' => [
'Naskah usulan',
'Data pendukung',
'Dokumen terkait'
],

'Penganggaran' => [
'Dokumen anggaran',
'Rencana kegiatan',
'Data pendukung'
],

'Pengawasan' => [
'Laporan kegiatan',
'Dokumen pendukung',
'Data terkait'
],

'Penyaluran aspirasi masyarakat' => [
'KTP',
'Surat aspirasi',
'Data pendukung'
],



    ];

foreach($syarat as $nama_layanan => $persyaratan){

    $nama_layanan_db = mysqli_real_escape_string($conn, $nama_layanan);

   $q = mysqli_query(
    $conn,
    "SELECT id
     FROM layanan
     WHERE nama_layanan='$nama_layanan_db'
     LIMIT 1"
);

    if(mysqli_num_rows($q)==0){
        echo "Layanan tidak ditemukan : ".$nama_layanan."<br>";
        continue;
    }

    $layanan = mysqli_fetch_assoc($q);
    $layanan_id = $layanan['id'];

    foreach($persyaratan as $item){

    $item_db = mysqli_real_escape_string($conn, $item);

    $cek = mysqli_query(
        $conn,
        "SELECT id
         FROM persyaratan
         WHERE layanan_id='$layanan_id'
         AND nama_persyaratan='$item_db'"
    );

    if(mysqli_num_rows($cek) == 0){

        mysqli_query(
            $conn,
            "INSERT INTO persyaratan(
                layanan_id,
                nama_persyaratan
            )
            VALUES(
                '$layanan_id',
                '$item_db'
            )"
        );

    }
}

    echo "Berhasil : ".$nama_layanan."<br>";
}

echo "<h2>SELESAI</h2>";