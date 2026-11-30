<?php

declare(strict_types=1);

namespace App\Livewire\Concerns;

use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

/**
 * Toast alerts for Livewire components.
 *
 * `alert()` shows a toast on the current page. `flash()` stores it for the
 * next page, where the `partials.flash-alert` view shows it after a redirect.
 */
trait Alerts
{
    public const string FLASH_KEY = 'alert';

    protected function alert(string $type, string $message): void
    {
        LivewireAlert::title($message)
            ->withOptions(['icon' => $type])
            ->toast()
            ->position('top-end')
            ->timer(3000)
            ->show();
    }

    protected function flash(string $type, string $message): void
    {
        session()->flash(self::FLASH_KEY, ['type' => $type, 'message' => $message]);
    }
}
