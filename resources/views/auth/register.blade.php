<x-guest-layout wide>
    <h1 class="mb-6 text-center text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white">
        {{ __('Criar Conta FET') }}
    </h1>

    @php
        $cursos = [
            'Licenciatura em Engenharia de Construção Civil' => 'Eng. Civil',
            'Licenciatura em Engenharia Eletrónica e Telecomunicações' => 'Eng. Eletrónica',
            'Licenciatura em Engenharia Agronómica' => 'Eng. Agronómica',
            'Licenciatura em Tecnologias e Segurança de Alimentos' => 'Tec. Alimentos',
            'Licenciatura em Design e Multimédia' => 'Design e Multimédia',
            'Licenciatura em Educação Visual e Geometria Descritiva' => 'Educ. Visual',
            'Licenciatura em Extensão Agrária' => 'Extensão Agrária',
            'Licenciatura em Informática' => 'Informática',
            'Licenciatura em Informática Aplicada' => 'Informática Aplicada',
        ];
    @endphp

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nome Completo')" />
            <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="nacionalidade" :value="__('Nacionalidade')" />
                <x-text-input id="nacionalidade" class="mt-1 block w-full" type="text" name="nacionalidade" :value="old('nacionalidade', 'Moçambicana')" required />
                <x-input-error :messages="$errors->get('nacionalidade')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="bi" :value="__('Número do BI')" />
                <x-text-input id="bi" class="mt-1 block w-full" type="text" name="bi" :value="old('bi')" required />
                <x-input-error :messages="$errors->get('bi')" class="mt-1" />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="student_id" :value="__('Nº de Estudante')" />
                <x-text-input id="student_id" class="mt-1 block w-full" type="text" name="student_id" :value="old('student_id')" required />
                <x-input-error :messages="$errors->get('student_id')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="contacto" :value="__('Contacto')" />
                <x-text-input id="contacto" class="mt-1 block w-full" type="tel" inputmode="numeric" name="contacto" :value="old('contacto')" required placeholder="84xxxxxxx" />
                <x-input-error :messages="$errors->get('contacto')" class="mt-1" />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="curso" :value="__('Curso')" />
                <x-select-input id="curso" name="curso" onchange="updateHabilitacoes()" class="mt-1 block w-full">
                    @foreach ($cursos as $valor => $rotulo)
                        <option value="{{ $valor }}" @selected(old('curso') === $valor)>{{ $rotulo }}</option>
                    @endforeach
                </x-select-input>
                <x-input-error :messages="$errors->get('curso')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="regime" :value="__('Regime')" />
                <x-select-input id="regime" name="regime" class="mt-1 block w-full">
                    <option value="laboral" @selected(old('regime') === 'laboral')>Laboral</option>
                    <option value="pos-laboral" @selected(old('regime') === 'pos-laboral')>Pós-Laboral</option>
                </x-select-input>
                <x-input-error :messages="$errors->get('regime')" class="mt-1" />
            </div>
        </div>

        <div>
            <x-input-label for="habilitacoes" :value="__('Habilitações / Especialidade')" />
            <x-select-input id="habilitacoes" name="habilitacoes" class="mt-1 block w-full"></x-select-input>
            <x-input-error :messages="$errors->get('habilitacoes')" class="mt-1" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="password" :value="__('Senha')" />
                <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirmar Senha')" />
                <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>
        </div>

        <div class="space-y-3 pt-2">
            <x-primary-button class="w-full">
                {{ __('Finalizar Registo') }}
            </x-primary-button>

            <p class="text-center text-sm text-gray-600 dark:text-zinc-400">
                {{ __('Já tem conta?') }}
                <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300">{{ __('Entrar') }}</a>
            </p>
        </div>
    </form>

    <script>
        function updateHabilitacoes(selecionada = null) {
            const curso = document.getElementById('curso').value;
            const select = document.getElementById('habilitacoes');

            const opcoes = {
                'Licenciatura em Informática': ['Desenvolvimento de Sistemas', 'Engenharia de Redes'],
                'Licenciatura em Engenharia Eletrónica e Telecomunicações': ['Sistemas de Telecomunicações', 'Automação e Controlo'],
                'Licenciatura em Engenharia de Construção Civil': ['Estruturas', 'Gestão de Obras'],
                'Licenciatura em Design e Multimédia': ['Produção Gráfica', 'Animação Digital'],
            };

            // Cursos sem especialidade enviam "Geral" (o campo é obrigatório no registo).
            select.innerHTML = '';
            (opcoes[curso] || ['Geral']).forEach(hab => {
                const option = new Option(hab, hab, false, hab === selecionada);
                select.appendChild(option);
            });
        }

        document.addEventListener('DOMContentLoaded', () => updateHabilitacoes(@js(old('habilitacoes'))));
    </script>
</x-guest-layout>
