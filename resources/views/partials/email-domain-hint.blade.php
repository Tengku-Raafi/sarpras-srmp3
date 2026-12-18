{{-- Petunjuk + peringatan langsung bila email bukan @srmp3.sch.id. Taruh tepat setelah <input name="email">. --}}
<div class="small text-muted mt-1">
  Pakai email berakhiran <b>{{ \App\Support\UserRules::EMAIL_DOMAIN }}</b>
</div>
<div data-email-domain-warn class="mt-2 rounded-3 px-3 py-2 d-none"
     style="background:#FEF3C7;color:#92400E;font-size:12.5px;font-weight:600">
  <i class="bi bi-exclamation-triangle-fill me-1"></i>
  Bukan {{ \App\Support\UserRules::EMAIL_DOMAIN }}, pastikan benar.
</div>
<script>
(function () {
  var box = document.currentScript.previousElementSibling;
  var input = box.closest('form') ? box.closest('form').querySelector('input[name="email"]') : null;
  if (!input) return;
  var domain = @json(\App\Support\UserRules::EMAIL_DOMAIN);
  function cek() {
    var v = input.value.trim().toLowerCase();
    box.classList.toggle('d-none', v === '' || v.endsWith(domain));
  }
  input.addEventListener('input', cek); cek();
})();
</script>
