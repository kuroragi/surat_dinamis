<!DOCTYPE html>
<html lang="en">
  <head>
    @include('layout.head')
    @stack('style')
    @livewireStyles
  </head>
<body>
  @include('layout.header')
  <div class="content">
    <div id="top"></div>
    @yield('content')

   </div>
  @include('layout.footer')
  @include('layout.script')
  @livewireScripts
  @stack('scripts')
</body>
</html>