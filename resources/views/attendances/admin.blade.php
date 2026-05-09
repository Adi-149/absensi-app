<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Data Absensi Admin') }}</h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border-t-4 border-blue-600">
                <div class="p-8 bg-gradient-to-b from-gray-50 to-white border-b-2 border-gray-200">
                    <!-- Filter & Export Section -->
                    <div class="mb-6 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg border-2 border-blue-200">
                        <h3 class="font-bold text-gray-800 mb-4 text-lg"> Filter & Export Data</h3>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2"> Dari Tanggal</label>
                                <input type="date" id="start_date" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ request('start_date', today()->startOfMonth()->format('Y-m-d')) }}">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2"> Sampai Tanggal</label>
                                <input type="date" id="end_date" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ request('end_date', today()->format('Y-m-d')) }}">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2"> Cari Karyawan</label>
                                <input type="text" id="search_name" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" placeholder="Nama karyawan..." value="{{ request('q') }}">
                            </div>
                            <div class="flex items-end">
                                <button onclick="filterData()" class="w-full px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-lg hover:from-blue-700 hover:to-blue-800 shadow-md transform hover:scale-105 transition-all">
                                     Cari
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex gap-3 flex-wrap">
                            <a href="{{ route('attendances.export.csv') }}?start_date={{ request('start_date', today()->startOfMonth()->format('Y-m-d')) }}&end_date={{ request('end_date', today()->format('Y-m-d')) }}" class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 text-sm hover:underline font-bold shadow-md transform hover:scale-105 transition-all">
                                 Export CSV (Excel)
                            </a>
                            <a href="{{ route('attendances.export.pdf') }}?start_date={{ request('start_date', today()->startOfMonth()->format('Y-m-d')) }}&end_date={{ request('end_date', today()->format('Y-m-d')) }}" target="_blank" class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 text-sm hover:underline font-bold shadow-md transform hover:scale-105 transition-all">
                                 Print PDF
                            </a>
                        </div>
                    </div>

                    <!-- Table -->
                    <h3 class="text-xl font-bold text-gray-800 mb-4"> Data Absensi</h3>
                    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                        <table class="min-w-full border-collapse">
                            <thead>
                                <tr class="bg-gradient-to-r from-blue-600 to-blue-700 text-white text-left">
                                    <th class="px-6 py-3 font-semibold"> Nama</th>
                                    <th class="px-6 py-3 font-semibold"> Tanggal</th>
                                    <th class="px-6 py-3 font-semibold"> Masuk</th>
                                    <th class="px-6 py-3 font-semibold"> Selfie Masuk</th>
                                    <th class="px-6 py-3 font-semibold"> Pulang</th>
                                    <th class="px-6 py-3 font-semibold"> Selfie Pulang</th>
                                    <th class="px-6 py-3 font-semibold"> IP Address</th>
                                    <th class="px-6 py-3 font-semibold"> Status</th>
                                    <th class="px-6 py-3 font-semibold"> Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $idx => $attendance)
                                    <tr class="@if($idx % 2 === 0) bg-white @else bg-gray-50 @endif border-b hover:bg-blue-50 transition-colors">
                                        <td class="px-6 py-3 font-medium text-gray-900">{{ $attendance->user->name }}</td>
                                        <td class="px-6 py-3 text-gray-700">{{ $attendance->attendance_date->format('d M Y') }}</td>
                                        <td class="px-6 py-3 text-gray-700">{{ $attendance->time_in ? $attendance->time_in->format('H:i:s') : '' }}</td>
                                        <td class="px-6 py-3 text-center">
                                            @if($attendance->image_in)
                                                <a href="{{ asset('storage/' . $attendance->image_in) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $attendance->image_in) }}" alt="Selfie Masuk" class="w-10 h-10 object-cover rounded-md border-2 border-gray-300 mx-auto">
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-6 py-3 text-gray-700">{{ $attendance->time_out ? $attendance->time_out->format('H:i:s') : '' }}</td>
                                        <td class="px-6 py-3 text-center">
                                            @if($attendance->image_out)
                                                <a href="{{ asset('storage/' . $attendance->image_out) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $attendance->image_out) }}" alt="Selfie Pulang" class="w-10 h-10 object-cover rounded-md border-2 border-gray-300 mx-auto">
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-6 py-3 text-xs font-mono text-gray-500">{{ $attendance->ip_address ?? '-' }}</td>
                                        <td class="px-6 py-3">
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap @if($attendance->status === 'hadir') bg-green-100 text-green-800 @elseif($attendance->status === 'sakit') bg-yellow-100 text-yellow-800 @elseif($attendance->status === 'izin') bg-blue-100 text-blue-800 @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($attendance->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 text-gray-600">{{ $attendance->note ?? '' }}</td>
                                    </tr>
                                @empty
                                    <tr><td class="px-6 py-6 text-center text-gray-500 font-medium" colspan="6"> Tidak ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">{{ $attendances->withQueryString()->links() }}</div>

                    <div class="mt-4">
                        <a href="{{ route('attendances.index') }}" class="text-blue-600 hover:underline">Kembali ke Dashboard Absensi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterData() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const searchName = document.getElementById('search_name').value;
            
            let url = new URL(window.location.href);
            url.searchParams.set('start_date', startDate);
            url.searchParams.set('end_date', endDate);
            if (searchName) {
                url.searchParams.set('q', searchName);
            }
            window.location.href = url.toString();
        }
    </script>
</x-app-layout>

