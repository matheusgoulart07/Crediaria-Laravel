@extends ('layout.site')

@section('titulo','Contatos')

@section('conteudo')
<h3>Essa eh a nossa visao dinamica</h3>
<table border=1>
@foreach ($contatos as $contato)
    <tr>
        <td> {{$contato['nome'] }} </td>
        <td> {{$contato['cel']}} </td>
    </tr>
@endforeach
</table>
@endsection