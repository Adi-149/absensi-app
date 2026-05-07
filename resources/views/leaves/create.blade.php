<x-app-layout>
    <x-slot name="header">
        <div style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); padding: 2rem 1.5rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(30, 64, 175, 0.3);">
            <h2 style="font-size: 2.25rem; font-weight: 800; color: white; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                Ajukan Permohonan Izin/Sakit
            </h2>
            <p style="color: #bfdbfe; margin: 0.5rem 0 0 0; font-size: 0.95rem;">Isi form dengan lengkap dan benar</p>
        </div>
    </x-slot>

    <div style="background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); padding: 2rem 1rem; min-height: 100vh;">
        <div style="max-width: 900px; margin: 0 auto;">
            <div style="background: white; border-radius: 1.5rem; box-shadow: 0 20px 50px rgba(0,0,0,0.12); overflow: hidden;">
                <div style="padding: 3rem 2rem;">
                    @if($errors->any())
                        <div style="margin-bottom: 2rem; padding: 1.5rem; background: #fee2e2; border-left: 5px solid #ef4444; border-radius: 0.75rem;">
                            <p style="font-weight: 700; color: #991b1b; margin: 0 0 1rem 0; font-size: 1.125rem;">Terjadi Kesalahan:</p>
                            <ul style="margin: 0; padding-left: 1.5rem; color: #991b1b;">
                                @foreach($errors->all() as $error)
                                    <li style="margin-bottom: 0.5rem;">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('leaves.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Type Field -->
                        <div style="margin-bottom: 2rem; padding: 1.75rem; background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%); border: 2px solid #bfdbfe; border-radius: 1.25rem;">
                            <label for="type" style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 0.75rem; font-size: 1rem;">Jenis Permohonan</label>
                            <select name="type" id="type" style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #bfdbfe; border-radius: 0.75rem; font-size: 1rem; background: white; color: #1f2937; font-weight: 500; transition: all 0.3s; cursor: pointer;" required onchange="this.style.borderColor='#3b82f6'; updateMaxDate()">
                                <option value="">-- Pilih Jenis Permohonan --</option>
                                <option value="sakit">Sakit (Maks 7 hari)</option>
                                <option value="izin">Izin (Unlimited)</option>
                                <option value="cuti">Cuti (Maks 3 hari)</option>
                            </select>
                            @error('type')
                                <p style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date Fields Row -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                            <!-- Start Date -->
                            <div style="padding: 1.75rem; background: linear-gradient(135deg, #fff7ed 0%, #fef3c7 100%); border: 2px solid #fed7aa; border-radius: 1.25rem;">
                                <label for="start_date" style="display: block; font-weight: 700; color: #b45309; margin-bottom: 0.75rem; font-size: 1rem;">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #fed7aa; border-radius: 0.75rem; font-size: 1rem; background: white; color: #1f2937; font-weight: 500; transition: all 0.3s;" required onchange="updateMaxDate()">
                                @error('start_date')
                                    <p style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- End Date -->
                            <div style="padding: 1.75rem; background: linear-gradient(135deg, #f0fdf4 0%, #dbeafe 100%); border: 2px solid #86efac; border-radius: 1.25rem;">
                                <label for="end_date" style="display: block; font-weight: 700; color: #166534; margin-bottom: 0.75rem; font-size: 1rem;">Tanggal Selesai</label>
                                <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}" style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #86efac; border-radius: 0.75rem; font-size: 1rem; background: white; color: #1f2937; font-weight: 500; transition: all 0.3s;" required onchange="calculateDuration()">
                                @error('end_date')
                                    <p style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Duration Display -->
                        <div style="margin-bottom: 2rem; padding: 1rem 1.5rem; background: linear-gradient(135deg, #e0e7ff 0%, #f3e8ff 100%); border: 2px solid #c4b5fd; border-radius: 1.25rem; display: none;" id="durationInfo">
                            <p style="margin: 0; font-weight: 700; color: #6b21a8; font-size: 0.95rem;">
                                <span id="durationText">-</span>
                            </p>
                        </div>

                        <!-- Reason Field -->
                        <div style="margin-bottom: 2rem; padding: 1.75rem; background: linear-gradient(135deg, #fce7f3 0%, #fecdd3 100%); border: 2px solid #fbcfe8; border-radius: 1.25rem;">
                            <label for="reason" style="display: block; font-weight: 700; color: #be185d; margin-bottom: 0.75rem; font-size: 1rem;">Alasan/Keterangan</label>
                            <textarea name="reason" id="reason" rows="5" style="width: 100%; padding: 1rem; border: 2px solid #fbcfe8; border-radius: 0.75rem; font-size: 1rem; background: white; color: #1f2937; font-weight: 500; font-family: inherit; transition: all 0.3s;" placeholder="Jelaskan alasan izin/sakit Anda (minimal 10 karakter)..." required>{{ old('reason') }}</textarea>
                            <p style="color: #831843; font-size: 0.875rem; margin-top: 0.5rem; font-weight: 500;">Minimal 10 karakter diperlukan</p>
                            @error('reason')
                                <p style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Document Upload -->
                        <div style="margin-bottom: 2.5rem; padding: 1.75rem; background: linear-gradient(135deg, #f3e8ff 0%, #ede9fe 100%); border: 2px dashed #d8b4fe; border-radius: 1.25rem;">
                            <label for="document" style="display: block; font-weight: 700; color: #6b21a8; margin-bottom: 0.75rem; font-size: 1rem;">Lampiran (Surat Keterangan)</label>
                            <input type="file" name="document" id="document" accept=".pdf,.jpg,.jpeg,.png" style="width: 100%; padding: 0.875rem 1rem; border: 2px solid #d8b4fe; border-radius: 0.75rem; font-size: 0.95rem; background: white; color: #1f2937; font-weight: 500; cursor: pointer; transition: all 0.3s;">
                            <p style="color: #6b21a8; font-size: 0.875rem; margin-top: 0.5rem; font-weight: 500;">Format: PDF, JPG, PNG | Ukuran maks: 2MB | Optional</p>
                            @error('document')
                                <p style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div style="display: flex; gap: 1rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                            <button type="submit" style="flex: 1; padding: 1.25rem 2rem; background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); color: white; font-weight: 800; font-size: 1.1rem; border-radius: 0.875rem; border: 3px solid #000; cursor: pointer; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); transition: all 0.3s; text-transform: uppercase; letter-spacing: 0.05em;">
                                Ajukan Permohonan
                            </button>
                            <a href="{{ route('leaves.index') }}" style="flex: 1; padding: 1.25rem 2rem; background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%); color: white; font-weight: 800; font-size: 1.1rem; border-radius: 0.875rem; border: 3px solid #000; cursor: pointer; box-shadow: 0 10px 25px rgba(107, 114, 128, 0.3); transition: all 0.3s; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                                Batal
                            </a>
                        </div>
                    </form>

                    <script>
                        function updateMaxDate() {
                            const typeSelect = document.getElementById('type');
                            const startDateInput = document.getElementById('start_date');
                            const endDateInput = document.getElementById('end_date');
                            const durationInfo = document.getElementById('durationInfo');

                            if (!startDateInput.value) return;

                            const startDate = new Date(startDateInput.value);
                            let maxDate = new Date(startDate);

                            // Set maksimal durasi berdasarkan tipe
                            if (typeSelect.value === 'sakit') {
                                maxDate.setDate(maxDate.getDate() + 6); // 7 hari termasuk hari pertama
                            } else if (typeSelect.value === 'cuti') {
                                maxDate.setDate(maxDate.getDate() + 2); // 3 hari termasuk hari pertama
                            } else if (typeSelect.value === 'izin') {
                                maxDate.setDate(maxDate.getDate() + 365); // 1 tahun ke depan
                            }

                            const maxDateStr = maxDate.toISOString().split('T')[0];
                            endDateInput.setAttribute('max', maxDateStr);

                            calculateDuration();
                        }

                        function calculateDuration() {
                            const startDateInput = document.getElementById('start_date');
                            const endDateInput = document.getElementById('end_date');
                            const typeSelect = document.getElementById('type');
                            const durationInfo = document.getElementById('durationInfo');
                            const durationText = document.getElementById('durationText');

                            if (!startDateInput.value || !endDateInput.value) {
                                durationInfo.style.display = 'none';
                                return;
                            }

                            const startDate = new Date(startDateInput.value);
                            const endDate = new Date(endDateInput.value);
                            const diffTime = Math.abs(endDate - startDate);
                            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                            let maxAllowed = 999;
                            if (typeSelect.value === 'sakit') {
                                maxAllowed = 7;
                            } else if (typeSelect.value === 'cuti') {
                                maxAllowed = 3;
                            }

                            if (diffDays > maxAllowed && typeSelect.value !== 'izin') {
                                durationText.innerHTML = `<span style="color: #dc2626;">❌ Durasi ${diffDays} hari melebihi batas maksimal ${maxAllowed} hari untuk ${typeSelect.value}</span>`;
                                durationInfo.style.background = '#fee2e2';
                                durationInfo.style.borderColor = '#fca5a5';
                            } else {
                                durationText.innerHTML = `✓ Total: ${diffDays} hari`;
                                durationInfo.style.background = 'linear-gradient(135deg, #dcfce7 0%, #e6ffed 100%)';
                                durationInfo.style.borderColor = '#86efac';
                                durationText.style.color = '#166534';
                            }

                            durationInfo.style.display = 'block';
                        }

                        // Initialize on page load
                        document.addEventListener('DOMContentLoaded', function() {
                            const startDateInput = document.getElementById('start_date');
                            if (startDateInput.value) {
                                updateMaxDate();
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


