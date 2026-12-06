<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;

abstract class Controller
{
    /**
     * Simpan file upload ke public/uploads/{folder} dan kembalikan path-nya,
     * contoh: "uploads/bukti/abc123.jpg".
     */
    protected function simpanFile(UploadedFile $file, string $folder): string
    {
        $namaFile = $file->hashName();
        $file->move(public_path('uploads/'.$folder), $namaFile);

        return 'uploads/'.$folder.'/'.$namaFile;
    }

    /**
     * Hapus file lama di folder public (jika ada).
     */
    protected function hapusFile(?string $path): void
    {
        if ($path === null) {
            return;
        }

        $lokasiFile = public_path($path);

        if (is_file($lokasiFile)) {
            unlink($lokasiFile);
        }
    }
}
