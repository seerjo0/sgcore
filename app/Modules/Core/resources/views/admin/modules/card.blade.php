@php
    $isBundled = $module->isBundled();
@endphp
<div class="flex flex-col overflow-hidden rounded-lg border {{ $isActive ? 'border-primary-400 ring-1 ring-primary-300' : 'border-slate-200' }} bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
        <div class="flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded bg-slate-100 text-sm font-bold text-slate-500">
                {{ strtoupper(substr($module->slug, 0, 2)) }}
            </span>
            <div>
                <h3 class="text-sm font-semibold text-slate-800">{{ $module->name() }}</h3>
                <p class="text-xs text-slate-400">
                    <code>{{ $module->slug }}</code>
                    @if ($module->version() !== '')
                        · v{{ $module->version() }}
                    @endif
                </p>
            </div>
        </div>
        <div class="flex flex-col items-end gap-1">
            <div class="flex items-center gap-2">
                @if ($module->valid && $module->hasSettings())
                    <a href="{{ route('admin.modulos.configuracoes.edit', $module->slug) }}"
                       title="{{ __('modules.configure') }}" aria-label="{{ __('modules.configure') }}"
                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:border-primary-400 hover:text-primary-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94.09.448.284.857.55 1.183.267.326.632.545 1.028.61.395.064.824-.034 1.227.216l1.855 1.072c.47.272.645.854.4 1.317l-1.295 2.244c-.244.463-.761.66-1.218.518a3.75 3.75 0 0 1-1.293-.73c-.395-.29-.855-.45-1.334-.45s-.939.16-1.334.45a3.75 3.75 0 0 1-1.293.73c-.457.142-.974-.055-1.218-.518l-1.295-2.244a.94.94 0 0 1 .4-1.317l1.855-1.072c.403-.25.832-.152 1.227-.216.396-.065.761-.284 1.028-.61.266-.326.46-.735.55-1.183Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </a>
                @endif
                <span @class([
                    'rounded px-1.5 py-0.5 text-xs font-semibold',
                    'bg-primary-100 text-primary-700' => $isActive,
                    'bg-slate-100 text-slate-600' => ! $isActive,
                ])>
                    {{ $isActive ? __('modules.active') : __('modules.inactive') }}
                </span>
            </div>
            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-600">
                {{ $isBundled ? __('modules.bundled') : __('modules.uploaded') }}
            </span>
        </div>
    </div>

    <div class="flex flex-1 flex-col gap-2 p-4">
        @if ($module->description() !== '')
            <p class="text-xs text-slate-500">{{ $module->description() }}</p>
        @endif

        @if ($module->author() !== '')
            <p class="text-xs text-slate-400">{{ __('modules.by', ['author' => $module->author()]) }}</p>
        @endif

        @if ($module->requires !== [])
            <p class="text-xs text-slate-400">
                {{ __('modules.requires', ['modules' => implode(', ', $module->requires)]) }}
            </p>
        @endif

        @if ($isProtected)
            <p class="text-xs text-slate-400">{{ __('modules.protected') }}</p>
        @endif

        @if (! $module->valid && $module->error !== null)
            <p class="rounded border border-red-200 bg-red-50 px-2 py-1.5 text-xs text-red-700">
                {{ $module->error }}
            </p>
        @endif

        <div class="mt-auto flex flex-wrap gap-2 pt-2">
            @if ($isBundled)
                <span class="inline-block rounded-lg bg-slate-100 px-4 py-2 text-center text-sm font-semibold text-slate-400">
                    {{ __('modules.bundled_locked') }}
                </span>
            @elseif ($isActive && $module->valid && ! $isProtected)
                <form method="POST" action="{{ route('admin.modulos.desativar', $module->slug) }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-primary-600 px-4 py-2 text-sm font-semibold text-primary-600 hover:bg-primary-50">
                        {{ __('modules.deactivate') }}
                    </button>
                </form>
            @elseif (! $isActive && $module->valid)
                <form method="POST" action="{{ route('admin.modulos.ativar', $module->slug) }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-primary-600 px-4 py-2 text-sm font-semibold text-primary-600 hover:bg-primary-50">
                        {{ __('modules.activate') }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.modulos.destroy', $module->slug) }}"
                      onsubmit="return confirm('{{ __('modules.delete_confirm', ['name' => $module->name()]) }}');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-lg border border-red-600 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                        {{ __('modules.delete') }}
                    </button>
                </form>
            @else
                <span class="inline-block rounded-lg bg-slate-100 px-4 py-2 text-center text-sm font-semibold text-slate-400">
                    {{ __('modules.unavailable') }}
                </span>
            @endif
        </div>
    </div>
</div>