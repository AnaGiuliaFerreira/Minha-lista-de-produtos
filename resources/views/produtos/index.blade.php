<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10 bg-gray-100">
  <div class="justify-items-center">
    <h1 class="text-2xl font-bold mb-5">Minha lista de produtos</h1>
    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="{{ route('produtos.store') }}" method="POST" class="mb-10">
        @csrf
        <input type="text" name="nome" placeholder="Nome" class="border p-2">
        <input type="number" name="preco" placeholder="Preço" class="border p-2">
        <input type="text" name="descricao" placeholder="Descrição" class="border p-2">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2">Salvar</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm font-medium uppercase">Total da Lista</p>
        <p class="text-2xl font-bold text-gray-800">R$ {{ number_format($totalGeral, 2, ',', '.') }}</p>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-500">
        <p class="text-gray-500 text-sm font-medium uppercase">Total Comprado</p>
        <p class="text-2xl font-bold text-green-600">R$ {{ number_format($totalComprado, 2, ',', '.') }}</p>
    </div>
</div>
    <table class="">
        @foreach($produtos as $p)
        <tr class="border-b">
            <td class="p-2">{{ $p->nome }}</td>
            <td class="p-2">R$ {{ $p->preco }}</td>
            <td class="p-2">{{ $p->descricao }}</td>
            <td class="p-2">
        <form action="{{ route('produtos.update', $p->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="text-xl">
                @if($p->comprado)
                {{--Icone de Check (Comprado)--}}
                {!! '<svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M42 18V39C42 40.6569 40.6569 42 39 42H9C7.34315 42 6 40.6569 6 39V9C6 7.34315 7.34315 6 9 6H32" stroke="green" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 20L24 28L42 6" stroke="green" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>' !!}
                @else
                {{--Icone de Quadro Vazio (Não comprado)--}}
                {!!'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="18" height="18" rx="2" stroke="gray" stroke-width="2"/></svg>'!!}
                @endif
            </button>
        </form>
    </td>
            <td class="p-2">
                
                <a href="{{ route('produtos.edit', $p->id) }}" class="text-blue-500 hover:underline">Editar</a>
                
                
                <form action="{{ route('produtos.destroy', $p->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-red-500">Excluir</button>
                </form>
                
            </td>
        </tr>
        @endforeach
    </table>
</div>



<h3 class="text-2xl font-bold mb-5 mt-10">Sugestoes de Compra</h3>
<div class="mt-10 mb-6">
    <div class="relative max-w-md mx-auto">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </span>
        <input type="text" id="inputPesquisa" onkeyup="filtrarSugestoes()" placeholder="Pesquisar sugestões (ex: arroz, feijão...)" class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
    </div>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-10" id="containerSugestoes">
    @foreach ($sugestoes as $s)
    <div class="card-sugestao bg-white p-4 border rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col items-center">
        <div class="w-16 h-16 flex items-center justify-center mb-3 svg-container">
            {!! $s->icone !!}
        </div>
        
        <p class="nome-sugestao text-center font-medium text-gray-800">{{ $s->nome }}</p>
        <p class="text-center text-xs text-gray-500 mb-3">R$ {{ number_format($s->preco, 2, ',', '.') }}</p>
        
        <form action="{{ route('produtos.store') }}" method="POST" class="w-full">
            @csrf
            <input type="hidden" name="nome" value="{{ $s->nome }}">
            <input type="hidden" name="preco" value="{{ $s->preco }}">
            <input type="hidden" name="descricao" value="Sugestão de compra">
            <button type="submit" class="w-full text-xs bg-gray-100 hover:bg-gray-200 py-1 rounded">Adicionar</button>
        </form>
    </div>
    @endforeach
</div>

</body>
</html>