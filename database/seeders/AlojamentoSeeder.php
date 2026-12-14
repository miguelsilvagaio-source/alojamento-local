<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alojamento;

class AlojamentoSeeder extends Seeder
{
    public function run(): void
    {
        $alojamentos = [
            [1, 'Apartamento Ribeira', 'Rua da Ribeira, Porto', 'T1', 75, 2, 'Apartamento acolhedor junto ao rio Douro.'],
            [1, 'Casa do Bolhão', 'Rua de Santa Catarina, Porto', 'T2', 110, 4, 'Casa moderna no centro do Porto.'],
            [1, 'Estúdio Boavista', 'Avenida da Boavista, Porto', 'T0', 55, 2, 'Estúdio confortável e bem localizado.'],
            [1, 'Apartamento Foz', 'Rua da Foz, Porto', 'T3', 150, 6, 'Apartamento espaçoso perto da praia.'],

            [2, 'Lisboa Central', 'Rua Augusta, Lisboa', 'T1', 90, 2, 'Apartamento no coração de Lisboa.'],
            [2, 'Casa de Alfama', 'Rua de Alfama, Lisboa', 'T2', 120, 4, 'Casa tradicional num bairro histórico.'],
            [2, 'Estúdio Chiado', 'Rua do Carmo, Lisboa', 'T0', 65, 2, 'Estúdio moderno no Chiado.'],

            [3, 'Braga Centro', 'Rua do Souto, Braga', 'T1', 70, 2, 'Apartamento no centro histórico de Braga.'],
            [3, 'Casa do Bom Jesus', 'Estrada do Bom Jesus, Braga', 'T2', 100, 4, 'Casa confortável perto do Bom Jesus.'],
            [3, 'Apartamento Minho', 'Avenida da Liberdade, Braga', 'T3', 130, 6, 'Apartamento espaçoso para famílias.'],
        ];

        foreach ($alojamentos as $dados) {
            Alojamento::create([
                'cidade_id' => $dados[0],
                'nome' => $dados[1],
                'morada' => $dados[2],
                'tipologia' => $dados[3],
                'preco_noite' => $dados[4],
                'capacidade' => $dados[5],
                'descricao' => $dados[6],
            ]);
        }
    }
}