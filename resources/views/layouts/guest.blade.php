<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun') · CollabSpace</title>
    
    {{-- Favicon with cache buster --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    {{-- Dark Mode & Theme Initialization Script to prevent flicker (Defaults to light mode) --}}
    <script>
        (function() {
            const lang = localStorage.getItem('collab_lang') || 'id';
            document.documentElement.lang = lang;
            const savedTheme = localStorage.getItem('collab_theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="guest-layout-bg antialiased">
    <div class="fixed right-4 top-4 z-[70] rounded-full bg-white/90 p-1 shadow-md dark:bg-slate-900/90" role="group" aria-label="Language">
        <div class="toggle-pill">
            <button type="button" id="guest-lang-id" class="toggle-pill-btn" onclick="setGuestLanguage('id')">ID</button>
            <button type="button" id="guest-lang-en" class="toggle-pill-btn" onclick="setGuestLanguage('en')">EN</button>
        </div>
    </div>
    <main class="relative flex min-h-screen items-center justify-center px-4 py-8 sm:py-12">
        <div class="relative w-full max-w-[960px]">
            <div class="guest-card grid overflow-hidden lg:grid-cols-[0.88fr_1.12fr]">
                {{-- Left Side: Vibrant Gen-Z visual branding panel --}}
                <aside class="guest-side relative hidden min-h-[600px] flex-col justify-between p-8 text-white lg:flex">
                    <div class="guest-side-pattern"></div>
                    <div class="relative">
                        <a href="{{ route('home') }}" class="inline-block bg-white/95 rounded-xl px-3 py-1.5 shadow-sm hover:bg-white transition">
                            <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-7 w-auto object-contain">
                        </a>
                    </div>
                    <div class="relative my-auto">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">
                            <x-ui-icon name="bolt" class="h-4 w-4" />
                            <span data-i18n="guest_platform">Platform Mahasiswa #1</span>
                        </div>
                        <h1 class="mt-4 text-3xl font-extrabold leading-tight">
                            <span data-i18n="guest_hero_title">Ruang kolaborasi buat ide-ide keren kampusmu.</span>
                        </h1>
                        <p class="mt-3 text-sm leading-relaxed text-white/90">
                            <span data-i18n="guest_hero_description">Hubungkan kegiatan organisasi mahasiswa dan mitra sponsor dalam satu workspace yang rapi & transparan.</span>
                        </p>
                        
                        <div class="mt-6 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-xs font-medium text-white/90">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400 text-slate-900 font-bold text-[10px]">✓</span>
                                <span data-i18n="guest_benefit_1">Alur pengajuan sponsorship serba jelas</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs font-medium text-white/90">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400 text-slate-900 font-bold text-[10px]">✓</span>
                                <span data-i18n="guest_benefit_2">Verifikasi akun resmi anti-ribet</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs font-medium text-white/90">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400 text-slate-900 font-bold text-[10px]">✓</span>
                                <span data-i18n="guest_benefit_3">Notifikasi real-time persetujuan mitra</span>
                            </div>
                        </div>
                    </div>
                    <div class="relative border-t border-white/15 pt-4 text-xs text-white/70 flex items-center justify-between">
                        <span>© {{ date('Y') }} CollabSpace</span>
                        <a href="{{ route('home') }}" class="hover:underline" data-i18n="guest_home">← Ke Halaman Utama</a>
                    </div>
                </aside>

                {{-- Right Side: Form Area --}}
                <section class="flex min-h-[560px] items-center px-6 py-8 sm:px-10 lg:px-12 bg-white dark:bg-[#131A2A]">
                    <div class="mx-auto w-full max-w-sm">
                        <div class="mb-6 lg:hidden">
                            <a href="{{ route('home') }}" class="inline-block">
                                <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-8 w-auto object-contain">
                            </a>
                        </div>
                        @if (session('status'))
                            <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700"><x-ui-icon name="check" class="h-6 w-6" /></span>
                                <span @if(session('status') === 'Anda telah keluar.') data-i18n="logout_success" @endif>{{ session('status') }}</span>
                            </div>
                        @endif
                        @yield('content')
                    </div>
                </section>
            </div>
        </div>
    </main>
    @stack('scripts')
    <script>
        const guestTranslations = {
            id: {
                guest_platform: 'Platform Mahasiswa #1', guest_hero_title: 'Ruang kolaborasi buat ide-ide keren kampusmu.',
                guest_hero_description: 'Hubungkan kegiatan organisasi mahasiswa dan mitra sponsor dalam satu workspace yang rapi & transparan.',
                guest_benefit_1: 'Alur pengajuan sponsorship serba jelas', guest_benefit_2: 'Verifikasi akun resmi anti-ribet',
                guest_benefit_3: 'Notifikasi real-time persetujuan mitra', guest_home: '← Ke Halaman Utama',
                logout_success: 'Anda telah keluar.', login_title: 'Selamat Datang', login_description: 'Masuk ke akun CollabSpace kamu untuk mengelola proposal & kemitraan kegiatan kampus.',
                email_registered: 'Email Terdaftar', password: 'Kata Sandi', forgot_password: 'Lupa sandi?', remember_me: 'Ingat saya di perangkat ini',
                login_submit: 'Masuk ke Workspace', terms_prefix: 'Dengan masuk, kamu menyetujui', terms_link: 'Syarat & Ketentuan (S&K)',
                privacy_suffix: 'serta Kebijakan Privasi CollabSpace.', no_account: 'Belum punya akun?', register_link: 'Daftar Ormawa Baru',
                demo_access: 'Akses Demo Cepat', register_title: 'Daftarkan Ormawa', register_description: 'Buat akun organisasi kamu. Setelah mendaftar, kami akan mengirimkan tautan verifikasi ke emailmu.',
                register_name: 'Nama Penanggung Jawab / Nama Ormawa', organization_email: 'Email Organisasi',
                email_verification_hint: 'Gunakan email aktif untuk verifikasi akun.', password_hint: 'Minimal 10 karakter, harus kombinasi huruf dan angka.',
                confirm_password: 'Konfirmasi Kata Sandi', repeat_password: 'Ulangi kata sandi', agree_prefix: 'Saya menyetujui',
                registration_submit: 'Buat Akun & Verifikasi Email', have_account: 'Sudah punya akun?', login_link: 'Masuk di sini',
                terms_title: 'Syarat & Ketentuan Layanan', register_terms_title: 'Syarat & Ketentuan Pendaftaran Ormawa',
                understood: 'Saya Mengerti', agree_and_continue: 'Saya Mengerti & Setuju',
                forgot_title: 'Lupa kata sandi?', forgot_description: 'Masukkan email akun untuk menerima tautan atur ulang kata sandi.', send_reset: 'Kirim Tautan Atur Ulang',
                reset_title: 'Atur ulang kata sandi', new_password: 'Kata Sandi Baru', password_confirmation: 'Konfirmasi Kata Sandi Baru',
                save_password: 'Simpan Kata Sandi Baru', verify_title: 'Verifikasi Email', verify_description: 'Kami telah mengirim tautan verifikasi ke email kamu.', resend_verification: 'Kirim ulang email',
                terms_security: '1. Keamanan & Akun', terms_usage: '2. Penggunaan Platform', terms_integrity: '3. Verifikasi & Integritas Data', terms_privacy: '4. Kerahasiaan Kontak',
                terms_security_body: 'Setiap pengguna wajib menjaga kerahasiaan kata sandi akun dan bertanggung jawab atas setiap aktivitas yang dilakukan melalui akun tersebut.',
                terms_usage_body: 'Layanan CollabSpace diperuntukkan khusus pengelolaan kerja sama sponsorship organisasi mahasiswa yang terdaftar dan mitra legal.',
                terms_integrity_body: 'Informasi proposal dan laporan pendanaan yang diunggah harus akurat, valid, dan dapat dipertanggungjawabkan kepada pihak kampus serta sponsor.',
                terms_privacy_body: 'Data kontak mitra sponsorship tidak diperkenankan disalahgunakan di luar konteks kerja sama kegiatan yang diajukan.',
                reset_description: 'Pilih kata sandi yang kuat dan unik.', verify_prefix: 'Kami udah kirim tautan verifikasi ke',
                verify_suffix: '. Klik tautan itu untuk lanjut ya!', logout: 'Keluar dari akun',
                reg_terms_1: '1. Keabsahan Akun Ormawa', reg_terms_1_body: 'Pendaftar menyatakan bahwa akun ini mewakili organisasi kemahasiswaan yang aktif dan memiliki mandat resmi untuk mengajukan kerja sama sponsorship.',
                reg_terms_2: '2. Verifikasi Email Wajib', reg_terms_2_body: 'Akun baru wajib mengonfirmasi tautan verifikasi yang dikirimkan ke alamat email sebelum dapat mengakses fitur dashboard dan mengajukan proposal.',
                reg_terms_3: '3. Transparansi Pendanaan', reg_terms_3_body: 'Ormawa bersedia memberikan laporan kegiatan dan pertanggungjawaban dana yang transparan kepada pihak sponsor yang telah menyetujui kemitraan.',
                reg_terms_4: '4. Pembatalan Kemitraan', reg_terms_4_body: 'Jika terjadi perubahan jadwal atau pembatalan acara, ormawa berkewajiban segera memberitahukan mitra sponsor melalui platform ini.'
            },
            en: {
                guest_platform: 'Student Collaboration Platform', guest_hero_title: 'A collaboration space for your campus ideas.',
                guest_hero_description: 'Bring student organizations and sponsors together in one clear, transparent workspace.',
                guest_benefit_1: 'Clear sponsorship proposal workflow', guest_benefit_2: 'Straightforward organization verification',
                guest_benefit_3: 'Real-time partnership updates', guest_home: '← Home', logout_success: 'You have been signed out.',
                login_title: 'Welcome back', login_description: 'Sign in to manage your campus proposals and partnerships.', email_registered: 'Registered email',
                password: 'Password', forgot_password: 'Forgot password?', remember_me: 'Remember me on this device', login_submit: 'Sign in to workspace',
                terms_prefix: 'By signing in, you agree to the', terms_link: 'Terms of Service', privacy_suffix: 'and CollabSpace Privacy Policy.',
                no_account: 'New to CollabSpace?', register_link: 'Register an organization', demo_access: 'Quick demo access',
                register_title: 'Register your organization', register_description: 'Create an organization account. We will email you a verification link.',
                register_name: 'Contact person / organization name', organization_email: 'Organization email',
                email_verification_hint: 'Use an active email address for verification.', password_hint: 'At least 10 characters, including letters and numbers.',
                confirm_password: 'Confirm password', repeat_password: 'Repeat password', agree_prefix: 'I agree to the',
                registration_submit: 'Create account and verify email', have_account: 'Already have an account?', login_link: 'Sign in',
                terms_title: 'Terms of Service', register_terms_title: 'Organization registration terms',
                understood: 'Understood', agree_and_continue: 'I Understand and Agree',
                forgot_title: 'Forgot your password?', forgot_description: 'Enter your account email to receive a password reset link.', send_reset: 'Send reset link',
                reset_title: 'Reset your password', new_password: 'New password', password_confirmation: 'Confirm new password',
                save_password: 'Save new password', verify_title: 'Verify your email', verify_description: 'We sent a verification link to your email address.', resend_verification: 'Resend verification email',
                terms_security: '1. Account security', terms_usage: '2. Platform use', terms_integrity: '3. Verification and data integrity', terms_privacy: '4. Contact confidentiality',
                terms_security_body: 'Users must keep their account password confidential and are responsible for activity performed through their account.',
                terms_usage_body: 'CollabSpace is for managing sponsorship partnerships between registered student organizations and legitimate sponsors.',
                terms_integrity_body: 'Proposal and funding report information must be accurate and accountable to the campus and sponsor.',
                terms_privacy_body: 'Sponsor contact details must only be used for the proposed collaboration.',
                reset_description: 'Choose a strong, unique password.', verify_prefix: 'We sent a verification link to',
                verify_suffix: '. Open the link to continue.', logout: 'Sign out',
                reg_terms_1: '1. Organization account eligibility', reg_terms_1_body: 'The applicant confirms this account represents an active student organization authorized to request sponsorship.',
                reg_terms_2: '2. Email verification required', reg_terms_2_body: 'New accounts must verify their email before accessing the dashboard and submitting proposals.',
                reg_terms_3: '3. Funding transparency', reg_terms_3_body: 'The organization agrees to provide transparent activity and funding reports to sponsors who approve a partnership.',
                reg_terms_4: '4. Partnership cancellation', reg_terms_4_body: 'The organization must promptly notify its sponsor through this platform if an event schedule changes or is cancelled.'
            }
        };
        function setGuestLanguage(lang) {
            const selected = guestTranslations[lang] ? lang : 'id';
            localStorage.setItem('collab_lang', selected);
            document.documentElement.lang = selected;
            document.querySelectorAll('[data-i18n]').forEach((node) => {
                const translation = guestTranslations[selected][node.dataset.i18n];
                if (translation) node.textContent = translation;
            });
            document.querySelectorAll('[data-i18n-placeholder]').forEach((node) => {
                const translation = guestTranslations[selected][node.dataset.i18nPlaceholder];
                if (translation) node.placeholder = translation;
            });
            document.getElementById('guest-lang-id')?.classList.toggle('active', selected === 'id');
            document.getElementById('guest-lang-en')?.classList.toggle('active', selected === 'en');
        }
        setGuestLanguage(localStorage.getItem('collab_lang') || 'id');
    </script>
</body>

</html>
