<x-app-layout>
    <x-slot name="header">
        <div style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); padding: 2rem 1.5rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(30, 64, 175, 0.3);">
            <h2 style="font-size: 2.25rem; font-weight: 800; color: white; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                Kelola Shift Kerja
            </h2>
            <p style="color: #bfdbfe; margin: 0.5rem 0 0 0; font-size: 0.95rem;">Atur jam masuk, jam pulang, dan batas keterlambatan</p>
        </div>
    </x-slot>

    <div style="background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); padding: 2rem 1rem; min-height: 100vh;">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if(session('success'))
                <div style="margin-bottom: 1.5rem; padding: 1rem; background: #dcfce7; border-left: 5px solid #16a34a; border-radius: 0.75rem; color: #166534; font-weight: 500;">{{ session('success') }}</div>
            @endif

            <div style="background: white; padding: 2rem; border-radius: 1.5rem; box-shadow: 0 15px 35px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h3 style="font-size: 1.5rem; font-weight: 800; color: #1f2937; margin: 0;">Daftar Shift</h3>
                    <a href="{{ route('shifts.create') }}" style="display: inline-block; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); color: white; font-weight: 700; border-radius: 0.75rem; text-decoration: none; box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3); border: 2px solid #000; transition: all 0.3s;">
                        + Tambah Shift
                    </a>
                </div>

                <div style="overflow-x: auto; border-radius: 1rem; border: 2px solid #e5e7eb;">
                    <table style="width: 100%; border-collapse: collapse; background: white;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white;">
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af;">Nama Shift</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af;">Jam Masuk</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af;">Jam Pulang</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: left; font-weight: 700; border: 1px solid #1e40af;">Batas Telat</th>
                                <th style="padding: 1.25rem 1.5rem; text-align: center; font-weight: 700; border: 1px solid #1e40af;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($shifts as $shift)
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 1rem 1.5rem; font-weight: 600; color: #1f2937; border: 1px solid #e5e7eb;">{{ $shift->name }}</td>
                                    <td style="padding: 1rem 1.5rem; color: #4b5563; border: 1px solid #e5e7eb;">{{ $shift->start_time }}</td>
                                    <td style="padding: 1rem 1.5rem; color: #4b5563; border: 1px solid #e5e7eb;">{{ $shift->end_time }}</td>
                                    <td style="padding: 1rem 1.5rem; color: #b45309; font-weight: 600; border: 1px solid #e5e7eb;">{{ $shift->late_threshold ?? '-' }}</td>
                                    <td style="padding: 1rem 1.5rem; text-align: center; border: 1px solid #e5e7eb;">
                                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                            <a href="{{ route('shifts.edit', $shift) }}" style="padding: 0.5rem 1rem; background: #fef3c7; color: #92400e; border-radius: 0.5rem; text-decoration: none; font-weight: 700; border: 2px solid #92400e; font-size: 0.875rem;">Edit</a>
                                            <form action="{{ route('shifts.destroy', $shift) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus shift ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="padding: 0.5rem 1rem; background: #fee2e2; color: #991b1b; border-radius: 0.5rem; font-weight: 700; border: 2px solid #991b1b; font-size: 0.875rem; cursor: pointer;">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
