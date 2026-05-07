<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight bg-gradient-to-r from-blue-600 to-blue-700 p-4 rounded-lg">
            {{ __('Detail Permohonan Izin') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Header Info -->
                    <div class="mb-6 pb-6 border-b">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold">{{ $leaveRequest->user->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $leaveRequest->user->email }}</p>
                            </div>
                            <span class="px-4 py-2 rounded-full font-medium text-sm
                                @if($leaveRequest->status === 'pending') bg-orange-100 text-orange-800
                                @elseif($leaveRequest->status === 'approved') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($leaveRequest->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Permohonan</label>
                            <p class="text-lg font-semibold mt-1">{{ ucfirst($leaveRequest->type) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Periode</label>
                            <p class="text-lg font-semibold mt-1">
                                {{ $leaveRequest->start_date->format('d M Y') }} - {{ $leaveRequest->end_date->format('d M Y') }}
                            </p>
                            <p class="text-xs text-gray-600">{{ $leaveRequest->start_date->diffInDays($leaveRequest->end_date) + 1 }} hari</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alasan</label>
                            <p class="text-sm mt-1 p-3 bg-gray-50 rounded">{{ $leaveRequest->reason }}</p>
                        </div>
                        @if($leaveRequest->document_path)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Lampiran</label>
                            <a href="{{ asset('storage/' . $leaveRequest->document_path) }}" target="_blank" class="text-blue-600 hover:underline text-sm mt-1">
                                 Lihat Dokumen
                            </a>
                        </div>
                        @endif
                    </div>

                    @if($leaveRequest->status !== 'pending')
                    <div class="border-t-2 border-gray-200 pt-6 mb-8 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg">
                        <p class="text-sm text-gray-700"><strong class="text-blue-700"> Disetujui oleh:</strong> {{ $leaveRequest->approvedBy?->name }}</p>
                        <p class="text-sm text-gray-700 mt-1"><strong class="text-blue-700"> Tanggal:</strong> {{ $leaveRequest->approved_at?->format('d M Y H:i') }}</p>
                        @if($leaveRequest->admin_note)
                        <div class="mt-4 p-3 bg-white rounded border-l-4 border-blue-500">
                            <p class="text-sm font-bold text-gray-800">Catatan Admin:</p>
                            <p class="text-sm text-gray-700 mt-2">{{ $leaveRequest->admin_note }}</p>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Admin Approval Actions -->
                    @if(Auth::user()->isAdmin() && $leaveRequest->status === 'pending')
                    <div class="border-t-2 border-gray-200 pt-8 mt-8">
                        <h4 class="text-lg font-bold text-gray-900 mb-6"> Approve atau Tolak Permohonan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Approve Form -->
                            <form method="POST" action="{{ route('leaves.approve', $leaveRequest) }}" class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg border-2 border-green-300">
                                @csrf
                                <div class="mb-6">
                                    <label for="admin_note" class="block text-sm font-bold text-gray-800 mb-2"> Catatan (opsional)</label>
                                    <textarea name="admin_note" id="admin_note" rows="3" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all" placeholder="Catatan untuk karyawan..."></textarea>
                                </div>
                                <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-bold rounded-lg hover:from-green-600 hover:to-green-700 shadow-lg transform hover:scale-105 transition-all">
                                     Setujui Permohonan
                                </button>
                            </form>

                            <!-- Reject Form -->
                            <form method="POST" action="{{ route('leaves.reject', $leaveRequest) }}" class="p-6 bg-gradient-to-br from-red-50 to-rose-50 rounded-lg border-2 border-red-300">
                                @csrf
                                <div class="mb-6">
                                    <label for="reject_note" class="block text-sm font-bold text-gray-800 mb-2"> Alasan Penolakan</label>
                                    <textarea name="admin_note" id="reject_note" rows="3" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all" placeholder="Jelaskan alasan penolakan..."></textarea>
                                </div>
                                <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-bold rounded-lg hover:from-red-600 hover:to-red-700 shadow-lg transform hover:scale-105 transition-all" onclick="return confirm(' Yakin ingin menolak permohonan ini?')">
                                     Tolak Permohonan
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif

                    <!-- BackButton -->
                    <div class="mt-8 pt-6 border-t-2 border-gray-200">
                        <a href="{{ Auth::user()->isAdmin() ? route('leaves.admin-list') : route('leaves.index') }}" class="inline-block px-6 py-2 bg-gradient-to-r from-gray-400 to-gray-500 text-white font-bold rounded-lg hover:from-gray-500 hover:to-gray-600 shadow-lg transform hover:scale-105 transition-all">
                             Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


