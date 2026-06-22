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

    <div class="w-1/2">
      @livewire(Filament\Widgets\AccountWidget::class)
    </div>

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
                    {{ $statistics['posts'] }}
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
                    {{ $statistics['users'] }}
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
                    {{ $statistics['categories'] }}
                </div>
            </div>

          </div>

    </x-filament::section>

    <x-filament::section
        heading="Últimos Posts"
        description="Lista dos últimos posts"
        icon="heroicon-o-pencil"
    >

        <div class="space-y-4">

          @foreach ($posts as $post)
             <div class="flex items-center justify-between" wire:key="{{ $post->id }}">
                <div class="flex items-center gap-3">

                  <x-filament::avatar
                      src="{{ $post->user->avatar->path }}"
                      size="sm"
                  />

                  <span>
                      {{ $post->title }}
                  </span>

              </div>
              <div>
                {{ ($this->viewPost)(['post' => $post->id]) }}
                @if (($this->deletePost)(['post' => $post->id])->isVisible())
                {{ ($this->deletePost)(['post' => $post->id]) }}
                @endif
              </div>
             </div>
            @endforeach

            <div class="mt-6">
              <x-filament::pagination :paginator="$posts"
              current-page-option-property="perPage"
               />
            </div>


        </div>

    </x-filament::section>

    <x-filament::section
        heading="Ações Rápidas"
    >

        <div class="flex flex-wrap gap-3">

            <x-filament::button icon="heroicon-o-finger-print" iconPosition="after">
                Novo Post
            </x-filament::button>

            <x-filament::button color="gray" badge="Teste" badgeColor="success">
                Usuários
            </x-filament::button>

            <x-filament::button color="warning" wire:click="someAction(10)">
                Relatórios
            </x-filament::button>

        </div>

    </x-filament::section>
</x-filament-panels::page>
