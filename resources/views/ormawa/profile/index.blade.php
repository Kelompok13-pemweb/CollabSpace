<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Ormawa - CollabSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen py-10">

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            Profil Organisasi Mahasiswa
        </h1>

        <p class="text-slate-500 mb-6">
            Lengkapi informasi organisasi mahasiswa kamu.
        </p>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('ormawa.profile.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-medium">Nama Legal Organisasi</label>
                <input type="text" name="legal_name"
                    value="{{ old('legal_name', $profile->legal_name ?? '') }}"
                    class="w-full border rounded-lg p-3" required>
                @error('legal_name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Jenis Organisasi</label>
                <input type="text" name="organization_type"
                    value="{{ old('organization_type', $profile->organization_type ?? '') }}"
                    class="w-full border rounded-lg p-3" required>
                @error('organization_type')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Unit Kampus</label>
                <input type="text" name="campus_unit"
                    value="{{ old('campus_unit', $profile->campus_unit ?? '') }}"
                    class="w-full border rounded-lg p-3" required>
                @error('campus_unit')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Kontak</label>
                <input type="text" name="contact"
                    value="{{ old('contact', $profile->contact ?? '') }}"
                    class="w-full border rounded-lg p-3" required>
                @error('contact')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-medium">Data Pendukung</label>
                <textarea name="supporting_data" rows="4"
                    class="w-full border rounded-lg p-3">{{ old('supporting_data', $profile->supporting_data ?? '') }}</textarea>
                @error('supporting_data')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                Simpan Profil
            </button>
        </form>
    </div>

</body>
</html>