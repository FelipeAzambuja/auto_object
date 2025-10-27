<?php

use FelipeAz\AutoObject\AutoObject;
use PHPUnit\Framework\TestCase;

class AutoObjectTest extends TestCase
{
    public function testPermiteAcessoPorPropriedadeComNome()
    {
        $obj = new AutoObject();
        $obj->nome = 'Felipe';

        $this->assertEquals('Felipe', $obj->nome);
    }

    public function testCriaSubObjetosAutomaticamenteAoAcessarPropriedadesNaoExistentes()
    {
        $obj = new AutoObject();
        $obj->empresa->nome = 'NEWBGP';

        $this->assertEquals('NEWBGP', $obj->empresa->nome);
    }

    public function testPermiteAcessoTantoPorPropQuantoPorIndice()
    {
        $obj = new AutoObject();
        $obj->idade = 30;
        $obj['cidade'] = 'Praia Grande';

        $this->assertEquals(30, $obj['idade']);
        $this->assertEquals('Praia Grande', $obj->cidade);
    }

    public function testPermiteAcessoEncadeadoMisturando()
    {
        $obj = new AutoObject();
        $obj->cliente['endereco']->cidade = 'São Paulo';

        $this->assertEquals('São Paulo', $obj['cliente']['endereco']['cidade']);
    }

    public function testSuportaArraysNumericosComo()
    {
        $obj = new AutoObject();
        $obj->itens[0]->descricao = 'Produto X';

        $this->assertEquals('Produto X', $obj->itens[0]->descricao);
    }

    public function testConverteParaJsonCorretamente()
    {
        $obj = new AutoObject();
        $obj->nome = 'Felipe';
        $obj->dados->cidade = 'Praia Grande';

        $json = json_encode($obj, JSON_PRETTY_PRINT);
        $data = json_decode($json, true);

        $this->assertEquals([
            'nome' => 'Felipe',
            'dados' => ['cidade' => 'Praia Grande']
        ], $data);
    }

    public function testRecriaCorretamenteApartirDeUmArray()
    {
        $array = [
            'a' => 1,
            'b' => ['c' => 2, 'd' => 3]
        ];

        $obj = AutoObject::fromArray($array);

        $this->assertEquals(2, $obj->b->c);
        $this->assertEquals(3, $obj['b']['d']);
    }

    public function testRecriaCorretamenteApartirDeUmJson()
    {
        $json = '{"nome":"Felipe","endereco":{"cidade":"Praia Grande"}}';

        $obj = AutoObject::fromJson($json);

        $this->assertEquals('Felipe', $obj->nome);
        $this->assertEquals('Praia Grande', $obj->endereco->cidade);
    }

    public function testMantemCompatibilidadeTotalEntreEncadeamentoEIndice()
    {
        $obj = new AutoObject();

        $obj->foo = 'bar';
        $this->assertEquals('bar', $obj['foo']);

        $obj['baz'] = 'qux';
        $this->assertEquals('qux', $obj->baz);
    }

    public function testPermiteMisturarTiposPrimitivosEObjetos()
    {
        $obj = new AutoObject();

        $obj->nome = 'Felipe';
        $obj->empresa->nome = 'NEWBGP';
        $obj->empresa->funcionarios = ['Ana', 'Carlos'];

        $this->assertEquals('Carlos', $obj->empresa->funcionarios[1]);
    }
}