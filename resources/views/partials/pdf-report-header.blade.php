<div class="report-header">
  <h1>{{ $title }}</h1>
</div>

<div class="report-subtitle">
  {{ $infoLine }}
</div>

@isset($summaryLine)
<div class="report-summary">
  {{ $summaryLine }}
</div>
@endisset