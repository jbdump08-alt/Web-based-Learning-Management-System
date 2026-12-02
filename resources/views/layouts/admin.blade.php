@extends('layouts.app')

@push('styles')
    <style>
    :root {
            --primary-blue: #003f88;
            --accent-yellow: #ffd60a;
            --light-bg: #f4f7fb;
            --text-muted: #666;
        }
    
        body {
            background: var(--light-bg);
            background-image: none !important;
            margin: 0;
            font-family: Arial, sans-serif;
        }
    
        .page-container {
            padding: 0;
        }
    
        .page-container > .container {
            max-width: none;
            padding: 0;
        }
    
        .student-dashboard-shell {
            display: flex;
            min-height: 100vh;
            background-image: none !important;
        }
    
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--primary-blue);
            color: #fff;
            position: sticky;
            top: 0;
            padding-top: 20px;
            flex-shrink: 0;
        }
    
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }
    
        .sidebar-nav li {
            margin: 10px 0;
        }
    
        .sidebar-nav a {
            display: block;
            color: #fff;
            text-decoration: none;
            padding: 15px 25px;
            transition: 0.3s;
            font-weight: 500;
        }
    
        .sidebar-nav a:hover,
        .sidebar-nav .active {
            background: rgba(255,255,255,0.15);
            border-left: 5px solid var(--accent-yellow);
        }
    
        .sidebar-nav .sidebar-approval-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
    
        .sidebar-approval-count {
            min-width: 22px;
            padding: 2px 6px;
            border-radius: 12px;
            background: var(--accent-yellow);
            color: var(--primary-blue);
            font-size: 0.75rem;
            font-weight: 700;
            text-align: center;
        }
    
        .sidebar-link-button {
            width: 100%;
            background: transparent;
            border: 0;
            color: #fff;
            cursor: pointer;
            font: inherit;
            padding: 15px 25px;
            text-align: left;
        }
    
        .sidebar-link-button:hover {
            background: rgba(255,255,255,0.15);
            border-left: 5px solid var(--accent-yellow);
        }
    
        .sidebar-icon {
            margin-right: 10px;
        }
    
        .admin-sidebar {
            display: block;
            visibility: visible;
        }
    
        .dashboard-container {
            flex: 1;
            padding: 30px;
            min-height: 100vh;
            min-width: 0;
        }
    
        .dashboard-header {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
        }
    
        .dashboard-title {
            color: var(--primary-blue);
            font-weight: 700;
            margin: 0;
        }
    
        .user-greeting {
            color: var(--text-muted);
            margin: 10px 0 0;
        }
    
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
    
        .stat-card {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
    
        .stat-card:hover {
            transform: translateY(-5px);
        }
    
        .stat-icon {
            font-size: 2rem;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }
    
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
        }
    
        .stat-label {
            color: var(--text-muted);
        }
    
        .admin-section-title {
            color: var(--primary-blue);
            margin: 2rem 0 1.5rem;
            font-weight: 700;
        }
    
        .admin-card-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
    
        .admin-content-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }
    
        .content-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            padding: 0.85rem 0;
            border-bottom: 1px solid #e9ecef;
            color: var(--primary-blue);
            text-decoration: none;
        }
    
        .content-item:last-child {
            border-bottom: 0;
        }
    
        .content-item:hover strong {
            text-decoration: underline;
        }
    
        .content-item span {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
    
        .content-item small {
            color: var(--text-muted);
            line-height: 1.4;
        }
    
        .content-item .content-action {
            color: var(--primary-blue);
            font-weight: 600;
        }
    
        .admin-panel {
            margin-bottom: 30px;
        }
    
        .progress-section + .progress-section {
            margin-top: 1.25rem;
        }
    
        .progress-label {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 0.5rem;
            color: var(--primary-blue);
        }
    
        .progress-danger {
            background: #dc3545;
        }
    
        .progress-warning {
            background: #ffc107;
        }
    
        .progress-neutral {
            background: #e0e0e0;
        }
    
        .admin-note {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin: 1rem 0 0;
        }
    
        .admin-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }
    
        .admin-table {
            min-width: 760px;
            margin-bottom: 1.5rem;
        }
    
        .admin-table th {
            color: var(--primary-blue);
            white-space: nowrap;
        }
    
        .admin-table td {
            vertical-align: middle;
        }
    
        .approval-actions {
            display: flex;
            width: max-content;
            max-width: 100%;
            gap: 8px;
            margin-left: auto;
        }
    
        .approval-actions form {
            flex: 0 0 104px;
            width: 104px;
            min-width: 0;
        }
    
        .approval-actions .btn {
            width: 100%;
            white-space: nowrap;
        }
    
        .score-good {
            color: var(--success);
            font-weight: 600;
        }
    
        .score-danger {
            color: var(--danger);
            font-weight: 600;
        }

        .dashboard-container {
            min-width: 0;
        }

        .admin-panel-section,
        .module-card,
        .admin-card-grid,
        .admin-content-grid {
            min-width: 0;
        }

        .module-body.table-responsive {
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        .admin-dashboard-shell,
        .admin-dashboard-shell > * {
            min-width: 0;
        }

        .admin-dashboard-shell .module-card,
        .admin-dashboard-shell .dashboard-header {
            max-width: 100%;
        }

        .module-header .module-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .admin-table {
            width: 100%;
        }

        .admin-mobile-nav {
            display: none;
        }

        .admin-report-card {
            border: 1px solid #e5eaf1;
            border-radius: 14px;
        }

        .admin-report-toolbar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 1rem;
            border: 1px solid #e5eaf1;
            border-radius: 12px;
            background: #f8fafc;
        }

        .admin-report-selector {
            flex: 1 1 260px;
        }

        .admin-report-selector .form-label {
            margin-bottom: 0.4rem;
        }

        .admin-report-actions {
            display: flex;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .admin-report-actions .btn {
            min-height: 44px;
        }

        .admin-report-preview {
            margin-top: 1rem;
            overflow: hidden;
            border: 1px solid #e5eaf1;
            border-radius: 12px;
            background: #fff;
        }

        .admin-report-preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #e5eaf1;
            background: #f8fafc;
        }

        .admin-report-preview .table-responsive {
            max-height: 420px;
            overflow: auto;
        }

        .admin-report-summary {
            padding: 1rem 1rem 0;
        }

        .admin-report-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 0.75rem;
        }

        .admin-report-summary-item {
            min-width: 0;
            padding: 0.85rem 1rem;
            border: 1px solid #e5eaf1;
            border-radius: 10px;
            background: #fff;
        }

        .admin-report-summary-item strong,
        .admin-report-summary-item span {
            display: block;
        }

        .admin-report-summary-item strong {
            color: var(--primary-blue);
            font-size: 1.25rem;
            line-height: 1.3;
        }

        .admin-report-summary-item span {
            margin-top: 0.2rem;
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .admin-report-guidance {
            margin: 0;
            padding: 0.75rem 1rem 1rem;
            color: #475569;
            font-size: 0.9rem;
        }

        .admin-report-preview-table {
            width: 100%;
            min-width: 700px;
            margin: 0;
        }

        #admin-print-report {
            display: none;
        }

        @media (max-width: 1024px) {
            .page-container:has(.admin-dashboard-shell) {
                display: flex;
                flex: 1 0 auto;
                flex-direction: column;
                background: var(--light-bg);
            }

            .admin-dashboard-shell {
                position: relative;
                display: block;
                width: 100%;
                min-height: max(0px, calc(100vh - 148px));
            }

            .admin-dashboard-shell:not(.sidebar-open) > .sidebar {
                display: none;
            }

            .admin-dashboard-shell.sidebar-open > .sidebar {
                position: absolute;
                z-index: 1040;
                top: 0;
                left: 0;
                display: block;
                width: min(280px, 85vw);
                height: calc(100vh - 60px);
                min-height: 0;
                overflow-y: auto;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            }

            .admin-content-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-container {
                min-width: 0;
                padding: 18px 16px;
                background: var(--light-bg);
            }
        }
    
        @media (max-width: 768px) {
            .dashboard-container {
                width: 100%;
                padding: 16px 16px calc(88px + env(safe-area-inset-bottom, 0px));
            }

            .admin-mobile-nav {
                position: fixed;
                z-index: 1030;
                right: 0;
                bottom: 0;
                left: 0;
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                padding-bottom: env(safe-area-inset-bottom, 0px);
                border-top: 1px solid #e5eaf1;
                background: #fff;
                box-shadow: 0 -3px 14px rgba(0, 43, 94, 0.08);
            }

            .admin-mobile-nav a {
                display: flex;
                min-width: 0;
                min-height: 62px;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                padding: 5px 2px;
                border: 0;
                background: transparent;
                color: #666;
                font: inherit;
                font-size: 0.68rem;
                line-height: 1.15;
                text-align: center;
                text-decoration: none;
                cursor: pointer;
            }

            .admin-mobile-nav i {
                font-size: 1.05rem;
            }

            .admin-mobile-nav a span,
            .admin-mobile-nav button span {
                max-width: 100%;
                overflow-wrap: anywhere;
            }

            .admin-mobile-nav .active {
                color: var(--primary-blue);
                font-weight: 700;
            }

            .admin-mobile-nav a:focus-visible {
                outline: 3px solid rgba(0, 63, 136, 0.35);
                outline-offset: -3px;
            }

            .dashboard-header {
                padding: 20px 16px;
                margin-bottom: 20px;
                border-radius: 14px;
            }

            .dashboard-title {
                font-size: clamp(1.35rem, 5vw, 1.8rem);
                line-height: 1.25;
            }

            .stats-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                margin-bottom: 28px;
            }

            .stat-card {
                min-width: 0;
                padding: 16px 10px;
                overflow-wrap: anywhere;
            }

            .stat-number {
                font-size: clamp(1.4rem, 6vw, 2rem);
            }

            .admin-content-grid {
                grid-template-columns: 1fr;
            }

            .admin-card-grid,
            .admin-form-grid {
                grid-template-columns: 1fr;
            }

            .admin-section-title {
                font-size: 1.25rem;
                margin: 1.5rem 0 1rem;
                overflow-wrap: anywhere;
            }

            .module-header {
                padding: 1.1rem;
            }

            .module-header .module-title {
                font-size: 1.25rem;
                overflow-wrap: anywhere;
            }

            .module-body {
                padding: 1rem;
            }

            .module-body .btn,
            .dashboard-header .btn {
                white-space: normal;
            }

            .module-header > .d-flex,
            .dashboard-header {
                width: 100%;
            }

            .module-header > .d-flex {
                flex-wrap: wrap;
            }

            .progress-label {
                align-items: flex-start;
                gap: 0.5rem;
                flex-wrap: wrap;
            }

            .progress-label strong {
                overflow-wrap: anywhere;
            }

            .report-actions {
                display: grid;
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .report-actions .btn,
            .admin-form-grid .btn {
                width: 100%;
            }

            .admin-report-toolbar,
            .admin-report-actions {
                width: 100%;
            }

            .admin-report-actions {
                display: grid;
                grid-template-columns: 1fr;
            }

            .admin-report-actions .btn {
                width: 100%;
            }

            .admin-report-preview-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .approval-actions {
                width: 100%;
                margin-left: 0;
                flex-wrap: wrap;
            }

            .approval-actions form {
                flex: 1 1 104px;
            }

            .module-body form .form-control {
                min-width: 0;
                width: 100%;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .admin-mobile-nav {
                display: none;
            }

            .dashboard-container {
                padding-bottom: 18px;
            }
        }

        @media (max-width: 360px) {
            .dashboard-container {
                padding-right: 10px;
                padding-left: 10px;
            }

            .admin-mobile-nav a {
                font-size: 0.62rem;
            }
        }

        @media (max-width: 420px) {
            .dashboard-container {
                padding: 12px 12px calc(88px + env(safe-area-inset-bottom, 0px));
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .admin-table {
                min-width: 700px;
            }
        }

        @page {
            size: landscape;
            margin: 12mm;
        }

        @media print {
            body * {
                visibility: hidden !important;
            }

            body,
            .page-container,
            .page-container > .container,
            .admin-dashboard-shell,
            .dashboard-container {
                display: block !important;
                width: 100% !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                box-shadow: none !important;
            }

            #admin-print-report,
            #admin-print-report * {
                visibility: visible !important;
            }

            #admin-print-report {
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
                display: block !important;
                width: 100% !important;
                color: #111 !important;
                font: 10pt/1.4 Arial, sans-serif !important;
            }

            #admin-print-report h1 {
                margin: 8pt 0;
                font-size: 20pt;
            }

            #admin-print-report > p {
                margin: 0 0 6pt;
                color: #444;
            }

            #admin-print-report .admin-report-summary {
                padding: 8pt 0;
            }

            #admin-print-report .admin-report-summary-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 6pt;
            }

            #admin-print-report .admin-report-summary-item {
                padding: 7pt;
                border: 1px solid #aeb7c2;
                border-radius: 0;
            }

            #admin-print-report .admin-report-summary-item strong {
                font-size: 13pt;
            }

            #admin-print-report .admin-report-summary-item span,
            #admin-print-report .admin-report-guidance {
                font-size: 8pt;
            }

            #admin-print-report table {
                width: 100% !important;
                min-width: 0 !important;
                border-collapse: collapse !important;
                font-size: 8.5pt;
            }

            #admin-print-report th,
            #admin-print-report td {
                padding: 6pt 5pt !important;
                border: 1px solid #aeb7c2 !important;
                color: #111 !important;
                white-space: normal !important;
                vertical-align: top !important;
            }

            #admin-print-report th {
                background: #eef2f6 !important;
                font-weight: 700;
            }

            #admin-print-report tr {
                break-inside: avoid;
            }
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --light-bg: #090b0f;
            --soft-blue: #17233a;
            --text-muted: #aebbd0;
            --surface-border: #2a303a;
            --surface-shadow: 0 6px 24px rgba(0,0,0,.18);
        }

        html[data-theme="dark"] body,
        html[data-theme="dark"] .page-container:has(.admin-dashboard-shell),
        html[data-theme="dark"] .admin-dashboard-shell,
        html[data-theme="dark"] .dashboard-container {
            background: #090b0f !important;
            color: #e9edf5;
        }

        html[data-theme="dark"] .admin-dashboard-shell > .sidebar {
            border-right: 1px solid #232832;
            background: #111318;
        }

        html[data-theme="dark"] .sidebar-nav a,
        html[data-theme="dark"] .sidebar-link-button {
            color: #d5dae3;
        }

        html[data-theme="dark"] .sidebar-nav a:hover,
        html[data-theme="dark"] .sidebar-nav .active,
        html[data-theme="dark"] .sidebar-link-button:hover {
            background: #1c2230;
            border-left-color: #ffd60a;
            color: #8dbdff;
        }

        html[data-theme="dark"] .dashboard-header {
            border: 0;
            background: linear-gradient(135deg, #173b7c 0%, #1e3f83 100%);
            box-shadow: none;
            color: #e9edf5;
        }

        html[data-theme="dark"] .dashboard-header .dashboard-title,
        html[data-theme="dark"] .dashboard-header .user-greeting {
            color: #e9edf5;
        }

        html[data-theme="dark"] .dashboard-header .btn-primary {
            border-color: #ffd60a;
            background: #ffd60a;
            color: #17191d;
        }

        html[data-theme="dark"] .dashboard-header .btn-primary:hover {
            border-color: #ffe04b;
            background: #ffe04b;
            color: #17191d;
        }

        html[data-theme="dark"] .stat-card,
        html[data-theme="dark"] .module-card,
        html[data-theme="dark"] .admin-report-card,
        html[data-theme="dark"] .admin-report-preview,
        html[data-theme="dark"] .admin-report-summary-item {
            border-color: #2a303a;
            background: #15181e;
            box-shadow: 0 6px 24px rgba(0,0,0,.18);
            color: #e9edf5;
        }

        html[data-theme="dark"] .dashboard-title,
        html[data-theme="dark"] .stat-number,
        html[data-theme="dark"] .stat-icon,
        html[data-theme="dark"] .admin-section-title,
        html[data-theme="dark"] .progress-label,
        html[data-theme="dark"] .admin-table th,
        html[data-theme="dark"] .module-title,
        html[data-theme="dark"] .content-item,
        html[data-theme="dark"] .admin-report-summary-item strong,
        html[data-theme="dark"] .dashboard-layout .dashboard-title,
        html[data-theme="dark"] .dashboard-layout .form-card h1,
        html[data-theme="dark"] .dashboard-layout .form-card h2,
        html[data-theme="dark"] .dashboard-layout .form-card h3 {
            color: #72aaff;
        }

        html[data-theme="dark"] .user-greeting,
        html[data-theme="dark"] .stat-label,
        html[data-theme="dark"] .content-item span,
        html[data-theme="dark"] .content-item small,
        html[data-theme="dark"] .admin-note,
        html[data-theme="dark"] .admin-report-guidance,
        html[data-theme="dark"] .admin-report-summary-item span,
        html[data-theme="dark"] .admin-panel .text-muted,
        html[data-theme="dark"] .admin-panel .form-text {
            color: #aebbd0;
        }

        html[data-theme="dark"] .admin-report-toolbar,
        html[data-theme="dark"] .admin-report-preview-header,
        html[data-theme="dark"] .module-header {
            border-color: #2a303a;
            background: #11161e;
            color: #e9edf5;
        }

        html[data-theme="dark"] .dashboard-layout,
        html[data-theme="dark"] .dashboard-layout .dashboard-main {
            background: #090b0f;
            color: #e9edf5;
        }

        html[data-theme="dark"] .dashboard-layout > .sidebar {
            border-right: 1px solid #232832;
            background: #111318;
        }

        html[data-theme="dark"] .dashboard-layout .table-card,
        html[data-theme="dark"] .dashboard-layout .form-card {
            border-color: #2a303a;
            background: #15181e;
            box-shadow: 0 6px 24px rgba(0,0,0,.18);
            color: #e9edf5;
        }

        html[data-theme="dark"] .admin-dashboard-shell .table,
        html[data-theme="dark"] .dashboard-layout .table {
            --bs-table-bg: #15181e;
            --bs-table-color: #e9edf5;
            --bs-table-border-color: #2a303a;
            --bs-table-striped-bg: #192028;
            --bs-table-hover-bg: #1b2738;
        }

        html[data-theme="dark"] .admin-dashboard-shell .form-control,
        html[data-theme="dark"] .admin-dashboard-shell .form-select,
        html[data-theme="dark"] .admin-dashboard-shell textarea,
        html[data-theme="dark"] .dashboard-layout .form-control,
        html[data-theme="dark"] .dashboard-layout .form-select,
        html[data-theme="dark"] .dashboard-layout textarea {
            border-color: #38414f;
            background: #101319;
            color: #eef1f6;
        }

        html[data-theme="dark"] .admin-dashboard-shell .progress,
        html[data-theme="dark"] .dashboard-layout .progress {
            background: #2a303a;
        }

        html[data-theme="dark"] .admin-dashboard-shell .progress-bar,
        html[data-theme="dark"] .dashboard-layout .progress-bar {
            background-color: #ffd60a;
        }

        html[data-theme="dark"] .admin-mobile-nav {
            border-color: #2a303a;
            background: #111318;
            box-shadow: 0 -4px 18px rgba(0,0,0,.3);
        }

        html[data-theme="dark"] .admin-mobile-nav a {
            color: #aebbd0;
        }

        html[data-theme="dark"] .admin-mobile-nav .active {
            color: #72aaff;
        }

        @media print {
            html[data-theme="dark"] body,
            html[data-theme="dark"] .admin-dashboard-shell,
            html[data-theme="dark"] .dashboard-container {
                background: #fff !important;
                color: #111 !important;
            }
        }
    </style>
@endpush

@section('content')
    @yield('admin-dashboard-content')
@endsection
