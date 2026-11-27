{{--
    Página 404 do Larnex.
    - Se a URL começa com o slug de um corretor existente (ex.: /joao-silva/imovel/nao-existe),
      mostra a 404 com a identidade do corretor e sugestões de imóveis dele.
    - Caso contrário (ex.: /pagina-que-nao-existe), mostra a 404 do sistema.
--}}
@php
    $slug = request()->route('slug') ?? request()->segment(1);
    $corretor = $slug ? \App\Models\User::where('slug', $slug)->first() : null;
@endphp

@if ($corretor)
    @include('errors.404-corretor', ['user' => $corretor])
@else
    @include('errors.404-sistema')
@endif
