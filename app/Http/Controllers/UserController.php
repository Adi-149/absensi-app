<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('shift')->where('role', '!=', 'admin')->get();
        $shifts = \App\Models\Shift::all();
        return view('admin.users.index', compact('users', 'shifts'));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Karyawan berhasil dihapus.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'shift_id' => 'nullable|exists:shifts,id',
            'face_1'   => 'nullable|image|max:10240',
            'face_2'   => 'nullable|image|max:10240',
            'face_3'   => 'nullable|image|max:10240',
            'face_4'   => 'nullable|image|max:10240',
            'face_5'   => 'nullable|image|max:10240',
        ]);

        $user->update([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'shift_id' => $validated['shift_id'],
        ]);

        // Cek jika ada file wajah yang diunggah
        $hasFaces = false;
        $dir = "faces/user_{$user->id}";

        for ($i = 1; $i <= 5; $i++) {
            if ($request->hasFile("face_{$i}")) {
                $hasFaces = true;
                $file = $request->file("face_{$i}");
                
                // Simpan langsung dengan nama sample_N.png
                $file->storeAs($dir, "sample_{$i}.png", 'public');
            }
        }

        if ($hasFaces) {
            $user->update(['face_master' => $dir]);
        }

        return redirect()->back()->with('success', 'Data karyawan dan foto wajah berhasil diperbarui. Silakan tekan tombol SYNC MODEL AI.');
    }

    public function resetFace(User $user)
    {
        if ($user->face_master) {
            // Delete file or folder from public disk
            if (strpos($user->face_master, 'faces/user_') === 0 && !strpos($user->face_master, '.png')) {
                // It is a directory
                \Illuminate\Support\Facades\Storage::disk('public')->deleteDirectory($user->face_master);
            } else {
                // It is a file
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->face_master);
            }
            
            // Set face_master to null
            $user->update(['face_master' => null]);
            
            // Retrain the model so the deleted face is removed from trainer.yml
            $pythonPath = config('app.python_path', 'python');
            $scriptPath = base_path('python_scripts/recognizer.py');
            \Illuminate\Support\Facades\Process::env([
                'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
                'PATH' => getenv('PATH'),
            ])->run([$pythonPath, $scriptPath, 'train']);
        }

        return redirect()->back()->with('success', 'Data wajah karyawan berhasil dihapus. Silakan lakukan pendaftaran wajah baru.');
    }
}
