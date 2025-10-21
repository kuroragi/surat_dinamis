@extends('admin.layout_admin.app')
@push('styles')
@endpush
@section('content')

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pengaturan /</span> {{ $title }}</h4>

@livewire('admin.static-page')

@endsection

@push('scripts')
<script>

</script>
@endpush