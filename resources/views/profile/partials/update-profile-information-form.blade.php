<section>
    <header>
        <h2 class="text-lg font-semibold text-gray-900 dark:text-zinc-100">
            {{ __('Informações do Perfil Académico') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-zinc-400">
            {{ __("Mantenha os seus dados de estudante atualizados para a emissão de credenciais.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name" :value="__('Nome Completo')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="contacto" :value="__('Contacto Telefónico')" />
                <x-text-input id="contacto" name="contacto" type="text" class="mt-1 block w-full" :value="old('contacto', $user->contacto)" required />
                <x-input-error class="mt-2" :messages="$errors->get('contacto')" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="email" :value="__('Email Institucional')" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>

            <div>
                <x-input-label for="bi" :value="__('Número do BI')" />
                <x-text-input id="bi" name="bi" type="text" class="mt-1 block w-full" :value="old('bi', $user->bi)" required />
                <x-input-error class="mt-2" :messages="$errors->get('bi')" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="curso_perfil" :value="__('Curso')" />
                <x-select-input id="curso_perfil" name="curso" onchange="updateHabilitacoesPerfil()" class="mt-1 block w-full">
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
                    @foreach($cursos as $value => $label)
                        <option value="{{ $value }}" {{ old('curso', $user->curso) == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </x-select-input>
                <x-input-error class="mt-2" :messages="$errors->get('curso')" />
            </div>

            <div>
                <x-input-label for="habilitacoes_perfil" :value="__('Habilitações / Especialidade')" />
                <x-select-input id="habilitacoes_perfil" name="habilitacoes" class="mt-1 block w-full">
                    <option value="{{ old('habilitacoes', $user->habilitacoes) }}">{{ old('habilitacoes', $user->habilitacoes) }}</option>
                </x-select-input>
                <x-input-error class="mt-2" :messages="$errors->get('habilitacoes')" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="student_id" :value="__('Nº de Estudante')" />
                <x-text-input id="student_id" name="student_id" type="text" class="mt-1 block w-full" :value="old('student_id', $user->student_id)" required />
                <x-input-error class="mt-2" :messages="$errors->get('student_id')" />
            </div>

            <div>
                <x-input-label for="regime" :value="__('Regime')" />
                <x-select-input id="regime" name="regime" class="mt-1 block w-full">
                    <option value="laboral" {{ old('regime', $user->regime) == 'laboral' ? 'selected' : '' }}>Laboral</option>
                    <option value="pos-laboral" {{ old('regime', $user->regime) == 'pos-laboral' ? 'selected' : '' }}>Pós-Laboral</option>
                </x-select-input>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <x-primary-button>{{ __('Guardar Alterações') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-medium text-emerald-700 dark:text-emerald-400">
                    {{ __('✓ Alterações guardadas com sucesso.') }}
                </p>
            @endif
        </div>
    </form>

    <script>
        function updateHabilitacoesPerfil() {
            const curso = document.getElementById('curso_perfil').value;
            const habSelect = document.getElementById('habilitacoes_perfil');
            const currentHab = @js(old("habilitacoes", $user->habilitacoes));
            
            habSelect.innerHTML = '';

            const data = {
                'Licenciatura em Informática': ['Desenvolvimento de Sistemas', 'Engenharia de Redes'],
                'Licenciatura em Engenharia Eletrónica e Telecomunicações': ['Sistemas de Telecomunicações', 'Automação e Controlo'],
                'Licenciatura em Engenharia de Construção Civil': ['Estruturas', 'Gestão de Obras'],
                'Licenciatura em Design e Multimédia': ['Produção Gráfica', 'Animação Digital']
            };

            const options = data[curso] || ['Geral'];

            options.forEach(opt => {
                const el = document.createElement('option');
                el.value = opt;
                el.textContent = opt;
                if(opt === currentHab) el.selected = true;
                habSelect.appendChild(el);
            });
        }

        // Executar ao carregar a página para preencher corretamente
        document.addEventListener('DOMContentLoaded', updateHabilitacoesPerfil);
    </script>
</section>