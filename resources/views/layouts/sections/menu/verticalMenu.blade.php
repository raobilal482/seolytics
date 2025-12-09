@php
$configData = Helper::appClasses();
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <!-- ! Hide app brand if navbar-full -->
  @if(!isset($navbarFull))
  <div class="app-brand demo">
    <a href="{{url('/')}}" class="app-brand-link">
      <span class="app-brand-logo demo">
        @include('_partials.macros',["width"=>25,"withbg"=>'var(--bs-primary)'])
      </span>
      <span class="app-brand-text demo menu-text fw-bold ms-2">{{config('variables.templateName')}}</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>
  @endif

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    @if (!auth()->user()->hasRole(\App\Models\User::SELLER) && !auth()->user()->hasRole(\App\Models\User::BUYER))
      @include('layouts.sections.menu.admin-menu',['menuData' => $menuData])
    @endif
    @if (auth()->user()->hasRole(\App\Models\User::SELLER))
      @include('layouts.sections.menu.seller-menu',['menuData' => $menuData])
    @endif
    @if (auth()->user()->hasRole(\App\Models\User::BUYER))
      @include('layouts.sections.menu.buyer-menu',['menuData' => $menuData])

    @endif
  </ul>

</aside>
