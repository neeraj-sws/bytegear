<?php

namespace App\Livewire\Erp;

use App\Livewire\Shared\BlockSerialNumberBase;
use Livewire\Attributes\Layout;

class BlockSerialNumber extends BlockSerialNumberBase
{
    protected function getGuard(): string
    {
        return 'erp';
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        return $this->renderView();
    }
}
