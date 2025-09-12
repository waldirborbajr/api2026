@extends('mail.base_mail')

@section('assunto')
Sua ordem de serviço {{ $os }}
@endsection
@section('conteudo')
<p class="title" style="color:rgba(0,0,0,0.87);font-size:20px">
    Prezado(a) {{ $nomeCliente }},
</p>

<p>Agradecemos por escolher a OMNI Informática como a sua autorizada Apple.</p>
<p>Para consultar o andamento de sua Ordem de Serviço (OS) on-line clique aqui ou escaneie o seguinte QRCODE:
</p>

{{ $qrCode }}

<br />
ou 
<br />
<a href="{{ $urlConsultaOs }}">Clique aqui.</a>
<br />
<p>Obrigado</p>


@include('mail.assinatura', ['tecnico' => $nomeAtendente ])
@endsection