<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard Admin - Statistik Absensi') }}</h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter Period -->
            <div class="mb-8 bg-gradient-to-r from-blue-500 to-blue-600 shadow-lg rounded-lg p-6 text-white">
                <form method="GET" action="{{ route('attendances.dashboard') }}" class="flex gap-4 items-center flex-wrap">
                    <label for="period" class="font-bold"> Filter Periode:</label>
                    <select name="period" id="period" class="px-4 py-2 border border-blue-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <option value="today" {{ $period === 'today' ? 'selected' : '' }}> Hari Ini</option>
                        <option value="week" {{ $period === 'week' ? 'selected' : '' }}> Minggu Ini</option>
                        <option value="month" {{ $period === 'month' ? 'selected' : '' }}> Bulan Ini</option>
                    </select>
                    <button type="submit" class="px-6 py-2 bg-white text-blue-600 font-bold rounded-lg hover:bg-gray-100 shadow-md transform hover:scale-105 transition-all">
                         Filter
                    </button>
                    <span class="text-sm font-semibold ml-auto">
                        {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                    </span>
                </form>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                <!-- Total Users -->
                <div class="bg-gradient-to-br from-gray-600 to-gray-700 shadow-lg rounded-xl p-6 text-white">
                    <div class="text-sm font-bold opacity-90 mb-2"> Total Karyawan</div>
                    <div class="text-4xl font-bold">{{ $totalUsers }}</div>
                </div>

                <!-- Hadir -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 shadow-lg rounded-xl p-6 text-white transform hover:scale-105 transition-all">
                    <div class="text-sm font-bold opacity-90 mb-2"> Hadir</div>
                    <div class="text-4xl font-bold">{{ $stats['hadir'] }}</div>
                    @if($totalUsers > 0)
                        <div class="text-xs font-semibold mt-2 opacity-90">
                            {{ round(($stats['hadir'] / $totalUsers) * 100) }}% dari total
                        </div>
                    @endif
                </div>

                <!-- Sakit -->
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 shadow-lg rounded-xl p-6 text-white transform hover:scale-105 transition-all">
                    <div class="text-sm font-bold opacity-90 mb-2"> Sakit</div>
                    <div class="text-4xl font-bold">{{ $stats['sakit'] }}</div>
                    @if($totalUsers > 0)
                        <div class="text-xs font-semibold mt-2 opacity-90">
                            {{ round(($stats['sakit'] / $totalUsers) * 100) }}% dari total
                        </div>
                    @endif
                </div>

                <!-- Izin -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg rounded-xl p-6 text-white transform hover:scale-105 transition-all">
                    <div class="text-sm font-bold opacity-90 mb-2"> Izin</div>
                    <div class="text-4xl font-bold">{{ $stats['izin'] }}</div>
                    @if($totalUsers > 0)
                        <div class="text-xs font-semibold mt-2 opacity-90">
                            {{ round(($stats['izin'] / $totalUsers) * 100) }}% dari total
                        </div>
                    @endif
                </div>

                <!-- Alpha -->
                <div class="bg-gradient-to-br from-red-500 to-red-600 shadow-lg rounded-xl p-6 text-white transform hover:scale-105 transition-all">
                    <div class="text-sm font-bold opacity-90 mb-2"> Alpha</div>
                    <div class="text-4xl font-bold">{{ $stats['alpha'] }}</div>
                    @if($totalUsers > 0)
                        <div class="text-xs font-semibold mt-2 opacity-90">
                            {{ round(($stats['alpha'] / $totalUsers) * 100) }}% dari total
                        </div>
                    @endif
                </div>
            </div>

            <!-- Daily Chart (for week/month view) -->
            @if($period !== 'today' && count($dailyStats) > 0)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Grafik Absensi Harian</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left text-gray-700">Tanggal</th>
                                <th class="px-4 py-2 text-center text-green-600">Hadir</th>
                                <th class="px-4 py-2 text-center text-yellow-600">Sakit</th>
                                <th class="px-4 py-2 text-center text-blue-600">Izin</th>
                                <th class="px-4 py-2 text-center text-red-600">Alpha</th>
                                <th class="px-4 py-2 text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dailyStats as $day)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2 font-medium">{{ $day['displayDate'] }}</td>
                                <td class="px-4 py-2 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-700 rounded-full font-semibold">
                                        {{ $day['hadir'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-yellow-100 text-yellow-700 rounded-full font-semibold">
                                        {{ $day['sakit'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-700 rounded-full font-semibold">
                                        {{ $day['izin'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-red-100 text-red-700 rounded-full font-semibold">
                                        {{ $day['alpha'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center font-semibold">
                                    {{ $day['hadir'] + $day['sakit'] + $day['izin'] + $day['alpha'] }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Top Employees -->
            @if(count($topEmployees) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4"> Karyawan Terbaik (Paling Hadir)</h3>
                    <div class="space-y-3">
                        @php $rank = 1; @endphp
                        @foreach($topEmployees as $emp)
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-bold text-green-600">{{ $rank }}</span>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $emp->user->name }}</div>
                                    <div class="text-xs text-gray-600">{{ $emp->user->email }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xl font-bold text-green-600">{{ $emp->hadir_count }}</div>
                                <div class="text-xs text-gray-600">hari</div>
                            </div>
                        </div>
                        @php $rank++; @endphp
                        @endforeach
                    </div>
                </div>

                <!-- Bottom Employees -->
                @if(count($bottomEmployees) > 0)
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4"> Perhatian (Paling Alpha)</h3>
                    <div class="space-y-3">
                        @php $rank = 1; @endphp
                        @foreach($bottomEmployees as $emp)
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-bold text-red-600">{{ $rank }}</span>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $emp->user->name }}</div>
                                    <div class="text-xs text-gray-600">{{ $emp->user->email }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xl font-bold text-red-600">{{ $emp->alpha_count }}</div>
                                <div class="text-xs text-gray-600">alpha</div>
                            </div>
                        </div>
                        @php $rank++; @endphp
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- Navigation -->
            <div class="mt-6 space-y-2">
                <a href="{{ route('attendances.admin') }}" class="inline-block text-blue-600 hover:underline">
                     Lihat Laporan Lengkap
                </a>
                <br>
                <a href="{{ route('attendances.index') }}" class="inline-block text-gray-600 hover:underline">
                     Kembali ke Absensi
                </a>
            </div>
        </div>
    </div>
</x-app-layout>


