<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TukarJam - Bank Waktu Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F7F7F0] text-[#34483D]">

    <nav class="flex items-center justify-between px-8 py-6 md:px-16">
        <a href="{{ route('home') }}" class="text-2xl font-bold tracking-wide">
            Tukar<span class="text-[#78947B]">Jam.</span>
        </a>

        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}"
               class="rounded-xl border border-[#78947B] px-5 py-2 text-sm font-semibold text-[#526F58] hover:bg-[#E8EEE5]">
                Masuk
            </a>

            <a href="{{ route('register') }}"
               class="rounded-xl bg-[#78947B] px-5 py-2 text-sm font-semibold text-white hover:bg-[#647F68]">
                Daftar
            </a>
        </div>
    </nav>

    <main class="mx-auto flex max-w-6xl flex-col items-center gap-12 px-8 py-16 md:flex-row md:px-16 md:py-24">

        <section class="flex-1">
            <p class="mb-5 inline-block rounded-full bg-[#E5ECE2] px-4 py-2 text-sm font-semibold text-[#66816A]">
                BANK WAKTU KAMPUS
            </p>

            <h1 class="text-4xl font-bold leading-tight md:text-6xl">
                Waktu dan keahlianmu,
                <span class="text-[#78947B]">bernilai untuk sesama.</span>
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-relaxed text-[#68766B]">
                TukarJam adalah platform pertukaran waktu dan keterampilan
                antar mahasiswa. Bantu teman belajar, bagikan kemampuan,
                dan dapatkan bantuan dari mahasiswa lainnya.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="{{ route('register') }}"
                   class="rounded-xl bg-[#78947B] px-7 py-3 font-semibold text-white shadow-sm hover:bg-[#647F68]">
                    Mulai Bergabung
                </a>

                <a href="{{ route('login') }}"
                   class="rounded-xl border border-[#78947B] px-7 py-3 font-semibold text-[#526F58] hover:bg-[#E8EEE5]">
                    Masuk ke Akun
                </a>
            </div>
        </section>

        <section class="flex-1">
            <div class="rounded-3xl bg-[#E5ECE2] p-8 shadow-sm md:p-12">
                <div class="rounded-2xl bg-white p-8 shadow-sm">
                    <div class="mb-6 flex items-center justify-between">
                        <span class="text-sm font-semibold text-[#78947B]">TukarJam</span>
                        <span class="rounded-full bg-[#E5ECE2] px-3 py-1 text-xs font-semibold text-[#66816A]">
                            Saling membantu
                        </span>
                    </div>

                    <h2 class="text-2xl font-bold">Setiap jam punya nilai.</h2>
                    <p class="mt-3 leading-relaxed text-[#68766B]">
                        Gunakan waktu dan kemampuanmu untuk membantu
                        mahasiswa lain, lalu dapatkan bantuan saat kamu membutuhkannya.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="flex items-center gap-4 rounded-xl bg-[#F7F7F0] p-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#DCE7D9] text-xl">
                                📚
                            </div>
                            <div>
                                <p class="font-semibold">Berbagi Pengetahuan</p>
                                <p class="text-sm text-[#68766B]">Bantu teman memahami materi.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-xl bg-[#F7F7F0] p-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#DCE7D9] text-xl">
                                🤝
                            </div>
                            <div>
                                <p class="font-semibold">Tukar Keterampilan</p>
                                <p class="text-sm text-[#68766B]">Saling berbagi kemampuan.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-xl bg-[#F7F7F0] p-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#DCE7D9] text-xl">
                                ⏳
                            </div>
                            <div>
                                <p class="font-semibold">Hargai Waktu</p>
                                <p class="text-sm text-[#68766B]">Setiap bantuan punya nilai waktu.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
        <section class="bg-white px-8 py-20 md:px-16">
        <div class="mx-auto max-w-6xl">
            <div class="mb-12 text-center">
                <p class="font-semibold text-[#78947B]">CARA KERJA</p>
                <h2 class="mt-3 text-3xl font-bold">Mulai Bertukar Waktu</h2>
                <p class="mt-4 text-[#68766B]">
                    Tiga langkah sederhana untuk saling membantu sesama mahasiswa.
                </p>
            </div>

            <div class="grid gap-8 md:grid-cols-3">
                <div class="rounded-2xl bg-[#F7F7F0] p-8 text-center">
                    <div class="text-4xl">👤</div>
                    <h3 class="mt-5 text-xl font-bold">1. Buat Akun</h3>
                    <p class="mt-3 text-[#68766B]">
                        Daftarkan dirimu dan lengkapi profil sebagai anggota TukarJam.
                    </p>
                </div>

                <div class="rounded-2xl bg-[#F7F7F0] p-8 text-center">
                    <div class="text-4xl">🤝</div>
                    <h3 class="mt-5 text-xl font-bold">2. Bertukar Skill</h3>
                    <p class="mt-3 text-[#68766B]">
                        Tawarkan kemampuanmu atau cari bantuan dari mahasiswa lain.
                    </p>
                </div>

                <div class="rounded-2xl bg-[#F7F7F0] p-8 text-center">
                    <div class="text-4xl">⏳</div>
                    <h3 class="mt-5 text-xl font-bold">3. Dapatkan Jam</h3>
                    <p class="mt-3 text-[#68766B]">
                        Waktu yang kamu berikan menjadi saldo jam untuk digunakan saat membutuhkan bantuan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <footer class="px-8 py-6 text-center text-sm text-[#879187]">
        © {{ date('Y') }} TukarJam. Bank Waktu Kampus.
    </footer>

</body>
</html>
