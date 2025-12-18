@extends('layouts.default')

@section('title', 'Home')

@section('content')
<div class="relative w-full min-h-screen flex flex-row">
  <div class="relative w-6/12 h-max">
    <img src="/images/Sinvas.png" alt="">
  </div>
  <div class="relative z-10 min-h-screen flex flex-col justify-center p-6 w-6/12">
    <div>
      <div>
        <subtitle class="text-cerulean md:text-xl">MUITO PRAZER! MEU NOME É</subtitle>
      </div>
      <div>
        <h1 class="text-gradient-main md:text-7xl font-bold">SINVALDO</h1>
      </div>
    </div>
    <div>
      <div>
        <p class="text-white-400 max-w-sm mt-3 text">
          Desenvolvedor Full-Stack Júnior. Atuação no desenvolvimento Backend (PHP/Laravel) e implementação Frontend. 
          Possuo base sólida em Design de Interfaces e Web, pronto para contribuir em todas as fases do projeto.
        </p>
      </div>
    </div>
    <div>
      
    </div>
  </div>
</div>

@endsection