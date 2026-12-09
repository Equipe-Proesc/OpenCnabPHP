<?php
namespace CnabPHP\Tests;

use CnabPHP\Remessa;
use PHPUnit\Framework\TestCase;

/**
 * Remessa Caixa SIGCB: leiaute 101/060 (beneficiario com 6 digitos) e 107/067 (7 digitos).
 */
class RemessaCaixaBeneficiarioTest extends TestCase
{
    /**
     * @return array
     */
    public function beneficiarios()
    {
        return array(
            '7 digitos' => array('0959796', '107', '067', '0959796', '0000000', '000000'),
            '6 digitos' => array('959796', '101', '060', '959796', '00000000', '959796'),
        );
    }

    /**
     * @test
     * @dataProvider beneficiarios
     * @param string $beneficiario
     * @param string $versaoArquivo
     * @param string $versaoLote
     * @param string $benefNoArquivo
     * @param string $usoCaixaArquivo
     * @param string $convenioLote
     */
    public function geraPosicoesDoLeiaute($beneficiario, $versaoArquivo, $versaoLote, $benefNoArquivo, $usoCaixaArquivo, $convenioLote)
    {
        $linhas = $this->geraLinhas($beneficiario);
        $tamanho = strlen($beneficiario);

        foreach (array_slice($linhas, 0, 6) as $linha) {
            $this->assertEquals(240, strlen($linha));
        }

        $this->assertEquals($benefNoArquivo . $usoCaixaArquivo, substr($linhas[0], 58, 14));
        $this->assertEquals($versaoArquivo, substr($linhas[0], 163, 3));

        $this->assertEquals($versaoLote, substr($linhas[1], 13, 3));
        $this->assertEquals($beneficiario, substr($linhas[1], 33, $tamanho));
        $this->assertEquals($convenioLote, substr($linhas[1], 59, 6));

        $this->assertEquals($beneficiario, substr($linhas[2], 23, $tamanho));
        $this->assertEquals('14' . '000000001234567' . '1', substr($linhas[2], 40, 18));
        $this->assertEquals('20122026', substr($linhas[2], 77, 8));
        $this->assertEquals('000000000010050', substr($linhas[2], 85, 15));
        $this->assertEquals('09' . '0000000000', substr($linhas[2], 227, 12));
    }

    /**
     * @param string $beneficiario
     * @return array
     */
    private function geraLinhas($beneficiario)
    {
        $remessa = new Remessa('104', 'cnab240_SIGCB', array(
            'nome_empresa' => 'ESCOLA TESTE',
            'tipo_inscricao' => 2,
            'numero_inscricao' => '12.345.678/0001-90',
            'agencia' => '1234',
            'agencia_dv' => '5',
            'conta' => '1234',
            'conta_dv' => '1',
            'codigo_beneficiario' => $beneficiario,
            'codigo_beneficiario_dv' => '0',
            'numero_sequencial_arquivo' => 1,
            'situacao_arquivo' => 'T',
        ));
        $lote = $remessa->addLote(array('tipo_servico' => 1));
        $lote->inserirDetalhe(array(
            'codigo_movimento' => 1,
            'nosso_numero' => '1234567',
            'seu_numero' => '123456',
            'especie_titulo' => 'DM',
            'valor' => 100.5,
            'emissao_boleto' => 2,
            'protestar' => 3,
            'prazo_protesto' => 0,
            'nome_pagador' => 'FULANO',
            'tipo_inscricao' => 1,
            'numero_inscricao' => '123.456.789-09',
            'endereco_pagador' => 'RUA X, 1',
            'bairro_pagador' => 'CENTRO',
            'cep_pagador' => '64000-000',
            'cidade_pagador' => 'TERESINA',
            'uf_pagador' => 'PI',
            'data_vencimento' => '2026-12-20',
            'data_emissao' => '2026-12-09',
            'baixar' => 1,
            'prazo_baixar' => 30,
            'codigo_desconto' => 1,
            'data_desconto' => '2026-12-20',
            'vlr_desconto' => '5.00',
            'codigo_multa' => 2,
            'data_multa' => '2026-12-20',
            'vlr_multa' => 2,
            'codigo_juros' => 2,
            'vlr_juros' => 1,
        ));

        return preg_split("/\r\n|\n/", $remessa->getText());
    }
}
