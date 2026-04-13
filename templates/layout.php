<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($app['name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --bg: #f6f8fc;
      --ink: #0f172a;
      --muted: #52607a;
      --brand: #0d6efd;
      --brand-deep: #0b4ed0;
      --warm: #ff8f3d;
      --card: #ffffff;
      --ring: rgba(13, 110, 253, 0.22);
      --surface: #e9eef8;
      --radius-lg: 18px;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: "Outfit", system-ui, sans-serif;
      color: var(--ink);
      background:
        radial-gradient(circle at 8% 12%, rgba(255, 143, 61, 0.22), transparent 34%),
        radial-gradient(circle at 88% 22%, rgba(13, 110, 253, 0.25), transparent 30%),
        linear-gradient(180deg, #f8fbff 0%, #f4f7fc 100%);
      min-height: 100vh;
    }

    h1, h2, h3, h4, .brand-display {
      font-family: "Playfair Display", Georgia, serif;
      letter-spacing: 0.2px;
    }

    .page-shell {
      position: relative;
      z-index: 1;
      animation: fadeUp 550ms ease-out both;
    }

    .glass-panel {
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.7);
      border-radius: var(--radius-lg);
      box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08);
    }

    .btn-brand {
      border: 0;
      color: #fff;
      background: linear-gradient(135deg, var(--brand), var(--brand-deep));
      box-shadow: 0 10px 24px rgba(13, 110, 253, 0.25);
      transition: transform 180ms ease, box-shadow 180ms ease;
    }

    .btn-brand:hover {
      color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 14px 28px rgba(13, 110, 253, 0.35);
    }

    .hover-link {
      position: relative;
      transition: color 180ms ease;
    }

    .hover-link::after {
      content: "";
      position: absolute;
      left: 10px;
      right: 10px;
      bottom: 5px;
      height: 2px;
      background: linear-gradient(90deg, #ffb067, #7eb2ff);
      transform: scaleX(0);
      transform-origin: center;
      transition: transform 180ms ease;
    }

    .hover-link:hover {
      color: #fff !important;
    }

    .hover-link:hover::after {
      transform: scaleX(1);
    }

    .field-soft {
      border: 1px solid #d7e0f0;
      background: #fff;
      border-radius: 12px;
      min-height: 44px;
    }

    .field-soft:focus {
      border-color: var(--brand);
      box-shadow: 0 0 0 0.2rem var(--ring);
    }

    .product-card {
      border: 1px solid #dfe7f5;
      border-radius: 16px;
      overflow: hidden;
      background: var(--card);
      transition: transform 250ms ease, box-shadow 250ms ease, border-color 250ms ease;
      opacity: 0;
      animation: fadeUp 650ms ease forwards;
      display: flex;
      flex-direction: column;
    }

    .product-card:hover {
      transform: translateY(-8px);
      border-color: #c9d7f2;
      box-shadow: 0 16px 32px rgba(15, 23, 42, 0.14);
    }

    .product-card img {
      height: 220px;
      object-fit: cover;
      flex: 0 0 auto;
    }

    .product-card .card-body {
      flex: 1 1 auto;
    }

    .soft-badge {
      font-size: 0.72rem;
      letter-spacing: 0.3px;
      text-transform: uppercase;
      color: #1f3a6d;
      background: #eaf1ff;
      border-radius: 100px;
      padding: 5px 10px;
    }

    .pagination .page-link {
      border-radius: 10px;
      border-color: #d7e0f0;
      color: #274072;
    }

    .pagination .active .page-link {
      border-color: var(--brand);
      background: var(--brand);
      color: #fff;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(14px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 768px) {
      .product-card img { height: 190px; }
    }
  </style>
</head>
<body>
  <?php require __DIR__ . '/partials/nav.php'; ?>

  <main class="container py-4 page-shell">
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php require __DIR__ . '/' . $view; ?>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
