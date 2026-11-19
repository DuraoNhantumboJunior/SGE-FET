<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Senha comum a todos os utilizadores semeados (ambiente de desenvolvimento).
     */
    public const SENHA_PADRAO = 'OlaFET2026';

    /**
     * O sistema "entrou em funcionamento" há este número de meses.
     * Todas as datas semeadas são relativas ao dia em que o seeder corre.
     */
    public const MESES_EM_FUNCIONAMENTO = 2;

    /**
     * Uma conta por nível de acesso. 'dia' = dias depois da entrada em funcionamento.
     */
    private const CONTAS_POR_NIVEL = [
        [
            'name' => 'Edmilson Bié',
            'email' => 'edmilsonbie210+admin@gmail.com',
            'role' => User::ROLE_ADMIN,
            'contacto' => '840000002',
            'nacionalidade' => 'Moçambicana',
            // A tabela users exige estes campos de estudante; o admin usa valores de marcação.
            'bi' => 'ADMIN-BI-0001',
            'student_id' => 'ADMIN-0001',
            'curso' => 'Administração',
            'habilitacoes' => null,
            'regime' => 'laboral',
            'dia' => 0,
        ],
        [
            'name' => 'Edmilson Bié',
            'email' => 'edmilsonbie210+estudante@gmail.com',
            'role' => User::ROLE_ESTUDANTE,
            'contacto' => '840000001',
            'nacionalidade' => 'Moçambicana',
            'bi' => '110100000001E',
            'student_id' => '01.0001.2026',
            'curso' => 'Licenciatura em Informática',
            'habilitacoes' => 'Desenvolvimento de Sistemas',
            'regime' => 'laboral',
            'dia' => 1,
        ],
    ];

    /**
     * Utilizadores que já existiam na base fet_credenciais (dump de 2026-04-23).
     * 'email_antigo' permite encontrar e editar o registo existente.
     */
    private const UTILIZADORES_EXISTENTES = [
        [
            // Substitui os dados de Durão Paulino Nhantumbo Júnior por um estudante fictício.
            'email_antigo' => 'duraojnr@gmail.com',
            'name' => 'Celso Armando Macuácua',
            'email' => 'celso.macuacua@example.com',
            'contacto' => '845512309',
            'nacionalidade' => 'Moçambicana',
            'bi' => '110104567321C',
            'student_id' => '01.2961.2021',
            'curso' => 'Licenciatura em Informática',
            'habilitacoes' => 'Desenvolvimento de Sistemas',
            'regime' => 'laboral',
            'dia' => 0,
        ],
        [
            'name' => 'Moniz Artuz Sitoe',
            'email' => 'monizartur17@gmail.com',
            'contacto' => '876456328',
            'nacionalidade' => 'Moçambicana',
            'bi' => '1101077578771S',
            'student_id' => '01.2890.2021',
            'curso' => 'Licenciatura em Informática',
            'habilitacoes' => 'Desenvolvimento de Sistemas',
            'regime' => 'laboral',
            'dia' => 0,
        ],
        [
            'name' => 'Bié',
            'email' => 'bie@gmail.com',
            'contacto' => '856489026',
            'nacionalidade' => 'Moçambicana',
            'bi' => '1101077578771I',
            'student_id' => '01.2738.2021',
            'curso' => 'Licenciatura em Informática',
            'habilitacoes' => 'Engenharia de Redes',
            'regime' => 'laboral',
            'dia' => 1,
        ],
    ];

    /**
     * Estudantes fictícios. Os emails usam o domínio reservado example.com,
     * para nenhum email de teste chegar a uma caixa real.
     */
    private const ESTUDANTES = [
        ['Anabela Cossa', 'anabela.cossa', '110102345671A', '01.2803.2021', 'Licenciatura em Informática', 'Engenharia de Redes', 'laboral', '841234501', 2],
        ['Hélder Mabunda', 'helder.mabunda', '110102345672B', '01.3015.2022', 'Licenciatura em Engenharia Eletrónica e Telecomunicações', 'Sistemas de Telecomunicações', 'laboral', '822345602', 2],
        ['Felizarda Tembe', 'felizarda.tembe', '110102345673C', '01.2877.2021', 'Licenciatura em Design e Multimédia', 'Produção Gráfica', 'pos-laboral', '873456703', 3],
        ['Nélio Chilaule', 'nelio.chilaule', '110102345674D', '01.2912.2021', 'Licenciatura em Engenharia de Construção Civil', 'Estruturas', 'laboral', '844567804', 4],
        ['Esperança Massingue', 'esperanca.massingue', '110102345675E', '01.3102.2022', 'Licenciatura em Informática Aplicada', 'Geral', 'pos-laboral', '865678905', 6],
        ['Dércio Muianga', 'dercio.muianga', '110102345676F', '01.2844.2021', 'Licenciatura em Informática', 'Desenvolvimento de Sistemas', 'pos-laboral', '846789006', 7],
        ['Telma Zandamela', 'telma.zandamela', '110102345677G', '01.3058.2022', 'Licenciatura em Tecnologias e Segurança de Alimentos', 'Geral', 'laboral', '827890107', 9],
        ['Cremildo Nhaca', 'cremildo.nhaca', '110102345678H', '01.2931.2021', 'Licenciatura em Engenharia Agronómica', 'Geral', 'laboral', '848901208', 11],
        ['Yolanda Mucavele', 'yolanda.mucavele', '110102345679I', '01.3127.2022', 'Licenciatura em Engenharia Eletrónica e Telecomunicações', 'Automação e Controlo', 'pos-laboral', '869012309', 13],
        ['Arsénio Langa', 'arsenio.langa', '110102345680J', '01.2866.2021', 'Licenciatura em Engenharia de Construção Civil', 'Gestão de Obras', 'pos-laboral', '840123410', 15],
        ['Neusa Matsinhe', 'neusa.matsinhe', '110102345681K', '01.3079.2022', 'Licenciatura em Design e Multimédia', 'Animação Digital', 'laboral', '821234511', 18],
        ['Faizal Ussene', 'faizal.ussene', '110102345682L', '01.2958.2021', 'Licenciatura em Informática', 'Engenharia de Redes', 'laboral', '842345612', 20],
        ['Lurdes Chongo', 'lurdes.chongo', '110102345683M', '01.3144.2022', 'Licenciatura em Extensão Agrária', 'Geral', 'pos-laboral', '863456713', 23],
        ['Ivandro Machava', 'ivandro.machava', '110102345684N', '01.2899.2021', 'Licenciatura em Informática Aplicada', 'Geral', 'laboral', '874567814', 26],
        ['Amina Momade', 'amina.momade', '110102345685O', '01.3166.2023', 'Licenciatura em Educação Visual e Geometria Descritiva', 'Geral', 'laboral', '845678915', 29],
        ['Osvaldo Mavie', 'osvaldo.mavie', '110102345686P', '01.2985.2021', 'Licenciatura em Engenharia Eletrónica e Telecomunicações', 'Sistemas de Telecomunicações', 'laboral', '826789016', 33],
        ['Joaquina Novela', 'joaquina.novela', '110102345687Q', '01.3188.2023', 'Licenciatura em Informática', 'Desenvolvimento de Sistemas', 'laboral', '847890117', 37],
        ['Shelton Guambe', 'shelton.guambe', '110102345688R', '01.3021.2022', 'Licenciatura em Engenharia de Construção Civil', 'Estruturas', 'pos-laboral', '868901218', 42],
        ['Albertina Chauque', 'albertina.chauque', '110102345689S', '01.3203.2023', 'Licenciatura em Design e Multimédia', 'Produção Gráfica', 'laboral', '849012319', 48],
        ['Rachide Abdul', 'rachide.abdul', '110102345690T', '01.3219.2023', 'Licenciatura em Informática', 'Engenharia de Redes', 'pos-laboral', '870123420', 55],
    ];

    public static function inicioDoFuncionamento(): Carbon
    {
        return now()->subMonths(self::MESES_EM_FUNCIONAMENTO)->startOfDay();
    }

    public function run(): void
    {
        // Um único hash para todos: bcrypt é lento e o cast 'hashed' aceita valores já cifrados.
        $senha = Hash::make(self::SENHA_PADRAO);

        foreach (self::CONTAS_POR_NIVEL as $dados) {
            $this->gravar($dados, $senha);
        }

        foreach (self::UTILIZADORES_EXISTENTES as $dados) {
            $this->gravar($dados + ['role' => User::ROLE_ESTUDANTE], $senha);
        }

        foreach (self::ESTUDANTES as [$nome, $email, $bi, $numero, $curso, $hab, $regime, $contacto, $dia]) {
            $this->gravar([
                'name' => $nome,
                'email' => "{$email}@example.com",
                'role' => User::ROLE_ESTUDANTE,
                'contacto' => $contacto,
                'nacionalidade' => 'Moçambicana',
                'bi' => $bi,
                'student_id' => $numero,
                'curso' => $curso,
                'habilitacoes' => $hab,
                'regime' => $regime,
                'dia' => $dia,
            ], $senha);
        }
    }

    /**
     * Cria ou atualiza (pelo email, ou pelo email antigo), para poder correr mais de uma vez.
     * forceFill porque 'role' não é mass-assignable no modelo.
     */
    private function gravar(array $dados, string $senha): void
    {
        $emails = array_filter([$dados['email'], $dados['email_antigo'] ?? null]);
        $user = User::whereIn('email', $emails)->first() ?? new User;

        // Registo durante o horário de expediente do dia indicado.
        $registo = self::inicioDoFuncionamento()
            ->addDays($dados['dia'])
            ->setTime(8 + crc32($dados['email']) % 9, crc32(strrev($dados['email'])) % 60);

        unset($dados['email_antigo'], $dados['dia']);

        $user->forceFill($dados + [
            'password' => $senha,
            'email_verified_at' => $registo->copy()->addMinutes(7),
            'created_at' => $registo,
            'updated_at' => $registo,
        ])->save();
    }
}
