<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <h2 class="mb-4">Cadastrar Novo Produto</h2>

            <form wire:submit.prevent="store">
                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" wire:model="nome" class="form-control">
                    @error('nome') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Descrição</label>
                    <textarea wire:model="descricao" class="form-control"></textarea>
                    @error('descricao') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Preço</label>
                    <input type="number" step="0.01" wire:model="preco" class="form-control">
                    @error('preco') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantidade</label>
                    <input type="number" wire:model="quantidade" class="form-control">
                    @error('quantidade') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantidade Mínima</label>
                    <input type="number" wire:model="quantidade_minima" class="form-control">
                    @error('quantidade_minima') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="{{ route('produtos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
