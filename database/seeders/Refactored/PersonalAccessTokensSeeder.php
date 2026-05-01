<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonalAccessTokensSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('personal_access_tokens')->truncate();
                (new PersonalAccessTokensSeederChunk1())->run();
        (new PersonalAccessTokensSeederChunk2())->run();
        (new PersonalAccessTokensSeederChunk3())->run();
        (new PersonalAccessTokensSeederChunk4())->run();
        (new PersonalAccessTokensSeederChunk5())->run();
        (new PersonalAccessTokensSeederChunk6())->run();
        (new PersonalAccessTokensSeederChunk7())->run();
        (new PersonalAccessTokensSeederChunk8())->run();
        (new PersonalAccessTokensSeederChunk9())->run();
        (new PersonalAccessTokensSeederChunk10())->run();
        (new PersonalAccessTokensSeederChunk11())->run();
        (new PersonalAccessTokensSeederChunk12())->run();
        (new PersonalAccessTokensSeederChunk13())->run();
        (new PersonalAccessTokensSeederChunk14())->run();
        (new PersonalAccessTokensSeederChunk15())->run();
        (new PersonalAccessTokensSeederChunk16())->run();
        (new PersonalAccessTokensSeederChunk17())->run();
        (new PersonalAccessTokensSeederChunk18())->run();
        (new PersonalAccessTokensSeederChunk19())->run();
        (new PersonalAccessTokensSeederChunk20())->run();
        (new PersonalAccessTokensSeederChunk21())->run();
        (new PersonalAccessTokensSeederChunk22())->run();
        (new PersonalAccessTokensSeederChunk23())->run();
        (new PersonalAccessTokensSeederChunk24())->run();
        (new PersonalAccessTokensSeederChunk25())->run();
        (new PersonalAccessTokensSeederChunk26())->run();
        (new PersonalAccessTokensSeederChunk27())->run();
        (new PersonalAccessTokensSeederChunk28())->run();
        (new PersonalAccessTokensSeederChunk29())->run();
        (new PersonalAccessTokensSeederChunk30())->run();
        (new PersonalAccessTokensSeederChunk31())->run();
        (new PersonalAccessTokensSeederChunk32())->run();
        (new PersonalAccessTokensSeederChunk33())->run();
        (new PersonalAccessTokensSeederChunk34())->run();
        (new PersonalAccessTokensSeederChunk35())->run();
        (new PersonalAccessTokensSeederChunk36())->run();
        (new PersonalAccessTokensSeederChunk37())->run();
        (new PersonalAccessTokensSeederChunk38())->run();
        (new PersonalAccessTokensSeederChunk39())->run();
        (new PersonalAccessTokensSeederChunk40())->run();
        (new PersonalAccessTokensSeederChunk41())->run();
        (new PersonalAccessTokensSeederChunk42())->run();
        (new PersonalAccessTokensSeederChunk43())->run();
        (new PersonalAccessTokensSeederChunk44())->run();
        (new PersonalAccessTokensSeederChunk45())->run();
        (new PersonalAccessTokensSeederChunk46())->run();
        (new PersonalAccessTokensSeederChunk47())->run();
        (new PersonalAccessTokensSeederChunk48())->run();
        (new PersonalAccessTokensSeederChunk49())->run();
        (new PersonalAccessTokensSeederChunk50())->run();
        (new PersonalAccessTokensSeederChunk51())->run();
        (new PersonalAccessTokensSeederChunk52())->run();
        (new PersonalAccessTokensSeederChunk53())->run();
        (new PersonalAccessTokensSeederChunk54())->run();
        (new PersonalAccessTokensSeederChunk55())->run();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}