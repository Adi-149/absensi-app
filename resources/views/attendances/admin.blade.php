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
                                    <th class="px-6 py-3 font-semibold"> Jam Kerja</th>
                                    <th class="px-6 py-3 font-semibold"> IP Address</th>
                                    <th class="px-6 py-3 font-semibold"> Status</th>
                                    <th class="px-6 py-3 font-semibold"> Face Master</th>
                                    <th class="px-6 py-3 font-semibold"> Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-indigo-50 border-b">
                                    <td colspan="11" class="px-6 py-4">
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm font-bold text-indigo-700 uppercase tracking-widest italic">AI Face Recognition Control</span>
                                            <form action="{{ route('attendances.face-train') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-black text-xs hover:bg-indigo-700 shadow-lg transform hover:scale-105 transition-all flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                                                    </svg>
                                                    SYNC MODEL AI (LBPH)
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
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
                                        <td class="px-6 py-3 text-center font-bold text-blue-700">
                                            {{ $attendance->effectiveWorkingHours() }}
                                        </td>
                                        <td class="px-6 py-3 text-xs font-mono text-gray-500">{{ $attendance->ip_address ?? '-' }}</td>
                                        <td class="px-6 py-3">
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap @if($attendance->status === 'hadir') bg-green-100 text-green-800 @elseif($attendance->status === 'sakit') bg-yellow-100 text-yellow-800 @elseif($attendance->status === 'izin') bg-blue-100 text-blue-800 @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($attendance->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            @if($attendance->user->face_master)
                                                <div class="flex items-center justify-center gap-2">
                                                    <img src="{{ asset('storage/' . $attendance->user->face_master) }}" class="w-8 h-8 rounded-full border-2 border-green-500">
                                                    <span class="text-[10px] font-bold text-green-600 uppercase">Registered</span>
                                                </div>
                                            @else
                                                <button onclick="openEnrollModal('{{ $attendance->user->id }}', '{{ $attendance->user->name }}')" class="px-2 py-1 bg-red-100 text-red-700 rounded border border-red-200 text-[10px] font-black hover:bg-red-200 uppercase">Enroll Face</button>
                                            @endif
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
                        <a href="{{ route('attendances.dashboard') }}" class="text-blue-600 hover:underline">Kembali ke Dashboard Admin</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Enroll Face -->
    <div id="enrollModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all">
            <div class="p-6 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="text-xl font-black text-gray-800">Enroll Face: <span id="modalUserName" class="text-blue-600"></span></h3>
                <button onclick="closeEnrollModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-6">
                <div class="relative rounded-xl overflow-hidden bg-black aspect-square mb-4 border-4 border-gray-100 shadow-inner">
                    <video id="enrollVideo" autoplay playsinline class="w-full h-full object-cover" style="transform: scaleX(-1);"></video>
                    <canvas id="enrollCanvas" class="hidden"></canvas>
                    <!-- Overlay Mask -->
                    <div class="absolute inset-0" style="box-shadow: inset 0 0 0 2000px rgba(0,0,0,0.2); pointer-events: none;"></div>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-64 h-64 border-4 border-white border-dashed rounded-full shadow-[0_0_0_2000px_rgba(255,255,255,0.1)]"></div>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mb-6 text-center italic font-medium">Pastikan wajah berada di dalam lingkaran dan pencahayaan terang.</p>
                
                <form id="enrollForm" method="POST">
                    @csrf
                    <input type="hidden" name="image" id="enrollImageInput">
                    <button type="button" onclick="captureEnroll()" class="w-full py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-black rounded-xl hover:from-blue-700 hover:to-blue-800 shadow-xl transform active:scale-95 transition-all uppercase tracking-wider">
                        Ambil Foto Master
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let enrollStream = null;

        function openEnrollModal(userId, userName) {
            document.getElementById('modalUserName').innerText = userName;
            document.getElementById('enrollForm').action = `/attendances/face-enroll/${userId}`;
            document.getElementById('enrollModal').classList.remove('hidden');
            document.getElementById('enrollModal').classList.add('flex');
            startEnrollCamera();
        }

        function closeEnrollModal() {
            document.getElementById('enrollModal').classList.add('hidden');
            document.getElementById('enrollModal').classList.remove('flex');
            if (enrollStream) {
                enrollStream.getTracks().forEach(track => track.stop());
            }
        }

        async function startEnrollCamera() {
            try {
                enrollStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } });
                document.getElementById('enrollVideo').srcObject = enrollStream;
            } catch (err) {
                alert("Gagal mengakses kamera: " + err);
            }
        }

        function captureEnroll() {
            const video = document.getElementById('enrollVideo');
            const canvas = document.getElementById('enrollCanvas');
            const context = canvas.getContext('2d');

            canvas.width = 640;
            canvas.height = 640;
            
            // Crop to square for better AI recognition
            const size = Math.min(video.videoWidth, video.videoHeight);
            const startX = (video.videoWidth - size) / 2;
            const startY = (video.videoHeight - size) / 2;
            
            context.drawImage(video, startX, startY, size, size, 0, 0, 640, 640);
            
            const imageData = canvas.toDataURL('image/png');
            document.getElementById('enrollImageInput').value = imageData;
            
            // Show loading state
            const btn = event.target;
            btn.innerHTML = "Processing...";
            btn.disabled = true;
            
            document.getElementById('enrollForm').submit();
        }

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

