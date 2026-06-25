<?php
$instansi = $_GET['instansi'] ?? '';

$data = [


    
'dukcapil' => [
        'nama' => 'Dinas Kependudukan dan Pencatatan Sipil',
        'singkatan' => 'DISDUKCAPIL',
        'alamat' => 'Jl. Prabu Geusan Ulun No. 36',
        'No.Telp' => '0267-421111',
        'email' => '-',
        'Situs_resmi' => 'https://disdukcapil.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/B.jpg',
        'deskripsi' => 'Dinas Kependudukan dan Pencatatan Sipil Kabupaten Sumedang merupakan unsur pelaksana urusan pemerintahan bidang kependudukan dan pencatatan sipil.',
        'visi' => 'Mewujudkan pelayanan administrasi kependudukan yang cepat, tepat dan akurat.',
        'tugas' => [
            'Pelayanan KTP Elektronik',
            'Pelayanan Kartu Keluarga',
            'Penerbitan Akta Kelahiran',
            'Penerbitan Akta Kematian'
        ]
    ],


    'dinkes' => [
        'nama' => 'Dinas Kesehatan',
        'singkatan' => 'DINKES',
        'alamat' => 'Jl. Kutamaya No.21, Kotakulon, Sumedang Sel., Kabupaten Sumedang, Jawa Barat',
        'No.Telp' => '(0261) 202377',
        'email' => 'dinkes@sumedangkab.go.id',
        'Situs_resmi' => 'https://dinaskesehatan.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/DISKES.jpg',
        'deskripsi' => 'Dinas Kesehatan Kabupaten Sumedang merupakan unsur pelaksana urusan pemerintahan bidang kesehatan.',
        'visi' => 'Mewujudkan masyarakat Sumedang yang sehat dan sejahtera.',
        'tugas' => [
            'Pelayanan kesehatan masyarakat',
            'Pembinaan puskesmas',
            'Pengendalian penyakit',
            'Promosi kesehatan'
        ]
    ],

    'dpmptsp' => [
        'nama' => 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu',
        'singkatan' => 'DPMPTSP',
        'alamat' => 'Jalan Prabu Geusan Ulun No. 36',
        'No.Telp' => '(0261) 205657',
        'email' => 'dpmptsp@sumedangkab.go.id',
        'Situs_resmi' => 'https://ptsp.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/DPMPTSP1.png',
        'deskripsi' => 'Pelaksana urusan pemerintahan bidang penanaman modal dan pelayanan perizinan.',
        'visi' => 'Meningkatkan investasi dan kualitas pelayanan publik.',
        'tugas' => [
            'Pelayanan perizinan usaha',
            'Promosi investasi',
            'Pendampingan investor',
            'Pelayanan OSS'
        ]
    ],

    'diskominfo' => [
        'nama' => 'Dinas Komunikasi dan Informatika',
        'singkatan' => 'DISKOMINFO',
        'alamat' => 'Jl. Angkrek No.103, Situ, Kec. Sumedang Utara, Kabupaten Sumedang, Jawa Barat 45621',
        'No.Telp' => '103 45323',
        'email' => 'diskominfosanditik@sumedangkab.go.id. ',
        'Situs_resmi' => 'https://diskominfosanditik.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/DISKOMINFO.jpeg',
        'deskripsi' => 'Pelaksana urusan pemerintahan bidang komunikasi dan informatika.',
        'visi' => 'Mewujudkan tata kelola pemerintahan berbasis digital.',
        'tugas' => [
            'Pengelolaan website pemerintah',
            'Pengelolaan data statistik',
            'Keamanan informasi',
            'Layanan informasi publik'
        ]
    ],

    'dputr' => [
        'nama' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
        'singkatan' => 'DPUTR',
        'alamat' => 'Jl. R.A. Kartini No.13, Regol Wetan, Kec. Sumedang Sel., Kabupaten Sumedang, Jawa Barat',
        'No.Telp' => '(0261) 201240',
        'email' => 'dinas_putr@sumedangkab.go.id',
        'Situs_resmi' => 'https://dpupr.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/DPUTR1.png',
        
        'deskripsi' => 'Pelaksana urusan bidang pekerjaan umum dan penataan ruang.',
        'visi' => 'Mewujudkan infrastruktur yang berkualitas dan berkelanjutan.',
        'tugas' => [
            'Pembangunan jalan',
            'Pengelolaan irigasi',
            'Penataan ruang',
            'Pemeliharaan infrastruktur'
        ]
    ],

    'disdik' => [
        'nama' => 'Dinas Pendidikan',
        'singkatan' => 'DISDIK',
        'alamat' => 'Jl. P. Kornel, Pasanggrahan Baru, Sumedang Sel., Kabupaten Sumedang, Jawa Barat',
        'No.Telp' => '0261-206377',
        'email' => 'disdik@sumedangkab.go.id',
        'Situs_resmi' => 'https://disdik.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/DISDIK1.png',
        'deskripsi' => 'Pelaksana urusan pemerintahan bidang pendidikan.',
        'visi' => 'Mewujudkan pendidikan yang berkualitas dan berdaya saing.',
        'tugas' => [
            'Pembinaan sekolah',
            'Peningkatan mutu pendidikan',
            'Pengembangan tenaga pendidik',
            'Penyelenggaraan pendidikan dasar'
        ]
    ],

    'bkpsdm' => [
        'nama' => 'Badan Kepegawaian dan Pengembangan SDM',
        'singkatan' => 'BKPSDM',
        'alamat' => 'Jalan Prabu Gajah Agung No.09',
        'No.Telp' => '(0261) 202540',
        'email' => 'bkpsdm.sumedangkab@gmail.com',
        'Situs_resmi' => 'https://bkpsdm.sumedangkab.go.id/bkd/',
        'gambar' => 'img/bg-img/BKPSDM.jpeg',
        'deskripsi' => 'Pelaksana urusan kepegawaian dan pengembangan sumber daya manusia.',
        'visi' => 'Mewujudkan ASN yang profesional dan berintegritas.',
        'tugas' => [
            'Manajemen ASN',
            'Pengembangan kompetensi',
            'Mutasi pegawai',
            'Penilaian kinerja ASN'
        ]
    ],

    'bpbd' => [
        'nama' => 'Badan Penanggulangan Bencana Daerah',
        'singkatan' => 'BPBD',
        'alamat' => 'Jl. Empang No. 01',
        'No.Telp' => '(0261) 208171',
        'email' => 'bpbd@sumedangkab.go.id',
        'Situs_resmi' => 'https://bpbd.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/BPBD1.jpeg',
        'deskripsi' => 'Pelaksana urusan penanggulangan bencana daerah.',
        'visi' => 'Mewujudkan masyarakat tangguh bencana.',
        'tugas' => [
            'Mitigasi bencana',
            'Kesiapsiagaan',
            'Tanggap darurat',
            'Rehabilitasi pasca bencana'
        ]
    ],

    'bpkad' => [
        'nama' => 'Badan Pengelola Keuangan dan Aset Daerah',
        'singkatan' => 'BPKAD',
        'alamat' => 'Jalan Prabu Gajah Agung No.09',
        'No.Telp' => '(0261) 201775',
        'email' => 'bkad@sumedangkab.go.id',
        'Situs_resmi' => 'https://bkad.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/BPKAD.jpeg',
        'deskripsi' => 'Pelaksana urusan pengelolaan keuangan dan aset daerah.',
        'visi' => 'Pengelolaan keuangan daerah yang transparan dan akuntabel.',
        'tugas' => [
            'Penyusunan anggaran',
            'Pengelolaan aset daerah',
            'Pelaporan keuangan',
            'Pengawasan anggaran'
        ]
    ],

    'bapppeda' => [
        'nama' => 'Badan Perencanaan Pembangunan Daerah',
        'singkatan' => 'BAPPPEDA',
        'alamat' => 'Jl. Prabu Gajah Agung, Situ, Sumedang Utara, Kabupaten Sumedang, Jawa Barat',
        'No.Telp' => '(0261) 206081',
        'email' => 'mediacenter.bappppeda@gmail.com',
        'Situs_resmi' => 'https://bappppeda.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/BAPPEDA.jpeg',
        'deskripsi' => 'Pelaksana urusan perencanaan pembangunan daerah.',
        'visi' => 'Perencanaan pembangunan yang terarah dan berkelanjutan.',
        'tugas' => [
            'Penyusunan RPJMD',
            'Perencanaan pembangunan',
            'Evaluasi program',
            'Pengendalian pembangunan'
        ]
    ],

    'dkpp' => [
        'nama' => 'Dinas Pertanian dan Pertahanan Pangan',
        'singkatan' => 'DKPP',
        'alamat' => 'l. Parigi Lama No.07, Situ, Sumedang Utara, Kabupaten Sumedang',
        'No.Telp' => '0261-201311',
        'email' => 'dpkppkabsumedang@gmail.com',
        'Situs_resmi' => 'https://dpkp.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/INSUN.jpg',
        'deskripsi' => 'Pelaksana urusan ketahanan pangan dan pertanian.',
        'visi' => 'Mewujudkan ketahanan pangan yang mandiri.',
        'tugas' => [
            'Pengembangan pertanian',
            'Ketahanan pangan',
            'Pembinaan petani',
            'Pengawasan pangan'
        ]
    ],

    'dlhk' => [
        'nama' => 'Dinas Lingkungan Hidup dan Kehutanan',
        'singkatan' => 'DLHK',
        'alamat' => 'Jl. Parigi Lama No.13 Kelurahan Situ, Kec. Sumedang Utara, Kabupaten Sumedang',
        'No.Telp' => '(0261) 2201204',
        'email' => 'dlhk.sumedangkab@gmail.com',
        'Situs_resmi' => 'https://dlhk.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/DLHK1.png',
        'deskripsi' => 'Pelaksana urusan lingkungan hidup dan kehutanan.',
        'visi' => 'Lingkungan hidup yang lestari dan berkelanjutan.',
        'tugas' => [
            'Pengelolaan lingkungan',
            'Pengawasan limbah',
            'Konservasi hutan',
            'Pengendalian pencemaran'
        ]
    ],

    'dpmd' => [
        'nama' => 'Dinas Pemberdayaan Masyarakat dan Desa',
        'singkatan' => 'DPMD',
        'alamat' => 'Jl Prabu Geusan Ulun 36 45311 Sumedang Jawa Barat',
        'No.Telp' => '(0261) 2200402',
        'email' => 'dpmdkabsumedang@gmail.com',
        'Situs_resmi' => 'https://dpmd.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/INSUN.jpg',
        'deskripsi' => 'Pelaksana urusan pemberdayaan masyarakat dan desa.',
        'visi' => 'Mewujudkan desa mandiri dan sejahtera.',
        'tugas' => [
            'Pembinaan desa',
            'Pengelolaan dana desa',
            'Pemberdayaan masyarakat',
            'Penguatan kelembagaan desa'
        ]
    ],

    'disparbudpora' => [
        'nama' => 'Dinas Pariwisata, Kebudayaan, Kepemudaan Dan Olah Raga',
        'singkatan' => 'DISPARBUDPORA',
        'alamat' => 'Jl. Prabu Geusan Ulun No.36, Regol Wetan, Sumedang Sel., Kabupaten Sumedang, Jawa Barat',
        'No.Telp' => '(0261) 203320',
        'email' => 'disparbudporasumedang@gmail.com',
        'Situs_resmi' => 'https://disparbudpora.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/INSUN.jpg',
        'deskripsi' => 'Pelaksana urusan kepemudaan dan olahraga.',
        'visi' => 'Mencetak generasi muda yang berprestasi.',
        'tugas' => [
            'Pembinaan olahraga',
            'Pengembangan kepemudaan',
            'Fasilitasi event olahraga',
            'Pembinaan atlet'
        ]
    ],

    'dishub' => [
        'nama' => 'Dinas Perhubungan',
        'singkatan' => 'DISHUB',
        'alamat' => 'Jl. Prabu Gajah Agung No. 19 Sumedang',
        'No.Telp' => '(0261) 201681',
        'email' => 'dinas.perhubungan@sumedangkab.go.id',
        'Situs_resmi' => 'https://dishub.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/INSUN.jpg',
        'deskripsi' => 'Pelaksana urusan transportasi dan perhubungan.',
        'visi' => 'Transportasi yang aman dan tertib.',
        'tugas' => [
            'Manajemen lalu lintas',
            'Pengujian kendaraan',
            'Terminal dan parkir',
            'Keselamatan transportasi'
        ]
    ],

    'dspppa' => [
        'nama' => 'Dinas Sosial dan Pemberdayaan Perempuan',
        'singkatan' => 'DSPPPA',
        'alamat' => 'Jalan Pacuan Kuda No.2, Kotakaler, Sumedang Utara, Sumedang, Jawa Barat ',
        'No.Telp' => '(0261) 201158',
        'email' => '-',
        'Situs_resmi' => 'https://dspppa.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/INSUN.jpg',
        'deskripsi' => 'Pelaksana urusan sosial dan pemberdayaan perempuan.',
        'visi' => 'Meningkatkan kesejahteraan sosial masyarakat.',
        'tugas' => [
            'Pelayanan sosial',
            'Perlindungan perempuan',
            'Perlindungan anak',
            'Penanggulangan kemiskinan'
        ]
    ],

    'disnaker' => [
        'nama' => 'Dinas Tenaga Kerja dan Transmigrasi',
        'singkatan' => 'DISNAKERTRANS',
        'alamat' => 'Jl. Cut Nyak Dhien No. 114, Sumedang, Jawa Barat, Indonesia',
        'No.Telp' => '(0261) 201691',
        'email' => 'disnakertrans@sumedangkab.go.id',
        'Situs_resmi' => 'https://disnakertrans.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/DISNAKERTRANS.jpeg',
        'deskripsi' => 'Pelaksana urusan tenaga kerja dan transmigrasi.',
        'visi' => 'Meningkatkan kualitas tenaga kerja yang kompeten.',
        'tugas' => [
            'Pelatihan kerja',
            'Penempatan tenaga kerja',
            'Hubungan industrial',
            'Transmigrasi'
        ]
    ],

    'samsat' => [
        'nama' => 'Samsat Kabupaten Sumedang',
        'singkatan' => 'SAMSAT',
        'alamat' => 'Jl. Cut Nyak Dhien No. 114, Sumedang, Jawa Barat, Indonesia',
        'No.Telp' => '(022) 7566197',
        'email' => '-',
        'Situs_resmi' => 'https://samsat.id/jawa-barat/kabupaten-sumedang/',
        'gambar' => 'img/bg-img/SAMSAT.jpg',
        'deskripsi' => 'Pelayanan administrasi kendaraan bermotor dan pajak daerah.',
        'visi' => 'Pelayanan pajak kendaraan yang mudah dan cepat.',
        'tugas' => [
            'Pajak kendaraan',
            'STNK',
            'BBNKB',
            'Administrasi kendaraan'
        ]
    ],

    'inspektorat' => [
        'nama' => 'Inspektorat Daerah',
        'singkatan' => 'INSPEKTORAT',
        'alamat' => 'Jalan Prabu Gajah Agung No.09',
        'No.Telp' => '0811222041',
        'email' => 'Inspektorat.kab.sumedang@gmail.com',
        'Situs_resmi' => 'https://inspektoratdaerah.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/INSPEKTORAT.jpg',
        'deskripsi' => 'Pelaksana fungsi pengawasan penyelenggaraan pemerintahan daerah.',
        'visi' => 'Pengawasan yang profesional dan independen.',
        'tugas' => [
            'Audit internal',
            'Monitoring program',
            'Evaluasi kinerja',
            'Pengawasan daerah'
        ]
    ],

    'satpolpp' => [
        'nama' => 'Satuan Polisi Pamong Praja',
        'singkatan' => 'SATPOL PP',
        'alamat' => 'Jl. Pangaduan Heubeul No.48',
        'No.Telp' => '(0261) 201811',
        'email' => 'satpol.pp@sumedangkab.go.id',
        'Situs_resmi' => 'https://satpolpp.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/SATPOL.jpeg',
        'deskripsi' => 'Pelaksana penegakan peraturan daerah dan ketertiban umum.',
        'visi' => 'Mewujudkan ketertiban dan ketentraman masyarakat.',
        'tugas' => [
            'Penegakan Perda',
            'Ketertiban umum',
            'Pengamanan kegiatan',
            'Pembinaan masyarakat'
        ]
    ],

    'setda' => [
        'nama' => 'Sekretariat Daerah',
        'singkatan' => 'SETDA',
        'alamat' => 'Jl. Prabu Gajah Agung No. 9',
        'No.Telp' => '(0261) 201313',
        'email' => 'humas_sumedang@yahoo.com',
        'Situs_resmi' => 'https://setda.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/SETDA.jpg',
        'deskripsi' => 'Unsur staf yang membantu kepala daerah dalam penyelenggaraan pemerintahan.',
        'visi' => 'Meningkatkan kualitas pelayanan pemerintahan daerah.',
        'tugas' => [
            'Koordinasi perangkat daerah',
            'Administrasi pemerintahan',
            'Penyusunan kebijakan',
            'Pelayanan sekretariat'
        ]
    ],

    'dprd' => [
        'nama' => 'Dewan Perwakilan Rakyat Daerah',
        'singkatan' => 'DPRD',
        'alamat' => 'Jl. Pangeran Soeriaatmadja No.10, Kotakulon, Sumedang Sel., Kabupaten Sumedang, Jawa Barat',
        'No.Telp' => '-',
        'email' => 'dprdkabsumedang@gmail.com',
        'Situs_resmi' => 'https://dprd.sumedangkab.go.id/',
        'gambar' => 'img/bg-img/DPRD2.jpeg',
        'deskripsi' => 'Lembaga perwakilan rakyat daerah Kabupaten Sumedang.',
        'visi' => 'Mewujudkan pemerintahan daerah yang aspiratif.',
        'tugas' => [
            'Legislasi',
            'Penganggaran',
            'Pengawasan',
            'Penyaluran aspirasi masyarakat'
        ]
    ]
];

function getPersyaratan($tugas){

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

    return $syarat[$tugas] ?? [
        'Fotokopi KTP',
        'Mengisi formulir permohonan',
        'Dokumen pendukung sesuai layanan'
    ];
}

$profil = $data[$instansi] ?? null;

if (!$profil) {
    die("Profil instansi tidak ditemukan.");
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    
<meta charset="UTF-8">
    <meta name="description" content="Prima-Pelayanan masyarakat digital Sumedang">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $profil['nama']; ?> | Kabupaten Sumedang</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="icon" href="img/core-img/favicon.ico">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/custom-override.css">

    <style>
        body{
            background:#f5f7fa;
            font-family:Arial, Helvetica, sans-serif;
        }

        .hero{
            position:relative;
            background:url('<?= $profil['gambar']; ?>') center center/cover no-repeat;
            min-height:350px;
            display:flex;
            align-items:center;
        }

        .hero::before{
            content:'';
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,.55);
        }

        .hero-content{
            position:relative;
            z-index:2;
            color:#fff;
        }

        .hero h1{
    font-size:48px;
    font-weight:700;
    color:#fff !important;
}

        .breadcrumb-custom{
            margin-top:15px;
        }

        .breadcrumb-custom a{
            color:#fff;
            text-decoration:none;
        }

        .section{
            padding:70px 0;
        }

        .card{
            border:none;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 0 20px rgba(0,0,0,.08);
        }

        .card-body{
            padding:30px;
        }

        .sidebar-img{
            width:100%;
            height:250px;
            object-fit:cover;
        }

        .judul{
            color:#0d6efd;
            font-weight:700;
            margin-bottom:20px;
        }

        .list-group-item{
            border:none;
            padding:12px 0;
        }

        footer{
            background:#0d6efd;
            color:white;
            text-align:center;
            padding:20px;
            margin-top:50px;
        }
    </style>

</head>

<body>

<!-- HERO -->
<section class="hero">

    <div class="container hero-content">

        <h1><?= $profil['nama']; ?></h1>

        <div class="breadcrumb-custom">
            <a href="index.html">Beranda</a>
            /
            <a href="post.html">Layanan Instansi</a>
            /
            <?= $profil['singkatan']; ?>
        </div>

    </div>

</section>

<!-- KONTEN -->
<section class="section">

    <div class="container">

        <div class="row">

            <div class="col-lg-8">

                <div class="card mb-4">
                    <div class="card-body">

                        <h2 class="judul">
                            Tentang <?= $profil['nama']; ?>
                        </h2>

                        <p>
                            <?= $profil['deskripsi']; ?>
                        </p>

                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">

                        <h2 class="judul">
                            Visi
                        </h2>

                        <p>
                            <?= $profil['visi']; ?>
                        </p>

                    </div>
                </div>

                <div class="card">
                    <div class="card-body">

                        <h2 class="judul">
                            Tugas dan Fungsi
                        </h2>

                        <?php foreach($profil['tugas'] as $tugas): ?>

<div class="card mb-3">
    <div class="card-body">

        <h5 class="text-primary">
            <?= $tugas; ?>
        </h5>

        <strong>Persyaratan:</strong>

        <ul>
            <?php foreach(getPersyaratan($tugas) as $item): ?>
                <li><?= $item; ?></li>
            <?php endforeach; ?>
        </ul>

    </div>
</div>

<?php endforeach; ?>

                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="card">

                    <img src="<?= $profil['gambar']; ?>"
                         class="sidebar-img"
                         alt="<?= $profil['nama']; ?>">

                    <div class="card-body">

                        <h4>
                            <?= $profil['singkatan']; ?>
                        </h4>

                        <hr>

                        <p>
                            <strong>Nama Instansi</strong><br>
                            <?= $profil['nama']; ?>
                        </p>
<p>
    <strong>Situs Resmi</strong><br>
    <a href="<?= $profil['Situs_resmi']; ?>" target="_blank" style="color: blue;">
        <?= $profil['Situs_resmi']; ?>
    </a>
</p>


                        <p>
                            <strong>Alamat</strong><br>
                            <?= $profil['alamat']; ?>
                        </p>

                         <p>
                            <strong>No.Telp</strong><br>
                            <?= $profil['No.Telp']; ?>
                        </p>

                         <p>
                            <strong>Email</strong><br>
                            <?= $profil['email']; ?>
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<footer>
    © <?= date('Y'); ?> Kabupaten Sumedang
</footer>

<script src="js/jquery/jquery-2.2.4.min.js"></script>
<script src="js/bootstrap/popper.min.js"></script>
<script src="js/bootstrap/bootstrap.min.js"></script>

</body>
</html>