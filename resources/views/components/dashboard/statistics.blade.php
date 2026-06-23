<div class="w-1/2 mr-3">
        @livewire(App\Filament\Widgets\PublishedPostsChart::class)
      </div>

       <x-filament::section
        heading="Estatísticas"
        description="Estatisticas do blog"
        icon="heroicon-o-squares-2x2"
    >

         <div class="grid gap-4 md:grid-cols-3">

            <div class="rounded-xl border border-gray-700 p-4">
                <div class="flex items-center justify-between">

                    <span class="text-sm text-gray-400">
                        Posts
                    </span>

                    <x-filament::badge color="success">
                        +12%
                    </x-filament::badge>

                </div>

                <div class="mt-3 text-3xl font-bold">
                    {{ $this->statistics['posts'] }}
                </div>
            </div>

            <div class="rounded-xl border border-gray-700 p-4">
                <div class="flex items-center justify-between">

                    <span class="text-sm text-gray-400">
                        Usuários
                    </span>

                    <x-filament::badge color="success">
                        +8%
                    </x-filament::badge>

                </div>

                <div class="mt-3 text-3xl font-bold">
                    {{ $this->statistics['users'] }}
                </div>
            </div>

            <div class="rounded-xl border border-gray-700 p-4">
                <div class="flex items-center justify-between">

                    <span class="text-sm text-gray-400">
                        Categorias
                    </span>

                    <x-filament::badge color="success">
                        +5%
                    </x-filament::badge>

                </div>

                <div class="mt-3 text-3xl font-bold">
                    {{ $this->statistics['categories'] }}
                </div>
            </div>

          </div>

    </x-filament::section>