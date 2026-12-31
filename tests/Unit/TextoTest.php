<?php

namespace Tests\Unit;

use App\Support\Texto;
use PHPUnit\Framework\TestCase;

class TextoTest extends TestCase
{
    public function test_guarda_sem_html_e_com_paragrafos_separados(): void
    {
        $this->assertSame("Um\n\nDois & três", Texto::limpar("  <p>Um</p>  \r\n\r\n\r\n\r\n<script>Dois</script> & três\r\n"));
        $this->assertNull(Texto::limpar(" \n "));
        $this->assertNull(Texto::limpar(null));
    }

    public function test_nao_engole_o_sinal_de_menor_do_texto(): void
    {
        $this->assertSame('a < b e 3 <4', Texto::limpar('a < b e 3 <4'));
    }

    public function test_separa_os_paragrafos(): void
    {
        $this->assertSame(["Um\nainda um", 'Dois'], Texto::paragrafos("Um\nainda um\n \nDois\n\n"));
        $this->assertSame([], Texto::paragrafos(null));
    }

    public function test_resume_sem_cortar_palavra(): void
    {
        $this->assertSame('Uma frase…', Texto::resumir("Uma\n\nfrase comprida", 12));
    }
}
