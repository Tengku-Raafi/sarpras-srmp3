{{--
  Dropdown filter custom (pengganti <select> bawaan browser).
  options : [nilai => label] atau ['Nama Grup' => [nilai => label]]
  submit  : true = form langsung dikirim saat pilihan berubah
--}}
@props(['options', 'name' => null, 'id' => null, 'selected' => null, 'submit' => true])

@php
  $uid = 'cdf-' . uniqid();
  $flat = [];
  foreach ($options as $key => $item) {
      if (is_array($item)) { $flat += $item; } else { $flat[$key] = $item; }
  }
  $current = is_scalar($selected) ? (string) $selected : '';
  if (!array_key_exists($current, $flat)) { $current = (string) array_key_first($flat); }
@endphp

<div {{ $attributes->class(['cd-wrap', 'cd-filter']) }}>
  <div class="cd-trigger" id="{{ $uid }}-trigger" tabindex="0" role="combobox" aria-expanded="false">
    <span class="cd-selected" id="{{ $uid }}-display">{{ $flat[$current] ?? '' }}</span>
    <i class="bi bi-chevron-down cd-arrow"></i>
  </div>
  <input type="hidden" id="{{ $id ?? $uid . '-val' }}" @if($name) name="{{ $name }}" @endif value="{{ $current }}">

  <div class="cd-menu cd-menu-filter" id="{{ $uid }}-menu" role="listbox">
    @foreach($options as $key => $item)
      @if(is_array($item))
        <div class="cd-group">{{ $key }}</div>
      @endif
      @foreach(is_array($item) ? $item : [$key => $item] as $value => $label)
        <div class="cd-option {{ is_array($item) ? 'cd-in-group' : '' }} {{ (string) $value === $current ? 'selected' : '' }}"
             role="option" tabindex="-1" data-val="{{ $value }}" data-label="{{ $label }}">
          <span>{{ $label }}</span><span class="cd-check">&#10003;</span>
        </div>
      @endforeach
    @endforeach
  </div>
</div>

@once
  @push('scripts')
  <script src="{{ asset('js/custom-dropdown.js') }}?v={{ @filemtime(public_path('js/custom-dropdown.js')) }}"></script>
  @endpush
@endonce

@push('scripts')
<script>initFilterDropdown('{{ $uid }}', '{{ $id ?? $uid . '-val' }}', @json((bool) $submit));</script>
@endpush
