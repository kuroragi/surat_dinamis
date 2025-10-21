<div>
    <div class="card">
        <h5 class="card-header text-center">Data Form Surat</h5>
        <div class="card-body">
            <div class="container">
                <div class="row">
                    @foreach ($surat as $s)
                    <div class="col col-md-6 mb-3">
                        <a class="card shadow-sm" href="{{ route('surat.form_surat', [$s['id']]) }}">
                            <div class="card-body">
                                <strong class="text-capitalize">
                                    {{ $s['name'] }}
                                </strong>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    Livewire.on("finishConfig", (status, message) => {
        alertMessage(status, message)
        console.log('called')
    })
</script>
@endpush