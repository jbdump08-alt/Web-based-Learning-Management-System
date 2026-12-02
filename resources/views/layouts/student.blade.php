@extends('layouts.app')

@push('styles')
    <style>
    :root {
            --primary-blue: #003f88;
            --accent-yellow: #ffd60a;
            --light-bg: #f4f7fb;
            --soft-blue: #eaf1ff;
            --text-muted: #666;
        }
    
        body {
            background: var(--light-bg);
            background-image: none !important;
            margin: 0;
            font-family: Arial, sans-serif;
        }
    
        .student-dashboard-shell {
            display: flex;
            min-height: auto;
            background-image: none !important;
        }
    
        .sidebar {
            width: 260px;
            min-height: auto;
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
    
        .header-notifications {
            position: relative;
        }
    
        .header-notification-button {
            position: relative;
            display: flex;
            width: 46px;
            height: 46px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--accent-yellow);
            border-radius: 8px;
            color: var(--accent-yellow);
            cursor: pointer;
            font-size: 1.15rem;
            list-style: none;
        }
    
        .header-notification-button::-webkit-details-marker {
            display: none;
        }
    
        .header-notification-button:hover,
        .header-notifications[open] .header-notification-button {
            background: rgba(255,255,255,0.12);
        }
    
        .header-notification-count {
            position: absolute;
            z-index: 1;
            top: -8px;
            right: -8px;
            display: inline-flex;
            min-width: 20px;
            height: 20px;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
            border-radius: 10px;
            background: #dc3545;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            text-align: center;
        }
    
        .header-notification-menu {
            position: absolute;
            z-index: 1050;
            top: calc(100% + 10px);
            right: 0;
            width: min(340px, calc(100vw - 24px));
            max-height: min(70vh, 460px);
            overflow-y: auto;
            padding: 14px;
            border: 1px solid #dfe5ed;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(0,0,0,0.18);
        }
    
        .header-notification-menu h2 {
            margin: 8px 0 4px;
            color: var(--primary-blue);
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }
    
        .header-notification-menu a,
        .header-notification-menu p {
            display: block;
            margin: 0;
            padding: 7px 8px;
            border-radius: 5px;
            color: #333;
            font-size: 0.9rem;
            text-decoration: none;
        }
    
        .header-notification-menu a:hover {
            background: #f1f5f9;
            color: var(--primary-blue);
        }

        .header-notification-menu p {
            color: var(--text-muted);
        }
    
        .sidebar-icon {
            margin-right: 10px;
        }
    
        .dashboard-container {
            flex: 1;
            padding: 30px;
            min-height: auto;
        }
    
        .page-container {
            padding: 0;
        }
    
        .page-container > .container {
            max-width: none;
            padding: 0;
        }
    
        .dashboard-header {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
        }
    
        .dashboard-header-content {
            max-width: 760px;
            margin: 0 auto;
        }
    
        .dashboard-kicker {
            color: var(--accent-yellow);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.75rem;
        }
    
        .dashboard-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 1.25rem;
        }
    
        .dashboard-overview {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(240px, 0.6fr);
            gap: 20px;
            margin-bottom: 30px;
        }
    
        .learning-path-card,
        .quick-links-card {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
    
        .learning-path-card {
            border-top: 6px solid var(--primary-blue);
        }
    
        .overview-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 18px;
        }
    
        .overview-heading h2,
        .quick-links-card h2 {
            color: var(--primary-blue);
            font-size: 1.2rem;
            margin: 0;
        }
    
        .overview-heading a {
            color: var(--primary-blue);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
        }
    
        .overview-heading a:hover {
            text-decoration: underline;
        }
    
        .learning-path-list {
            display: grid;
            gap: 12px;
        }
    
        .learning-path-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px;
            border: 1px solid #e9ecef;
            border-radius: 12px;
        }
    
        .learning-path-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 10px;
            background: var(--soft-blue);
            color: var(--primary-blue);
        }
    
        .learning-path-item strong {
            display: block;
            color: #222;
        }
    
        .learning-path-item span {
            display: block;
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: 3px;
        }
    
        .quick-links-card {
            background: var(--primary-blue);
        }
    
        .quick-links-card h2,
        .quick-links-card p {
            color: #fff;
        }
    
        .quick-links-card p {
            font-size: 0.9rem;
            margin: 8px 0 18px;
            opacity: 0.9;
        }
    
        .quick-link {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 11px 12px;
            margin-top: 9px;
            border: 1px solid rgba(255,255,255,0.35);
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }
    
        .quick-link:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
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
    
        .deadline-calendar {
            max-width: 1000px;
            margin: 0 auto 40px;
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
    
        .deadline-calendar-title {
            color: var(--primary-blue);
            margin: 0 0 18px;
            font-weight: 700;
        }
    
        .deadline-list {
            display: grid;
            gap: 12px;
        }
    
        .deadline-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            border: 1px solid #e9ecef;
            border-radius: 12px;
        }
    
        .deadline-date {
            min-width: 62px;
            padding: 8px 5px;
            background: var(--primary-blue);
            color: #fff;
            border-radius: 8px;
            text-align: center;
            font-weight: 700;
            line-height: 1.15;
        }
    
        .deadline-date small {
            display: block;
            color: var(--accent-yellow);
            font-size: 0.7rem;
        }
    
        .deadline-details strong {
            display: block;
            color: var(--primary-blue);
        }
    
        .deadline-details span,
        .deadline-empty {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
    
        .modules-section,
        .tutorials-section,
        .quiz-section {
            max-width: 1000px;
            margin: 0 auto 40px;
        }
    
        .modules-section {
            max-width: none;
        }
    
        .module-course-layout {
            display: grid;
            grid-template-columns: 340px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
    
        .module-course-main {
            min-width: 0;
        }
    
        .course-content-panel {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            position: sticky;
            top: 20px;
            order: -1;
        }
    
        .course-content-panel h3 {
            color: var(--primary-blue);
            margin: 0 0 8px;
        }
    
        .reader-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            padding: 14px 18px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
    
        .reader-toolbar-title {
            min-width: 0;
            color: var(--primary-blue);
            font-size: 1rem;
            font-weight: 700;
        }
    
        .reader-toolbar-title span {
            display: block;
            overflow: hidden;
            color: var(--text-muted);
            font-size: 0.78rem;
            font-weight: 400;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    
        .reader-toolbar-actions {
            display: flex;
            flex-shrink: 0;
            gap: 6px;
        }
    
        .reader-toolbar-button {
            width: 36px;
            height: 36px;
            border: 1px solid #e0e6ee;
            border-radius: 9px;
            background: #fff;
            color: var(--primary-blue);
        }
    
        .reader-toolbar-button:hover,
        .reader-toolbar-button:focus-visible {
            background: var(--soft-blue);
            border-color: var(--primary-blue);
            outline: none;
        }
    
        .course-content-tabs {
            display: flex;
            gap: 20px;
            border-bottom: 1px solid #e6ebf1;
            margin-bottom: 18px;
        }
    
        .course-catalog-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
    
        .student-competency-jumps {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
    
        .student-competency-jumps a {
            padding: 7px 12px;
            border: 1px solid var(--surface-border);
            border-radius: 999px;
            background: #fff;
            color: var(--primary-blue);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
        }
    
        .student-competency-jumps a:hover,
        .student-competency-jumps a:focus-visible {
            border-color: var(--primary-blue);
            background: var(--soft-blue);
        }
    
        .student-competency-section {
            margin-bottom: 18px;
            scroll-margin-top: 20px;
        }
    
        .student-competency-toggle {
            display: flex;
            width: 100%;
            min-height: 68px;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border: 0;
            border-radius: 10px;
            background: #eaf3ff;
            color: var(--primary-blue);
            text-align: left;
        }
    
        .student-competency-number {
            display: grid;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            place-items: center;
            border-radius: 50%;
            background: var(--primary-blue);
            color: #fff;
            font-weight: 700;
        }
    
        .student-competency-summary {
            display: flex;
            min-width: 0;
            flex-direction: column;
        }
    
        .student-competency-summary strong {
            font-size: 1rem;
        }
    
        .student-competency-summary span {
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    
        .student-competency-chevron {
            margin-left: auto;
            transition: transform 0.2s ease;
        }
    
        .student-competency-toggle[aria-expanded="true"] .student-competency-chevron {
            transform: rotate(180deg);
        }
    
        .student-competency-courses {
            padding-top: 12px;
        }
    
        .student-competency-courses[hidden] {
            display: none;
        }
    
        .student-competency-empty {
            grid-column: 1 / -1;
            padding: 22px 16px;
            border: 1px dashed #b8c7d8;
            border-radius: 10px;
            color: var(--text-muted);
            text-align: center;
        }
    
        .module-intro-bar {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            padding: 14px 16px;
            border: 1px solid var(--surface-border);
            border-radius: 10px;
            background: #fff;
            color: var(--primary-blue);
            box-shadow: var(--surface-shadow);
        }
    
        .module-intro-bar:hover,
        .module-card:hover,
        .module-intro-bar:focus-visible,
        .module-card:focus-visible {
            border-color: var(--primary-blue);
            background: var(--soft-blue);
            outline: none;
        }
    
        .module-intro-percent {
            color: #1a7f4b;
            font-weight: 700;
        }
    
        .module-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
    
        .module-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 6px;
            padding: 12px;
            border: 1px solid var(--surface-border);
            border-radius: 10px;
            background: #fff;
            color: inherit;
            text-align: left;
            box-shadow: var(--surface-shadow);
        }
    
        .module-card strong {
            color: var(--primary-blue);
        }
    
        .module-card-meta {
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    
        .module-card-cover {
            display: grid;
            aspect-ratio: 16 / 9;
            place-items: center;
            border-radius: 8px;
            background: var(--soft-blue);
            color: var(--primary-blue);
            font-size: 1.6rem;
        }
    
        .module-card-cover {
            aspect-ratio: 16 / 7;
        }
    
        .module-page[hidden],
        [data-module-list][hidden],
        .module-card[hidden] {
            display: none;
        }
    
        .module-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
            color: var(--text-muted);
            font-size: 0.9rem;
        }
    
        .module-unit-grid {
            margin-top: 16px;
        }
    
        .student-course-editor-qualification-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
    
        @media (max-width: 768px) {
            .student-course-editor-qualification-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
    
            .student-custom-course-section > .module-card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    
        @media (max-width: 480px) {
            .student-course-editor-qualification-grid {
                grid-template-columns: 1fr;
            }
    
            .student-course-editor-qualification-tabs {
                overflow-x: auto;
                flex-wrap: nowrap;
            }
    
            .student-course-editor-item-row {
                flex-wrap: wrap;
            }
    
            .student-course-editor-item-title {
                flex-basis: calc(100% - 50px);
            }
    
            .student-course-editor-item-status {
                margin-left: 32px;
            }
    
            .student-course-editor-item-action {
                margin-left: auto;
            }
        }
    
        .student-course-editor-qualification-card,
        .student-course-editor-level-card,
        .student-course-editor-intro-level {
            display: flex;
            min-width: 0;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            padding: 16px;
            border: 1px solid #d8e1ed;
            border-radius: 12px;
            background: #fff;
            color: #334155;
            text-align: left;
            box-shadow: 0 4px 14px rgba(20, 45, 80, 0.08);
            cursor: pointer;
            transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }
    
        .student-course-editor-qualification-card:hover,
        .student-course-editor-qualification-card:focus-visible,
        .student-course-editor-level-card:hover,
        .student-course-editor-level-card:focus-visible,
        .student-course-editor-level-card.is-active,
        .student-course-editor-intro-level:hover,
        .student-course-editor-intro-level:focus-visible {
            transform: translateY(-2px);
            border-color: var(--primary-blue);
            box-shadow: 0 8px 20px rgba(20, 45, 80, 0.14);
            outline: none;
        }
    
        .student-course-editor-cover {
            display: grid;
            min-height: 96px;
            place-items: center;
            border-radius: 8px;
            background: #edf3fb;
            color: var(--primary-blue);
            font-size: 2rem;
        }
    
        .student-course-editor-qualification-card strong,
        .student-course-editor-level-card strong,
        .student-course-editor-intro-level strong {
            color: var(--primary-blue);
            font-size: 1.05rem;
        }
    
        .student-course-editor-qualification-card > span:not(.student-course-editor-cover, .course-progress-track),
        .student-course-editor-level-card > span:not(.course-progress-track) {
            color: #64748b;
            font-size: 0.88rem;
        }
    
        .student-course-editor-qualification-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
    
        .student-course-editor-qualification-tabs button {
            min-height: 44px;
            padding: 9px 16px;
            border: 1px solid #d8e1ed;
            border-radius: 8px;
            background: #fff;
            color: var(--primary-blue);
            font-weight: 700;
        }
    
        .student-course-editor-qualification-tabs button.is-active,
        .student-course-editor-qualification-tabs button:hover,
        .student-course-editor-qualification-tabs button:focus-visible {
            border-color: var(--primary-blue);
            background: var(--primary-blue);
            color: #fff;
        }
    
        .student-course-editor-qualification-tabs button:focus-visible {
            outline: 2px solid var(--accent-yellow);
            outline-offset: 2px;
        }
    
        .student-custom-course-section[hidden],
        .student-custom-course-section > .module-card-grid[hidden] {
            display: none !important;
        }
    
        .student-custom-course-section > .module-card-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-bottom: 10px;
        }
    
        .student-custom-course-section .module-card {
            min-height: 92px;
            border-radius: 10px;
            background: #f5f8fc;
            box-shadow: none;
        }
    
        .student-custom-course-section .module-card:hover,
        .student-custom-course-section .module-card:focus-visible {
            background: #eaf1ff;
        }
    
        .student-custom-course-section .module-card.is-active {
            border: 2px solid var(--primary-blue);
            background: #edf3fb;
        }
    
        .student-course-editor-level-page > .module-breadcrumb {
            margin-bottom: 8px;
            color: var(--primary-blue);
            font-size: 1.05rem;
            font-weight: 700;
        }
    
        .student-course-editor-item-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 7px;
        }
    
        .student-course-editor-item-row {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 58px;
            padding: 9px 12px;
            border: 1px solid #e1e7ef;
            border-radius: 9px;
            background: #fff;
        }
    
        .student-course-editor-item-icon {
            display: grid;
            width: 28px;
            flex: 0 0 28px;
            place-items: center;
            color: var(--primary-blue);
        }
    
        .student-course-editor-item-title {
            min-width: 0;
            flex: 1;
            color: #26364b;
            font-weight: 600;
            overflow-wrap: anywhere;
        }
    
        .student-course-editor-item-status {
            color: #1a7f4b;
            font-size: 0.88rem;
            font-weight: 700;
            white-space: nowrap;
        }
    
        .student-course-editor-item-status:not(.is-done) {
            color: #64748b;
        }
    
        .student-course-editor-item-action {
            min-width: 86px;
            min-height: 42px;
            padding: 8px 14px;
            border: 1px solid #d8e1ed;
            border-radius: 8px;
            background: #f7f9fc;
            color: var(--primary-blue);
            font-weight: 700;
            text-align: center;
            white-space: nowrap;
        }
    
        .student-course-editor-item-action:hover,
        .student-course-editor-item-action:focus-visible {
            border-color: var(--primary-blue);
            background: #edf3fb;
        }
    
        .student-course-editor-item-row.is-quiz {
            border-color: #d8e1ed;
            background: #f7f9fc;
        }
    
        .unit-status {
            margin-top: 6px;
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
        }
    
        .unit-status.is-active {
            color: #b45309;
        }
    
        .unit-status.is-done {
            color: #1a7f4b;
        }
    
        .course-catalog-card {
            display: flex;
            min-width: 0;
            min-height: 94px;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            padding: 14px;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            color: inherit;
            text-align: left;
            box-shadow: var(--surface-shadow);
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }
    
        .course-catalog-card:hover,
        .course-catalog-card:focus-visible {
            border-color: var(--primary-blue);
            background: var(--soft-blue);
            outline: none;
        }
    
        .course-catalog-card strong {
            overflow: hidden;
            max-width: 100%;
            color: var(--primary-blue);
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    
        .course-catalog-card span {
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    
        .course-progress {
            display: block;
            width: 100%;
            margin-top: 8px;
        }
    
        .course-progress-track {
            display: block;
            width: 100%;
            height: 6px;
            overflow: hidden;
            border-radius: 4px;
            background: #e6ebf1;
        }
    
        .course-progress-fill {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: var(--primary-blue);
            transition: width 0.2s ease;
        }
    
        .course-progress-label {
            display: block;
            margin-top: 3px;
            color: var(--text-muted);
            font-size: 0.78rem;
        }
    
        .student-course-reader-view[hidden] {
            display: none;
        }

        .student-course-reader-view > .course-detail-back,
        .student-course-reader-view > .course-detail-header,
        .student-course-reader-view > .course-detail-tabs,
        .student-course-reader-view > .course-detail-content {
            display: none;
        }

        .course-detail-back {
            margin-bottom: 12px;
            padding: 8px 12px;
            border: 1px solid #dfe5ed;
            border-radius: 8px;
            background: #fff;
            color: var(--primary-blue);
        }
    
        .course-detail-header {
            margin-bottom: 14px;
            padding: 16px;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            box-shadow: var(--surface-shadow);
        }

        .course-detail-header h2 {
            margin: 0;
            color: var(--primary-blue);
            font-size: 1.2rem;
        }
    
        .course-detail-header p {
            margin: 2px 0 0;
            color: var(--text-muted);
            font-size: 0.88rem;
        }
    
        .course-detail-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
            border-bottom: 1px solid #e6ebf1;
        }
    
        .course-detail-tab {
            padding: 9px 14px;
            border: 0;
            border-bottom: 3px solid transparent;
            background: transparent;
            color: var(--text-muted);
            font-weight: 600;
        }
    
        .course-detail-tab[aria-selected="true"] {
            border-bottom-color: var(--accent-yellow);
            color: var(--primary-blue);
        }
    
        .course-detail-content {
            padding: 0 12px;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            box-shadow: var(--surface-shadow);
        }

        .student-course-reader-view.is-lesson-open {
            padding: 16px;
            border: 1px solid var(--surface-border);
            border-radius: 12px;
            background: #fff;
            box-shadow: var(--surface-shadow);
        }
    
        .student-course-reader {
            padding: 20px;
            border: 1px solid var(--surface-border);
            border-radius: 10px;
            background: var(--light-bg);
        }
    
        .course-lesson-screen {
            display: grid;
            gap: 14px;
        }
    
        .student-course-reader-heading {
            margin-bottom: 14px;
        }
    
        .student-course-reader-heading-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }
    
        .student-course-reader-back {
            min-height: 40px;
            min-width: 0;
            flex: 1 1 auto;
            padding: 8px 14px;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            color: var(--primary-blue);
            font-weight: 700;
        }
    
        .student-course-reader-fullscreen {
            display: inline-flex;
            min-height: 40px;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 12px;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            color: var(--primary-blue);
            font-weight: 700;
        }
    
        .student-course-reader-back:hover,
        .student-course-reader-back:focus-visible,
        .student-course-reader-fullscreen:hover,
        .student-course-reader-fullscreen:focus-visible {
            border-color: var(--primary-blue);
            background: var(--soft-blue);
            outline: none;
        }
    
        .student-course-reader-fullscreen:focus-visible,
        .student-course-reader-back:focus-visible,
        .student-course-reader-action:focus-visible {
            outline: 2px solid var(--accent-yellow);
            outline-offset: 2px;
        }
    
        body.student-course-reader-fullscreen-open {
            overflow: hidden;
        }
    
        .student-course-reader.is-fullscreen {
            position: fixed;
            z-index: 2000;
            inset: 0;
            display: block;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            overflow-y: auto;
            padding: max(14px, env(safe-area-inset-top)) max(14px, env(safe-area-inset-right)) max(14px, env(safe-area-inset-bottom)) max(14px, env(safe-area-inset-left));
            border: 0;
            border-radius: 0;
            background: var(--light-bg);
            box-shadow: none;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }
    
        .student-course-reader.is-fullscreen .course-lesson-screen {
            min-height: 100%;
            align-content: start;
        }
    
        .student-course-reader.is-fullscreen .student-course-reader-actions {
            position: sticky;
            z-index: 2;
            bottom: 0;
            margin: 8px -4px 0;
            padding: 10px 4px max(10px, env(safe-area-inset-bottom));
            border-top: 1px solid var(--surface-border);
            background: var(--light-bg);
        }
    
        .student-course-reader-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-bottom: 4px;
            color: var(--text-muted);
            font-size: 0.9rem;
        }
    
        .student-course-reader-heading h1 {
            margin: 0;
            color: var(--primary-blue);
            font-size: clamp(1.25rem, 2.4vw, 1.65rem);
            font-weight: 700;
            overflow-wrap: anywhere;
        }
    
        .unit-topic-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
    
        .unit-topic-row {
            display: flex;
            width: 100%;
            min-height: 46px;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border: 1px solid var(--surface-border);
            border-radius: 10px;
            background: #fff;
            color: inherit;
            text-align: left;
            text-decoration: none;
        }
    
        button.unit-topic-row:hover,
        a.unit-topic-row:hover,
        button.unit-topic-row:focus-visible {
            border-color: var(--primary-blue);
            outline: none;
        }
    
        .unit-topic-row.is-next {
            border-color: var(--primary-blue);
            border-width: 2px;
        }
    
        .unit-topic-row.is-locked {
            background: #f4f6f9;
            color: var(--text-muted);
        }
    
        .unit-topic-mark {
            width: 18px;
            flex: 0 0 18px;
            color: var(--primary-blue);
            text-align: center;
        }
    
        .unit-topic-row.is-locked .unit-topic-mark {
            color: #b45309;
        }
    
        .unit-quiz-hint {
            margin: 10px 0 0;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    
        .course-topic-button {
            display: flex;
            width: 100%;
            min-height: 42px;
            align-items: center;
            gap: 9px;
            padding: 8px 0;
            border: 0;
            border-bottom: 1px solid #e6ebf1;
            background: transparent;
            color: #222;
            text-align: left;
        }
    
        .course-topic-item:last-child .course-topic-button {
            border-bottom: 0;
        }
    
        .course-topic-button[aria-expanded="true"] .course-topic-title {
            color: var(--primary-blue);
            font-weight: 700;
        }
    
        .course-topic-icon {
            display: inline-flex;
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--primary-blue);
            border-radius: 50%;
            color: var(--primary-blue);
            font-size: 0.6rem;
        }
    
        .course-topic-title {
            min-width: 0;
            flex: 1;
        }
    
        .course-topic-state {
            padding: 3px 8px;
            border-radius: 999px;
            background: var(--soft-blue);
            color: var(--primary-blue);
            font-size: 0.75rem;
            white-space: nowrap;
        }
    
        .course-topic-state.is-first {
            background: var(--accent-yellow);
            color: #222;
        }
    
        .course-topic-state.is-completed {
            background: #d1e7dd;
            color: #0f5132;
        }
    
        .course-detail-panel[hidden] {
            display: none;
        }
    
        .course-lesson-reader[hidden],
        .course-lesson-screen[hidden] {
            display: none;
        }
    
        .course-lesson-stage {
            position: relative;
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border: 1px solid var(--surface-border);
            border-radius: 10px;
            background: var(--soft-blue);
        }
    
        .course-lesson-stage > img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
    
        .course-lesson-stage > iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            background: #fff;
        }
    
        .course-lesson-pdf-viewer {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #f4f6f8;
        }
    
        .course-lesson-pdf-canvas-area {
            display: flex;
            min-height: 0;
            flex: 1 1 auto;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 12px 58px 4px;
        }
    
        .course-lesson-pdf-canvas-area canvas {
            display: block;
            max-width: 100%;
            max-height: 100%;
            background: #fff;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.18);
        }
    
        .course-lesson-pdf-controls {
            display: flex;
            min-height: 48px;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 5px 58px 8px;
            color: var(--primary-blue);
        }
    
        .course-lesson-pdf-controls button {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border: 1px solid var(--surface-border);
            border-radius: 50%;
            background: #fff;
            color: inherit;
        }
    
        .course-lesson-pdf-controls button:disabled {
            cursor: not-allowed;
            opacity: 0.45;
        }

        .course-lesson-pdf-controls .course-lesson-pdf-fullscreen-counter {
            display: none;
        }

        .course-lesson-pdf-fullscreen-close,
        .course-lesson-pdf-rotate-hint {
            display: none;
        }
    
        .course-lesson-pdf-page-status {
            min-width: 96px;
            color: #334155;
            font-size: 0.85rem;
            text-align: center;
        }
    
        .course-lesson-pdf-error {
            position: absolute;
            z-index: 1;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background: rgba(255, 255, 255, 0.96);
            color: #842029;
            text-align: center;
        }
    
        .course-lesson-pdf-error[hidden] {
            display: none;
        }
    
        .course-lesson-cover-placeholder {
            display: flex;
            width: 100%;
            height: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 24px 72px;
            color: var(--primary-blue);
            text-align: center;
        }
    
        .course-lesson-cover-placeholder i {
            font-size: 1.8rem;
        }
    
        .course-lesson-description {
            margin-top: 12px;
            padding: 16px;
            border: 1px solid var(--surface-border);
            border-radius: 10px;
            background: #fff;
            color: #222;
            line-height: 1.7;
            white-space: pre-wrap;
        }
    
        .course-lesson-copy {
            display: flex;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 24px 72px;
            color: #222;
            line-height: 1.7;
            white-space: pre-wrap;
        }
    
        .course-lesson-video-options {
            display: grid;
            width: 100%;
            height: 100%;
            align-content: center;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr));
            gap: 14px;
            overflow: hidden;
            padding: 16px 72px;
        }
    
        .course-lesson-video-choice {
            overflow: hidden;
            padding: 0;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            color: var(--primary-blue);
            text-align: left;
        }
    
        .course-lesson-video-thumb {
            position: relative;
            display: block;
            overflow: hidden;
            aspect-ratio: 16 / 9;
            background: #111;
        }
    
        .course-lesson-video-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    
        .course-lesson-video-play {
            position: absolute;
            top: 50%;
            left: 50%;
            display: grid;
            width: 52px;
            height: 52px;
            place-items: center;
            border-radius: 50%;
            background: var(--primary-blue);
            color: #fff;
            font-size: 1.3rem;
            transform: translate(-50%, -50%);
        }
    
        .course-lesson-video-title {
            display: block;
            padding: 10px 12px;
            font-weight: 600;
        }
    
        .course-lesson-video-player {
            position: relative;
            flex: 1 1 100%;
            min-width: 0;
            width: 100%;
            height: auto;
            min-height: 0;
            aspect-ratio: 16 / 9;
        }
    
        .course-lesson-video-player iframe {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            background: #111;
        }
    
        .course-lesson-video-options[hidden],
        .course-lesson-video-player[hidden] {
            display: none;
        }
    
        .course-lesson-empty-state {
            display: flex;
            width: 100%;
            height: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 24px 72px;
            color: var(--text-muted);
            text-align: center;
        }
    
        .course-lesson-pdf-action {
            display: inline-flex;
            min-width: 42px;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 8px;
        }
    
        .course-lesson-meta {
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    
        .student-course-reader-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 14px;
        }
    
        .student-course-reader-action {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border: 1px solid #d8e1ed;
            border-radius: 8px;
            background: #fff;
            color: var(--primary-blue);
            font-weight: 700;
            cursor: pointer;
        }
    
        .student-course-reader-action:hover,
        .student-course-reader-action:focus-visible {
            border-color: var(--primary-blue);
            background: var(--soft-blue);
            outline: none;
        }
    
        .student-course-reader-action.is-next {
            margin-left: auto;
        }
    
        .student-course-reader-action.is-done.is-complete {
            background: var(--soft-blue);
        }
    
        .student-course-reader-action:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }
    
        @media (max-width: 640px) {
            .course-lesson-copy {
                padding: 16px 52px;
                font-size: 0.9rem;
            }
    
            .student-course-reader-action {
                padding: 7px 10px;
                font-size: 0.85rem;
            }
    
            .course-lesson-pdf-card {
                height: 75vh;
                min-height: 420px;
            }
        }
    
        .course-detail-panel {
            padding: 14px 0;
        }
    
        .course-detail-empty {
            margin: 0;
            padding: 16px 0;
            color: var(--text-muted);
        }
    
        @media (max-width: 640px) {
            .course-catalog-grid,
            .module-card-grid {
                grid-template-columns: 1fr;
            }
    
            .course-detail-tab {
                padding-inline: 9px;
                font-size: 0.9rem;
            }
        }
    
        .course-content-tab {
            padding: 0 0 10px;
            border: 0;
            border-bottom: 3px solid transparent;
            background: transparent;
            color: var(--text-muted);
            font-weight: 600;
        }
    
        .course-content-tab.active {
            border-bottom-color: var(--accent-yellow);
            color: var(--primary-blue);
        }
    
        .course-content-search {
            position: relative;
            margin-bottom: 18px;
        }
    
        .course-content-search input {
            width: 100%;
            padding: 10px 36px 10px 12px;
            border: 1px solid #dfe5ed;
            border-radius: 9px;
            color: #222;
            font-size: 0.85rem;
        }
    
        .course-content-search i {
            position: absolute;
            top: 50%;
            right: 12px;
            color: var(--text-muted);
            transform: translateY(-50%);
        }
    
        .course-module-accordion {
            border: 1px solid #e7ebf1;
            border-radius: 10px;
            margin-bottom: 10px;
            overflow: hidden;
        }
    
        .course-module-accordion summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 13px;
            background: #fff;
            color: var(--primary-blue);
            cursor: pointer;
            font-size: 0.88rem;
            font-weight: 700;
            list-style: none;
        }
    
        .course-module-accordion summary::-webkit-details-marker {
            display: none;
        }
    
        .course-module-accordion[open] summary {
            background: var(--soft-blue);
        }
    
        .course-module-accordion summary::after {
            content: '\f078';
            color: var(--accent-yellow);
            font-family: 'Font Awesome 6 Free';
            font-size: 0.75rem;
            font-weight: 900;
        }
    
        .course-module-accordion[open] summary::after {
            content: '\f077';
        }
    
        .course-module-heading-copy {
            min-width: 0;
        }
    
        .course-module-heading-copy small {
            display: block;
            color: var(--text-muted);
            font-size: 0.74rem;
            font-weight: 400;
            margin-top: 3px;
        }
    
        .course-module-progress {
            height: 4px;
            margin: 0 13px 11px;
            overflow: hidden;
            border-radius: 4px;
            background: #e6ebf1;
        }
    
        .course-module-progress span {
            display: block;
            width: 100%;
            height: 100%;
            background: var(--accent-yellow);
        }
    
        .course-topics {
            margin: 0 13px 13px 20px;
            border-left: 2px solid #dfe5ed;
            padding: 0 0 0 14px;
        }
    
        .course-topics li {
            position: relative;
            margin: 0;
            padding: 9px 0;
        }
    
        .course-topics li::before {
            position: absolute;
            top: 17px;
            left: -14px;
            width: 10px;
            height: 1px;
            background: #dfe5ed;
            content: '';
        }
    
        .course-topic-row {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
    
        .course-topic-check {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            flex: 0 0 20px;
            border-radius: 50%;
            background: var(--accent-yellow);
            color: var(--primary-blue);
            font-size: 0.7rem;
        }
    
        .course-topic-counter {
            margin-left: auto;
            color: var(--text-muted);
            font-size: 0.75rem;
            white-space: nowrap;
        }
    
        .course-topics a.active {
            font-weight: 700;
        }
    
        .reader-fab {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 10;
            width: 52px;
            height: 52px;
            border: 0;
            border-radius: 50%;
            background: var(--primary-blue);
            box-shadow: 0 8px 22px rgba(0,0,0,0.2);
            color: #fff;
            font-size: 1.2rem;
        }
    
        .reader-fab:hover {
            background: #002b5e;
        }
    
        .course-content-summary {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 22px;
        }
    
        .course-module {
            border-top: 1px solid #edf0f4;
            padding: 16px 0;
        }
    
        .course-module:first-of-type {
            border-top: 0;
        }
    
        .course-module-heading {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: var(--primary-blue);
            font-weight: 700;
        }
    
        .course-module-heading span {
            color: var(--text-muted);
            font-size: 0.8rem;
            font-weight: 400;
            white-space: nowrap;
        }
    
        .course-module p {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin: 5px 0 0;
        }
    
        .course-topics {
            border-left: 3px solid var(--accent-yellow);
            list-style: none;
            margin: 14px 0 0 4px;
            padding: 0 0 0 16px;
        }
    
        .course-topics li {
            margin: 14px 0;
        }
    
        .course-topics a {
            color: #222;
            text-decoration: none;
            font-size: 0.9rem;
        }
    
        .course-topics a:hover {
            color: var(--primary-blue);
            text-decoration: underline;
        }
    
        .course-topic-meta {
            display: block;
            color: var(--text-muted);
            font-size: 0.75rem;
            margin-top: 3px;
        }
    
        .modules-title,
        .section-title {
            color: var(--primary-blue);
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
        }
    
        .module-card {
            background: #fff;
            border-radius: 20px;
            margin-bottom: 30px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
    
        .module-card:hover {
            transform: translateY(-5px);
        }
    
        .module-header {
            background: var(--primary-blue);
            color: #fff;
            padding: 20px;
            text-align: center;
        }
    
        .module-title {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
        }
    
        .module-body {
            padding: 25px;
            text-align: center;
        }
    
        .module-viewer {
            margin-top: 20px;
            border: 1px solid #dfe7f2;
            border-radius: 18px;
            overflow: hidden;
            background: #f8fbff;
            text-align: left;
        }
    
        .module-viewer summary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 12px;
            padding: 10px 16px;
            border-radius: 999px;
            background: var(--primary-blue);
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            list-style: none;
        }
    
        .module-viewer summary::-webkit-details-marker {
            display: none;
        }
    
        .module-viewer summary::before {
            content: '\f1c1';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
        }
    
        .module-viewer[open] summary {
            background: #002b5e;
        }
    
        .module-viewer iframe {
            display: block;
            width: 100%;
            height: 620px;
            border: 0;
            background: #fff;
        }
    
        .progress {
            height: 12px;
            border-radius: 10px;
            overflow: hidden;
            background: #ddd;
            margin-top: 15px;
        }
    
        .progress-bar {
            background: var(--accent-yellow);
        }
    
        .module-actions,
        .tutorial-actions,
        .quiz-actions {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
    
        .btn-primary {
            background: var(--primary-blue);
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            display: inline-block;
        }
    
        .btn-primary:hover {
            background: #002b5e;
            color: #fff;
        }
    
        .btn-outline-primary {
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
        }
    
        .btn-outline-primary:hover {
            background: var(--primary-blue);
            color: #fff;
        }
    
        .tutorial-grid,
        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }
    
        .tutorial-card,
        .quiz-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            padding: 20px;
            text-align: center;
            transition: box-shadow 0.2s ease, outline-color 0.2s ease, transform 0.2s ease;
        }

        .tutorial-card.notification-target,
        .quiz-card.notification-target {
            outline: 4px solid #f4bf00;
            outline-offset: 3px;
            box-shadow: 0 0 0 8px rgba(244, 191, 0, 0.18);
            transform: translateY(-2px);
        }
    
        .tutorial-icon,
        .quiz-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: var(--soft-blue);
            color: var(--primary-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
        }
    
        .tutorial-card h4,
        .quiz-card h4 {
            color: var(--primary-blue);
            font-weight: 700;
            margin-bottom: 10px;
        }
    
        .tutorial-meta,
        .quiz-meta {
            color: var(--text-muted);
            margin-bottom: 15px;
        }
    
        footer {
            background: var(--primary-blue);
            color: #fff;
            text-align: center;
            padding: 20px;
            margin-top: 0;
        }
    
        :root {
            --light-bg: #f8f9fa;
            --soft-blue: #edf4fb;
            --text-muted: #6c757d;
            --surface-border: #e9ecef;
            --surface-shadow: 0 2px 12px rgba(0, 43, 94, 0.06);
        }
    
        body {
            color: #1b2024;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            line-height: 1.5;
        }
    
        .page-container:has(.student-dashboard-shell) {
            display: flex;
            flex: 1 0 auto;
            flex-direction: column;
            background: var(--light-bg);
        }
    
        .student-dashboard-shell {
            width: 100%;
            min-height: max(0px, calc(100vh - 148px));
            align-items: stretch;
            background: var(--light-bg);
        }
    
        .student-dashboard-shell > .sidebar {
            position: relative;
            top: auto;
            align-self: stretch;
            flex: 0 0 260px;
            border-radius: 0;
            box-shadow: none;
        }
    
        .dashboard-container {
            min-width: 0;
            align-self: stretch;
            padding: 28px 32px;
            border-radius: 0;
            background: var(--light-bg);
            box-shadow: none;
        }
    
        .dashboard-header {
            border: 0;
            border-radius: 8px;
            background: var(--primary-blue);
            box-shadow: none;
            color: #fff;
            padding: 32px 36px;
            text-align: left;
        }
    
        .dashboard-header-content {
            max-width: none;
            margin: 0;
        }
    
        .dashboard-kicker {
            color: var(--accent-yellow);
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }
    
        .dashboard-title {
            color: #fff;
            font-size: 32px;
            line-height: 1.2;
        }
    
        .dashboard-header .user-greeting {
            color: rgba(255,255,255,0.86);
        }
    
        .dashboard-actions {
            justify-content: flex-start;
        }
    
        .dashboard-header .btn-primary {
            border: 1px solid #fff;
            background: #fff;
            color: var(--primary-blue);
        }
    
        .dashboard-header .btn-primary:hover {
            background: #f1f5f9;
            color: var(--primary-blue);
        }
    
        .dashboard-header .btn-outline-primary {
            border-color: rgba(255,255,255,0.8);
            color: #fff;
        }
    
        .dashboard-header .btn-outline-primary:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }
    
        .dashboard-overview {
            gap: 16px;
        }
    
        .learning-path-card,
        .quick-links-card,
        .stat-card,
        .deadline-calendar,
        .course-content-panel,
        .reader-toolbar,
        .module-card,
        .tutorial-card,
        .quiz-card {
            border-radius: 8px;
            box-shadow: var(--surface-shadow);
        }
    
        .learning-path-card,
        .quick-links-card {
            padding: 22px;
        }
    
        .learning-path-card {
            border-top-width: 4px;
        }
    
        .learning-path-item,
        .deadline-item {
            border-color: var(--surface-border);
            border-radius: 6px;
        }
    
        .learning-path-icon,
        .reader-toolbar-button,
        .tutorial-icon,
        .quiz-icon {
            border-radius: 6px;
        }
    
        .quick-link {
            border-radius: 6px;
        }
    
        .stat-card {
            padding: 20px;
            border: 1px solid var(--surface-border);
            transition: box-shadow 0.2s ease;
        }
    
        .stat-card:hover,
        .module-card:hover {
            box-shadow: 0 5px 18px rgba(0, 43, 94, 0.1);
            transform: none;
        }
    
        .deadline-calendar,
        .course-content-panel {
            border: 1px solid var(--surface-border);
            padding: 22px;
        }
    
        .module-course-layout {
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 16px;
        }
    
        .reader-toolbar {
            border: 1px solid var(--surface-border);
        }
    
        .course-module-accordion {
            border-color: var(--surface-border);
            border-radius: 6px;
        }
    
        .course-module-progress,
        .progress {
            border-radius: 4px;
        }
    
        .modules-title,
        .section-title {
            font-size: 28px;
            text-align: left;
            margin-bottom: 20px;
        }
    
        .module-card {
            border: 1px solid var(--surface-border);
            margin-bottom: 16px;
        }
    
        .module-header {
            padding: 16px 20px;
            text-align: left;
        }
    
        .module-body {
            padding: 20px;
            text-align: left;
        }
    
        .module-viewer {
            border-radius: 8px;
        }
    
        .module-viewer summary,
        .btn-primary,
        .btn-outline-primary {
            border-radius: 8px;
        }
    
        .module-actions {
            justify-content: flex-start;
        }
    
        .btn-primary:focus-visible,
        .btn-outline-primary:focus-visible,
        .quick-link:focus-visible,
        .reader-toolbar-button:focus-visible {
            outline: 3px solid rgba(0, 63, 136, 0.3);
            outline-offset: 2px;
        }
    
        .tutorial-card,
        .quiz-card {
            border: 1px solid var(--surface-border);
            padding: 20px;
            text-align: left;
        }
    
        .tutorial-icon,
        .quiz-icon {
            width: 48px;
            height: 48px;
            margin: 0 0 14px;
            font-size: 1.35rem;
        }
    
        .tutorial-card h4,
        .quiz-card h4 {
            font-size: 20px;
            line-height: 1.3;
        }
    
        .tutorial-actions,
        .quiz-actions {
            justify-content: flex-start;
        }
    
        @media (max-width: 768px) {
            .student-dashboard-shell {
                display: block;
            }

                .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }
    
            .dashboard-container {
                padding: 20px;
            }
    
            .dashboard-overview {
                grid-template-columns: 1fr;
            }
    
            .module-course-layout {
                grid-template-columns: 1fr;
            }
    
            .course-content-panel {
                position: static;
            }
    
            .module-actions,
            .tutorial-actions,
            .quiz-actions {
                flex-direction: column;
            }
        }
    
        .learning-path-item-link {
            color: inherit;
            text-decoration: none;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }
    
        .learning-path-item-link:hover {
            border-color: var(--primary-blue);
            background: var(--soft-blue);
            color: inherit;
        }
    
        .dashboard-focus-card {
            margin: 0;
            padding: 22px;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            box-shadow: var(--surface-shadow);
        }
    
        .dashboard-overview {
            grid-template-columns: minmax(0, 1.8fr) minmax(260px, 0.85fr);
            align-items: start;
            gap: 16px;
            margin-bottom: 0;
        }
    
        .dashboard-primary-column,
        .dashboard-rail {
            display: grid;
            min-width: 0;
            align-content: start;
            gap: 16px;
        }
    
        .dashboard-course-section {
            min-width: 0;
        }
    
        .dashboard-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }
    
        .dashboard-section-heading h2,
        .dashboard-rail-card h2 {
            margin: 0;
            color: var(--primary-blue);
            font-size: 1.1rem;
            font-weight: 700;
        }
    
        .dashboard-section-heading a {
            color: var(--primary-blue);
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }
    
        .dashboard-course-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
    
        .dashboard-course-card,
        .dashboard-rail-card {
            min-width: 0;
            padding: 16px;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            box-shadow: var(--surface-shadow);
        }
    
        .dashboard-course-card {
            display: block;
            color: inherit;
            text-decoration: none;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }
    
        .dashboard-course-card:hover {
            border-color: var(--primary-blue);
            background: var(--soft-blue);
            color: inherit;
        }
    
        .dashboard-course-card strong,
        .dashboard-course-card span {
            display: block;
        }
    
        .dashboard-course-card strong {
            overflow: hidden;
            color: var(--primary-blue);
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    
        .dashboard-course-card span,
        .dashboard-rail-card p {
            margin: 2px 0 0;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    
        .dashboard-rail-card h2 {
            margin-bottom: 8px;
            font-size: 1rem;
        }
    
        .dashboard-grade-value {
            display: block;
            color: var(--primary-blue);
            font-size: 1.8rem;
            font-weight: 700;
            line-height: 1.1;
        }
    
        .dashboard-mini-calendar {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 4px;
            text-align: center;
        }
    
        .dashboard-calendar-day {
            position: relative;
            display: grid;
            min-height: 42px;
            align-content: center;
            gap: 2px;
            border: 1px solid transparent;
            border-radius: 6px;
            color: #222;
            font-size: 0.82rem;
            text-decoration: none;
        }
    
        .dashboard-calendar-day span {
            color: var(--text-muted);
            font-size: 0.68rem;
        }
    
        .dashboard-calendar-day.is-today {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            font-weight: 700;
        }
    
        .dashboard-calendar-day.has-deadline::after {
            position: absolute;
            bottom: 3px;
            left: 50%;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--accent-yellow);
            content: '';
            transform: translateX(-50%);
        }
    
        .dashboard-rail-list {
            display: grid;
            gap: 8px;
        }
    
        .dashboard-rail-link {
            display: block;
            padding-top: 8px;
            border-top: 1px solid var(--surface-border);
            color: inherit;
            text-decoration: none;
        }
    
        .dashboard-rail-link:first-child {
            padding-top: 0;
            border-top: 0;
        }
    
        .dashboard-rail-link strong {
            display: block;
            color: var(--primary-blue);
            font-size: 0.9rem;
        }
    
        .dashboard-rail-link span {
            color: var(--text-muted);
            font-size: 0.78rem;
        }
    
        .dashboard-focus-card h2,
        .grades-panel h2 {
            margin: 0 0 10px;
            color: var(--primary-blue);
            font-size: 1.15rem;
            font-weight: 700;
        }
    
        .dashboard-focus-card .deadline-item {
            color: inherit;
            text-decoration: none;
        }
    
        .dashboard-focus-card .deadline-item:hover {
            border-color: var(--primary-blue);
            background: var(--soft-blue);
        }
    
        .grades-panel {
            max-width: none;
            padding: 22px;
            border: 1px solid var(--surface-border);
            border-radius: 8px;
            background: #fff;
            box-shadow: var(--surface-shadow);
        }
    
        .grades-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin: 16px 0 22px;
        }
    
        .grades-summary-item {
            padding: 14px;
            border: 1px solid var(--surface-border);
            border-radius: 6px;
        }
    
        .grades-summary-item strong {
            display: block;
            color: var(--primary-blue);
            font-size: 1.35rem;
        }
    
        .grades-summary-item span {
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    
        .student-mobile-nav {
            display: none;
        }
    
        @media (max-width: 1024px) {
            .dashboard-overview {
                grid-template-columns: 1fr;
            }
    
            .student-dashboard-shell {
                position: relative;
            }
    
            .student-dashboard-shell:not(.sidebar-open) > .sidebar {
                display: none;
            }
    
            .student-dashboard-shell.sidebar-open > .sidebar {
                position: absolute;
                z-index: 1040;
                top: 0;
                left: 0;
                display: block;
                width: min(280px, 85vw);
                height: calc(100vh - 60px);
                overflow-y: auto;
                box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            }
    
            .dashboard-container {
                padding: 18px 16px 92px;
            }
    
            .student-mobile-nav {
                position: fixed;
                z-index: 1030;
                right: 0;
                bottom: 0;
                left: 0;
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                border-top: 1px solid var(--surface-border);
                background: #fff;
                box-shadow: 0 -3px 14px rgba(0,43,94,0.08);
            }
    
            .student-mobile-nav a {
                display: flex;
                min-height: 58px;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                color: var(--text-muted);
                font-size: 0.68rem;
                text-decoration: none;
            }
    
            .student-mobile-nav a i {
                font-size: 1.05rem;
            }
    
            .student-mobile-nav a.active {
                color: var(--primary-blue);
                font-weight: 700;
            }
    
            .grades-summary {
                grid-template-columns: 1fr;
            }
        }
    
        @media (max-width: 600px) {
            .student-dashboard-shell,
            .dashboard-container,
            .student-panel,
            .course-detail-content {
                min-width: 0;
                max-width: 100%;
            }
    
            .dashboard-container {
                padding: 14px 12px calc(82px + env(safe-area-inset-bottom, 0px));
            }
    
            .dashboard-header {
                margin-bottom: 18px;
                padding: 22px 18px;
            }
    
            .dashboard-title {
                font-size: clamp(1.45rem, 7vw, 1.8rem);
                overflow-wrap: anywhere;
            }
    
            .dashboard-actions > .btn {
                min-height: 44px;
            }
    
            .dashboard-focus-card,
            .dashboard-course-card,
            .dashboard-rail-card,
            .grades-panel,
            .deadline-calendar,
            .course-content-panel {
                padding: 16px;
            }
    
            .dashboard-overview,
            .dashboard-course-grid,
            .course-catalog-grid,
            .module-card-grid,
            .tutorial-grid,
            .quiz-grid {
                grid-template-columns: minmax(0, 1fr);
            }
    
            .student-competency-jumps {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
    
            .student-competency-jumps a {
                padding: 8px 10px;
                font-size: 0.82rem;
                text-align: center;
            }
    
            .course-content-tabs,
            .course-detail-tabs {
                max-width: 100%;
                overflow-x: auto;
                overscroll-behavior-x: contain;
                scrollbar-width: thin;
                touch-action: pan-x;
            }
    
            .course-content-tabs > *,
            .course-detail-tabs > * {
                flex: 0 0 auto;
            }
    
            .course-detail-content {
                padding: 0 8px;
            }
    
            .unit-topic-row {
                align-items: flex-start;
                gap: 8px;
                padding: 10px;
            }
    
            .course-topic-state {
                max-width: 42%;
                white-space: normal;
                text-align: right;
                overflow-wrap: anywhere;
            }
    
            .course-lesson-stage {
                height: min(max(220px, 60vw), 52vh);
                height: min(max(220px, 60vw), 52svh);
                min-height: 180px;
                aspect-ratio: auto;
            }
    
            .course-lesson-pdf-canvas-area {
                padding: 8px 42px 2px;
            }
    
            .course-lesson-pdf-controls {
                gap: 8px;
                padding: 4px 8px 8px;
            }
    
            .course-lesson-pdf-controls button {
                width: 44px;
                height: 44px;
            }
    
            .course-lesson-copy {
                display: block;
                overflow-y: auto;
                padding: 18px 48px;
                -webkit-overflow-scrolling: touch;
            }
    
            .course-lesson-empty-state,
            .course-lesson-video-options {
                padding-right: 48px;
                padding-left: 48px;
            }
    
            .student-course-reader-view.is-lesson-open {
                padding: 10px;
            }
    
            .student-course-reader {
                padding: 12px;
            }
    
            .student-course-reader.is-fullscreen {
                padding: max(10px, env(safe-area-inset-top)) max(10px, env(safe-area-inset-right)) max(10px, env(safe-area-inset-bottom)) max(10px, env(safe-area-inset-left));
            }
    
            .student-course-reader.is-fullscreen .course-lesson-stage {
                height: clamp(220px, 48svh, 560px);
                min-height: 220px;
                aspect-ratio: auto;
            }
    
            .student-course-reader-heading-actions {
                flex-wrap: wrap;
            }
    
            .student-course-reader-back {
                flex-basis: 100%;
                text-align: left;
            }
    
            .student-course-reader-fullscreen {
                margin-left: auto;
                min-height: 40px;
                padding: 7px 10px;
                font-size: 0.86rem;
            }
    
            .student-course-reader-actions {
                gap: 7px;
            }
    
            .student-course-reader-action {
                min-height: 42px;
                padding: 8px 10px;
                font-size: 0.9rem;
            }
    
            .deadline-item {
                flex-wrap: wrap;
                align-items: flex-start;
                gap: 10px;
            }
    
            .deadline-date {
                min-width: 52px;
            }
    
            .deadline-details {
                min-width: 0;
                flex: 1 1 calc(100% - 64px);
                overflow-wrap: anywhere;
            }
    
            .deadline-item > .ms-auto {
                max-width: 100%;
                margin-left: auto !important;
                white-space: normal !important;
                overflow-wrap: anywhere;
                text-align: right;
            }
    
            .grades-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
    
            .grades-summary-item {
                min-width: 0;
                padding: 10px;
                overflow-wrap: anywhere;
            }
    
            .student-mobile-nav {
                padding-bottom: env(safe-area-inset-bottom, 0px);
            }
    
            .student-mobile-nav a {
                min-width: 0;
                min-height: 62px;
                padding: 5px 2px;
                font-size: 0.68rem;
                line-height: 1.15;
                text-align: center;
            }
    
            .student-mobile-nav a span {
                max-width: 100%;
                overflow-wrap: anywhere;
            }
    
            .student-mobile-nav a:focus-visible,
            .course-lesson-pdf-controls button:focus-visible,
            .student-course-reader-action:focus-visible {
                outline: 3px solid rgba(0, 63, 136, 0.35);
                outline-offset: 2px;
            }
    
            .student-panel input:not([type="checkbox"]):not([type="radio"]),
            .student-panel select,
            .student-panel textarea {
                font-size: 16px;
            }
    
            .module-card:hover {
                transform: none;
            }
    
            .course-lesson-pdf-card {
                height: auto;
                min-height: 0;
            }
    
            .dashboard-course-grid {
                gap: 10px;
            }
        }
    
        @media (max-width: 360px) {
            .dashboard-container {
                padding-right: 10px;
                padding-left: 10px;
            }
    
            .dashboard-focus-card,
            .dashboard-course-card,
            .dashboard-rail-card,
            .grades-panel,
            .deadline-calendar {
                padding: 13px;
            }
    
            .student-mobile-nav a {
                font-size: 0.62rem;
            }
    
            .course-lesson-pdf-canvas-area {
                padding-right: 38px;
                padding-left: 38px;
            }
    
            .course-lesson-copy {
                padding-right: 42px;
                padding-left: 42px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .student-mobile-nav {
                display: none;
            }

            .dashboard-container {
                padding-bottom: 18px;
            }
        }
    
        @media (max-width: 600px) {
            .dashboard-actions > .btn,
            .student-course-reader-action {
                min-height: 40px;
                padding: 7px 11px;
                font-size: 0.88rem;
            }
    
            .student-course-editor-qualification-tabs {
                gap: 6px;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding: 0 2px 5px;
                overscroll-behavior-x: contain;
                scrollbar-width: thin;
                -webkit-overflow-scrolling: touch;
            }
    
            .student-course-editor-qualification-tabs button {
                min-height: 40px;
                flex: 0 0 auto;
                padding: 7px 11px;
                font-size: 0.86rem;
                white-space: nowrap;
            }
    
            .student-course-editor-qualification-card,
            .student-course-editor-level-card,
            .student-course-editor-intro-level {
                gap: 6px;
                padding: 12px;
            }
    
            .student-course-editor-qualification-card strong,
            .student-course-editor-level-card strong,
            .student-course-editor-intro-level strong {
                font-size: 0.98rem;
                overflow-wrap: anywhere;
            }
    
            .student-course-editor-item-action {
                min-width: 76px;
                min-height: 40px;
                padding: 7px 10px;
                font-size: 0.86rem;
            }
        }
    
        @media (max-width: 380px) {
            .student-course-editor-qualification-card,
            .student-course-editor-level-card,
            .student-course-editor-intro-level {
                padding: 10px;
            }
    
            .student-course-editor-qualification-grid,
            .student-custom-course-section > .module-card-grid {
                gap: 8px;
            }
        }

        .course-lesson-pdf-viewer:fullscreen {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: #000;
            color: #fff;
            cursor: none;
        }

        .course-lesson-pdf-viewer:fullscreen.is-pdf-controls-visible {
            cursor: default;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-canvas-area {
            position: absolute;
            inset: 0;
            padding: 0;
            background: #000;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-canvas-area canvas {
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            box-shadow: none;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-controls {
            position: absolute;
            z-index: 3;
            inset: 0;
            min-height: 0;
            justify-content: initial;
            padding: 0;
            pointer-events: none;
            opacity: 1;
            transition: opacity .2s ease;
        }

        .course-lesson-pdf-viewer:fullscreen:not(.is-pdf-controls-visible) .course-lesson-pdf-controls {
            pointer-events: none;
            opacity: 0;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-controls button {
            position: absolute;
            top: 50%;
            width: 56px;
            height: 56px;
            transform: translateY(-50%);
            border: 0;
            background: rgba(40, 40, 40, .88);
            color: #fff;
            font-size: 1.2rem;
            pointer-events: auto;
        }

        .course-lesson-pdf-viewer:fullscreen [data-pdf-previous] {
            left: 20px;
        }

        .course-lesson-pdf-viewer:fullscreen [data-pdf-next] {
            right: 20px;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-page-status {
            display: none;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-fullscreen-counter {
            position: absolute;
            right: auto;
            bottom: 16px;
            left: 50%;
            display: block;
            width: auto;
            height: auto;
            transform: translateX(-50%);
            padding: 6px 10px;
            border-radius: 6px;
            background: rgba(0, 0, 0, .55);
            color: #fff;
            font-size: .9rem;
            font-weight: 700;
            pointer-events: none;
            white-space: nowrap;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-fullscreen-close {
            position: absolute;
            z-index: 5;
            top: 16px;
            left: 20px;
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: rgba(40, 40, 40, .92);
            color: #fff;
            font-size: 1.1rem;
        }

        .course-lesson-pdf-progress {
            display: none;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-progress {
            position: absolute;
            z-index: 4;
            right: 0;
            bottom: 0;
            left: 0;
            display: block;
            height: 4px;
            background: rgba(255, 255, 255, .2);
        }

        .course-lesson-pdf-progress span {
            display: block;
            width: 0;
            height: 100%;
            background: #63b3ed;
            transition: width .2s ease;
        }

        .course-lesson-pdf-toast[hidden] {
            display: none !important;
        }

        .course-lesson-pdf-toast {
            position: absolute;
            z-index: 6;
            top: 18px;
            left: 50%;
            margin: 0;
            padding: 8px 14px;
            transform: translateX(-50%);
            border-radius: 999px;
            background: rgba(255, 255, 255, .94);
            color: #222;
            font-size: .9rem;
            pointer-events: none;
        }

        .course-lesson-pdf-viewer:fullscreen .course-lesson-pdf-rotate-hint {
            display: none;
        }

        @media (max-width: 640px), (pointer: coarse) and (max-height: 500px) {
            .student-course-reader.is-pdf-fullscreen .course-lesson-screen > :not(.course-lesson-stage) {
                display: none !important;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-stage {
                position: fixed;
                z-index: 2100;
                inset: 0;
                width: auto;
                height: auto;
                min-height: 0;
                aspect-ratio: auto;
                overflow: visible;
                border: 0;
                border-radius: 0;
                background: #000;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-viewer {
                position: absolute;
                inset: 0;
                background: #000;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-canvas-area {
                position: absolute;
                inset: 0;
                padding: max(12px, env(safe-area-inset-top)) max(12px, env(safe-area-inset-right)) max(12px, env(safe-area-inset-bottom)) max(12px, env(safe-area-inset-left));
                background: #000;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-canvas-area canvas {
                max-width: 100%;
                max-height: 100%;
                box-shadow: none;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-fullscreen-close {
                position: absolute;
                z-index: 3;
                top: max(12px, env(safe-area-inset-top));
                left: max(12px, env(safe-area-inset-left));
                display: grid;
                width: 40px;
                height: 40px;
                place-items: center;
                border: 0;
                border-radius: 50%;
                background: #262626;
                color: #fff;
                font-size: 1rem;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-controls {
                position: absolute;
                z-index: 2;
                inset: 0;
                min-height: 0;
                justify-content: initial;
                padding: 0;
                pointer-events: none;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-controls button {
                position: absolute;
                top: 50%;
                width: 48px;
                height: 48px;
                transform: translateY(-50%);
                border: 0;
                background: rgba(38, 38, 38, .9);
                color: #fff;
                font-size: 1rem;
                pointer-events: auto;
            }

            .student-course-reader.is-pdf-fullscreen [data-pdf-previous] {
                left: max(12px, env(safe-area-inset-left));
            }

            .student-course-reader.is-pdf-fullscreen [data-pdf-next] {
                right: max(12px, env(safe-area-inset-right));
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-page-status {
                position: absolute;
                top: max(18px, env(safe-area-inset-top));
                right: max(18px, env(safe-area-inset-right));
                min-width: 0;
                color: #fff;
                font-weight: 700;
                text-shadow: 0 1px 3px #000;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-rotate-hint {
                position: absolute;
                z-index: 2;
                right: 12px;
                bottom: max(16px, env(safe-area-inset-bottom));
                left: 12px;
                display: block;
                width: fit-content;
                margin: 0 auto;
                padding: 5px 12px;
                border-radius: 999px;
                background: #f1f1f1;
                color: #222;
                font-size: .8rem;
                line-height: 1.2;
            }

            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-error {
                position: absolute;
            }
        }

        @media (max-width: 640px) and (orientation: portrait), (pointer: coarse) and (max-height: 500px) and (orientation: portrait) {
            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-controls button,
            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-page-status {
                display: none;
            }
        }

        @media (max-width: 640px) and (orientation: landscape), (pointer: coarse) and (max-height: 500px) and (orientation: landscape) {
            .student-course-reader.is-pdf-fullscreen .course-lesson-pdf-rotate-hint {
                display: none;
            }
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --light-bg: #090b0f;
            --soft-blue: #17233a;
            --text-muted: #aebbd0;
            --surface-border: #2a303a;
            --surface-shadow: 0 6px 24px rgba(0, 0, 0, .22);
        }

        html[data-theme="dark"] body {
            background: #090b0f !important;
            color: #e9edf5;
        }

        html[data-theme="dark"] body:has(.student-dashboard-shell) .navbar,
        html[data-theme="dark"] body:has(.student-dashboard-shell) footer {
            background: #111318;
            border-color: #242a33;
        }

        html[data-theme="dark"] .student-dashboard-shell,
        html[data-theme="dark"] .dashboard-container,
        html[data-theme="dark"] .page-container:has(.student-dashboard-shell) {
            background: #090b0f;
        }

        html[data-theme="dark"] .student-dashboard-shell > .sidebar {
            background: #111318;
            border-right: 1px solid #232832;
        }

        html[data-theme="dark"] .sidebar-nav a,
        html[data-theme="dark"] .sidebar .btn-link {
            color: #d5dae3;
        }

        html[data-theme="dark"] .sidebar-nav a:hover,
        html[data-theme="dark"] .sidebar-nav .active {
            background: #1c2230;
            border-left-color: #ffd60a;
            color: #8dbdff;
        }

        html[data-theme="dark"] .dashboard-header {
            background: linear-gradient(135deg, #173b7c 0%, #1e3f83 100%);
            box-shadow: none;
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

        html[data-theme="dark"] .learning-path-card,
        html[data-theme="dark"] .quick-links-card,
        html[data-theme="dark"] .stat-card,
        html[data-theme="dark"] .deadline-calendar,
        html[data-theme="dark"] .course-content-panel,
        html[data-theme="dark"] .reader-toolbar,
        html[data-theme="dark"] .module-card,
        html[data-theme="dark"] .tutorial-card,
        html[data-theme="dark"] .quiz-card,
        html[data-theme="dark"] .dashboard-focus-card,
        html[data-theme="dark"] .dashboard-course-card,
        html[data-theme="dark"] .dashboard-rail-card,
        html[data-theme="dark"] .grades-panel,
        html[data-theme="dark"] .grades-summary-item,
        html[data-theme="dark"] .learning-path-item,
        html[data-theme="dark"] .deadline-item,
        html[data-theme="dark"] .quick-link,
        html[data-theme="dark"] .course-module-accordion,
        html[data-theme="dark"] .student-course-reader,
        html[data-theme="dark"] .student-course-editor-qualification-card,
        html[data-theme="dark"] .student-course-editor-level-card,
        html[data-theme="dark"] .student-course-editor-intro-level,
        html[data-theme="dark"] .module-intro-bar,
        html[data-theme="dark"] .reader-toolbar-button,
        html[data-theme="dark"] .student-competency-jumps a,
        html[data-theme="dark"] .student-course-editor-qualification-tabs button,
        html[data-theme="dark"] .student-course-editor-item-row,
        html[data-theme="dark"] .course-catalog-card,
        html[data-theme="dark"] .course-detail-back,
        html[data-theme="dark"] .course-detail-header,
        html[data-theme="dark"] .course-detail-content,
        html[data-theme="dark"] .student-course-reader-view.is-lesson-open,
        html[data-theme="dark"] .student-course-reader-back,
        html[data-theme="dark"] .student-course-reader-fullscreen,
        html[data-theme="dark"] .unit-topic-row,
        html[data-theme="dark"] .course-lesson-description,
        html[data-theme="dark"] .course-lesson-video-choice,
        html[data-theme="dark"] .student-course-reader-action,
        html[data-theme="dark"] .course-module-accordion summary {
            border-color: #2a303a;
            background: #15181e;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .18);
            color: #e9edf5;
        }

        html[data-theme="dark"] .dashboard-focus-card h2,
        html[data-theme="dark"] .dashboard-section-heading h2,
        html[data-theme="dark"] .dashboard-section-heading a,
        html[data-theme="dark"] .dashboard-rail-card h2,
        html[data-theme="dark"] .dashboard-grade-value,
        html[data-theme="dark"] .dashboard-course-card strong,
        html[data-theme="dark"] .dashboard-rail-link strong,
        html[data-theme="dark"] .deadline-details strong,
        html[data-theme="dark"] .grades-panel h2,
        html[data-theme="dark"] .grades-summary-item strong,
        html[data-theme="dark"] .modules-title,
        html[data-theme="dark"] .section-title,
        html[data-theme="dark"] .module-card h3,
        html[data-theme="dark"] .tutorial-card h4,
        html[data-theme="dark"] .quiz-card h4,
        html[data-theme="dark"] .student-panel h2,
        html[data-theme="dark"] .student-panel h3,
        html[data-theme="dark"] .module-card strong,
        html[data-theme="dark"] .course-catalog-card strong,
        html[data-theme="dark"] .student-course-editor-qualification-card strong,
        html[data-theme="dark"] .student-course-editor-level-card strong,
        html[data-theme="dark"] .student-course-editor-intro-level strong,
        html[data-theme="dark"] .student-course-reader-heading h1 {
            color: #72aaff;
        }

        html[data-theme="dark"] .dashboard-course-card span,
        html[data-theme="dark"] .dashboard-rail-card p,
        html[data-theme="dark"] .dashboard-rail-link span,
        html[data-theme="dark"] .deadline-details span,
        html[data-theme="dark"] .grades-summary-item span,
        html[data-theme="dark"] .tutorial-meta,
        html[data-theme="dark"] .quiz-meta,
        html[data-theme="dark"] .module-card-meta,
        html[data-theme="dark"] .course-catalog-card span,
        html[data-theme="dark"] .student-course-editor-item-title,
        html[data-theme="dark"] .student-course-reader-meta,
        html[data-theme="dark"] .student-panel .text-muted,
        html[data-theme="dark"] .student-panel .form-text {
            color: #aebbd0 !important;
        }

        html[data-theme="dark"] .dashboard-course-card:hover,
        html[data-theme="dark"] .learning-path-item-link:hover,
        html[data-theme="dark"] .dashboard-focus-card .deadline-item:hover,
        html[data-theme="dark"] .course-catalog-card:hover,
        html[data-theme="dark"] .module-intro-bar:hover,
        html[data-theme="dark"] .unit-topic-row:hover,
        html[data-theme="dark"] .student-course-reader-action:hover {
            border-color: #3f679d;
            background: #17233a;
            color: #e9edf5;
        }

        html[data-theme="dark"] .module-card-cover,
        html[data-theme="dark"] .student-course-editor-cover,
        html[data-theme="dark"] .tutorial-icon,
        html[data-theme="dark"] .quiz-icon,
        html[data-theme="dark"] .student-custom-course-section .module-card {
            background: #1a263b;
            color: #8dbdff;
        }

        html[data-theme="dark"] .student-course-editor-qualification-tabs button {
            color: #8dbdff;
        }

        html[data-theme="dark"] .student-course-editor-qualification-tabs button.is-active,
        html[data-theme="dark"] .student-course-editor-qualification-tabs button:hover,
        html[data-theme="dark"] .student-course-editor-qualification-tabs button:focus-visible {
            border-color: #2d69bc;
            background: #214f91;
            color: #fff;
        }

        html[data-theme="dark"] .student-course-editor-item-action:not(.is-disabled) {
            border-color: #0d6efd;
            background: #0d6efd;
            color: #fff;
            text-decoration: none;
        }

        html[data-theme="dark"] .student-course-editor-item-action:not(.is-disabled):hover,
        html[data-theme="dark"] .student-course-editor-item-action:not(.is-disabled):focus-visible {
            border-color: #0b5ed7;
            background: #0b5ed7;
            color: #fff;
        }

        html[data-theme="dark"] .unit-topic-row.is-locked {
            background: #11151c;
            color: #aebbd0;
        }

        html[data-theme="dark"] .dashboard-calendar-day {
            color: #dce3ed;
        }

        html[data-theme="dark"] .dashboard-calendar-day span {
            color: #aebbd0;
        }

        html[data-theme="dark"] .dashboard-calendar-day.is-today {
            border-color: #ffd60a;
            color: #ffe04b;
        }

        html[data-theme="dark"] .course-progress-track,
        html[data-theme="dark"] .course-module-progress,
        html[data-theme="dark"] .progress {
            background: #2a303a;
        }

        html[data-theme="dark"] .course-progress-fill,
        html[data-theme="dark"] .progress-bar {
            background: #ffd60a;
        }

        html[data-theme="dark"] .student-mobile-nav {
            border-top-color: #2a303a;
            background: #111318;
            box-shadow: 0 -4px 18px rgba(0, 0, 0, .3);
        }

        html[data-theme="dark"] .student-mobile-nav a {
            color: #aebbd0;
        }

        html[data-theme="dark"] .student-mobile-nav a.active {
            color: #72aaff;
        }

        html[data-theme="dark"] .student-panel .form-control,
        html[data-theme="dark"] .student-panel .form-select,
        html[data-theme="dark"] .student-panel textarea {
            border-color: #38414f;
            background: #101319;
            color: #eef1f6;
        }

        html[data-theme="dark"] .student-panel .table {
            --bs-table-bg: #15181e;
            --bs-table-color: #e9edf5;
            --bs-table-border-color: #2a303a;
            --bs-table-striped-bg: #192028;
            --bs-table-hover-bg: #1b2738;
        }

        html[data-theme="dark"] #profile .form-label,
        html[data-theme="dark"] #profile h3,
        html[data-theme="dark"] #profile strong {
            color: #72aaff;
        }

        html[data-theme="dark"] #profile .form-control-plaintext,
        html[data-theme="dark"] #profile p,
        html[data-theme="dark"] #profile .text-muted,
        html[data-theme="dark"] #profile .form-text {
            color: #aebbd0 !important;
        }

        html[data-theme="dark"] .header-notification-menu {
            border-color: #2f3743;
            background: #15181e;
            box-shadow: 0 12px 34px rgba(0, 0, 0, .42);
        }

        html[data-theme="dark"] .header-notification-menu h2 {
            color: #72aaff;
        }

        html[data-theme="dark"] .header-notification-menu a,
        html[data-theme="dark"] .header-notification-menu p {
            color: #dce3ed;
        }

        html[data-theme="dark"] .header-notification-menu a:hover {
            background: #1c293d;
            color: #8dbdff;
        }

    </style>
@endpush

@section('content')
    @yield('student-dashboard-content')
@endsection
