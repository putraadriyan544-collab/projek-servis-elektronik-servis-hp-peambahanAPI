<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PelangganLayout extends Component
{
    public function __construct(
        public string $title = 'Portal Pelanggan — HidayahService',
    ) {}

    public function render(): View
    {
        return view('layouts.pelanggan');
    }
}
