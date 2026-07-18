<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') — Sarpras SRMP 3</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    *, body { font-family: 'Nunito', sans-serif; }

    .auth-bg {
      min-height: 100vh;
      /* Gradient: merah gelap atas → merah cerah → putih, split di 60% */
      background: linear-gradient(180deg,
        #7B1414  0%,
        #C0392B 35%,
        #E74C3C 57%,
        #ffffff 57%
      );
      display: flex;
      flex-direction: column;
      align-items: center;
      box-sizing: border-box;
      padding-left: 16px;
      padding-right: 16px;
      overflow-x: hidden;
    }

    /* Logo */
    .auth-logo {
      width: 76px;
      height: 76px;
      object-fit: contain;
      background: white;
      border-radius: 16px;
      padding: 7px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    /* Card form — lebar penuh dari sisa ruang setelah padding .auth-bg,
       jadi selalu ada jarak kiri-kanan yang konsisten di semua ukuran layar */
    .auth-card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.10);
      width: 100%;
      max-width: 368px;
      margin-left: auto !important;
      margin-right: auto !important;
    }

    /* Input styling */
    .form-control {
      border-right: none !important;
      background: #fff;
      font-size: 14px;
      padding: 10px 14px;
      color: #2d2d2d;
    }
    .form-control::placeholder { color: rgba(100,100,100,0.45); font-size: 13.5px; }
    .form-control:focus {
      border-color: #E74C3C !important;
      box-shadow: 0 0 0 3px rgba(231,76,60,0.10) !important;
    }
    .input-group-text {
      background: #fff;
      border-left: none !important;
      color: #aaa;
    }

    /* Tombol login */
    .btn-auth {
      background: linear-gradient(135deg, #C0392B, #E74C3C);
      border: none;
      border-radius: 10px;
      font-weight: 700;
      font-size: 15px;
      letter-spacing: .3px;
      box-shadow: 0 4px 16px rgba(192,57,43,.32);
      transition: opacity .18s;
    }
    .btn-auth:hover { opacity: .88; }

    /* Checkbox accent */
    .form-check-input:checked { background-color: #C0392B; border-color: #C0392B; }
    .form-check-input:focus { box-shadow: 0 0 0 3px rgba(192,57,43,.15); border-color: #C0392B; }

    .link-red { color: #C0392B !important; text-decoration: none; font-weight: 700; }
    .link-red:hover { text-decoration: underline; }
  </style>

  @stack('styles')
</head>
<body>
  @yield('content')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
  <script src="{{ asset('js/form-validation.js') }}"></script>
</body>
</html>