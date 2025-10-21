@extends('admin.layout_admin.app')

@section('content')

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Halaman Beranda/</span> {{ $title }}</h4>

<div class="card">
  <div class="card-header pb-0">
    <h5 class="">Ubah Layanan {{ $data['name'] }}</h5>
    <div class="card-toolbar d-flex justify-content-between">
      <div class="navbar-nav align-items-center">
        {{-- <div class="nav-item d-flex align-items-center">
          <i class="bx bx-search fs-4 lh-0"></i>
        </div> --}}
      </div>
    </div>
  </div>
  <div class="card-body">
    <form action="{{ route('services.update.save') }}" method="post" id="form_update">
      <div class="modal-body">
        <div class="row">
          <div class="col mb-3">
            @csrf
            <input type="hidden" value="{{ $data['id'] }}" name="id">
            <label for="nameBasic" class="form-label">Nama Layanan</label>
            <input type="text" value="{{ $data['name'] }}" required name="name" class="form-control"
              placeholder="Masukan nama layanan">
            @error('name')
            <small class="text-danger">{{ $message }}</small>
            @enderror
          </div>
        </div>
        <div class="row">
          <div class="col mb-3">
              <label for="nameBasic" class="form-label">Icon Fontawesome class</label>
              <input type="text" value="{{ $data['icon'] }}" name="icon" class="form-control"
                  placeholder="Ex: fa-solid fa-user">
              @error('icon')
              <small class="text-danger">{{ $message }}</small>
              @enderror
          </div>
      </div>
        <div class="row">
          <div class="col mb-1">
            <label for="nameBasic" class="form-label">Deskripsi layanan</label>
            <textarea type="text" maxlength="255" name="description" required
              class="form-control">{{ $data['description'] }}</textarea>
          </div>
          @error('description')
          <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
        <div class="row">
          <div class="col mb-1">
            <label for="nameBasic" class="form-label">Detail layanan</label>
            <div class=" mb-0" wire:ignore>
              <textarea class="form-control" required id="detailUpdate" name="detail"></textarea>
            </div>
          </div>
          @error('detail')
          <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-arrow-up-from-bracket me-2"></i>
          Update Layanan</button>
      </div>
    </form>
  </div>


</div>

@endsection
@push('scripts')
<script>
  $(document).ready(function(){
        $('#detailUpdate').summernote({
                  placeholder: "Masukan detail layanan!",
                  toolbar: [
                    ['style', ['bold', 'italic', 'underline']], //Specific toolbar display
                    ['para', ['ul', 'ol', 'paragraph']],
                  ],
                  tabsize: 2,
                  height: 300,
                  callbacks: {
                    onPaste: function(e) {
                      var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                      e.preventDefault();
                      console.log(e);
                      document.execCommand('insertText', false, bufferText);
                    }
                  }
              });
          $('#detailUpdate').summernote('code', `{!! $data['detail'] !!}`);

    })
</script>
@endpush