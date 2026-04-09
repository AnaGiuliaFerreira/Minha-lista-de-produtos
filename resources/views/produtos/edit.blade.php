<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    
    {{-- ESSA LINHA É A MAIS IMPORTANTE: Carrega o layout e o JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-10 bg-gray-100">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-5">Editar Produto: {{ $produto->nome }}</h1>

        <form action="{{ route('produtos.update', $produto->id) }}" method="POST" class="bg-white p-6 rounded-xl shadow-md">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1 font-medium">Nome:</label>
                <input type="text" name="nome" value="{{ old('nome', $produto->nome) }}" class="border p-2 w-full rounded">
                @error('nome')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Preço (R$):</label>
                <input type="number" step="0.01" name="preco" value="{{ old('preco', $produto->preco) }}" class="border p-2 w-full rounded">
                @error('preco')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Descrição:</label>
                <input type="text" name="descricao" value="{{ old('descricao', $produto->descricao) }}" class="border p-2 w-full rounded">
            </div>

            <div class="flex items-center">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-bold transition">
                    Salvar Alterações
                </button>
                <a href="{{ route('produtos.index') }}" class="ml-4 text-gray-500 hover:text-gray-700">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</body>
</html>