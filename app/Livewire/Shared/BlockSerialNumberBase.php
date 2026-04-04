<?php

namespace App\Livewire\Shared;

use App\Models\Product;
use App\Services\BlockSerialNumberService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

abstract class BlockSerialNumberBase extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = [
        'block-serial-delete'      => 'delete',
        'block-serial-item-delete' => 'deleteSerialItem',
    ];

    protected BlockSerialNumberService $service;

    public $search = '';

    public $filterProductId = '';

    public $filterActive = '';

    public $products = [];

    public $showModal = false;

    public $isEdit = false;

    public $block_id;

    public $product_id;

    public $seral_number;

    public $serial_count = 0;

    public $reason;

    public $is_active = 1;

    public $type = 'manual';

    public $tags;

    public $file;

    public $showSerialModal = false;

    public $viewSerialNumbers = [];

    public $viewProductName = '';

    public $viewingBlockId = null;

    public $serial_id = null;

    /**
     * Auth guard for this panel (e.g. 'erp', 'admin')
     */
    abstract protected function getGuard(): string;

    public function boot(): void
    {
        $this->service = app(BlockSerialNumberService::class);
    }

    public function mount(): void
    {
        $this->products = Product::select('id', 'product_name', 'model_num')->orderBy('product_name')->get();
    }

    public function create(): void
    {
        $this->showModal = true;
        $this->isEdit = false;
    }

    public function store(): void
    {
        $validations = [
            'product_id' => 'required|integer',
            'type'       => 'required|in:manual,excel',
            'reason'     => 'nullable|string|max:255',
        ];

        if ($this->type === 'excel') {
            $validations['file'] = 'required|mimes:xlsx,xls';
        } else {
            $validations['tags'] = 'required|string';
        }

        $this->validate($validations);

        $input       = $this->type === 'excel' ? $this->file : $this->tags;
        $parseResult = $this->service->parseSerials($this->type, $input);

        if (! $parseResult['success']) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => $parseResult['error']]);

            return;
        }

        $serials    = $parseResult['serials'];
        $duplicates = $parseResult['duplicates']; // duplicates within the input itself

        if (count($serials) === 0) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'No serial numbers found.']);

            return;
        }

        // All serials already blocked in DB for this product
        $alreadyBlocked = $this->service->checkExisting((int) $this->product_id, $serials);

        // Collect all problem serials
        $errors = [];
        if (! empty($duplicates)) {
            $errors[] = 'Duplicate in input: ' . implode(', ', array_unique($duplicates));
        }
        if (! empty($alreadyBlocked)) {
            $errors[] = 'Already blocked: ' . implode(', ', $alreadyBlocked);
        }

        // Remove bad serials — insert only the clean ones
        $badSerials  = array_unique(array_merge($duplicates, $alreadyBlocked));
        $cleanSerials = array_values(array_diff($serials, $badSerials));

        if (! empty($errors)) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => implode(' | ', $errors)]);
        }

        if (count($cleanSerials) === 0) {
            return;
        }

        $actorId = (int) (Auth::guard($this->getGuard())->id() ?? 0);

        $rows = $this->service->prepareRows(
            $cleanSerials,
        );

        $insertResult = $this->service->bulkInsert($rows, [
            'product_id' => (int) $this->product_id,
            'added_by_id' => $actorId,
            'added_by_guard' => $this->getGuard(),
            'source' => $this->type,
            'reason' => $this->reason,
            'is_active' => 1,
        ]);

        if (! $insertResult['success']) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => $insertResult['message']]);

            return;
        }

        $skipped = count($badSerials);
        $msg     = 'Blocked: ' . $insertResult['count'];
        if ($skipped > 0) {
            $msg .= ' | Skipped: ' . $skipped;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'message' => $msg]);
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $item = $this->service->find($id);
        if (! $item) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Record not found']);

            return;
        }

        $this->block_id     = $item->id;
        $this->product_id   = $item->product_id;
        $this->reason       = $item->reason;
        $this->is_active    = $item->is_active ? 1 : 0;
        $this->serial_count = (int) ($item->serialNumbers_count ?? $item->serialNumbers()->count());

        $this->isEdit    = true;
        $this->showModal = true;
    }

    public function viewSerials(int $id): void
    {
        $item = $this->service->findWithSerials($id);
        if (! $item) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Record not found']);
            return;
        }

        $this->viewingBlockId   = $item->id;
        $this->viewProductName   = trim(($item->product?->product_name ?? '-') . ' ' . ($item->product?->model_num ?? ''));
        $this->viewSerialNumbers = $item->serialNumbers
            ->filter(fn($sn) => ! empty($sn->seral_number))
            ->values()
            ->map(fn($sn) => ['id' => $sn->id, 'seral_number' => $sn->seral_number])
            ->toArray();
        $this->showSerialModal = true;
    }

    public function closeSerialModal(): void
    {
        $this->showSerialModal   = false;
        $this->viewSerialNumbers = [];
        $this->viewProductName   = '';
        $this->viewingBlockId    = null;
        $this->serial_id         = null;
    }

    public function confirmDeleteSerial(int $serialId): void
    {
        $this->serial_id = $serialId;
        $this->dispatch('swal:confirm', [
            'title'             => 'Are you sure?',
            'text'              => 'This action cannot be undone.',
            'icon'              => 'warning',
            'showCancelButton'  => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText'  => 'Cancel',
            'action'            => 'block-serial-item-delete',
        ]);
    }

    public function deleteSerialItem(): void
    {
        if (! $this->serial_id || ! $this->viewingBlockId) {
            return;
        }

        $success = $this->service->deleteSerialItem($this->serial_id);
        $this->serial_id = null;

        if (! $success) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Serial not found']);
            return;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Serial deleted']);

        // Refresh the modal list
        $item = $this->service->findWithSerials((int) $this->viewingBlockId);
        if ($item) {
            $this->viewSerialNumbers = $item->serialNumbers
                ->filter(fn($sn) => ! empty($sn->seral_number))
                ->values()
                ->map(fn($sn) => ['id' => $sn->id, 'seral_number' => $sn->seral_number])
                ->toArray();
        } else {
            $this->viewSerialNumbers = [];
        }
    }

    public function update(): void
    {
        $this->validate([
            'reason'    => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $success = $this->service->update($this->block_id, [
            'reason'    => $this->reason,
            'is_active' => (bool) $this->is_active,
        ]);

        if (! $success) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Record not found']);

            return;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Updated']);
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        $this->block_id = $id;
        $this->dispatch('swal:confirm', [
            'title'             => 'Are you sure?',
            'text'              => 'This action cannot be undone.',
            'icon'              => 'warning',
            'showCancelButton'  => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText'  => 'Cancel',
            'action'            => 'block-serial-delete',
        ]);
    }

    public function delete(): void
    {
        if ($this->block_id) {
            $this->service->delete($this->block_id);
            $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Deleted']);
        }
        $this->block_id = null;
    }

    public function toggleStatus($id, $status): void
    {
        $success = $this->service->toggleStatus($id, $status);

        if ($success) {
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Status updated successfully']);
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Data not found']);
        }
    }

    public function resetModelForm(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['block_id', 'product_id', 'seral_number', 'serial_count', 'reason', 'is_active', 'type', 'tags', 'file']);
        $this->type      = 'manual';
        $this->is_active = 1;
        $this->showModal = false;
        $this->isEdit    = false;
        $this->resetErrorBag();
    }

    /**
     * Shared render logic. Each child's render() calls this.
     */
    protected function renderView(): View
    {
        $items = $this->service->getFiltered(
            search:          $this->search,
            filterProductId: $this->filterProductId ? (int) $this->filterProductId : null,
            filterActive:    $this->filterActive !== '' ? (int) $this->filterActive : null,
            perPage:         10
        );

        return view('livewire.shared.block-serial-number', compact('items'));
    }
}
