<div class="page-wrapper">
	<section class="page-banner">
		<div class="container">
			<div class="page-breadcrumbs">
				<ul class="list-unstyled">
					<li><a href="index.html">Home</a></li>
					<li>Laporan & Pengaduan</li>
				</ul>
			</div>
			<div class="page-banner-title">
				<h3>LAPORAN & PENGADUAN MASYARAKAT</h3>
			</div>
		</div>
	</section>
	<div class="portfolio-section mt-5">
		<div class="container">
			<div class="section-title-box text-center">
				<div class="section-tagline text-capitalize"></div>
				<h2 class="section-title text-capitalize">Layanan Aspirasi dan Pengaduan Online Warga Kelurahan</h2>
			</div>

			<div id="complaint-box">
				<form wire:submit.prevent="save" class="complaint-form mx-auto">
					<div class="complaint-form-box">
						<div class="select-complaint">Sampaikan Laporan Anda</div>
						<label class="form-label fw-bold">Pilih Tipe Laporan</label>
						<div class="d-flex mb-3">
							<div class="btn-group w-100" role="group" aria-label="Basic radio toggle button group">
								<input type="radio" class="btn-check" name="type" id="btnradio1" autocomplete="off" wire:model="type"
									checked value="pengaduan">
								<label class="btn btn-outline-success text-uppercase" wire:click.prevent="$emit('onClick', 'pengaduan')"
									for="btnradio1">pengaduan</label>

								<input type="radio" class="btn-check" name="type" id="btnradio2" autocomplete="off" value="aspirasi"
									wire:model="type">
								<label class="btn btn-outline-success text-uppercase" for="btnradio2"
									wire:click.prevent="$emit('onClick', 'aspirasi')">Aspirasi</label>
							</div>
						</div>
					</div>

					<div class="mb-3">
						<input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Nama pelapor *"
							wire:model="name">
						@error('name')
						<small class="text-danger">{{ $message }}</small>
						@enderror
					</div>
					<div class="mb-3">
						<input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Judul laporan *"
							wire:model="title">
						@error('title')
						<small class="text-danger">{{ $message }}</small>
						@enderror
					</div>
					<div class="mb-3">
						<textarea name="content" id="" rows="6" class="form-control"
							placeholder="Ketik Isi Laporan Anda *" wire:model="content"></textarea>
							@error('content')
						<small class="text-danger">{{ $message }}</small>
						@enderror
					</div>
					@if ($type == 'pengaduan')
					<div class="mb-3">
						<label for="" class="form-label">Tanggal kejadian</label>
						<input type="date" class="form-control" placeholder="Pilih tanggal kejadian" wire:model="date">
						@error('date')
						<small class="text-danger">{{ $message }}</small>
						@enderror
					</div>
					<div class="mb-3">
						<input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Lokasi kejadian" wire:model="location">
						@error('location')
						<small class="text-danger">{{ $message }}</small>
						@enderror
					</div>
					@endif
					<div class="mb-3">
						<select class="form-select" aria-label="Default select example" wire:model="category">
							<option selected>Kategori laporan</option>
							<option value="agama">Agama</option>
							<option value="pendidikan agama">Pendidikan Agama</option>
							<option value="penyediaan fasilitas ibadah">Penyediaan Fasilitas Ibadah</option>
							<option value="virus corona">virus corona</option>
						</select>
						@error('category')
						<small class="text-danger">{{ $message }}</small>
						@enderror
					</div>
					<div class="mb-3">
						<label for="formFile" class="form-label">Upload Lampiran (foto) <small class="text-danger ms-2">*ukuran
								maksimal 2mb</small></label>
						<input class="form-control" type="file" accept=".png, .jpg, .jpeg" wire:model="img">
						@error('img')
						<small class="text-danger">{{ $message }}</small>
						@enderror
					</div>
					<div class="complaint-form-footer d-flex justify-content-end">
						<button class="btn btn-success" wire:click="save">LAPOR!</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
@push('scripts')
<script>
	Livewire.on("onClick", (item) => {
			@this.set('type', item)
	})

	Livewire.on("finishProfil", (status, message) => {
			alertMessage(status, message)
	})
</script>
@endpush