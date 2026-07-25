<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Only show non-admin users for "Data Karyawan" or all users
        $users = User::with('shift')->where('role', '!=', 'admin')->get();
        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Karyawan berhasil dihapus.');
    }

    public function resetFace(User $user)
    {
        if ($user->face_master) {
            // Delete the file from public disk
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->face_master);
            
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

        return redirect()->back()->with('success', 'Foto Master Wajah karyawan berhasil direset. Karyawan harus mendaftarkan wajah kembali.');
    }
}
