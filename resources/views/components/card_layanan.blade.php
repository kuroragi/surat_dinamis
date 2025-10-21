<div class="col-md-6 col-6" style="flex: 0 0 auto !important">
  <input type="radio" id="{{ $ids }}" name="type" wire:model="type" value="{{ $val }}" {{ $disabled }}>
  <label for="{{ $ids }}" class="card-label">
    <div class="d-flex justify-content-center mb-3">
      <div class="icon-wrapper shadow">
        <i class="{{ $icon }}"></i>
      </div>
    </div>
      <h5>{{ $titleCard }}</h5>
  </label>
</div>