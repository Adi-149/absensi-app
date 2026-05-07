<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight bg-gradient-to-r from-indigo-600 to-purple-700 p-4 rounded-lg">
            {{ __('Daftar Permohonan Izin (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded-lg font-medium">
                     {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 grid grid-cols-3 gap-4">
                <div class="p-4 bg-gradient-to-br from-orange-50 to-amber-50 rounded-lg border-l-4 border-orange-500">
                    <p class="text-xs font-bold text-orange-700 uppercase tracking-wider">Menunggu Review</p>
                    <p class="text-3xl font-bold text-orange-900 mt-1">{{ \App\Models\LeaveRequest::where('status', 'pending')->count() }}</p>
                </div>
                <div class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg border-l-4 border-green-500">
                    <p class="text-xs font-bold text-green-700 uppercase tracking-wider">Disetujui</p>
                    <p class="text-3xl font-bold text-green-900 mt-1">{{ \App\Models\LeaveRequest::where('status', 'approved')->count() }}</p>
                </div>
                <div class="p-4 bg-gradient-to-br from-red-50 to-rose-50 rounded-lg border-l-4 border-red-500">
                    <p class="text-xs font-bold text-red-700 uppercase tracking-wider">Ditolak</p>
                    <p class="text-3xl font-bold text-red-900 mt-1">{{ \App\Models\LeaveRequest::where('status', 'rejected')->count() }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border-t-4 border-indigo-600">
                <div class="p-8 bg-white">
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full border-collapse">
                            <thead>
                                <tr class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white text-left">
                                    <th class="px-6 py-3 font-semibold"> Nama Karyawan</th>
                                    <th class="px-6 py-3 font-semibold"> Jenis</th>
                                    <th class="px-6 py-3 font-semibold"> Periode</th>
                                    <th class="px-6 py-3 font-semibold"> Alasan</th>
                                    <th class="px-6 py-3 font-semibold"> Status</th>
                                    <th class="px-6 py-3 font-semibold"> Dibuat</th>
                                    <th class="px-6 py-3 font-semibold"> Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leaveRequests as $idx => $leave)
                                    <tr class="border-b {{ $leave->status === 'pending' ? 'bg-orange-50 border-l-4 border-orange-500' : ($idx % 2 === 0 ? 'bg-white' : 'bg-gray-50') }} hover:bg-blue-50 transition-colors">
                                        <td class="px-6 py-3 font-bold text-gray-900">{{ $leave->user->name }}</td>
                                        <td class="px-6 py-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap
                                                @if($leave->type === 'sakit') bg-yellow-100 text-yellow-800
                                                @elseif($leave->type === 'izin') bg-blue-100 text-blue-800
                                                @else bg-purple-100 text-purple-800
                                                @endif">
                                                @if($leave->type === 'sakit')  Sakit
                                                @elseif($leave->type === 'izin')  Izin
                                                @else  Cuti
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 text-sm text-gray-900">
                                            <div class="font-medium">{{ $leave->start_date->format('d M Y') }} - {{ $leave->end_date->format('d M Y') }}</div>
                                            <div class="text-xs text-gray-600 font-semibold mt-1">({{ $leave->start_date->diffInDays($leave->end_date) + 1 }} hari)</div>
                                        </td>
                                        <td class="px-6 py-3 text-sm text-gray-700">{{ Str::limit($leave->reason, 25) }}</td>
                                        <td class="px-6 py-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap
                                                @if($leave->status === 'pending') bg-orange-100 text-orange-800
                                                @elseif($leave->status === 'approved') bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                                @if($leave->status === 'pending')  Pending
                                                @elseif($leave->status === 'approved')  Approved
                                                @else  Rejected
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 text-sm text-gray-600">{{ $leave->created_at->format('d M, H:i') }}</td>
                                        <td class="px-6 py-3">
                                            <a href="{{ route('leaves.show', $leave) }}" class="text-blue-600 hover:bg-blue-50 font-bold px-3 py-1 rounded transition-colors">
                                                {{ $leave->status === 'pending' ? ' Review' : ' Lihat' }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-6 py-6 text-center text-gray-500 font-medium" colspan="7">
                                             Tidak ada permohonan izin.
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


