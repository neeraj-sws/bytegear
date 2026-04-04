<?php

namespace App\Livewire\Admin;

use App\Livewire\Shared\BlockSerialNumberBase;
use Livewire\Attributes\Layout;

class BlockSerialNumber extends BlockSerialNumberBase
{
    protected function getGuard(): string
    {
        return 'admin';
    }

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        return $this->renderView();
    }
}
