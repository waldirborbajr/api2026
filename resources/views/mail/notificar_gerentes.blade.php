<h2>Cliente com mais de uma Ordem de Serviço</h2>
<p>Loja: {{ $loja }}</p>
<p>Atendente: {{ $atendente }}</p>
<p>Cliente: {{ $nomeCliente }}</p>
@foreach ($os as $item)
    <span>{{ $item->ID_OS }} - {{ $item->DT_OS }} - {{ $item->IDENT2 }} - {{ $item->VLR_TOTAL }}</span><br />
@endforeach
<h2>Histórico do serial</h2>
@foreach ($historyWithSerial as $item)
    <span>{{ $item->ID_OS }} - {{ $item->DT_OS }} - {{ $item->IDENT2 }} - {{ $item->VLR_TOTAL }}</span><br />
@endforeach
