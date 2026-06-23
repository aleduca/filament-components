<x-filament::section
        heading="Últimos Posts"
        description="Lista dos últimos posts"
        icon="heroicon-o-pencil"
    >

        <div class="space-y-4">

          @foreach ($this->posts as $post)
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
              <x-filament::pagination :paginator="$this->posts"
              current-page-option-property="perPage"
               />
            </div>


        </div>

    </x-filament::section>