<div>
    <style>
        .radio-select {
            display: flex;
            flex-flow: row wrap;
        }

        .radio-select>div {
            flex: 1;
            padding: 0.5rem;
        }

        input[type="radio"] {
            display: none;
        }

        input[type="radio"]:not(:disabled)+label {
            cursor: pointer;
        }

        input[type="radio"]:disabled+label {
            color: hsla(150, 5%, 75%, 1);
            border-color: hsla(150, 5%, 75%, 1);
            box-shadow: none;
            cursor: not-allowed;
        }

        .card-label {
            height: 100%;
            display: block;
            background: white;
            border: 2px solid hsla(150, 75%, 50%, 1);
            border-radius: 20px;
            padding: 1rem;
            margin-bottom: 1rem;
            //margin: 1rem;
            text-align: center;
            box-shadow: 0px 3px 10px -2px hsla(150, 5%, 65%, 0.5);
            position: relative;
        }

        input[type="radio"]:checked+label {
            background: hsla(150, 75%, 50%, 1);
            color: hsla(215, 0%, 100%, 1);
            box-shadow: 0px 0px 20px hsla(150, 100%, 50%, 0.75);
        }

        input[type="radio"]:checked+label::after {
            color: hsla(215, 5%, 25%, 1);
            font-family: FontAwesome;
            border: 2px solid hsla(150, 75%, 45%, 1);
            content: "\f00c";
            font-size: 24px;
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            height: 50px;
            width: 50px;
            line-height: 50px;
            text-align: center;
            border-radius: 50%;
            background: white;
            box-shadow: 0px 2px 5px -2px hsla(0, 0%, 0%, 0.25);
        }

        input[type="radio"]#control_05:checked+label {
            background: red;
            border-color: red;
        }

        p {
            font-weight: 900;
        }

        .icon-wrapper {
            border-radius: 50px;
            padding: 10px;
        }

        .icon-wrapper i {
            font-size: 30px;
        }

        .mb-3 .form-control {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            border-radius: 0.25rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .image-input:not(.image-input-empty) {
            background-image: none !important;
        }

        .image-input {
            position: relative;
            display: inline-block;
            border-radius: 0.95rem;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .image-input.image-input-outline .image-input-wrapper {
            border: 3px solid #fff;
            box-shadow: 0 0.5rem 1.5rem 0.5rem rgba(0, 0, 0, 0.075);
        }

        .image-input .image-input-wrapper {
            width: 120px;
            height: 120px;
            border-radius: 0.95rem;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .w-500px {
            width: 500px !important;
        }

        .h-300px {
            height: 300px !important;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        .btn.btn-icon:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush) {
            border: 0;
        }

        .btn.btn-icon.btn-circle {
            border-radius: 50%;
        }

        .btn.btn-icon i,
        .btn.btn-icon .svg-icon {
            padding: 0;
            margin: 0;
            line-height: 1;
        }

        .image-input [data-kt-image-input-action=change] input {
            width: 0 !important;
            height: 0 !important;
            overflow: hidden;
            opacity: 0;
        }

        .image-input [data-kt-image-input-action] {
            cursor: pointer;
            position: absolute;
            transform: translate(-50%, -50%);
        }

        input,
        button,
        select,
        optgroup,
        textarea {
            margin: 0;
            font-family: inherit;
            font-size: inherit;
            line-height: inherit;
        }

        @media only screen and (max-width: 700px) {
            section {
                flex-direction: column;
            }
        }

    </style>
    <section class="page-banner" style="background-size: cover;">
        <div class="container">
            <div class="page-breadcrumbs">
                <ul class="list-unstyled">
                    <li><a href="javascript:">Layanan</a></li>
                    <li>Check Status Pengajuan</li>
                </ul>
            </div>
            <div class="page-banner-title">
                <h3 class="text-capitalize">Status Layanan Pengajuan</h3>
            </div>
        </div>
    </section>
    <div class="portfolio-section">
        <div class="container">
            <div class="section-title-box text-center my-5">
                <div class="section-tagline text-capitalize"></div>
                <h2 class="section-title text-capitalize">Status Pengajuan</h2>
            </div>
            <div class="container">
                <div class="card">
                    <div class="card-body">
                        <div class="row d-flex">

                            <div class="col col-md-9">
                                <input type="text" placeholder="Masukan kode pengajuan" wire:model="kode"
                                    class="form-control" style="border: 1px solid #dfdfdf">
                            </div>
                            <div class="col col-md-3 text-center">
                                <button class="btn btn-sm btn-primary" wire:click="$emit('checkKode')">Cek
                                    Status</button>
                            </div>
                        </div>
                        @if ($kode)
                        <div class="container mt-4 pt-4">
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-body">
                                            <h3 class="text-capitalize text-center">
                                                {{ $title }}
                                            </h3>
                                            <div class="text-center">
                                                @if ($status == 'menunggu')
                                                <span class="badge bg-warning text-uppercase">{{ $status }}</span>
                                                @elseif($status == 'diproses')
                                                <span class="badge bg-primary text-uppercase">{{ $status }}</span>
                                                @elseif($status == 'selesai')
                                                <span class="badge bg-success text-uppercase">{{ $status }}</span>
                                                <a href="{{ asset($pengajuan->output) }}" class="btn btn-sm btn-info text-white ms-2 fw-bold">
                                                <i class="fa-solid fa-download me-2"></i>
                                                Download pengajuan
                                                </a>
                                                @else
                                                <span class="badge bg-danger text-uppercase">{{ $status }}</span>
                                                @endif
                                            </div>
                                            @if($data)
                                                @foreach ($data as $d)
                                                <div class="mb-3">
                                                    <label for="nameBasic" class="form-label">{{ $d->name }}</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $d->value }}" disabled>
                                                </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    Livewire.on('checkKode', () => {
            Livewire.emit('check');
        })

        Livewire.on("finishSurat", (code, message) => {
            console.log('called');
            Swal.fire({
                icon: "success",
                title: "Kode pengajuan : " + code,
                text: message,
                footer: '<a href="#">Cek status pengajuan</a>'
            });
        })
</script>
@endpush