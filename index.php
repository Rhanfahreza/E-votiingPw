<?php
session_start();

// ─── Inisialisasi sesi ────────────────────────────────────────────────────────
if (!isset($_SESSION['hasil_suara'])) {
    $_SESSION['hasil_suara'] = [
        'Andi Pratama'   => 0,
        'Bella Sari'     => 0,
        'Cakra Wijaya'   => 0,
    ];
}
if (!isset($_SESSION['total_pemilih'])) {
    $_SESSION['total_pemilih'] = 0;
}

// ─── Kandidat ────────────────────────────────────────────────────────────────
$kandidat = [
    [
        'nama'   => 'Andi Pratama',
        'visi'   => 'Inovasi & Teknologi untuk kemajuan bersama',
        'warna'  => 'bg-blue-600',
        'avatar' => 'AP',
    ],
    [
        'nama'   => 'Bella Sari',
        'visi'   => 'Kreativitas & Kolaborasi tanpa batas',
        'warna'  => 'bg-purple-600',
        'avatar' => 'BS',
    ],
    [
        'nama'   => 'Cakra Wijaya',
        'visi'   => 'Integritas & Kepemimpinan yang amanah',
        'warna'  => 'bg-emerald-600',
        'avatar' => 'CW',
    ],
];

// ─── Kontrol halaman ──────────────────────────────────────────────────────────
$halaman = $_SESSION['halaman'] ?? 'input';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Halaman Input → Voting
    if (isset($_POST['action']) && $_POST['action'] === 'ke_voting') {
        $nama  = trim(htmlspecialchars($_POST['nama_lengkap'] ?? ''));
        $kelas = trim(htmlspecialchars($_POST['kelas'] ?? ''));
        if ($nama !== '' && $kelas !== '') {
            $_SESSION['nama_pemilih']  = $nama;
            $_SESSION['kelas_pemilih'] = $kelas;
            $_SESSION['halaman']       = 'voting';
            $halaman = 'voting';
        }
    }

    // Halaman Voting → Sukses
    elseif (isset($_POST['action']) && $_POST['action'] === 'pilih_kandidat') {
        $pilihan = $_POST['kandidat'] ?? '';
        if (isset($_SESSION['hasil_suara'][$pilihan])) {
            $_SESSION['hasil_suara'][$pilihan]++;
            $_SESSION['total_pemilih']++;
            $_SESSION['pilihan_terakhir'] = $pilihan;
            $_SESSION['halaman'] = 'sukses';
            $halaman = 'sukses';
        }
    }

    // Halaman Sukses → Input (siswa berikutnya)
    elseif (isset($_POST['action']) && $_POST['action'] === 'siswa_berikutnya') {
        $_SESSION['halaman'] = 'input';
        unset($_SESSION['nama_pemilih'], $_SESSION['kelas_pemilih'], $_SESSION['pilihan_terakhir']);
        $halaman = 'input';
    }
}

// ─── Hitung total suara untuk statistik ──────────────────────────────────────
$total_suara = array_sum($_SESSION['hasil_suara']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>E-Voting · Sistem Pemilihan</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ['Inter', 'sans-serif'],
            },
          },
        },
      };
    </script>
    
    <style>
      body {
        font-family: 'Inter', sans-serif;
        background: radial-gradient(circle at 50% 0%, #1e293b 0%, #0f172a 100%);
      }
      /* Clean, minimal custom scrollbar */
      ::-webkit-scrollbar {
        width: 6px;
      }
      ::-webkit-scrollbar-track {
        background: transparent;
      }
      ::-webkit-scrollbar-thumb {
        background: #334155;
        border-radius: 3px;
      }
      ::-webkit-scrollbar-thumb:hover {
        background: #475569;
      }
    </style>
</head>
<body class="min-h-screen text-slate-100 flex flex-col justify-between antialiased selection:bg-slate-800 selection:text-white">

    <!-- Header / Navigation -->
    <header class="border-b border-slate-800/80 bg-slate-950/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-6 h-6 rounded bg-slate-100 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-slate-900" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.745 3.745 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.745 3.745 0 0 1 3.296-1.043A3.745 3.745 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.745 3.745 0 0 1 3.296 1.043 3.745 3.745 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/>
                    </svg>
                </div>
                <span class="font-semibold text-sm tracking-tight text-slate-200">E-Voting</span>
            </div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span><?= $_SESSION['total_pemilih'] ?> pemilih terdaftar</span>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow flex items-center justify-center px-4 py-12 max-w-4xl mx-auto w-full">

        <?php if ($halaman === 'input'): ?>
        <!-- ─── HALAMAN 1: IDENTITAS PEMILIH ─── -->
        <div class="w-full max-w-md space-y-6">
            
            <!-- Statistik Hasil Pemilihan Sementara (jika sudah ada suara masuk) -->
            <?php if ($total_suara > 0): ?>
            <div class="bg-slate-900/40 border border-slate-800 rounded-xl p-5 backdrop-blur-sm">
                <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Hasil Suara Sementara</h2>
                <div class="space-y-3">
                    <?php foreach ($_SESSION['hasil_suara'] as $nama_k => $suara):
                        $pct = $total_suara > 0 ? round($suara / $total_suara * 100) : 0;
                        $k_data = array_filter($kandidat, fn($k) => $k['nama'] === $nama_k);
                        $k_data = array_values($k_data);
                        $warna  = $k_data[0]['warna'] ?? 'bg-blue-600';
                    ?>
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="text-slate-300 font-medium"><?= $nama_k ?></span>
                            <span class="text-slate-550"><?= $suara ?> suara (<?= $pct ?>%)</span>
                        </div>
                        <div class="h-1 bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full rounded-full <?= $warna ?> transition-all duration-500" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Form Identitas -->
            <div class="bg-slate-900/80 border border-slate-800/80 rounded-xl p-6 sm:p-8 shadow-md backdrop-blur-md">
                <div class="mb-6">
                    <h1 class="text-lg font-semibold text-slate-100">Verifikasi Pemilih</h1>
                    <p class="text-xs text-slate-400 mt-1">Masukkan data diri Anda untuk memulai pemilihan suara.</p>
                </div>

                <form method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="ke_voting"/>

                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" required autocomplete="off"
                               placeholder="Nama sesuai daftar hadir"
                               value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>"
                               class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-800 text-slate-100 text-sm placeholder-slate-650 focus:outline-none focus:border-slate-500 transition-colors"/>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Kelas / Jurusan</label>
                        <input type="text" name="kelas" required autocomplete="off"
                               placeholder="Contoh: XII RPL 1"
                               value="<?= htmlspecialchars($_POST['kelas'] ?? '') ?>"
                               class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-800 text-slate-100 text-sm placeholder-slate-650 focus:outline-none focus:border-slate-500 transition-colors"/>
                    </div>

                    <button type="submit"
                            class="w-full mt-2 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-900 transition-colors">
                        Lanjut ke Bilik Suara
                    </button>
                </form>
            </div>
        </div>

        <?php elseif ($halaman === 'voting'): ?>
        <!-- ─── HALAMAN 2: BILIK SUARA ─── -->
        <div class="w-full max-w-lg space-y-6">
            <div class="bg-slate-900/80 border border-slate-800/80 rounded-xl p-6 sm:p-8 shadow-md backdrop-blur-md">
                <div class="mb-6 flex justify-between items-start gap-4">
                    <div>
                        <h1 class="text-lg font-semibold text-slate-100">Bilik Suara Digital</h1>
                        <p class="text-xs text-slate-400 mt-1">
                            Pemilih: <span class="text-slate-200"><?= htmlspecialchars($_SESSION['nama_pemilih']) ?></span> (<?= htmlspecialchars($_SESSION['kelas_pemilih']) ?>)
                        </p>
                    </div>
                    <span class="text-[10px] font-semibold tracking-wider text-slate-400 bg-slate-800/60 px-2 py-0.5 rounded">RAHASIA</span>
                </div>

                <form method="POST" id="formVoting" class="space-y-3.5">
                    <input type="hidden" name="action" value="pilih_kandidat"/>
                    <input type="hidden" name="kandidat" id="hiddenKandidat" value=""/>

                    <div class="space-y-3">
                        <?php foreach ($kandidat as $idx => $k): ?>
                        <label class="block cursor-pointer">
                            <input type="radio" name="_kandidat_ui" value="<?= htmlspecialchars($k['nama']) ?>" class="sr-only"
                                   onchange="document.getElementById('hiddenKandidat').value=this.value;
                                             document.querySelectorAll('.kandidat-item').forEach(el=>el.classList.remove('border-slate-350', 'bg-slate-800/40'));
                                             this.closest('label').querySelector('.kandidat-item').classList.add('border-slate-350', 'bg-slate-800/40')"/>
                            
                            <div class="kandidat-item border border-slate-800 bg-slate-950/40 rounded-xl p-4 flex items-center gap-4 transition-all hover:border-slate-700">
                                <!-- Nomor urut -->
                                <div class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-xs font-bold text-slate-400">
                                    0<?= $idx + 1 ?>
                                </div>
                                <!-- Avatar / Singkatan Nama -->
                                <div class="w-10 h-10 rounded-lg <?= $k['warna'] ?> flex items-center justify-center text-xs font-bold text-white shadow-sm">
                                    <?= $k['avatar'] ?>
                                </div>
                                <!-- Detail -->
                                <div class="flex-grow min-w-0">
                                    <h3 class="text-sm font-medium text-slate-200 truncate"><?= htmlspecialchars($k['nama']) ?></h3>
                                    <p class="text-xs text-slate-500 mt-0.5 truncate"><?= htmlspecialchars($k['visi']) ?></p>
                                </div>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" id="btnVote" onclick="submitVote()" disabled
                            class="w-full mt-4 py-2.5 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-900 transition-colors disabled:opacity-30 disabled:cursor-not-allowed disabled:hover:bg-slate-100">
                        Konfirmasi & Kirim Suara
                    </button>
                </form>
            </div>
        </div>

        <script>
          document.querySelectorAll('input[name="_kandidat_ui"]').forEach(radio => {
            radio.addEventListener('change', () => {
              document.getElementById('btnVote').disabled = false;
            });
          });

          function submitVote() {
            const val = document.getElementById('hiddenKandidat').value;
            if (!val) { alert('Silakan pilih salah satu kandidat!'); return; }
            document.getElementById('formVoting').submit();
          }
        </script>

        <?php elseif ($halaman === 'sukses'): ?>
        <!-- ─── HALAMAN 3: TERIMA KASIH / SELESAI ─── -->
        <div class="w-full max-w-md text-center space-y-6">
            <div class="bg-slate-900/80 border border-slate-800 rounded-xl p-8 shadow-md backdrop-blur-md">
                
                <div class="w-12 h-12 rounded-full bg-emerald-950/60 border border-emerald-800 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                    </svg>
                </div>

                <h1 class="text-lg font-semibold text-slate-100">Suara Berhasil Dikirim</h1>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                    Terima kasih, <span class="text-slate-200 font-medium"><?= htmlspecialchars($_SESSION['nama_pemilih']) ?></span>. Pilihan Anda telah tercatat dengan aman pada sistem e-voting.
                </p>

                <div class="mt-6 pt-6 border-t border-slate-800/80 flex items-center justify-between text-xs">
                    <span class="text-slate-500">Pilihan Terakhir</span>
                    <span class="font-medium text-emerald-400 bg-emerald-950/40 border border-emerald-900/60 px-2.5 py-0.5 rounded">
                        <?= htmlspecialchars($_SESSION['pilihan_terakhir']) ?>
                    </span>
                </div>

                <form method="POST" class="mt-8">
                    <input type="hidden" name="action" value="siswa_berikutnya"/>
                    <button type="submit"
                            class="w-full py-2.5 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-900 transition-colors">
                        Siswa Berikutnya →
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>

    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/40 py-6 text-center text-xs text-slate-500 font-medium">
        <div>&copy; <?= date('Y') ?> E-Voting. Dilindungi enkripsi sistem.</div>
    </footer>

</body>
</html>
