@props(['id', 'maxWidth'])

@php
$id = $id ?? md5($attributes->wire('model'));

$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth ?? '2xl'];
@endphp

<div x-data="{ open: false }" x-show="open" 
     x-on:open-modal.window="if ($event.detail === 'enroll-subjects') open = true"
     x-on:close.stop="open = false"
     x-on:keydown.escape.window="open = false"
     class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50" 
     style="display: none;">
    
    <div x-show="open" class="fixed inset-0 transform transition-all" x-on:click="open = false">
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>

    <div x-show="open" class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-2xl sm:mx-auto p-6">
        <form method="post" action="{{ route('users.enroll') }}">
            @csrf
            <h2 class="text-lg font-medium text-gray-900">Inscrição em Disciplinas</h2>
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @php $allSubjects = \App\Models\SubjectsModel::all(); @endphp
                @foreach($allSubjects as $subject)
                    <label class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="subjects[]" value="{{ $subject->id }}">
                            {{ auth()->user()->subjects->contains($subject->id) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500">
                        <span class="ml-3 text-sm text-gray-700">{{ $subject->name }}</span>
                    </label>
                @endforeach
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" x-on:click="open = false" class="px-4 py-2 bg-gray-200 rounded-md text-xs uppercase font-semibold">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-xs uppercase font-semibold hover:bg-green-700">Salvar</button>
            </div>
        </form>
    </div>
</div>

    <div x-show="show" class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"
                    x-trap.inert.noscroll="show"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
        {{ $slot }}
    </div>
</div>
