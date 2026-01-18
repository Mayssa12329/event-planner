<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AuthInput extends Component
{
    public string $label;
    public string $name;
    public string $type;
    public string $placeholder;
    public string $value;
    public bool $required;
    public ?string $icon;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $label,
        string $name,
        string $type = 'text',
        string $placeholder = '',
        string $value = '',
        bool $required = false,
        ?string $icon = null
    ) {
        $this->label = $label;
        $this->name = $name;
        $this->type = $type;
        $this->placeholder = $placeholder;
        $this->value = $value;
        $this->required = $required;
        $this->icon = $icon;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.auth-input');
    }
}