@extends('admin.layout_admin.app')

@section('content')

<h4 class="fw-bold py-3 mb-4 text-capitalize"><a href="{{ route('surat.attribute') }}" class="fw-light">Attribute /</a> {{ $title }}</h4>

@livewire('admin.attribut-index', ['id' => $id_surat])

@endsection