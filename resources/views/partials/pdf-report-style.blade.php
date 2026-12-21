<style>

  @page { margin: 10mm; }

  * { font-family: 'Times New Roman', serif; font-size: 11pt; box-sizing: border-box; }
  body { margin: 0; color: #1a1a1a; }

  .report-header { text-align: center; margin-bottom: 12px; padding: 12px 0; background: #FFF5F5; border: 1px solid #EAECF0; }
  .report-header h1 { font-size: 15pt; font-weight: bold; margin: 0; color: #C0392B; letter-spacing: 0.3px; }

  .report-subtitle { text-align: center; font-size: 10.5pt; color: #6B7280; margin: 7px 0 12px; }

  .report-summary {
    text-align: center; font-size: 10.5pt; font-weight: bold; color: #1a1a1a;
    background: #F3F4F6; padding: 8px 0; margin-bottom: 12px;
  }

  table.report-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
  table.report-table thead tr { background: #C0392B; color: #FFFFFF; }
  table.report-table th { padding: 8px 9px; text-align: left; font-size: 11pt; font-weight: bold; border: 1px solid #922B21; word-wrap: break-word; overflow-wrap: break-word; }
  table.report-table td { padding: 7px 9px; border: 1px solid #EAECF0; font-size: 10.5pt; vertical-align: middle; word-wrap: break-word; overflow-wrap: break-word; }
  table.report-table tbody tr:nth-child(even) { background: #F9FAFB; }

  .badge { padding: 3px 8px; font-size: 10pt; font-weight: bold; }
  .badge-hijau  { background: #DCFCE7; color: #166534; }
  .badge-kuning { background: #FEF3C7; color: #92400E; }
  .badge-merah  { background: #FEE2E2; color: #991B1B; }
  .badge-biru   { background: #EBF5FB; color: #1A5276; }
  .badge-abu    { background: #F3F4F6; color: #374151; }

  .report-footer { margin-top: 18px; font-size: 10pt; color: #9CA3AF; text-align: center; border-top: 1px solid #EAECF0; padding-top: 9px; }

  /* A4 tegak (portrait): dipakai bersama semua laporan tabel supaya seragam */
  .report-header { padding: 9px 0; margin-bottom: 6px; }
  .report-header h1 { font-size: 12.5pt; }
  .report-subtitle { font-size: 9.5pt; margin: 0 0 6px; }
  .report-summary { font-size: 9pt; padding: 6px 0; margin-bottom: 8px; }
  .report-footer { font-size: 9pt; }
  table.report-table th, table.report-table td, table.report-table td * { font-size: 8pt; }
  table.report-table th { padding: 5px 3px; text-align: center; vertical-align: middle; }
  table.report-table td { padding: 4px; }
  table.report-table .nowrap { white-space: nowrap; }
  table.report-table .badge { padding: 1px 4px; }
  table.report-table thead { display: table-header-group; }
  table.report-table tr { page-break-inside: avoid; }
</style>