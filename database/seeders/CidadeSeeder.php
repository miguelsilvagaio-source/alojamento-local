<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cidade;

class CidadeSeeder extends Seeder
{
    public function run(): void
    {
        Cidade::create([
            'nome' => 'Porto',
            'distrito' => 'Porto',
            'descricao' => 'Cidade do norte de Portugal, conhecida pela Ribeira e pelo rio Douro.'
        ]);

        Cidade::create([
            'nome' => 'Lisboa',
            'distrito' => 'Lisboa',
            'descricao' => 'Capital de Portugal, conhecida pela sua história e monumentos.'
        ]);

        Cidade::create([
            'nome' => 'Braga',
            'distrito' => 'Braga',
            'descricao' => 'Cidade histórica conhecida pelo Bom Jesus e pelo seu património.'
        ]);
    }
}