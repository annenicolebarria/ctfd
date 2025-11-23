<?php

namespace App\Livewire\NormalView\Pages;

use Livewire\Attributes\Title;
use Livewire\Component;

class TermsAndConditions extends Component
{
    #[Title("Terms and Conditions")]

    public function render()
    {
        return view('livewire.normal-view.pages.terms-and-conditions');
    }
} 