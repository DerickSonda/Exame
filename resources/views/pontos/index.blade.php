<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>EcoPonto - Gestão de Coleta</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body bgcolor="#e0ffe0">
    <div>
        <h1 style="color: green">Pontos de Coleta Seletiva</h1>

        @if(session('sucesso'))
        <p style="color: green">{{ session('sucesso') }}</p>
        @endif

        @if(session('erro'))
        <p style="color: red">{{ session('erro') }}</p>
        @endif

        @foreach($errors->all() as $e)
        <p style="color: red">{{ $e }}</p>
        @endforeach

        <form action="{{ route('pontos.store') }}" method="POST">
            @csrf
            <input type="text" name="nome" placeholder="Nome do Ponto" required>
            <input type="text" name="bairro" placeholder="Bairro" required> <br>
            <input type="text" name="tipo_residuo" placeholder="Tipo de Resíduo" required>
            <button type="submit">
                Cadastrar Ponto
            </button>
        </form>

        <!-- form do descarte -->
        <br>
        <h3>Registrar Descarte:</h3>

        <form id="formDescarte" method="POST">
            @csrf
            <select id="ponto" required>
                <option value="">Escolha o ponto</option>
                @foreach($pontos as $p)
                <option value="{{ $p->id }}">{{ $p->nome }}</option>
                @endforeach
            </select> <br>
            <input type="text" name="cidadao_nome" placeholder="Seu nome" required> <br>
            <input type="number" step="0.01" name="peso_kg" placeholder="Peso (kg)" required> <br>
            <button type="submit">
            Registrar
            </button>
        </form>

        <br>
        <table border="1">
            <thead>
                <tr>
              <th>Ponto</th>
              <th>Bairro</th>
              <th>Resíduo</th>
              <th>Status</th>
              <th>Total Arrecadado (kg)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pontos as $ponto)
                <tr>
              <td>{{ $ponto->nome }}</td>
              <td>{{ $ponto->bairro }}</td>
              <td>{{ $ponto->tipo_residuo }}</td>
              <td>{{ $ponto->ativo ? 'Ativo' : 'Inativo' }}</td>
              <td>{{ $ponto->descartes_sum_peso_kg ?? 0 }} kg</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
    //pega o id do ponto e coloca na rota do form
    var form = document.getElementById('formDescarte');
    form.onsubmit = function(){
        var id = document.getElementById('ponto').value;
        form.action = '/pontos/' + id + '/descartes';
    }
    </script>
</body>
</html>
