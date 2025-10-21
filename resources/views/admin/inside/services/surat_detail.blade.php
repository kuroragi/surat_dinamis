@extends('admin.layout_admin.app')

@section('content')

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Halaman Beranda/
<a href="{{ route('report.surat') }}">List Pengajuan Surat</a>/</span> {{ $title }}</h4>

@livewire('admin.surat-show-detail', ['id' => $id])

@endsection