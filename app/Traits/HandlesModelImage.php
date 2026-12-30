<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

trait HandlesModelImage
{
    /**
     * Actualiza un modelo gestionando subida, eliminación y reemplazo seguro de imagen.
     *
     * @param  array<string, mixed>  $data
     */
    protected function updateWithImage(
        Model $model,
        Request $request,
        array $data,
        string $column = 'imagen',
        string $folder = 'uploads',
        string $disk = 'public',
        string $removeInput = 'remove_imagen'
    ): Model {
        $previousPath = $model->{$column};
        $newPath = null;
        $shouldDeletePrevious = false;

        if ($request->hasFile($column)) {
            $newPath = $request->file($column)->store($folder, $disk);
            $data[$column] = $newPath;
            $shouldDeletePrevious = filled($previousPath) && $previousPath !== $newPath;
        } elseif ($request->boolean($removeInput)) {
            $data[$column] = null;
            $shouldDeletePrevious = filled($previousPath);
        } else {
            unset($data[$column]);
        }

        try {
            DB::transaction(function () use ($model, $data) {
                $model->update($data);
            });
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk($disk)->delete($newPath);
            }
            throw $e;
        }

        if ($shouldDeletePrevious) {
            Storage::disk($disk)->delete($previousPath);
        }

        return $model->fresh();
    }
}