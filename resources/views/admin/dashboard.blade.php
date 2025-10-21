@extends('admin.layout_admin.app')
@section('content')
    

<div class="row">    
    <div class="col-12 col-md-8 col-lg-12 order-3 order-md-1">
      <div class="row">
      
        <div class="col-12 mb-4">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between flex-sm-row flex-column gap-3">
                <div class="d-flex flex-sm-column flex-row align-items-start justify-content-between">
                  <div class="card-title">
                    <h5 class="text-nowrap mb-2">Dashboard Kelurahan {{ $web_config['web_name'] }}</h5>
                    <span class="badge bg-label-warning rounded-pill">Tahun {{ \Carbon\Carbon::now()->format('Y') }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @endsection
