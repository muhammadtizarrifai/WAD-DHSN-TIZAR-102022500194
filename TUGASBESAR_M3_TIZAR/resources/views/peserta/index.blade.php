<<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peserta & Biodata - EventWorks</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        telkom: {
                            50: '#fdf2f3', 100: '#fbe5e7', 200: '#f7ced2', 300: '#f0a8ae',
                            500: '#d3434f', 700: '#8f1d24', 800: '#781c22', 900: '#671c21',
                        },
                        neutralbg: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0' }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-neutralbg-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col">

    <!-- HEADER NAVBAR -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-telkom-700 text-white flex items-center justify-center font-black text-lg shadow-md shadow-telkom-700/20">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                    <span class="text-base font-extrabold text-slate-900 tracking-tight block">EventWorks</span>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT CONTAINER -->
    <main class="flex-grow max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- NOTIFIKASI BERHASIL -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-bold flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- FORM CARD: TAMBAH / EDIT PESERTA -->
        @php
            $isEdit = isset($peserta);
        @endphp

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                <h2 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                    <i class="fa-solid {{ $isEdit ? 'fa-user-pen text-amber-600' : 'fa-user-plus text-telkom-700' }}"></i>
                    <span>{{ $isEdit ? 'Edit Data Peserta' : 'Tambah Peserta Baru' }}</span>
                </h2>
                <span class="text-[10px] font-bold {{ $isEdit ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600' }} px-2.5 py-1 rounded tracking-wider uppercase">
                    {{ $isEdit ? 'UPDATE' : 'CREATE' }}
                </span>
            </div>

<form action="{{ isset($peserta) ? url('peserta/' . $peserta->id) : route('peserta.store') }}" method="POST">
    @csrf
    @if(isset($peserta))
        @method('PUT')
    @endif
                <!-- Nama Lengkap -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-telkom-700">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400"><i class="fa-solid fa-user"></i></span>
                        <input type="text" name="name" value="{{ old('name', $peserta->name ?? '') }}" required placeholder="Contoh: Budi Santoso" class="w-full pl-10 pr-3.5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-telkom-700 focus:outline-none transition-all">
                    </div>
                </div>

                <!-- Asal Instansi -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Asal Instansi / Kampus <span class="text-telkom-700">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400"><i class="fa-solid fa-building-columns"></i></span>
                        <input type="text" name="institution" value="{{ old('institution', $peserta->institution ?? '') }}" required placeholder="Contoh: Telkom University" class="w-full pl-10 pr-3.5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-telkom-700 focus:outline-none transition-all">
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Email Aktif <span class="text-telkom-700">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email', $peserta->email ?? '') }}" required placeholder="budi@example.com" class="w-full pl-10 pr-3.5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-telkom-700 focus:outline-none transition-all">
                    </div>
                </div>

                <!-- WhatsApp -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Nomor WhatsApp / Telp <span class="text-telkom-700">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400"><i class="fa-brands fa-whatsapp"></i></span>
                        <input type="tel" name="phone" value="{{ old('phone', $peserta->phone ?? '') }}" required placeholder="081234567890" class="w-full pl-10 pr-3.5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-telkom-700 focus:outline-none transition-all">
                    </div>
                </div>

                <!-- Event -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Event yang Diikuti <span class="text-telkom-700">*</span></label>
                    <select name="event_name" required class="w-full px-3.5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-telkom-700 focus:outline-none transition-all font-medium">
                        <option value="">-- Pilih Event --</option>
                        <option value="Workshop Web Development" {{ (old('event_name', $peserta->event_name ?? '') == 'Workshop Web Development') ? 'selected' : '' }}>Workshop Web Development</option>
                        <option value="Seminar AI & Data Science" {{ (old('event_name', $peserta->event_name ?? '') == 'Seminar AI & Data Science') ? 'selected' : '' }}>Seminar AI & Data Science</option>
                        <option value="UI/UX Design Masterclass" {{ (old('event_name', $peserta->event_name ?? '') == 'UI/UX Design Masterclass') ? 'selected' : '' }}>UI/UX Design Masterclass</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="pt-2 flex gap-3">
                    <button type="submit" class="w-full {{ $isEdit ? 'bg-amber-600 hover:bg-amber-700' : 'bg-telkom-700 hover:bg-telkom-800' }} text-white font-bold py-3.5 px-4 rounded-xl transition-all shadow-md flex items-center justify-center gap-2 text-xs">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>{{ $isEdit ? 'Perbarui Data' : 'Simpan Data' }}</span>
                    </button>
                    @if($isEdit)
                        <a href="{{ route('peserta.index') }}" class="w-1/3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3.5 px-4 rounded-xl text-center transition-all flex items-center justify-center gap-2 text-xs">
                            <i class="fa-solid fa-xmark"></i> Batal
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- TABEL DATA PESERTA -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                        <i class="fa-solid fa-users text-telkom-700"></i>
                        <span>Daftar Peserta Terdaftar</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola data pendaftar dan informasi kontak</p>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="px-4 py-3.5">#</th>
                            <th class="px-4 py-3.5">Nama & Email</th>
                            <th class="px-4 py-3.5">Instansi</th>
                            <th class="px-4 py-3.5">No. WhatsApp</th>
                            <th class="px-4 py-3.5">Event</th>
                            <th class="px-4 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($pesertas as $index => $row)
                            @php
                                $isTelkom = stripos($row->institution, 'telkom') !== false;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-400">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-900">{{ $row->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $row->email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-medium {{ $isTelkom ? 'bg-telkom-50 text-telkom-800 border border-telkom-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                        {!! $isTelkom ? '<i class="fa-solid fa-building-columns text-[10px]"></i>' : '' !!}
                                        {{ $row->institution }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-mono text-[11px]">
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $row->phone) }}" target="_blank" class="hover:text-emerald-600 inline-flex items-center gap-1">
                                        <i class="fa-brands fa-whatsapp text-emerald-500"></i> {{ $row->phone }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $row->event_name }}</td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('peserta.edit', $row->id) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200 flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                                        </a>
                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('peserta.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus peserta ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 flex items-center justify-center transition-colors">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-slate-400">
                                    <i class="fa-solid fa-folder-open text-3xl mb-2 block"></i>
                                    Data peserta tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>

</html>