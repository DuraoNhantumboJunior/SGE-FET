<?php

namespace Database\Seeders\Support;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Gera uma "Ficha de Inscrição Semestral" de demonstração com o layout do
 * documento oficial da Direcção de Registo Académico da UP Maputo
 * (A4, Courier, emblema da UP no topo, tabela de disciplinas e assinatura).
 *
 * O PDF é escrito à mão (sem DomPDF) para gerar dezenas de ficheiros sem
 * esgotar a memória. As posições abaixo foram medidas no documento original,
 * em pontos, a contar do canto superior esquerdo.
 */
class FichaInscricaoPdf
{
    private const ALTURA_PAGINA = 841.89;

    private const LARGURA_PAGINA = 595.28;

    private const ESPESSURA_LINHA = 0.57;

    private static ?array $emblema = null;

    private string $conteudo = '';

    /**
     * @param  Carbon  $impressoEm  dia em que o estudante imprimiu a ficha (antes de anexar ao pedido)
     */
    public function gerar(User $estudante, Carbon $impressoEm): string
    {
        $this->conteudo = '';

        $semestre = $impressoEm->month >= 7 ? 2 : 1;
        $ano = $impressoEm->year;
        $semente = crc32($estudante->student_id . $ano . $semestre);

        // Inscrição feita no arranque do semestre (fevereiro ou fins de julho/agosto).
        $emitidoEm = $semestre === 1
            ? Carbon::create($ano, 2, 3 + $semente % 20, 8 + $semente % 8, $semente % 60)
            : Carbon::create($ano, 7, 22 + $semente % 20, 8 + $semente % 8, $semente % 60);
        $emitidoEm = $emitidoEm->min($impressoEm);

        $numeroInscricao = sprintf('%020d', 1700000 + $semente % 99000);

        // Emblema da UP centrado no topo
        $this->imagem(264, 28, 67, 43);

        // Cabeçalho
        $this->texto(230, 88.5, 'DIRECÇÃO DE REGISTO ACADÉMICO', 11, true);
        $this->linha(71, 91, 539, 91);
        $this->retangulo(57, 96, 539, 111);
        $this->texto(205, 108.4, 'FICHA DE INSCRIÇÃO SEMESTRAL', 11, true);

        // Número, via e data de emissão
        $this->texto(60, 134.8, 'Inscricão nº: ');
        $this->retangulo(136, 125, 250, 139);
        $this->texto(139, 134.8, $numeroInscricao, 9, true);
        $this->texto(275, 134.8, '1. Via');
        $this->texto(374, 134.8, 'Emitido em: ');
        $this->texto(442, 134.8, $emitidoEm->format('H:i d-m-Y'), 9, true);

        // Dados do estudante
        $this->texto(60, 163.8, 'Dados do Estudante:', 9, true);
        $this->texto(343, 163.8, 'Ano Lectivo:');
        $this->texto(414, 163.8, (string) $ano, 9, true);
        $this->texto(454, 163.8, (string) $semestre, 9, true);
        $this->texto(465, 163.8, '.º Semestre');
        $this->linha(57, 167, 539, 167);

        $nome = Str::upper(Str::ascii($estudante->name));
        $this->texto(60, 176.8, 'Estudante: ');
        $this->texto(119, 176.8, $nome, 9, true);
        $xNumero = max(274, 119 + $this->largura($nome, 9) + 15);
        $this->texto($xNumero, 176.8, 'Nº: ');
        $this->texto($xNumero + 26, 176.8, $estudante->student_id, 9, true);

        $this->texto(60, 187.8, 'Curso:');
        $this->texto(102, 187.8, Str::after($estudante->curso, 'Licenciatura em '), 9, true);

        $this->texto(60, 198.8, 'Habilitação em:');
        $this->texto(155, 198.8, $this->habilitacao($estudante->habilitacoes), 9, true);

        $this->texto(60, 209.8, 'Extensão:');
        $this->texto(116, 209.8, 'UNIVERSIDADE PEDAGÓGICA DE MAPUTO', 9, true);
        $this->texto(314, 209.8, 'Campus:');
        $this->texto(357, 209.8, 'UP-Sede', 9, true);
        $this->linha(57, 213, 539, 213);

        // Tabela de disciplinas (só o cabeçalho, como no documento original)
        $this->texto(60, 233, 'Estudante inscrito nas seguintes disciplinas:', 8);
        foreach ([[57, 85], [85, 334], [334, 403], [403, 471], [471, 539]] as [$x1, $x2]) {
            $this->retangulo($x1, 235, $x2, 247);
        }
        $this->texto(61, 244, 'Ord.', 8, true);
        $this->texto(164, 244, 'Nome da Disciplina:', 8, true);
        $this->texto(356, 244, 'Nível', 8, true);
        $this->texto(427, 244, 'Sem.', 8, true);
        $this->texto(493, 244, 'Turma', 8, true);

        // Rodapé
        $this->texto(60, 289.3, 'Impresso no dia ' . $impressoEm->format('d-m-Y'), 7, true);
        $this->texto(322, 291.3, str_repeat('_', 49), 7, true);
        $this->texto(417, 305.3, 'Auto', 7, true);

        return $this->montar();
    }

    private function habilitacao(?string $habilitacoes): string
    {
        return match ($habilitacoes) {
            null, '', 'Geral' => 'Geral',
            'Desenvolvimento de Sistemas' => 'Minor em Eng. de Desenvolvimento de Sistemas',
            default => 'Minor em ' . $habilitacoes,
        };
    }

    /**
     * Escreve texto com a linha de base a $yTopo pontos do topo da página.
     */
    private function texto(float $x, float $yTopo, string $texto, float $tamanho = 9, bool $negrito = false): void
    {
        $texto = mb_convert_encoding($texto, 'Windows-1252', 'UTF-8');
        $texto = strtr($texto, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
        $fonte = $negrito ? '/F2' : '/F1';
        $y = round(self::ALTURA_PAGINA - $yTopo, 2);

        $this->conteudo .= "BT {$fonte} {$tamanho} Tf 1 0 0 1 {$x} {$y} Tm ({$texto}) Tj ET\n";
    }

    private function linha(float $x1, float $yTopo1, float $x2, float $yTopo2): void
    {
        $y1 = round(self::ALTURA_PAGINA - $yTopo1, 2);
        $y2 = round(self::ALTURA_PAGINA - $yTopo2, 2);

        $this->conteudo .= self::ESPESSURA_LINHA . " w {$x1} {$y1} m {$x2} {$y2} l S\n";
    }

    private function retangulo(float $x1, float $yTopo1, float $x2, float $yTopo2): void
    {
        $y = round(self::ALTURA_PAGINA - $yTopo2, 2);
        $largura = $x2 - $x1;
        $altura = $yTopo2 - $yTopo1;

        $this->conteudo .= self::ESPESSURA_LINHA . " w {$x1} {$y} {$largura} {$altura} re S\n";
    }

    private function imagem(float $x, float $yTopo, float $largura, float $altura): void
    {
        if (self::emblema() === null) {
            return;
        }

        $y = round(self::ALTURA_PAGINA - $yTopo - $altura, 2);
        $this->conteudo .= "q {$largura} 0 0 {$altura} {$x} {$y} cm /Im1 Do Q\n";
    }

    /** Courier é monoespaçada: cada carácter mede 0,6 × o tamanho da letra. */
    private function largura(string $texto, float $tamanho): float
    {
        return mb_strlen($texto) * 0.6 * $tamanho;
    }

    /**
     * Emblema da UP convertido uma vez para JPEG (fundo branco), para embutir com DCTDecode.
     *
     * @return array{dados: string, largura: int, altura: int}|null
     */
    private static function emblema(): ?array
    {
        if (self::$emblema !== null) {
            return self::$emblema ?: null;
        }

        $origem = public_path('img/upm_logo_dark.PNG');
        if (! is_file($origem) || ! function_exists('imagecreatefrompng')) {
            self::$emblema = [];

            return null;
        }

        $png = imagecreatefrompng($origem);
        $largura = imagesx($png);
        $altura = imagesy($png);
        $fundo = imagecreatetruecolor($largura, $altura);
        imagefill($fundo, 0, 0, imagecolorallocate($fundo, 255, 255, 255));
        imagecopy($fundo, $png, 0, 0, 0, 0, $largura, $altura);

        ob_start();
        imagejpeg($fundo, null, 90);
        $dados = ob_get_clean();

        return self::$emblema = ['dados' => $dados, 'largura' => $largura, 'altura' => $altura];
    }

    private function montar(): string
    {
        $emblema = self::emblema();
        $xobject = $emblema ? ' /XObject << /Im1 6 0 R >>' : '';

        $objetos = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . self::LARGURA_PAGINA . ' ' . self::ALTURA_PAGINA . ']'
                . " /Resources << /Font << /F1 4 0 R /F2 5 0 R >>{$xobject} >> /Contents " . ($emblema ? 7 : 6) . ' 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Courier-Bold /Encoding /WinAnsiEncoding >>',
        ];

        if ($emblema) {
            $objetos[] = "<< /Type /XObject /Subtype /Image /Width {$emblema['largura']} /Height {$emblema['altura']}"
                . ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' . strlen($emblema['dados'])
                . " >>\nstream\n{$emblema['dados']}\nendstream";
        }

        $objetos[] = '<< /Length ' . strlen($this->conteudo) . " >>\nstream\n{$this->conteudo}endstream";

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $posicoes = [];
        foreach ($objetos as $i => $objeto) {
            $posicoes[] = strlen($pdf);
            $pdf .= ($i + 1) . " 0 obj\n{$objeto}\nendobj\n";
        }

        $xref = strlen($pdf);
        $total = count($objetos) + 1;
        $pdf .= "xref\n0 {$total}\n0000000000 65535 f \n";
        foreach ($posicoes as $posicao) {
            $pdf .= sprintf("%010d 00000 n \n", $posicao);
        }

        return $pdf . "trailer\n<< /Size {$total} /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
