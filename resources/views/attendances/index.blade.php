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
                <div style="background: white; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #3b82f6; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                    <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Tanggal Hari Ini</p>
                    <p style="font-size: 1.75rem; font-weight: 800; color: #1f2937; margin: 0;">{{ $today->format('d M Y') }}</p>
                </div>

                @if($attendanceToday)
                    <div style="background: white; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #10b981; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                        <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Status</p>
                        <p style="font-size: 1.75rem; font-weight: 800; color: @if($attendanceToday->status==='hadir') #059669 @elseif($attendanceToday->status==='telat') #b45309 @elseif($attendanceToday->status==='sakit') #ea580c @else #dc2626 @endif; margin: 0;">{{ ucfirst($attendanceToday->status) }}</p>
                    </div>
                    <div style="background: white; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #f59e0b; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                        <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Waktu Masuk</p>
                        <p style="font-size: 1.75rem; font-weight: 800; color: #1f2937; margin: 0;">{{ $attendanceToday->time_in ? $attendanceToday->time_in->format('H:i:s') : 'Belum' }}</p>
                    </div>
                    <div style="background: white; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #a855f7; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                        <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.5rem 0; font-weight: 600;">Waktu Pulang</p>
                        <p style="font-size: 1.75rem; font-weight: 800; color: #1f2937; margin: 0;">{{ $attendanceToday->time_out ? $attendanceToday->time_out->format('H:i:s') : 'Belum' }}</p>
                    </div>
                @else
                    <div style="grid-column: 1 / -1; background: #fef3c7; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #ca8a04;">
                        <p style="color: #b45309; font-weight: 600; margin: 0; font-size: 1.05rem;">Belum ada absensi untuk hari ini. Silakan lakukan check-in terlebih dahulu.</p>
                    </div>
                @endif
            </div>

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
                <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin: 0 0 1.5rem 0;">Tombol Check-in / Check-out</h3>
                <div style="display: flex; gap: 1.5rem; justify-content: stretch;">
                    <form id="checkin-form" action="{{ route('attendances.checkin') }}" method="POST" style="flex: 1;">
                        @csrf
                        <input type="hidden" name="image" id="checkin-image">
                        <button type="button" onclick="handleAttendance('checkin')" style="width: 100%; padding: 1.5rem 2rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; font-weight: 800; font-size: 1.2rem; border-radius: 1rem; border: 3px solid #000; cursor: pointer; box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3); transition: all 0.3s; text-transform: uppercase; letter-spacing: 0.05em;">
                            CHECK-IN
                        </button>
                    </form>
                    <form id="checkout-form" action="{{ route('attendances.checkout') }}" method="POST" style="flex: 1;">
                        @csrf
                        <input type="hidden" name="image" id="checkout-image">
                        <button type="button" onclick="handleAttendance('checkout')" style="width: 100%; padding: 1.5rem 2rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; font-weight: 800; font-size: 1.2rem; border-radius: 1rem; border: 3px solid #000; cursor: pointer; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); transition: all 0.3s; text-transform: uppercase; letter-spacing: 0.05em;">
                            CHECK-OUT
                        </button>
                    </form>
                </div>
            </div>

            <!-- ATTENDANCE HISTORY TABLE -->
            <div style="background: white; padding: 2rem; border-radius: 1.5rem; box-shadow: 0 15px 35px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #1f2937; margin: 0 0 1.5rem 0;">Riwayat Absensi</h3>
                <div style="overflow-x: auto; border-radius: 1rem; border: 2px solid #e5e7eb;">
                    <table style="width: 100%; border-collapse: collapse; background: white;">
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
                                    <td colspan="5" style="padding: 2rem 1.5rem; text-align: center; color: #9ca3af; font-weight: 600; border: 1px solid #e5e7eb; font-size: 1rem;">Tidak ada data.</td>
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
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const statusText = document.getElementById('status-text');
        const cameraStatus = document.getElementById('camera-status');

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

        function handleAttendance(type) {
            // Capture image
            const context = canvas.getContext('2d');
            
            // Mirror the capture to match the preview
            context.save();
            context.scale(-1, 1);
            context.drawImage(video, -400, 0, 400, 300);
            context.restore();
            
            const dataURL = canvas.toDataURL('image/png');

            if (type === 'checkin') {
                document.getElementById('checkin-image').value = dataURL;
                document.getElementById('checkin-form').submit();
            } else if (type === 'checkout') {
                document.getElementById('checkout-image').value = dataURL;
                document.getElementById('checkout-form').submit();
            }
        }
    </script>
</x-app-layout>

