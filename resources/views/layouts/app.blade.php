<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Smart TTD - Ingat TTD, Sehat Setiap Hari!')</title>

    <!-- Editorial type system: Fraunces (display), Manrope (body), IBM Plex Mono (labels) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;0,9..144,900;1,9..144,400;1,9..144,700&family=IBM+Plex+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #B3261E;
            --primary-hover: #8F1D16;
            --primary-dark: #6E1A16;
            --primary-light: #F2DCD3;
            --primary-subtle: #F7EFE4;
            --wine: #21110D;
            --maroon: #5C1713;
            --text-main: #1A1512;
            --text-muted: #746A5E;
            --border-soft: #EADFD1;
            --border-card: #F2DCD3;
            --border-focus: #B3261E;
            --bg-page: #F4EDE1;
            --card-bg: #ffffff;
            --radius-lg: 20px;
            --radius-md: 14px;
            --radius-sm: 10px;
            --shadow-sm: 0 2px 8px rgba(179, 38, 30, 0.04);
            --shadow-md: 0 8px 24px -4px rgba(179, 38, 30, 0.08);
            --shadow-hover: 0 12px 28px -4px rgba(179, 38, 30, 0.14);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Manrope', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-page);
            background-image: 
                radial-gradient(circle at 12% 8%, rgba(231, 201, 188, 0.45) 0%, transparent 35%),
                radial-gradient(circle at 90% 15%, rgba(234, 223, 209, 0.5) 0%, transparent 40%),
                radial-gradient(circle at 50% 95%, rgba(242, 220, 211, 0.35) 0%, transparent 50%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Top Header & Navbar */
        .header-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-card);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        /* Brand Logo */
        .brand-link {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: inherit;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #F2DCD3 0%, #EADFD1 100%);
            border: 1.5px solid #E0CDBB;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(179, 38, 30, 0.1);
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .brand-link:hover .brand-icon {
            transform: scale(1.05);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 800;
            color: var(--maroon);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .brand-tagline {
            font-size: 12px;
            font-weight: 600;
            color: #8F1D16;
            letter-spacing: 0.01em;
        }

        /* Right Header Section */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        /* Heartbeat ECG Icon */
        .ecg-icon {
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #F7EFE4;
            border: 1px solid #F2DCD3;
        }

        /* Nav Links */
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }

        .nav-link {
            padding: 8px 14px;
            border-radius: 10px;
            text-decoration: none;
            color: #3A322B;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link:hover {
            color: var(--primary);
            background: var(--primary-subtle);
        }

        .nav-link.active {
            color: var(--primary);
            background: #F2DCD3;
            font-weight: 700;
        }

        /* User Profile Badge */
        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #F7EFE4;
            border: 1px solid #E7C9BC;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 13px;
            color: inherit;
            text-decoration: none;
        }

        .user-pill:hover {
            border-color: #D08C7A;
            background: #F2DCD3;
        }

        .user-role-tag {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 9999px;
            background: #B3261E;
            color: white;
            letter-spacing: 0.03em;
        }

        .role-petugas {
            background: #5C1713;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #B3261E 0%, #8F1D16 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(179, 38, 30, 0.25);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #8F1D16 0%, #6E1A16 100%);
            box-shadow: 0 6px 16px rgba(179, 38, 30, 0.35);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #F2DCD3;
            color: #8F1D16;
            border: 1px solid #E7C9BC;
        }

        .btn-secondary:hover {
            background: #E7C9BC;
            color: #6E1A16;
        }

        .btn-outline {
            background: white;
            color: #8F1D16;
            border: 1.5px solid #E7C9BC;
        }

        .btn-outline:hover {
            background: #F7EFE4;
            border-color: #D08C7A;
        }

        .btn-danger {
            background: #A82A1E;
            color: white;
        }

        .btn-danger:hover {
            background: #A82A1E;
        }

        .btn-sm {
            padding: 7px 12px;
            font-size: 13px;
            border-radius: 8px;
        }

        .btn-block {
            width: 100%;
        }

        .btn-disabled {
            opacity: 0.55;
            pointer-events: none;
            box-shadow: none;
            transform: none;
        }

        /* Alur & panduan singkat */
        .flow-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px;
        }

        .flow-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 16px 18px;
        }

        .flow-num {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .flow-title {
            font-size: 14px;
            font-weight: 700;
            color: #1A1512;
            margin-bottom: 3px;
        }

        .flow-desc {
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.45;
        }

        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 13.5px;
            line-height: 1.55;
        }

        .info-box-neutral,
        .info-box-info {
            background: #F7EFE4;
            border: 1px solid #E7C9BC;
            color: #3A322B;
        }

        .info-box-success {
            background: #EDF5EE;
            border: 1px solid #CBE0CE;
            color: #24523C;
        }

        .info-box-warning {
            background: #F6E7C8;
            border: 1px solid #EBCF9B;
            color: #A96A14;
        }

        .info-box-danger {
            background: #F7EFE4;
            border: 1px solid #E7C9BC;
            color: #6E1A16;
        }

        .page-caption {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.55;
            margin-bottom: 18px;
        }

        /* Misi minggu ini */
        .mission-card {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 18px;
            padding: 22px 24px;
            box-shadow: 0 6px 18px rgba(179, 38, 30, 0.06);
        }

        .mission-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .mission-label {
            font-size: 11.5px;
            font-weight: 800;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .mission-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--wine);
            letter-spacing: -0.01em;
            margin: 4px 0 6px;
            line-height: 1.25;
        }

        .mission-desc {
            font-size: 14px;
            color: #3A322B;
            line-height: 1.55;
            max-width: 620px;
        }

        .mission-meta {
            display: flex;
            align-items: center;
            gap: 8px 14px;
            flex-wrap: wrap;
            margin: 14px 0;
            font-size: 12.5px;
            color: #746A5E;
        }

        .mission-countdown {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary-subtle);
            border: 1px solid #E7C9BC;
            color: #6E1A16;
            padding: 6px 12px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 700;
        }

        .mission-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
        }

        /* Wizard kirim bukti */
        .wizard-progress {
            display: none;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .form-wizard.wizard-ready .wizard-progress {
            display: flex;
        }

        .wizard-progress-step {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            border-radius: 9999px;
            background: #F7EFE4;
            border: 1px solid #DED5C6;
            color: #8A7F72;
            font-size: 12px;
            font-weight: 700;
        }

        .wizard-progress-step span {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #DED5C6;
            color: #746A5E;
            font-size: 11px;
            font-weight: 800;
        }

        .wizard-progress-step.is-active {
            background: #F7EFE4;
            border-color: #E7C9BC;
            color: #6E1A16;
        }

        .wizard-progress-step.is-active span {
            background: var(--primary);
            color: #ffffff;
        }

        .wizard-progress-step.is-done {
            background: #EDF5EE;
            border-color: #CBE0CE;
            color: #2F6B4F;
        }

        .wizard-progress-step.is-done span {
            background: #2F6B4F;
            color: #ffffff;
        }

        .form-wizard.wizard-ready .wizard-step {
            display: none;
        }

        .form-wizard.wizard-ready .wizard-step.is-active {
            display: block;
        }

        .wizard-step-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--wine);
            margin-bottom: 6px;
        }

        .wizard-step-desc {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .wizard-checklist {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 16px;
        }

        .wizard-check-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: #3A322B;
            line-height: 1.5;
        }

        .wizard-check-item span {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #F2DCD3;
            border: 1px solid #E7C9BC;
            color: #8F1D16;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
        }

        .wizard-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        /* Kalender streak 12 minggu */
        .streak-summary {
            font-size: 15px;
            font-weight: 700;
            color: var(--maroon);
        }

        .streak-calendar {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 8px;
            margin-top: 16px;
        }

        .streak-cell {
            text-align: center;
        }

        .streak-dot {
            width: 100%;
            aspect-ratio: 1;
            max-height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            border: 1.5px solid transparent;
            margin: 0 auto;
        }

        .streak-date {
            display: block;
            font-size: 10.5px;
            color: #8A7F72;
            margin-top: 4px;
            font-weight: 600;
        }

        .streak-dot.is-terverifikasi {
            background: #DDE8DF;
            color: #2F6B4F;
            border-color: #CBE0CE;
        }

        .streak-dot.is-menunggu {
            background: #F6E7C8;
            color: #A96A14;
            border-color: #EBCF9B;
        }

        .streak-dot.is-terlewat,
        .streak-dot.is-perbaikan {
            background: #F2DCD3;
            color: #A82A1E;
            border-color: #E7C3BC;
        }

        .streak-dot.is-siap {
            background: #F2DCD3;
            color: #8F1D16;
            border-color: #E7C9BC;
        }

        .streak-dot.is-belum {
            background: #EDE3D3;
            color: #746A5E;
            border-color: #DED5C6;
        }

        .streak-legend {
            display: flex;
            align-items: center;
            gap: 8px 14px;
            flex-wrap: wrap;
            margin-top: 14px;
            font-size: 11.5px;
            color: var(--text-muted);
        }

        .streak-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .streak-legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            border: 1px solid transparent;
        }

        .streak-legend-dot.is-terverifikasi {
            background: #DDE8DF;
            border-color: #CBE0CE;
        }

        .streak-legend-dot.is-menunggu {
            background: #F6E7C8;
            border-color: #EBCF9B;
        }

        .streak-legend-dot.is-terlewat {
            background: #F2DCD3;
            border-color: #E7C3BC;
        }

        .streak-legend-dot.is-siap {
            background: #F2DCD3;
            border-color: #E7C9BC;
        }

        .streak-legend-dot.is-belum {
            background: #EDE3D3;
            border-color: #DED5C6;
        }

        /* Timeline riwayat */
        .timeline {
            position: relative;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: #EADFD1;
        }

        .timeline-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding-bottom: 18px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-marker {
            position: relative;
            z-index: 1;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            background: #ffffff;
            border: 2px solid #EADFD1;
            color: #746A5E;
        }

        .timeline-item.is-terverifikasi .timeline-marker {
            background: #DDE8DF;
            border-color: #CBE0CE;
            color: #2F6B4F;
        }

        .timeline-item.is-menunggu .timeline-marker {
            background: #F6E7C8;
            border-color: #EBCF9B;
            color: #A96A14;
        }

        .timeline-item.is-perlu .timeline-marker {
            background: #F2DCD3;
            border-color: #E7C3BC;
            color: #A82A1E;
        }

        .timeline-body {
            flex: 1;
            min-width: 0;
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 14px 16px;
        }

        .timeline-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            flex-wrap: wrap;
        }

        .timeline-title {
            font-size: 15px;
            font-weight: 700;
            color: #1A1512;
            line-height: 1.35;
        }

        .timeline-meta {
            font-size: 12px;
            color: #746A5E;
            margin-top: 2px;
        }

        .timeline-note {
            margin-top: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #F7EFE4;
            border: 1px solid #E7C9BC;
            font-size: 12.5px;
            color: #6E1A16;
            line-height: 1.5;
        }

        /* Bottom navigation khusus remaja */
        .bottom-nav {
            display: none;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(179, 38, 30, 0.35);
            outline-offset: 2px;
        }

        /* Container Layout */
        .main-container {
            max-width: 1200px;
            width: 100%;
            margin: 28px auto;
            padding: 0 24px;
            flex: 1;
        }

        /* Cards */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-card);
            border-radius: var(--radius-lg);
            padding: 24px 28px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        /* Screenshot Hero Banner */
        .hero-banner {
            background: linear-gradient(145deg, #F7EFE4 0%, #fdf2f8 50%, #F2DCD3 100%);
            border: 1.5px solid #E7C9BC;
            border-radius: 24px;
            padding: 28px 32px;
            margin-bottom: 28px;
            box-shadow: 0 10px 25px -5px rgba(179, 38, 30, 0.08);
            position: relative;
            overflow: hidden;
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 160px;
            height: 160px;
            background: radial-gradient(circle, rgba(179, 38, 30, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(231, 201, 188, 0.6);
        }

        .hero-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--wine);
            letter-spacing: -0.02em;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .hero-subtitle {
            font-size: 15px;
            color: #3A322B;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        /* Inner Floating Reminder Card */
        .reminder-card {
            background: #ffffff;
            border: 1px solid #EADFD1;
            border-radius: 16px;
            padding: 18px 22px;
            box-shadow: 0 4px 14px rgba(179, 38, 30, 0.04);
            margin-bottom: 14px;
        }

        .reminder-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .reminder-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .reminder-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #F7EFE4;
            border: 1px solid #F2DCD3;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }

        .reminder-title {
            font-size: 15px;
            font-weight: 700;
            color: #1A1512;
        }

        .reminder-sub {
            font-size: 13px;
            color: #746A5E;
            margin-top: 2px;
        }

        .reminder-divider {
            border: 0;
            border-top: 1px dashed #E0CDBB;
            margin: 14px 0;
        }

        .hero-footnote {
            font-size: 12px;
            color: #8F1D16;
            font-style: italic;
            margin-top: 8px;
        }

        /* Feature Section */
        .section-title {
            font-size: 19px;
            font-weight: 800;
            color: var(--maroon);
            margin-bottom: 16px;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .feature-card {
            background: #ffffff;
            border: 1px solid #F2DCD3;
            border-radius: 16px;
            padding: 20px;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
            position: relative;
        }

        .feature-card:hover {
            border-color: #D08C7A;
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
        }

        .feature-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #F7EFE4;
            border: 1px solid #F2DCD3;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            margin-bottom: 14px;
            transition: background-color 0.2s;
        }

        .feature-card:hover .feature-icon-box {
            background: #F2DCD3;
        }

        .feature-name {
            font-size: 16px;
            font-weight: 700;
            color: #1A1512;
            margin-bottom: 6px;
        }

        .feature-desc {
            font-size: 13px;
            color: #746A5E;
            line-height: 1.45;
        }

        /* Status Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .badge-success {
            background: #DDE8DF;
            color: #2F6B4F;
            border: 1px solid #CBE0CE;
        }

        .badge-warning {
            background: #F6E7C8;
            color: #A96A14;
            border: 1px solid #EBCF9B;
        }

        .badge-danger {
            background: #F2DCD3;
            color: #A82A1E;
            border: 1px solid #E7C3BC;
        }

        .badge-neutral {
            background: #EDE3D3;
            color: #746A5E;
            border: 1px solid #DED5C6;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border-card);
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .stat-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--maroon);
            line-height: 1;
        }

        /* Monitoring Charts */
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 16px;
        }

        .chart-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 18px;
            border: 1px solid var(--border-card);
            border-radius: 16px;
            background: linear-gradient(180deg, #ffffff 0%, #FFFDF7 100%);
            box-shadow: var(--shadow-sm);
        }

        .chart-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }

        .chart-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--maroon);
        }

        .chart-subtitle {
            margin-top: 2px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .chart-total {
            display: inline-flex;
            flex-direction: column;
            align-items: flex-end;
            font-size: 26px;
            font-weight: 800;
            line-height: 1;
            color: var(--primary);
        }

        .chart-total small {
            margin-top: 4px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .bar-chart {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            height: 170px;
            padding-top: 18px;
        }

        .bar-col {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .bar-value {
            font-size: 11px;
            font-weight: 700;
            color: var(--maroon);
        }

        .bar-track {
            flex: 1;
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        .bar-fill {
            width: 100%;
            max-width: 42px;
            border-radius: 8px 8px 4px 4px;
            background: linear-gradient(180deg, #C0503F 0%, #B3261E 100%);
            transition: height 0.3s ease;
        }

        .bar-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .donut-wrap {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .donut {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 128px;
            height: 128px;
            flex-shrink: 0;
            border-radius: 50%;
        }

        .donut-hole {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: inset 0 0 0 1px var(--border-card);
            line-height: 1.1;
        }

        .donut-hole strong {
            font-size: 22px;
            font-weight: 800;
            color: var(--maroon);
        }

        .donut-hole span {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .donut-legend {
            flex: 1;
            min-width: 150px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            flex-shrink: 0;
            border-radius: 50%;
        }

        .legend-label {
            flex: 1;
            color: #3A322B;
            font-weight: 600;
        }

        .legend-value {
            color: var(--maroon);
            font-weight: 800;
            white-space: nowrap;
        }

        .legend-value small {
            color: var(--text-muted);
            font-weight: 600;
        }

        .hbar-chart {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .hbar-row {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .hbar-meta {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
        }

        .hbar-label {
            font-weight: 700;
            color: #3A322B;
        }

        .hbar-value {
            color: var(--text-muted);
            font-weight: 600;
            white-space: nowrap;
        }

        .hbar-track {
            height: 9px;
            overflow: hidden;
            border-radius: 9999px;
            background: #F2DCD3;
        }

        .hbar-fill {
            height: 100%;
            border-radius: 9999px;
            background: linear-gradient(90deg, #C0503F 0%, #8F1D16 100%);
            transition: width 0.3s ease;
        }

        .chart-empty {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 26px 10px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            background: #F4EDE1;
            border: 1px dashed var(--border-card);
            border-radius: 12px;
        }

        .chart-empty strong {
            font-size: 13px;
            color: #3A322B;
        }

        /* Tables */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid var(--border-card);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            text-align: left;
            background: white;
        }

        th {
            background: #F7EFE4;
            color: var(--maroon);
            font-weight: 700;
            padding: 14px 18px;
            border-bottom: 1px solid #EADFD1;
            white-space: nowrap;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid #fdf2f8;
            color: #3A322B;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #FFFDF7;
        }

        /* Forms */
        .form-card {
            max-width: 540px;
            margin: 40px auto;
            border-radius: 22px;
            padding: 32px;
            box-shadow: var(--shadow-md);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #3A322B;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="search"],
        input[type="date"],
        input[type="time"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #E0CDBB;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-family: inherit;
            color: var(--text-main);
            background: #ffffff;
            transition: all 0.2s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(179, 38, 30, 0.15);
        }

        .form-hint {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 6px;
            display: block;
        }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: #EDF5EE;
            color: #24523C;
            border: 1px solid #CBE0CE;
        }

        .alert-danger {
            background: #F7EFE4;
            color: #6E1A16;
            border: 1px solid #E7C9BC;
        }

        /* Modal for Edukasi */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(4px);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            max-width: 560px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            padding: 28px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            border: 1.5px solid var(--border-card);
            animation: modalPop 0.25s ease-out;
        }

        @keyframes modalPop {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* Pagination */
        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .pagination-info {
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--border-card);
            border-radius: 8px;
            background: #fff;
            color: #6E1A16;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .page-link:hover {
            background: #F7EFE4;
            border-color: #D08C7A;
        }

        .page-link.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .page-link.disabled {
            color: #B9AB96;
            background: #F7EFE4;
            cursor: not-allowed;
        }

        .page-ellipsis {
            padding: 0 4px;
            color: #8A7F72;
        }

        /* Filter bar */
        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 18px;
        }

        .filter-bar input[type="search"],
        .filter-bar select {
            width: auto;
            min-width: 190px;
            padding: 9px 12px;
        }

        /* Skip link */
        .skip-link {
            position: absolute;
            left: -999px;
            top: 0;
            background: #fff;
            color: var(--primary);
            padding: 10px 14px;
            z-index: 1000;
            border-radius: 0 0 8px 0;
            font-weight: 700;
        }

        .skip-link:focus {
            left: 0;
        }

        /* Footer */
        .footer {
            margin-top: auto;
            border-top: 1px solid var(--border-card);
            background: rgba(255, 255, 255, 0.7);
            padding: 24px;
            text-align: center;
            font-size: 13px;
            color: #4A1310;
            font-weight: 500;
        }

        /* Mobile Hamburger */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
            padding: 6px;
        }

        @media (max-width: 768px) {
            .header-container {
                padding: 12px 18px;
            }

            .flow-grid {
                grid-template-columns: 1fr;
            }

            .chart-grid {
                grid-template-columns: 1fr;
            }

            .main-container {
                padding: 0 16px;
                margin: 20px auto;
            }

            .hero-banner {
                padding: 20px;
            }

            .hero-title {
                font-size: 22px;
            }

            .reminder-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .reminder-row > div:last-child {
                align-self: flex-start;
                margin-top: 6px;
            }

            .menu-toggle {
                display: block;
            }

            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 16px;
                border-bottom: 1px solid var(--border-card);
                box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            }

            .nav-menu.open {
                display: flex;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .pagination {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-bar > * {
                width: 100%;
            }

            .filter-bar input,
            .filter-bar select {
                min-width: 0;
            }
        }

        @media (max-width: 768px) {
            .streak-calendar {
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 10px;
            }

            .streak-dot {
                max-height: 42px;
            }
        }

        @media (max-width: 640px) {
            .ecg-icon {
                display: none;
            }

            .header-actions {
                gap: 8px;
            }

            .user-pill .user-name {
                display: none;
            }

            .brand-tagline {
                display: none;
            }

            .has-bottom-nav {
                padding-bottom: 78px;
            }

            .has-bottom-nav .menu-toggle {
                display: none;
            }

            .bottom-nav {
                display: flex;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 95;
                background: rgba(255, 255, 255, 0.97);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border-top: 1px solid var(--border-card);
                padding: 8px 6px calc(8px + env(safe-area-inset-bottom));
                box-shadow: 0 -6px 18px rgba(179, 38, 30, 0.06);
            }

            .bottom-nav a {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                padding: 5px 4px;
                border-radius: 10px;
                color: #746A5E;
                text-decoration: none;
                font-size: 10.5px;
                font-weight: 700;
            }

            .bottom-nav a.active {
                color: var(--primary);
                background: var(--primary-subtle);
            }

            .bottom-nav svg {
                width: 20px;
                height: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        /* ============================================================
           EDITORIAL CLINICAL THEME
           Warm paper, ink rules, sharp type. No gradients, no glass.
           ============================================================ */
        :root {
            --primary: #B3261E;
            --primary-hover: #8F1D16;
            --primary-dark: #6E1A16;
            --primary-light: #F2DCD3;
            --primary-subtle: #F7EFE4;
            --wine: #21110D;
            --maroon: #5C1713;
            --text-main: #1A1512;
            --text-muted: #746A5E;
            --border-soft: #E7DCCB;
            --border-card: #D8CDBC;
            --border-focus: #B3261E;
            --bg-page: #F4EDE1;
            --card-bg: #FFFDF7;
            --radius-lg: 0px;
            --radius-md: 0px;
            --radius-sm: 0px;
            --shadow-sm: none;
            --shadow-md: none;
            --shadow-hover: none;
            --ink: #1A1512;
            --ink-2: #3A322B;
            --muted: #746A5E;
            --line: #D8CDBC;
            --line-strong: #B9AB96;
            --paper: #F4EDE1;
            --paper-2: #EDE3D3;
            --card: #FFFDF7;
            --accent: #B3261E;
            --accent-deep: #6E1A16;
            --accent-tint: #F2DCD3;
            --accent-soft: #F7E9E1;
            --success: #2F6B4F;
            --success-tint: #DDE8DF;
            --warning: #A96A14;
            --warning-tint: #F6E7C8;
            --info: #2C5D7C;
            --info-tint: #DCE7EC;
            --danger: #A82A1E;
            --font-serif: 'Fraunces', Georgia, 'Times New Roman', serif;
            --font-sans: 'Manrope', system-ui, -apple-system, sans-serif;
            --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, monospace;
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font-sans);
            background: var(--paper);
            background-image: none;
            color: var(--ink);
            font-size: 15px;
            line-height: 1.6;
            overflow-x: hidden;
        }
        ::selection { background: var(--ink); color: var(--paper); }
        h1, h2, h3, h4 { font-family: var(--font-serif); font-weight: 600; letter-spacing: -0.02em; }
        a { color: var(--accent); }

        /* Header */
        .header-nav { background: rgba(244, 237, 225, 0.96); border-bottom: 1.5px solid var(--ink); box-shadow: none; backdrop-filter: blur(8px); }
        .header-container { padding: 15px 24px; }
        .brand-icon { background: var(--card); border: 1.5px solid var(--ink); border-radius: 0; box-shadow: none; }
        .brand-link:hover .brand-icon { transform: none; background: var(--accent-tint); }
        .brand-title { font-family: var(--font-serif); font-size: 23px; font-weight: 700; color: var(--ink); letter-spacing: -0.03em; white-space: nowrap; }
        .brand-tagline { font-family: var(--font-mono); font-size: 9px; font-weight: 500; color: var(--ink-2); text-transform: uppercase; letter-spacing: 0.14em; white-space: nowrap; }
        .nav-menu { gap: 2px; }
        .nav-link { font-family: var(--font-mono); font-size: 10px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.08em; color: var(--ink-2); border-radius: 0; border-bottom: 2px solid transparent; padding: 9px 9px 7px; white-space: nowrap; }
        .nav-link:hover { color: var(--accent); background: transparent; border-bottom-color: var(--accent); }
        .nav-link.active { color: var(--accent); background: transparent; border-bottom-color: var(--accent); font-weight: 600; }
        .ecg-icon { display: none; }
        .user-pill { border: 1px solid var(--line-strong); background: transparent; border-radius: 0; padding: 5px 10px; font-size: 12px; gap: 8px; }
        .user-pill:hover { border-color: var(--ink); background: var(--card); }
        .user-pill .user-name { color: var(--ink) !important; font-weight: 600 !important; white-space: nowrap; max-width: 180px; overflow: hidden; text-overflow: ellipsis; }
        .user-role-tag { border-radius: 0; background: var(--ink); font-family: var(--font-mono); font-size: 9px; letter-spacing: 0.1em; padding: 3px 6px; }
        .role-petugas { background: var(--accent); }
        .menu-toggle { border: 1px solid var(--ink); border-radius: 0; background: transparent; padding: 6px; }

        /* Buttons */
        .btn { border-radius: 0 !important; border: 1.5px solid transparent; font-family: var(--font-mono); font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; padding: 12px 18px; box-shadow: none; transform: none; }
        .btn-primary { background: var(--ink); color: var(--paper); border-color: var(--ink); box-shadow: none; }
        .btn-primary:hover { background: var(--accent); color: #fff; border-color: var(--accent); transform: none; box-shadow: none; }
        .btn-secondary { background: var(--accent-tint); color: var(--ink); border-color: var(--ink); }
        .btn-secondary:hover { background: var(--accent); color: #fff; border-color: var(--accent); }
        .btn-outline { background: transparent; color: var(--ink); border-color: var(--ink); }
        .btn-outline:hover { background: var(--ink); color: var(--paper); }
        .btn-danger { background: var(--danger); color: #fff; border-color: var(--danger); }
        .btn-sm { font-size: 9.5px; padding: 8px 11px; }
        .btn-block { width: 100%; }

        /* Cards and surfaces */
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 0; box-shadow: none; padding: 30px; }
        .card:hover { border-color: var(--ink); box-shadow: none; transform: none; }
        .form-card { max-width: 560px; margin: 36px auto; border: 1px solid var(--ink); border-top: 5px solid var(--accent); border-radius: 0; padding: 34px; box-shadow: none; }
        .hero-banner { background: var(--paper-2) !important; border: 1px solid var(--ink); border-radius: 0; padding: 40px; margin-bottom: 30px; box-shadow: none; }
        .hero-banner::after { display: none; }
        .hero-header { margin-bottom: 22px; }
        .hero-title { font-family: var(--font-serif); font-size: clamp(32px, 4vw, 50px); font-weight: 600; line-height: 1.02; letter-spacing: -0.035em; color: var(--ink); margin: 0 0 12px; }
        .hero-subtitle { font-size: 15px; color: var(--ink-2); line-height: 1.65; max-width: 66ch; }
        .hero-footnote { font-family: var(--font-mono); font-size: 10px; text-transform: uppercase; letter-spacing: 0.1em; color: var(--ink-2); }
        .section-title { font-family: var(--font-serif); font-size: 25px; font-weight: 600; letter-spacing: -0.02em; color: var(--ink); gap: 10px; margin-bottom: 6px; }
        .section-title svg { color: var(--accent); }
        .page-caption { font-size: 14px; color: var(--ink-2); line-height: 1.6; }

        /* Info, alerts, badges */
        .info-box { border-radius: 0; border: 1px solid var(--line); border-left: 3px solid var(--ink); background: var(--card); color: var(--ink-2); padding: 14px 16px; }
        .info-box-info { border-left-color: var(--info); background: var(--info-tint); }
        .info-box-success { border-left-color: var(--success); background: var(--success-tint); }
        .info-box-warning { border-left-color: var(--warning); background: var(--warning-tint); }
        .info-box-danger { border-left-color: var(--danger); background: var(--accent-tint); }
        .info-box-neutral { border-left-color: var(--line-strong); background: var(--paper-2); }
        .alert { border-radius: 0; border: 1px solid var(--line); border-left: 3px solid var(--ink); }
        .alert-success { border-left-color: var(--success); background: var(--success-tint); }
        .alert-danger { border-left-color: var(--danger); background: var(--accent-tint); }
        .badge { border-radius: 0; font-family: var(--font-mono); font-size: 9px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.09em; padding: 4px 8px; border: 1px solid currentColor; background: transparent; }
        .badge-success { color: var(--success); background: var(--success-tint); border-color: var(--success); }
        .badge-warning { color: var(--warning); background: var(--warning-tint); border-color: var(--warning); }
        .badge-danger { color: var(--danger); background: var(--accent-tint); border-color: var(--danger); }
        .badge-neutral { color: var(--ink-2); background: var(--paper-2); border-color: var(--line-strong); }

        /* Stats */
        .stats-grid { gap: 14px; }
        .stat-card { background: var(--card); border: 1px solid var(--line); border-top: 3px solid var(--ink); border-radius: 0; box-shadow: none; padding: 20px; }
        .stat-card:hover { border-color: var(--ink); box-shadow: none; transform: none; }
        .stat-label { font-family: var(--font-mono); font-size: 9.5px; text-transform: uppercase; letter-spacing: 0.09em; color: var(--ink-2); margin-bottom: 12px; gap: 8px; }
        .stat-value { font-family: var(--font-serif); font-size: 46px; font-weight: 600; line-height: 1; color: var(--ink); letter-spacing: -0.03em; }
        .stat-value span { font-family: var(--font-mono); font-size: 9px !important; text-transform: uppercase; letter-spacing: 0.08em; }

        /* Mission card */
        .mission-card { background: var(--ink); color: var(--paper); border: 1px solid var(--ink); border-radius: 0; padding: 24px; box-shadow: none; margin-top: 20px; }
        .mission-label { font-family: var(--font-mono); font-size: 9.5px; text-transform: uppercase; letter-spacing: 0.13em; color: #D08C7A; }
        .mission-title { font-family: var(--font-serif); font-size: 27px; font-weight: 600; color: var(--paper); margin: 6px 0; line-height: 1.1; }
        .mission-desc { color: #D8CDBC; font-size: 14px; }
        .mission-meta { color: #D8CDBC; font-family: var(--font-mono); font-size: 10px; letter-spacing: 0.03em; border-top: 1px solid rgba(255,255,255,0.18); border-bottom: 1px solid rgba(255,255,255,0.18); padding: 11px 0; margin: 16px 0; }
        .mission-countdown { color: #EBCF9B; font-family: var(--font-mono); font-size: 12px; letter-spacing: 0.03em; background: transparent; border: 1px solid rgba(255,255,255,0.28); border-radius: 0 !important; padding: 8px 12px; display: inline-block; }
        .mission-card .badge { background: transparent; border-color: var(--paper); color: var(--paper); }
        .mission-card .btn-primary { background: var(--accent); border-color: var(--accent); color: #fff; }
        .mission-card .btn-outline { border-color: var(--paper); color: var(--paper); }
        .mission-card .btn-outline:hover { background: var(--paper); color: var(--ink); }

        /* Feature tiles */
        .feature-card { background: var(--card); border: 1px solid var(--line); border-radius: 0; box-shadow: none; padding: 20px; }
        .feature-card:hover { border-color: var(--ink); box-shadow: none; transform: none; }
        .feature-icon-box { background: var(--accent-tint); border: 1px solid var(--line); border-radius: 0; color: var(--accent); box-shadow: none; }
        .feature-name { font-family: var(--font-serif); font-size: 19px; font-weight: 600; color: var(--ink); }
        .feature-desc { font-size: 13px; color: var(--ink-2); line-height: 1.55; }

        /* Forms */
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-family: var(--font-mono); font-size: 9.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.09em; color: var(--ink-2); margin-bottom: 7px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; border: 1px solid var(--line-strong); border-radius: 0; background: var(--card); padding: 12px 14px; font-family: var(--font-sans); font-size: 14px; color: var(--ink); box-shadow: none; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-tint); }
        .form-hint { font-family: var(--font-sans); font-size: 12px; color: var(--muted); margin-top: 6px; }
        .form-card .info-box { font-size: 13px; line-height: 1.55; }
        .form-card h1 { font-family: var(--font-serif); font-size: 28px; letter-spacing: -0.03em; }

        /* Tables */
        .table-responsive { border-radius: 0; border: 1px solid var(--line); }
        .table-responsive table { width: 100%; border-collapse: collapse; }
        .table-responsive thead th { font-family: var(--font-mono); font-size: 9.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--ink-2); text-align: left; padding: 11px 12px; border-bottom: 1.5px solid var(--ink); background: var(--paper-2); }
        .table-responsive tbody td { padding: 12px; border-bottom: 1px solid var(--line); font-size: 13px; color: var(--ink-2); }
        .table-responsive tbody tr:last-child td { border-bottom: 0; }

        /* Streak calendar */
        .streak-dot { border-radius: 0; border: 1px solid var(--line-strong); background: var(--card); color: var(--ink); }
        .streak-dot.is-terverifikasi { background: var(--success); color: #fff; border-color: var(--success); }
        .streak-dot.is-menunggu { background: var(--warning-tint); color: var(--warning); border-color: var(--warning); }
        .streak-dot.is-siap { background: var(--accent-tint); color: var(--accent); border-color: var(--accent); }
        .streak-dot.is-perbaikan { background: var(--accent); color: #fff; border-color: var(--accent); }
        .streak-dot.is-belum { background: var(--paper-2); color: var(--muted); border-color: var(--line); }
        .streak-date { font-family: var(--font-mono); font-size: 9px; color: var(--muted); }
        .streak-legend-dot { border-radius: 0; }
        .streak-summary { font-size: 14px; color: var(--ink-2); }

        /* Timeline */
        .timeline::before { background: var(--line); }
        .timeline-marker { border-radius: 0; background: var(--card); border: 2px solid var(--ink); color: var(--ink); box-shadow: none; font-family: var(--font-mono); }
        .timeline-item.is-terverifikasi .timeline-marker { background: var(--success); border-color: var(--success); color: #fff; }
        .timeline-item.is-menunggu .timeline-marker { background: var(--warning-tint); border-color: var(--warning); color: var(--warning); }
        .timeline-item.is-perlu .timeline-marker { background: var(--accent); border-color: var(--accent); color: #fff; }
        .timeline-title { font-family: var(--font-serif); font-size: 19px; color: var(--ink); }
        .timeline-meta { font-family: var(--font-mono); font-size: 9.5px; color: var(--muted); letter-spacing: 0.02em; }
        .timeline-note { background: var(--paper-2); border-left: 3px solid var(--line-strong); border-radius: 0; }

        /* Charts */
        .bar-track, .hbar-track { background: var(--paper-2); border-radius: 0; }
        .bar-fill, .hbar-fill { background: var(--ink); border-radius: 0; }
        .bar-label, .hbar-label, .bar-value, .hbar-value { font-family: var(--font-mono); font-size: 9px; color: var(--muted); }
        .chart-card { border-radius: 0; }

        /* Pagination */
        .page-link { border-radius: 0; border: 1px solid var(--line-strong); font-family: var(--font-mono); font-size: 11px; color: var(--ink); background: var(--card); }
        .page-link:hover { background: var(--paper-2); border-color: var(--ink); }
        .page-link.active { background: var(--ink); border-color: var(--ink); color: var(--paper); }
        .page-link.disabled { color: var(--muted); border-color: var(--line); background: var(--paper-2); }

        /* Modal */
        .modal-content { background: var(--card); border: 1px solid var(--ink); border-radius: 0; box-shadow: 10px 10px 0 rgba(26,21,18,0.18); }
        .modal-overlay { background: rgba(26, 21, 18, 0.55); }

        /* Footer and bottom nav */
        .footer { background: var(--ink); border-top: 4px solid var(--accent); color: var(--line); padding: 34px 24px; font-family: var(--font-mono); font-size: 10px; letter-spacing: 0.05em; text-transform: uppercase; }
        .footer p { color: var(--line) !important; margin: 0; }
        .footer strong { font-family: var(--font-serif); font-size: 16px; text-transform: none; letter-spacing: 0; color: var(--card); }
        .bottom-nav { background: var(--card); border-top: 1.5px solid var(--ink); }
        .bottom-nav a { font-family: var(--font-mono); font-size: 9px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-2); }
        .bottom-nav a.active { color: var(--accent); }

        /* Editorial helpers */
        .kicker { display: inline-flex; align-items: center; gap: 9px; font-family: var(--font-mono); font-size: 10px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.14em; color: var(--accent); margin-bottom: 14px; }
        .kicker::before { content: ""; width: 26px; height: 1px; background: var(--accent); }
        .display { font-family: var(--font-serif); font-weight: 600; letter-spacing: -0.035em; line-height: 1.02; }
        .display em { font-style: italic; color: var(--accent); }
        .rule { border: 0; border-top: 1px solid var(--ink); margin: 0; }
        .reminder-card { background: var(--card); border: 1px solid var(--line); border-radius: 0; box-shadow: none; }
        .reminder-icon-box { background: var(--accent-tint); border: 1px solid var(--line); border-radius: 0; color: var(--accent); }
        .flow-card { background: var(--card); border: 1px solid var(--line); border-radius: 0; }
        .flow-num { border-radius: 0; background: var(--ink); color: var(--paper); font-family: var(--font-mono); font-size: 11px; }
        .flow-title { font-family: var(--font-serif); font-size: 18px; color: var(--ink); }
        .flow-desc { font-size: 13px; color: var(--ink-2); line-height: 1.55; }

        /* Strip the last rounded corners and soft shadows left in inline styles. */
        [style*="border-radius:14px"],
        [style*="border-radius:12px"],
        [style*="border-radius:16px"],
        [style*="border-radius:18px"],
        [style*="border-radius:20px"],
        [style*="border-radius:22px"],
        [style*="border-radius:24px"],
        [style*="border-radius:28px"],
        [style*="border-radius:10px"],
        [style*="border-radius:8px"] { border-radius: 0 !important; }
        [style*="box-shadow"] { box-shadow: none !important; }

        /* Landing */
        .landing-hero { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(300px, 0.65fr); gap: 48px; align-items: start; padding: 36px 0 52px; border-bottom: 1px solid var(--ink); }
        .landing-hero h1 { font-size: clamp(42px, 6.2vw, 78px); margin: 0 0 20px; }
        .landing-lead { font-size: 17px; line-height: 1.65; color: var(--ink-2); max-width: 54ch; margin-bottom: 26px; }
        .landing-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 30px; }
        .landing-meta { display: flex; flex-wrap: wrap; border-top: 1px solid var(--line); }
        .landing-meta div { padding: 14px 20px 0 0; margin-right: 20px; }
        .landing-meta strong { display: block; font-family: var(--font-serif); font-size: 24px; font-weight: 600; line-height: 1; color: var(--ink); }
        .landing-meta span { font-family: var(--font-mono); font-size: 9px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); }
        .data-card { background: var(--ink); color: var(--paper); padding: 26px; position: sticky; top: 96px; }
        .data-card-head { display: flex; justify-content: space-between; align-items: center; padding-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,0.2); font-family: var(--font-mono); font-size: 9px; text-transform: uppercase; letter-spacing: 0.12em; color: #D08C7A; }
        .data-card-title { font-family: var(--font-serif); font-size: 28px; line-height: 1.05; margin: 18px 0 20px; color: var(--card); }
        .data-list { display: grid; gap: 0; margin: 0 0 20px; }
        .data-list > div { display: flex; justify-content: space-between; gap: 16px; padding: 11px 0; border-bottom: 1px solid rgba(255,255,255,0.12); }
        .data-list dt { font-family: var(--font-mono); font-size: 9px; text-transform: uppercase; letter-spacing: 0.08em; color: #B9AB96; flex-shrink: 0; }
        .data-list dd { margin: 0; font-size: 12.5px; color: var(--card); text-align: right; }
        .data-card-foot { font-family: var(--font-mono); font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; color: #D08C7A; padding-top: 4px; }
        .statement { padding: 46px 0; border-bottom: 1px solid var(--ink); }
        .statement p { font-family: var(--font-serif); font-size: clamp(26px, 3.6vw, 44px); line-height: 1.12; letter-spacing: -0.03em; max-width: 22ch; margin: 0; }
        .statement em { color: var(--accent); }
        .highlight-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 0; border-bottom: 1px solid var(--ink); }
        .highlight-item { padding: 30px 28px 34px 0; border-right: 1px solid var(--line); }
        .highlight-item:last-child { border-right: 0; padding-right: 0; }
        .highlight-num { font-family: var(--font-mono); font-size: 10px; letter-spacing: 0.1em; color: var(--accent); display: block; margin-bottom: 18px; }
        .highlight-item h3 { font-size: 22px; margin: 0 0 8px; }
        .highlight-item p { font-size: 13.5px; color: var(--ink-2); line-height: 1.6; margin: 0; max-width: 34ch; }
        .section-head { display: flex; justify-content: space-between; align-items: end; gap: 24px; padding: 44px 0 20px; flex-wrap: wrap; }
        .section-head h2 { font-size: clamp(26px, 3.2vw, 38px); margin: 0; }
        .section-head p { margin: 6px 0 0; color: var(--ink-2); font-size: 14px; max-width: 58ch; }
        .module-list { border-top: 1px solid var(--ink); }
        .module-row { display: grid; grid-template-columns: 84px minmax(0, 1fr) 32px; gap: 22px; align-items: start; padding: 24px 0; border-bottom: 1px solid var(--line); text-decoration: none; color: inherit; transition: background 0.15s; }
        .module-row:hover { background: var(--accent-soft); }
        .module-index { font-family: var(--font-mono); font-size: 9px; letter-spacing: 0.08em; color: var(--accent); padding-top: 5px; }
        .module-title { font-family: var(--font-serif); font-size: 23px; line-height: 1.15; margin: 0 0 5px; color: var(--ink); }
        .module-summary { font-size: 13.5px; color: var(--ink-2); margin: 0; max-width: 68ch; }
        .module-arrow { font-family: var(--font-mono); font-size: 18px; color: var(--accent); text-align: right; padding-top: 18px; }
        .steps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 0; border: 1px solid var(--ink); }
        .step-item { padding: 26px; border-right: 1px solid var(--line); background: var(--card); }
        .step-item:last-child { border-right: 0; }
        .step-num { font-family: var(--font-serif); font-size: 40px; line-height: 1; color: var(--accent); display: block; margin-bottom: 16px; }
        .step-item h4 { font-family: var(--font-sans); font-size: 14px; font-weight: 700; margin: 0 0 6px; }
        .step-item p { font-size: 12.5px; color: var(--ink-2); line-height: 1.55; margin: 0; }
        .portal-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; }
        .portal-card { border: 1px solid var(--ink); background: var(--card); padding: 28px; }
        .portal-card-alt { background: var(--paper-2); }
        .portal-head { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
        .portal-title { font-family: var(--font-serif); font-size: 24px; margin: 0; }
        .portal-tag { font-family: var(--font-mono); font-size: 9px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); }
        .portal-card p { font-size: 13.5px; color: var(--ink-2); line-height: 1.6; margin-bottom: 20px; }

        @media (max-width: 960px) {
            .landing-hero { grid-template-columns: 1fr; gap: 30px; }
            .data-card { position: static; }
            .highlight-item { border-right: 0; border-bottom: 1px solid var(--line); padding-right: 0; }
            .highlight-item:last-child { border-bottom: 0; }
        }
        @media (max-width: 760px) {
            .header-container { padding: 12px 16px; gap: 10px; }
            .brand-link { flex-shrink: 0; }
            .brand-icon { width: 42px; height: 42px; }
            .brand-title { font-size: 20px; }
            .brand-tagline { display: none; }
            .header-actions { gap: 6px; }
            .header-actions > .nav-link { display: none; }
            .user-pill .user-name { display: none; }
            .user-pill { padding: 5px 8px; }
            .header-actions form .btn { padding: 7px 9px; font-size: 9px; }
        }
        @media (max-width: 640px) {
            .brand-tagline { display: none; }
            .main-container { padding: 0 16px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .landing-hero { padding: 24px 0 40px; }
            .landing-hero h1 { font-size: 40px; }
            .hero-banner { padding: 26px 22px; }
            .card, .form-card { padding: 22px; }
            .module-row { grid-template-columns: 60px minmax(0, 1fr) 20px; gap: 12px; }
            .steps-grid { grid-template-columns: 1fr; }
            .step-item { border-right: 0; border-bottom: 1px solid var(--line); }
            .step-item:last-child { border-bottom: 0; }
        }
        @media (max-width: 360px) {
            .stats-grid { grid-template-columns: 1fr; }
            .landing-meta div { margin-right: 14px; }
        }
    </style>
</head>

<body @class(['has-bottom-nav' => auth()->check() && auth()->user()->role === 'remaja'])>

    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <!-- Navigation Header -->
    <header class="header-nav">
        <div class="header-container">
            <!-- Brand Logo -->
            <a href="{{ auth()->check() ? (auth()->user()->role === 'petugas' ? route('dashboard.admin') : route('dashboard.remaja')) : route('landing') }}" class="brand-link">
                <div class="brand-icon">
                    <!-- Red Heart with White Medical Cross -->
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#B3261E"/>
                        <path d="M11 7h2v3h3v2h-3v3h-2v-3H8v-2h3V7z" fill="#ffffff"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-title">Smart TTD</span>
                    <span class="brand-tagline">Ingat TTD, Sehat Setiap Hari!</span>
                </div>
            </a>

            <!-- Right Side: Navigation & Profile -->
            <div class="header-actions">
                @auth
                    <!-- Navigation links -->
                    <nav aria-label="Navigasi utama">
                        <ul class="nav-menu" id="navMenu">
                            @if(auth()->user()->role === 'petugas')
                                <li>
                                    <a href="{{ route('dashboard.admin') }}" class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}" aria-current="{{ request()->routeIs('dashboard.admin') ? 'page' : 'false' }}">
                                        Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.jadwal.index') }}" class="nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.jadwal.*') ? 'page' : 'false' }}">
                                        Kelola Jadwal
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.edukasi.index') }}" class="nav-link {{ request()->routeIs('admin.edukasi.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.edukasi.*') ? 'page' : 'false' }}">
                                        Kelola Edukasi
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.bukti-video.index') }}" class="nav-link {{ request()->routeIs('admin.bukti-video.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('admin.bukti-video.*') ? 'page' : 'false' }}">
                                        Verifikasi Bukti
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('profil.edit') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('profil.*') ? 'page' : 'false' }}">
                                        Profil
                                    </a>
                                </li>
                            @else
                                <li>
                                    <a href="{{ route('dashboard.remaja') }}" class="nav-link {{ request()->routeIs('dashboard.remaja') ? 'active' : '' }}" aria-current="{{ request()->routeIs('dashboard.remaja') ? 'page' : 'false' }}">
                                        Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('remaja.jadwal.index') }}" class="nav-link {{ request()->routeIs('remaja.jadwal.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('remaja.jadwal.*') ? 'page' : 'false' }}">
                                        Jadwal Minum
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('remaja.edukasi.index') }}" class="nav-link {{ request()->routeIs('remaja.edukasi.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('remaja.edukasi.*') ? 'page' : 'false' }}">
                                        Edukasi Anemia
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('remaja.bukti-video.create') }}" class="nav-link {{ request()->routeIs('remaja.bukti-video.create') ? 'active' : '' }}" aria-current="{{ request()->routeIs('remaja.bukti-video.create') ? 'page' : 'false' }}">
                                        Kirim Bukti TTD
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('remaja.bukti-video.index') }}" class="nav-link {{ request()->routeIs('remaja.bukti-video.index') ? 'active' : '' }}" aria-current="{{ request()->routeIs('remaja.bukti-video.index') ? 'page' : 'false' }}">
                                        Riwayat Bukti
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('profil.edit') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('profil.*') ? 'page' : 'false' }}">
                                        Profil
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </nav>

                    <!-- User Pill Badge -->
                    <a href="{{ route('profil.edit') }}" class="user-pill" aria-label="Buka profil saya">
                        <span class="user-name" style="font-weight: 700; color: #21110D;">{{ auth()->user()->name }}</span>
                        <span class="user-role-tag {{ auth()->user()->role === 'petugas' ? 'role-petugas' : '' }}">
                            {{ auth()->user()->role === 'petugas' ? 'Petugas' : 'Remaja' }}
                        </span>
                    </a>
                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm" title="Keluar">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Logout
                        </button>
                    </form>
                @else
                    <!-- Guest links -->
                    <a href="{{ route('landing') }}#modul-edukasi" class="nav-link" style="font-weight:700;">
                         Edukasi Anemia
                    </a>
                    <a href="{{ route('landing') }}#panduan-register" class="nav-link" style="font-weight:700;">
                         Panduan
                    </a>
                    <a href="{{ route('login') }}" class="btn {{ request()->routeIs('login') ? 'btn-primary' : 'btn-outline' }} btn-sm">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn {{ request()->routeIs('register') ? 'btn-primary' : 'btn-outline' }} btn-sm">
                        Daftar
                    </a>
                @endauth

                <!-- Heartbeat ECG Icon from Screenshot -->
                <div class="ecg-icon" title="Ingat TTD, Sehat Setiap Hari!">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#B3261E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                        <path d="M3.22 12H9.5l1.5-3 2 6.5 1.5-3.5h6.28"/>
                    </svg>
                </div>

                @auth
                    <!-- Mobile Hamburger -->
                    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu navigasi" aria-controls="navMenu" aria-expanded="false">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="main-container" id="main-content">

        @if(session('success'))
            <div class="alert alert-success">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Interactive Modal: Edukasi Anemia -->
    <div class="modal-overlay" id="edukasiModal" role="dialog" aria-modal="true" aria-labelledby="edukasiModalTitle">
        <div class="modal-content">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <div class="feature-icon-box" style="margin-bottom:0;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                    <h3 id="edukasiModalTitle" style="font-size:18px; font-weight:800; color:var(--wine);">Edukasi Anemia & TTD</h3>
                </div>
                <button type="button" onclick="closeEdukasiModal()" aria-label="Tutup dialog" style="background:none; border:none; font-size:22px; cursor:pointer; color:#746A5E;">&times;</button>
            </div>

            <div style="font-size:14px; color:#3A322B; line-height:1.6;">
                <p style="margin-bottom:14px;">
                    <strong>Tablet Tambah Darah (TTD)</strong> adalah suplemen zat besi dan asam folat yang sangat penting bagi remaja putri untuk mencegah anemia dan menjaga stamina belajar.
                </p>

                <div style="background:#F7EFE4; border:1px solid #E7C9BC; border-radius:12px; padding:14px; margin-bottom:14px;">
                    <h4 style="color:var(--accent-deep); font-size:14px; font-weight:700; margin-bottom:6px;">Aturan minum TTD yang benar:</h4>
                    <ul style="padding-left:18px; font-size:13px; line-height:1.6;">
                        <li>Minum <strong>1 tablet seminggu sekali</strong> pada hari yang sama secara teratur.</li>
                        <li>Minum setelah makan untuk menghindari rasa mual di lambung.</li>
                        <li>Minum bersama <strong>air putih</strong> atau <strong>jus buah</strong> (kaya Vitamin C membantu penyerapan).</li>
                    </ul>
                </div>

                <div style="background:#F7E9E1; border:1px solid #F2DCD3; border-radius:12px; padding:14px; margin-bottom:18px;">
                    <h4 style="color:var(--danger); font-size:14px; font-weight:700; margin-bottom:6px;">Hindari bersama:</h4>
                    <p style="font-size:13px;">
                        Jangan minum TTD bersama <strong>teh, kopi, atau susu</strong>, karena mengandung tanin & kalsium yang dapat mengikat dan menghambat penyerapan zat besi.
                    </p>
                </div>

                <button type="button" onclick="closeEdukasiModal()" class="btn btn-primary btn-block">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>
            <strong>Smart TTD</strong> &bull; Ingat TTD, Sehat Setiap Hari! 
        </p>
        <p style="margin-top:6px; font-size:12px; color:#6E1A16;">
            Gerakan Sehat Remaja Putri Bebas Anemia &copy; {{ date('Y') }}
        </p>
    </footer>

    @auth
        @if(auth()->user()->role === 'remaja')
            <nav class="bottom-nav" aria-label="Navigasi bawah remaja">
                <a href="{{ route('dashboard.remaja') }}" class="{{ request()->routeIs('dashboard.remaja') ? 'active' : '' }}" aria-current="{{ request()->routeIs('dashboard.remaja') ? 'page' : 'false' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"></path>
                    </svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('remaja.jadwal.index') }}" class="{{ request()->routeIs('remaja.jadwal.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('remaja.jadwal.*') ? 'page' : 'false' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span>Jadwal</span>
                </a>
                <a href="{{ route('remaja.bukti-video.index') }}" class="{{ request()->routeIs('remaja.bukti-video.index') ? 'active' : '' }}" aria-current="{{ request()->routeIs('remaja.bukti-video.index') ? 'page' : 'false' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <polyline points="12 7 12 12 15 14"></polyline>
                    </svg>
                    <span>Riwayat</span>
                </a>
                <a href="{{ route('remaja.edukasi.index') }}" class="{{ request()->routeIs('remaja.edukasi.*') ? 'active' : '' }}" aria-current="{{ request()->routeIs('remaja.edukasi.*') ? 'page' : 'false' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                    <span>Edukasi</span>
                </a>
            </nav>
        @endif
    @endauth

    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');
        if (menuToggle && navMenu) {
            menuToggle.addEventListener('click', function() {
                const open = navMenu.classList.toggle('open');
                menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                menuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            });
        }

        // Edukasi Modal
        function openEdukasiModal() {
            const modal = document.getElementById('edukasiModal');
            if (modal) {
                modal.classList.add('active');
                modal.querySelector('button')?.focus();
            }
        }

        function closeEdukasiModal() {
            const modal = document.getElementById('edukasiModal');
            if (modal) modal.classList.remove('active');
        }

        // Close modal on click outside atau tombol Escape
        window.addEventListener('click', function(e) {
            const modal = document.getElementById('edukasiModal');
            if (e.target === modal) {
                closeEdukasiModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEdukasiModal();
            }
        });
    </script>

</body>
</html>
