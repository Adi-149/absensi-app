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

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Status Distribution (Donut Chart) -->
                <div class="bg-white shadow-xl rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-xl font-extrabold text-gray-800 mb-6 flex items-center gap-2">
                        <span class="w-2 h-8 bg-blue-600 rounded-full"></span>
                        Komposisi Kehadiran
                    </h3>
                    <div class="relative" style="height: 300px;">
                        <canvas id="statusDonutChart"></canvas>
                    </div>
                </div>

                <!-- Attendance Trends (Line Chart) -->
                <div class="bg-white shadow-xl rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-xl font-extrabold text-gray-800 mb-6 flex items-center gap-2">
                        <span class="w-2 h-8 bg-green-600 rounded-full"></span>
                        Tren Kehadiran ({{ ucfirst($period) }})
                    </h3>
                    <div class="relative" style="height: 300px;">
                        <canvas id="attendanceTrendChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Daily Table (Optional/Hidden for cleaner look, or kept below) -->
            @if($period !== 'today' && count($dailyStats) > 0)
            <div class="bg-white shadow-xl rounded-2xl p-6 mb-8 border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-extrabold text-gray-800 flex items-center gap-2">
                        <span class="w-2 h-8 bg-indigo-600 rounded-full"></span>
                        Detail Data Harian
                    </h3>
                    <button id="toggleTable" class="text-blue-600 font-bold hover:underline">Tampilkan/Sembunyikan Tabel</button>
                </div>
                <div id="statsTable" class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left font-black text-gray-600 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-center font-black text-green-600 uppercase tracking-wider">Hadir</th>
                                <th class="px-6 py-4 text-center font-black text-yellow-600 uppercase tracking-wider">Sakit</th>
                                <th class="px-6 py-4 text-center font-black text-blue-600 uppercase tracking-wider">Izin</th>
                                <th class="px-6 py-4 text-center font-black text-red-600 uppercase tracking-wider">Alpha</th>
                                <th class="px-6 py-4 text-center font-black text-gray-900 uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($dailyStats as $day)
                            <tr class="hover:bg-blue-50/30 transition-colors">
                                <td class="px-6 py-4 font-bold text-gray-700">{{ $day['displayDate'] }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full font-black text-xs">
                                        {{ $day['hadir'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full font-black text-xs">
                                        {{ $day['sakit'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full font-black text-xs">
                                        {{ $day['izin'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full font-black text-xs">
                                        {{ $day['alpha'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-black text-gray-900">
                                    {{ $day['hadir'] + $day['sakit'] + $day['izin'] + $day['alpha'] }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Data for Status Donut Chart
                    const statusData = {
                        labels: ['Hadir', 'Sakit', 'Izin', 'Alpha'],
                        datasets: [{
                            data: [
                                {{ $stats['hadir'] }},
                                {{ $stats['sakit'] }},
                                {{ $stats['izin'] }},
                                {{ $stats['alpha'] }}
                            ],
                            backgroundColor: [
                                '#10b981', // green-500
                                '#f59e0b', // yellow-500
                                '#3b82f6', // blue-500
                                '#ef4444'  // red-500
                            ],
                            borderWidth: 0,
                            hoverOffset: 15
                        }]
                    };

                    const statusConfig = {
                        type: 'doughnut',
                        data: statusData,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        usePointStyle: true,
                                        padding: 20,
                                        font: {
                                            weight: 'bold'
                                        }
                                    }
                                }
                            },
                            cutout: '70%'
                        }
                    };

                    new Chart(document.getElementById('statusDonutChart'), statusConfig);

                    // Data for Attendance Trend Chart
                    @if(count($dailyStats) > 0)
                    const dailyLabels = {!! json_encode(array_column($dailyStats, 'displayDate')) !!};
                    const hadirTrend = {!! json_encode(array_column($dailyStats, 'hadir')) !!};
                    const alphaTrend = {!! json_encode(array_column($dailyStats, 'alpha')) !!};

                    const trendConfig = {
                        type: 'line',
                        data: {
                            labels: dailyLabels,
                            datasets: [
                                {
                                    label: 'Hadir',
                                    data: hadirTrend,
                                    borderColor: '#10b981',
                                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                    fill: true,
                                    tension: 0.4,
                                    borderWidth: 4,
                                    pointRadius: 5,
                                    pointBackgroundColor: '#10b981'
                                },
                                {
                                    label: 'Alpha',
                                    data: alphaTrend,
                                    borderColor: '#ef4444',
                                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                    fill: true,
                                    tension: 0.4,
                                    borderWidth: 4,
                                    pointRadius: 5,
                                    pointBackgroundColor: '#ef4444'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        usePointStyle: true,
                                        font: { weight: 'bold' }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        font: { weight: 'bold' }
                                    },
                                    grid: {
                                        display: false
                                    }
                                },
                                x: {
                                    ticks: {
                                        font: { weight: 'bold' }
                                    },
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    };

                    new Chart(document.getElementById('attendanceTrendChart'), trendConfig);
                    @endif

                    // Table Toggle
                    const toggleBtn = document.getElementById('toggleTable');
                    const statsTable = document.getElementById('statsTable');
                    if(toggleBtn) {
                        toggleBtn.addEventListener('click', () => {
                            statsTable.classList.toggle('hidden');
                        });
                        // Start hidden for cleaner look
                        statsTable.classList.add('hidden');
                    }
                });
            </script>

            <!-- Employee Stats Lists -->
            @if(count($topEmployees) > 0 || count($bottomEmployees) > 0 || count($mostLateEmployees) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Top Employees -->
                <div class="bg-white shadow-sm rounded-lg p-6 border-t-4 border-green-500">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Terbaik (Paling Hadir)
                    </h3>
                    <div class="space-y-3">
                        @foreach($topEmployees as $idx => $emp)
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-green-700 bg-white w-6 h-6 rounded-full flex items-center justify-center border border-green-200 shadow-sm">{{ $idx + 1 }}</span>
                                <div class="font-bold text-gray-800 text-sm">{{ $emp->user->name }}</div>
                            </div>
                            <div class="text-right">
                                <span class="text-lg font-black text-green-700">{{ $emp->hadir_count }}</span>
                                <span class="text-[10px] uppercase font-bold text-gray-500">hari</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bottom Employees (Alpha) -->
                <div class="bg-white shadow-sm rounded-lg p-6 border-t-4 border-red-500">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Perhatian (Paling Alpha)
                    </h3>
                    <div class="space-y-3">
                        @foreach($bottomEmployees as $idx => $emp)
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-red-700 bg-white w-6 h-6 rounded-full flex items-center justify-center border border-red-200 shadow-sm">{{ $idx + 1 }}</span>
                                <div class="font-bold text-gray-800 text-sm">{{ $emp->user->name }}</div>
                            </div>
                            <div class="text-right">
                                <span class="text-lg font-black text-red-700">{{ $emp->alpha_count }}</span>
                                <span class="text-[10px] uppercase font-bold text-gray-500">kali</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Most Late Employees -->
                <div class="bg-white shadow-sm rounded-lg p-6 border-t-4 border-orange-500">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                        </svg>
                        Sering Terlambat
                    </h3>
                    <div class="space-y-3">
                        @foreach($mostLateEmployees as $idx => $emp)
                        <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-orange-700 bg-white w-6 h-6 rounded-full flex items-center justify-center border border-orange-200 shadow-sm">{{ $idx + 1 }}</span>
                                <div class="font-bold text-gray-800 text-sm">{{ $emp->user->name }}</div>
                            </div>
                            <div class="text-right">
                                <span class="text-lg font-black text-orange-700">{{ $emp->late_count }}</span>
                                <span class="text-[10px] uppercase font-bold text-gray-500">kali</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>


