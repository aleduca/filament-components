<x-filament-panels::page>
  {{-- <div class="mb-3">

    <div class="flex items-center gap-2">
        <x-filament::icon
            icon="heroicon-o-home"
            class="h-6 w-6"
        />

        <h1 class="text-2xl font-bold">
            Dashboard
        </h1>
    </div> --}}

      {{-- <p class="mt-1 text-xl text-gray-500">
        Minha nova dashboard criada com componentes.
      </p>

    </div> --}}

      <x-filament::section
        heading="Dashboard Components"
        description="Exemplos da documentação do Filament"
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
                    120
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
                    35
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
                    12
                </div>
            </div>

          </div>

    </x-filament::section>

    <x-filament::section
        heading="Últimos Posts"
        class="mt-6"
        description="Lista dos últimos posts"
        icon="heroicon-o-pencil"
    >

        <div class="space-y-4">

            <div class="flex items-center gap-3">

                <x-filament::avatar
                    src="https://i.pravatar.cc/150?img=1"
                    size="sm"
                />

                <span>
                    Laravel 12
                </span>

            </div>

            <div class="flex items-center gap-3">

                <x-filament::avatar
                    src="https://i.pravatar.cc/150?img=2"
                    size="sm"
                />

                <span>
                    Filament Components
                </span>

            </div>

            <div class="flex items-center gap-3">

                <x-filament::avatar
                    src="https://i.pravatar.cc/150?img=3"
                    size="sm"
                />

                <span>
                    Livewire na Prática
                </span>

            </div>

        </div>

    </x-filament::section>

    <x-filament::section
        heading="Ações Rápidas"
        class="mt-6"
    >

        <div class="flex flex-wrap gap-3">

            <x-filament::button>
                Novo Post
            </x-filament::button>

            <x-filament::button color="gray">
                Usuários
            </x-filament::button>

            <x-filament::button color="warning">
                Relatórios
            </x-filament::button>

        </div>

    </x-filament::section>
</x-filament-panels::page>
