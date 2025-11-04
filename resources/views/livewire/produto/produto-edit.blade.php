<div class="max-w-md mx-auto mt-8 p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4 text-center">Editar Produto</h2>

   
    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-3">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="update">
        <div class="mb-3">
            <label class="block font-semibold">Nome:</label>
            <input type="text" wire:model="nome" class="w-full border rounded p-2">
            @error('nome') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Descrição:</label>
            <textarea wire:model="descricao" class="w-full border rounded p-2"></textarea>
            @error('descricao') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Preço:</label>
            <input type="number" step="0.01" wire:model="preco" class="w-full border rounded p-2">
            @error('preco') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Quantidade:</label>
            <input type="number" wire:model="quantidade" class="w-full border rounded p-2">
            @error('quantidade') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Quantidade Mínima:</label>
            <input type="number" wire:model="quantidade_minima" class="w-full border rounded p-2">
            @error('quantidade_minima') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Atualizar Produto
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('produtos.index') }}" class="text-blue-600 hover:underline">← Voltar à lista</a>
    </div>
</div>