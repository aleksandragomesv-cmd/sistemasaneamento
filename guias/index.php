<?php
$siteNome = "sistemasaneamento";
$razaoSocial = "Infopecas Comercio de Importacao e Exportacao LTDA";
$cnpj = "04.023.427/0001-66";
$email = "fiscal@duartecon.com.br";

$telefones = [
    ["texto" => "(19) 3462-1255", "limpo" => "551934621255"],
    ["texto" => "(19) 3406-3845", "limpo" => "551934063845"],
    ["texto" => "(19) 3407-6002", "limpo" => "551934076002"]
];

$endereco = [
    "logradouro"  => "Rua Fernando de Camargo, 812",
    "complemento" => "e 816",
    "bairro"      => "Centro",
    "cep"         => "13465-020",
    "municipio"   => "Americana",
    "estado"      => "São Paulo",
    "uf"          => "SP"
];
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($siteNome); ?> — Portal Educativo em Saneamento Básico | <?php echo htmlspecialchars($razaoSocial); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-canvas: #F6F8FA;
      --bg-surface: #FFFFFF;
      --bg-obsidian: #06141F;
      --bg-obsidian-card: #0C2132;
      --bg-tint: #ECF5F8;

      --brand-primary: #0284C7;
      --brand-cyan: #06B6D4;
      --brand-emerald: #10B981;
      --brand-amber: #F59E0B;

      --text-main: #0F172A;
      --text-muted: #475569;
      --text-light: #F8FAFC;
      --text-light-muted: #94A3B8;

      --border-subtle: rgba(15, 23, 42, 0.08);
      --border-dark: rgba(255, 255, 255, 0.1);

      --shadow-sm: 0 2px 8px rgba(6, 20, 31, 0.04);
      --shadow-md: 0 12px 32px -4px rgba(6, 20, 31, 0.07);
      --shadow-glow: 0 0 40px rgba(6, 182, 212, 0.18);

      --radius-lg: 20px;
      --radius-md: 14px;
      --radius-pill: 9999px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--bg-canvas);
      color: var(--text-main);
      line-height: 1.65;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    h1, h2, h3, h4, .font-display {
      font-family: 'Plus Jakarta Sans', sans-serif;
      letter-spacing: -0.025em;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    .container {
      width: 100%;
      max-width: 1220px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* TOP DISCLAIMER PILL BAR */
    .edu-ribbon {
      background: #030B12;
      color: #CBD5E1;
      border-bottom: 1px solid var(--border-dark);
      font-size: 0.82rem;
      padding: 10px 0;
    }

    .edu-ribbon-inner {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .edu-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(6, 182, 212, 0.12);
      border: 1px solid rgba(6, 182, 212, 0.35);
      color: #67E8F9;
      padding: 3px 12px;
      border-radius: var(--radius-pill);
      font-weight: 600;
      font-size: 0.76rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .pulse-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #22D3EE;
      box-shadow: 0 0 8px #22D3EE;
    }

    /* GLASS HEADER */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 50;
      background: rgba(6, 20, 31, 0.88);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border-dark);
    }

    .navbar-inner {
      height: 76px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .brand-logo {
      display: inline-flex;
      align-items: center;
      gap: 13px;
      color: #FFFFFF;
    }

    .brand-icon {
      width: 44px;
      height: 44px;
      border-radius: 13px;
      background: linear-gradient(135deg, #0284C7 0%, #06B6D4 100%);
      display: grid;
      place-items: center;
      box-shadow: 0 4px 16px rgba(6, 182, 212, 0.38);
      flex-shrink: 0;
    }

    .brand-text-wrap {
      display: flex;
      flex-direction: column;
    }

    .brand-name {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.15rem;
      letter-spacing: -0.025em;
      color: #FFFFFF;
      line-height: 1.15;
    }

    .brand-name span {
      color: #38BDF8;
    }

    .brand-tagline {
      font-size: 0.72rem;
      color: #94A3B8;
      letter-spacing: 0.03em;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .nav-links a {
      color: #CBD5E1;
      font-size: 0.88rem;
      font-weight: 500;
      padding: 8px 14px;
      border-radius: var(--radius-pill);
      transition: all 0.2s ease;
    }

    .nav-links a:hover {
      color: #FFFFFF;
      background: rgba(255, 255, 255, 0.08);
    }

    /* HERO ARCHITECTURAL SECTION */
    .hero {
      position: relative;
      background: var(--bg-obsidian);
      color: var(--text-light);
      padding: 72px 0 88px;
      overflow: hidden;
      border-bottom: 1px solid var(--border-dark);
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image:
        radial-gradient(circle at 82% 20%, rgba(6, 182, 212, 0.18), transparent 42%),
        radial-gradient(circle at 15% 80%, rgba(2, 132, 199, 0.2), transparent 45%),
        linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
      background-size: 100% 100%, 100% 100%, 44px 44px, 44px 44px;
      pointer-events: none;
    }

    .hero-grid {
      position: relative;
      z-index: 2;
      display: grid;
      grid-template-columns: 1.25fr 0.85fr;
      gap: 44px;
      align-items: center;
    }

    .hero-kicker {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.8rem;
      font-weight: 600;
      color: #38BDF8;
      background: rgba(56, 189, 248, 0.1);
      border: 1px solid rgba(56, 189, 248, 0.25);
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      margin-bottom: 20px;
    }

    .hero h1 {
      font-size: clamp(2.1rem, 4vw, 3.3rem);
      font-weight: 800;
      line-height: 1.1;
      margin-bottom: 20px;
      background: linear-gradient(180deg, #FFFFFF 0%, #BAE6FD 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .hero-lead {
      font-size: 1.06rem;
      color: var(--text-light-muted);
      max-width: 600px;
      margin-bottom: 30px;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: linear-gradient(135deg, #0284C7, #06B6D4);
      color: #FFFFFF;
      font-weight: 600;
      font-size: 0.94rem;
      padding: 13px 24px;
      border-radius: var(--radius-pill);
      box-shadow: 0 8px 24px rgba(6, 182, 212, 0.32);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 28px rgba(6, 182, 212, 0.45);
    }

    .btn-ghost {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.16);
      color: #E2E8F0;
      font-weight: 500;
      font-size: 0.94rem;
      padding: 13px 22px;
      border-radius: var(--radius-pill);
      transition: background 0.2s ease;
    }

    .btn-ghost:hover {
      background: rgba(255, 255, 255, 0.12);
    }

    /* TRANSPARENCY GLASS CARD IN HERO */
    .transparency-card {
      background: rgba(12, 33, 50, 0.78);
      backdrop-filter: blur(18px);
      border: 1px solid rgba(56, 189, 248, 0.24);
      border-radius: var(--radius-lg);
      padding: 28px;
      box-shadow: var(--shadow-glow);
    }

    .transparency-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 16px;
    }

    .icon-shield {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: rgba(245, 158, 11, 0.14);
      border: 1px solid rgba(245, 158, 11, 0.35);
      color: #FBBF24;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .transparency-card h2 {
      font-size: 1.12rem;
      color: #FFFFFF;
      line-height: 1.25;
    }

    .transparency-card p {
      font-size: 0.92rem;
      color: #CBD5E1;
      margin-bottom: 18px;
    }

    .scope-list {
      list-style: none;
      display: grid;
      gap: 10px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      padding-top: 16px;
    }

    .scope-list li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 0.87rem;
      color: #E2E8F0;
    }

    .tag-no {
      background: rgba(239, 68, 68, 0.16);
      color: #FCA5A5;
      border: 1px solid rgba(239, 68, 68, 0.3);
      font-size: 0.7rem;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 6px;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .tag-yes {
      background: rgba(16, 185, 129, 0.16);
      color: #6EE7B7;
      border: 1px solid rgba(16, 185, 129, 0.3);
      font-size: 0.7rem;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 6px;
      flex-shrink: 0;
      margin-top: 2px;
    }

    /* DESTAQUE: CONEXÃO ENTRE O CNPJ E O PORTAL SISTEMASANEAMENTO */
    .purpose-spotlight {
      margin-top: -38px;
      position: relative;
      z-index: 10;
    }

    .spotlight-shell {
      background: linear-gradient(135deg, #FFFFFF 0%, #F0F9FF 100%);
      border: 2px solid rgba(2, 132, 199, 0.28);
      border-radius: 24px;
      padding: 40px;
      box-shadow: 0 24px 50px -12px rgba(6, 20, 31, 0.14);
      position: relative;
      overflow: hidden;
    }

    .spotlight-shell::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, #0284C7, #06B6D4, #10B981);
    }

    .spotlight-badge-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 22px;
    }

    .spotlight-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #06141F;
      color: #38BDF8;
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      padding: 7px 16px;
      border-radius: var(--radius-pill);
    }

    .cnpj-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #FFFFFF;
      border: 1px solid rgba(2, 132, 199, 0.25);
      color: #0F172A;
      font-size: 0.82rem;
      font-weight: 600;
      padding: 6px 14px;
      border-radius: var(--radius-pill);
    }

    .spotlight-grid {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 32px;
      align-items: start;
    }

    .spotlight-main h2 {
      font-size: clamp(1.55rem, 2.8vw, 2.15rem);
      color: #06141F;
      line-height: 1.2;
      margin-bottom: 16px;
    }

    .spotlight-main p {
      color: #334155;
      font-size: 1rem;
      margin-bottom: 14px;
    }

    .bridge-cards {
      display: grid;
      gap: 14px;
    }

    .bridge-item {
      background: #FFFFFF;
      border: 1px solid rgba(15, 23, 42, 0.08);
      border-left: 4px solid #0284C7;
      border-radius: 14px;
      padding: 18px 20px;
      box-shadow: var(--shadow-sm);
    }

    .bridge-item h3 {
      font-size: 1rem;
      color: #0F172A;
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .bridge-item p {
      font-size: 0.9rem;
      color: #475569;
      margin: 0;
    }

    /* SECTIONS GENERAL */
    .section {
      padding: 76px 0;
    }

    .section-header {
      max-width: 720px;
      margin-bottom: 42px;
    }

    .section-eyebrow {
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--brand-primary);
      margin-bottom: 8px;
      display: block;
    }

    .section-header h2 {
      font-size: clamp(1.65rem, 3vw, 2.3rem);
      color: var(--text-main);
      margin-bottom: 12px;
    }

    .section-header p {
      color: var(--text-muted);
      font-size: 1.02rem;
    }

    /* INTERACTIVE CYCLE EXPLORER */
    .cycle-panel {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-md);
      overflow: hidden;
    }

    .cycle-tabs {
      display: flex;
      background: #F1F5F9;
      padding: 8px;
      gap: 8px;
      border-bottom: 1px solid var(--border-subtle);
    }

    .cycle-tab {
      flex: 1;
      border: none;
      background: transparent;
      padding: 14px 18px;
      border-radius: 12px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
      font-size: 0.96rem;
      color: var(--text-muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.25s ease;
    }

    .cycle-tab.active {
      background: var(--bg-surface);
      color: var(--brand-primary);
      box-shadow: var(--shadow-sm);
    }

    .cycle-body {
      padding: 36px;
    }

    .steps-track {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
    }

    .step-card {
      position: relative;
      background: var(--bg-canvas);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 22px;
      transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .step-card:hover {
      transform: translateY(-4px);
      border-color: rgba(2, 132, 199, 0.35);
      box-shadow: var(--shadow-md);
      background: #FFFFFF;
    }

    .step-num {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 32px;
      height: 32px;
      border-radius: 10px;
      background: var(--bg-tint);
      color: var(--brand-primary);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 0.85rem;
      margin-bottom: 14px;
    }

    .step-card h3 {
      font-size: 1.05rem;
      margin-bottom: 8px;
      color: var(--text-main);
    }

    .step-card p {
      font-size: 0.9rem;
      color: var(--text-muted);
    }

    /* BENTO GRID */
    .bento-grid {
      display: grid;
      grid-template-columns: repeat(12, 1fr);
      gap: 20px;
    }

    .bento-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 28px;
      box-shadow: var(--shadow-sm);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .bento-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-md);
    }

    .span-7 { grid-column: span 7; }
    .span-5 { grid-column: span 5; }
    .span-4 { grid-column: span 4; }
    .span-8 { grid-column: span 8; }
    .span-6 { grid-column: span 6; }
    .span-12 { grid-column: span 12; }

    .bento-dark {
      background: linear-gradient(145deg, #06141F 0%, #0E293D 100%);
      color: #FFFFFF;
      border-color: rgba(56, 189, 248, 0.2);
    }

    .bento-dark p {
      color: #CBD5E1;
    }

    .bento-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: var(--bg-tint);
      color: var(--brand-primary);
      display: grid;
      place-items: center;
      margin-bottom: 18px;
    }

    .bento-dark .bento-icon {
      background: rgba(6, 182, 212, 0.16);
      color: #38BDF8;
    }

    .bento-card h3 {
      font-size: 1.22rem;
      margin-bottom: 10px;
    }

    .bento-card p {
      font-size: 0.94rem;
      color: var(--text-muted);
    }

    .pill-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 18px;
    }

    .pill-tag {
      font-size: 0.78rem;
      font-weight: 600;
      padding: 5px 12px;
      border-radius: var(--radius-pill);
      background: var(--bg-canvas);
      color: var(--text-main);
      border: 1px solid var(--border-subtle);
    }

    /* CORPORATE & CONTACT SECTION */
    .corp-section {
      background: #FFFFFF;
      border-top: 1px solid var(--border-subtle);
      border-bottom: 1px solid var(--border-subtle);
    }

    .data-row {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 16px;
      padding: 11px 0;
      border-bottom: 1px dashed var(--border-subtle);
      font-size: 0.92rem;
    }

    .data-row:last-child {
      border-bottom: none;
    }

    .data-label {
      color: var(--text-muted);
      font-weight: 500;
    }

    .data-val {
      color: var(--text-main);
      font-weight: 600;
      text-align: right;
    }

    .contact-cta-group {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 18px;
    }

    .btn-action {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 16px;
      border-radius: 12px;
      font-size: 0.86rem;
      font-weight: 600;
      transition: all 0.2s ease;
    }

    .btn-action.email {
      background: var(--bg-obsidian);
      color: #FFFFFF;
    }

    .btn-action.email:hover {
      background: #0E293D;
    }

    .btn-action.phone {
      background: var(--bg-tint);
      color: var(--brand-primary);
      border: 1px solid rgba(2, 132, 199, 0.22);
    }

    .btn-action.phone:hover {
      background: #E0F2FE;
    }

    .mail-box {
      margin-top: 18px;
      padding: 18px;
      border-radius: var(--radius-md);
      background: var(--bg-canvas);
      border: 1px solid var(--border-subtle);
      font-size: 0.9rem;
    }

    .mail-box-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
      font-size: 0.84rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--brand-primary);
      margin-bottom: 6px;
    }

    .about-box {
      background: var(--bg-canvas);
      border-radius: var(--radius-lg);
      padding: 32px;
      border: 1px solid var(--border-subtle);
    }

    .about-meta-badges {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 18px;
    }

    .meta-chip {
      background: #FFFFFF;
      border: 1px solid var(--border-subtle);
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--text-main);
    }

    .meta-chip.active-status {
      background: #ECFDF5;
      border-color: #A7F3D0;
      color: #065F46;
    }

    /* FOOTER */
    .footer {
      background: var(--bg-obsidian);
      color: var(--text-light-muted);
      padding: 48px 0 36px;
    }

    .footer-top {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: flex-start;
      gap: 24px;
      padding-bottom: 28px;
      border-bottom: 1px solid var(--border-dark);
    }

    .footer-disclaimer {
      max-width: 620px;
      font-size: 0.88rem;
      line-height: 1.6;
    }

    .footer-bottom {
      padding-top: 22px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 12px;
      font-size: 0.82rem;
    }

    @media (max-width: 960px) {
      .hero-grid, .spotlight-grid { grid-template-columns: 1fr; }
      .steps-track { grid-template-columns: repeat(2, 1fr); }
      .span-7, .span-5, .span-8, .span-4, .span-6 { grid-column: span 12; }
      .nav-links { display: none; }
      .spotlight-shell { padding: 26px; }
    }

    @media (max-width: 560px) {
      .steps-track { grid-template-columns: 1fr; }
      .cycle-body { padding: 22px; }
    }
  </style>
</head>
<body>

  <!-- FAIXA SUPERIOR DE TRANSPARÊNCIA -->
  <div class="edu-ribbon" role="region" aria-label="Aviso de natureza educativa">
    <div class="container edu-ribbon-inner">
      <span class="edu-badge">
        <span class="pulse-dot"></span>
        Portal 100% Educativo e Informativo
      </span>
      <span>
        Conteúdo técnico sobre abastecimento de água e tratamento de esgoto — <strong>não emitimos documentos, certidões, boletos ou 2ª via.</strong>
      </span>
    </div>
  </div>

  <!-- NAVEGAÇÃO GLASS COM LOGOTIPO SISTEMASANEAMENTO -->
  <header class="navbar">
    <div class="container navbar-inner">
      <a href="#" class="brand-logo" aria-label="Logotipo <?php echo htmlspecialchars($siteNome); ?>">
        <div class="brand-icon">
          <!-- Logotipo Sistema + Rede Hídrica -->
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="6" cy="6" r="2.5"/>
            <circle cx="18" cy="6" r="2.5"/>
            <path d="M12 11.5c0 0-4 4.3-4 6.8a4 4 0 0 0 8 0c0-2.5-4-6.8-4-6.8Z"/>
            <path d="M8.5 6h7"/>
            <path d="M12 6v5.5"/>
          </svg>
        </div>
        <div class="brand-text-wrap">
          <span class="brand-name">sistema<span>saneamento</span></span>
          <span class="brand-tagline">Iniciativa Educativa • <?php echo htmlspecialchars($razaoSocial); ?></span>
        </div>
      </a>

      <nav class="nav-links" aria-label="Menu principal">
        <a href="#proposito">Por que criamos o portal</a>
        <a href="#ciclo">Sistemas Água &amp; Esgoto</a>
        <a href="#pilares">Pilares Técnicos</a>
        <a href="#institucional">Contatos &amp; CNPJ</a>
      </nav>
    </div>
  </header>

  <!-- HERO ARQUITETÔNICO -->
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <div class="hero-kicker">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
          Sistemas Integrados de Água &amp; Esgotamento Sanitário
        </div>
        <h1>Como funcionam os sistemas de saneamento básico no Brasil.</h1>
        <p class="hero-lead">
          Uma plataforma educativa mantida pela <strong><?php echo htmlspecialchars($razaoSocial); ?></strong> (CNPJ <?php echo htmlspecialchars($cnpj); ?>), de Americana (SP), dedicada a organizar e democratizar o conhecimento técnico sobre tratamento de água e esgoto.
        </p>
        <div class="hero-actions">
          <a href="#proposito" class="btn-primary">
            Conheça Nossa Motivação
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a href="#ciclo" class="btn-ghost">Explorar Etapas ETA / ETE</a>
        </div>
      </div>

      <!-- CARD DE ESCOPO EDUCATIVO -->
      <aside class="transparency-card" aria-label="Escopo do portal">
        <div class="transparency-header">
          <div class="icon-shield">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
          </div>
          <h2>Aviso de Finalidade Educativa</h2>
        </div>
        <p>
          O portal <strong><?php echo htmlspecialchars($siteNome); ?></strong> possui caráter estritamente didático e informativo sobre saneamento básico.
        </p>
        <ul class="scope-list">
          <li>
            <span class="tag-yes">SIM</span>
            <span>Conteúdo educativo sobre captação, potabilização de água, coleta e tratamento de efluentes.</span>
          </li>
          <li>
            <span class="tag-no">NÃO</span>
            <span>Não emitimos 2ª via de faturas, boletos, certidões, laudos técnicos ou documentos administrativos.</span>
          </li>
          <li>
            <span class="tag-no">NÃO</span>
            <span>Não realizamos atendimento comercial de concessionárias nem solicitações de religação de água.</span>
          </li>
        </ul>
      </aside>
    </div>
  </section>

  <!-- SEÇÃO EM DESTAQUE: A JUNÇÃO ENTRE A INFOPECAS LTDA E O PORTAL SISTEMASANEAMENTO -->
  <section id="proposito" class="purpose-spotlight" aria-labelledby="titulo-proposito">
    <div class="container">
      <div class="spotlight-shell">
        <div class="spotlight-badge-row">
          <span class="spotlight-pill">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            Propósito Institucional em Destaque
          </span>
          <span class="cnpj-pill">
            CNPJ Mantenedor: <strong><?php echo htmlspecialchars($cnpj); ?></strong> • 26 anos em Americana/SP
          </span>
        </div>

        <div class="spotlight-grid">
          <div class="spotlight-main">
            <h2 id="titulo-proposito">O que levou a Infopecas LTDA a criar o portal sistemasaneamento?</h2>
            <p>
              Fundada em <strong>31 de agosto de 2000</strong> e consolidada há <strong>26 anos</strong> no Centro de <strong>Americana (SP)</strong>, a <strong><?php echo htmlspecialchars($razaoSocial); ?></strong> construiu sua trajetória na organização de sistemas de tecnologia, equipamentos de informática e estruturação de informação técnica.
            </p>
            <p>
              Ao acompanhar a modernização das infraestruturas urbanas na Região Metropolitana de Campinas e a importância da <strong>Bacia Hidrográfica dos Rios Piracicaba, Capivari e Jundiaí (Bacias PCJ)</strong> — da qual Americana faz parte —, percebemos o quanto a falta de informação clara dificulta a compreensão da população sobre como a água é tratada e como o esgoto é depurado. Por isso nasceu o <strong><?php echo htmlspecialchars($siteNome); ?></strong>: unir nossa vocação de estruturar conhecimento acessível à urgência da educação ambiental e hídrica.
            </p>
          </div>

          <div class="bridge-cards">
            <article class="bridge-item">
              <h3>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284C7" stroke-width="2.3"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                1. Cultura de Sistemas e Informação Organizada
              </h3>
              <p>
                Com mais de duas décadas atuando com tecnologia e organização documental, aplicamos nossa experiência digital para traduzir processos complexos de engenharia sanitária em leitura didática.
              </p>
            </article>

            <article class="bridge-item" style="border-left-color: #06B6D4;">
              <h3>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.3"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                2. Compromisso com as Bacias PCJ em Americana (SP)
              </h3>
              <p>
                Inserida em um dos polos industriais e hídricos mais relevantes do interior paulista, a empresa apoia a conscientização sobre uso racional da água e preservação dos mananciais regionais.
              </p>
            </article>

            <article class="bridge-item" style="border-left-color: #10B981;">
              <h3>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.3"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                3. Portal Estritamente Educativo, Sem Documentos
              </h3>
              <p>
                Embora a empresa possua CNAEs voltados a apoio administrativo, este portal foi concebido <strong>exclusivamente para educação sanitária</strong> — sem emissão de documentos, boletos ou 2ª via.
              </p>
            </article>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SIMULADOR INTERATIVO DO CICLO -->
  <section id="ciclo" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Fluxo Técnico Interativo</span>
        <h2>Como operam os sistemas de Água e Esgoto</h2>
        <p>Alterne entre os dois sistemas essenciais do saneamento básico para visualizar cada etapa do processo físico, químico e biológico.</p>
      </div>

      <div class="cycle-panel">
        <div class="cycle-tabs" role="tablist">
          <button class="cycle-tab active" role="tab" aria-selected="true" onclick="switchCycle('agua', this)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
            Sistema de Abastecimento de Água (ETA)
          </button>
          <button class="cycle-tab" role="tab" aria-selected="false" onclick="switchCycle('esgoto', this)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 12h20"/><path d="M2 17h20"/><path d="M2 7h20"/></svg>
            Sistema de Tratamento de Esgoto (ETE)
          </button>
        </div>

        <div class="cycle-body">
          <div id="cycle-content" class="steps-track">
            <article class="step-card">
              <div class="step-num">01</div>
              <h3>Captação &amp; Adução</h3>
              <p>Retirada controlada da água bruta em mananciais superficiais ou subterrâneos e bombeamento por adutoras até a ETA.</p>
            </article>
            <article class="step-card">
              <div class="step-num">02</div>
              <h3>Coagulação &amp; Floculação</h3>
              <p>Adição de coagulantes que aglutinam partículas de sujeira em flocos maiores para facilitar sua remoção física.</p>
            </article>
            <article class="step-card">
              <div class="step-num">03</div>
              <h3>Decantação &amp; Filtração</h3>
              <p>Os flocos densos sedimentam no fundo dos tanques e a água passa por filtros de areia, cascalho e carvão ativado.</p>
            </article>
            <article class="step-card">
              <div class="step-num">04</div>
              <h3>Desinfecção &amp; Reserva</h3>
              <p>Aplicação de cloro e fluoretação conforme padrões de potabilidade antes de seguir aos reservatórios e redes urbanas.</p>
            </article>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- BENTO GRID DE PILARES EDUCATIVOS -->
  <section id="pilares" class="section" style="padding-top: 10px;">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Conhecimento Aplicado</span>
        <h2>Pilares da Infraestrutura Sanitária</h2>
        <p>Conceitos fundamentais para compreender o funcionamento das redes públicas e a importância da conservação hídrica.</p>
      </div>

      <div class="bento-grid">
        <article class="bento-card span-7">
          <div>
            <div class="bento-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22c4.97 0 9-4.03 9-9-4.97 0-9 4.03-9 9Z"/><path d="M12 22c-4.97 0-9-4.03-9-9 4.97 0 9 4.03 9 9Z"/><path d="M12 13V2"/></svg>
            </div>
            <h3>Telemetria, Setorização e Controle de Perdas</h3>
            <p>
              Sistemas modernos de abastecimento utilizam monitoramento contínuo de pressão e macromedição para identificar vazamentos ocultos nas tubulações, reduzindo perdas físicas e assegurando regularidade no fornecimento.
            </p>
          </div>
          <div class="pill-tags">
            <span class="pill-tag">Potabilidade</span>
            <span class="pill-tag">Eficiência Hidráulica</span>
            <span class="pill-tag">Gestão de Mananciais</span>
          </div>
        </article>

        <article class="bento-card bento-dark span-5">
          <div>
            <div class="bento-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <h3>Separação de Redes: Pluvial vs. Esgoto</h3>
            <p>
              No sistema separador absoluto, a água da chuva (drenagem pluvial) escoa por galerias próprias até os rios, enquanto o esgoto sanitário segue exclusivamente para tratamento na ETE, evitando sobrecargas e alagamentos.
            </p>
          </div>
        </article>

        <article class="bento-card span-4">
          <div>
            <div class="bento-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
            </div>
            <h3>Caixa de Gordura</h3>
            <p>
              Retém óleos e gorduras provenientes de pias antes que atinjam a rede coletora pública, prevenindo entupimentos e extravasamentos nas vias.
            </p>
          </div>
        </article>

        <article class="bento-card span-4">
          <div>
            <div class="bento-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
            </div>
            <h3>Reúso Não Potável</h3>
            <p>
              Efluentes tratados em nível avançado podem ser reaproveitados na limpeza urbana, irrigação paisagística e processos industriais, poupando mananciais.
            </p>
          </div>
        </article>

        <article class="bento-card span-4">
          <div>
            <div class="bento-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3>Saúde Pública Preventiva</h3>
            <p>
              O acesso universal à água tratada e ao esgotamento sanitário reduz drasticamente doenças de veiculação hídrica e melhora indicadores ambientais.
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- CONTATOS, LOCALIZAÇÃO E SOBRE -->
  <section id="institucional" class="section corp-section">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Identificação &amp; Transparência</span>
        <h2>Informações Institucionais e Contato</h2>
        <p>Dados cadastrais completos da empresa responsável pela criação e manutenção deste portal educativo.</p>
      </div>

      <div class="bento-grid">
        <!-- CONTATOS -->
        <div class="bento-card span-6">
          <div>
            <h3>Contatos</h3>
            <p style="margin-bottom: 16px;">Canais diretos da <?php echo htmlspecialchars($razaoSocial); ?> para comunicação institucional.</p>

            <div class="data-row">
              <span class="data-label">E-mail</span>
              <span class="data-val"><?php echo htmlspecialchars($email); ?></span>
            </div>
            <?php foreach ($telefones as $index => $tel): ?>
            <div class="data-row">
              <span class="data-label"><?php echo $index === 0 ? "Telefone(s)" : ""; ?></span>
              <span class="data-val"><?php echo htmlspecialchars($tel["texto"]); ?></span>
            </div>
            <?php endforeach; ?>

            <div class="contact-cta-group">
              <a class="btn-action email" href="mailto:<?php echo htmlspecialchars($email); ?>">
                Enviar E-mail
              </a>
              <?php foreach ($telefones as $tel): ?>
              <a class="btn-action phone" href="tel:+<?php echo htmlspecialchars($tel["limpo"]); ?>">
                Ligar <?php echo htmlspecialchars($tel["texto"]); ?>
              </a>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="mail-box">
            <div class="mail-box-title">Para correspondência</div>
            <div>
              <strong><?php echo htmlspecialchars($razaoSocial); ?></strong><br />
              <?php echo htmlspecialchars($endereco["logradouro"] . " " . $endereco["complemento"]); ?><br />
              <?php echo htmlspecialchars($endereco["bairro"]); ?><br />
              <?php echo htmlspecialchars($endereco["municipio"] . " " . $endereco["uf"]); ?><br />
              <?php echo htmlspecialchars($endereco["cep"]); ?>
            </div>
          </div>
        </div>

        <!-- LOCALIZAÇÃO -->
        <div class="bento-card span-6">
          <div>
            <h3>Localização</h3>
            <p style="margin-bottom: 16px;">Endereço cadastrado da sede em Americana, São Paulo.</p>

            <div class="data-row">
              <span class="data-label">Logradouro</span>
              <span class="data-val"><?php echo htmlspecialchars($endereco["logradouro"]); ?></span>
            </div>
            <div class="data-row">
              <span class="data-label">Complemento</span>
              <span class="data-val"><?php echo htmlspecialchars($endereco["complemento"]); ?></span>
            </div>
            <div class="data-row">
              <span class="data-label">Bairro</span>
              <span class="data-val"><?php echo htmlspecialchars($endereco["bairro"]); ?></span>
            </div>
            <div class="data-row">
              <span class="data-label">CEP</span>
              <span class="data-val"><?php echo htmlspecialchars($endereco["cep"]); ?></span>
            </div>
            <div class="data-row">
              <span class="data-label">Município</span>
              <span class="data-val"><?php echo htmlspecialchars($endereco["municipio"]); ?></span>
            </div>
            <div class="data-row">
              <span class="data-label">Estado</span>
              <span class="data-val"><?php echo htmlspecialchars($endereco["estado"]); ?></span>
            </div>
          </div>
        </div>

        <!-- SOBRE -->
        <div id="sobre" class="about-box span-12">
          <div class="about-meta-badges">
            <span class="meta-chip active-status">Situação Cadastral: Ativa desde 02/04/2004</span>
            <span class="meta-chip">CNPJ: <?php echo htmlspecialchars($cnpj); ?></span>
            <span class="meta-chip">Fundada em 31/08/2000 (26 anos)</span>
            <span class="meta-chip">Capital Social: R$ 15.000,00</span>
            <span class="meta-chip">Tributação: Lucro Real (2024)</span>
          </div>
          <h3 style="font-size: 1.3rem; margin-bottom: 12px;">Sobre a Empresa Mantenedora</h3>
          <p style="color: var(--text-muted); font-size: 0.98rem; line-height: 1.75;">
            <?php echo htmlspecialchars($razaoSocial); ?> (CNPJ <?php echo htmlspecialchars($cnpj); ?>) é uma empresa do tipo sociedade empresária limitada de Americana (SP), aberta em 31/08/2000, há 26 anos. Sua atividade principal é 47.51-2-01 - Comércio varejista especializado de equipamentos e suprimentos de informática, e tem outras 9 atividades registradas, como “Preparação de documentos e serviços especializados de apoio administrativo não especificados anteriormente” e “Comércio varejista de artigos de papelaria”. É uma empresa de pequeno porte, com capital social de R$ 15.000,00 e não é optante do Simples Nacional. Em 2024, a forma de tributação declarada foi Lucro Real. O quadro societário tem 2 sócios, o mais antigo desde 31/08/2000, e a empresa tem 1 filial ativa. A situação cadastral é Ativa desde 02/04/2004.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- RODAPÉ -->
  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <div>
          <div class="brand-name" style="font-size: 1.2rem; margin-bottom: 8px;">sistema<span>saneamento</span></div>
          <p class="footer-disclaimer">
            Portal de caráter exclusivamente educativo sobre saneamento básico, abastecimento de água e tratamento de esgoto, mantido por <?php echo htmlspecialchars($razaoSocial); ?>. Este site não emite documentos, certidões, faturas nem realiza serviços de 2ª via.
          </p>
        </div>
        <div style="font-size: 0.86rem; text-align: left;">
          <strong style="color: #FFFFFF;"><?php echo htmlspecialchars($razaoSocial); ?></strong><br />
          CNPJ: <?php echo htmlspecialchars($cnpj); ?><br />
          <?php echo htmlspecialchars($endereco["logradouro"] . " " . $endereco["complemento"] . " — " . $endereco["bairro"]); ?><br />
          <?php echo htmlspecialchars($endereco["municipio"] . "/" . $endereco["uf"] . " • CEP " . $endereco["cep"]); ?>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; <?php echo date("Y"); ?> <?php echo htmlspecialchars($siteNome); ?>. Conteúdo exclusivamente educativo.</span>
        <span><?php echo htmlspecialchars($email); ?> • <?php echo htmlspecialchars($telefones[0]["texto"]); ?></span>
      </div>
    </div>
  </footer>

  <script>
    const cycleData = {
      agua: [
        {
          num: "01",
          title: "Captação & Adução",
          desc: "Retirada controlada da água bruta em mananciais superficiais ou subterrâneos e bombeamento por adutoras até a ETA."
        },
        {
          num: "02",
          title: "Coagulação & Floculação",
          desc: "Adição de coagulantes que aglutinam partículas de sujeira em flocos maiores para facilitar sua remoção física."
        },
        {
          num: "03",
          title: "Decantação & Filtração",
          desc: "Os flocos densos sedimentam no fundo dos tanques e a água passa por filtros de areia, cascalho e carvão ativado."
        },
        {
          num: "04",
          title: "Desinfecção & Reserva",
          desc: "Aplicação de cloro e fluoretação conforme padrões de potabilidade antes de seguir aos reservatórios e redes urbanas."
        }
      ],
      esgoto: [
        {
          num: "01",
          title: "Coleta & Gradeamento",
          desc: "O esgoto doméstico chega pelas redes coletoras e passa por grades e caixas de areia para reter sólidos grosseiros."
        },
        {
          num: "02",
          title: "Decantação Primária",
          desc: "Redução da velocidade do fluxo para que sólidos em suspensão mais pesados sedimentem no fundo do decantador."
        },
        {
          num: "03",
          title: "Tratamento Biológico",
          desc: "Microrganismos aeróbios ou anaeróbios degradam a matéria orgânica dissolvida em reatores e tanques de aeração."
        },
        {
          num: "04",
          title: "Clarificação & Retorno",
          desc: "Separação do lodo tratado e devolução segura do efluente depurado aos corpos hídricos dentro dos parâmetros ambientais."
        }
      ]
    };

    function switchCycle(type, btn) {
      document.querySelectorAll('.cycle-tab').forEach(tab => {
        tab.classList.remove('active');
        tab.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-selected', 'true');

      const container = document.getElementById('cycle-content');
      container.innerHTML = cycleData[type].map(step => `
        <article class="step-card">
          <div class="step-num">${step.num}</div>
          <h3>${step.title}</h3>
          <p>${step.desc}</p>
        </article>
      `).join('');
    }
  </script>
</body>
</html>

<script async src="https://www.googletagmanager.com/gtm.js?id=AW-18470907989"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>

<!-- Event snippet for Visualização de página (1) conversion page -->
<script>
  gtag('event', 'conversion', {
      'send_to': 'AW-18470907989/8mFuCOXprModENXgzudE',
      'value': 1.0,
      'currency': 'BRL'
  });
</script>

<!-- Event snippet for Visualização de página (1) conversion page
In your html page, add the snippet and call gtag_report_conversion when someone clicks on the chosen link or button. -->
<script>
function gtag_report_conversion(url) {
  var callback = function () {
    if (typeof(url) != 'undefined') {
      window.location = url;
    }
  };
  gtag('event', 'conversion', {
      'send_to': 'AW-18470907989/8mFuCOXprModENXgzudE',
      'value': 1.0,
      'currency': 'BRL',
      'event_callback': callback
  });
  return false;
}
</script>


