<x-admin-layout>
    {{-- min-h-screen is reset for print, otherwise it forces a blank second page. --}}
    <div
        class="p-6 sm:ml-64 bg-gray-50 mt-16 min-h-screen print-sheet">

        {{-- header --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6 print-hide">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">Laporan Kehadiran</h1>
                <p class="text-sm text-gray-500">Rekap per peserta untuk satu periode. Cetak lewat dialog cetak browser.</p>
            </div>

            <button type="button" onclick="window.print()"
                class="inline-flex items-center justify-center gap-2 text-white bg-gray-800 hover:bg-gray-900 font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none focus:ring-4 focus:ring-gray-300 cursor-pointer self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.4 42.4 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .23 2.27a1.5 1.5 0 0 1-1.497 1.64h-8.786a1.5 1.5 0 0 1-1.497-1.639L6.34 18m11.32 0H6.34M9 9.75V5.25a1.5 1.5 0 0 1 1.5-1.5h3a1.5 1.5 0 0 1 1.5 1.5v4.5M9 9.75h6" />
                </svg>
                Cetak Laporan
            </button>
        </div>

        {{-- filter --}}
        <div class="bg-white rounded-xl w-full shadow-sm p-4 mb-6 border border-gray-100 print-hide">
            <form action="{{ route('admin.report') }}" method="GET" class="flex flex-col lg:flex-row lg:items-end gap-3">
                <div class="w-full lg:w-44">
                    <label for="report-month" class="block mb-1.5 text-xs font-semibold text-gray-600">Bulan</label>
                    <select id="report-month" name="month"
                        class="block w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer">
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" @selected($month === $m)>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full lg:w-32">
                    <label for="report-year" class="block mb-1.5 text-xs font-semibold text-gray-600">Tahun</label>
                    <select id="report-year" name="year"
                        class="block w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer">
                        @foreach (range(now()->year - 3, now()->year + 1) as $y)
                            <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full lg:w-56">
                    <label for="report-department" class="block mb-1.5 text-xs font-semibold text-gray-600">Departemen</label>
                    <select id="report-department" name="department_id"
                        class="block w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer">
                        <option value="">Semua Departemen</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected(request('department_id') === $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap">
                    Terapkan
                </button>

                @if (request()->hasAny(['month', 'year', 'department_id']))
                    <a href="{{ route('admin.report') }}"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- print sheet --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 print:shadow-none print:border-0 print:rounded-none">

            {{-- print header, hidden on screen --}}
            <div class="print-only mb-4">
                <h2 class="text-lg font-bold text-gray-900">Laporan Kehadiran Peserta Magang</h2>
                <p class="text-sm text-gray-700">
                    Periode {{ $periodStart->translatedFormat('F Y') }}
                    @if ($departmentName)
                        &middot; Departemen {{ $departmentName }}
                    @endif
                </p>
            </div>

            <div class="px-6 py-4 border-b border-gray-100 print:px-0">
                <p class="text-sm font-semibold text-gray-800">
                    Periode {{ $periodStart->translatedFormat('d F Y') }} - {{ $periodEnd->translatedFormat('d F Y') }}
                </p>
                <p class="text-xs text-gray-500">
                    {{ $departmentName ? 'Departemen: ' . $departmentName : 'Semua departemen' }}
                    &middot; {{ $rows->count() }} peserta
                </p>
            </div>

            {{-- summary --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 px-6 py-5 print:px-0 print:gap-2">
                <div class="rounded-xl border border-gray-200 p-4 print:border print:rounded-none">
                    <p class="text-xs font-medium text-gray-500">Hadir (disetujui)</p>
                    <p class="text-2xl font-bold text-green-700">{{ $totals['hadir'] }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 print:border print:rounded-none">
                    <p class="text-xs font-medium text-gray-500">Izin dan sakit (disetujui)</p>
                    <p class="text-2xl font-bold text-blue-700">{{ $totals['izin'] }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 print:border print:rounded-none">
                    <p class="text-xs font-medium text-gray-500">Alpha</p>
                    <p class="text-2xl font-bold text-red-700">{{ $totals['alpha'] }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 print:border print:rounded-none">
                    <p class="text-xs font-medium text-gray-500">Menunggu validasi</p>
                    <p class="text-2xl font-bold text-amber-700">{{ $totals['menunggu'] }}</p>
                </div>
            </div>

            {{-- recap table --}}
            <div class="overflow-x-auto px-6 pb-6 print:px-0 print:overflow-visible">
                <table class="w-full text-sm text-left border border-gray-200">
                    <caption class="sr-only">
                        Rekap kehadiran per peserta magang periode {{ $periodStart->translatedFormat('F Y') }}
                    </caption>
                    <thead class="bg-gray-100 text-gray-700 text-xs uppercase">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 border border-gray-200">No</th>
                            <th scope="col" class="px-4 py-2.5 border border-gray-200">Nama Peserta</th>
                            <th scope="col" class="px-4 py-2.5 border border-gray-200">Departemen</th>
                            <th scope="col" class="px-4 py-2.5 border border-gray-200 text-center">Hadir</th>
                            <th scope="col" class="px-4 py-2.5 border border-gray-200 text-center">Izin/Sakit</th>
                            <th scope="col" class="px-4 py-2.5 border border-gray-200 text-center">Alpha</th>
                            <th scope="col" class="px-4 py-2.5 border border-gray-200 text-center">Menunggu</th>
                            <th scope="col" class="px-4 py-2.5 border border-gray-200 text-center">Pengajuan Izin</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-800">
                        @forelse ($rows as $row)
                            <tr class="even:bg-gray-50">
                                <td class="px-4 py-2 border border-gray-200">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 border border-gray-200 font-medium">
                                    {{ $row['intern']->name }}
                                    <span class="block text-xs text-gray-500 font-normal">{{ $row['intern']->nin }}</span>
                                </td>
                                <td class="px-4 py-2 border border-gray-200 text-gray-600">
                                    {{ $row['intern']->department->name ?? '-' }}
                                </td>
                                <td class="px-4 py-2 border border-gray-200 text-center">{{ $row['hadir'] }}</td>
                                <td class="px-4 py-2 border border-gray-200 text-center">{{ $row['izin'] }}</td>
                                <td class="px-4 py-2 border border-gray-200 text-center">{{ $row['alpha'] }}</td>
                                <td class="px-4 py-2 border border-gray-200 text-center">{{ $row['menunggu'] }}</td>
                                <td class="px-4 py-2 border border-gray-200 text-center">
                                    {{ $row['pengajuan_izin'] }}
                                    <span class="block text-xs text-gray-500">
                                        {{ $row['pengajuan_disetujui'] }} disetujui
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                                    <p class="text-sm font-medium">Belum ada peserta pada filter ini</p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        Coba pilih departemen lain atau tambahkan peserta lebih dulu.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if ($rows->isNotEmpty())
                        <tfoot class="bg-gray-100 font-semibold text-gray-800">
                            <tr>
                                <td colspan="3" class="px-4 py-2.5 border border-gray-200 text-right">Jumlah</td>
                                <td class="px-4 py-2.5 border border-gray-200 text-center">{{ $totals['hadir'] }}</td>
                                <td class="px-4 py-2.5 border border-gray-200 text-center">{{ $totals['izin'] }}</td>
                                <td class="px-4 py-2.5 border border-gray-200 text-center">{{ $totals['alpha'] }}</td>
                                <td class="px-4 py-2.5 border border-gray-200 text-center">{{ $totals['menunggu'] }}</td>
                                <td class="px-4 py-2.5 border border-gray-200"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>

                <p class="mt-4 text-xs text-gray-500 print:mt-3">
                    Hanya absensi berstatus disetujui yang dihitung pada kolom hadir, izin, dan alpha. Angka menunggu
                    adalah absensi yang belum divalidasi.
                </p>

                <div class="print-only mt-10 text-xs text-gray-700">
                    <div class="flex justify-end">
                        <div class="text-center">
                            <p>Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>


