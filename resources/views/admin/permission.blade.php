<x-admin-layout>
    <div class="p-6 sm:ml-64 bg-gray-50 mt-16">

        {{-- header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Manajemen Perizinan</h1>
            <p class="text-sm text-gray-400">Meninjau dan menyetujui permintaan perizinan peserta magang..</p>
        </div>

        {{-- filter --}}
        <div class="bg-white rounded-xl w-full shadow-sm p-4 mb-6 border border-gray-100">
            <div class="flex items-start gap-2 text-gray-600 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path fill="none" stroke="#145EFC" stroke-width="1.5"
                        d="M19 3H5c-1.414 0-2.121 0-2.56.412S2 4.488 2 5.815v.69c0 1.037 0 1.556.26 1.986s.733.698 1.682 1.232l2.913 1.64c.636.358.955.537 1.183.735c.474.411.766.895.898 1.49c.064.284.064.618.064 1.285v2.67c0 .909 0 1.364.252 1.718c.252.355.7.53 1.594.88c1.879.734 2.818 1.101 3.486.683S15 19.452 15 17.542v-2.67c0-.666 0-1 .064-1.285a2.68 2.68 0 0 1 .899-1.49c.227-.197.546-.376 1.182-.735l2.913-1.64c.948-.533 1.423-.8 1.682-1.23c.26-.43.26-.95.26-1.988v-.69c0-1.326 0-1.99-.44-2.402C21.122 3 20.415 3 19 3Z" />
                </svg>
                <span class="text-sm font-semibold">Filter Perizinan</span>

                {{-- Logika Reset Filter --}}
                @if (request('search') || request('status'))
                    <a href="{{ route('admin.permission') }}"
                        class="ml-auto text-xs text-red-500 hover:text-red-700 font-medium">
                        Reset Filter
                    </a>
                @endif
            </div>

            <form action="{{ route('admin.permission') }}" method="GET" class="flex flex-col lg:flex-row gap-3">

                {{-- Search Input (Berdasarkan Nama/NIN) --}}
                <div class="relative w-full ">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full pl-10 pr-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                        placeholder="Cari nama peserta...">
                </div>


                {{-- Filter Departemen --}}
                <div class="lg:w-96">
                    <select name="status" onchange="this.form.submit()"
                        class="block w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui
                        </option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak
                        </option>
                    </select>
                </div>

                {{-- Tombol Cari (Mobile) --}}
                <button type="submit"
                    class="lg:hidden bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    Terapkan Filter
                </button>

            </form>
        </div>

        {{-- table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs table-fixed">
                    <tr>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">tipe izin</th>
                        <th class="px-6 py-3">tanggal mulai</th>
                        <th class="px-6 py-3">tanggal selesai</th>
                        <th class="px-6 py-3">keterangan</th>
                        <th class="px-6 py-3">lampiran</th>
                        <th class="px-6 py-3">status</th>
                        <th class="px-6 py-3">Dicatat oleh</th>
                        <th class="px-6 py-3">aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700 divide-y">
                    @forelse ($permissions as $permission)
                        {{-- label --}}
                        @php
                            $typeClass = match ($permission->type) {
                                'izin' => 'bg-blue-100 text-blue-600',
                                'sakit' => 'bg-red-100 text-red-600',
                                default => 'bg-gray-100 text-gray-600',
                            };

                            $statusClass = match ($permission->status) {
                                'pending' => 'bg-orange-100 text-orange-600',
                                'approved' => 'bg-green-100 text-green-600',
                                'rejected' => 'bg-red-100 text-red-600',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp


                        <tr>
                            {{-- intern name --}}
                            <td class="px-6 py-4">{{ $permission->intern->name }} <br>
                                <span class="text-gray-400 text-xs">{{ $permission->intern->department->name }}</span>
                            </td>
                            {{-- permission type --}}
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs capitalize rounded-full font-medium {{ $typeClass }}">
                                    {{ $permission->type }}
                                </span>
                            </td>
                            {{-- start date --}}
                            <td class="px-6 py-4">{{ $permission->start_date->format('d M Y') }}</td>
                            {{-- end date --}}
                            <td class="px-6 py-4">{{ $permission->end_date->format('d M Y') }}</td>

                            {{-- notes --}}
                            <td class="px-6 py-4">{{ $permission->reason ?? '-' }} </td>

                            {{-- attachment --}}
                            <td class="px-6 py-4">
                                @if ($permission->hasAttachment())
                                    <a href="{{ route('admin.permission.attachment', $permission->id) }}"
                                        class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 font-medium underline underline-offset-2">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                            stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                        </svg>
                                        <span class="truncate max-w-[9rem]">{{ $permission->attachment_name }}</span>
                                    </a>
                                    <span class="block text-xs text-gray-400 mt-0.5">{{ $permission->attachmentSizeLabel() }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            {{-- status --}}
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 text-xs capitalize rounded-full font-medium {{ $statusClass }}">
                                    @switch($permission->status)
                                        @case('pending')
                                            Menunggu
                                        @break

                                        @case('approved')
                                            Disetujui
                                        @break

                                        @case('rejected')
                                            Ditolak
                                        @break

                                        @default
                                            {{ ucfirst($permission->status) }}
                                    @endswitch
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                {{ $permission->approvedBy->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-blue-500 cursor-pointer">
                                <button type="button" data-modal-target="edit-permission-modal-{{ $permission->id }}"
                                    data-modal-toggle="edit-permission-modal-{{ $permission->id }}">Lihat</button>
                            </td>
                        </tr>

                        {{-- permission detail --}}
                        <x-edit-modal id="edit-permission-modal-{{ $permission->id }}" title="Detail Permohonan Cuti"
                            method="PUT" :action="route('admin.permission.update', $permission->id)">
                            <x-slot:body>
                                {{-- detail absence --}}

                                {{-- intern data --}}
                                <div>
                                    <div class="flex items-center justify-between gap-24">
                                        <p>{{ $permission->intern->name }}</p>
                                        <span
                                            class="px-3 py-1 text-xs capitalize rounded-full font-medium {{ $statusClass }}">
                                            @switch($permission->status)
                                                @case('pending')
                                                    Menunggu
                                                @break

                                                @case('approved')
                                                    Disetujui
                                                @break

                                                @case('rejected')
                                                    Ditolak
                                                @break

                                                @default
                                                    {{ ucfirst($permission->status) }}
                                            @endswitch
                                        </span>
                                    </div>

                                    <span class="text-xs text-gray-400">
                                        {{ $permission->intern->department->name }}
                                    </span>
                                </div>




                                {{-- permission detail --}}
                                <div class="grid grid-cols-2 gap-24 bg-gray-100 rounded-xl p-5">
                                    {{-- permission type --}}
                                    <div>
                                        <div>
                                            <p class="block text-xs font-normal text-gray-500">
                                                Tipe Izin
                                            </p>
                                            <p class="text-[14px] font-semibold text-gray-800 capitalize">
                                                {{ $permission->type }}
                                            </p>
                                        </div>

                                        <div class="mt-5">
                                            <p class="block text-xs font-normal text-gray-500">
                                                Dibuat Pada
                                            </p>
                                            {{-- H = Jam (24 jam), i = Menit --}}
                                            <p class="text-[14px] font-semibold text-gray-800 capitalize">
                                                {{ $permission->created_at->format('d M Y') }}
                                            </p>
                                        </div>

                                    </div>

                                    {{-- start date end date --}}
                                    <div>
                                        <div>
                                            <p class="block text-xs font-normal text-gray-500">
                                                Tanggal Mulai
                                            </p>
                                            <p class="text-[14px] font-semibold text-gray-800 capitalize">
                                                {{ $permission->start_date->format('d M Y') }}
                                            </p>
                                        </div>

                                        <div class="mt-5">
                                            <p class="block text-xs font-normal text-gray-500">
                                                Tanggal Selesai
                                            </p>
                                            <p class="text-[14px] font-semibold text-gray-800 capitalize">
                                                {{ $permission->end_date->format('d M Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>


                                {{-- reason --}}
                                <div>
                                    <p class="block text-[14px] font-normal text-black mb-3">
                                        Keterangan
                                    </p>

                                    <div class="w-full bg-gray-100 rounded-xl p-3">
                                        <p class="text-[14px] text-justify normal-case">
                                            {{ $permission->reason }}
                                        </p>
                                    </div>
                                </div>

                                {{-- attachment preview --}}
                                <div>
                                    <p class="block text-[14px] font-normal text-black mb-3">
                                        Lampiran
                                    </p>

                                    @if ($permission->hasAttachment())
                                        <a href="{{ route('admin.permission.attachment', $permission->id) }}"
                                            class="flex items-center gap-3 w-full bg-gray-100 rounded-xl p-3 hover:bg-gray-200 transition-colors">
                                            <svg class="w-5 h-5 shrink-0 text-gray-500" fill="none"
                                                stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"
                                                aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                            </svg>
                                            <span class="min-w-0 flex-1">
                                                <span
                                                    class="block text-[14px] text-gray-800 truncate">{{ $permission->attachment_name }}</span>
                                                <span
                                                    class="block text-xs text-gray-500">{{ $permission->attachmentSizeLabel() }}</span>
                                            </span>
                                            <span class="text-xs font-semibold text-blue-600 shrink-0">Unduh</span>
                                        </a>
                                    @else
                                        <p class="text-[14px] text-gray-400">Peserta tidak melampirkan berkas.</p>
                                    @endif
                                </div>
                            </x-slot:body>
                            <x-slot:footer>
                                <div class="flex justify-end items-center gap-3 w-full">
                                    {{-- Tombol Tutup --}}
                                    <button type="button"
                                        data-modal-hide="edit-permission-modal-{{ $permission->id }}"
                                        class="px-6 py-2.5 text-sm font-bold text-gray-500 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-all cursor-pointer">
                                        Tutup
                                    </button>

                                    @can_do(\App\Support\Capabilities::PERMISSION_DECIDE)
                                        {{-- Tombol Tolak --}}
                                        <button type="submit" name="status" value="rejected" @disabled($permission->status !== 'pending')
                                            class="flex items-center gap-2 px-6 py-2.5 text-sm font-bold {{ $permission->status !== 'pending' ? 'text-gray-400 bg-gray-100 border-gray-200 cursor-not-allowed' : 'text-red-500 bg-white border-red-200 hover:bg-red-50 cursor-pointer' }} border rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Ditolak
                                        </button>

                                        {{-- Tombol Setujui --}}
                                        <button type="submit" name="status" value="approved"
                                            @disabled($permission->status !== 'pending')
                                            class="flex items-center gap-2 px-6 py-2.5 text-sm font-bold {{ $permission->status !== 'pending' ? 'text-gray-400 bg-gray-300 cursor-not-allowed' : 'text-white bg-green-500 hover:bg-green-600 shadow-lg shadow-green-100 active:scale-95 cursor-pointer' }} rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Disetujui
                                        </button>
                                    @end_can_do

                                </div>
                            </x-slot:footer>

                        </x-edit-modal>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-sm font-medium">Belum ada data perizinan</p>
                                        <p class="text-xs text-gray-400 mt-1">Data akan muncul ketika peserta mengajukan
                                            izin</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- footer --}}
                <div class="flex items-center justify-between px-6 py-3 text-sm text-gray-500">
                    <span>Menampilkan {{ $permissions->firstItem() ?? 0 }}-{{ $permissions->lastItem() ?? 0 }} dari
                        {{ $permissions->total() }} data perizinan</span>

                    <div class="flex gap-1">
                        {{-- Button Previous --}}
                        @if ($permissions->onFirstPage())
                            <span
                                class="px-3 py-1 rounded-md border bg-gray-50 text-gray-300 cursor-not-allowed">&lt;</span>
                        @else
                            <a href="{{ $permissions->previousPageUrl() }}"
                                class="px-3 py-1 rounded-md border bg-white hover:bg-gray-50 transition-colors">&lt;</a>
                        @endif

                        {{-- Number Page --}}
                        @foreach ($permissions->getUrlRange(max(1, $permissions->currentPage() - 1), min($permissions->lastPage(), $permissions->currentPage() + 1)) as $page => $url)
                            @if ($page == $permissions->currentPage())
                                <span
                                    class="px-3 py-1 rounded-md bg-blue-600 text-white font-medium">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-3 py-1 rounded-md border bg-white hover:bg-gray-50 transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Button Next --}}
                        @if ($permissions->hasMorePages())
                            <a href="{{ $permissions->nextPageUrl() }}"
                                class="px-3 py-1 rounded-md border bg-white hover:bg-gray-50 transition-colors">&gt;</a>
                        @else
                            <span
                                class="px-3 py-1 rounded-md border bg-gray-50 text-gray-300 cursor-not-allowed">&gt;</span>
                        @endif
                    </div>
                </div>


            </div>
        </div>
    </x-admin-layout>
