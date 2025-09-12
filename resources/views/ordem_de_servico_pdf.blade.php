<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="{{ base_path('/public/main.css') }}" rel="stylesheet">
    <link href="{{ asset('/public/fonts/Poppins-Regular.ttf') }}" rel="stylesheet">

</head>

<body>
    <div class="ordem">
        <div class="header">

            <table style="border-collapse: collapse; border: 1px solid black; width: 100%">
                <tr>
                    <th>
                        <img src="{{ public_path() . '/images/logo_premium.jpeg' }}" alt="Logo Omni">
                    </th>
                    <th align="left" class="institucional">
                        <p style="font-size: 12px;">
                            {!! $INSTITUCIONAL !!}
                        </p>
                    </th>
                </tr>
            </table>

        </div>
        <div class="cliente">
            <table style="width: 100%">
                <tr>
                    <th colspan="1">
                        <h3>ORDEM DE SERVIÇO N. {{ $OS->ID_OS }}</h3>
                    </th>
                </tr>
                <tr>
                    <td>
                        <table class="table_form" style="width: 100%">
                            <tr class="no-space">
                                <td colspan="2">
                                    <strong style="font-size: 12px;">Status:</strong>
                                    <span style="font-size: 12px;">{{ $OS->DESCRICAO }}</span>
                                </td>
                                <td>
                                    <strong style="font-size: 12px;">Data:</strong>
                                    <span style="font-size: 12px;">{{ $OS->DT_OS }} - {{ $OS->HR_OS }}</span>
                                </td>
                            </tr>
                            <tr class="no-space">
                                <td>
                                    <strong style="font-size: 12px;">Nome:</strong>
                                    <span style="font-size: 12px;">{{ $CLIENTE->NOME }}</span>
                                </td>
                                <td>
                                    <strong style="font-size: 12px;">Email:</strong>
                                    <span style="font-size: 12px;">{{ $CLIENTE->EMAIL_CONT }}</span>
                                </td>
                                <td>
                                    <strong style="font-size: 12px;">Cpf / Cnpj:</strong>
                                    <span
                                        style="font-size: 12px;">{{ isset($CLIENTE->DOCUMENTO->CPF) ? $CLIENTE->DOCUMENTO->CPF : $CLIENTE->DOCUMENTO->CNPJ }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong style="font-size: 12px;">Tel. Comercial:</strong>
                                    <span style="font-size: 12px;">{{ $CLIENTE->DDD_COMER }}
                                        {{ $CLIENTE->FONE_COMER }}</span>
                                </td>
                                <td>
                                    <strong style="font-size: 12px;">Tel. Residencial:</strong>
                                    <span style="font-size: 12px;">{{ $CLIENTE->DDD_RESID }}
                                        {{ $CLIENTE->FONE_RESID }}</span>
                                </td>
                                <td>
                                    <strong style="font-size: 12px;">Tel. Celular:</strong>
                                    <span style="font-size: 12px;">{{ $CLIENTE->DDD_CELUL }}
                                        {{ $CLIENTE->FONE_CELUL }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong style="font-size: 12px;">Rua:</strong>
                                    <span style="font-size: 12px;">{{ $CLIENTE->END_LOGRAD }},
                                        {{ $CLIENTE->END_NUMERO }}</span>
                                </td>
                                <td>
                                    <strong style="font-size: 12px;">Complemento</strong>
                                    <span style="font-size: 12px;">{{ $CLIENTE->END_COMPLE }}</span>
                                </td>
                                <td>
                                    <strong style="font-size: 12px;">Bairro</strong>
                                    <span style="font-size: 12px;">{{ $CLIENTE->END_BAIRRO }}</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
        <div style="height: 1px; with: 100%; background: #222; margin: 1px;"></div>
        <div class="produto-os">
            <table border="0" width="100%" class="table_form">
                <tr>
                    <th><span style="font-size: 12px;">Produto</span></th>
                    <th><span style="font-size: 12px;">Modelo</span></th>
                    <th><span style="font-size: 12px;">Serial</span></th>
                    <th><span style="font-size: 12px;">Acessórios</span></th>
                    <th><span style="font-size: 12px;">Prisma</span></th>
                </tr>
                <tr>
                    <td align="center"><span style="font-size: 12px;">{{ $OS->OBJETO }}</span></td>
                    <td align="center"><span style="font-size: 12px;">{{ $OS->IDENT1 }}</span></td>
                    <td align="center"><span style="font-size: 12px;">{{ $OS->IDENT2 }}</span></td>
                    <td align="center"><span style="font-size: 12px;">{{ $OS->IDENT3 }}</span></td>
                    <td align="center"><span style="font-size: 12px;">{{ $OS->IDENT4 }}</span></td>
                </tr>
                <tr>
                    <td colspan="6">
                        <div style="height: 1px; with: 100%; background: #222; margin: 1px;"></div>
                    </td>
                </tr>
                <tr>
                    <td colspan="6"><strong style="font-size: 12px;">Problema relatado: </strong><span
                            style="font-size: 12px;">{{ $OS->DEFEITO }}</span>
                </tr>
            </table>
            <div style="height: 1px; with: 100%; background: #222; margin: 1px;"></div>
        </div>
        <div class="produtos-item">
            <p><strong style="font-size: 12px; margin: 0;">Peças, Servicos e Produtos</strong></p>
            <table border="0" width="100%" class="table_form">
                <tr>
                    <td><span style="font-size: 10px;">CÓDIGO</span></td>
                    <td widtd=""><span style="font-size: 10px;">DESCRIÇÂO</span></td>
                    <td widtd="70" align="right"><span style="font-size: 10px;">VALOR UNITÁRIO</span></td>
                    <td widtd="70" align="right"><span style="font-size: 10px;">QTD</span></td>
                    <td widtd="70" align="right"><span style="font-size: 10px;">VALOR TOTAL</span></td>
                    <td widtd="90" align="right"><span style="font-size: 10px;">TÉCNICO</span></td>
                </tr>
                <tr>
                    <td colspan="100">
                        <div style="height: 1px; with: 100%; background: #222; margin: 1px;"></div>
                    </td>
                </tr>
                @foreach ($OS->ITEMS as $item)
                    <tr>
                        <td><span style="font-size: 10px;">{{ $item['ID_IDENTIFICADOR'] }}</span></td>
                        <td> <span style="font-size: 10px;">{{ $item['DESCRICAO'] }}</span></td>
                        <td align="right"><span style="font-size: 10px;">@money_format($item['VLR_UNIT'])</span></td>
                        <td align="right"><span style="font-size: 10px;">{{ intval($item['QTD_ITEM']) }}</span>
                        </td>
                        <td align="right"><span style="font-size: 10px;">@money_format($item['VLR_TOTAL'])</span></td>
                        <td align="right"><span style="font-size: 10px;">{{ $item['FUNCIONARIO']->NOME }}</span>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="100">
                        <div style="height: 1px; with: 100%; background: #222; margin: 1px;"></div>
                    </td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align:right;"> <strong style="font-size: 12px;">Valor total:
                            @money_format($OS->VLR_TOTAL)</strong> </td>
                </tr>
            </table>
        </div>
        <div class="observacoes">
            <table style="border-collapse: collapse; border: 1px solid black; width: 100%">
                <tr>
                    <td>
                        <strong style="font-size: 10px;">Observações: </strong>
                        <span id="os_observacoes" style="font-size: 10px;"">@bind_html($OS->OBSERVACAO)</span>
                    </td>
                </tr>
            </table>
        </div>
        <div class=" termos">
            <table width="100%">
                <tr>
                    <td>
                        <small>
                            <strong style="font-size: 10px;">
                                @foreach ($TERMOS as $termo)
                                    {{ $termo }}<br />
                                @endforeach
                            </strong>
                        </small>
                    </td>
                </tr>
                <tr>
                    <td width="100%">
                        <strong style="font-size: 10px; margin: 1px;">Atendido por:</strong> <span
                            style="font-size: 10px; margin: 1px;">{{ $OS->APELIDO }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong style="font-size: 10px; margin: 1px;">Técnico responsável: </strong> <span
                            style="font-size: 10px; margin: 1px;">{{ $OS->NOME_TECNICO_RESP }}</span>
                    </td>
                </tr>
                <td>
                    <small>
                        <strong style="font-size: 10px;">
                            <br />
                            <p class="disclaimer">
                                <strong>PRIVACIDADE DE DADOS (LEI N.º 13.853/2019)</strong>
                            </p>
                            <p class="disclaimer">
                                Em conformidade com a Lei Geral de Proteção de Dados Pessoais,
                                informamos que os dados pessoais coletados e constantes na Ordem de
                                Serviço serão tratados pela Omni Informática, poderão ser compartilhados
                                com o fabricante Apple sempre que necessário e com a finalidade de
                                manutenção, reparo ou substituição do seu produto Apple e serão mantidos
                                pelo prazo mínimo de 5 anos.
                            </p>
                        </strong>
                    </small>
                </td>
            </table>
        </div>

        <div class="assinatura" style="margin-top: 10px;">
            <p>
            <h4>
                <center><strong>DECLARO QUE CONCORDO COM TODAS AS CONDIÇÕES DESCRITAS ACIMA.</strong></center>
            </h4>
            </p>
            <table border="0" width="100%">
                <tr>
                    <td align="center" width="100%">
                        @if (isset($ASSINATURA))
                            <img class="assinatura-img" src="{{ $ASSINATURA ?? '' }}" alt="Assinatura"
                                style="width: 300px; height: 100px;">
                        @endif
                    </td>
                </tr>
                <tr>
                    <td align="center" width="100%"><br />_________________________________________________</td>
                </tr>
                <tr class="texto-assinatura">
                    <td align="center" width="100%"> <span style="font-size: 10px;">Assinatura do Cliente</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
