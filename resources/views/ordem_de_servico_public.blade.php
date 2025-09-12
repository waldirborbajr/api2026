<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet"> 
    
    <style>

        body {
            font-family: 'Roboto', sans-serif;
        }

        .wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .ordem{
            width: 100%;
            box-shadow: 0 2px 6px #999;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 0 100px;
        }

        .section{
            width: 100%;
        }

        .produto-os{
            margin: 8px;
        }

        .problema-relatado{
            margin: 8px;
        }

        .produtos-item{
            margin: 8px;
        }
        .observacoes{
            margin: 8px;
        }
        .termos{
            margin: 8px;
        }
        .assinatura{
            margin: 8px;
        }

        .table_form{
            width: 100%;
            overflow-y: auto;
        }

        .row{
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .table tr td {
            margin-left: 4px;
            margin-right: 4px;
        }

        h2{
            margin: 4px;
        }

        .container {
            width: 100%;
            overflow: hidden;
        }

        table {
            border: 1px solid grey;
            overflow-x: auto;
        }

        th {
            padding: 10px;
        }
        td {
            padding: 10px;
        }


        @media screen and (max-width: 500px) {
            .row {
                /* grid-template-columns: 1fr; */
            }

            table {
                display: block;
            }
        }
    </style>

</head>


<body>
    <div class="wrapper">
        <div class="ordem">
            <h2>ORDEM DE SERVIÇO</h2>
            <h2>N. {{ $OS->ID_OS }}</h2>
            <div class="section">
                <div class="row">
                    <p><strong style="font-size: 16px;">Status: </strong><span style="font-size: 16px;">{{ $OS->DESCRICAO }}</span></p>
                    <p><strong style="font-size: 16px;">Data: </strong><span style="font-size: 16px;">{{ $OS->DT_OS }} - {{ $OS->HR_OS }}</span></p>
                </div>
                <h2>Minhas informações</h2>
                <div class="row">
                    <p><strong style="font-size: 16px;">Nome: </strong><span style="font-size: 16px;">{{  $CLIENTE->NOME }}</span></p>
                    <p><strong style="font-size: 16px;">Email: </strong><span style="font-size: 16px;">{{  $CLIENTE->EMAIL_CONT }}</span></p>
                </div>
                <div class="row">
                    <p>
                        <strong style="font-size: 16px;">Tel. Comercial:</strong>
                        <span style="font-size: 16px;">{{ $CLIENTE->DDD_COMER }} {{ $CLIENTE->FONE_COMER }}</span>
                    </p>
                    <p>
                        <strong style="font-size: 16px;">Tel. Residencial:</strong>
                        <span style="font-size: 16px;">{{ $CLIENTE->DDD_RESID }} {{ $CLIENTE->FONE_RESID }}</span>
                    </p>
                </div>
                <div class="row">
                    <p>
                        <strong style="font-size: 16px;">Tel. Celular:</strong>
                        <span style="font-size: 16px;">{{ $CLIENTE->DDD_CELUL }} {{ $CLIENTE->FONE_CELUL }}</span>
                    </p>
                </div>
            </div>
            <div class="section">
                <h2>Informações do produto</h2>
                <div class="row">
                    <p><strong style="font-size: 16px;">Produto: </strong><span style="font-size: 16px;">{{ $OS->OBJETO }}</span></p>
                    <p><strong style="font-size: 16px;">Modelo: </strong><span style="font-size: 16px;">{{ $OS->IDENT1 }}</span></p>
                </div>
                <div class="row">
                    <p><strong style="font-size: 16px;">Serial: </strong><span style="font-size: 16px;">{{  $OS->IDENT2 }}</span></p>
                    <p><strong style="font-size: 16px;">Acessórios: </strong><span style="font-size: 16px;">{{  $OS->IDENT3 }}</span></p>
                </div>
                <div class="row">
                    <p><strong style="font-size: 16px;">Problema relatado: </strong><span style="font-size: 16px;">{{  $OS->DEFEITO }}</span></p>
                </div>
            </div>
            <div class="section">
                <h2>Peças, Servicos e Produtos</h2>
                <div class="container">
                    <table width="100%">
                        <tr>
                            <td><span style="font-size: 14px;">CÓDIGO</span></td>
                            <td widtd=""><span style="font-size: 14px;">DESCRIÇÂO</span></td>
                            <td widtd="70" align="right"><span style="font-size: 14px;">VALOR UNITÁRIO</span></td>
                            <td widtd="70" align="right"><span style="font-size: 14px;">QTD</span></td>
                            <td widtd="70" align="right"><span style="font-size: 14px;">VALOR TOTAL</span></td>
                            <td widtd="90" align="right"><span style="font-size: 14px;">TÉCNICO</span></td>
                        </tr>
                        @foreach ($OS->ITEMS as $item)
                        <tr>
                            <td><span style="font-size: 14px;">{{ $item['ID_IDENTIFICADOR'] }}</span></td>
                            <td> <span style="font-size: 14px;">{{  $item['DESCRICAO'] }}</span></td>
                            <td align="right"><span style="font-size: 14px;">@money_format($item['VLR_UNIT'])</span></td>
                            <td align="right"><span style="font-size: 14px;">{{  intval($item['QTD_ITEM']) }}</span></td>
                            <td align="right"><span style="font-size: 14px;">@money_format($item['VLR_TOTAL'])</span></td>
                            <td align="right"><span style="font-size: 14px;">{{ $item['FUNCIONARIO'] ? $item['FUNCIONARIO']->NOME : '' }}</span></td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
            <div class="section" style="margin-top: 20px; margin-bottom: 20px;">
                <h2>Observações: </h2>
                <table width="100%">
                    <tr>
                        <td>
                            <span >@bind_html($OS->OBSERVACAO)</span>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="section" style="margin-top: 20px; margin-bottom: 20px;">
                <table width="100%">
                    <tr>
                        <td width="100%">
                            <strong>Atendido por:</strong> <span>{{ $OS->APELIDO }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Técnico responsável: </strong> <span>{{ $OS->NOME_TECNICO_RESP }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>