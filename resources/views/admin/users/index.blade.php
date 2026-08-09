<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Karyawan & Wajah') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-t-4 border-indigo-600">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h3 class="text-2xl font-black text-gray-900">Daftar Karyawan</h3>
                            <p class="text-sm text-gray-500 font-medium">Kelola data profil dan verifikasi wajah karyawan.</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <form action="{{ route('attendances.face-train') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold text-xs hover:bg-indigo-700 shadow-md transform hover:scale-105 transition-all flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3 3L20 6" />
                                    </svg>
                                    SYNC MODEL AI
                                </button>
                            </form>
                            <div class="px-4 py-2 bg-indigo-50 rounded-xl border border-indigo-100">
                                <span class="text-indigo-700 font-black">{{ $users->count() }}</span>
                                <span class="text-indigo-600 text-xs font-bold uppercase ml-1">Karyawan Terdaftar</span>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-gray-100 shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50 text-left">
                                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-widest">Karyawan</th>
                                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-widest">Email</th>
                                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-widest">Shift</th>
                                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-widest">Status Wajah</th>
                                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-widest text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach($users as $user)
                                <tr class="hover:bg-indigo-50/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-900">{{ $user->name }}</div>
                                                <div class="text-xs text-gray-400 font-medium">ID: #{{ $user->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-black uppercase">
                                            {{ $user->shift->name ?? 'Default' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($user->face_master)
                                            <span class="flex items-center gap-1.5 text-green-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="text-xs font-black uppercase">Terverifikasi</span>
                                            </span>
                                        @else
                                            <span class="flex items-center gap-1.5 text-red-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="text-xs font-black uppercase">Belum Ada Wajah</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end gap-2">
                                            <!-- Tombol Edit & Enroll Wajah -->
                                            <button onclick="openEditModal({{ $user->id }})" title="Edit Karyawan" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            @if($user->face_master)
                                            <form action="{{ route('users.reset-face', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin me-reset data wajah karyawan ini?')">
                                                @csrf
                                                <button type="submit" title="Hapus Wajah" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-600 hover:text-white transition-all shadow-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                            @endif
                                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus karyawan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Edit Modal Per Karyawan -->
                                        <div id="edit-modal-{{ $user->id }}" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all">
                                            <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full overflow-hidden text-left transform scale-95 transition-all max-h-[90vh] flex flex-col">
                                                <div class="px-6 py-4 bg-indigo-600 text-white flex justify-between items-center flex-shrink-0">
                                                    <h3 class="font-bold text-lg">📝 Edit Karyawan & Sampel Wajah</h3>
                                                    <button onclick="closeEditModal({{ $user->id }})" class="text-white hover:text-indigo-200 text-xl font-bold">✕</button>
                                                </div>
                                                <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5 overflow-y-auto flex-1">
                                                    @csrf
                                                    @method('PUT')
                                                    
                                                    <!-- Data Diri -->
                                                    <div class="grid grid-cols-3 gap-4">
                                                        <div>
                                                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Nama Lengkap</label>
                                                            <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Alamat Email</label>
                                                            <input type="email" name="email" value="{{ $user->email }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Shift Kerja</label>
                                                            <select name="shift_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                                <option value="">Default (Tanpa Shift)</option>
                                                                @foreach($shifts as $shift)
                                                                    <option value="{{ $shift->id }}" {{ $user->shift_id == $shift->id ? 'selected' : '' }}>{{ $shift->name }} ({{ $shift->working_hours }})</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- Upload Wajah Manual secara Horizontal -->
                                                    <div class="pt-4 border-t border-gray-100">
                                                        <h4 class="text-xs font-black uppercase tracking-wider text-indigo-700 mb-4">Upload 5 Sampel Wajah (Horizontal Grid)</h4>
                                                        
                                                        <div class="grid grid-cols-5 gap-4">
                                                            @php
                                                                $poses = [
                                                                    1 => ['label' => '1. Lurus (😐)', 'emoji' => '😐'],
                                                                    2 => ['label' => '2. Kanan (↗️)', 'emoji' => '↗️'],
                                                                    3 => ['label' => '3. Kiri (↖️)', 'emoji' => '↖️'],
                                                                    4 => ['label' => '4. Senyum (😊)', 'emoji' => '😊'],
                                                                    5 => ['label' => '5. Menunduk / Mendongak (↕️)', 'emoji' => '↕️'],
                                                                ];
                                                            @endphp

                                                            @for($i = 1; $i <= 5; $i++)
                                                            @php
                                                                $imageExists = false;
                                                                $imagePath = "faces/user_{$user->id}/sample_{$i}.png";
                                                                if($user->face_master && \Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath)) {
                                                                    $imageExists = true;
                                                                }
                                                            @endphp
                                                            <div class="flex flex-col items-center bg-gray-50 p-3 rounded-xl border border-gray-200">
                                                                <span class="text-[10px] font-bold text-gray-500 mb-2 truncate w-full text-center">{{ $poses[$i]['label'] }}</span>
                                                                
                                                                <!-- Preview Container (Peek) -->
                                                                <div class="w-full aspect-square bg-gray-200 rounded-lg flex items-center justify-center overflow-hidden mb-2 border border-gray-300 relative group">
                                                                    @if($imageExists)
                                                                        <img id="peek-{{ $user->id }}-{{ $i }}" src="{{ asset('storage/' . $imagePath) }}?v={{ time() }}" class="w-full h-full object-cover">
                                                                    @else
                                                                        <div id="placeholder-{{ $user->id }}-{{ $i }}" class="text-2xl opacity-60">{{ $poses[$i]['emoji'] }}</div>
                                                                        <img id="peek-{{ $user->id }}-{{ $i }}" class="w-full h-full object-cover hidden">
                                                                    @endif
                                                                </div>

                                                                <!-- Input File Styled -->
                                                                <label class="w-full py-1.5 px-2 bg-white border border-gray-300 rounded-md text-[10px] font-bold text-gray-700 hover:bg-gray-100 text-center cursor-pointer truncate">
                                                                    📎 {{ $imageExists ? 'Ganti Foto' : 'Pilih Foto' }}
                                                                    <input type="file" name="face_{{ $i }}" accept="image/*" class="hidden" 
                                                                           onchange="previewImage(this, 'peek-{{ $user->id }}-{{ $i }}', 'placeholder-{{ $user->id }}-{{ $i }}')">
                                                                </label>
                                                            </div>
                                                            @endfor
                                                        </div>

                                                        <p class="text-[10px] text-gray-400 mt-3 italic">* Unggah file gambar berkualitas jelas. Jangan lupa klik tombol SYNC MODEL AI setelah menyimpan perubahan.</p>
                                                    </div>

                                                    <div class="pt-4 border-t border-gray-100 flex justify-end gap-2">
                                                        <button type="button" onclick="closeEditModal({{ $user->id }})" class="py-2.5 px-5 border border-gray-300 rounded-lg text-sm font-bold text-gray-600 hover:bg-gray-100 transition-all">Batal</button>
                                                        <button type="submit" class="py-2.5 px-6 bg-indigo-600 text-white rounded-lg text-sm font-bold hover:bg-indigo-700 transition-all shadow-md">
                                                            💾 Simpan Perubahan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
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
    </div>

    <!-- JS Helper for Modals -->
    <script>
        function openEditModal(userId) {
            const modal = document.getElementById('edit-modal-' + userId);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal(userId) {
            const modal = document.getElementById('edit-modal-' + userId);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function previewImage(input, imgId, placeholderId) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(imgId);
                    const placeholder = document.getElementById(placeholderId);
                    
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    
                    if (placeholder) {
                        placeholder.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</x-app-layout>
