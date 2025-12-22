@extends('layouts.default')

@section('title', 'Home')

@section('content')
<div class="relative w-full min-h-screen flex flex-row">
  <div class="relative w-6/12 h-max">
    <img src="/images/Sinvas.png" class="h-screen" alt="Foto profissional Sinvaldo">
  </div>
  <div class="relative z-10 min-h-screen flex flex-col justify-center p-6 w-6/12">
    <div>
      <div>
        <subtitle class="text-cerulean md:text-2xl">MUITO PRAZER! MEU NOME É</subtitle>
      </div>
      <div>
        <h1 class="text-gradient-main md:text-8xl font-bold">SINVALDO</h1>
      </div>
    </div>
    <div>
      <div>
        <p class="text-white-400 max-w-md md:text-lg mt-3 text">
          Desenvolvedor Full-Stack Júnior. Atuação no desenvolvimento Backend (PHP/Laravel) e implementação Frontend. 
          Possuo base sólida em Design de Interfaces e Web, pronto para contribuir em todas as fases do projeto.
        </p>
      </div>
    </div>
    <div class="grid grid-cols-2 gap-4 w-full max-w-lg mt-5">

            <a href="/" class="group flex items-center justify-center gap-3 py-4 px-6 rounded-lg bg-fresh_sky text-white border-2 border-fresh_sky hover:bg-fresh_sky-600 hover:border-fresh_sky-600 transition-all duration-300 shadow-[0_0_15px_rgba(0,168,232,0.4)]">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                <span class="font-space font-bold text-lg">Home</span>
            </a>

            <a href="/sobre" class="group flex items-center justify-center gap-3 py-4 px-6 rounded-lg border-2 border-fresh_sky text-white hover:bg-fresh_sky hover:text-ink_black transition-all duration-300">
                <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                <span class="font-space font-bold text-lg">Sobre mim</span>
            </a>

            <a href="/projetos" class="group flex items-center justify-center gap-3 py-4 px-6 rounded-lg border-2 border-fresh_sky text-white hover:bg-fresh_sky hover:text-ink_black transition-all duration-300">
                <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                <span class="font-space font-bold text-lg">Projetos</span>
            </a>

            <a href="/servicos" class="group flex items-center justify-center gap-3 py-4 px-6 rounded-lg border-2 border-fresh_sky text-white hover:bg-fresh_sky hover:text-ink_black transition-all duration-300">
                <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"/><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"/></svg>
                <span class="font-space font-bold text-lg">Serviços</span>
            </a>

        </div>
  </div>
</div>

@endsection