<x-app-layout>
    <x-slot name="header">
        <div style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); padding: 2rem 1.5rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(30, 64, 175, 0.3);">
            <h2 style="font-size: 2.25rem; font-weight: 800; color: white; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                Tambah Shift Baru
            </h2>
        </div>
    </x-slot>

    <div style="background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); padding: 2rem 1rem; min-height: 100vh;">
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="background: white; padding: 2.5rem; border-radius: 1.5rem; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                <form action="{{ route('shifts.store') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">Nama Shift</label>
                        <input type="text" name="name" required placeholder="Contoh: Shift Pagi" style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.75rem; focus: border-blue-500;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div>
                            <label style="display: block; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">Jam Masuk</label>
                            <input type="time" name="start_time" required style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.75rem;">
                        </div>
                        <div>
                            <label style="display: block; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">Jam Pulang</label>
                            <input type="time" name="end_time" required style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.75rem;">
                        </div>
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <label style="display: block; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">Batas Telat (Optional)</label>
                        <input type="time" name="late_threshold" style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.75rem;">
                        <p style="font-size: 0.825rem; color: #6b7280; margin-top: 0.5rem;">* Kosongkan jika sama dengan jam masuk.</p>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" style="flex: 2; padding: 1rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; font-weight: 800; border-radius: 0.75rem; border: 2px solid #000; cursor: pointer; transition: all 0.3s;">
                            SIMPAN SHIFT
                        </button>
                        <a href="{{ route('shifts.index') }}" style="flex: 1; padding: 1rem; background: #f3f4f6; color: #374151; font-weight: 700; border-radius: 0.75rem; border: 2px solid #d1d5db; text-align: center; text-decoration: none;">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
