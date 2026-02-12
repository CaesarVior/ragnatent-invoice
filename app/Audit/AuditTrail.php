<?php

namespace App\Audit;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

trait AuditTrail
{
    protected static function bootAuditTrail()
    {
        // Saat data dibuat, simpan siapa yang membuat
        static::creating(function ($model) {
            // Jika model tidak memiliki ID, maka akan diberikan UUID
            if (empty($model->id)) {
                $model->id = (string) Str::uuid(); // Menghasilkan UUID untuk model baru
            }
            $model->created_by = auth()->id(); // Mendapatkan ID pengguna yang sedang login
        });

        // Saat data diupdate, simpan siapa yang mengubah
        static::updating(function ($model) {
            $model->updated_by = auth()->id(); // Mendapatkan ID pengguna yang sedang login
        });

        // Saat data dihapus, simpan siapa yang menghapus
        static::deleting(function ($model) {
            $model->deleted_by = auth()->id(); // Mendapatkan ID pengguna yang sedang login
            $model->save(); // Simpan perubahan 'deleted_by' sebelum penghapusan
        });

        // Setelah data dibuat, lakukan pencatatan audit
        static::created(function ($model) {
            static::logAudit('create', $model);
        });

        // Setelah data diupdate, lakukan pencatatan audit
        static::updated(function ($model) {
            static::logAudit('update', $model, $model->getOriginal());
        });

        // Setelah data dihapus, lakukan pencatatan audit
        static::deleted(function ($model) {
            static::logAudit('delete', $model, $model->toArray());
        });
    }

    // Fungsi untuk mencatat log audit
    protected static function logAudit($action, $model, $dataBefore = null)
    {
        $userId = auth()->id() ?? 'system'; // ID user yang melakukan aksi, jika tidak ada maka 'system'

        // Data log yang akan disimpan
        $logData = [
            'user_id' => $userId,
            'action' => $action,
            'model' => get_class($model),
            'model_id' => $model->id,
            'data_before' => $dataBefore,
            'data_after' => $action === 'delete' ? null : $model->toArray(),
            'timestamp' => now(),
        ];

        // Menyimpan log audit ke dalam channel 'audit'
        Log::channel('audit')->info("Audit log: {$action}", $logData);
        Log::info('Audit create triggered for model ID: ' . $model->id);

    }
}
