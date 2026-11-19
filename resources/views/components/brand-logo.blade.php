{{-- O logótipo é preto sobre transparente; no tema escuro é invertido para branco
     (o hue-rotate devolve o amarelo do sol depois da inversão). --}}
<img src="{{ asset('img/upmfet.png') }}" alt="UP Maputo – Faculdade de Engenharia e Tecnologias"
     {{ $attributes->merge(['class' => 'w-auto dark:invert dark:hue-rotate-180']) }}>
