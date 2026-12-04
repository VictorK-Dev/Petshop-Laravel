<aside class="sidebar" id="sidebar">
<a aria-label="PetSpace, início" class="brand" href="{{route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="{{ $assetPrefix }}assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="{{ $assetPrefix }}assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<div class="sidebar-title">
     Painel administrativo
    </div>
<nav aria-label="Menu da área">
<a href="{{route('admin.index')}}" @if(request()->routeIs('admin.index')) aria-current="page" @endif>
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="7" rx="1" width="7" x="3" y="3">
</rect>
<rect height="7" rx="1" width="7" x="14" y="3">
</rect>
<rect height="7" rx="1" width="7" x="3" y="14">
</rect>
<rect height="7" rx="1" width="7" x="14" y="14">
</rect>
</svg>
      Visão geral
     </a>
<a href="{{route('admin.agendamentos.index')}}" @if(request()->routeIs('admin.agendamentos.*')) aria-current="page" @endif>
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="16" rx="2" width="18" x="3" y="5">
</rect>
<path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3">
</path>
</svg>
      Agendamentos
     </a>
<a href="{{route('admin.servicos.index')}}" @if(request()->routeIs('admin.servicos.*')) aria-current="page" @endif>
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="6" cy="6" r="3">
</circle>
<circle cx="6" cy="18" r="3">
</circle>
<path d="m8 8 13 13M8 16 21 3">
</path>
</svg>
      Serviços
     </a>
<a href="{{route('admin.clientes.index')}}" @if(request()->routeIs('admin.clientes.*')) aria-current="page" @endif>
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="9" cy="8" r="3">
</circle>
<path d="M2 20v-2a7 7 0 0 1 14 0v2M16 5a3 3 0 0 1 0 6m3 2a5 5 0 0 1 3 5v2">
</path>
</svg>
      Clientes
     </a>
<a href="{{route('admin.animais.index')}}" @if(request()->routeIs('admin.animais.*')) aria-current="page" @endif>
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<ellipse cx="6" cy="8" rx="2" ry="3">
</ellipse>
<ellipse cx="11" cy="5.5" rx="2" ry="3">
</ellipse>
<ellipse cx="16" cy="6" rx="2" ry="3">
</ellipse>
<ellipse cx="20" cy="10" rx="2" ry="3">
</ellipse>
<path d="M12 11c-3 0-8 5-7 8 1 3 5 0 7 0s6 3 7 0c1-3-4-8-7-8Z">
</path>
</svg>
      Animais
     </a>
</nav>
<nav aria-label="Sessão" class="sidebar-foot">
<a class="" href="{{route('index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M13 4h7v7m0-7-10 10M10 5H5v14h14v-5">
</path>
</svg>
      Voltar ao site
     </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button  type="submit">
                    <svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
                        <path d="M10 4H4v16h6m4-12 4 4-4 4m-5-4h11"></path>
                    </svg>
                    Sair
                </button>
            </form>
</nav>
</aside>


