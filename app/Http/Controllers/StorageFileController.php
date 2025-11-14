<?php

namespace App\Http\Controllers;

class StorageFileController extends Controller
{
    /**
     * @param string $path
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function show(string $path)
    {
        $file = storage_path("app/public/{$path}");

        if (!file_exists($file)) {
            abort(404, "File not found: {$path}");
        }

        return response()->file($file);
    }
}
