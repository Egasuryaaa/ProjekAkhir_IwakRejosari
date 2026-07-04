<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LegalController extends Controller
{
    /**
     * Mengembalikan Kebijakan Privasi (Privacy Policy) IwakMart.
     * Dapat diakses secara publik tanpa autentikasi.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPrivacyPolicyData()
    {
        return [
            'title' => 'Kebijakan Privasi IwakMart',
                'last_updated' => '2026-06-19',
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'content' => 'Selamat datang di IwakMart. Kepercayaan dan privasi Anda adalah prioritas utama kami. Kebijakan Privasi ini disusun secara transparan untuk menjelaskan bagaimana IwakMart ("Aplikasi", atau "Kami") mengumpulkan, memproses, mengungkapkan, dan melindungi data pribadi Anda saat Anda menggunakan ekosistem digital perikanan kami. Dengan menggunakan Aplikasi ini, Anda mengakui bahwa Anda telah membaca, memahami, dan menyetujui praktik pengelolaan data yang dirancang dengan standar keamanan industri terkini.',
                    ],
                    [
                        'heading' => '1. Informasi yang Kami Kumpulkan',
                        'content' => 'Kami mengumpulkan beberapa jenis informasi dari dan tentang pengguna Aplikasi kami untuk menyediakan layanan yang optimal.',
                        'items' => [
                            'Data Pribadi: Nama lengkap dan alamat email yang Anda berikan saat proses pendaftaran akun, serta nomor telepon dan alamat tempat tinggal atau usaha yang Anda lengkapi pada halaman profil akun.',
                            'Data Kamera dan Wajah (Face Verification): Aplikasi kami menggunakan kamera perangkat Anda dengan izin eksplisit untuk fitur verifikasi wajah (Liveness Detection / KYC). Fitur ini bertujuan memastikan keamanan akun dan mencegah penipuan identitas. Data biometrik wajah diproses sepenuhnya secara lokal di perangkat Anda menggunakan Google ML Kit. Data wajah TIDAK dikirim ke server kami, TIDAK disimpan di database mana pun, TIDAK dibagikan kepada pihak ketiga, dan TIDAK digunakan untuk tujuan apa pun selain verifikasi identitas saat itu juga (one-time verification). Setelah proses verifikasi selesai, data biometrik dihapus secara otomatis dari memori perangkat.',
                            'Data Lokasi (GPS): Kami meminta akses ke lokasi perangkat Anda untuk menampilkan peta tambak, menemukan pengepul terdekat, mengoptimalkan rute logistik, dan memberikan pengalaman layanan berbasis lokasi yang akurat.',
                            'Data Transaksi dan Keuangan: Informasi terkait riwayat pesanan, saldo dompet (Dompet Penjual, Dompet Petani & Dompet Pengepul), dan informasi rekening bank yang Anda masukkan untuk proses pencairan dana (withdrawal).',
                            'Data Komunikasi: Pesan yang Anda kirim melalui fitur Chat Realtime antar pengguna dan fitur Customer Service.',
                        ],
                    ],
                    [
                        'heading' => '2. Cara Kami Menggunakan Informasi',
                        'content' => 'Informasi yang kami kumpulkan digunakan untuk tujuan berikut:',
                        'items' => [
                            'Menyediakan, memelihara, dan meningkatkan kualitas layanan Aplikasi.',
                            'Memproses transaksi jual-beli, termasuk konfirmasi pesanan, pembayaran melalui Payment Gateway (DOKU), dan pengiriman barang.',
                            'Mencegah penipuan dan meningkatkan keamanan sistem melalui proses verifikasi wajah (KYC) saat pendaftaran.',
                            'Memfasilitasi layanan penjemputan dan pengiriman hasil perikanan menggunakan data lokasi GPS.',
                            'Mengirimkan notifikasi terkait aktivitas akun Anda, seperti pembaruan status pesanan, janji temu, dan promosi.',
                            'Merespons pertanyaan dan memberikan dukungan pelanggan melalui fitur Customer Service.',
                        ],
                    ],
                    [
                        'heading' => '3. Pembagian dan Pengungkapan Informasi',
                        'content' => 'Kami tidak menjual, menyewakan, atau memperdagangkan informasi pribadi Anda kepada pihak ketiga. Kami hanya dapat membagikan informasi Anda dalam kondisi berikut:',
                        'items' => [
                            'Dengan Mitra Terpercaya: Penyedia layanan pembayaran (Payment Gateway DOKU), mitra logistik, pengepul, dan petani tambak yang terlibat langsung dalam pemrosesan pesanan Anda.',
                            'Layanan Pihak Ketiga (Third-Party Services): Kami menggunakan infrastruktur pihak ketiga seperti Firebase (oleh Google) untuk mengelola fitur Chat Realtime, penyimpanan gambar pendukung, dan pengiriman Push Notification, serta Mapbox untuk penyediaan layanan Peta Interaktif (Maps). Layanan pihak ketiga ini memiliki kebijakan privasi mereka sendiri terkait pengelolaan data teknis (seperti IP Address dan Device Token).',
                            'Kewajiban Hukum: Apabila diwajibkan oleh peraturan perundang-undangan yang berlaku, perintah pengadilan, atau permintaan resmi dari lembaga pemerintah yang berwenang di wilayah Republik Indonesia.',
                            'Perlindungan Hak: Untuk melindungi hak, properti, atau keselamatan IwakMart, pengguna kami, atau pihak ketiga lainnya.',
                        ],
                    ],
                    [
                        'heading' => '4. Keamanan Data',
                        'content' => 'Kami menerapkan langkah-langkah keamanan teknis dan organisasi yang sesuai dengan standar industri untuk melindungi data pribadi Anda. Langkah-langkah ini meliputi enkripsi data saat transmisi (HTTPS/TLS), penggunaan token autentikasi (Laravel Sanctum), dan penyimpanan kata sandi menggunakan algoritma hashing yang aman (bcrypt). Meskipun demikian, tidak ada metode transmisi data melalui internet yang 100% aman, dan kami tidak dapat menjamin keamanan absolut.',
                    ],
                    [
                        'heading' => '5. Izin Akses Perangkat',
                        'content' => 'Saat menggunakan Aplikasi, Anda mungkin diminta untuk memberikan izin akses ke fungsi perangkat berikut:',
                        'items' => [
                            'Kamera: Untuk mengambil foto profil, foto produk, foto ulasan, dan melakukan verifikasi wajah (KYC).',
                            'Lokasi (GPS): Untuk layanan peta, pencarian tambak/pengepul terdekat, dan pemilihan alamat pengiriman.',
                            'Penyimpanan / Galeri: Untuk mengunggah foto pendukung dari galeri perangkat Anda.',
                            'Notifikasi (Push Notification): Untuk menerima pemberitahuan terkait pesanan, chat, dan aktivitas akun secara real-time melalui Firebase Cloud Messaging (FCM).',
                        ],
                    ],
                    [
                        'heading' => '6. Retensi dan Penyimpanan Data',
                        'content' => 'Data pribadi Anda disimpan selama akun pengguna Anda aktif dan selama diperlukan untuk menyediakan layanan. Setelah akun ditutup atau dihapus, data pribadi Anda akan dipertahankan maksimal 90 (sembilan puluh) hari kalender untuk keperluan audit dan kepatuhan hukum, kemudian akan dihapus secara permanen dari sistem kami sesuai dengan ketentuan peraturan perundang-undangan yang berlaku di Indonesia. Data transaksi keuangan dapat disimpan lebih lama sesuai kewajiban perpajakan dan pelaporan keuangan.',
                    ],
                    [
                        'heading' => '7. Hak-Hak Pengguna',
                        'content' => 'Sebagai pengguna IwakMart, Anda memiliki hak-hak berikut terkait data pribadi Anda:',
                        'items' => [
                            'Hak Akses: Anda berhak mengakses, melihat, dan memperoleh salinan data pribadi Anda yang kami simpan kapan saja melalui halaman Profil di dalam Aplikasi.',
                            'Hak Pembaruan: Anda berhak memperbarui atau memperbaiki data pribadi Anda yang tidak akurat atau tidak lengkap.',
                            'Hak Penghapusan: Anda berhak meminta penghapusan akun dan seluruh data pribadi yang terkait. Permintaan dapat diajukan melalui fitur Customer Service atau email iwakmart.official@gmail.com dan akan diproses dalam waktu maksimal 30 hari kerja.',
                            'Hak Penarikan Persetujuan: Anda berhak menarik persetujuan Anda atas pengumpulan dan penggunaan data tertentu (seperti lokasi atau notifikasi) kapan saja melalui pengaturan izin di sistem operasi perangkat Anda. Penarikan persetujuan tidak memengaruhi keabsahan pemrosesan data yang telah dilakukan sebelumnya.',
                            'Hak Pembatasan: Anda berhak meminta pembatasan pemrosesan data pribadi Anda dalam kondisi tertentu sesuai peraturan yang berlaku.',
                        ],
                    ],
                    [
                        'heading' => '8. Perubahan Kebijakan Privasi',
                        'content' => 'Kami berhak memperbarui Kebijakan Privasi ini dari waktu ke waktu. Setiap perubahan akan diberitahukan melalui notifikasi di dalam Aplikasi dan/atau melalui email terdaftar Anda. Penggunaan berkelanjutan atas Aplikasi setelah perubahan berlaku dianggap sebagai persetujuan Anda terhadap kebijakan yang telah diperbarui.',
                    ],
                    [
                        'heading' => '9. Hubungi Kami',
                        'content' => 'Jika Anda memiliki pertanyaan, keluhan, atau permintaan terkait Kebijakan Privasi ini atau pengelolaan data pribadi Anda, silakan hubungi kami melalui:',
                        'items' => [
                            'Email Resmi: iwakmart.official@gmail.com',
                            'Fitur Customer Service di dalam Aplikasi IwakMart (tersedia pada menu Profil).',
                        ],
                    ],
                ],
        ];
    }

    public function privacyPolicy()
    {
        return response()->json([
            'success' => true,
            'data' => $this->getPrivacyPolicyData(),
        ]);
    }

    /**
     * Mengembalikan Syarat & Ketentuan (Terms and Conditions) IwakMart.
     * Dapat diakses secara publik tanpa autentikasi.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTermsConditionsData()
    {
        return [
            'title' => 'Syarat & Ketentuan IwakMart',
                'last_updated' => '2026-06-19',
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'content' => 'Selamat datang di IwakMart, platform marketplace digital terdepan di sektor perikanan. Syarat dan Ketentuan ini ("Perjanjian") merupakan dokumen hukum yang mengatur hak, kewajiban, serta tata cara penggunaan Anda atas aplikasi seluler, situs web, dan seluruh layanan ekosistem yang disediakan oleh IwakMart ("Aplikasi" atau "Kami"). Dengan mengunduh, mengakses, mendaftar, atau bertransaksi di dalam platform kami, Anda menyatakan secara sadar bahwa Anda telah membaca, memahami, dan bersepakat untuk tunduk serta terikat secara hukum pada seluruh ketentuan dalam Perjanjian ini.',
                    ],
                    [
                        'heading' => '1. Definisi Peran Pengguna',
                        'content' => 'IwakMart adalah platform marketplace digital yang memfasilitasi transaksi, komunikasi, dan kemitraan di sektor perikanan. Aplikasi ini mendukung beberapa peran pengguna:',
                        'items' => [
                            'Pembeli (Konsumen): Pengguna yang mendaftar untuk mencari, membeli, dan memberikan ulasan terhadap produk hasil perikanan yang tersedia di platform.',
                            'Penjual (Seller): Pengguna yang telah mendaftarkan toko dan produknya untuk dijual melalui platform IwakMart. Penjual bertanggung jawab penuh atas kualitas, ketersediaan stok, dan keakuratan deskripsi produk yang dijual.',
                            'Petani Tambak (Farmer): Pengguna yang bermitra dengan platform untuk menawarkan hasil panen tambak. Petani Tambak dapat mengelola data tambak, menerima janji temu penjemputan, dan mencairkan saldo DP melalui fitur Dompet Petani.',
                            'Pengepul (Collector): Pihak logistik atau tengkulak yang berperan menjembatani rantai pasok dari petani tambak ke konsumen. Pengepul dapat mengelola usaha, menerima jadwal janji temu, dan melakukan penjemputan hasil perikanan.',
                        ],
                    ],
                    [
                        'heading' => '2. Pendaftaran dan Keamanan Akun',
                        'content' => 'Ketentuan terkait pembuatan dan keamanan akun pengguna:',
                        'items' => [
                            'Anda wajib memberikan informasi yang akurat, terkini, dan lengkap selama proses pendaftaran, termasuk nama asli, email valid, nomor telepon aktif, dan foto wajah (selfie) yang jelas untuk proses verifikasi identitas (KYC). Data biometrik wajah yang digunakan dalam proses KYC diproses sepenuhnya secara lokal di perangkat Anda menggunakan Google ML Kit, TIDAK dikirim ke server, TIDAK disimpan, TIDAK dibagikan, dan TIDAK digunakan untuk tujuan lain selain verifikasi identitas saat itu juga.',
                            'Setiap pengguna hanya diperbolehkan memiliki satu akun aktif. Pembuatan akun ganda (multi-account) untuk tujuan manipulasi sistem akan berakibat pada pemblokiran seluruh akun terkait.',
                            'Anda bertanggung jawab sepenuhnya menjaga kerahasiaan kata sandi dan membatasi akses ke perangkat Anda. Segala aktivitas yang terjadi di bawah akun Anda menjadi tanggung jawab Anda.',
                            'IwakMart berhak membekukan (suspend) atau memblokir (ban) akun Anda secara permanen apabila terdapat indikasi kecurangan, penipuan, penyalahgunaan fitur, atau pelanggaran Perjanjian ini.',
                        ],
                    ],
                    [
                        'heading' => '3. Upgrade Peran (Role Upgrade)',
                        'content' => 'Pengguna yang awalnya terdaftar sebagai Pembeli dapat mengajukan permohonan peningkatan peran menjadi Penjual, Petani Tambak, atau Pengepul melalui fitur Upgrade Role di dalam Aplikasi. Permohonan ini akan ditinjau oleh tim administrasi IwakMart dan keputusan persetujuan atau penolakan bersifat final. IwakMart berhak menolak permohonan tanpa kewajiban untuk memberikan alasan secara detail.',
                    ],
                    [
                        'heading' => '4. Aturan Transaksi dan Pembayaran',
                        'content' => 'Ketentuan terkait proses jual-beli di platform:',
                        'items' => [
                            'Segala bentuk pembayaran untuk transaksi di IwakMart hanya sah apabila dilakukan melalui saluran pembayaran (Payment Gateway) resmi yang telah ditunjuk oleh IwakMart, yaitu DOKU. Pembayaran melalui metode di luar sistem (transfer pribadi, COD di luar aplikasi) tidak dijamin dan berada di luar tanggung jawab kami.',
                            'Harga produk yang tertera di Aplikasi sudah termasuk harga dasar dari penjual. Biaya pengiriman menggunakan Cak Ed Delivery yang sudah disediakan template chat nya setelah status pembayaran menjadi dibayar.',
                            'Pesanan yang telah dibayar dan dikonfirmasi tidak dapat dibatalkan secara sepihak, kecuali terdapat kesepakatan antara pembeli dan penjual, atau terjadi kondisi force majeure.',
                            'Pengembalian dana (refund) hanya dapat diproses untuk kasus-kasus tertentu seperti produk tidak dikirim, produk tidak sesuai deskripsi secara signifikan, atau pembayaran ganda. Keputusan refund berada di tangan tim administrasi IwakMart.',
                        ],
                    ],
                    [
                        'heading' => '5. Dompet dan Pencairan Dana',
                        'content' => 'Ketentuan terkait fitur keuangan di dalam Aplikasi:',
                        'items' => [
                            'Saldo dompet (Dompet Penjual, Dompet Petani, dan Dompet Pengepul) hanya dapat ditarik (withdraw) ke rekening bank atau E-Wallet atas nama pengguna terdaftar yang valid.',
                            'Nominal minimum penarikan saldo adalah Rp 10.000 (sepuluh ribu Rupiah).',
                            'Setiap permintaan penarikan akan melalui proses verifikasi dan persetujuan (approval) oleh tim administrasi IwakMart. Proses ini membutuhkan waktu 1-2 hari kerja setelah pengajuan.',
                            'IwakMart berhak menahan (lock) sebagian saldo sebagai jaminan keamanan untuk transaksi yang masih dalam proses.',
                        ],
                    ],
                    [
                        'heading' => '6. Layanan Janji Temu (Appointments)',
                        'content' => 'Ketentuan terkait fitur Janji Temu untuk Pengepul dan Petani Tambak:',
                        'items' => [
                            'Janji Temu yang telah disepakati oleh kedua belah pihak (Pengepul dan Petani Tambak) bersifat mengikat secara operasional.',
                            'Pembatalan janji secara sepihak tanpa alasan yang sah dan tanpa pemberitahuan minimal 24 jam sebelumnya dapat memengaruhi rating/reputasi sistem dan status kemitraan pengguna.',
                            'IwakMart tidak bertanggung jawab atas perselisihan yang terjadi di lapangan selama proses penjemputan, namun menyediakan fitur Customer Service untuk mediasi.',
                        ],
                    ],
                    [
                        'heading' => '7. Konten Pengguna dan Etika',
                        'content' => 'Ketentuan terkait konten yang diunggah dan komunikasi antar pengguna:',
                        'items' => [
                            'Pengguna tidak diperkenankan mengunggah foto, deskripsi produk, ulasan, atau pesan chat yang mengandung unsur penipuan, SARA (Suku, Agama, Ras, dan Antargolongan), pornografi, kekerasan, atau materi yang melanggar hak kekayaan intelektual pihak ketiga.',
                            'Fitur Obrolan Realtime (Chat) dan Customer Service wajib digunakan secara sopan dan profesional. Penyalahgunaan fitur komunikasi untuk pelecehan, ancaman, spam, atau promosi di luar platform akan berakibat pada peringatan hingga pemblokiran akun permanen.',
                            'IwakMart berhak menghapus konten yang dianggap melanggar ketentuan ini tanpa pemberitahuan terlebih dahulu.',
                        ],
                    ],
                    [
                        'heading' => '8. Hak Kekayaan Intelektual',
                        'content' => 'Seluruh hak kekayaan intelektual atas Aplikasi IwakMart, termasuk namun tidak terbatas pada desain antarmuka, logo, kode sumber, dan konten editorial, merupakan milik eksklusif IwakMart dan dilindungi oleh hukum hak cipta Republik Indonesia. Pengguna dilarang keras menyalin, memodifikasi, mendistribusikan, atau merekayasa balik (reverse engineer) bagian mana pun dari Aplikasi tanpa izin tertulis dari kami.',
                    ],
                    [
                        'heading' => '9. Penafian Tanggung Jawab (Disclaimer)',
                        'content' => 'IwakMart bertindak sebagai platform perantara digital yang menghubungkan pembeli, penjual, petani tambak, dan pengepul. Kami berusaha sebaik mungkin untuk menjaga kualitas layanan, namun kami tidak memberikan jaminan secara mutlak atas: (a) ketersediaan barang secara pasti di setiap waktu (stock mismatch), (b) kondisi fisik dan kesegaran barang saat tiba di tujuan (yang menjadi tanggung jawab logistik/pengepul), (c) kecepatan dan stabilitas jaringan penyedia layanan internet pengguna, serta (d) keakuratan data GPS/lokasi yang bergantung pada perangkat keras dan sinyal satelit.',
                    ],
                    [
                        'heading' => '10. Retensi Data Pengguna',
                        'content' => 'Data pribadi pengguna disimpan selama akun aktif dan selama diperlukan untuk menyediakan layanan. Setelah akun ditutup atau dihapus, data pribadi akan dipertahankan maksimal 90 (sembilan puluh) hari kalender untuk keperluan audit dan kepatuhan hukum, kemudian dihapus secara permanen dari sistem kami. Data transaksi keuangan dapat disimpan lebih lama sesuai kewajiban perpajakan dan pelaporan keuangan yang berlaku di Indonesia.',
                    ],
                    [
                        'heading' => '11. Hak-Hak Pengguna',
                        'content' => 'Dalam menggunakan Aplikasi IwakMart, pengguna memiliki hak-hak berikut terkait data dan akun mereka:',
                        'items' => [
                            'Hak Akses: Pengguna berhak mengakses, melihat, dan memperoleh salinan data pribadi yang tersimpan dalam sistem melalui halaman Profil di dalam Aplikasi.',
                            'Hak Pembaruan: Pengguna berhak memperbarui atau memperbaiki data pribadi yang tidak akurat atau tidak lengkap.',
                            'Hak Penghapusan: Pengguna berhak meminta penghapusan akun dan seluruh data pribadi terkait melalui fitur Customer Service atau email iwakmart.official@gmail.com. Permintaan akan diproses dalam waktu maksimal 30 hari kerja.',
                            'Hak Penarikan Persetujuan: Pengguna berhak menarik persetujuan atas pengumpulan data tertentu (seperti lokasi atau notifikasi) kapan saja melalui pengaturan izin perangkat. Penarikan persetujuan tidak memengaruhi keabsahan pemrosesan data yang telah dilakukan sebelumnya.',
                            'Hak Pembatasan: Pengguna berhak meminta pembatasan pemrosesan data pribadi dalam kondisi tertentu sesuai peraturan yang berlaku.',
                        ],
                    ],
                    [
                        'heading' => '12. Hukum yang Berlaku',
                        'content' => 'Perjanjian ini diatur oleh dan ditafsirkan sesuai dengan hukum yang berlaku di wilayah Negara Kesatuan Republik Indonesia. Setiap perselisihan yang timbul dari atau terkait dengan Perjanjian ini akan diselesaikan secara musyawarah untuk mufakat. Apabila musyawarah tidak mencapai kesepakatan, para pihak sepakat untuk menyelesaikan sengketa melalui pengadilan yang berwenang di Indonesia.',
                    ],
                    [
                        'heading' => '13. Perubahan Syarat & Ketentuan',
                        'content' => 'Kami berhak mengubah, memodifikasi, atau memperbarui Syarat & Ketentuan ini sewaktu-waktu. Perubahan akan diberitahukan melalui notifikasi di dalam Aplikasi dan/atau email terdaftar Anda. Penggunaan berkelanjutan atas Aplikasi setelah perubahan tersebut berlaku akan dianggap sebagai penerimaan Anda terhadap Syarat & Ketentuan yang baru.',
                    ],
                    [
                        'heading' => '14. Hubungi Kami',
                        'content' => 'Jika Anda memiliki pertanyaan, saran, atau keluhan mengenai Syarat & Ketentuan ini, silakan hubungi kami melalui:',
                        'items' => [
                            'Email Resmi: iwakmart.official@gmail.com',
                            'Fitur Customer Service di dalam Aplikasi IwakMart (tersedia pada menu Profil).',
                        ],
                    ],
                ],
        ];
    }

    public function termsConditions()
    {
        return response()->json([
            'success' => true,
            'data' => $this->getTermsConditionsData(),
        ]);
    }
}
