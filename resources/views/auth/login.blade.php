<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIKMP Koperasi Desa Jajar</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-white font-sans antialiased flex flex-col md:flex-row">

{{-- Left Side: Branding (Hidden on mobile) --}}
    <div class="hidden md:flex md:w-1/2 flex-col items-center justify-center p-12 text-center text-white relative" style="background-color: #1A2875;">
        <div class="space-y-6 flex flex-col items-center select-none">
            <img src="{{ asset('assets/images/sikmp_white.png') }}" class="h-56 w-56 object-contain mb-4 filter drop-shadow-xl" alt="Kop Des Kel Logo">
            <div class="space-y-2">
                <h2 class="text-xl font-bold tracking-[0.2em] text-white/90">KOPERASI</h2>
                <h1 class="text-4xl font-black tracking-wide">
                    <span class="text-red-500">MERAH</span> <span class="text-white">PUTIH</span>
                </h1>
                <h3 class="text-xl font-extrabold tracking-[0.25em] text-white/90">DESA JAJAR</h3>
            </div>
        </div>
    </div>

    {{-- Right Side: Login Form --}}
    <div class="flex-1 flex items-center justify-center p-8 sm:p-12 lg:p-20 bg-white">
        <div x-data="{
                showForgotModal: false,
                forgotStatus: '',
                forgotMessage: '',
                isLoading: false,
                showPw: false,
                username: '',
                openForgotModal() {
                    const input = document.getElementById('username');
                    this.username = input ? input.value.trim() : '';
                    if (!this.username) {
                        this.forgotStatus = 'error';
                        this.forgotMessage = 'Silakan isi username terlebih dahulu sebelum mengajukan reset password.';
                        return;
                    }
                    this.forgotStatus = '';
                    this.forgotMessage = '';
                    this.showForgotModal = true;
                },
                async submitForgot() {
                    const username = this.username ? this.username.trim() : '';
                    if (!username) {
                        this.forgotStatus = 'error';
                        this.forgotMessage = 'Username tidak boleh kosong.';
                        this.showForgotModal = false;
                        return;
                    }
                    this.isLoading = true;
                    try {
                        const token = document.querySelector('input[name=_token]').value;
                        const response = await fetch('{{ route('login.forgot-password') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ username }),
                        });
                        const payload = await response.json();
                        if (response.ok) {
                            this.forgotStatus = 'success';
                            this.forgotMessage = payload.message || 'Permintaan reset password berhasil dikirimkan. Admin dapat mengelolanya di halaman pengguna.';
                            this.showForgotModal = false;
                        } else {
                            this.forgotStatus = 'error';
                            this.forgotMessage = payload.message || 'Username tidak ditemukan atau tidak aktif.';
                        }
                    } catch (
                        error
                    ) {
                        this.forgotStatus = 'error';
                        this.forgotMessage = 'Terjadi masalah saat mengirim permintaan. Silakan coba lagi.';
                    } finally {
                        this.isLoading = false;
                    }
                },
                closeForgot() {
                    this.showForgotModal = false;
                },
            }" class="w-full max-w-md space-y-6">
            <div>
                <div class="flex items-center gap-3 mb-6 select-none md:hidden">
                    <img src="{{ asset('assets/images/sikmp_red.png') }}" class="h-12 w-12 object-contain" alt="Logo">
                    <div>
                        <h2 class="text-xs font-bold tracking-[0.2em] text-[#1A365D]">KOPERASI</h2>
                        <h1 class="text-base font-black tracking-wide text-red-600">MERAH PUTIH</h1>
                    </div>
                </div>
                <h2 class="text-3xl font-extrabold text-[#1A365D] tracking-tight">Silahkan Login</h2>
                <p class="mt-2 text-sm text-gray-500">Sistem Informasi Koperasi Merah Putih Desa Jajar</p>
            </div>

            @if(session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 p-4 flex items-center gap-3">
                    <svg class="h-5 w-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-3">
                    <svg class="h-5 w-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <div x-show="forgotStatus" x-cloak x-transition class="rounded-xl border p-4 flex items-center justify-between gap-3"
                 :class="forgotStatus === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-red-50 border-red-200 text-red-700'">
                <div class="flex items-center gap-3">
                    <svg x-show="forgotStatus === 'success'" class="h-5 w-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
                    </svg>
                    <svg x-show="forgotStatus !== 'success'" class="h-5 w-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-medium" x-text="forgotMessage"></p>
                </div>
                <button type="button" class="text-sm font-semibold underline" @click="forgotStatus = ''">Tutup</button>
            </div>
            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf

                {{-- Username Field --}}
                <div class="space-y-1">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            {{-- Profile avatar icon --}}
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
                               class="block w-full rounded-lg border border-gray-300 bg-white py-3 pl-11 pr-4 text-sm text-gray-900 placeholder-gray-400 focus:border-[#1A365D] focus:ring-1 focus:ring-[#1A365D] focus:outline-none"
                               placeholder="Username">
                    </div>
                </div>

                {{-- Password Field --}}
                <div class="space-y-1">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            {{-- Lock icon --}}
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input :type="showPw ? 'text' : 'password'" id="password" name="password" required
                               class="block w-full rounded-lg border border-gray-300 bg-white py-3 pl-11 pr-10 text-sm text-gray-900 placeholder-gray-400 focus:border-[#1A365D] focus:ring-1 focus:ring-[#1A365D] focus:outline-none"
                               placeholder="Password">
                        <button type="button" @click="showPw = !showPw" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            {{-- Eye icon --}}
                            <svg x-show="!showPw" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPw" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @if(session('show_forgot_password'))
                        <div class="text-right">
                    <a href="#" id="forgot-password-link" class="text-sm font-medium text-[#1A365D] hover:text-[#152c4c] transition cursor-pointer">Lupa password?</a>
                </div>
                    @endif
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full rounded-lg bg-[#1A365D] hover:bg-[#152c4c] py-3 text-sm font-semibold text-white tracking-wider transition focus:outline-none focus:ring-2 focus:ring-[#1A365D] focus:ring-offset-2 active:scale-[0.99]">
                        LOGIN
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="forgot-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40">
        <div class="w-full max-w-lg rounded-3xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-lg font-semibold text-slate-900">Reset Password</h3>
                <p class="mt-1 text-sm text-slate-500">Kirim permintaan reset password ke admin untuk username <span id="forgot-username-preview" class="font-semibold text-slate-900"></span>?</p>
            </div>
            <div class="px-6 py-5">
                <div class="rounded-2xl bg-slate-50 px-4 py-4 text-sm text-slate-700">
                    <p>Jika username terdaftar, admin akan segera melihat permintaan Anda di halaman Kelola Pengguna dan dapat melakukan reset password.</p>
                </div>
                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button type="button" id="forgot-cancel" class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</button>
                    <button type="button" id="forgot-confirm"
                            class="inline-flex justify-center rounded-xl bg-[#1A365D] px-4 py-2 text-sm font-semibold text-white hover:bg-[#152c4c] transition">
                        Ya, Kirim
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="forgot-toast" class="hidden fixed bottom-6 right-6 z-50 max-w-sm rounded-2xl border p-4 shadow-xl transition-all">
        <p id="forgot-toast-text" class="text-sm font-medium"></p>
    </div>

    @vite(['resources/js/app.js'])
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const trigger = document.getElementById('forgot-password-link');
            const modal = document.getElementById('forgot-modal');
            const cancel = document.getElementById('forgot-cancel');
            const confirm = document.getElementById('forgot-confirm');
            const toast = document.getElementById('forgot-toast');
            const toastText = document.getElementById('forgot-toast-text');
            const usernameInput = document.getElementById('username');
            const usernamePreview = document.getElementById('forgot-username-preview');
            const csrfTokenInput = document.querySelector('input[name="_token"]');

            function showToast(message, type = 'success') {
                toast.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-700', 'bg-red-50', 'border-red-200', 'text-red-700');
                toastText.textContent = message;
                if (type === 'success') {
                    toast.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-700');
                } else {
                    toast.classList.add('bg-red-50', 'border-red-200', 'text-red-700');
                }
                setTimeout(() => {
                    toast.classList.add('hidden');
                }, 4000);
            }

            function openModal() {
                const username = usernameInput?.value?.trim() || '';
                if (!username) {
                    showToast('Silakan isi username terlebih dahulu sebelum mengajukan reset password.', 'error');
                    return;
                }
                usernamePreview.textContent = username;
                modal.classList.remove('hidden');
            }

            function closeModal() {
                modal.classList.add('hidden');
            }

            async function sendForgotRequest() {
                const username = usernameInput?.value?.trim() || '';
                if (!username) {
                    showToast('Username tidak boleh kosong.', 'error');
                    closeModal();
                    return;
                }
                confirm.disabled = true;
                confirm.textContent = 'Mengirim...';
                try {
                    const response = await fetch('{{ route('login.forgot-password') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfTokenInput?.value || '',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ username }),
                    });
                    const payload = await response.json();
                    if (response.ok) {
                        showToast(payload.message || 'Permintaan reset password berhasil dikirimkan.', 'success');
                        closeModal();
                    } else {
                        showToast(payload.message || 'Username tidak ditemukan atau tidak aktif.', 'error');
                    }
                } catch (error) {
                    showToast('Terjadi masalah saat mengirim permintaan. Silakan coba lagi.', 'error');
                } finally {
                    confirm.disabled = false;
                    confirm.textContent = 'Ya, Kirim';
                }
            }

            if (trigger) {
                trigger.addEventListener('click', function (event) {
                    event.preventDefault();
                    openModal();
                });
            }
            if (cancel) {
                cancel.addEventListener('click', function () {
                    closeModal();
                });
            }
            if (confirm) {
                confirm.addEventListener('click', function () {
                    sendForgotRequest();
                });
            }
        });
    </script>
</body>
</html>
