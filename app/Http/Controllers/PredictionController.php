<?php

namespace App\Http\Controllers;

use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class PredictionController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function predict(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $path = $request->file('image')->store('uploads', 'public');
        $fullImagePath = storage_path('app/public/' . $path);

        $pythonExecutable = 'python';
        $scriptPath = storage_path('app/python/predict.py');

        $process = new Process([$pythonExecutable, $scriptPath, $fullImagePath]);
        $process->setTimeout(120);

        // PENTING: teruskan environment Windows supaya Python/TensorFlow bisa jalan
        // Tanpa ini, subprocess dari PHP kadang gagal inisialisasi Winsock (WinError 10106)
        $process->setEnv([
            'SystemRoot'  => getenv('SystemRoot') ?: 'C:\\Windows',
            'windir'      => getenv('windir') ?: 'C:\\Windows',
            'PATH'        => getenv('PATH'),
            'TEMP'        => getenv('TEMP'),
            'TMP'         => getenv('TMP'),
            'USERPROFILE' => getenv('USERPROFILE'),
        ]);

        $process->run();

        if (!$process->isSuccessful()) {
            return back()->withErrors([
                'prediction' => 'Gagal menjalankan prediksi: ' . $process->getErrorOutput(),
            ]);
        }

        // Ambil baris terakhir output (baris JSON), abaikan warning TensorFlow
        $lines = explode("\n", trim($process->getOutput()));
        $lastLine = end($lines);
        $output = json_decode($lastLine, true);

        if (!$output || isset($output['error'])) {
            return back()->withErrors([
                'prediction' => 'Error dari model: ' . ($output['error'] ?? 'Output tidak valid'),
            ]);
        }

        $prediction = Prediction::create([
            'image_path' => $path,
            'predicted_class' => $output['class'],
            'confidence' => $output['confidence'],
            'all_probabilities' => $output['all_probabilities'],
        ]);

        return view('result', [
            'prediction' => $prediction,
            'classFullName' => $output['class_full_name'] ?? $output['class'],
        ]);
    }

    public function history()
    {
        $predictions = Prediction::orderBy('created_at', 'desc')->paginate(10);
        return view('history', compact('predictions'));
    }

    public function destroy(Prediction $prediction)
    {
        if ($prediction->image_path && Storage::disk('public')->exists($prediction->image_path)) {
            Storage::disk('public')->delete($prediction->image_path);
        }

        $prediction->delete();

        return redirect()->route('history')->with('status', 'Riwayat berhasil dihapus.');
    }
}