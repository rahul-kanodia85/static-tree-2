<x-filament-panels::page>
    <form wire:submit="import">
        {{ $this->form }}

        <x-filament::button
            type="submit"
            class="mt-4"
            wire:loading.attr="disabled"
            wire:loading.class="opacity-50 cursor-not-allowed"
            wire:target="import"
        >
            <span wire:loading wire:target="import">
                {{ __('aks.importing') }}...
            </span>

                    <span wire:loading.remove wire:target="import">
                {{ __('aks.import_data') }}
            </span>
        </x-filament::button>
    </form>
</x-filament-panels::page>
