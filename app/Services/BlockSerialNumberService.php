<?php

namespace App\Services;

use App\Models\BlockSerialNumber as BlockSerialNumberModel;
use App\Models\BlockSerialNumberProduct;
use App\Models\JobcardSerialNumber;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BlockSerialNumberService
{
    /**
     * Parse serial numbers from file or manual input
     */
    public function parseSerials($type, $input): array
    {
        $serials = [];
        $duplicates = [];

        try {
            if ($type === 'excel') {
                $spreadsheet = IOFactory::load($input->getRealPath());
                $sheet = $spreadsheet->getActiveSheet();
                $highestRow = $sheet->getHighestDataRow();

                for ($row = 2; $row <= $highestRow; $row++) {
                    $serial = Str::upper(trim((string) $sheet->getCell('A' . $row)->getValue()));
                    if ($serial !== '') {
                        if (in_array($serial, $serials)) {
                            $duplicates[] = $serial;
                        } else {
                            $serials[] = $serial;
                        }
                    }
                }
            } else {
                $tags_arr = explode(',', $input);
                foreach ($tags_arr as $row) {
                    $serial = Str::upper(trim((string) $row));
                    if ($serial !== '') {
                        if (in_array($serial, $serials)) {
                            $duplicates[] = $serial;
                        } else {
                            $serials[] = $serial;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => 'Parse failed: ' . $e->getMessage(),
                'serials' => [],
                'duplicates' => [],
            ];
        }

        return [
            'success' => true,
            'error' => null,
            'serials' => $serials,
            'duplicates' => $duplicates,
        ];
    }

    /**
     * Check for existing serials for a given product — returns ALL matches
     */
    public function checkExisting(int $productId, array $serials): array
    {
        return BlockSerialNumberModel::whereHas('blockSerialProduct', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->whereIn('seral_number', $serials)
            ->pluck('seral_number')
            ->toArray();
    }

    /**
     * Bulk insert serial numbers
     */
    public function bulkInsert(array $rows, array $masterData): array
    {
        try {
            DB::transaction(function () use ($rows, $masterData) {
                $master = BlockSerialNumberProduct::create($masterData);

                foreach ($rows as &$row) {
                    $row['block_serial_number_product_id'] = $master->id;
                }

                BlockSerialNumberModel::insert($rows);
            });

            return [
                'success' => true,
                'count' => count($rows),
                'message' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'count' => 0,
                'message' => 'Insert failed (maybe duplicate): ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Prepare rows for insertion
     */
    public function prepareRows(
        array $serials,
    ): array {
        $now = now();
        $rows = [];

        foreach ($serials as $serial) {
            $rows[] = [
                'seral_number' => $serial,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    /**
     * Get filtered items
     */
    public function getFiltered(
        ?string $search = null,
        ?int $filterProductId = null,
        ?int $filterActive = null,
        int $perPage = 10
    ) {
        $query = BlockSerialNumberProduct::with([
            'product',
            'serialNumbers:id,block_serial_number_product_id,seral_number',
        ])->withCount('serialNumbers')->latest();

        if ($search !== '' && $search !== null) {
            $s = trim($search);
            $query->where(function ($q) use ($s) {
                $q->where('reason', 'like', "%{$s}%")
                    ->orWhereHas('product', function ($p) use ($s) {
                        $p->where('product_name', 'like', "%{$s}%")
                            ->orWhere('model_num', 'like', "%{$s}%");
                    })
                    ->orWhereHas('serialNumbers', function ($sn) use ($s) {
                        $sn->where('seral_number', 'like', "%{$s}%");
                    });
            });
        }

        if ($filterProductId !== '' && $filterProductId !== null) {
            $query->where('product_id', (int) $filterProductId);
        }

        if ($filterActive !== '' && $filterActive !== null) {
            $query->where('is_active', (int) $filterActive);
        }

        return $query->paginate($perPage);
    }

    /**
     * Find item by ID
     */
    public function find(int $id): ?BlockSerialNumberProduct
    {
        return BlockSerialNumberProduct::with('product')->find($id);
    }

    /**
     * Find item by ID with serial numbers
     */
    public function findWithSerials(int $id): ?BlockSerialNumberProduct
    {
        return BlockSerialNumberProduct::with(['product', 'serialNumbers'])->find($id);
    }

    /**
     * Update item
     */
    public function update(int $id, array $data): bool
    {
        $item = BlockSerialNumberProduct::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    /**
     * Toggle status
     */
    public function toggleStatus(int $id, int $status): bool
    {
        return $this->update($id, ['is_active' => $status]);
    }

    /**
     * Delete a single serial number and unblock it in jobcard_serial_numbers
     */
    public function deleteSerialItem(int $serialId): bool
    {
        $serial = BlockSerialNumberModel::with('blockSerialProduct')->find($serialId);
        if (! $serial) {
            return false;
        }

        return (bool) DB::transaction(function () use ($serial) {
            $productId = (int) ($serial->blockSerialProduct?->product_id ?? 0);

            if ($productId && $serial->seral_number) {
                JobcardSerialNumber::where('product_id', $productId)
                    ->where('serial_number', $serial->seral_number)
                    ->where('is_blocked_serial_number', 1)
                    ->update(['is_blocked_serial_number' => 0]);
            }

            return $serial->delete();
        });
    }

    /**
     * Delete item
     */
    public function delete(int $id): bool
    {
        $item = BlockSerialNumberProduct::with('serialNumbers')->find($id);
        if (! $item) {
            return false;
        }

        return (bool) DB::transaction(function () use ($item) {
            $serials = $item->serialNumbers
                ->pluck('seral_number')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if (! empty($serials)) {
                JobcardSerialNumber::where('product_id', (int) $item->product_id)
                    ->whereIn('serial_number', $serials)
                    ->where('is_blocked_serial_number', 1)
                    ->update(['is_blocked_serial_number' => 0]);
            }

            $item->serialNumbers()->delete();
            return $item->delete();
        });
    }
}
