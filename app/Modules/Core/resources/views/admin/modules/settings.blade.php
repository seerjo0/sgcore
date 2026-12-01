@extends('core::admin.layout')

@section('title', __('modules.configure_title'))

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold">{{ __('modules.configure_title') }}</h2>
            <p class="text-sm text-slate-500">
                {{ $module->name() }} · <code>{{ $module->slug }}</code>
                @if ($module->version() !== '')
                    · v{{ $module->version() }}
                @endif
            </p>
            <p class="mt-1 text-sm text-slate-500">{{ __('modules.configure_help') }}</p>
        </div>
        <a href="{{ route('admin.modulos.index') }}"
           class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
            {{ __('modules.back_to_modules') }}
        </a>
    </div>

    <form method="POST" action="{{ route('admin.modulos.configuracoes.update', $module->slug) }}"
          class="max-w-2xl space-y-5 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        @csrf

        @foreach ($fields as $field)
            @php
                $key = $field['key'];
                $name = 'settings.'.$key;
                $old = old($name, $values[$key] ?? $field['default']);
                $errorKey = 'settings.'.$key;
            @endphp

            <div>
                <label for="setting-{{ $key }}" class="block text-sm font-medium text-slate-700">
                    {{ $field['label'] }}
                    @if ($field['required'])
                        <span class="text-red-600" aria-hidden="true">*</span>
                    @endif
                </label>

                @if ($field['type'] === 'textarea')
                    <textarea id="setting-{{ $key }}" name="{{ $name }}" rows="3"
                              @if ($field['required']) required @endif
                              @if ($field['placeholder']) placeholder="{{ $field['placeholder'] }}" @endif
                              class="mt-1 block w-full rounded border-slate-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ $old }}</textarea>
                @elseif ($field['type'] === 'checkbox')
                    <input type="hidden" name="{{ $name }}" value="0">
                    <label class="mt-1 inline-flex items-center gap-2 text-sm text-slate-700">
                        <input id="setting-{{ $key }}" type="checkbox" name="{{ $name }}" value="1"
                               @checked(filter_var($old, FILTER_VALIDATE_BOOLEAN))
                               @if ($field['required']) required @endif
                               class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span>{{ __('modules.checkbox_yes') }}</span>
                    </label>
                @elseif ($field['type'] === 'select')
                    <select id="setting-{{ $key }}" name="{{ $name }}"
                            @if ($field['required']) required @endif
                            class="mt-1 block w-full rounded border-slate-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        @if (! $field['required'])
                            <option value="" @selected($old === null || $old === '')>—</option>
                        @endif
                        @foreach ($field['options'] as $option)
                            <option value="{{ $option['value'] }}" @selected((string) $old === $option['value'])>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                @else
                    <input id="setting-{{ $key }}" type="{{ $field['type'] }}" name="{{ $name }}"
                           value="{{ $old }}"
                           @if ($field['required']) required @endif
                           @if ($field['placeholder']) placeholder="{{ $field['placeholder'] }}" @endif
                           @if ($field['type'] === 'number') step="any" @endif
                           class="mt-1 block w-full rounded border-slate-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">
                @endif

                @if ($field['help'])
                    <p class="mt-1 text-xs text-slate-500">{{ $field['help'] }}</p>
                @endif

                @error($errorKey)
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-500">
                {{ __('modules.save_settings') }}
            </button>
            <a href="{{ route('admin.modulos.index') }}"
               class="text-sm font-medium text-slate-500 hover:text-slate-700">
                {{ __('common.cancel') }}
            </a>
        </div>
    </form>
@endsection
