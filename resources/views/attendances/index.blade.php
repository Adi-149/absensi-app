<x-app-layout>
    <x-slot name="header">
        <div style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); padding: 2rem 1.5rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(30, 64, 175, 0.3);">
            <h2 style="font-size: 2.25rem; font-weight: 800; color: white; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                Absensi Karyawan
            </h2>
            <p style="color: #bfdbfe; margin: 0.5rem 0 0 0; font-size: 0.95rem;">Kelola check-in dan check-out Anda</p>
        </div>
    </x-slot>

    <div style="background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); padding: 2rem 1rem; min-height: 100vh;">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if(session('success'))
                <div style="margin-bottom: 1.5rem; padding: 1rem; background: #dcfce7; border-left: 5px solid #16a34a; border-radius: 0.75rem; color: #166534; font-weight: 500;">{{ session('success') }}</div>
            @endif
            @if(session('warning'))
                <div style="margin-bottom: 1.5rem; padding: 1rem; background: #fef3c7; border-left: 5px solid #ca8a04; border-radius: 0.75rem; color: #b45309; font-weight: 500;">{{ session('warning') }}</div>
            @endif
            @if(session('error'))
                <div style="margin-bottom: 1.5rem; padding: 1rem; background: #fee2e2; border-left: 5px solid #ef4444; border-radius: 0.75rem; color: #991b1b; font-weight: 500;">{{ session('error') }}</div>
            @endif

            <!-- TODAY STATUS CARDS -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div style="background: white; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #3b82f6; box-shadow: 0 10px 25px rgba(0,0,0,0.08); position: relative; overflow: hidden;">
                    <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Tanggal & Waktu</p>
                    <p style="font-size: 1.5rem; font-weight: 800; color: #1f2937; margin: 0;">{{ $today->format('d M Y') }}</p>
                    <p id="realtime-clock" style="font-size: 2.25rem; font-weight: 900; color: #2563eb; margin: 0.5rem 0 0 0; font-family: 'Courier New', Courier, monospace; letter-spacing: 2px;">--:--:--</p>
                </div>

                <div id="status-card" style="background: white; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid {{ $attendanceToday ? '#10b981' : '#6366f1' }}; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                    @if($attendanceToday)
                        <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Status Hari Ini</p>
                        <p id="current-status" style="font-size: 1.75rem; font-weight: 800; color: @if($attendanceToday->status==='hadir') #059669 @elseif($attendanceToday->status==='telat') #b45309 @elseif($attendanceToday->status==='sakit') #ea580c @else #dc2626 @endif; margin: 0;">{{ ucfirst($attendanceToday->status) }}</p>
                    @else
                        <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Jadwal Kerja</p>
                        <p style="font-size: 1.5rem; font-weight: 800; color: #1f2937; margin: 0;">{{ Auth::user()->shift->name ?? 'Shift Pagi' }}</p>
                        <p style="font-size: 0.875rem; color: #4b5563; margin: 0.25rem 0 0 0;">{{ Auth::user()->shift->start_time ?? '07:00' }} - {{ Auth::user()->shift->end_time ?? '16:00' }}</p>
                    @endif
                </div>
                
                <div style="background: white; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #f59e0b; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                    <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Waktu Masuk</p>
                    <p id="display-time-in" style="font-size: 1.75rem; font-weight: 800; color: #1f2937; margin: 0;">{{ $attendanceToday && $attendanceToday->time_in ? $attendanceToday->time_in->format('H:i:s') : 'Belum' }}</p>
                </div>
                <div style="background: white; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #a855f7; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                    <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Waktu Pulang</p>
                    <p id="display-time-out" style="font-size: 1.75rem; font-weight: 800; color: #1f2937; margin: 0;">{{ $attendanceToday && $attendanceToday->time_out ? $attendanceToday->time_out->format('H:i:s') : 'Belum' }}</p>
                </div>
            </div>

            @if(Auth::user()->face_master === null)
                <!-- FACE ENROLLMENT SECTION (FIRST TIME ONLY) -->
                <div id="enrollment-section" style="background: white; padding: 2.5rem; border-radius: 2rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15); margin-bottom: 2rem; border: 4px solid #3b82f6;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div style="width: 80px; height: 80px; background: #dbeafe; color: #1e40af; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width: 40px; height: 40px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h2 style="font-size: 1.75rem; font-weight: 900; color: #1e3a8a; margin-bottom: 0.5rem;">Registrasi Wajah</h2>
                        <p style="color: #64748b; font-weight: 500;">Sistem mendeteksi Anda belum mendaftarkan wajah. Silakan ambil foto master wajah Anda untuk keamanan absensi.</p>
                    </div>

                    <div id="camera-section" style="background: #f8fafc; padding: 1.5rem; border-radius: 1.5rem; border: 2px dashed #cbd5e1; margin-bottom: 2rem; display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                        <div style="position: relative; width: 100%; max-width: 400px; aspect-ratio: 1/1; background: #000; border-radius: 1rem; overflow: hidden; border: 4px solid #fff; shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                            <video id="video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
                            <canvas id="canvas" style="display:none;"></canvas>
                            <!-- Overlay Mask -->
                            <div style="position: absolute; inset: 0; box-shadow: inset 0 0 0 2000px rgba(0,0,0,0.2); pointer-events: none;"></div>
                            <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                                <div style="width: 280px; height: 280px; border: 4px solid white; border-style: dashed; border-radius: 50%; box-shadow: 0 0 0 2000px rgba(255,255,255,0.1); background: transparent;"></div>
                            </div>
                        </div>
                        <p style="font-size: 0.75rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">Posisikan wajah di tengah lingkaran</p>
                    </div>

                    <button type="button" onclick="handleEnrollment()" id="enroll-btn" style="width: 100%; padding: 1.5rem; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; font-weight: 900; font-size: 1.25rem; border-radius: 1rem; border: none; cursor: pointer; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4); transition: all 0.3s; text-transform: uppercase;">
                        Daftarkan Wajah Saya
                    </button>
                </div>
            @else
                <!-- CAMERA PREVIEW SECTION -->
                <div id="camera-section" style="background: white; padding: 1.5rem; border-radius: 1.5rem; box-shadow: 0 15px 35px rgba(0,0,0,0.1); margin-bottom: 2rem; display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin: 0; align-self: flex-start;">Ambil Foto Selfie</h3>
                    <div style="position: relative; width: 100%; max-width: 400px; aspect-ratio: 4/3; background: #000; border-radius: 1rem; overflow: hidden; border: 4px solid #e5e7eb;">
                        <video id="video" width="400" height="300" autoplay style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
                        <canvas id="canvas" width="400" height="300" style="display:none;"></canvas>
                        <div id="camera-status" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-weight: 600; text-align: center; display: none;">
                            <span id="status-text">Mengakses Kamera...</span>
                        </div>
                    </div>
                    <p style="font-size: 0.875rem; color: #6b7280; font-style: italic;">* Pastikan wajah Anda terlihat jelas di dalam kotak.</p>
                </div>

                <!-- CHECK-IN / CHECK-OUT BUTTONS -->
                <div style="background: white; padding: 2rem; border-radius: 1.5rem; box-shadow: 0 15px 35px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin: 0 0 1.5rem 0;">Pilih Aksi Absensi</h3>
                    <div style="display: flex; gap: 1.5rem; justify-content: stretch;">
                        <button type="button" onclick="handleAttendance('checkin')" style="flex: 1; padding: 1.5rem 2rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; font-weight: 800; font-size: 1.2rem; border-radius: 1rem; border: 3px solid #000; cursor: pointer; box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3); transition: all 0.3s; text-transform: uppercase; letter-spacing: 0.05em;">
                            CHECK-IN
                        </button>
                        <button type="button" onclick="handleAttendance('checkout')" style="flex: 1; padding: 1.5rem 2rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; font-weight: 800; font-size: 1.2rem; border-radius: 1rem; border: 3px solid #000; cursor: pointer; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); transition: all 0.3s; text-transform: uppercase; letter-spacing: 0.05em;">
                            CHECK-OUT
                        </button>
                    </div>
                    <div id="reset-face-container" style="display: none; margin-top: 1.5rem; text-align: center; border-top: 1px solid #e5e7eb; padding-top: 1.5rem;">
                        <p style="font-size: 0.875rem; color: #4b5563; margin: 0 0 0.50rem 0; font-weight: 500;">Wajah tidak dikenali atau gaya rambut berubah?</p>
                        <form action="{{ route('attendances.reset-my-face') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mendaftarkan ulang wajah Anda? Master wajah lama Anda akan dihapus.')">
                            @csrf
                            <button type="submit" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #fff; color: #d97706; border: 2px solid #d97706; border-radius: 0.75rem; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width: 18px; height: 18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3 3L20 6" />
                                </svg>
                                Registrasi Ulang Wajah Master
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- ATTENDANCE HISTORY TABLE -->
            <div style="background: white; padding: 2rem; border-radius: 1.5rem; box-shadow: 0 15px 35px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #1f2937; margin: 0 0 1.5rem 0;">Riwayat Absensi</h3>
                <div style="overflow-x: auto; border-radius: 1rem; border: 2px solid #e5e7eb;">
                    <table id="history-table" style="width: 100%; border-collapse: collapse; background: white;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white;">
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af; font-size: 1rem;">Tanggal</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af; font-size: 1rem;">Masuk</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af; font-size: 1rem;">Pulang</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af; font-size: 1rem;">Foto</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af; font-size: 1rem;">Status</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af; font-size: 1rem;">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $idx => $attendance)
                                <tr style="background-color: {{ $idx % 2 === 0 ? 'white' : '#f9fafb' }}; border-bottom: 1px solid #e5e7eb; transition: all 0.3s; hover: background-color: #f0f4f8;">
                                    <td style="padding: 1rem 1.5rem; font-weight: 600; color: #1f2937; border: 1px solid #e5e7eb; font-size: 1rem;">{{ $attendance->attendance_date->format('d M Y') }}</td>
                                    <td style="padding: 1rem 1.5rem; color: #4b5563; border: 1px solid #e5e7eb; font-weight: 500; font-size: 1rem;">{{ $attendance->time_in ? $attendance->time_in->format('H:i:s') : 'Belum' }}</td>
                                    <td style="padding: 1rem 1.5rem; color: #4b5563; border: 1px solid #e5e7eb; font-weight: 500; font-size: 1rem;">{{ $attendance->time_out ? $attendance->time_out->format('H:i:s') : 'Belum' }}</td>
                                    <td style="padding: 1rem 1.5rem; border: 1px solid #e5e7eb;">
                                        <div style="display: flex; gap: 0.5rem;">
                                            @if($attendance->image_in)
                                                <img src="{{ asset('storage/' . $attendance->image_in) }}" title="Selfie Masuk" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                                            @endif
                                            @if($attendance->image_out)
                                                <img src="{{ asset('storage/' . $attendance->image_out) }}" title="Selfie Pulang" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                                            @endif
                                        </div>
                                    </td>
                                    <td style="padding: 1rem 1.5rem; border: 1px solid #e5e7eb; font-size: 1rem;">
                                        @if($attendance->status === 'hadir')
                                            <span style="display: inline-block; padding: 0.5rem 1rem; background-color: #dcfce7; color: #166534; border-radius: 9999px; font-size: 0.875rem; font-weight: 700;">Hadir</span>
                                        @elseif($attendance->status === 'telat')
                                            <span style="display: inline-block; padding: 0.5rem 1rem; background-color: #fed7aa; color: #92400e; border-radius: 9999px; font-size: 0.875rem; font-weight: 700;">Telat</span>
                                        @elseif($attendance->status === 'sakit')
                                            <span style="display: inline-block; padding: 0.5rem 1rem; background-color: #fef3c7; color: #b45309; border-radius: 9999px; font-size: 0.875rem; font-weight: 700;">Sakit</span>
                                        @elseif($attendance->status === 'izin')
                                            <span style="display: inline-block; padding: 0.5rem 1rem; background-color: #dbeafe; color: #1e40af; border-radius: 9999px; font-size: 0.875rem; font-weight: 700;">Izin</span>
                                        @else
                                            <span style="display: inline-block; padding: 0.5rem 1rem; background-color: #fee2e2; color: #991b1b; border-radius: 9999px; font-size: 0.875rem; font-weight: 700;">Alpha</span>
                                        @endif
                                    </td>
                                    <td style="padding: 1rem 1.5rem; color: #6b7280; border: 1px solid #e5e7eb; font-weight: 500; font-size: 1rem;">{{ $attendance->note ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: 2rem 1.5rem; text-align: center; color: #9ca3af; font-weight: 600; border: 1px solid #e5e7eb; font-size: 1rem;">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 1.5rem;">
                    {{ $attendances->links() }}
                </div>
            </div>

            @if(Auth::user()->isAdmin())
                <div style="text-align: center;">
                    <a href="{{ route('attendances.admin') }}" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); color: white; font-weight: 800; font-size: 1.05rem; border-radius: 0.875rem; text-decoration: none; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); border: 2px solid #000; transition: all 0.3s; text-transform: uppercase; letter-spacing: 0.05em;">
                        Laporan Admin
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        let failedAttempts = 0;
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const statusText = document.getElementById('status-text');
        const cameraStatus = document.getElementById('camera-status');
        const clockElement = document.getElementById('realtime-clock');

        // Real-time Clock Implementation
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            clockElement.innerText = `${hours}:${minutes}:${seconds}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Access Camera
        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function(stream) {
                    video.srcObject = stream;
                    video.play();
                })
                .catch(function(err) {
                    console.log("Error accessing camera: " + err);
                    cameraStatus.style.display = 'block';
                    statusText.innerText = "Kamera tidak dapat diakses. Pastikan izin kamera telah diberikan.";
                    statusText.style.color = "#ef4444";
                });
        } else {
            cameraStatus.style.display = 'block';
            statusText.innerText = "Browser Anda tidak mendukung akses kamera.";
        }

        async function handleEnrollment() {
            const btn = document.getElementById('enroll-btn');
            const context = canvas.getContext('2d');
            btn.innerHTML = "Sedang Mendaftarkan...";
            btn.disabled = true;

            // Perbaiki brightness/contrast agar tidak gelap
            context.save();
            context.filter = 'brightness(1.3) contrast(1.2)';
            context.scale(-1, 1);
            context.drawImage(video, -400, 0, 400, 300);
            context.restore();

            const imageData = canvas.toDataURL('image/png');

            try {
                const response = await fetch("{{ route('attendances.face-self-enroll') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ image: imageData })
                });
                let data = {};
                try {
                    data = await response.json();
                } catch (e) {
                    throw new Error('Gagal membaca respon server.');
                }
                if (response.ok && data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    throw new Error(data.message || 'Registrasi wajah gagal. Pastikan wajah jelas dan tidak gelap.');
                }
            } catch (err) {
                Swal.fire('Gagal!', err.message, 'error');
                btn.innerHTML = "Daftarkan Wajah Saya";
                btn.disabled = false;
            }
        }

        async function handleAttendance(type) {
            // Show loading
            Swal.fire({
                title: 'Memproses Absensi...',
                text: 'Harap tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                // Capture image
                const context = canvas.getContext('2d');
                context.save();
                context.filter = 'brightness(1.3) contrast(1.2)';
                context.scale(-1, 1);
                context.drawImage(video, -400, 0, 400, 300);
                context.restore();
                
                const dataURL = canvas.toDataURL('image/png');
                const url = type === 'checkin' ? "{{ route('attendances.checkin') }}" : "{{ route('attendances.checkout') }}";

                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ image: dataURL })
                });

                let data = {};
                try {
                    data = await response.json();
                } catch (e) {
                    throw new Error('Gagal membaca respon server.');
                }

                if (response.ok && data.success) {
                    failedAttempts = 0; // Reset counter on success
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        timer: 3000,
                        timerProgressBar: true
                    });

                    // Dynamic UI Updates
                    if (type === 'checkin') {
                        document.getElementById('display-time-in').innerText = data.time_in;
                        
                        // Update status card
                        const statusCard = document.getElementById('status-card');
                        statusCard.style.borderLeftColor = '#10b981';
                        statusCard.innerHTML = `
                            <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Status Hari Ini</p>
                            <p id="current-status" style="font-size: 1.75rem; font-weight: 800; margin: 0;">${data.status.charAt(0).toUpperCase() + data.status.slice(1)}</p>
                        `;
                        
                        const statusEl = document.getElementById('current-status');
                        if (data.status === 'hadir') statusEl.style.color = '#059669';
                        else if (data.status === 'telat') statusEl.style.color = '#b45309';
                        else statusEl.style.color = '#dc2626';
                    } else {
                        document.getElementById('display-time-out').innerText = data.time_out;
                    }
                } else {
                    failedAttempts++;
                    if (failedAttempts >= 2) {
                        const resetContainer = document.getElementById('reset-face-container');
                        if (resetContainer) {
                            resetContainer.style.display = 'block';
                            resetContainer.scrollIntoView({ behavior: 'smooth' });
                        }
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message || 'Absensi gagal. Pastikan wajah jelas dan tidak gelap.'
                    });
                }
            } catch (error) {
                console.error(error);
                failedAttempts++;
                if (failedAttempts >= 2) {
                    const resetContainer = document.getElementById('reset-face-container');
                    if (resetContainer) {
                        resetContainer.style.display = 'block';
                        resetContainer.scrollIntoView({ behavior: 'smooth' });
                    }
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Sistem',
                    text: error.message || 'Terjadi kesalahan saat menghubungi server.'
                });
            }
        }
    </script>
</x-app-layout>

