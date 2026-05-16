<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 font-sans">Bem-vindo(a), {{ auth()->user()->name }}!</h3>
                        <p class="text-sm text-gray-600 font-sans">Abaixo estão as disciplinas em que você já está matriculado.</p>
                    </div>
                    
                    <button class="btn btn-primary shadow-primary" x-data="" x-on:click="$dispatch('abrir-modal-cadastro')" >
                        <i class="material-icons-round align-middle"></i> Novo Cadastro
                    </button>
                </div>

                <hr class="mb-6">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 font-sans">
                    @forelse(auth()->user()->subjects as $subject)
                        <div class="p-4 border-l-4 border-green-500 bg-gray-50 rounded-r-lg shadow-sm flex justify-between items-center">
                            <span class="text-sm font-semibold text-gray-700">{{ $subject->SubjectName }}</span>
                            <span class="text-[10px] bg-green-100 text-green-700 px-2 py-1 rounded-full uppercase font-bold">Ativo</span>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-4 text-gray-500 italic">
                            Você ainda não tem disciplinas. Clique no botão verde acima.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div x-data="{ open: false }" 
         x-show="open" 
         x-on:abrir-modal-cadastro.window="open = true" 
         x-on:keydown.escape.window="open = false"
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;">
        
        <div class="fixed inset-0 bg-gray-900 bg-opacity-60 transition-opacity"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-2xl w-full max-w-lg relative z-50">
                <form method="POST" action="{{ route('users.enroll') }}" class="p-6 font-sans">
                    @csrf
                    <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Inscrição em Disciplinas</h2>
                    
                    <div class="space-y-3 mt-4">
                        @php $lista = \App\Models\SubjectsModel::all(); @endphp
                        @foreach($lista as $disc)
                            <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="subjects[]" value="{{ $disc->id }}" 
                                    {{ auth()->user()->subjects->contains($disc->id) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500">
                                <span class="ml-3 text-sm text-gray-700">{{ $disc->SubjectName }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" x-on:click="open = false" class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Voltar</button>
                        <button type="submit" class="px-6 py-2 bg-slate-800 text-white rounded-md text-xs font-bold uppercase hover:bg-black">Confirmar Cadastro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>