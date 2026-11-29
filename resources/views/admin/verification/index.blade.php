<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Ormawa - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen p-8">

    <div class="max-w-6xl mx-auto">

        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            Pengajuan Verifikasi Ormawa
        </h1>

        <p class="text-slate-500 mb-6">
            Kelola pengajuan verifikasi organisasi mahasiswa.
        </p>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-200">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">Nama Organisasi</th>
                        <th class="p-4">Email Kampus</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Catatan</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($verifications as $verification)
                        <tr class="border-t">

                            <td class="p-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="p-4">
                                {{ $verification->organizationProfile->legal_name }}
                            </td>

                            <td class="p-4">
                                {{ $verification->campus_email ?? '-' }}
                            </td>

                            <td class="p-4 capitalize">
                                {{ str_replace('_', ' ', $verification->status) }}
                            </td>

                            <td class="p-4">
                                {{ $verification->verification_notes ?? '-' }}
                            </td>

                            <td class="p-4">
                                <div class="flex flex-col gap-2">

                                    @if ($verification->document_path)
                                        <a href="{{ route('admin.verifications.document', $verification->id) }}"
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-center">
                                            Lihat Dokumen SK
                                        </a>
                                    @endif

                                    <form action="{{ route('admin.verifications.approve', $verification->id) }}"
                                          method="POST">
                                        @csrf

                                        <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg w-full">
                                            Approve
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.verifications.reject', $verification->id) }}"
                                          method="POST">
                                        @csrf

                                        <textarea name="verification_notes" rows="2"
                                            placeholder="Alasan penolakan"
                                            class="field-input mb-2" required>{{ old('verification_notes') }}</textarea>

                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg w-full">
                                            Reject
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.verifications.revision', $verification->id) }}"
                                          method="POST">
                                        @csrf

                                        <textarea name="verification_notes" rows="2"
                                            placeholder="Catatan revisi"
                                            class="field-input mb-2" required>{{ old('verification_notes') }}</textarea>

                                        <button type="submit"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg w-full">
                                            Request Revision
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-500">
                                Belum ada pengajuan verifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>