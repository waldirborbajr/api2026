<?php

namespace App\Services\NotasFiscais;

use App\Http\Helpers\ConfigContext;
use App\Models\KbbProductsDetail;
use App\Models\TbOs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreateInvoice
{
    private $request;
    private $user;
    private $idNfVenda;
    private $idNfNumero;
    private $cfopSelecionado;
    private $totalProducts = 0;
    private $data_json = [];
    private $notes = "";

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->user = Auth::guard('api')->user();

        $this->notes = $this->request->OBSERVACAO;

        $this->run();
    }

    public function getNfNumero()
    {
        return $this->idNfNumero;
    }

    private function run()
    {
        $this->validateIfHasStockItem();

        throw_if(count($this->request->ITEMS) === 0, new \Exception("Necessário adicionar algum item para emissão da nota", Response::HTTP_BAD_REQUEST));

        foreach ($this->request->ITEMS as $index => $item) {
            throw_if(!filled($item['CST']), new \Exception("Preencha o CST do iten", Response::HTTP_BAD_REQUEST));
        }

        $this->addNotesWithValuesKbb();

        $this->setCfopSelecionado();

        $this->generateNextId();

        try {
            DB::table('TB_NFVENDA')->insert($this->getDataTbNfVenda());

            $this->setNfVenda();

            DB::table('TB_NFE')->insert($this->getDataTbNfe());
            DB::table('TB_A2_PAF')->insert($this->getDataTbA2Paf());

            $this->setItems();

            DB::table('TB_NFVENDA_TOT')->where('ID_NFVENDA', $this->idNfVenda)->update($this->getTbNfVendaTot());

            $this->setTbOsNfVenda();

            $this->updateOs();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage(), $e->getCode());
        }

        return $this->idNfVenda;
    }

    private function addNotesWithValuesKbb()
    {
        foreach ($this->request->ITEMS as $index => $item) {

            $pn = $this->getPartNumber($item['DESCRICAO']);

            $kbb = $this->findKbb($pn);

            if (!is_null($kbb)) {
                $total =  $kbb->det_vProd + $kbb->det_IPI_vIPI + $kbb->det_ICMS_CST;
                $this->notes .= "\nOS: {$this->request->get('ID_OS')}- PN:{$pn} - Valor: {$total}";
            } else {
                $this->notes .= "\nOS: {$this->request->get('ID_OS')}- PN:{$pn} - Valor: Não encontrado";
            }
        }
    }

    private function validateIfHasStockItem()
    {
        foreach ($this->request->ITEMS as $index => $item) {
            $stock = DB::table('TB_EST_PRODUTO')->where('ID_IDENTIFICADOR', $item['ID_IDENTIFICADOR'])->first();

            throw_if(is_null($stock), new \Exception("Item não encontrado na tabela: TB_EST_PRODUTO", Response::HTTP_NOT_FOUND));

            throw_if($stock->QTD_ATUAL == '0.0000', new \Exception("Quantidade em estoque insuficiente: " . $item['ID_IDENTIFICADOR'], Response::HTTP_NOT_FOUND));
        }
    }

    private function setTbOsNfVenda()
    {
        $data = DB::select("SELECT * FROM TB_NFV_ITEM WHERE ID_NFVENDA = " . $this->idNfVenda);
        $tbOsItems = DB::select('SELECT * FROM TB_OS_ITEM a WHERE a.ID_OS = ' . $this->request->ID_OS);

        foreach ($tbOsItems as $key => $item) {

            $idNfvitem = null;

            foreach ($data as $tbNfvItem) {
                if (strval($tbNfvItem->ID_IDENTIFICADOR) == strval($item->ID_IDENTIFICADOR)) {
                    $idNfvitem = $tbNfvItem->ID_NFVITEM;
                }
            }

            if (!is_null($idNfvitem)) {

                $arr = [
                    'ID_NFVITEM' => $idNfvitem,
                    'ID_ITEMOS' => $tbOsItems[$key]->ID_ITEMOS,
                ];

                $this->data_json['TB_OS_NFVENDA']  = json_encode($arr);

                DB::table('TB_OS_NFVENDA')->insert($arr);

                $cst = null;
                foreach ($this->request->ITEMS as $itemsNf) {
                    if (strval($itemsNf['ID_IDENTIFICADOR']) == strval($item->ID_IDENTIFICADOR)) {
                        $cst = $itemsNf['CST'];
                    }
                }

                DB::table('TB_NFV_ITEM_ICMS')->insert($this->getTbNfvItemIcms($idNfvitem, $cst));
            }
        }
    }

    private function setNfVenda()
    {
        $tbNfVenda = DB::table('TB_NFVENDA')->where('NF_NUMERO', $this->idNfNumero)->get();

        throw_if(count($tbNfVenda) === 0, new \Exception("Não foi possível gerar o próximo ID da nota (TB_NFVENDA)", Response::HTTP_BAD_REQUEST));

        $this->idNfVenda = $tbNfVenda[0]->ID_NFVENDA;
    }


    private function generateNextId()
    {
        // try {

        $sql = 'SELECT a.NF_PROXIMA FROM TB_NFVENDA_GEN_ID a where a.NF_SERIE = ' . env('NF_SERIE') . ' and a.NF_MODELO = ' . env('NF_MODELO');

        $id = DB::select($sql);

        throw_if(count($id) === 0, new \Exception("Não foi possível gerar o próximo ID da nota (TB_NFVENDA_GEN_ID)", Response::HTTP_BAD_REQUEST));

        $this->idNfNumero = $id[0]->NF_PROXIMA;

        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     throw new \Exception($e->getMessage(), $e->getCode());
        // }
    }

    private function setCfopSelecionado()
    {
        $this->cfopSelecionado = DB::select("SELECT * FROM TB_NAT_OPERACAO WHERE CFOP = " . $this->request->CFOP);

        throw_if(count($this->cfopSelecionado) === 0, new \Exception("Não foi possível localizar o CFOP (TB_NAT_OPERACAO)", Response::HTTP_BAD_REQUEST));
        $this->cfopSelecionado = $this->cfopSelecionado[0];
    }

    private function updateOs()
    {
        $tbOs = TbOs::find($this->request->ID_OS);
        $tbOs->update([
            'ID_STATUS' => 9
        ]);
        $tbOs->save();
    }

    private function getTbNfVendaTot()
    {
        $arr = [
            'TOT_DESCONTO' => '0',
            'TOT_ITEM' => $this->totalProducts,
            'TOT_FRETE' => '0',
            'TOT_SEGURO' => '0',
            'TOT_DESPESA' => '0',
            'TOT_ICMS' => '0',
            'TOT_ST' => '0',
            'TOT_PIS' => '0',
            'TOT_IPI' => null,
            'TOT_ISS' => null,
            'TOT_COFINS' => null,
            'TOT_BC_ST' => '0',
            'TOT_BC_ICMS' => $this->totalProducts,
            'TOT_BC_ISS' => null,
            'TOT_SERVICO' => '0',
            'TOT_PRODUTO' => $this->totalProducts,
            'TOT_NF' => $this->totalProducts,
            'TOT_VLR_ICM_DESO' => null,
            'TOT_TOTTRIB' => '0',
            'TOT_TRIB_FED' => '0',
            'TOT_TRIB_EST' => '0',
            'TOT_TRIB_MUN' => '0',
            'TOT_PIS_PRODUTO' => '0',
            'TOT_PIS_SERVICO' => '0',
            'TOT_COFINS_PRODUTO' => '0',
            'TOT_COFINS_SERVICO' => '0',
            'TOT_RET_PIS_COF_CSLL' => '0',
            'TOT_FCP_ST' => '0',
        ];

        $this->data_json['TB_NFVENDA_TOT']  = json_encode($arr);

        return $arr;
    }

    public function getTbNfvItemIcms($id_nfvitem, $cst)
    {
        return [
            'ID_NFVITEM' => $id_nfvitem,
            'POR_BC_ICMS' => '100.0000',
            'ALIQ_ICMS' => '0.0000',
            'VLR_ICMS' => '0',
            'CST_ICMS' => $cst,
            'VLR_BC_ICMS' => $this->totalProducts,
        ];
    }

    private function findKbb($pn)
    {
        return KbbProductsDetail::where('det_cProd', $pn)->where('det_xPed', 'like', "%{$this->request->get('ID_OS')}%")->first();
    }

    private function getDataTbNfVenda()
    {
        $arr = [
            'ID_NFVENDA' => 0,
            'ID_NATOPE' => $this->cfopSelecionado->ID_NATOPE,
            'ID_VENDEDOR' => strval($this->request->VENDEDOR_ID),
            'ID_CLIENTE' => strval($this->request->CLIENTE_ID),
            'NF_NUMERO' =>  $this->idNfNumero,
            'NF_SERIE' => env('NF_SERIE'),
            'NF_MODELO' => env('NF_MODELO'),
            'DT_EMISSAO' => str_replace("-", ".", $this->request->DATA_EMISSAO),
            'DT_SAIDA' => str_replace("-", ".", $this->request->DATA_SAIDA),
            'HR_SAIDA' => $this->request->HORA_SAIDA,
            'ESPECIE' => null,
            'TIPO_FRETE' => 9,
            'PES_LIQUID' => 0,
            'PES_BRUTO' => 0,
            'STATUS' => 'E',
            'ENT_SAI' => '1',
            'ID_FMAPGTO' => '1',
            'ID_PARCELA' => '1',
            'MARCA' => null,
            'QTD_VOLUM' => 0,
            'NUM_VOLUM' => null,
            'PROD_REV' => 'N',
            'SOMA_FRETE' => 'N',
            'VLR_TROCO' => 0,
            'IND_PRES' => '1',
            'IND_IE_DEST' => '9',
            'DESCONTO_CONDICIONAL' => 'S',
            'INF_COMP_FIXA' => null,
            'INF_COMP_EDIT' => $this->notes,
            'ENDERECO_ENTREGA' => 'N',
            'ENVIO_API' => now()->format('d.m.Y H:i'),
            'VLR_JUROS_PARCELAMENTO' => 0,
            'SUBTRAI_ICMS_DESON' => 'S',
            'ID_FORNEC_RETIRADA' => null,
            'ID_CLIENTE_ENTREGA' => null,
            'IND_INTERMED' => 0,
            'ID_INTERMED' => null,
            'NOTA_EMPENHO_COMPRA' => null,
            'PEDIDO_COMPRA' => null,
            'CONTRATO_COMPRA' => null,
            'IMPOSTOS_AJUSTADOS_GR' => null,
            'ID_TAB_PRECO' => null,
        ];

        $this->data_json['TB_NF_VENDA']  = json_encode($arr);
        return $arr;
    }

    private function getDataTbNfe()
    {
        $arr = [
            'ID_REGISTRO' => 0,
            'ID_NFE' => null,
            'ID_NFVENDA' => $this->idNfVenda,
            'EMISSAO' => str_replace("-", ".", $this->request->DATA_EMISSAO),
            'RECIBO' => null,
            'PROTOCOLO' => null,
            'STATUS' => null,
            'STATUS_DES' => null,
            'DATA_HORA' => null,
            // 'DATA_HORA' => str_replace("-", "/", $this->request->DATA_EMISSAO) . " " . $this->request->HORA_SAIDA,
            'TIPO' => 1,
            'AMBIENTE' => 1,
            'HR_EMISSAO' => $this->request->HORA_SAIDA,
        ];

        $this->data_json['TB_NFE']  = json_encode($arr);

        return $arr;
    }

    private function getPartNumber($description)
    {
        preg_match("/\(.*\)/", $description, $pn);
        return trim(substr($pn[0], 1, -1));
    }

    private function getDataTbA2Paf()
    {
        $chave_hexadecimal = strtoupper(bin2hex(openssl_random_pseudo_bytes(16)));

        $arr = [
            'ID' => 0,
            'ID_NUMPAG' => null,
            'ID_NFVENDA' => $this->idNfVenda,
            'ID_NFMANUAL' => null,
            'CHAVE' => $chave_hexadecimal,
            'ID_NUMPAG_NFCE' => null,
            'ID_NFCOMPRA' => null,
        ];

        $this->data_json['TB_A2_PAF']  = json_encode($arr);

        return $arr;
    }


    private function setItems()
    {
        $items = [];

        $this->totalProducts = 0;

        foreach ($this->request->ITEMS as $index => $item) {

            $item["QTD_ITEM"] = strval($item['QTD_ITEM']);
            $item["VLR_UNIT"] = doubleval($item['VLR_UNIT']);
            $item["VLR_TOTAL"] = doubleval($item['VLR_TOTAL']);

            $this->totalProducts += $item["VLR_TOTAL"];

            $items[] = [
                'ID_NFVITEM' => 0,
                'ID_NFVENDA' => $this->idNfVenda,
                'ID_IDENTIFICADOR' => $item['ID_IDENTIFICADOR'],
                'CFOP' => $this->request->CFOP,
                'NUM_ITEM' => $index + 1,
                'QTD_ITEM' => $item['QTD_ITEM'],
                'UNI_MEDIDA' => 'UN',
                'VLR_TOTAL' => $item['VLR_TOTAL'],
                'VLR_DESC' => '0',
                'VLR_CUSTO' => '0',
                'PRC_LISTA' => '0',
                'CF' => null,
                'VLR_FRETE' => '0',
                'VLR_SEGURO' => '0',
                'VLR_DESPESA' => '0',
                'RET_PIS_COF_CSLL' => '0',
                'RET_IRRF' => '0',
                'COD_ENQ' => null,
                'COD_BASE' => null,
                'CSOSN' => $this->user->ID_SHIP == ConfigContext::ID_SHIP_CURITIBA ? null : $this->request->CSOSN,
                'NPED_COMPRA' => null,
                'ITEM_COMPRA' => null,
                'VLR_TOTTRIB' => '0',
                'FCI' => null,
                'VLR_ICM_DESO' => null,
                'ID_MOTIVO_DESO' => null,
                'EST_BX' => 'N',
                'VLR_TRIB_FED' => '0',
                'VLR_TRIB_EST' => '0',
                'VLR_TRIB_MUN' => '0',
                'INCLUIR_FATURA' => 'S',
                'VLR_UNIT' => $item['VLR_UNIT'],
                'IMP_MANUAL' => "",
                'VLR_RETENCAO' => '0',
                'REFERENCIA' => null,
                'CODPROMOSCANNTECH' => 0,
                'VLR_MEDIO' => '0',
                'VLR_DESC_SCANN' => null,
                'OBSERVACAO' => null,
                'VLR_TOTAL_ORIGINAL' => $item['VLR_UNIT'],
                'PORC_DIFERIMENTO' => '0',
                'ITEM_DAV' => '0',
                'NPED_DAV' => '',
                'ID_TAB_PRECO' => null,
                'VALOR_PIS_COFINS_MANUAL' => 'N',
                'CHASSI' => "",
                'NUMERO_MOTOR' => "",
                'SERIE_VEICULO' => "",
                'ANO_MODELO' => "",
                'ANO_FABRICACAO' =>  "",
                'COD_MARCA_MODELO' => "",
                'POTENCIA_VEICULO' => "",
                'CILINDRADA_VEICULO' => "",
                'DIST_ENTRE_EIXO' => '0',
                'CAPACIDADE_TRACAO' => '0',
                'PESO_LIQ_VEICULO' => '0',
                'PESO_BRUTO_VEICULO' => '0',
                'TIPO_PINTURA_VEICULO' => '',
                'CAP_LOTACAO_VEICULO' => '0',
                'COD_COR_VEICULO' => "",
                'DESC_COR_VEICULO' => "",
                'TPOP' => "",
                'TPCOMB' => "",
                'TPVEIC' => "",
                'ESPVEIC' => "",
                'VIN' => "",
                'CONDVEIC' => "",
                'CCORDENTRAN' => "",
                'TPREST' => "",
                'IMP_COMP_TROCA' => 'N',
            ];
        }

        foreach ($items as $index => $item) {
            DB::table('TB_NFV_ITEM')->insert($item);
        }

        $this->data_json['TB_NFV_ITEM']  = json_encode($items);

        return $items;
    }
}
