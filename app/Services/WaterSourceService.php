<?php

namespace App\Services;
use App\Models\WaterSource;

class WaterSourceService
{
    // Retrieve all water sources
    public function getAll()
    {
        return WaterSource::latest()->get();
    }

    // Create a new water source with an automatically generated ID
    public function create(array $data)
    {
        $lastSource = WaterSource::withTrashed()
            ->where('source_id', 'like', '#SRC-%')
            ->orderByRaw(
                'CAST(SUBSTRING(source_id, 6) AS UNSIGNED) DESC'
            )
            ->first();

        $nextNumber = $lastSource
            ? ((int) substr($lastSource->source_id, 5)) + 1
            : 1;

        $data['source_id'] = '#SRC-' . str_pad(
            (string) $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

        return WaterSource::create($data);
    }

    // Update an existing water source
    public function update(WaterSource $waterSource, array $data)
    {
        $waterSource->update($data);

        return $waterSource;
    }

    // Soft delete a water source
    public function delete(WaterSource $waterSource)
    {
        return $waterSource->delete();
    }

    // Restore a soft-deleted water source
    public function restore(int $id)
    {
        $waterSource = WaterSource::withTrashed()->findOrFail($id);

        $waterSource->restore();

        return $waterSource;
    }
}
