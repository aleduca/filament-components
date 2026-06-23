<x-filament-panels::page>
    <div class="w-1/2">
      @livewire(Filament\Widgets\AccountWidget::class)
    </div>

    <div class="flex justify-between">
        <x-dashboard.statistics />
    </div>

    <x-dashboard.posts-list />

</x-filament-panels::page>
