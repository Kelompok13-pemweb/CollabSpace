<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Ormawa - CollabSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen py-10">

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md p-8">

        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            Verifikasi Organisasi
        </h1>

        <p class="text-slate-500 mb-6">
            Kirim data untuk proses verifikasi organisasi mahasiswa.
        </p>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($verification)
            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                <p class="font-semibold">Status Verifikasi:</p>
                <p class="text-blue-700 capitalize">
                    {{ str_replace('_', ' ', $verification->status) }}
                </p>

                @if ($verification->verification_notes)
                    <p class="mt-2 text-sm">
                        Catatan: {{ $verification->verification_notes }}
                    </p>
                @endif
            </div>
        @endif

        <form action="{{ route('ormawa.verification.store') }}"
              method="POST" enctype="multipart/form-data">

            @csrf

            <div class="mb-5">
                <label class="block font-medium mb-2">Email Kampus</label>
                <input type="email" name="campus_email"
                    value="{{ old('campus_email', $verification->campus_email ?? '') }}"
                    class="w-full border rounded-lg p-3"
                    placeholder="nama@kampus.ac.id">

                @error('campus_email')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block font-medium mb-2">
                    SK Kepengurusan
                </label>

                <input type="file" name="document"
                    accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full border rounded-lg p-3">

                <p class="text-sm text-slate-500 mt-2">
                    Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                </p>

                @error('document')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                Kirim Pengajuan
            </button>

        </form>
    </div>

</body>
</html>