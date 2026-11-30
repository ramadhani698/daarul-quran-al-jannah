<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

/**
 * Membalik status aktif/nonaktif suatu record dan mengembalikan
 * response JSON standar untuk dikonsumsi AJAX frontend admin.
 */
trait HandlesToggleActive
{
    /**
     * Membalik nilai boolean pada kolom status model dan mengembalikan response JSON.
     *
     * @param Model $model Instance model yang statusnya akan dibalik
     * @param string $column Nama kolom status boolean (default: 'is_active')
     * @return JsonResponse
     */
    protected function toggleActiveStatus(Model $model, string $column = 'is_active'): JsonResponse
    {
        if ($column === 'status' && in_array($model->status, ['terbit', 'draf'])) {
            $newStatus = $model->status === 'terbit' ? 'draf' : 'terbit';
            $model->update(['status' => $newStatus]);

            return response()->json([
                'success'   => true,
                'status'    => $model->status,
                'is_active' => $model->status === 'terbit',
            ]);
        }

        $model->update([$column => ! $model->{$column}]);

        return response()->json([
            'success'   => true,
            $column     => $model->{$column},
            'is_active' => (bool) $model->{$column},
        ]);
    }
}
