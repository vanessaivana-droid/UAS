<?php

namespace App\Http\Controllers;

use App\Models\KRS;
use App\Models\KRSDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KRSDetailController extends Controller
{
    public function update(Request $request, KRS $krs, KRSDetail $detail)
    {
        abort_unless($detail->krs_id === $krs->id, 404);

        $data = $request->validate([
            'status' => 'required|in:pending,approved,declined',
        ]);

        DB::transaction(function () use ($detail, $data, $krs) {
            $detail = KRSDetail::with('kelas')->lockForUpdate()->findOrFail($detail->id);
            $oldStatus = $detail->status;

            if ($oldStatus !== 'declined' && $data['status'] === 'declined') {
                $detail->kelas()
                    ->where('jumlah_mahasiswa', '>', 0)
                    ->decrement('jumlah_mahasiswa');
            }

            if ($oldStatus === 'declined' && $data['status'] !== 'declined') {
                $kelas = $detail->kelas()->lockForUpdate()->firstOrFail();

                if ($kelas->jumlah_mahasiswa >= $kelas->jumlah_max) {
                    throw ValidationException::withMessages([
                        'status' => "Kelas {$kelas->kode_kelas} sudah penuh.",
                    ]);
                }

                $kelas->increment('jumlah_mahasiswa');
            }

            $detail->update($data);

            $statuses = $krs->details()->pluck('status');
            $status = match (true) {
                $statuses->every(fn (string $item) => $item === 'approved') => 'approved',
                $statuses->every(fn (string $item) => $item === 'declined') => 'declined',
                $statuses->every(fn (string $item) => $item === 'pending') => 'pending',
                default => 'partial',
            };

            $krs->update(['status' => $status]);
        });

        return back()->with('success', 'Status mata kuliah pada KRS berhasil diperbarui.');
    }
}
