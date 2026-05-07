<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Permohonan Izin/Sakit') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 relative">
                <a href="{{ route('leaves.create') }}" style="display:inline-flex; align-items:center; justify-content:center; width:fit-content; padding:0.9rem 1.2rem; background:linear-gradient(90deg, #16a34a, #059669); color:#000000 !important; font-weight:800; font-size:1rem; border-radius:0.75rem; box-shadow:0 12px 20px rgba(0,0,0,0.25); border:3px solid #000000; text-decoration:none; position:relative; z-index:100; min-height:48px; margin:0.5rem;">
                    <span style="display:inline-flex; align-items:center; gap:0.5rem; color:#000000 !important;">Ajukan Permohonan Baru</span>
                </a>
            </div>
            <!-- Sticky versi mobile/desktop sebagai backup untuk selalu terlihat -->
            <div style="position:fixed; bottom:1.25rem; right:1.25rem; z-index:99999;">
                <a href="{{ route('leaves.create') }}" style="display:inline-flex; align-items:center; justify-content:center; min-width:220px; min-height:48px; padding:0.85rem 1.15rem; background:linear-gradient(90deg, #059669, #10b981); color:#000000 !important; font-weight:800; font-size:0.95rem; border-radius:9999px; box-shadow:0 12px 24px rgba(0,0,0,0.3); border:3px solid #000000; text-decoration:none; margin:0.5rem;">
                     Ajukan Izin/Sakit
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded-lg font-medium">
                     {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Daftar Permohonan Anda</h3>
                    <div class="overflow-x-auto rounded-lg border border-gray-300 shadow-sm" style="box-shadow: 0 8px 16px rgba(0,0,0,0.08);">
                        <table class="min-w-full border-collapse" style="width: 100%; border: 1px solid #e5e7eb; background: white;">
                            <thead>
                                <tr style="background: linear-gradient(90deg, #2563eb, #1d4ed8); color: white;">
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; border: 1px solid #1e40af;">Jenis</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; border: 1px solid #1e40af;">Periode</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; border: 1px solid #1e40af;">Alasan</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; border: 1px solid #1e40af;">Status</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; border: 1px solid #1e40af;">Dibuat</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-weight: 600; border: 1px solid #1e40af;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leaveRequests as $idx => $leave)
                                    <tr class="border-b {{ $idx % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50 transition-colors">
                                        <td class="px-6 py-3">
                                            <span class="px-3 py-1 rounded-full text-sm font-bold whitespace-nowrap
                                                @if($leave->type === 'sakit') bg-yellow-100 text-yellow-800
                                                @elseif($leave->type === 'izin') bg-blue-100 text-blue-800
                                                @else bg-purple-100 text-purple-800
                                                @endif">
                                                {{ ucfirst($leave->type) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 text-sm font-medium text-gray-900">
                                            {{ $leave->start_date->format('d M Y') }} - {{ $leave->end_date->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-3 text-sm text-gray-700">{{ Str::limit($leave->reason, 30) }}</td>
                                        <td class="px-6 py-3">
                                            <span class="px-3 py-1 rounded-full text-sm font-bold whitespace-nowrap
                                                @if($leave->status === 'pending') bg-orange-100 text-orange-800
                                                @elseif($leave->status === 'approved') bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                                {{ ucfirst($leave->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 text-sm text-gray-600">{{ $leave->created_at->format('d M H:i') }}</td>
                                        <td class="px-6 py-3">
                                            <a href="{{ route('leaves.show', $leave) }}" class="text-blue-600 hover:bg-blue-50 font-bold px-3 py-1 rounded transition-colors">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-6 py-6 text-center text-gray-500 font-medium" colspan="6">
                                            Belum ada permohonan izin.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $leaveRequests->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


