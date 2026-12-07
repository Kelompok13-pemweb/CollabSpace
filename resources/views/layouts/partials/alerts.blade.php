@if (session('success'))
    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <p>Ada {{ $errors->count() }} bagian yang perlu diperiksa. Pesan perbaikannya ditampilkan di bawah kolom terkait.</p>
    </div>
@endif
