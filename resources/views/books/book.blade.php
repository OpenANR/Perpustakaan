<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Memuat Laravel Echo & Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 min-h-screen font-sans antialiased">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-indigo-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Perpustakaan Buku</h1>
                    <p class="text-xs text-slate-500">Kelola koleksi buku Anda</p>
                </div>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-semibold text-slate-800">Daftar Buku</h2>
                <p class="text-sm text-slate-500 mt-1">Total <span id="book-count"
                        class="font-semibold">{{ count($books) }}</span> buku dalam koleksi</p>
            </div>

            <a href="{{ route('books.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-sm hover:shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Buku
            </a>
        </div>

        {{-- Card Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th
                                class="px-4 py-3.5 text-left font-semibold text-slate-600 uppercase tracking-wide text-xs w-16">
                                No</th>
                            <th
                                class="px-4 py-3.5 text-left font-semibold text-slate-600 uppercase tracking-wide text-xs">
                                Cover</th>
                            <th
                                class="px-4 py-3.5 text-left font-semibold text-slate-600 uppercase tracking-wide text-xs">
                                Judul</th>
                            <th
                                class="px-4 py-3.5 text-left font-semibold text-slate-600 uppercase tracking-wide text-xs">
                                Deskripsi</th>
                            <th
                                class="px-4 py-3.5 text-left font-semibold text-slate-600 uppercase tracking-wide text-xs">
                                Status</th>
                            <th
                                class="px-4 py-3.5 text-center font-semibold text-slate-600 uppercase tracking-wide text-xs">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="book-table-body" class="divide-y divide-slate-100">
                        @forelse ($books as $item)
                            <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                                <td class="px-4 py-4 text-slate-600 font-medium">{{ $loop->iteration }}</td>

                                {{-- Cover --}}
                                <td class="px-4 py-4">
                                    @if ($item->cover_image)
                                        <img src="{{ asset('storage/' . $item->cover_image) }}"
                                            alt="{{ $item->title }}"
                                            class="w-14 h-20 object-cover rounded-md shadow-sm border border-slate-200">
                                    @else
                                        <div
                                            class="w-14 h-20 rounded-md bg-slate-100 border border-slate-200 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-400"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </td>

                                {{-- Judul --}}
                                <td class="px-4 py-4">
                                    <div class="font-semibold text-slate-800">{{ $item->title }}</div>
                                </td>

                                {{-- Deskripsi --}}
                                <td class="px-4 py-4 text-slate-600 max-w-xs">
                                    <p class="line-clamp-2">{{ \Illuminate\Support\Str::limit($item->description, 80) }}
                                    </p>
                                </td>

                                {{-- Status --}}
                                <td class="px-4 py-4">
                                    @if ($item->status === 'tersedia')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Tersedia
                                        </span>
                                    @elseif ($item->status === 'dipinjam')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Dipinjam
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                            {{ $item->status }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="#"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-md transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <a href="{{ route('books.print', $item->id) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-md transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Cetak
                                        </a>
                                        <form action="{{ route('books.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-md transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="empty-row">
                                <td colspan="6" class="px-4 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div
                                            class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-400"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-slate-700 font-medium">Belum ada buku</p>
                                            <p class="text-sm text-slate-500 mt-1">Tambahkan buku pertama Anda dengan
                                                mengklik tombol di atas</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    {{-- Script Reverb Listener --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function listenToReverb() {
                if (typeof window.Echo !== 'undefined') {
                    console.log('Echo siap! Menghubungkan ke channel books-channel...');

                    // Dengarkan channel 'books-channel'
                    window.Echo.channel('books-channel')
                        .listen('.book.added', (e) => {
                            console.log('Real-time Event Received:', e);

                            const tableBody = document.getElementById('book-table-body');
                            const emptyRow = document.getElementById('empty-row');
                            const bookCountElement = document.getElementById('book-count');

                            // Hapus pesan kosong jika ada
                            if (emptyRow) emptyRow.remove();

                            // Format Badge Status
                            let statusBadge = '';
                            if (e.status === 'tersedia') {
                                statusBadge =
                                    `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Tersedia</span>`;
                            } else if (e.status === 'dipinjam') {
                                statusBadge =
                                    `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Dipinjam</span>`;
                            } else {
                                statusBadge =
                                    `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">${e.status}</span>`;
                            }

                            // Format Cover Image
                            let coverHtml = e.cover_image ?
                                `<img src="${e.cover_image}" alt="${e.title}" class="w-14 h-20 object-cover rounded-md shadow-sm border border-slate-200">` :
                                `<div class="w-14 h-20 rounded-md bg-slate-100 border border-slate-200 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg></div>`;

                            // Susun Baris Tabel Baru
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                            const newRow = `
                            <tr class="hover:bg-slate-50/70 transition-colors duration-150 bg-indigo-50/30">
                                <td class="px-4 py-4 text-slate-600 font-medium">1</td>
                                <td class="px-4 py-4">${coverHtml}</td>
                                <td class="px-4 py-4"><div class="font-semibold text-slate-800">${e.title}</div></td>
                                <td class="px-4 py-4 text-slate-600 max-w-xs"><p class="line-clamp-2">${e.description ?? '-'}</p></td>
                                <td class="px-4 py-4">${statusBadge}</td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="#" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-md transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <a href="/books/${e.id}/print" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-md transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Cetak
                                        </a>
                                        <form action="/books/${e.id}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            <input type="hidden" name="_token" value="${csrfToken}">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-md transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        `;

                            // Sisipkan baris di atas tabel
                            tableBody.insertAdjacentHTML('afterbegin', newRow);

                            // Update nomor urut tabel (1, 2, 3, ...)
                            const rows = tableBody.querySelectorAll('tr:not(#empty-row)');
                            rows.forEach((row, index) => {
                                const noCell = row.cells[0];
                                if (noCell) {
                                    noCell.textContent = index + 1;
                                }
                            });

                            // Update total counter
                            if (bookCountElement) {
                                let currentCount = parseInt(bookCountElement.innerText) || 0;
                                bookCountElement.innerText = currentCount + 1;
                            }
                        });
                } else {
                    // Jika window.Echo belum selesai dimuat oleh Vite, tunggu sebentar
                    setTimeout(listenToReverb, 50);
                }
            }

            listenToReverb();
        });
    </script>
</body>

</html>
