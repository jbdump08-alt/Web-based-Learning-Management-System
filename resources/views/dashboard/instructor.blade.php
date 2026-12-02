@extends('layouts.app')

@section('title', 'Instructor Dashboard')

@push('styles')
<style>
    :root {
        --primary-blue: #003B8E;
        --accent-yellow: #ffd60a;
        --light-bg: #F5F7FB;
        --danger: #dc3545;
        --warning: #fff3cd;
        --success: #28a745;
        --soft-blue: #EAF1FF;
    }

    body {
        margin: 0;
        background: var(--light-bg);
        background-image: none !important;
        font-family: Arial, sans-serif;
    }

    .instructor-dashboard-shell {
        width: 100%;
        min-width: 0;
        display: flex;
        min-height: auto;
        background-image: none !important;
        box-sizing: border-box;
    }

    .instructor-dashboard-shell:not(.is-ready) [data-instructor-section] {
        display: none !important;
    }

    .instructor-dashboard-shell > .dashboard-container,
    .instructor-dashboard-shell > .sidebar {
        min-width: 0;
        box-sizing: border-box;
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

    .sidebar-nav a,
    .sidebar-nav button {
        display: block;
        width: 100%;
        min-height: 44px;
        color: #fff;
        text-decoration: none;
        padding: 15px 25px;
        transition: 0.3s;
        font-weight: 500;
        background: transparent;
        border: none;
        text-align: left;
    }

    .sidebar-nav a:hover,
    .sidebar-nav .active,
    .sidebar-nav button:hover {
        background: rgba(255,255,255,0.15);
        border-left: 5px solid var(--accent-yellow);
    }

    .sidebar-icon {
        margin-right: 10px;
    }

    .dashboard-container {
        flex: 1;
        width: 100%;
        padding: 30px;
        min-height: auto;
        min-width: 0;
        overflow-x: clip;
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

    .teaching-overview {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(240px, 0.65fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .teaching-card,
    .teaching-quick-links {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .teaching-card {
        border-top: 6px solid var(--primary-blue);
    }

    .teaching-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 18px;
    }

    .teaching-card-heading h2,
    .teaching-quick-links h2 {
        color: var(--primary-blue);
        font-size: 1.2rem;
        margin: 0;
    }

    .teaching-card-heading a {
        color: var(--primary-blue);
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
    }

    .teaching-card-heading a:hover {
        text-decoration: underline;
    }

    .teaching-content-list {
        display: grid;
        gap: 12px;
    }

    .teaching-content-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 13px;
        border: 1px solid #e9ecef;
        border-radius: 12px;
    }

    .teaching-content-icon {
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

    .teaching-content-item strong {
        display: block;
        color: #222;
    }

    .teaching-content-item span {
        display: block;
        color: #666;
        font-size: 0.85rem;
        margin-top: 3px;
    }

    .teaching-quick-links {
        background: var(--primary-blue);
    }

    .teaching-quick-links h2,
    .teaching-quick-links p {
        color: #fff;
    }

    .teaching-quick-links p {
        font-size: 0.9rem;
        margin: 8px 0 18px;
        opacity: 0.9;
    }

    .teaching-quick-link {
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

    .teaching-quick-link:hover {
        background: rgba(255,255,255,0.12);
        color: #fff;
    }

    .dashboard-title {
        color: var(--primary-blue);
        font-weight: 700;
        margin: 0;
    }

    .user-greeting {
        color: #666;
        margin: 10px 0 0;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
        border-left: 6px solid var(--primary-blue);
    }

    .stat-card.success { border-left-color: var(--success); }
    .stat-card.warning { border-left-color: #fd7e14; }
    .stat-card.danger { border-left-color: var(--danger); }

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
        color: #666;
    }

    .section-heading {
        color: var(--primary-blue);
        margin: 2rem 0 1.5rem;
        font-weight: 700;
    }

    .module-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        margin-bottom: 30px;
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
    }

    .module-body {
        padding: 25px;
    }

    .instructor-profile-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
    }

    .instructor-profile-card .module-header {
        padding: 16px 24px;
        text-align: left;
    }

    .instructor-profile-card .module-body {
        text-align: left;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--primary-blue);
        font-weight: 600;
    }

    .form-control {
        display: block;
        width: 100%;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        border: 2px solid #e0e0e0;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: var(--accent-yellow);
        box-shadow: 0 0 0 0.2rem rgba(255, 214, 10, 0.2);
        outline: none;
    }

    .upload-area {
        border: 2px dashed #d1d8e0;
        border-radius: 12px;
        padding: 2rem 1rem;
        text-align: center;
        background: #fafcff;
        cursor: pointer;
    }

    .upload-icon {
        font-size: 2rem;
        color: var(--primary-blue);
        margin-bottom: 0.5rem;
    }

    .upload-text {
        margin: 0;
        color: #555;
        font-weight: 500;
    }

    .upload-hint {
        margin-top: 0.3rem;
        color: #888;
        font-size: 0.9rem;
    }

    .youtube-dropzone {
        border: 2px dashed #d1d8e0;
        border-radius: 12px;
        padding: 1rem;
        background: #fafcff;
        transition: 0.2s;
    }

    .youtube-dropzone.is-dragging {
        border-color: var(--primary-blue);
        background: var(--soft-blue);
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

    .btn-secondary {
        background: #6c757d;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-blue);
        color: var(--primary-blue);
        background: #fff;
        padding: 10px 20px;
        border-radius: 10px;
        margin-right: 10px;
    }

    .btn-outline-primary:hover {
        background: var(--primary-blue);
        color: #fff;
    }

    .btn-warning {
        background: #f4b942;
        border: none;
        color: #fff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 0.9rem 0.75rem;
        border-bottom: 1px solid #e9ecef;
        text-align: left;
    }

    th {
        color: #4f5d78;
        font-weight: 700;
    }

    .progress {
        height: 20px;
        border-radius: 10px;
        background: #e9ecef;
        overflow: hidden;
    }

    .progress-bar {
        background: linear-gradient(90deg, var(--accent-yellow), #ffb300);
    }

    .progress-batch-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .progress-batch-card,
    .progress-student-card {
        min-width: 0;
        padding: 14px;
        border: 1px solid #dfe5ed;
        border-radius: 10px;
        background: #fff;
    }

    .progress-batch-card {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .progress-batch-heading,
    .progress-student-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .progress-batch-heading h5,
    .progress-student-heading strong {
        margin: 0;
        color: var(--primary-blue);
    }

    .progress-batch-detail[hidden] {
        display: none;
    }

    .progress-batch-detail {
        margin-top: 16px;
        padding: 16px;
        border: 1px solid #dfe5ed;
        border-radius: 12px;
        background: #f8fbff;
    }

    .progress-student-list,
    .progress-attempt-list,
    .progress-question-list {
        display: grid;
        gap: 10px;
        margin-top: 12px;
    }

    .progress-student-card {
        padding: 12px;
    }

    .progress-student-answers[hidden] {
        display: none;
    }

    .progress-student-answers-toggle {
        margin-top: 0.75rem;
    }

    .progress-quiz-card {
        min-width: 0;
        padding: 12px;
        border: 1px solid #dfe5ed;
        border-radius: 12px;
        background: #f8fbff;
    }

    .progress-quiz-heading,
    .progress-attempt-detail summary,
    .progress-question-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .progress-quiz-heading h6 {
        margin: 0;
        color: var(--primary-blue);
    }

    .progress-attempt-detail {
        min-width: 0;
        border: 1px solid #dfe5ed;
        border-radius: 10px;
        background: #fff;
        overflow: hidden;
    }

    .progress-attempt-detail summary {
        padding: 10px 12px;
        cursor: pointer;
        background: #fff;
    }

    .progress-attempt-detail[open] summary {
        border-bottom: 1px solid #e8edf3;
    }

    .progress-question-list {
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 0;
    }

    .progress-question-answer {
        min-width: 0;
        padding: 10px 12px;
        border-bottom: 1px solid #edf1f5;
    }

    .progress-question-answer:last-child {
        border-bottom: 0;
    }

    .progress-question-heading {
        align-items: flex-start;
        margin-bottom: 6px;
    }

    .progress-question-heading strong {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .progress-question-response {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px 16px;
    }

    .progress-question-response > div {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    @media (max-width: 600px) {
        .progress-quiz-heading,
        .progress-attempt-detail summary {
            align-items: flex-start;
            flex-direction: column;
        }

        .progress-question-response {
            grid-template-columns: 1fr;
        }
    }

    .progress-empty {
        grid-column: 1 / -1;
        padding: 18px;
        border: 1px dashed #b8c7d8;
        border-radius: 10px;
        color: #666;
        text-align: center;
    }

    @media (max-width: 900px) {
        .progress-batch-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .progress-batch-grid {
            grid-template-columns: 1fr;
        }

        .progress-batch-heading,
        .progress-student-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    .badge {
        display: inline-block;
        padding: 0.35rem 0.7rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-active {
        background: #d4edda;
        color: #155724;
    }

    .quiz-builder-card .module-body {
        padding: 0;
    }

    .quiz-builder-card {
        border-radius: 14px;
    }

    .quiz-builder-card .module-header {
        display: none;
    }

    .quiz-builder-grid {
        padding: 1.5rem;
    }

    .quiz-builder-toolbar {
        margin-bottom: 1.25rem;
    }

    .quiz-builder-toolbar strong {
        display: block;
        color: var(--primary-blue);
        font-size: 1.4rem;
    }

    .quiz-builder-toolbar p {
        margin: 0.2rem 0 0;
        color: #64748b;
    }

    .quiz-rules-card {
        margin-bottom: 1.5rem;
        padding: 1rem 1.15rem;
        border: 1px solid #dfe5ed;
        border-radius: 12px;
        background: #f7f9fc;
    }

    .quiz-rules-card h5 {
        margin-bottom: 0.75rem;
        font-size: 1rem;
        font-weight: 700;
    }

    .quiz-rule-control {
        margin-bottom: 0.85rem;
    }

    .quiz-rule-control:last-of-type {
        margin-bottom: 0.6rem;
    }

    .quiz-rule-label {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 0.25rem;
        color: #4b6380;
    }

    .quiz-rules-card input[type="range"] {
        width: 100%;
        accent-color: var(--primary-blue);
    }

    .quiz-rules-card p {
        margin: 0;
        color: #64748b;
        font-size: 0.9rem;
    }

    .quiz-questions-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .quiz-questions-heading h5 {
        margin: 0;
        color: var(--primary-blue);
        font-weight: 700;
    }

    .quiz-question-list {
        display: grid;
        gap: 0.8rem;
    }

    .quiz-question-block {
        padding: 1rem;
        border: 1px solid #dfe5ed;
        border-radius: 12px;
        background: #f7f9fc;
    }

    .quiz-question-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .quiz-question-heading strong {
        font-size: 1rem;
    }

    .quiz-question-field {
        margin-bottom: 0.55rem;
    }

    .quiz-question-field label {
        display: block;
        margin-bottom: 0.22rem;
        color: #4b6380;
        font-size: 0.9rem;
    }

    .quiz-question-block .form-control {
        min-height: 42px;
        border-radius: 8px;
    }

    .quiz-question-block textarea.form-control {
        min-height: 72px;
        resize: vertical;
    }

    .quiz-question-type-options[hidden] {
        display: none;
    }

    .quiz-question-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        margin-top: 0.85rem;
    }

    .quiz-question-actions button {
        position: relative;
        z-index: 1;
        pointer-events: auto;
        cursor: pointer;
    }

    .quiz-question-actions small {
        color: #64748b;
    }

    .quiz-question-status {
        flex-basis: 100%;
        min-height: 1.25em;
        color: #334155;
    }

    .quiz-settings {
        margin-top: 1rem;
        border-top: 1px solid #ddd;
        padding-top: 0.75rem;
    }

    .quiz-settings summary {
        color: #333;
        cursor: pointer;
        font-weight: 600;
    }

    .quiz-settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 1rem;
        margin-top: 0.75rem;
    }

    .quiz-settings-grid .form-group {
        margin-bottom: 0.75rem;
    }

    .quiz-prerequisites {
        grid-column: 1 / -1;
        min-width: 0;
        margin: 0 0 0.75rem;
        padding: 0.75rem;
        border: 1px solid #dfe5ed;
        border-radius: 8px;
    }

    .quiz-prerequisites legend {
        float: none;
        width: auto;
        margin-bottom: 0.25rem;
        font-size: 1rem;
        font-weight: 600;
    }

    .quiz-prerequisite-group {
        max-height: 180px;
        overflow-y: auto;
        margin-top: 0.5rem;
        padding: 0.6rem;
        border-radius: 6px;
        background: #f7f9fc;
    }

    .quiz-prerequisite-group label {
        margin-top: 0.35rem;
    }

    .quiz-editor-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 1rem;
    }

    .quiz-access-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) repeat(3, minmax(120px, 150px));
        align-items: center;
        gap: 1.25rem;
        padding: 1.25rem 0;
        border-bottom: 1px solid #dee2e6;
    }

    .quiz-access-info {
        min-width: 0;
    }

    .quiz-access-actions {
        display: contents;
    }

    .quiz-access-actions > * {
        width: 100%;
        margin: 0;
    }

    .quiz-access-actions .btn {
        min-height: 48px;
        white-space: nowrap;
    }

    @media (max-width: 576px) {
        .quiz-settings-grid {
            grid-template-columns: 1fr;
        }

        .quiz-question-heading {
            align-items: flex-start;
        }

        .quiz-builder-grid {
            padding: 1rem;
        }
    }

    @media (max-width: 800px) {
        .quiz-access-row {
            grid-template-columns: minmax(0, 1fr) repeat(3, minmax(0, 1fr));
            gap: 0.65rem;
        }

        .quiz-access-info {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 480px) {
        .quiz-access-row {
            grid-template-columns: 1fr;
        }

        .quiz-access-info {
            grid-column: auto;
        }
    }

    footer {
        background: var(--primary-blue);
        color: #fff;
        text-align: center;
        padding: 20px;
    }

    /* Course Reader — mirrors the "My Modules" reader design from the student dashboard */
    .modules-title {
        color: var(--primary-blue);
        text-align: center;
        margin-bottom: 30px;
        font-weight: 700;
    }

    .instructor-courses-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .instructor-course-catalog {
        display: block;
    }

    .instructor-course-catalog [data-instructor-module-list][hidden],
    .instructor-module-page[hidden] {
        display: none;
    }

    .instructor-course-catalog .module-intro-bar {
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

    .instructor-course-catalog .module-intro-percent {
        color: #1a7f4b;
        font-weight: 700;
    }

    .bartending-introduction-link {
        margin: -6px 0 14px;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--primary-blue);
        font-size: 0.9rem;
        font-weight: 600;
        text-align: left;
    }

    .bartending-introduction-link:hover,
    .bartending-introduction-link:focus-visible {
        text-decoration: underline;
    }

    .instructor-course-catalog .module-card-grid,
    .instructor-course-catalog .course-catalog-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    #course-editor .overview-label[contenteditable="true"] {
        outline: 2px dashed var(--accent-yellow);
        outline-offset: 2px;
        background: var(--soft-blue);
        cursor: text;
    }

    #course-editor .module-list-add-intro-bar {
        display: none;
        width: 100%;
        margin: 0 0 14px;
        padding: 10px 14px;
        border: 1px dashed var(--primary-blue);
        border-radius: 10px;
        background: #fff;
        color: var(--primary-blue);
        text-align: left;
        font-weight: 600;
    }

    .instructor-course-catalog .module-card,
    .instructor-course-catalog .course-catalog-card {
        display: flex;
        min-width: 0;
        flex-direction: column;
        align-items: flex-start;
        padding: 14px;
        border: 1px solid var(--surface-border);
        border-radius: 10px;
        background: #fff;
        color: inherit;
        text-align: left;
        box-shadow: var(--surface-shadow);
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    #course-editor.is-edit-mode .instructor-course-catalog .module-list-add-module {
        display: flex;
        min-height: 160px;
        align-items: center;
        justify-content: center;
        border-style: dashed;
        border-color: var(--primary-blue);
        color: var(--primary-blue);
        text-align: center;
        text-decoration: none;
    }

    #course-editor.is-edit-mode .module-list-add-intro-bar {
        display: block;
    }

    .instructor-course-catalog .module-card {
        gap: 6px;
    }

    #course-editor .bartending-course-section .module-overview-add-grid .module-list-add-module {
        color: var(--primary-blue);
        text-decoration: none;
    }

    #course-editor .bartending-course-section .module-overview-add-grid .module-list-add-module strong {
        width: 100%;
        text-align: center;
        text-decoration: none;
    }

    #course-editor .bartending-course-section .bartending-module-page .module-list-add-module {
        min-height: 94px;
        justify-content: center;
        border-radius: 8px;
        color: var(--primary-blue);
        text-decoration: none;
    }

    #course-editor .bartending-course-section .bartending-module-page .module-list-add-module:hover,
    #course-editor .bartending-course-section .bartending-module-page .module-list-add-module:focus-visible {
        border-color: var(--primary-blue);
        background: var(--soft-blue);
    }

    #course-editor .bartending-course-section .bartending-module-page .bartending-add-icon {
        color: var(--primary-blue);
        font-size: 1.2rem;
    }

    .instructor-course-catalog .module-card:hover,
    .instructor-course-catalog .module-card:focus-visible,
    .instructor-course-catalog .module-intro-bar:hover,
    .instructor-course-catalog .module-intro-bar:focus-visible,
    .instructor-course-catalog .course-catalog-card:hover,
    .instructor-course-catalog .course-catalog-card:focus-visible {
        border-color: var(--primary-blue);
        background: var(--soft-blue);
        outline: none;
    }

    .instructor-course-catalog .module-card-cover {
        display: grid;
        width: 100%;
        aspect-ratio: 16 / 7;
        place-items: center;
        border-radius: 8px;
        background: var(--soft-blue);
        color: var(--primary-blue);
        font-size: 1.6rem;
    }

    .instructor-course-catalog .module-card strong,
    .instructor-course-catalog .course-catalog-card strong {
        color: var(--primary-blue);
    }

    .instructor-course-catalog .module-card-meta,
    .instructor-course-catalog .course-catalog-card span {
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .instructor-course-catalog .course-progress-track,
    .instructor-course-catalog .instructor-course-progress-track {
        display: block;
        width: 100%;
        height: 6px;
        overflow: hidden;
        border-radius: 4px;
        background: #e6ebf1;
    }

    .instructor-course-catalog .course-progress-fill,
    .instructor-course-catalog .instructor-course-progress-fill {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: var(--primary-blue);
    }

    .instructor-module-page {
        padding-top: 4px;
    }

    .instructor-course-catalog .module-breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 12px;
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .instructor-course-catalog .module-breadcrumb button {
        padding: 0;
        border: 0;
        background: none;
        color: var(--primary-blue);
        font-weight: 600;
    }

    .instructor-course-catalog .course-catalog-card {
        min-height: 94px;
        justify-content: center;
        border-radius: 8px;
    }

    .instructor-course-catalog .course-catalog-card strong {
        overflow: hidden;
        max-width: 100%;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .instructor-course-catalog .course-progress {
        display: block;
        width: 100%;
        margin-top: 8px;
    }

    .instructor-course-catalog .course-progress-label {
        margin-top: 3px;
    }

    .instructor-course-catalog .unit-status {
        margin-top: 6px;
        font-weight: 600;
    }

    .instructor-course-catalog .unit-status.is-active {
        color: #b45309;
    }

    .instructor-course-catalog .unit-status.is-done {
        color: #1a7f4b;
    }

    .instructor-course-catalog .module-breadcrumb button {
        display: inline-flex;
        min-height: 34px;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border: 1px solid var(--surface-border);
        border-radius: 8px;
        background: #fff;
        cursor: pointer;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .instructor-course-catalog .module-breadcrumb button:hover,
    .instructor-course-catalog .module-breadcrumb button:focus-visible {
        border-color: var(--primary-blue);
        background: var(--soft-blue);
        outline: none;
    }

    .instructor-competency-jumps {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }

    .instructor-competency-jumps a {
        padding: 7px 12px;
        border: 1px solid var(--surface-border);
        border-radius: 999px;
        background: #fff;
        color: var(--primary-blue);
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
    }

    .instructor-competency-jumps a:hover,
    .instructor-competency-jumps a:focus-visible {
        border-color: var(--primary-blue);
        background: var(--soft-blue);
    }

    .instructor-competency-section {
        margin-bottom: 18px;
        scroll-margin-top: 20px;
    }

    .instructor-competency-toggle {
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

    .instructor-competency-number {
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

    .instructor-competency-summary {
        display: flex;
        min-width: 0;
        flex-direction: column;
    }

    .instructor-competency-summary strong {
        font-size: 1rem;
    }

    .instructor-competency-summary span {
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .instructor-competency-chevron {
        margin-left: auto;
        transition: transform 0.2s ease;
    }

    .instructor-competency-toggle[aria-expanded="true"] .instructor-competency-chevron {
        transform: rotate(180deg);
    }

    .instructor-competency-courses {
        padding-top: 12px;
    }

    .instructor-competency-courses[hidden] {
        display: none;
    }

    .instructor-competency-empty {
        grid-column: 1 / -1;
        padding: 22px 16px;
        border: 1px dashed #b8c7d8;
        border-radius: 10px;
        color: var(--text-muted);
        text-align: center;
    }

    .instructor-course-card,
    .instructor-course-detail-header,
    .instructor-lesson-content {
        min-width: 0;
        padding: 16px;
        border: 1px solid var(--surface-border);
        border-radius: 8px;
        background: #fff;
        box-shadow: var(--surface-shadow);
    }

    .instructor-course-card {
        display: flex;
        min-height: 104px;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        color: inherit;
        text-align: left;
    }

    .instructor-course-card:hover,
    .instructor-course-card:focus-visible {
        border-color: var(--primary-blue);
        background: var(--soft-blue);
        outline: none;
    }

    .instructor-course-card strong,
    .instructor-course-card span {
        display: block;
    }

    .instructor-course-card strong,
    .instructor-course-detail-header h2,
    .instructor-lesson-content h3 {
        color: var(--primary-blue);
    }

    .instructor-course-card span,
    .instructor-course-detail-header p,
    .instructor-course-meta {
        margin: 2px 0 0;
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .instructor-course-progress {
        display: block;
        width: 100%;
        margin-top: 8px;
    }

    .instructor-course-progress-track {
        display: block;
        width: 100%;
        height: 6px;
        overflow: hidden;
        border-radius: 4px;
        background: #e6ebf1;
    }

    .instructor-course-progress-fill {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: var(--primary-blue);
    }

    .instructor-course-progress-label {
        display: block;
        margin-top: 3px;
        color: var(--text-muted);
        font-size: 0.78rem;
    }

    .instructor-course-detail[hidden],
    .instructor-lesson-screen[hidden],
    .instructor-course-tab-panel[hidden] {
        display: none;
    }

    .instructor-course-back {
        margin-bottom: 12px;
        padding: 8px 12px;
        border: 1px solid #dfe5ed;
        border-radius: 8px;
        background: #fff;
        color: var(--primary-blue);
        cursor: pointer;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .instructor-course-back:hover,
    .instructor-course-back:focus-visible {
        border-color: var(--primary-blue);
        background: var(--soft-blue);
        outline: none;
    }

    .instructor-course-detail-header {
        margin-bottom: 14px;
        padding: 16px;
        border: 1px solid var(--surface-border);
        border-radius: 8px;
        background: #fff;
        box-shadow: var(--surface-shadow);
    }

    .instructor-course-detail-header h2,
    .instructor-lesson-content h3 {
        margin: 0;
        font-size: 1.2rem;
    }

    .instructor-course-detail-header p {
        margin: 2px 0 0;
        color: var(--text-muted);
        font-size: 0.88rem;
    }

    .instructor-course-editor-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    #modules {
        scroll-margin-top: 24px;
    }

    #course-editor .instructor-course-editable[contenteditable="true"] {
        outline: 2px dashed var(--accent-yellow);
        outline-offset: 2px;
        background: var(--soft-blue);
        cursor: text;
    }

    .instructor-course-tab-panel {
        padding: 0;
        border: 0;
        background: transparent;
    }

    .instructor-course-content {
        padding: 12px;
        border: 1px solid var(--surface-border);
        border-radius: 8px;
        background: #fff;
        box-shadow: var(--surface-shadow);
    }

    #course-editor:not(.is-edit-mode) [data-toggle-topic-form] {
        display: none;
    }

    #course-editor:not(.is-edit-mode) [data-course-topic-form] {
        display: none;
    }

    .instructor-course-topic {
        display: flex;
        width: 100%;
        min-height: 46px;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        padding: 10px 14px;
        border: 1px solid var(--surface-border);
        border-radius: 10px;
        background: #fff;
        color: inherit;
        text-align: left;
    }

    .instructor-course-topic:hover,
    .instructor-course-topic:focus-visible {
        border-color: var(--primary-blue);
        outline: none;
    }

    .instructor-course-topic-title {
        min-width: 0;
        flex: 1;
    }

    .instructor-course-topic-state {
        padding: 3px 8px;
        border-radius: 999px;
        background: var(--soft-blue);
        color: var(--primary-blue);
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .instructor-course-topic-state.is-first {
        background: var(--accent-yellow);
        color: #222;
    }

    .instructor-course-topic-form {
        display: grid;
        gap: 10px;
        margin: 12px 0;
        padding: 14px;
        border: 1px solid var(--surface-border);
        border-radius: 8px;
        background: #fff;
    }

    .instructor-course-topic-form[hidden] {
        display: none;
    }

    .instructor-course-topic-form-fields {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(150px, 1fr) minmax(150px, 1fr);
        gap: 10px;
    }

    .instructor-course-topic-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    @media (max-width: 640px) {
        .instructor-course-topic-form-fields {
            grid-template-columns: 1fr;
        }
    }

    .instructor-course-lesson-stage {
        position: relative;
        display: flex;
        width: 100%;
        height: clamp(320px, 40vw, 720px);
        max-height: 70vh;
        overflow: hidden;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--surface-border);
        border-radius: 10px;
        background: var(--soft-blue);
    }

    @media (max-width: 640px) {
        .instructor-course-lesson-stage {
            height: clamp(220px, 60vw, 360px);
            max-height: 65vh;
        }
    }

    .instructor-course-lesson-stage iframe {
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
        background: #fff;
    }

    .instructor-course-lesson-stage-content {
        display: flex;
        width: 100%;
        height: 100%;
        min-height: 0;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .instructor-course-lesson-stage-content > img {
        display: block;
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .instructor-lesson-pdf-upload {
        position: absolute;
        z-index: 3;
        top: 12px;
        left: 12px;
        display: none;
    }

    #course-editor.is-edit-mode .instructor-lesson-pdf-upload {
        display: inline-flex;
    }

    .instructor-lesson-pdf-status {
        position: absolute;
        z-index: 3;
        bottom: 10px;
        left: 12px;
        max-width: calc(100% - 24px);
        padding: 4px 8px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.94);
        color: var(--primary-blue);
        font-size: 0.8rem;
    }

    .instructor-lesson-nav-arrow {
        position: absolute;
        z-index: 2;
        top: 50%;
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border: 0;
        border-radius: 50%;
        background: #fff;
        color: var(--primary-blue);
        transform: translateY(-50%);
    }

    .instructor-lesson-nav-prev {
        left: 16px;
    }

    .instructor-lesson-nav-next {
        right: 16px;
    }

    .instructor-lesson-content {
        width: min(760px, 100%);
        max-height: 100%;
        overflow-y: auto;
        color: #222;
        line-height: 1.7;
        white-space: pre-wrap;
    }

    @media (max-width: 640px) {
        .instructor-courses-grid {
            grid-template-columns: 1fr;
        }

        .instructor-course-catalog .module-card-grid,
        .instructor-course-catalog .course-catalog-grid {
            grid-template-columns: 1fr;
        }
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
        color: #666;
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

    .reader-add-module {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: auto;
        gap: 6px;
        padding: 0 10px;
        text-decoration: none;
        font-size: 0.78rem;
        font-weight: 600;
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

    .modules-section .module-body {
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

    #course-reader .module-course-main.is-pdf-view {
        height: 100%;
        min-height: 0;
        max-height: 100%;
        overflow: hidden;
    }

    #course-reader .module-course-layout.is-pdf-view {
        height: clamp(320px, calc(100dvh - 300px), 720px);
        max-height: calc(100dvh - 250px);
        min-height: 0;
        align-items: stretch;
        overflow: hidden;
    }

    #course-reader .module-course-layout.is-pdf-view .course-content-panel {
        height: 100%;
        min-height: 0;
        overflow: hidden;
    }

    #course-reader .module-course-main.is-pdf-view [data-reader-topic-view] {
        display: flex;
        height: 100%;
        min-height: 0;
        flex-direction: column;
        margin: 0;
        overflow: hidden;
    }

    #course-reader .module-course-main.is-pdf-view [data-reader-topic-view] .module-header,
    #course-reader .module-course-main.is-pdf-view [data-reader-topic-type],
    #course-reader .module-course-main.is-pdf-view [data-reader-topic-back] {
        display: none;
    }

    #course-reader .module-course-main.is-pdf-view [data-reader-topic-view] .module-body {
        display: flex;
        height: 100%;
        min-height: 0;
        flex: 1 1 auto;
        flex-direction: column;
        padding: 0;
        overflow: hidden;
    }

    #course-reader .module-course-main.is-pdf-view [data-reader-topic-content] {
        display: flex;
        width: 100%;
        max-width: none;
        height: 100%;
        min-height: 0;
        flex: 1 1 auto;
        margin: 0;
        padding: 0;
        overflow: hidden;
    }

    #course-reader .module-course-main.is-pdf-view .module-viewer {
        width: 100%;
        height: 100%;
        min-height: 0;
        flex: 1 1 auto;
        margin: 0;
        border: 0;
        border-radius: 0;
        background: #fff;
    }

    #course-reader .module-course-main.is-pdf-view .module-viewer iframe {
        height: 100%;
        min-height: 0;
    }

    #course-reader .module-course-main.is-pdf-view .netacad-nav-arrow {
        display: flex;
    }

    #course-reader .module-course-main.is-pdf-view .netacad-nav-prev {
        left: 0;
        right: auto;
    }

    #course-reader .module-course-main.is-pdf-view .netacad-nav-next {
        left: auto;
        right: 0;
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

    .course-content-tabs {
        display: flex;
        gap: 20px;
        border-bottom: 1px solid #e6ebf1;
        margin-bottom: 18px;
    }

    .course-content-tab {
        padding: 0 0 10px;
        border: 0;
        border-bottom: 3px solid transparent;
        background: transparent;
        color: #666;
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
        color: #666;
        transform: translateY(-50%);
    }

    .course-content-summary {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 22px;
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
        color: #666;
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
        list-style: none;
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

    .course-topic-meta {
        display: block;
        color: #666;
        font-size: 0.75rem;
        margin-top: 3px;
    }

    .course-topic-counter {
        margin-left: auto;
        color: #666;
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

    .reader-save-status {
        display: inline-block;
        margin-top: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--success);
        min-height: 1em;
    }

    .reader-save-status.is-saving {
        color: #888;
    }

    .reader-save-status.is-error {
        color: var(--danger);
    }

    /* Instructor edit-mode affordances layered on top of the copied design */
    .module-course-layout.is-edit-mode .reader-editable {
        outline: 1px dashed transparent;
        border-radius: 4px;
        transition: outline-color .15s, background .15s;
    }

    .module-course-layout.is-edit-mode .reader-editable:hover,
    .module-course-layout.is-edit-mode .reader-editable:focus {
        outline-color: var(--primary-blue);
        background: var(--soft-blue);
        cursor: text;
    }

    .module-course-layout.is-edit-mode [data-course-topic] {
        outline: 1px dashed transparent;
        border-radius: 6px;
    }

    .module-course-layout.is-edit-mode [data-course-topic]:hover {
        outline-color: var(--primary-blue);
        background: var(--soft-blue);
    }

    .reader-add-topic {
        display: none;
        align-items: center;
        gap: 6px;
        margin: 0 13px 12px 34px;
        padding: 6px 10px;
        border: 1px dashed var(--primary-blue);
        border-radius: 8px;
        background: #fff;
        color: var(--primary-blue);
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .module-course-layout.is-edit-mode .reader-add-topic {
        display: inline-flex;
    }

    .reader-topic-type,
    .reader-delete-topic {
        display: none;
    }

    .module-course-layout.is-edit-mode .reader-topic-type,
    .module-course-layout.is-edit-mode .reader-delete-topic {
        display: inline-flex;
    }

    .reader-topic-type {
        margin-top: 5px;
        border: 1px solid #dfe5ed;
        border-radius: 5px;
        padding: 2px 4px;
        color: #666;
        font-size: 0.72rem;
    }

    .reader-topic-content-type {
        display: none;
        margin-top: 5px;
        margin-left: 6px;
        border: 1px solid #dfe5ed;
        border-radius: 5px;
        padding: 2px 4px;
        color: var(--primary-blue);
        font-size: 0.72rem;
        font-weight: 600;
    }

    .module-course-layout.is-edit-mode .reader-topic-content-type {
        display: inline-flex;
    }

    .reader-topic-content {
        display: block;
        width: 100%;
        margin-top: 6px;
        border: 1px solid #dfe5ed;
        border-radius: 8px;
        padding: 8px;
        font-size: 0.8rem;
        resize: vertical;
        min-height: 70px;
    }

    .module-course-layout:not(.is-edit-mode) .reader-topic-content {
        display: none !important;
    }

    .reader-delete-topic {
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
        flex: 0 0 25px;
        margin-left: auto;
        border: 1px solid #f1b8be;
        border-radius: 5px;
        background: #fff;
        color: var(--danger);
        cursor: pointer;
    }

    /* Cisco NetAcad-style reader top bar and main content panel */
    .netacad-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
        padding: 14px 20px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .netacad-topbar-title {
        color: var(--primary-blue);
        font-weight: 700;
        font-size: 1rem;
    }

    .netacad-topbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .netacad-icon-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: 38px;
        height: 38px;
        justify-content: center;
        border: 1px solid #e0e6ee;
        border-radius: 9px;
        background: #fff;
        color: var(--primary-blue);
        font-size: 0.9rem;
    }

    .netacad-icon-btn:hover {
        background: var(--soft-blue);
        border-color: var(--primary-blue);
    }

    .netacad-lang-btn {
        width: auto;
        padding: 0 12px;
        font-weight: 700;
    }

    .netacad-close-btn {
        color: var(--danger);
        border-color: #f1b8be;
    }

    .netacad-close-btn:hover {
        background: #fdecee;
        border-color: var(--danger);
    }

    .netacad-main {
        position: relative;
    }

    .netacad-nav-arrow {
        position: absolute;
        top: 50%;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid #e0e6ee;
        border-radius: 50%;
        background: #fff;
        color: var(--primary-blue);
        box-shadow: 0 4px 14px rgba(0,0,0,0.12);
        transform: translateY(-50%);
    }

    .netacad-nav-arrow:hover {
        background: var(--soft-blue);
    }

    .netacad-nav-prev {
        left: -20px;
    }

    .netacad-nav-next {
        right: -20px;
    }

    .netacad-h1 {
        font-size: 1.7rem !important;
        line-height: 1.25;
    }

    .netacad-paragraph {
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
        font-size: 1rem;
        line-height: 1.6;
        color: #333;
    }

    /* Cisco NetAcad reference: green outline accent, scoped to the Course Reader container only */
    #course-reader {
        --reader-green: #2fa84f;
        --reader-green-dark: #1f8a3d;
        --reader-green-soft: #eaf8ec;
    }

    #course-reader .netacad-scroll-area {
        max-height: 640px;
        overflow-y: auto;
        padding-right: 4px;
    }

    #course-reader .netacad-outline-scroll {
        max-height: 640px;
        overflow-y: auto;
        padding-right: 4px;
    }

    #course-reader .module-card {
        background: #eef0f2;
        border: 0;
        border-bottom: 1px solid #dee1e5;
        border-radius: 0;
        box-shadow: none;
        margin-bottom: 0;
    }

    #course-reader .module-card:hover {
        transform: none;
    }

    #course-reader .module-card:last-child {
        border-bottom: 0;
    }

    #course-reader .module-header {
        background: transparent;
        color: #111;
        text-align: left;
        padding: 32px 32px 6px;
    }

    #course-reader .module-body {
        text-align: left;
        padding: 0 32px 32px;
    }

    #course-reader .netacad-h1 {
        color: #111;
        margin: 0;
    }

    #course-reader .netacad-paragraph {
        color: #333;
    }

    #course-reader .course-content-tab i {
        margin-right: 6px;
        color: #999;
    }

    #course-reader .course-content-tab.active {
        border-bottom-color: var(--reader-green);
        color: #1b1b1b;
    }

    #course-reader .course-content-tab.active i {
        color: var(--reader-green);
    }

    #course-reader .knowledge-check-widget {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e6ebf1;
    }

    #course-reader .knowledge-check-widget strong {
        color: #1b1b1b;
        font-size: 0.92rem;
    }

    #course-reader .knowledge-check-actions {
        display: flex;
        gap: 8px;
    }

    #course-reader .knowledge-check-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid var(--reader-green-soft);
        background: var(--reader-green-soft);
        color: var(--reader-green-dark);
    }

    #course-reader .knowledge-check-btn-outline {
        border-radius: 50%;
        background: #fff;
        border-color: var(--reader-green);
        color: var(--reader-green);
    }

    #course-reader .knowledge-check-btn:hover {
        background: var(--reader-green);
        color: #fff;
    }

    #course-reader .course-module-accordion[open] summary {
        background: var(--reader-green-soft);
    }

    #course-reader .course-module-accordion summary::after {
        color: var(--reader-green);
    }

    #course-reader .course-module-progress span {
        background: var(--reader-green);
    }

    #course-reader .course-topic-check {
        background: var(--reader-green);
        color: #fff;
    }

    #course-reader .course-topics a.active {
        color: var(--reader-green-dark);
    }

    #course-reader .netacad-nav-arrow {
        border-color: var(--reader-green);
        color: var(--reader-green);
    }

    #course-reader .netacad-nav-arrow:hover {
        background: var(--reader-green-soft);
    }

    @media (max-width: 768px) {
        .netacad-nav-arrow {
            display: none;
        }

        @media (min-width: 1025px) {
            .instructor-dashboard-shell {
                display: grid;
                grid-template-columns: 260px minmax(0, 1fr);
                align-items: stretch;
            }

            .instructor-dashboard-shell > .sidebar {
                position: sticky;
                width: 260px;
            }

            .instructor-dashboard-shell > .dashboard-container {
                width: auto;
            }
        }
    }

    @media (max-width: 992px) {
        .module-course-layout {
            grid-template-columns: 1fr;
        }

        .course-content-panel {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .instructor-dashboard-shell {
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

        #course-reader .module-course-layout.is-pdf-view {
            height: clamp(300px, calc(100dvh - 250px), 620px);
            max-height: calc(100dvh - 180px);
        }

        .teaching-overview {
            grid-template-columns: 1fr;
        }

    }

    .qualification-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin: 18px 0 24px;
    }

    .qualification-summary-card {
        display: flex;
        min-height: 170px;
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        border: 1px solid #dce6f7;
        border-radius: 14px;
        padding: 20px;
        background: #fff;
        color: #18345b;
        text-align: left;
        box-shadow: 0 6px 20px rgba(0, 59, 142, .07);
        cursor: pointer;
    }

    .instructor-dashboard-shell .btn {
        min-height: 44px;
    }

    .qualification-summary-card:hover,
    .qualification-summary-card:focus-visible {
        border-color: #003b8e;
        outline: 2px solid #003b8e;
        outline-offset: 2px;
    }

    .qualification-summary-title {
        color: #003b8e;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .qualification-summary-stats,
    .qualification-summary-progress-label {
        color: #52637a;
        font-size: .9rem;
    }

    .qualification-summary-open {
        margin-top: auto;
        color: #003b8e;
        font-weight: 700;
    }

    .instructor-course-catalog .unit-open {
        display: flex;
        width: 100%;
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
        border: 0;
        padding: 0;
        background: transparent;
        color: inherit;
        text-align: left;
        cursor: pointer;
    }

    .unit-management-actions {
        display: grid;
        width: 100%;
        gap: 8px;
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid #e3e9f2;
    }

    .unit-management-actions form {
        align-items: center;
    }

    .unit-management-actions select {
        flex: 1 1 160px;
        min-width: 0;
    }

    .module-upload-preview {
        position: sticky;
        top: 20px;
        border: 1px solid #dce6f7;
        border-radius: 12px;
        padding: 18px;
        background: #eaf1ff;
        color: #18345b;
    }

    .module-upload-preview strong,
    .module-upload-preview span {
        display: block;
        margin-top: 8px;
    }

    .instructor-upload-page {
        padding: 0;
    }

    .instructor-upload-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.95fr);
        gap: 18px;
    }

    .instructor-upload-card {
        min-width: 0;
        padding: 24px;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 14px rgba(20, 45, 80, 0.06);
    }

    .instructor-upload-step {
        margin-bottom: 14px;
    }

    .instructor-upload-step-title {
        display: block;
        margin-bottom: 8px;
        color: #26364b;
        font-weight: 700;
    }

    .instructor-upload-choices {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .instructor-upload-choice {
        min-height: 44px;
        padding: 9px 16px;
        border: 1px solid #d8e1ed;
        border-radius: 9px;
        background: #fff;
        color: var(--primary-blue);
        font-weight: 700;
        cursor: pointer;
    }

    .instructor-upload-choice:hover,
    .instructor-upload-choice:focus-visible {
        border-color: var(--primary-blue);
        outline: none;
    }

    .instructor-upload-choice.is-selected {
        border-color: var(--primary-blue);
        background: var(--primary-blue);
        color: #fff;
    }

    .instructor-upload-title {
        min-height: 52px;
        border-radius: 9px;
    }

    .instructor-upload-dropzone {
        display: flex;
        min-height: 76px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        padding: 12px;
        border: 2px dashed #9bb7e3;
        border-radius: 12px;
        background: #edf3ff;
        color: var(--primary-blue);
    }

    .instructor-upload-dropzone > i {
        display: none;
    }

    .instructor-upload-dropzone .upload-text {
        color: var(--primary-blue);
    }

    .instructor-upload-dropzone .upload-hint {
        margin: 0;
        color: #64748b;
        font-size: 0.82rem;
    }

    .instructor-upload-dropzone.is-dragging {
        border-color: var(--primary-blue);
        background: #e2ecff;
    }

    .instructor-upload-dropzone.is-invalid {
        border-color: #b42318;
        background: #fff5f5;
        color: #b42318;
    }

    .instructor-upload-dropzone.is-invalid .upload-text {
        color: #b42318;
    }

    .instructor-upload-preview {
        margin-bottom: 12px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #edf3ff;
    }

    .instructor-upload-preview strong,
    .instructor-upload-preview span {
        display: block;
    }

    .instructor-upload-preview span {
        margin-top: 4px;
        color: #334155;
    }

    .instructor-upload-submit {
        width: 100%;
        min-height: 52px;
        border: 0;
        border-radius: 9px;
        background: var(--primary-blue);
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
    }

    .instructor-upload-submit:hover,
    .instructor-upload-submit:focus-visible {
        background: #002f69;
        outline: 2px solid var(--accent-yellow);
        outline-offset: 2px;
    }

    .instructor-uploaded-modules h4 {
        margin: 0 0 12px;
        color: #26364b;
        font-size: 1rem;
        font-weight: 700;
    }

    .instructor-uploaded-module-list {
        display: grid;
        gap: 10px;
    }

    .instructor-uploaded-module {
        min-width: 0;
        padding: 10px;
        border-radius: 10px;
        background: #f3f6fa;
    }

    .instructor-uploaded-module-location {
        color: #334155;
        font-size: 0.88rem;
        overflow-wrap: anywhere;
    }

    .instructor-uploaded-module-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 6px;
    }

    .instructor-upload-small-button {
        min-height: 34px;
        padding: 5px 11px;
        border: 1px solid #c8d5e8;
        border-radius: 7px;
        background: #fff;
        color: var(--primary-blue);
        font-size: 0.86rem;
    }

    .instructor-upload-small-button:hover,
    .instructor-upload-small-button:focus-visible {
        border-color: var(--primary-blue);
        outline: none;
    }

    .instructor-upload-small-button.is-delete {
        border-color: #e3c4c4;
        color: #b42318;
    }

    .instructor-upload-empty {
        margin: 0;
        color: #64748b;
    }

    @media (max-width: 900px) {
        .instructor-upload-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 520px) {
        .instructor-upload-card {
            padding: 16px;
        }
    }

    .module-manage-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }

    .module-manage-filters select {
        min-width: 200px;
    }

    .module-manage-row[hidden] {
        display: none !important;
    }

    .progress-qualification-group {
        margin-bottom: 16px;
        padding: 16px;
        border: 1px solid #dfe5ed;
        border-radius: 12px;
        background: #fff;
    }

    .progress-qualification-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }

    .progress-qualification-heading h6 {
        margin: 0;
        color: var(--primary-blue);
        font-size: 1rem;
    }

    .progress-qualification-heading span,
    .progress-level-summary span:last-child {
        color: #64748b;
        font-size: .875rem;
    }

    .progress-level-group {
        margin-top: 8px;
        border: 1px solid #e3e9f2;
        border-radius: 8px;
        background: #f8fbff;
    }

    .progress-level-summary {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 12px;
        cursor: pointer;
        color: var(--primary-blue);
        font-weight: 700;
        list-style-position: inside;
    }

    .progress-level-group[open] .progress-level-summary {
        border-bottom: 1px solid #e3e9f2;
    }

    .qualification-progress-table {
        width: 100%;
        border-collapse: collapse;
    }

    .qualification-progress-table th,
    .qualification-progress-table td {
        border-bottom: 1px solid #e3e9f2;
        padding: 12px 10px;
        text-align: left;
        vertical-align: top;
    }

    .qualification-progress-table th {
        color: #003b8e;
    }

    .unit-view-detail {
        color: #52637a;
        font-size: .85rem;
    }

    @media (max-width: 768px) {
        .qualification-summary-grid {
            grid-template-columns: 1fr;
        }

        .qualification-progress-table-wrapper {
            overflow-x: auto;
        }
    }

    .instructor-course-qualification-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .instructor-course-qualification-card {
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

    .instructor-course-qualification-card:hover,
    .instructor-course-qualification-card:focus-visible {
        transform: translateY(-2px);
        border-color: var(--primary-blue);
        box-shadow: 0 8px 20px rgba(20, 45, 80, 0.14);
        outline: none;
    }

    .instructor-course-qualification-cover {
        display: grid;
        min-height: 96px;
        place-items: center;
        border-radius: 8px;
        background: #edf3fb;
        color: var(--primary-blue);
        font-size: 2rem;
    }

    .instructor-course-qualification-card > strong {
        color: var(--primary-blue);
        font-size: 1.05rem;
    }

    .instructor-course-qualification-card > span:not(.instructor-course-qualification-cover, .course-progress-track) {
        color: #64748b;
        font-size: 0.88rem;
    }

    .instructor-course-qualification-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }

    .instructor-course-qualification-tabs button {
        min-height: 44px;
        padding: 9px 16px;
        border: 1px solid #d8e1ed;
        border-radius: 8px;
        background: #fff;
        color: var(--primary-blue);
        font-weight: 700;
    }

    .instructor-course-qualification-tabs button.is-active,
    .instructor-course-qualification-tabs button:hover,
    .instructor-course-qualification-tabs button:focus-visible {
        border-color: var(--primary-blue);
        background: var(--primary-blue);
        color: #fff;
    }

    .instructor-course-qualification-tabs button:focus-visible {
        outline: 2px solid var(--accent-yellow);
        outline-offset: 2px;
    }

    .course-editor-custom-section[hidden],
    .instructor-course-qualification-grid[hidden] {
        display: none !important;
    }

    .course-editor-custom-section > .module-intro-bar {
        margin-bottom: 12px;
        border: 0;
        background: transparent;
        box-shadow: none;
        font-size: 1.25rem;
    }

    .course-editor-custom-section > .module-card-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        margin-bottom: 10px;
    }

    .course-editor-custom-section > .module-card-grid.module-overview-add-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    @media (max-width: 768px) {
        .course-editor-custom-section > .module-card-grid.module-overview-add-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .course-editor-custom-section > .module-card-grid.module-overview-add-grid {
            grid-template-columns: 1fr;
        }
    }

    .course-editor-custom-section .module-card {
        min-height: 92px;
        border-radius: 10px;
        background: #f5f8fc;
        box-shadow: none;
    }

    .course-editor-custom-section .module-overview-add-grid > .student-course-editor-level-card {
        align-items: stretch;
        gap: 8px;
        margin-bottom: 0;
        overflow: visible;
        padding: 16px;
        border: 1px solid #d8e1ed;
        border-radius: 10px;
        background: #f5f8fc;
        color: #334155;
        cursor: pointer;
        text-align: left;
        box-shadow: none;
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .course-editor-custom-section .module-overview-add-grid > .student-course-editor-level-card strong {
        color: var(--primary-blue);
        font-size: 1.05rem;
    }

    .course-editor-custom-section .module-overview-add-grid > .student-course-editor-level-card > span:not(.course-progress-track) {
        color: #64748b;
        font-size: 0.88rem;
    }

    .course-editor-custom-section .module-overview-add-grid > .student-course-editor-level-card:hover,
    .course-editor-custom-section .module-overview-add-grid > .student-course-editor-level-card:focus-visible,
    .course-editor-custom-section .module-overview-add-grid > .student-course-editor-level-card.is-active {
        transform: translateY(-2px);
        border-color: var(--primary-blue);
        box-shadow: 0 8px 20px rgba(20, 45, 80, 0.14);
        outline: none;
    }

    .course-editor-custom-section .module-card:hover,
    .course-editor-custom-section .module-card:focus-visible {
        background: #eaf1ff;
    }

    .course-editor-custom-section .module-card.is-active {
        border: 2px solid var(--primary-blue);
        background: #edf3fb;
    }

    .course-editor-custom-section .module-page > .module-breadcrumb {
        margin-bottom: 8px;
        color: var(--primary-blue);
        font-size: 1.05rem;
        font-weight: 700;
    }

    .course-editor-custom-section .instructor-module-page {
        margin-top: 0;
        padding: 10px;
        border: 1px solid #d8e1ed;
        border-radius: 12px;
        background: #f7f9fc;
    }

    .course-editor-custom-section .module-unit-grid {
        grid-template-columns: 1fr;
        gap: 7px;
    }

    .instructor-course-editor-item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 58px;
        padding: 9px 12px;
        border: 1px solid #e1e7ef;
        border-radius: 9px;
        background: #fff;
    }

    .instructor-course-editor-item-icon {
        display: grid;
        width: 28px;
        flex: 0 0 28px;
        place-items: center;
        color: var(--primary-blue);
    }

    .instructor-course-editor-item-title {
        min-width: 0;
        flex: 1;
        color: #26364b;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .instructor-course-editor-item-status {
        color: #1a7f4b;
        font-size: 0.88rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .instructor-course-editor-item-action {
        min-width: 86px;
        min-height: 42px;
        padding: 8px 14px;
        border: 1px solid #d8e1ed;
        border-radius: 8px;
        background: #f7f9fc;
        color: var(--primary-blue);
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        white-space: nowrap;
    }

    .instructor-course-editor-item-action:hover,
    .instructor-course-editor-item-action:focus-visible {
        border-color: var(--primary-blue);
        background: #edf3fb;
        color: var(--primary-blue);
        text-decoration: none;
    }

    .instructor-course-editor-item-row.is-quiz {
        border-color: #d8e1ed;
        background: #f7f9fc;
    }

    .instructor-mobile-nav {
        display: none;
    }

    .course-editor-custom-section .unit-open {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 4px 14px;
        padding: 4px;
    }

    .course-editor-custom-section .unit-open > strong {
        color: #26364b;
    }

    .course-editor-custom-section .unit-open > .course-progress {
        grid-column: 1;
        margin-top: 2px;
    }

    .course-editor-custom-section .unit-open > .unit-status {
        grid-column: 2;
        grid-row: 1 / span 3;
    }

    .course-editor-custom-section .unit-open > .course-progress-label {
        grid-column: 1;
    }

    .course-editor-custom-section .unit-open::after {
        grid-column: 3;
        grid-row: 1 / span 3;
        align-self: center;
        padding: 8px 16px;
        border: 1px solid #d8e1ed;
        border-radius: 8px;
        color: var(--primary-blue);
        content: "Open";
        font-weight: 700;
    }

    @media (max-width: 900px) {
        .instructor-course-qualification-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .instructor-course-qualification-grid,
        .course-editor-custom-section > .module-card-grid {
            grid-template-columns: 1fr;
        }

        .instructor-course-qualification-tabs {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 4px;
        }

        .instructor-course-qualification-tabs button {
            flex: 0 0 auto;
            min-height: 40px;
            padding: 7px 11px;
            font-size: 0.86rem;
            white-space: nowrap;
        }

        .instructor-course-editor-actions {
            flex-wrap: wrap;
        }

        .instructor-course-editor-actions button,
        .instructor-course-editor-actions a,
        .instructor-course-back,
        .instructor-course-editor-item-action {
            min-height: 40px;
            padding: 7px 10px;
            font-size: 0.86rem;
        }

        .instructor-upload-choice {
            min-height: 40px;
            padding: 8px 10px;
            font-size: 0.88rem;
            overflow-wrap: anywhere;
        }

        .instructor-course-editor-item-row {
            flex-wrap: wrap;
        }

        .instructor-course-editor-item-title {
            flex-basis: calc(100% - 44px);
        }

        .instructor-course-editor-item-status {
            margin-left: 40px;
        }
    }

    @media (max-width: 1024px) {
        .page-container:has(.instructor-dashboard-shell) {
            display: flex;
            flex: 1 0 auto;
            flex-direction: column;
            background: var(--light-bg);
        }

        .instructor-dashboard-shell {
            position: relative;
            display: block;
            width: 100%;
            min-height: max(0px, calc(100vh - 148px));
            background: var(--light-bg);
        }

        .instructor-dashboard-shell:not(.sidebar-open) > .sidebar {
            display: none;
        }

        .instructor-dashboard-shell.sidebar-open > .sidebar {
            position: absolute;
            z-index: 1040;
            top: 0;
            left: 0;
            display: block;
            width: min(280px, 85vw);
            height: calc(100vh - 60px);
            overflow-y: auto;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .dashboard-container {
            min-width: 0;
            padding: 18px 16px 92px;
            background: var(--light-bg);
        }

        .instructor-mobile-nav {
            position: fixed;
            z-index: 1030;
            right: 0;
            bottom: 0;
            left: 0;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            border-top: 1px solid #e9ecef;
            background: #fff;
            box-shadow: 0 -3px 14px rgba(0, 43, 94, 0.08);
        }

        .instructor-mobile-nav a {
            display: flex;
            min-width: 0;
            min-height: 62px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            padding: 5px 2px;
            color: #666;
            font-size: 0.68rem;
            line-height: 1.15;
            text-align: center;
            text-decoration: none;
        }

        .instructor-mobile-nav a i {
            font-size: 1.05rem;
        }

        .instructor-mobile-nav a span {
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .instructor-mobile-nav a.active {
            color: var(--primary-blue);
            font-weight: 700;
        }
    }

    @media (max-width: 600px) {
        .instructor-dashboard-shell,
        .instructor-dashboard-shell > .dashboard-container,
        .instructor-panel,
        .module-card {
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

        .dashboard-header h1,
        .dashboard-header h2 {
            overflow-wrap: anywhere;
        }

        .instructor-panel,
        .module-card,
        .quiz-builder-card,
        .teaching-overview,
        .qualification-summary-card,
        .instructor-course-detail-header {
            padding: 16px;
            border-radius: 12px;
        }

        .qualification-summary-grid,
        .teaching-overview,
        .instructor-course-qualification-grid,
        .course-editor-custom-section > .module-card-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .dashboard-actions {
            gap: 8px;
        }

        .dashboard-actions > .btn,
        .instructor-dashboard-shell .btn {
            min-height: 42px;
            padding: 8px 12px;
            font-size: 0.9rem;
        }

        .instructor-panel input:not([type="checkbox"]):not([type="radio"]),
        .instructor-panel select,
        .instructor-panel textarea,
        .module-card input:not([type="checkbox"]):not([type="radio"]),
        .module-card select,
        .module-card textarea {
            max-width: 100%;
            font-size: 16px;
        }

        .instructor-mobile-nav {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
    }

    @media (min-width: 769px) and (max-width: 1024px) {
        .instructor-mobile-nav {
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

        .instructor-mobile-nav a {
            font-size: 0.62rem;
        }
    }

    html[data-theme="dark"] {
        color-scheme: dark;
        --light-bg: #090b0f;
        --soft-blue: #17233a;
        --text-muted: #aebbd0;
        --surface-border: #2a303a;
        --surface-shadow: 0 6px 24px rgba(0, 0, 0, .18);
    }

    html[data-theme="dark"] body,
    html[data-theme="dark"] .page-container:has(.instructor-dashboard-shell),
    html[data-theme="dark"] .instructor-dashboard-shell,
    html[data-theme="dark"] .instructor-dashboard-shell .dashboard-container {
        background: #090b0f !important;
        color: #e9edf5;
    }

    html[data-theme="dark"] .instructor-dashboard-shell > .sidebar {
        border-right: 1px solid #232832;
        background: #111318;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .sidebar-nav a,
    html[data-theme="dark"] .instructor-dashboard-shell .sidebar-nav button {
        color: #d5dae3;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .sidebar-nav a:hover,
    html[data-theme="dark"] .instructor-dashboard-shell .sidebar-nav .active,
    html[data-theme="dark"] .instructor-dashboard-shell .sidebar-nav button:hover {
        border-left-color: #ffd60a;
        background: #1c2230;
        color: #8dbdff;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .dashboard-header {
        background: linear-gradient(135deg, #173b7c 0%, #1e3f83 100%);
        box-shadow: none;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .dashboard-header .dashboard-title,
    html[data-theme="dark"] .instructor-dashboard-shell .dashboard-header .user-greeting {
        color: #e9edf5;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .dashboard-header .btn-primary {
        border-color: #ffd60a;
        background: #ffd60a;
        color: #17191d;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .dashboard-header .btn-primary:hover {
        border-color: #ffe04b;
        background: #ffe04b;
        color: #17191d;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .teaching-overview,
    html[data-theme="dark"] .instructor-dashboard-shell .teaching-card,
    html[data-theme="dark"] .instructor-dashboard-shell .teaching-quick-links,
    html[data-theme="dark"] .instructor-dashboard-shell .teaching-content-item,
    html[data-theme="dark"] .instructor-dashboard-shell .stat-card,
    html[data-theme="dark"] .instructor-dashboard-shell .module-card,
    html[data-theme="dark"] .instructor-dashboard-shell .instructor-panel,
    html[data-theme="dark"] .instructor-dashboard-shell .qualification-summary-card,
    html[data-theme="dark"] .instructor-dashboard-shell .instructor-course-detail-header,
    html[data-theme="dark"] .instructor-dashboard-shell .quiz-builder-card {
        border-color: #2a303a;
        background: #15181e;
        box-shadow: 0 6px 24px rgba(0, 0, 0, .18);
        color: #e9edf5;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .teaching-content-item strong {
        color: #eef1f6 !important;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .teaching-content-item span {
        color: #aebbd0 !important;
        opacity: 1;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .module-header {
        border-color: #2a303a;
        background: #11161e;
        color: #e9edf5;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .dashboard-title,
    html[data-theme="dark"] .instructor-dashboard-shell .section-heading,
    html[data-theme="dark"] .instructor-dashboard-shell .module-title,
    html[data-theme="dark"] .instructor-dashboard-shell .stat-number,
    html[data-theme="dark"] .instructor-dashboard-shell .stat-icon,
    html[data-theme="dark"] .instructor-dashboard-shell .teaching-card-heading h2,
    html[data-theme="dark"] .instructor-dashboard-shell .teaching-card-heading a,
    html[data-theme="dark"] .instructor-dashboard-shell .teaching-quick-links h2,
    html[data-theme="dark"] .instructor-dashboard-shell .qualification-summary-title,
    html[data-theme="dark"] .instructor-dashboard-shell .qualification-summary-open {
        color: #72aaff;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .user-greeting,
    html[data-theme="dark"] .instructor-dashboard-shell .stat-label,
    html[data-theme="dark"] .instructor-dashboard-shell .teaching-content-item span,
    html[data-theme="dark"] .instructor-dashboard-shell .teaching-quick-links p,
    html[data-theme="dark"] .instructor-dashboard-shell .qualification-summary-stats,
    html[data-theme="dark"] .instructor-dashboard-shell .qualification-summary-progress-label,
    html[data-theme="dark"] .instructor-dashboard-shell .text-muted,
    html[data-theme="dark"] .instructor-dashboard-shell .form-text {
        color: #aebbd0 !important;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .teaching-quick-link {
        color: #d5dae3;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .teaching-quick-link:hover {
        border-color: #72aaff;
        background: #17233a;
        color: #8dbdff;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .form-control,
    html[data-theme="dark"] .instructor-dashboard-shell .form-select,
    html[data-theme="dark"] .instructor-dashboard-shell input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
    html[data-theme="dark"] .instructor-dashboard-shell select,
    html[data-theme="dark"] .instructor-dashboard-shell textarea {
        border-color: #38414f;
        background: #101319;
        color: #eef1f6;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .btn-outline-primary {
        border-color: #0d6efd;
        background: #0d6efd;
        color: #fff;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .btn-outline-primary:hover,
    html[data-theme="dark"] .instructor-dashboard-shell .btn-outline-primary:focus-visible {
        border-color: #0b5ed7;
        background: #0b5ed7;
        color: #fff;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .table {
        --bs-table-bg: #15181e;
        --bs-table-color: #e9edf5;
        --bs-table-border-color: #2a303a;
        --bs-table-striped-bg: #192028;
        --bs-table-hover-bg: #1b2738;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .course-progress-track,
    html[data-theme="dark"] .instructor-dashboard-shell .progress {
        background: #2a303a;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .course-progress-fill,
    html[data-theme="dark"] .instructor-dashboard-shell .progress-bar {
        background: #ffd60a;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .instructor-mobile-nav {
        border-top-color: #2a303a;
        background: #111318;
        box-shadow: 0 -4px 18px rgba(0, 0, 0, .3);
    }

    html[data-theme="dark"] .instructor-dashboard-shell .instructor-mobile-nav a {
        color: #aebbd0;
    }

    html[data-theme="dark"] .instructor-dashboard-shell .instructor-mobile-nav a.active {
        color: #72aaff;
    }

    html[data-theme="dark"] #course-editor,
    html[data-theme="dark"] #course-editor .instructor-course-catalog {
        background: #090b0f;
        color: #e9edf5;
    }

    html[data-theme="dark"] #course-editor .section-heading,
    html[data-theme="dark"] #course-editor .instructor-panel-heading,
    html[data-theme="dark"] #course-editor .instructor-course-qualification-card > strong,
    html[data-theme="dark"] #course-editor .student-course-editor-level-card strong,
    html[data-theme="dark"] #course-editor .student-course-editor-intro-level strong,
    html[data-theme="dark"] #course-editor .module-card strong,
    html[data-theme="dark"] #course-editor .course-catalog-card strong {
        color: #72aaff;
    }

    html[data-theme="dark"] #course-editor .instructor-course-qualification-card,
    html[data-theme="dark"] #course-editor .student-course-editor-level-card,
    html[data-theme="dark"] #course-editor .student-course-editor-intro-level,
    html[data-theme="dark"] #course-editor .student-course-editor-item-row,
    html[data-theme="dark"] #course-editor .instructor-course-catalog .module-intro-bar,
    html[data-theme="dark"] #course-editor .instructor-course-catalog .module-card,
    html[data-theme="dark"] #course-editor .instructor-course-catalog .course-catalog-card,
    html[data-theme="dark"] #course-editor .instructor-course-qualification-tabs button,
    html[data-theme="dark"] #course-editor .instructor-competency-jumps a {
        border-color: #2a303a;
        background: #15181e;
        box-shadow: 0 6px 24px rgba(0, 0, 0, .18);
        color: #e9edf5;
    }

    html[data-theme="dark"] #course-editor .instructor-course-qualification-card:hover,
    html[data-theme="dark"] #course-editor .instructor-course-qualification-card:focus-visible,
    html[data-theme="dark"] #course-editor .student-course-editor-level-card:hover,
    html[data-theme="dark"] #course-editor .student-course-editor-level-card:focus-visible,
    html[data-theme="dark"] #course-editor .student-course-editor-intro-level:hover,
    html[data-theme="dark"] #course-editor .student-course-editor-intro-level:focus-visible,
    html[data-theme="dark"] #course-editor .instructor-course-catalog .module-card:hover,
    html[data-theme="dark"] #course-editor .instructor-course-catalog .module-card:focus-visible,
    html[data-theme="dark"] #course-editor .instructor-course-catalog .course-catalog-card:hover,
    html[data-theme="dark"] #course-editor .instructor-course-catalog .course-catalog-card:focus-visible {
        border-color: #3f679d;
        background: #17233a;
        color: #e9edf5;
    }

    html[data-theme="dark"] #course-editor .instructor-course-qualification-cover,
    html[data-theme="dark"] #course-editor .student-course-editor-cover,
    html[data-theme="dark"] #course-editor .instructor-course-catalog .module-card-cover {
        background: #1a263b;
        color: #72aaff;
    }

    html[data-theme="dark"] #course-editor .instructor-course-qualification-card > span:not(.instructor-course-qualification-cover, .course-progress-track),
    html[data-theme="dark"] #course-editor .student-course-editor-level-card > span:not(.course-progress-track),
    html[data-theme="dark"] #course-editor .module-card-meta,
    html[data-theme="dark"] #course-editor .course-progress-label,
    html[data-theme="dark"] #course-editor .module-breadcrumb,
    html[data-theme="dark"] #course-editor .instructor-course-progress-label,
    html[data-theme="dark"] #course-editor .student-course-editor-item-title {
        color: #aebbd0;
    }

    html[data-theme="dark"] #course-editor .instructor-course-qualification-tabs button {
        color: #8dbdff;
    }

    html[data-theme="dark"] #course-editor .instructor-course-qualification-tabs button.is-active,
    html[data-theme="dark"] #course-editor .instructor-course-qualification-tabs button:hover,
    html[data-theme="dark"] #course-editor .instructor-course-qualification-tabs button:focus-visible {
        border-color: #2d69bc;
        background: #214f91;
        color: #fff;
    }

    html[data-theme="dark"] #course-editor .course-progress-track,
    html[data-theme="dark"] #course-editor .instructor-course-progress-track {
        background: #2a303a;
    }

    html[data-theme="dark"] #course-editor .course-progress-fill,
    html[data-theme="dark"] #course-editor .instructor-course-progress-fill {
        background: #ffd60a;
    }

    html[data-theme="dark"] #course-editor .course-editor-custom-section .instructor-module-page {
        border-color: #2a303a;
        background: #11161e;
        color: #e9edf5;
    }

    html[data-theme="dark"] #course-editor .instructor-course-editor-item-row,
    html[data-theme="dark"] #course-editor .instructor-course-editor-item-row.is-quiz {
        border-color: #38414f;
        background: #15181e;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .14);
        color: #e9edf5;
    }

    html[data-theme="dark"] #course-editor .instructor-course-editor-item-icon {
        color: #72aaff;
    }

    html[data-theme="dark"] #course-editor .instructor-course-editor-item-title {
        color: #eef1f6;
    }

    html[data-theme="dark"] #course-editor .instructor-course-editor-item-row.is-quiz .instructor-course-editor-item-title {
        color: #72aaff;
    }

    html[data-theme="dark"] #course-editor .instructor-course-editor-item-status {
        color: #6fdc9b;
    }

    html[data-theme="dark"] #course-editor .module-breadcrumb,
    html[data-theme="dark"] #course-editor .module-breadcrumb > span {
        color: #aebbd0;
    }

    html[data-theme="dark"] #course-editor .module-breadcrumb button {
        border-color: #5479b5;
        background: #11161e;
        color: #8dbdff;
    }

    html[data-theme="dark"] #course-editor .module-breadcrumb button:hover,
    html[data-theme="dark"] #course-editor .module-breadcrumb button:focus-visible {
        border-color: #72aaff;
        background: #17233a;
        color: #dcecff;
    }

    html[data-theme="dark"] #course-editor .instructor-course-back,
    html[data-theme="dark"] #course-editor .module-breadcrumb button,
    html[data-theme="dark"] #course-editor .instructor-course-detail-header .btn-outline-primary,
    html[data-theme="dark"] #course-editor [data-toggle-topic-form] {
        border-color: #0d6efd;
        background: #0d6efd;
        color: #fff;
    }

    html[data-theme="dark"] #course-editor .instructor-course-back:hover,
    html[data-theme="dark"] #course-editor .instructor-course-back:focus-visible,
    html[data-theme="dark"] #course-editor .module-breadcrumb button:hover,
    html[data-theme="dark"] #course-editor .module-breadcrumb button:focus-visible,
    html[data-theme="dark"] #course-editor .instructor-course-detail-header .btn-outline-primary:hover,
    html[data-theme="dark"] #course-editor .instructor-course-detail-header .btn-outline-primary:focus-visible,
    html[data-theme="dark"] #course-editor [data-toggle-topic-form]:hover,
    html[data-theme="dark"] #course-editor [data-toggle-topic-form]:focus-visible {
        border-color: #0b5ed7;
        background: #0b5ed7;
        color: #fff;
    }

    html[data-theme="dark"] .instructor-upload-page {
        background: #090b0f;
        color: #e9edf5;
    }

    html[data-theme="dark"] .instructor-upload-card,
    html[data-theme="dark"] .module-upload-preview {
        border: 1px solid #2a303a;
        background: #15181e;
        box-shadow: 0 6px 24px rgba(0, 0, 0, .18);
        color: #e9edf5;
    }

    html[data-theme="dark"] .instructor-upload-step-title,
    html[data-theme="dark"] .instructor-uploaded-modules h4,
    html[data-theme="dark"] .instructor-upload-preview strong,
    html[data-theme="dark"] .module-upload-preview strong {
        color: #72aaff;
    }

    html[data-theme="dark"] .instructor-upload-choice,
    html[data-theme="dark"] .instructor-upload-small-button {
        border-color: #38414f;
        background: #101319;
        color: #8dbdff;
    }

    html[data-theme="dark"] .instructor-upload-choice:hover,
    html[data-theme="dark"] .instructor-upload-choice:focus-visible,
    html[data-theme="dark"] .instructor-upload-small-button:hover,
    html[data-theme="dark"] .instructor-upload-small-button:focus-visible {
        border-color: #3f679d;
        background: #17233a;
        color: #dcecff;
    }

    html[data-theme="dark"] .instructor-upload-choice.is-selected {
        border-color: #2d69bc;
        background: #214f91;
        color: #fff;
    }

    html[data-theme="dark"] .instructor-upload-dropzone,
    html[data-theme="dark"] .instructor-upload-preview,
    html[data-theme="dark"] .instructor-uploaded-module {
        border-color: #2a303a;
        background: #11161e;
        color: #dce3ed;
    }

    html[data-theme="dark"] .instructor-upload-dropzone {
        border-style: dashed;
        border-color: #5479b5;
    }

    html[data-theme="dark"] .instructor-upload-dropzone.is-dragging {
        border-color: #72aaff;
        background: #17233a;
    }

    html[data-theme="dark"] .instructor-upload-dropzone.is-invalid {
        border-color: #dc6b65;
        background: #281719;
    }

    html[data-theme="dark"] .instructor-upload-dropzone .upload-text,
    html[data-theme="dark"] .instructor-upload-dropzone > i {
        color: #72aaff;
    }

    html[data-theme="dark"] .instructor-upload-dropzone .upload-hint,
    html[data-theme="dark"] .instructor-upload-preview span,
    html[data-theme="dark"] .instructor-uploaded-module-location,
    html[data-theme="dark"] .instructor-upload-empty,
    html[data-theme="dark"] .module-upload-preview span {
        color: #aebbd0;
    }

    html[data-theme="dark"] .instructor-upload-submit {
        background: #ffd60a;
        color: #17191d;
    }

    html[data-theme="dark"] .instructor-upload-submit:hover,
    html[data-theme="dark"] .instructor-upload-submit:focus-visible {
        background: #ffe04b;
        color: #17191d;
    }

    html[data-theme="dark"] #videos .youtube-dropzone {
        border-color: #5479b5;
        background: #11161e;
    }

    html[data-theme="dark"] #videos .youtube-dropzone.is-dragging {
        border-color: #72aaff;
        background: #17233a;
    }

    html[data-theme="dark"] #videos .upload-hint,
    html[data-theme="dark"] #videos .text-muted {
        color: #aebbd0 !important;
    }

    html[data-theme="dark"] #videos .border-bottom,
    html[data-theme="dark"] #videos hr {
        border-color: #2a303a !important;
    }

    html[data-theme="dark"] #quizzes .quiz-builder-toolbar strong,
    html[data-theme="dark"] #quizzes .quiz-rules-card h5,
    html[data-theme="dark"] #quizzes .quiz-questions-heading h5,
    html[data-theme="dark"] #quiz-access .quiz-access-info strong {
        color: #72aaff;
    }

    html[data-theme="dark"] #quizzes .quiz-rules-card,
    html[data-theme="dark"] #quizzes .quiz-question-block,
    html[data-theme="dark"] #quizzes .quiz-prerequisite-group,
    html[data-theme="dark"] #quizzes .quiz-prerequisites {
        border-color: #2a303a;
        background: #11161e;
        color: #e9edf5;
    }

    html[data-theme="dark"] #quizzes .quiz-settings {
        border-color: #2a303a;
    }

    html[data-theme="dark"] #quizzes .quiz-builder-toolbar p,
    html[data-theme="dark"] #quizzes .quiz-rules-card p,
    html[data-theme="dark"] #quizzes .quiz-rule-label,
    html[data-theme="dark"] #quizzes .quiz-question-field label,
    html[data-theme="dark"] #quizzes .quiz-question-actions small,
    html[data-theme="dark"] #quizzes .quiz-question-status,
    html[data-theme="dark"] #quizzes .quiz-settings summary,
    html[data-theme="dark"] #quiz-access .quiz-access-info .text-muted {
        color: #aebbd0 !important;
    }

    html[data-theme="dark"] #quizzes .quiz-rules-card input[type="range"] {
        accent-color: #ffd60a;
    }

    html[data-theme="dark"] #quizzes .quiz-question-block .form-control,
    html[data-theme="dark"] #quizzes .quiz-question-block .form-select,
    html[data-theme="dark"] #quiz-access .form-control,
    html[data-theme="dark"] #quiz-access .form-select {
        border-color: #38414f;
        background: #101319;
        color: #eef1f6;
    }

    html[data-theme="dark"] #quiz-access .quiz-access-row {
        border-color: #2a303a;
    }

    html[data-theme="dark"] #quizzes #addQuizQuestion,
    html[data-theme="dark"] #quiz-access .quiz-access-actions .btn-outline-primary,
    html[data-theme="dark"] .instructor-course-editor-item-action {
        border-color: #0d6efd;
        background: #0d6efd;
        color: #fff;
    }

    html[data-theme="dark"] #quizzes #addQuizQuestion:hover,
    html[data-theme="dark"] #quizzes #addQuizQuestion:focus-visible,
    html[data-theme="dark"] #quiz-access .quiz-access-actions .btn-outline-primary:hover,
    html[data-theme="dark"] #quiz-access .quiz-access-actions .btn-outline-primary:focus-visible,
    html[data-theme="dark"] .instructor-course-editor-item-action:hover,
    html[data-theme="dark"] .instructor-course-editor-item-action:focus-visible {
        border-color: #0b5ed7;
        background: #0b5ed7;
        color: #fff;
        outline-color: #72aaff;
    }

    html[data-theme="dark"] #progress .progress-qualification-group,
    html[data-theme="dark"] #progress .progress-level-group,
    html[data-theme="dark"] #progress .progress-batch-card,
    html[data-theme="dark"] #progress .progress-student-card,
    html[data-theme="dark"] #progress .progress-quiz-card,
    html[data-theme="dark"] #progress .progress-attempt-detail,
    html[data-theme="dark"] #progress .progress-attempt-detail summary {
        border-color: #2a303a;
        background: #15181e;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .12);
        color: #e9edf5;
    }

    html[data-theme="dark"] #progress .progress-batch-detail,
    html[data-theme="dark"] #progress .progress-level-group {
        background: #11161e;
    }

    html[data-theme="dark"] #progress .progress-batch-heading h5,
    html[data-theme="dark"] #progress .progress-student-heading strong,
    html[data-theme="dark"] #progress .progress-quiz-heading h6,
    html[data-theme="dark"] #progress .progress-qualification-heading h6,
    html[data-theme="dark"] #progress .progress-level-summary,
    html[data-theme="dark"] #progress .qualification-progress-table th {
        color: #72aaff;
    }

    html[data-theme="dark"] #progress .progress-qualification-heading span,
    html[data-theme="dark"] #progress .progress-level-summary span:last-child,
    html[data-theme="dark"] #progress .unit-view-detail,
    html[data-theme="dark"] #progress .progress-question-response {
        color: #aebbd0;
    }

    html[data-theme="dark"] #progress .progress-attempt-detail[open] summary,
    html[data-theme="dark"] #progress .progress-question-answer,
    html[data-theme="dark"] #progress .progress-level-group[open] .progress-level-summary,
    html[data-theme="dark"] #progress .qualification-progress-table th,
    html[data-theme="dark"] #progress .qualification-progress-table td {
        border-color: #2a303a;
    }

    html[data-theme="dark"] #progress .progress-empty {
        border-color: #3b4655;
        background: #11161e;
        color: #aebbd0;
    }
</style>
@endpush

@section('content')
<div class="instructor-dashboard-shell" data-dashboard-shell data-sidebar-toggle-external>
    <aside class="sidebar" id="instructor-sidebar">
        <ul class="sidebar-nav">
            <li><a href="#dashboard" data-instructor-panel="dashboard"><i class="fas fa-home sidebar-icon"></i>Dashboard</a></li>
            <li><a href="#course-editor" data-instructor-panel="course-editor"><i class="fas fa-layer-group sidebar-icon"></i>Course Editor</a></li>
            <li><a href="#upload" data-instructor-panel="upload"><i class="fas fa-book-open sidebar-icon"></i>Upload Module</a></li>
            <li><a href="#manage" data-instructor-panel="manage"><i class="fas fa-list-check sidebar-icon"></i>Manage Modules</a></li>
            <li><a href="#videos" data-instructor-panel="videos"><i class="fas fa-video sidebar-icon"></i>Upload Video</a></li>
            <li><a href="#quizzes" data-instructor-panel="quizzes"><i class="fas fa-pen-fancy sidebar-icon"></i>Create Quiz</a></li>
            <li><a href="#progress" data-instructor-panel="progress"><i class="fas fa-chart-line sidebar-icon"></i>Student Progress</a></li>
            <li><a href="#profile" data-instructor-panel="profile"><i class="fas fa-user-circle sidebar-icon"></i>Profile</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i class="fas fa-sign-out-alt sidebar-icon"></i>Logout</button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="dashboard-container">
        <div class="dashboard-header">
            <div class="dashboard-kicker">Instructor Learning Hub</div>
            <h1 class="dashboard-title">
                <i class="fas fa-tachometer-alt"></i> Instructor Dashboard
            </h1>
            <p class="user-greeting">Hi, Instructor</p>
            <div class="dashboard-actions">
                <a href="#upload" data-instructor-panel="upload" class="btn btn-primary"><i class="fas fa-plus"></i> Upload new module</a>
                <a href="#quizzes" data-instructor-panel="quizzes" class="btn btn-outline-primary"><i class="fas fa-pen-fancy"></i> Create Quiz</a>
            </div>
        </div>

        <div class="module-card instructor-panel instructor-profile-card" id="profile" data-instructor-section="profile">
            <div class="module-header">
                <h4 class="module-title"><i class="fas fa-user" aria-hidden="true"></i> Instructor Profile</h4>
            </div>
            <div class="module-body">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">Please correct the highlighted fields.</div>
                @endif
                <form method="POST" action="{{ route('instructor.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="instructor-profile-name" class="form-label">Name</label>
                        <input id="instructor-profile-name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" maxlength="255" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="instructor-profile-email" class="form-label">Email</label>
                        <input id="instructor-profile-email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" maxlength="255" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <p class="mb-3"><strong>Account Type:</strong> Instructor</p>
                    <button type="submit" class="btn btn-primary">Save profile</button>
                </form>
                <hr class="my-4">
                <h5 class="mb-3">Change password</h5>
                <form method="POST" action="{{ route('instructor.profile.password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="instructor-current-password" class="form-label">Current password</label>
                        <input id="instructor-current-password" name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="instructor-new-password" class="form-label">New password</label>
                        <input id="instructor-new-password" name="new_password" type="password" class="form-control @error('new_password') is-invalid @enderror" autocomplete="new-password" required>
                        @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="form-text text-muted">Use at least 8 characters with an uppercase letter, a lowercase letter, a number, and a symbol.</small>
                    </div>
                    <div class="mb-3">
                        <label for="instructor-new-password-confirmation" class="form-label">Confirm new password</label>
                        <input id="instructor-new-password-confirmation" name="new_password_confirmation" type="password" class="form-control @error('new_password') is-invalid @enderror" autocomplete="new-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update password</button>
                </form>
            </div>
        </div>

        <section class="instructor-panel teaching-overview" data-instructor-section="dashboard">
            <div class="teaching-card">
                <div class="teaching-card-heading">
                    <h2>My Courses</h2>
                    <a href="#course-editor" data-instructor-panel="course-editor">Open courses</a>
                </div>
                <div class="teaching-content-list">
                    <div class="teaching-content-item">
                        <div class="teaching-content-icon"><i class="fas fa-book-open"></i></div>
                        <div>
                            <strong>{{ $learningModules->count() }} {{ Illuminate\Support\Str::plural('module', $learningModules->count()) }} in your course catalog</strong>
                            <span>Browse uploaded modules by competency, then open a course to edit its lessons.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="teaching-quick-links">
                <h2>Teaching Tools</h2>
                <p>{{ $studentCount ?? 0 }} active students are enrolled.</p>
                <a href="#videos" data-instructor-panel="videos" class="teaching-quick-link"><i class="fas fa-video"></i> Add Video Lesson</a>
                <a href="#progress" data-instructor-panel="progress" class="teaching-quick-link"><i class="fas fa-chart-line"></i> View Student Progress</a>
                <a href="#profile" data-instructor-panel="profile" class="teaching-quick-link"><i class="fas fa-user-circle"></i> View Profile</a>
            </div>
        </section>

        <section class="instructor-panel qualification-summary-grid" data-instructor-section="dashboard" aria-label="Qualification summaries">
            @foreach ($qualificationSummaries->unique(fn ($summary) => \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $summary['section']->title))) as $summary)
                <button type="button" class="qualification-summary-card" data-qualification-summary="{{ $summary['section']->id }}" data-instructor-open-qualification="{{ $summary['section']->id }}">
                    <span class="qualification-summary-title">{{ $summary['section']->title }}</span>
                    <span class="qualification-summary-stats">{{ $summary['unit_count'] }} {{ Illuminate\Support\Str::plural('unit', $summary['unit_count']) }} · {{ $summary['student_count'] }} students</span>
                    <span class="qualification-summary-progress-label">{{ $summary['progress'] }}% average progress</span>
                    <span class="course-progress-track"><span class="course-progress-fill" style="width: {{ $summary['progress'] }}%"></span></span>
                    <span class="qualification-summary-open">Open qualification <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                </button>
            @endforeach
        </section>

        <div class="stats-container instructor-panel" data-instructor-section="dashboard">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-number">{{ $studentCount ?? 0 }}</div>
                <div class="stat-label">Total Students</div>
            </div>

            <div class="stat-card success">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div class="stat-number">{{ $learningModules->count() }}</div>
                <div class="stat-label">Modules Created</div>
            </div>

            <div class="stat-card warning">
                <div class="stat-icon"><i class="fas fa-video"></i></div>
                <div class="stat-number">{{ $videoCount ?? 0 }}</div>
                <div class="stat-label">Videos Uploaded</div>
            </div>

            <div class="stat-card danger">
                <div class="stat-icon"><i class="fas fa-clipboard-question"></i></div>
                <div class="stat-number">{{ $quizzes->count() }}</div>
                <div class="stat-label">Quizzes Created</div>
            </div>
        </div>

        <div class="instructor-course-editor-actions instructor-panel-heading" data-instructor-section="course-editor" aria-label="Course editor actions">
            <a href="#upload" class="reader-toolbar-button reader-add-module" data-instructor-panel="upload" title="Add module" aria-label="Add module"><i class="fas fa-plus"></i><span>Add Module</span></a>
        </div>
        <h3 class="section-heading instructor-panel-heading" data-instructor-section="course-editor"><i class="fas fa-book-open"></i> My Courses</h3>
        <section class="instructor-panel" id="course-editor" data-instructor-section="course-editor">
            <div class="instructor-course-catalog" data-instructor-course-catalog>
                @php
                    $modulesByCompetency = $learningModules
                        ->whereNull('instructor_course_editor_section_id')
                        ->groupBy(fn ($module) => $module->course_level);
                    $competencySections = [
                        ['key' => 'introduction', 'title' => 'Introduction', 'label' => $courseEditorLabels['introduction'], 'slug' => 'introduction', 'jump' => false],
                        ['key' => 'basic', 'title' => 'Competency 1', 'label' => $courseEditorLabels['basic'], 'slug' => 'basic', 'jump' => true],
                        ['key' => 'common', 'title' => 'Competency 2', 'label' => $courseEditorLabels['common'], 'slug' => 'common', 'jump' => true],
                        ['key' => 'core', 'title' => 'Competency 3', 'label' => $courseEditorLabels['core'], 'slug' => 'core', 'jump' => true],
                    ];
                    $moduleStats = collect($competencySections)->map(function ($section) use ($modulesByCompetency, $courseProgressByModule) {
                        $units = $modulesByCompetency->get($section['key'], collect())->map(function ($unit) use ($courseProgressByModule) {
                            return [
                                'model' => $unit,
                                'topicCount' => $unit->topics->count(),
                                'progress' => $courseProgressByModule[$unit->id] ?? 0,
                            ];
                        });
                        $section['units'] = $units;
                        $section['progress'] = $units->isNotEmpty() ? (int) round($units->avg('progress')) : 0;

                        return $section;
                    });
                    $introModule = $moduleStats->firstWhere('slug', 'introduction');
                    $mainModules = $moduleStats->where('slug', '!=', 'introduction');
                @endphp
                <div data-instructor-module-list>
                    <div class="instructor-course-qualification-grid" aria-label="Courses">
                        @foreach ($qualificationSummaries as $summary)
                            <button type="button" class="instructor-course-qualification-card" data-instructor-open-qualification="{{ $summary['section']->id }}">
                                <span class="instructor-course-qualification-cover" aria-hidden="true"><i class="fas fa-book-open"></i></span>
                                <strong>{{ $summary['section']->title }}</strong>
                                <span>{{ $summary['levels']->count() }} levels · {{ $summary['unit_count'] }} {{ Illuminate\Support\Str::plural('item', $summary['unit_count']) }} · {{ $summary['progress'] }}% complete</span>
                                <span class="course-progress-track"><span class="course-progress-fill" style="width: {{ $summary['progress'] }}%"></span></span>
                            </button>
                        @endforeach
                    </div>

                </div>

                <div class="course-editor-extra-intro-bars" data-course-editor-extra-intro-bars>
                        @php
                            $bartendingSectionIds = $courseEditorIntroBars
                                ->filter(fn ($section) => \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $section->title)) === 'BARTENDINGNCII')
                                ->pluck('id');
                            $bartendingSectionRendered = false;
                        @endphp
                        @foreach ($courseEditorIntroBars as $introBar)
                            @php
                                $isBartendingSection = \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $introBar->title)) === 'BARTENDINGNCII';
                                $isBaristaSection = \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $introBar->title)) === 'BARISTANCII';
                                $isFoodBeverageSection = str_contains(\Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $introBar->title)), 'FOODANDBEVERAGE');
                                $isQualificationSection = true;
                            @endphp
                            @continue($isBartendingSection && $bartendingSectionRendered)
                            @php
                                $bartendingSectionRendered = $bartendingSectionRendered || $isBartendingSection;
                                $customSectionModules = $isBartendingSection
                                    ? $learningModules->whereIn('instructor_course_editor_section_id', $bartendingSectionIds)
                                    : $learningModules->where('instructor_course_editor_section_id', $introBar->id);
                                $qualificationSummary = $qualificationSummaries->first(fn ($summary) => $summary['section']->id === $introBar->id);
                                $customSectionProgress = $qualificationSummary['progress'] ?? 0;
                                $customCompetencySections = collect([
                                    ['key' => 'introduction', 'title' => 'Introduction', 'slug' => 'introduction'],
                                    ['key' => 'basic', 'title' => 'Basic', 'slug' => 'basic'],
                                    ['key' => 'common', 'title' => 'Common', 'slug' => 'common'],
                                    ['key' => 'core', 'title' => 'Core', 'slug' => 'core'],
                                ])->map(function ($section) use ($customSectionModules, $introBar, $courseProgressByModule, $qualificationSummary) {
                                    $section['pageSlug'] = 'custom-' . $introBar->id . '-' . $section['slug'];
                                    $section['units'] = $customSectionModules
                                        ->where('course_level', $section['key'])
                                        ->map(function ($module) use ($courseProgressByModule) {
                                            return [
                                                'model' => $module,
                                                'topicCount' => $module->topics->count(),
                                                'progress' => $courseProgressByModule[$module->id] ?? 0,
                                            ];
                                        });
                                    $section['progress'] = $section['units']->isNotEmpty()
                                        ? (int) round($section['units']->avg('progress'))
                                        : 0;
                                    if ($qualificationSummary && $section['slug'] !== 'introduction') {
                                        $levelSummary = $qualificationSummary['levels']->firstWhere('type', $section['key']);
                                        $section['progress'] = $levelSummary['progress'] ?? 0;
                                    }

                                    return $section;
                                });
                                $customOverviewSections = $customCompetencySections
                                    ->filter(fn ($section) => $isBartendingSection || $section['slug'] !== 'introduction' || $section['units']->isNotEmpty());
                                $qualifiedOverviewCards = collect(\App\Support\CourseCompetencies::forQualification($introBar->title))
                                    ->map(function ($definition, $index) use ($customCompetencySections, $customSectionModules, $courseProgressByModule, $introBar) {
                                        $section = $customCompetencySections->firstWhere('slug', $definition['level']);
                                        $section['units'] = $customSectionModules
                                            ->where('competency_key', $definition['key'])
                                            ->map(function ($module) use ($courseProgressByModule) {
                                                return [
                                                    'model' => $module,
                                                    'topicCount' => $module->topics->count(),
                                                    'progress' => $courseProgressByModule[$module->id] ?? 0,
                                                ];
                                            })
                                            ->values();
                                        $section['progress'] = $section['units']->isNotEmpty()
                                            ? (int) round($section['units']->avg('progress'))
                                            : 0;
                                        $section['overviewTitle'] = $definition['label'];
                                        $section['competencyKey'] = $definition['key'];
                                        $qualificationPrefix = \App\Support\CourseCompetencies::qualificationKey($introBar->title);
                                        $cardPrefix = match ($qualificationPrefix) {
                                            'BARISTANCII' => 'barista-',
                                            'BARTENDINGNCII' => 'bartending-',
                                            default => 'food-beverage-',
                                        };
                                        $section['overviewCardKey'] = $cardPrefix . ($index + 1);
                                        $section['pageSlug'] = 'custom-' . $introBar->id . '-competency-' . $definition['key'];

                                        return $section;
                                    });
                                $overviewCards = $isBartendingSection
                                    ? $qualifiedOverviewCards
                                    : ($isBaristaSection || $isFoodBeverageSection
                                        ? $qualifiedOverviewCards
                                        : $customOverviewSections->where('slug', '!=', 'introduction'));
                                $modulePageSections = $qualifiedOverviewCards->isNotEmpty() ? $qualifiedOverviewCards : $customOverviewSections;
                            @endphp
                            <div class="course-editor-custom-section {{ $isBartendingSection ? 'bartending-course-section' : '' }} {{ $isBaristaSection ? 'barista-course-section' : '' }}{{ $isFoodBeverageSection ? ' food-beverage-course-section' : '' }}" data-course-editor-section-id="{{ $introBar->id }}" data-course-editor-section-title="{{ $introBar->title }}" hidden>
                                <nav class="instructor-course-qualification-tabs" aria-label="Qualifications">
                                    <button type="button" data-instructor-back-module-list><i class="fas fa-arrow-left" aria-hidden="true"></i> My courses</button>
                                </nav>
                                <div class="module-card-grid module-overview-add-grid">
                                    @if ($isQualificationSection)
                                        @foreach ($overviewCards as $section)
                                            <button type="button" class="module-card student-course-editor-level-card" data-instructor-open-module-page="{{ $section['pageSlug'] }}" data-instructor-course-editor-type-card="{{ $section['key'] }}" data-instructor-course-section-id="{{ $introBar->id }}" @isset($section['overviewCardKey']) data-instructor-competency-card="{{ $section['overviewCardKey'] }}" @endisset>
                                                <span class="module-card-cover" aria-hidden="true"><i class="fas fa-book-open"></i></span>
                                                <strong>{{ isset($section['overviewTitle']) ? $section['overviewTitle'] : $section['title'] }}</strong>
                                                <span class="module-card-meta">{{ $section['units']->count() }} {{ Illuminate\Support\Str::plural(($isBartendingSection || $isBaristaSection || $isFoodBeverageSection) ? 'item' : 'unit', $section['units']->count()) }} · {{ $section['progress'] }}% {{ ($isBartendingSection || $isBaristaSection || $isFoodBeverageSection) ? 'complete' : 'viewed' }}</span>
                                                <span class="course-progress-track"><span class="course-progress-fill" style="width: {{ $section['progress'] }}%"></span></span>
                                            </button>
                                        @endforeach
                                    @else
                                        @foreach ($customSectionModules as $customModule)
                                            @php
                                                $customModuleProgress = $courseProgressByModule[$customModule->id] ?? 0;
                                            @endphp
                                            <button type="button" class="course-catalog-card" data-instructor-open-course="{{ $customModule->id }}">
                                                <strong>{{ $customModule->name }}</strong>
                                                <span class="module-card-meta">{{ $customModule->type_label }} · {{ $customModule->topics->count() }} {{ Illuminate\Support\Str::plural('topic', $customModule->topics->count()) }}</span>
                                                <span class="course-progress-track"><span class="course-progress-fill" style="width: {{ $customModuleProgress }}%"></span></span>
                                            </button>
                                        @endforeach
                                    @endif
                                </div>
                            @if ($isQualificationSection)
                            @foreach ($modulePageSections as $section)
                                <section class="module-page instructor-module-page bartending-module-page" data-instructor-module-page="{{ $section['pageSlug'] }}" data-course-editor-section-id="{{ $introBar->id }}" hidden>
                                    <nav class="module-breadcrumb" aria-label="Breadcrumb">
                                        <span>{{ $introBar->title }} · {{ $section['overviewTitle'] ?? $section['title'] }}</span>
                                    </nav>
                                    <div class="course-catalog-grid module-unit-grid">
                                        @forelse ($section['units'] as $unit)
                                            @php
                                                $learningModule = $unit['model'];
                                                $viewerCount = $moduleViewerCounts[$learningModule->id] ?? 0;
                                            @endphp
                                            @foreach ($learningModule->topics as $topic)
                                                @php
                                                    $topicType = match ($topic->type) {
                                                        'video' => 'Video',
                                                        'quiz' => 'Quiz',
                                                        default => 'File',
                                                    };
                                                    $topicIcon = match ($topic->type) {
                                                        'video' => 'fa-circle-play',
                                                        'quiz' => 'fa-clipboard-question',
                                                        default => 'fa-file-lines',
                                                    };
                                                @endphp
                                                <div class="instructor-course-editor-item-row" data-course-module-card="{{ $learningModule->id }}">
                                                    <span class="instructor-course-editor-item-icon" aria-hidden="true"><i class="fas {{ $topicIcon }}"></i></span>
                                                    <span class="instructor-course-editor-item-title">{{ $topicType }} · {{ $topic->title }}</span>
                                                    <span class="instructor-course-editor-item-status">{{ $viewerCount > 0 ? 'Viewed' : 'Not viewed' }}</span>
                                                    <button type="button"
                                                        class="instructor-course-editor-item-action"
                                                        data-instructor-open-course="{{ $learningModule->id }}"
                                                        data-instructor-open-topic-target="{{ $topic->id }}">
                                                        {{ $topic->type === 'video' ? 'Watch' : ($viewerCount > 0 ? 'Review' : 'Open') }}
                                                    </button>
                                                </div>
                                            @endforeach
                                            @foreach ($quizzes->where('learning_module_id', $learningModule->id) as $quiz)
                                                <div class="instructor-course-editor-item-row is-quiz" data-course-module-card="{{ $learningModule->id }}">
                                                    <span class="instructor-course-editor-item-icon" aria-hidden="true"><i class="fas fa-clipboard-question"></i></span>
                                                    <span class="instructor-course-editor-item-title">Quiz · {{ $quiz->title }}</span>
                                                    <span class="instructor-course-editor-item-status">{{ $quiz->is_published ? 'Published' : 'Draft' }}</span>
                                                    <a class="instructor-course-editor-item-action" href="{{ route('dashboard.instructor.quizzes.manage', $quiz) }}">Manage</a>
                                                </div>
                                            @endforeach
                                        @empty
                                            <div class="student-competency-empty">No units have been added to this level yet.</div>
                                        @endforelse
                                    </div>
                                </section>
                            @endforeach
                            @endif
                            </div>
                        @endforeach
                    </div>

                @foreach ($moduleStats as $section)
                    @continue($section['slug'] === 'introduction' && $section['units']->isEmpty())
                    <section class="module-page instructor-module-page" data-instructor-module-page="{{ $section['slug'] }}" hidden>
                        <nav class="module-breadcrumb" aria-label="Breadcrumb">
                            <button type="button" data-instructor-back-module-list><i class="fas fa-arrow-left" aria-hidden="true"></i> My courses</button>
                            <span aria-hidden="true">&gt;</span>
                            <span>{{ $section['title'] }}</span>
                        </nav>
                        <div class="course-catalog-grid module-unit-grid">
                            @if ($section['units']->isNotEmpty())
                                @foreach ($section['units'] as $unit)
                                @php
                                    $learningModule = $unit['model'];
                                    $courseProgress = $unit['progress'];
                                    $unitStatus = $courseProgress >= 100 ? 'Completed' : ($courseProgress > 0 ? 'In progress' : 'Not started');
                                @endphp
                                <button type="button" class="course-catalog-card" data-instructor-open-course="{{ $learningModule->id }}">
                                    <strong>{{ $learningModule->name }}</strong>
                                    <span class="course-progress">
                                        <span class="course-progress-track"><span class="course-progress-fill" style="width: {{ $courseProgress }}%"></span></span>
                                    </span>
                                    <span class="unit-status {{ $courseProgress >= 100 ? 'is-done' : ($courseProgress > 0 ? 'is-active' : '') }}">{{ $unitStatus }}</span>
                                    <span class="course-progress-label">{{ $learningModule->topics->count() }} {{ Illuminate\Support\Str::plural('topic', $learningModule->topics->count()) }} · {{ $courseProgress }}% average viewed</span>
                                </button>
                                @endforeach
                            @else
                                <div class="student-competency-empty">No courses are available in this section yet.</div>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>

            @foreach ($learningModules as $learningModule)
                @php
                    $courseProgress = $courseProgressByModule[$learningModule->id] ?? 0;
                    $courseSectionSlug = $learningModule->course_level;
                @endphp
                <div class="instructor-course-detail" data-instructor-course-detail="{{ $learningModule->id }}" data-instructor-course-page="{{ $courseSectionSlug }}" data-module-update-url="{{ route('dashboard.instructor.modules.update', $learningModule) }}" hidden>
                    <button type="button" class="instructor-course-back" data-instructor-back-catalog><i class="fas fa-arrow-left" aria-hidden="true"></i> My courses</button>
                    <div class="instructor-course-detail-header">
                        <h2><span class="instructor-course-editable" data-course-edit-name contenteditable="false">{{ $learningModule->name }}</span></h2>
                        <p>{{ $learningModule->type_label }} · {{ $learningModule->topics->count() }} topics</p>
                        <span class="instructor-course-progress">
                            <span class="instructor-course-progress-track"><span class="instructor-course-progress-fill" style="width: {{ $courseProgress }}%"></span></span>
                            <span class="instructor-course-progress-label">{{ $courseProgress }}% average viewed</span>
                        </span>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button type="button" class="btn btn-outline-primary btn-sm" data-add-video-for-module>
                                <i class="fas fa-video" aria-hidden="true"></i> Add video lesson
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" data-create-quiz-for-module>
                                <i class="fas fa-clipboard-question" aria-hidden="true"></i> Create quiz
                            </button>
                        </div>
                    </div>
                    <div class="instructor-course-content">
                        <section class="instructor-course-tab-panel" role="tabpanel" data-instructor-course-panel="lessons">
                            @forelse ($learningModule->topics as $topicIndex => $topic)
                                <button type="button" class="instructor-course-topic" data-instructor-open-topic="{{ $topic->id }}" data-topic-update-url="{{ route('dashboard.instructor.module-topics.update', $topic) }}">
                                    <i class="fas {{ ['video' => 'fa-video', 'quiz' => 'fa-clipboard-question', 'lesson' => 'fa-book-open'][$topic->type] ?? 'fa-book-open' }}" aria-hidden="true"></i>
                                    <span class="instructor-course-topic-title">{{ $topicIndex + 1 }}. <span class="instructor-course-editable" data-course-edit-topic-title contenteditable="false">{{ $topic->title }}</span></span>
                                    <span class="instructor-course-topic-state {{ $topicIndex === 0 ? 'is-first' : '' }}">{{ $topicIndex === 0 ? 'Start here' : 'Available' }}</span>
                                </button>
                            @empty
                                <p class="mb-0 py-3 text-muted">No topics have been added to this course yet.</p>
                            @endforelse
                            <button type="button" class="btn btn-outline-primary my-2" data-toggle-topic-form><i class="fas fa-plus" aria-hidden="true"></i> Add Topic</button>
                            <form class="instructor-course-topic-form" data-course-topic-form data-store-url="{{ route('dashboard.instructor.module-topics.store', $learningModule) }}" hidden>
                                <div class="instructor-course-topic-form-fields">
                                    <div>
                                        <label class="form-label" for="topic-title-{{ $learningModule->id }}">Topic or quiz title</label>
                                        <input class="form-control" id="topic-title-{{ $learningModule->id }}" name="title" maxlength="255" required>
                                    </div>
                                    <div>
                                        <label class="form-label" for="topic-type-{{ $learningModule->id }}">Topic type</label>
                                        <select class="form-control" id="topic-type-{{ $learningModule->id }}" name="type" required>
                                            <option value="lesson">Lesson</option>
                                            <option value="video">Video</option>
                                            <option value="quiz">Quiz (opens quiz builder)</option>
                                        </select>
                                    </div>
                                    <div data-topic-content-type-fields>
                                        <label class="form-label" for="topic-content-type-{{ $learningModule->id }}">Lesson content</label>
                                        <select class="form-control" id="topic-content-type-{{ $learningModule->id }}" name="content_type">
                                            <option value="pdf">Course PDF</option>
                                            <option value="text">Text</option>
                                        </select>
                                    </div>
                                </div>
                                <div data-topic-text-fields>
                                    <label class="form-label" for="topic-content-{{ $learningModule->id }}">Text content</label>
                                    <textarea class="form-control" id="topic-content-{{ $learningModule->id }}" name="content" rows="3" maxlength="20000"></textarea>
                                </div>
                                <div data-topic-video-url-fields hidden>
                                    <label class="form-label" for="topic-video-url-{{ $learningModule->id }}">YouTube video URL</label>
                                    <input class="form-control" id="topic-video-url-{{ $learningModule->id }}" name="content" type="url" placeholder="https://youtu.be/..." maxlength="2048" disabled>
                                </div>
                                <div class="instructor-course-topic-form-actions">
                                    <button type="button" class="btn btn-outline-primary" data-cancel-topic-form>Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Topic</button>
                                </div>
                                <span class="text-danger" data-topic-form-error aria-live="polite"></span>
                            </form>
                        </section>
                    </div>
                    <div class="instructor-course-lesson-reader" data-instructor-course-lesson-reader hidden>
                        <button type="button" class="instructor-course-back" data-instructor-back-lessons><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ $learningModule->name }}</button>
                        @foreach ($learningModule->topics as $topicIndex => $topic)
                            <article class="instructor-course-lesson-screen" data-instructor-course-lesson="{{ $topic->id }}" hidden>
                                <div class="instructor-course-lesson-stage">
                                    <div class="instructor-course-lesson-stage-content" data-lesson-stage-content>
                                        @if ($topic->type === 'lesson' && $topic->lesson_pdf_path)
                                            <iframe src="{{ '/storage/' . $topic->lesson_pdf_path }}#view=FitH&toolbar=0&navpanes=0" title="{{ $topic->title }} lesson PDF" data-topic-lesson-pdf-frame></iframe>
                                        @else
                                    @if ($topic->type === 'video')
                                        @php
                                            $videoTopicName = \Illuminate\Support\Str::lower(trim($topic->title));
                                            $topicVideos = $tutorialVideos->filter(fn ($video) => \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($video->title), $videoTopicName));
                                            $topicVideos = $topicVideos->isNotEmpty() ? $topicVideos : $tutorialVideos;
                                            preg_match('~(?:youtu\.be/|youtube\.com/watch\?v=)([A-Za-z0-9_-]{11})~', $topic->content ?? '', $topicVideoMatches);
                                            $topicVideoId = $topicVideoMatches[1] ?? null;
                                        @endphp
                                        @if ($topicVideoId)
                                            <iframe src="https://www.youtube.com/embed/{{ $topicVideoId }}" title="{{ $topic->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                        @else
                                            @forelse ($topicVideos as $tutorialVideo)
                                                @php
                                                    preg_match('~(?:youtu\.be/|youtube\.com/watch\?v=)([A-Za-z0-9_-]{11})~', $tutorialVideo->youtube_url, $videoMatches);
                                                @endphp
                                                @if (! empty($videoMatches[1]))
                                                    <iframe src="https://www.youtube.com/embed/{{ $videoMatches[1] }}" title="{{ $tutorialVideo->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                @endif
                                                @break
                                            @empty
                                                <p class="mb-0 p-4 text-muted">No video has been added to this topic yet.</p>
                                            @endforelse
                                        @endif
                                    @endif
                                    @if ($topic->type === 'quiz')
                                        <div class="p-4 text-center"><p>This topic is a quiz.</p><a href="#quizzes" data-instructor-panel="quizzes" class="btn btn-outline-primary">View quizzes</a></div>
                                    @endif
                                    @if ($topic->type !== 'video' && $topic->type !== 'quiz')
                                    @if ($topic->content_type === 'text' && $topic->content)
                                        <div class="instructor-lesson-content">{{ $topic->content }}</div>
                                    @elseif ($learningModule->content_type === 'text')
                                        <div class="instructor-lesson-content">{{ $learningModule->description }}</div>
                                    @elseif ($learningModule->content_type === 'photo' && $learningModule->file_path)
                                        <img src="{{ asset('storage/' . $learningModule->file_path) }}" alt="{{ $learningModule->name }} learning material">
                                    @elseif ($learningModule->content_type === 'video' && $learningModule->file_path)
                                        <video controls preload="metadata" class="w-100" aria-label="{{ $learningModule->name }} lesson video"><source src="{{ asset('storage/' . $learningModule->file_path) }}"></video>
                                    @elseif ($learningModule->content_type === 'ppt' && $learningModule->file_path)
                                        <a class="btn btn-outline-primary m-3" href="{{ asset('storage/' . $learningModule->file_path) }}" target="_blank" rel="noopener">Open {{ $learningModule->original_filename ?: 'PowerPoint file' }}</a>
                                    @elseif ($learningModule->file_path)
                                        <iframe src="{{ asset('storage/' . $learningModule->file_path) }}#view=FitH&toolbar=0&navpanes=0" title="{{ $learningModule->name }} - {{ $topic->title }} PDF viewer" loading="lazy"></iframe>
                                    @else
                                        <p class="mb-0 p-4 text-muted">No lesson content has been added yet.</p>
                                    @endif
                                    @endif
                                        @endif
                                    </div>
                                    @if ($topic->type === 'lesson')
                                        <label class="btn btn-primary btn-sm instructor-lesson-pdf-upload">
                                            <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                            <span data-lesson-pdf-label>{{ $topic->lesson_pdf_path ? 'Replace lesson PDF' : 'Upload lesson PDF' }}</span>
                                            <input type="file" class="visually-hidden" accept="application/pdf,.pdf" data-upload-lesson-pdf="{{ route('dashboard.instructor.module-topics.pdf.store', $topic) }}">
                                        </label>
                                        <span class="instructor-lesson-pdf-status" data-lesson-pdf-status aria-live="polite"></span>
                                    @endif
                                    @if ($topicIndex > 0)
                                        <button type="button" class="instructor-lesson-nav-arrow instructor-lesson-nav-prev" data-instructor-lesson-previous aria-label="Previous lesson"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                                    @else
                                        <button type="button" class="instructor-lesson-nav-arrow instructor-lesson-nav-prev" data-instructor-lesson-previous aria-label="Previous lesson" hidden><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                                    @endif
                                    @if ($topicIndex < $learningModule->topics->count() - 1)
                                        <button type="button" class="instructor-lesson-nav-arrow instructor-lesson-nav-next" data-instructor-lesson-next aria-label="Next lesson"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
                                    @else
                                        <button type="button" class="instructor-lesson-nav-arrow instructor-lesson-nav-next" data-instructor-lesson-next aria-label="Next lesson" hidden><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </section>

        <h3 class="section-heading instructor-panel-heading" data-instructor-section="upload"><i class="fas fa-book-open"></i> Instructor · Upload module</h3>
        <section class="instructor-panel instructor-upload-page" id="modules" data-instructor-section="upload">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $initialUploadQualificationId = old('instructor_course_editor_section_id', $courseEditorUploadSection?->id ?? $courseEditorIntroBars->first()?->id);
                $initialUploadType = old('type', $courseEditorUploadType ?? 'basic');
                $moduleTypeLabels = [
                    'introduction' => 'Introduction',
                    'basic' => 'Competency 1',
                    'common' => 'Competency 2',
                    'core' => 'Competency 3',
                ];
                $baristaUploadChoices = \App\Support\CourseCompetencies::forQualification('BARISTA NC II');
                $bartendingUploadChoices = \App\Support\CourseCompetencies::forQualification('BARTENDING NC II');
                $foodBeverageUploadChoices = \App\Support\CourseCompetencies::forQualification('FOOD AND BEVERAGE SERVICES NC II');
                $initialUploadQualification = $courseEditorIntroBars->firstWhere('id', (int) $initialUploadQualificationId);
                $isBartendingUploadQualification = $initialUploadQualification
                    && \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $initialUploadQualification->title)) === 'BARTENDINGNCII';
                $isBaristaUploadQualification = $initialUploadQualification
                    && \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $initialUploadQualification->title)) === 'BARISTANCII';
                $isFoodBeverageUploadQualification = $initialUploadQualification
                    && str_contains(\Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $initialUploadQualification->title)), 'FOODANDBEVERAGE');
                $initialUploadCompetency = \App\Support\CourseCompetencies::find(
                    $initialUploadQualification?->title,
                    old('competency_key'),
                ) ?? \App\Support\CourseCompetencies::defaultFor($initialUploadQualification?->title, $initialUploadType);
            @endphp
            <div class="instructor-upload-layout">
                <section class="instructor-upload-card">
                    <form id="moduleUploadForm" method="POST" action="{{ route('dashboard.instructor.modules.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="instructor-upload-step">
                            <span class="instructor-upload-step-title">Step 1 · Qualification <span aria-hidden="true">*</span></span>
                            <input type="hidden" id="moduleEditorSectionId" name="instructor_course_editor_section_id" value="{{ $initialUploadQualificationId }}">
                            <div class="instructor-upload-choices" role="group" aria-label="Select qualification">
                                @foreach ($courseEditorIntroBars as $qualification)
                                    <button type="button"
                                        class="instructor-upload-choice {{ (string) $initialUploadQualificationId === (string) $qualification->id ? 'is-selected' : '' }}"
                                        data-upload-qualification="{{ $qualification->id }}"
                                        data-upload-qualification-bartending="{{ \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)) === 'BARTENDINGNCII' ? 'true' : 'false' }}"
                                        data-upload-qualification-barista="{{ \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)) === 'BARISTANCII' ? 'true' : 'false' }}"
                                        data-upload-qualification-food-beverage="{{ str_contains(\Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)), 'FOODANDBEVERAGE') ? 'true' : 'false' }}"
                                        aria-pressed="{{ (string) $initialUploadQualificationId === (string) $qualification->id ? 'true' : 'false' }}">
                                        {{ $qualification->title }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="instructor-upload-step">
                            <span class="instructor-upload-step-title">Step 2 · Level <span aria-hidden="true">*</span></span>
                            <input type="hidden" id="moduleType" name="type" value="{{ $initialUploadType }}">
                            <input type="hidden" id="moduleCompetencyKey" name="competency_key" value="{{ $initialUploadCompetency['key'] ?? '' }}">
                            <div class="instructor-upload-choices" role="group" aria-label="Select level">
                                @foreach ($moduleTypeLabels as $typeValue => $typeLabel)
                                    <button type="button"
                                        class="instructor-upload-choice {{ $initialUploadType === $typeValue ? 'is-selected' : '' }}"
                                        data-upload-level="{{ $typeValue }}"
                                        data-upload-level-standard
                                        data-upload-level-default-label="{{ $typeLabel }}"
                                        @if ($isBartendingUploadQualification || $isBaristaUploadQualification || $isFoodBeverageUploadQualification) hidden @endif
                                        aria-pressed="{{ $initialUploadType === $typeValue ? 'true' : 'false' }}">
                                        {{ $typeLabel }}
                                    </button>
                                @endforeach
                                @foreach ($baristaUploadChoices as $choice)
                                    <button type="button"
                                        class="instructor-upload-choice {{ $isBaristaUploadQualification && ($initialUploadCompetency['key'] ?? null) === $choice['key'] ? 'is-selected' : '' }}"
                                        data-upload-level="{{ $choice['type'] }}"
                                        data-upload-level-barista-only
                                        data-upload-level-key="{{ $choice['key'] }}"
                                        data-upload-level-label="{{ $choice['label'] }}"
                                        @if (! $isBaristaUploadQualification) hidden @endif
                                        aria-pressed="{{ $isBaristaUploadQualification && ($initialUploadCompetency['key'] ?? null) === $choice['key'] ? 'true' : 'false' }}">
                                        {{ $choice['label'] }}
                                    </button>
                                @endforeach
                                @foreach ($bartendingUploadChoices as $choice)
                                    <button type="button"
                                        class="instructor-upload-choice {{ $isBartendingUploadQualification && ($initialUploadCompetency['key'] ?? null) === $choice['key'] ? 'is-selected' : '' }}"
                                        data-upload-level="{{ $choice['type'] }}"
                                        data-upload-level-bartending-only
                                        data-upload-level-key="{{ $choice['key'] }}"
                                        data-upload-level-label="{{ $choice['label'] }}"
                                        @if (! $isBartendingUploadQualification) hidden @endif
                                        aria-pressed="{{ $isBartendingUploadQualification && ($initialUploadCompetency['key'] ?? null) === $choice['key'] ? 'true' : 'false' }}">
                                        {{ $choice['label'] }}
                                    </button>
                                @endforeach
                                @foreach ($foodBeverageUploadChoices as $choice)
                                    <button type="button"
                                        class="instructor-upload-choice {{ $isFoodBeverageUploadQualification && ($initialUploadCompetency['key'] ?? null) === $choice['key'] ? 'is-selected' : '' }}"
                                        data-upload-level="{{ $choice['type'] }}"
                                        data-upload-level-food-beverage-only
                                        data-upload-level-key="{{ $choice['key'] }}"
                                        data-upload-level-label="{{ $choice['label'] }}"
                                        @if (! $isFoodBeverageUploadQualification) hidden @endif
                                        aria-pressed="{{ $isFoodBeverageUploadQualification && ($initialUploadCompetency['key'] ?? null) === $choice['key'] ? 'true' : 'false' }}">
                                        {{ $choice['label'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="instructor-upload-step">
                            <label class="instructor-upload-step-title" for="moduleName">Step 3 · Module title <span aria-hidden="true">*</span></label>
                            <input type="text" class="form-control instructor-upload-title" id="moduleName" name="name" placeholder="e.g. Unit 1: Bar Tools" value="{{ old('name') }}" maxlength="255" required>
                            <input type="hidden" id="moduleContentType" name="content_type" value="{{ old('content_type', 'pdf') }}">
                        </div>

                        <div class="instructor-upload-step">
                            <span class="instructor-upload-step-title">Step 4 · Upload file <span aria-hidden="true">*</span></span>
                            <div class="upload-area instructor-upload-dropzone" id="moduleUploadArea" tabindex="0" role="button" aria-label="Choose a PDF, PowerPoint, or video file">
                                <i class="fas fa-cloud-upload-alt" aria-hidden="true"></i>
                                <span class="upload-text" id="moduleUploadText">Drop file here (PDF, PPT, video)</span>
                                <span class="upload-hint" id="moduleUploadHint">PDF, PPT/PPTX, MP4, MOV, or WebM · Max 50MB (video max 40MB)</span>
                                <input type="file" class="d-none" id="moduleFile" name="module_file" accept=".pdf,.ppt,.pptx,.mp4,.mov,.webm,application/pdf,video/mp4,video/webm,video/quicktime,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation">
                            </div>
                        </div>

                        <div class="instructor-upload-preview" aria-live="polite">
                            <strong>Will appear in</strong>
                            <span id="moduleUploadPreview">Select a qualification and level · Module title</span>
                        </div>

                        <button type="submit" class="instructor-upload-submit">
                            <i class="fas fa-upload" aria-hidden="true"></i> Upload
                        </button>
                    </form>
                </section>

                <aside class="instructor-upload-card instructor-uploaded-modules">
                    <h4>Uploaded modules</h4>
                    <div class="instructor-uploaded-module-list">
                        @forelse ($learningModules as $learningModule)
                            @php
                                $uploadedModuleLevel = $learningModule->type_label;
                            @endphp
                            <article class="instructor-uploaded-module">
                                <div class="instructor-uploaded-module-location">
                                    {{ $learningModule->courseEditorSection?->title ?? 'No qualification' }} › {{ $uploadedModuleLevel }} › {{ $learningModule->name }}
                                </div>
                                <div class="instructor-uploaded-module-actions">
                                    <button type="button"
                                        class="instructor-upload-small-button"
                                        data-upload-create-quiz="{{ $learningModule->id }}"
                                        data-upload-module-name="{{ $learningModule->name }}">
                                        <i class="fas fa-clipboard-question" aria-hidden="true"></i> Create quiz
                                    </button>
                                    <form method="POST" action="{{ route('dashboard.instructor.modules.update', $learningModule) }}" data-upload-module-move-form>
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="instructor_course_editor_section_id" value="{{ $learningModule->instructor_course_editor_section_id }}">
                                        <input type="hidden" name="type" value="{{ $learningModule->course_level }}">
                                        <input type="hidden" name="competency_key" value="{{ $learningModule->competency_key }}">
                                        <input type="hidden" name="return_to" value="upload">
                                        <button type="submit" class="instructor-upload-small-button">Move to selected</button>
                                    </form>
                                    <form method="POST"
                                        action="{{ route('dashboard.instructor.modules.destroy', $learningModule) }}"
                                        onsubmit="return confirm('Permanently delete this module, its topics and student progress, and linked quizzes?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="instructor-upload-small-button is-delete">Delete</button>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <p class="instructor-upload-empty">No modules uploaded yet.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </section>

        <h3 class="section-heading instructor-panel-heading" data-instructor-section="videos"><i class="fas fa-video"></i> Upload Tutorial Video</h3>
        <div class="module-card instructor-panel" id="videos" data-instructor-section="videos">
            <div class="module-header">
                <h4 class="module-title">Add a video lesson to a module</h4>
            </div>
            <div class="module-body">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('dashboard.instructor.tutorial-videos.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="videoModule" class="form-label">Module</label>
                        <select class="form-control" id="videoModule" name="learning_module_id" required>
                            <option value="">Select a module</option>
                            @foreach ($learningModules ?? [] as $learningModule)
                                <option value="{{ $learningModule->id }}" {{ (string) old('learning_module_id') === (string) $learningModule->id ? 'selected' : '' }}>{{ $learningModule->name }}</option>
                            @endforeach
                        </select>
                        @if (($learningModules ?? collect())->isEmpty())
                            <small class="form-text text-muted">Upload a module before adding a video lesson.</small>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="videoTitle" class="form-label">Video lesson title</label>
                        <input type="text" class="form-control" id="videoTitle" name="title" placeholder="e.g., Safe Milk Steaming" value="{{ old('video_edit_key') ? '' : old('title') }}" maxlength="255" required>
                    </div>
                    <div class="form-group">
                        <label for="youtubeUrl" class="form-label">YouTube video link</label>
                        <div class="youtube-dropzone" id="youtubeDropzone">
                            <input type="url" class="form-control" id="youtubeUrl" name="youtube_url" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('youtube_url') }}" maxlength="2048" required>
                            <small class="upload-hint">Paste a YouTube link. This video lesson will appear inside the selected module.</small>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-video"></i> Add Video Lesson
                    </button>
                </form>
                <hr>
                <h5 class="mb-3">Manage video lessons</h5>
                @php
                    $moduleVideoCount = ($learningModules ?? collect())->sum(fn ($module) => $module->topics->where('type', 'video')->count());
                @endphp
                @foreach ($learningModules ?? [] as $learningModule)
                    @foreach ($learningModule->topics->where('type', 'video') as $videoLesson)
                        <div class="border-bottom py-3" data-manage-video-lesson="{{ $videoLesson->id }}">
                            <div class="text-muted small mb-2">Module: {{ $learningModule->name }}</div>
                            <div class="d-flex flex-wrap align-items-end gap-2">
                                <form method="POST" action="{{ route('dashboard.instructor.module-topics.update', $videoLesson) }}" class="flex-grow-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="return_to" value="videos">
                                    <input type="hidden" name="video_edit_key" value="topic-{{ $videoLesson->id }}">
                                    <label class="form-label" for="video-lesson-title-{{ $videoLesson->id }}">Video title</label>
                                    <div class="d-flex gap-2">
                                        <input type="text" class="form-control" id="video-lesson-title-{{ $videoLesson->id }}" name="title" value="{{ old('video_edit_key') === 'topic-'.$videoLesson->id ? old('title') : $videoLesson->title }}" maxlength="255" required>
                                        <button type="submit" class="btn btn-outline-primary">Save title</button>
                                    </div>
                                </form>
                                <form method="POST" action="{{ route('dashboard.instructor.module-topics.destroy', $videoLesson) }}" onsubmit="return confirm('Delete this video lesson? Its student progress and quiz prerequisites will also be removed.')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="return_to" value="videos">
                                    <button type="submit" class="btn btn-outline-danger"><i class="fas fa-trash" aria-hidden="true"></i> Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endforeach
                @if ($moduleVideoCount === 0)
                    <p class="text-muted">You have not added any video lessons yet.</p>
                @endif
                <h5 class="mt-4 mb-3">Previously uploaded standalone tutorials</h5>
                @forelse (($tutorialVideos ?? collect())->where('user_id', $user->id) as $tutorialVideo)
                    <div class="d-flex flex-wrap align-items-end gap-2 border-bottom py-3">
                        <form method="POST" action="{{ route('dashboard.instructor.tutorial-videos.update', $tutorialVideo) }}" class="flex-grow-1">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="video_edit_key" value="tutorial-{{ $tutorialVideo->id }}">
                            <label class="form-label" for="tutorial-title-{{ $tutorialVideo->id }}">Video title</label>
                            <div class="d-flex gap-2">
                                <input type="text" class="form-control" id="tutorial-title-{{ $tutorialVideo->id }}" name="title" value="{{ old('video_edit_key') === 'tutorial-'.$tutorialVideo->id ? old('title') : $tutorialVideo->title }}" maxlength="255" required>
                                <button type="submit" class="btn btn-outline-primary">Save title</button>
                            </div>
                            <div class="text-muted small">{{ $tutorialVideo->duration_minutes }} minutes</div>
                        </form>
                        <form method="POST" action="{{ route('dashboard.instructor.tutorial-videos.destroy', $tutorialVideo) }}" onsubmit="return confirm('Permanently delete this tutorial video?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash" aria-hidden="true"></i> Delete
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="mb-0 text-muted">You have not uploaded any tutorial videos yet.</p>
                @endforelse
            </div>
        </div>

        <h3 class="section-heading instructor-panel-heading" data-instructor-section="quizzes"><i class="fas fa-pen-fancy"></i> Create Quiz</h3>
        <div class="module-card quiz-builder-card instructor-panel" id="quizzes" data-instructor-section="quizzes">
            <div class="module-header">
                <h4 class="module-title">Quizzes</h4>
            </div>
            <div class="module-body">
                <div class="alert alert-info" id="quizCourseHandoffNotice" role="status" hidden></div>
                <div class="quiz-builder-grid">
                    <div class="quiz-builder-toolbar">
                        <strong>Quiz builder</strong>
                        <p>Identification and multiple choice. Students type answers for identification questions.</p>
                    </div>

                    <form method="POST" action="{{ route('dashboard.instructor.quizzes.store') }}" id="quizBuilderForm">
                        @csrf
                        <section class="quiz-rules-card" aria-labelledby="quizRulesTitle">
                            <h5 id="quizRulesTitle">Rules</h5>
                            <div class="quiz-rule-control">
                                <label class="quiz-rule-label" for="passingScore">
                                    <span>Passing score</span>
                                    <strong><output id="passingScoreValue">{{ old('passing_score', 70) }}</output>%</strong>
                                </label>
                                <input type="range" id="passingScore" name="passing_score" min="0" max="100" step="1" value="{{ old('passing_score', 70) }}">
                            </div>
                            <div class="quiz-rule-control">
                                <label class="quiz-rule-label" for="attemptLimit">
                                    <span>Attempts allowed</span>
                                    <strong><output id="attemptLimitValue">{{ (int) old('attempt_limit', 5) === 0 ? 'Unlimited' : old('attempt_limit', 5) }}</output></strong>
                                </label>
                                <select class="form-select" id="attemptLimit" name="attempt_limit">
                                    <option value="0" {{ (string) old('attempt_limit', 5) === '0' ? 'selected' : '' }}>Unlimited</option>
                                    @foreach (range(1, 5) as $limit)
                                        <option value="{{ $limit }}" {{ (string) old('attempt_limit', 5) === (string) $limit ? 'selected' : '' }}>{{ $limit }} {{ \Illuminate\Support\Str::plural('attempt', $limit) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <p>Unlimited attempts keep the student's highest score and stop after they pass. Identification answers ignore capital letters and extra spaces.</p>
                        </section>

                        <div class="quiz-questions-heading">
                            <h5>Questions (<span id="quizQuestionCount">0</span>)</h5>
                        </div>
                        <div class="quiz-question-list" id="quizQuestionList" aria-live="polite">
                            <p class="text-muted mb-0" id="emptyQuestionMessage">No questions added yet.</p>
                        </div>
                        <select id="quizLessonOptions" hidden aria-hidden="true" tabindex="-1">
                            <option value="">No linked lesson</option>
                            @foreach ($learningModules ?? [] as $learningModule)
                                @foreach ($learningModule->topics->where('type', '!=', 'quiz') as $topic)
                                    <option value="{{ $topic->id }}" data-module-id="{{ $learningModule->id }}">{{ $topic->title }}</option>
                                @endforeach
                            @endforeach
                        </select>
                        <div class="quiz-question-actions">
                            <button type="button" class="btn btn-outline-primary" id="addQuizQuestion" aria-controls="quizQuestionList">
                                <i class="fas fa-plus" aria-hidden="true"></i> Add question
                            </button>
                            <small>Question edits update as you type and are saved when you create the quiz.</small>
                            <span class="quiz-question-status" id="quizQuestionStatus" role="status" aria-live="polite"></span>
                        </div>

                        <details class="quiz-settings" id="quizSettings">
                            <summary>Quiz details</summary>
                            <div class="quiz-settings-grid">
                                <div class="form-group">
                                    <label for="quizTitle" class="form-label">Quiz Title</label>
                                    <input type="text" class="form-control" id="quizTitle" name="title" placeholder="e.g., Module 1 Assessment" value="{{ old('title') }}">
                                </div>
                                <div class="form-group">
                                    <label for="quizModule" class="form-label">Associated uploaded module</label>
                                    <select class="form-control" id="quizModule" name="learning_module_id">
                                        <option value="">Select a module</option>
                                        @foreach ($learningModules ?? [] as $learningModule)
                                            <option value="{{ $learningModule->id }}" {{ (string) old('learning_module_id') === (string) $learningModule->id ? 'selected' : '' }}>{{ $learningModule->name }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">The quiz and its student progress will belong to this module.</small>
                                </div>
                                <div class="form-check mb-3">
                                    <input type="hidden" name="requires_lessons" value="0">
                                    <input class="form-check-input" type="checkbox" id="requiresLessons" name="requires_lessons" value="1" {{ old('requires_lessons', '1') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="requiresLessons">Require students to finish selected lessons/topics first</label>
                                </div>
                                <fieldset class="quiz-prerequisites" id="quizPrerequisites">
                                    <legend class="form-label">Lessons/topics required before this quiz</legend>
                                    <p class="small text-muted">Select only the lessons students must complete to unlock this quiz.</p>
                                    @php
                                        $selectedPrerequisiteIds = array_map('strval', (array) old('prerequisite_topic_ids', []));
                                    @endphp
                                    @foreach ($learningModules ?? [] as $learningModule)
                                        <div class="quiz-prerequisite-group" data-module-id="{{ $learningModule->id }}">
                                            <strong>{{ $learningModule->name }}</strong>
                                            @forelse ($learningModule->topics->where('type', '!=', 'quiz') as $topic)
                                                <label class="d-block">
                                                    <input type="checkbox" name="prerequisite_topic_ids[]" value="{{ $topic->id }}" {{ in_array((string) $topic->id, $selectedPrerequisiteIds, true) ? 'checked' : '' }}>
                                                    {{ $topic->title }}
                                                </label>
                                            @empty
                                                <p class="small text-muted mb-0">No lesson or topic has been added to this module.</p>
                                            @endforelse
                                        </div>
                                    @endforeach
                                </fieldset>
                            </div>
                        </details>

                        <div class="form-group mt-3">
                            <label for="quizDeadline" class="form-label">Submission deadline (optional)</label>
                            <input type="datetime-local" class="form-control" id="quizDeadline" name="deadline_at" value="{{ old('deadline_at') }}" aria-describedby="quizDeadlineHelp">
                            <small class="text-muted" id="quizDeadlineHelp">Students must submit the quiz before this date and time. The quiz closes automatically after the deadline.</small>
                        </div>

                        <input type="hidden" name="questions_json" id="questionsJson">
                        <div class="quiz-editor-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Create draft quiz
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <h3 class="section-heading instructor-panel-heading" data-instructor-section="manage"><i class="fas fa-list-check"></i> Manage Modules</h3>
        <div class="module-card instructor-panel" id="module-access" data-instructor-section="manage">
            <div class="module-header">
                <h4 class="module-title">All uploaded units</h4>
            </div>
            <div class="module-body">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
                <div class="module-manage-filters">
                    <label>
                        <span class="visually-hidden">Filter modules by qualification</span>
                        <select class="form-control" id="manageQualificationFilter">
                            <option value="">All qualifications</option>
                            @foreach ($courseEditorIntroBars as $qualification)
                                <option value="{{ $qualification->id }}" data-bartending="{{ \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)) === 'BARTENDINGNCII' ? 'true' : 'false' }}" data-barista="{{ \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)) === 'BARISTANCII' ? 'true' : 'false' }}" data-food-beverage="{{ str_contains(\Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)), 'FOODANDBEVERAGE') ? 'true' : 'false' }}">{{ $qualification->title }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="visually-hidden">Filter modules by level</span>
                        <select class="form-control" id="manageLevelFilter">
                            <option value="">All levels</option>
                            <option value="1. Clean bar area" data-bartending-level>1. Clean bar area</option>
                            <option value="2. Operate bar" data-bartending-level>2. Operate bar</option>
                            <option value="3. Prepare and mix cocktails and non-alcoholic drinks" data-bartending-level>3. Prepare and mix cocktails and non-alcoholic drinks</option>
                            <option value="4. Provide basic wine service" data-bartending-level>4. Provide basic wine service</option>
                            <option value="1. Prepare espresso" data-barista-level>1. Prepare espresso</option>
                            <option value="2. Texture milk" data-barista-level>2. Texture milk</option>
                            <option value="3. Prepare and serve coffee beverages" data-barista-level>3. Prepare and serve coffee beverages</option>
                            <option value="4. Perform basic maintenance of machine and equipment" data-barista-level>4. Perform basic maintenance of machine and equipment</option>
                            <option value="5. Perform basic cashiering and general control procedures" data-barista-level>5. Perform basic cashiering and general control procedures</option>
                            <option value="1. Prepare dining room/restaurant area for service" data-food-beverage-level>1. Prepare dining room/restaurant area for service</option>
                            <option value="2. Provide food and beverage services to guests" data-food-beverage-level>2. Provide food and beverage services to guests</option>
                            <option value="3. Close dining room/restaurant area after service" data-food-beverage-level>3. Close dining room/restaurant area after service</option>
                            <option value="4. Provide room service" data-food-beverage-level>4. Provide room service</option>
                        </select>
                    </label>
                </div>
                <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Qualification</th>
                            <th>Level</th>
                            <th>File type</th>
                            <th>Date uploaded</th>
                            <th>Move / actions</th>
                        </tr>
                    </thead>
                    <tbody>
                @forelse ($learningModules ?? [] as $learningModule)
                    @php
                        $manageCompetencyChoices = \App\Support\CourseCompetencies::forQualification($learningModule->courseEditorSection?->title);
                        $manageCompetency = \App\Support\CourseCompetencies::find($learningModule->courseEditorSection?->title, $learningModule->competency_key);
                        $manageLevelLabel = $manageCompetency['label']
                            ?? ([
                                'introduction' => 'Introduction',
                                'basic' => 'Competency 1',
                                'common' => 'Competency 2',
                                'core' => 'Competency 3',
                            ][$learningModule->course_level] ?? $learningModule->type_label);
                    @endphp
                    <tr class="module-manage-row" data-module-manage-row data-qualification-id="{{ $learningModule->instructor_course_editor_section_id }}" data-level="{{ $manageLevelLabel }}">
                        <td>
                            <strong>{{ $learningModule->name }}</strong>
                            <div class="text-muted small">{{ $learningModule->is_locked ? 'Hidden from students' : 'Available to students' }}</div>
                            <details class="mt-1">
                                <summary>Edit title</summary>
                                <form method="POST" action="{{ route('dashboard.instructor.modules.update', $learningModule) }}" class="d-flex flex-wrap gap-2 mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="visually-hidden" for="moduleTitle-{{ $learningModule->id }}">Unit title</label>
                                    <input class="form-control form-control-sm" id="moduleTitle-{{ $learningModule->id }}" name="name" value="{{ $learningModule->name }}" maxlength="255" required>
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Save title</button>
                                </form>
                            </details>
                        </td>
                        <td>{{ $learningModule->courseEditorSection?->title ?? 'No qualification' }}</td>
                        <td data-module-manage-level-label>{{ $manageLevelLabel }}</td>
                        <td>{{ strtoupper($learningModule->content_type) }}</td>
                        <td>{{ $learningModule->created_at?->format('M d, Y') }}</td>
                        <td>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                            <form method="POST" action="{{ route('dashboard.instructor.modules.update', $learningModule) }}" class="d-flex flex-wrap align-items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label class="visually-hidden" for="moduleQualification-{{ $learningModule->id }}">Qualification</label>
                                <select class="form-control form-control-sm" id="moduleQualification-{{ $learningModule->id }}" name="instructor_course_editor_section_id" data-module-manage-qualification required>
                                    @foreach ($courseEditorIntroBars as $qualification)
                                        <option value="{{ $qualification->id }}" data-bartending="{{ \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)) === 'BARTENDINGNCII' ? 'true' : 'false' }}" data-barista="{{ \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)) === 'BARISTANCII' ? 'true' : 'false' }}" data-food-beverage="{{ str_contains(\Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $qualification->title)), 'FOODANDBEVERAGE') ? 'true' : 'false' }}" {{ $learningModule->instructor_course_editor_section_id === $qualification->id ? 'selected' : '' }}>{{ $qualification->title }}</option>
                                    @endforeach
                                </select>
                                <label class="visually-hidden" for="moduleLevel-{{ $learningModule->id }}">Level</label>
                                <select class="form-control form-control-sm" id="moduleLevel-{{ $learningModule->id }}" name="type" data-module-manage-level required @if ($manageCompetencyChoices !== []) hidden disabled @endif>
                                    @foreach ([
                                        'introduction' => 'Introduction',
                                        'basic' => 'Competency 1',
                                        'common' => 'Competency 2',
                                        'core' => 'Competency 3',
                                    ] as $moduleType => $moduleLabel)
                                        <option value="{{ $moduleType }}" data-default-label="{{ $moduleLabel }}" {{ $learningModule->course_level === $moduleType ? 'selected' : '' }}>
                                            {{ $moduleLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                <label class="visually-hidden" for="moduleCompetency-{{ $learningModule->id }}">Qualification competency</label>
                                <select class="form-control form-control-sm" id="moduleCompetency-{{ $learningModule->id }}" name="competency_key" data-module-manage-competency @if ($manageCompetencyChoices === []) hidden disabled @else required @endif>
                                    @foreach ($courseEditorIntroBars as $competencyQualification)
                                        @foreach (\App\Support\CourseCompetencies::forQualification($competencyQualification->title) as $choice)
                                        <option value="{{ $choice['key'] }}" data-qualification-id="{{ $competencyQualification->id }}" data-type="{{ $choice['type'] }}" {{ $learningModule->competency_key === $choice['key'] && $learningModule->instructor_course_editor_section_id === $competencyQualification->id ? 'selected' : '' }}>{{ $choice['label'] }}</option>
                                        @endforeach
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-outline-primary btn-sm">Move</button>
                            </form>
                            <form method="POST" action="{{ route('dashboard.instructor.modules.lock', $learningModule) }}">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn {{ $learningModule->is_locked ? 'btn-primary' : 'btn-secondary' }}" title="{{ $learningModule->is_locked ? 'Unlock module' : 'Lock module' }}" aria-label="{{ $learningModule->is_locked ? 'Unlock module' : 'Lock module' }}">
                                    <i class="fas {{ $learningModule->is_locked ? 'fa-lock-open' : 'fa-lock' }}" aria-hidden="true"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('dashboard.instructor.modules.destroy', $learningModule) }}" onsubmit="return confirm('Permanently delete this module, its topics and student progress, and any quizzes you created for it?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-trash" aria-hidden="true"></i> Delete
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">No modules have been uploaded yet.</td></tr>
                @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <h3 class="section-heading instructor-panel-heading" data-instructor-section="quizzes"><i class="fas fa-lock"></i> Quiz Access</h3>
        <div class="module-card instructor-panel" id="quiz-access" data-instructor-section="quizzes">
            <div class="module-header">
                <h4 class="module-title">Manage Quiz Availability</h4>
            </div>
            <div class="module-body">
                @forelse ($quizzes ?? [] as $quiz)
                    <div class="quiz-access-row">
                        <div class="quiz-access-info">
                            <strong>{{ $quiz->title }}</strong>
                            <div class="text-muted small">
                                {{ $quiz->is_published ? 'Published' : 'Draft' }}
                                @if ($quiz->learningModule)
                                    · {{ $quiz->learningModule->name }}
                                @endif
                                · {{ $quiz->questions->count() }} {{ \Illuminate\Support\Str::plural('question', $quiz->questions->count()) }}
                            </div>
                            @if ($quiz->deadline_at)
                                <div class="{{ $quiz->deadline_at->isPast() ? 'text-danger' : 'text-muted' }} small">
                                    {{ $quiz->deadline_at->isPast() ? 'Deadline passed' : 'Submit by' }}
                                    {{ $quiz->deadline_at->format('M d, Y g:i A') }}
                                </div>
                            @endif
                        </div>
                        <div class="quiz-access-actions">
                            <a href="{{ route('dashboard.instructor.quizzes.manage', $quiz) }}" class="btn btn-outline-primary">
                                <i class="fas fa-list-check"></i> Manage
                            </a>
                            <form method="POST" action="{{ route('dashboard.instructor.quizzes.lock', $quiz) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn {{ $quiz->is_locked ? 'btn-primary' : 'btn-secondary' }}">
                                    <i class="fas {{ $quiz->is_locked ? 'fa-lock-open' : 'fa-lock' }}"></i>
                                    {{ $quiz->is_locked ? 'Unlock' : 'Lock' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('dashboard.instructor.quizzes.destroy', $quiz) }}" onsubmit="return confirm('Permanently delete this quiz and all of its student attempts?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-trash" aria-hidden="true"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="mb-0 text-muted">No quizzes have been created yet.</p>
                @endforelse
            </div>
        </div>

        <h3 class="section-heading instructor-panel-heading" data-instructor-section="progress"><i class="fas fa-chart-line"></i> Student Progress Monitoring</h3>
        <div class="module-card instructor-panel" id="progress" data-instructor-section="progress">
            <div class="module-header">
                <h4 class="module-title">Student progress</h4>
            </div>
            <div class="module-body">
                <?php if (session('success')): ?>
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                <?php endif; ?>

                <h5>Progress by qualification and level</h5>
                <p class="text-muted">Choose a qualification and level to narrow the list. Open a level to see student names and unit details.</p>
                <div class="module-manage-filters">
                    <label>
                        <span class="visually-hidden">Filter progress by qualification</span>
                        <select class="form-control" id="progressQualificationFilter">
                            <option value="">All qualifications</option>
                            @foreach ($qualificationSummaries as $summary)
                                <option value="{{ $summary['section']->id }}">{{ $summary['section']->title }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="visually-hidden">Filter progress by level</span>
                        <select class="form-control" id="progressLevelFilter">
                            <option value="">All levels</option>
                            @foreach (collect($qualificationSummaries)->flatMap(fn ($summary) => $summary['levels']->pluck('label'))->merge($courseLevels)->unique()->reject(fn ($levelLabel) => in_array($levelLabel, ['Competency 1', 'Competency 2', 'Competency 3'], true)) as $levelLabel)
                                <option value="{{ $levelLabel }}">{{ $levelLabel }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="progress-qualification-list">
                    @foreach ($qualificationSummaries as $summary)
                        @php($levelsWithUnits = $summary['levels']->where('unit_count', '>', 0))
                        <section class="progress-qualification-group" data-progress-qualification-group data-qualification-id="{{ $summary['section']->id }}">
                            <div class="progress-qualification-heading">
                                <h6>{{ $summary['section']->title }}</h6>
                                <span>{{ $summary['unit_count'] }} {{ \Illuminate\Support\Str::plural('unit', $summary['unit_count']) }} · {{ $summary['student_count'] }} students · {{ $summary['progress'] }}% average progress</span>
                            </div>
                            @forelse ($levelsWithUnits as $level)
                                <details class="progress-level-group" data-progress-level-group data-level="{{ $level['label'] }}">
                                    <summary class="progress-level-summary">
                                        <span>{{ $level['label'] }}</span>
                                        <span>{{ $level['unit_count'] }} {{ \Illuminate\Support\Str::plural('unit', $level['unit_count']) }} · {{ $level['progress'] }}% average progress</span>
                                    </summary>
                                    <div class="qualification-progress-table-wrapper">
                                        <table class="qualification-progress-table">
                                            <thead>
                                                <tr>
                                                    <th>Student name</th>
                                                    <th>Units viewed</th>
                                                    <th>Percent progress</th>
                                                    <th>Unit details</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($level['student_rows'] as $studentRow)
                                                    <tr>
                                                        <td>{{ $studentRow['student']->name }}</td>
                                                        <td>{{ $studentRow['units_viewed'] }} / {{ $level['unit_count'] }}</td>
                                                        <td>{{ $studentRow['percent'] }}%</td>
                                                        <td>
                                                            <details>
                                                                <summary>View units</summary>
                                                                <div class="unit-view-detail">
                                                                    <strong>Viewed:</strong>
                                                                    {{ $studentRow['viewed_modules']->pluck('name')->join(', ') ?: 'None' }}
                                                                    <br>
                                                                    <strong>Not viewed:</strong>
                                                                    {{ $studentRow['unviewed_modules']->pluck('name')->join(', ') ?: 'None' }}
                                                                </div>
                                                            </details>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </details>
                            @empty
                                <p class="mb-0 text-muted">No units have been added to this qualification yet.</p>
                            @endforelse
                        </section>
                    @endforeach
                </div>

                <div class="progress-batch-toolbar d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
                    <div>
                        <h5 class="mb-1">All batches</h5>
                        <p class="text-muted mb-0">Create named groups, compare quiz results, and open a batch to review students.</p>
                    </div>
                    <form method="POST" action="{{ route('dashboard.instructor.batches.store') }}" class="d-flex flex-wrap gap-2">
                        <?php echo csrf_field(); ?>
                        <label class="visually-hidden" for="new-instructor-batch">New batch name</label>
                        <input id="new-instructor-batch" name="name" class="form-control" maxlength="100" placeholder="e.g. Batch 1" required>
                        <button type="submit" class="btn btn-primary">Create batch</button>
                    </form>
                </div>

                <?php if ($errors->has('name')): ?><p class="text-danger small" role="alert">{{ $errors->first('name') }}</p><?php endif; ?>
                <?php if ($errors->has('student_id')): ?><p class="text-danger small" role="alert">{{ $errors->first('student_id') }}</p><?php endif; ?>

                <div class="progress-batch-grid">
                    <?php if ($instructorBatches->isEmpty()): ?>
                        <div class="progress-empty">Create a batch to start assigning students and reviewing progress.</div>
                    <?php else: ?>
                    <?php foreach ($instructorBatches as $batch): ?>
                        <?php
                            $batchScores = $batch->students->map(fn ($student) => $studentScores[$student->id]['average'] ?? null)->filter(fn ($score) => $score !== null);
                            $batchNeedsHelp = $batch->students->filter(function ($student) use ($studentScores) {
                                $score = $studentScores[$student->id] ?? null;

                                return $score && $score['accepted_by_quiz']->contains(fn ($quizScore) => ! $quizScore['passed']);
                            })->count();
                        ?>
                        <article class="progress-batch-card">
                            <div class="progress-batch-heading">
                                <h5>{{ $batch->name }}</h5>
                                <span class="badge bg-light text-dark">{{ $batch->students->count() }} {{ \Illuminate\Support\Str::plural('student', $batch->students->count()) }}</span>
                            </div>
                            <div>Avg {{ $batchScores->isNotEmpty() ? (int) round($batchScores->avg()) . '%' : '—' }}</div>
                            <div class="progress" role="progressbar" aria-label="{{ $batch->name }} quiz average" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) round($batchScores->avg() ?? 0) }}">
                                <div class="progress-bar" style="width: {{ (int) round($batchScores->avg() ?? 0) }}%;"></div>
                            </div>
                            <strong class="text-danger">{{ $batchNeedsHelp }} needs help</strong>
                            <button type="button" class="btn btn-outline-primary btn-sm" data-open-progress-batch="{{ $batch->id }}" aria-expanded="false">Open students</button>
                        </article>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php foreach ($instructorBatches as $batch): ?>
                    <section class="progress-batch-detail" data-progress-batch="{{ $batch->id }}" hidden>
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div>
                                <h5 class="mb-1">{{ $batch->name }}</h5>
                                <p class="text-muted mb-0">Quiz scores and submitted answers for students in this batch.</p>
                            </div>
                            <form method="POST" action="{{ route('dashboard.instructor.batches.update', $batch) }}" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <label class="visually-hidden" for="batch-name-{{ $batch->id }}">Batch name</label>
                                <input id="batch-name-{{ $batch->id }}" name="name" class="form-control form-control-sm" value="{{ $batch->name }}" maxlength="100" required>
                                <button type="submit" class="btn btn-outline-primary btn-sm">Rename</button>
                            </form>
                        </div>

                        <?php if (($unassignedStudents ?? collect())->isNotEmpty()): ?>
                            <form method="POST" action="{{ route('dashboard.instructor.batches.students.store', $batch) }}" class="d-flex flex-wrap gap-2 mt-3">
                                <?php echo csrf_field(); ?>
                                <label class="visually-hidden" for="assign-student-{{ $batch->id }}">Assign student</label>
                                <select id="assign-student-{{ $batch->id }}" name="student_id" class="form-select form-select-sm" required>
                                    <option value="">Add a student to {{ $batch->name }}</option>
                                    <?php foreach ($unassignedStudents as $unassignedStudent): ?>
                                        <option value="{{ $unassignedStudent->id }}">{{ $unassignedStudent->name }} · {{ $unassignedStudent->email }}</option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Add student</button>
                            </form>
                        <?php endif; ?>

                        <div class="progress-student-list">
                            <?php if ($batch->students->isEmpty()): ?>
                                <div class="progress-empty">No students are assigned to this batch yet.</div>
                            <?php else: ?>
                            <?php foreach ($batch->students as $student): ?>
                                <?php
                                    $attemptsByQuiz = ($studentAttemptsByStudent[$student->id] ?? collect())->groupBy('quiz_id');
                                    $score = $studentScores[$student->id] ?? null;
                                    $needsHelp = $score && $score['accepted_by_quiz']->contains(fn ($quizScore) => ! $quizScore['passed']);
                                ?>
                                <article class="progress-student-card">
                                    <div class="progress-student-heading">
                                        <div>
                                            <strong>{{ $student->name }}</strong>
                                            <div class="small text-muted">{{ $score ? 'Attempt ' . $score['attempts'] . ' · Average ' . $score['average'] . '%' : 'No quiz attempts yet' }}</div>
                                        </div>
                                        <span class="{{ $needsHelp ? 'text-danger' : ($score ? 'text-success' : 'text-muted') }}">
                                            {{ $needsHelp ? 'Needs help' : ($score ? 'On track' : 'Not taken') }}
                                        </span>
                                        <form method="POST" action="{{ route('dashboard.instructor.batches.students.destroy', [$batch, $student]) }}" onsubmit="return confirm('Remove this student from {{ addslashes($batch->name) }}?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-outline-secondary btn-sm">Remove</button>
                                        </form>
                                    </div>

                                    <?php if ($attemptsByQuiz->isNotEmpty()): ?>
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm progress-student-answers-toggle"
                                            data-toggle-progress-answers="{{ $batch->id }}-{{ $student->id }}"
                                            aria-controls="progress-answers-{{ $batch->id }}-{{ $student->id }}"
                                            aria-expanded="false">
                                            Show quiz details
                                        </button>
                                        <div class="progress-student-answers"
                                            id="progress-answers-{{ $batch->id }}-{{ $student->id }}"
                                            hidden>
                                    <?php foreach ($attemptsByQuiz as $quizAttempts): ?>
                                        <?php
                                            $latestAttempt = $quizAttempts->first();
                                            $isUnlimited = $latestAttempt->quiz->attempt_limit === 0;
                                            $acceptedAttempt = $isUnlimited
                                                ? $quizAttempts->firstWhere('percentage', $quizAttempts->max('percentage'))
                                                : $latestAttempt;
                                        ?>
                                        <section class="progress-quiz-card">
                                            <div class="progress-quiz-heading">
                                                <div>
                                                    <h6>{{ $latestAttempt->quiz->title }}</h6>
                                                    <small class="text-muted">{{ $quizAttempts->count() }} {{ \Illuminate\Support\Str::plural('attempt', $quizAttempts->count()) }}</small>
                                                </div>
                                                <span class="badge rounded-pill {{ $acceptedAttempt->passed ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $isUnlimited ? 'Highest' : 'Latest' }}: {{ $acceptedAttempt->percentage }}% · {{ $acceptedAttempt->passed ? 'Passed' : 'Not passed' }}
                                                </span>
                                            </div>
                                            <div class="progress-attempt-list">
                                            <?php foreach ($quizAttempts->values() as $attemptIndex => $attempt): ?>
                                                <?php $attemptNumber = $quizAttempts->count() - $attemptIndex; ?>
                                                <details class="progress-attempt-detail" <?php if ($attemptIndex === 0): ?>open<?php endif; ?>>
                                                    <summary>
                                                        <span>Attempt {{ $attemptNumber }}</span>
                                                        <span class="badge rounded-pill {{ $attempt->passed ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $attempt->percentage }}% · {{ $attempt->passed ? 'Passed' : 'Not passed' }}
                                                        </span>
                                                        <small class="text-muted">{{ $attempt->submitted_at?->format('M j, Y g:i A') }}</small>
                                                    </summary>
                                                    <ol class="progress-question-list">
                                                <?php foreach ($attempt->answers ?? [] as $answerSnapshot): ?>
                                                    <?php
                                                        $reviewQuestion = $attempt->quiz->questions->firstWhere('id', $answerSnapshot['question_id'] ?? null);
                                                        $answerIsCorrect = (bool) ($answerSnapshot['is_correct'] ?? false);
                                                    ?>
                                                    <?php if ($reviewQuestion): ?>
                                                        <li class="progress-question-answer">
                                                            <div class="progress-question-heading">
                                                                <strong>{{ $reviewQuestion->prompt }}</strong>
                                                                <span class="badge rounded-pill {{ $answerIsCorrect ? 'bg-success' : 'bg-danger' }}">
                                                                    {{ $answerIsCorrect ? 'Correct' : 'Incorrect' }}
                                                                </span>
                                                            </div>
                                                            <div class="progress-question-response">
                                                                <div>
                                                                    <small class="d-block text-muted">Student answer</small>
                                                                    <strong class="{{ $answerIsCorrect ? 'text-success' : 'text-danger' }}">{{ $answerSnapshot['answer'] ?? 'No answer' }}</strong>
                                                                </div>
                                                                <?php if (! $answerIsCorrect): ?>
                                                                    <div>
                                                                        <small class="d-block text-muted">Correct answer</small>
                                                                        <strong>{{ $reviewQuestion->correct_answer }}</strong>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </li>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                                    </ol>
                                                </details>
                                            <?php endforeach; ?>
                                            </div>
                                        </section>
                                    <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
                </div>
            </div>
        </div>

    </main>
    <nav class="instructor-mobile-nav" aria-label="Instructor navigation">
        <a href="#dashboard" data-instructor-panel="dashboard"><i class="fas fa-house" aria-hidden="true"></i><span>Home</span></a>
        <a href="#course-editor" data-instructor-panel="course-editor"><i class="fas fa-book" aria-hidden="true"></i><span>Courses</span></a>
        <a href="#upload" data-instructor-panel="upload"><i class="fas fa-upload" aria-hidden="true"></i><span>Upload</span></a>
        <a href="#quizzes" data-instructor-panel="quizzes"><i class="fas fa-pen-to-square" aria-hidden="true"></i><span>Quizzes</span></a>
        <a href="#progress" data-instructor-panel="progress"><i class="fas fa-chart-column" aria-hidden="true"></i><span>Progress</span></a>
    </nav>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const instructorPanelLinks = document.querySelectorAll('[data-instructor-panel]');
        const instructorPanels = document.querySelectorAll('[data-instructor-section]');
        const instructorHeader = document.querySelector('.instructor-dashboard-shell .dashboard-header');
        let activeQualificationId = null;
        let activeModuleType = 'basic';

        function showInstructorPanel(panelName) {
            const activePanelNames = [panelName];
            instructorPanels.forEach(function (panel) {
                panel.style.display = activePanelNames.includes(panel.dataset.instructorSection) ? '' : 'none';
            });
            instructorHeader.style.display = panelName === 'dashboard' ? '' : 'none';
            instructorPanelLinks.forEach(function (link) {
                link.classList.toggle('active', link.dataset.instructorPanel === panelName);
            });
        }

        const moduleQualificationSelect = document.getElementById('moduleEditorSectionId');
        const moduleLevelSelect = document.getElementById('moduleType');
        const moduleCompetencyKey = document.getElementById('moduleCompetencyKey');
        const moduleTitleInput = document.getElementById('moduleName');
        const uploadQualificationButtons = document.querySelectorAll('[data-upload-qualification]');
        const uploadLevelButtons = document.querySelectorAll('[data-upload-level]');
        let uploadQualificationFallback = '';

        function selectUploadChoice(buttons, attribute, value) {
            buttons.forEach(function (button) {
                const isSelected = button.dataset[attribute] === String(value);
                button.classList.toggle('is-selected', isSelected);
                button.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            });
        }

        function setUploadQualification(value, fallbackTitle) {
            moduleQualificationSelect.value = value || '';
            uploadQualificationFallback = fallbackTitle || '';
            selectUploadChoice(uploadQualificationButtons, 'uploadQualification', value || '');
            updateUploadLevelChoices();
            updateModuleUploadPreview();
        }

        function updateUploadLevelChoices() {
            const selectedQualification = Array.from(uploadQualificationButtons).find(function (button) {
                return button.dataset.uploadQualification === moduleQualificationSelect.value;
            });
            const isBartending = selectedQualification?.dataset.uploadQualificationBartending === 'true';
            const isBarista = selectedQualification?.dataset.uploadQualificationBarista === 'true';
            const isFoodBeverage = selectedQualification?.dataset.uploadQualificationFoodBeverage === 'true';
            const isSpecificQualification = isBartending || isBarista || isFoodBeverage;

            uploadLevelButtons.forEach(function (button) {
                const isIntroduction = button.dataset.uploadLevel === 'introduction';
                button.hidden = (isIntroduction && !isBartending)
                    || (button.hasAttribute('data-upload-level-standard') && isSpecificQualification)
                    || (button.hasAttribute('data-upload-level-barista-only') && !isBarista)
                    || (button.hasAttribute('data-upload-level-bartending-only') && !isBartending)
                    || (button.hasAttribute('data-upload-level-food-beverage-only') && !isFoodBeverage)
                    || (isSpecificQualification && !button.hasAttribute('data-upload-level-standard')
                        && !(isBarista && button.hasAttribute('data-upload-level-barista-only'))
                        && !(isBartending && button.hasAttribute('data-upload-level-bartending-only'))
                        && !(isFoodBeverage && button.hasAttribute('data-upload-level-food-beverage-only')));
                if (!button.hidden) {
                    button.textContent = isBartending
                        && button.hasAttribute('data-upload-level-standard')
                        ? button.dataset.uploadLevelBartendingLabel
                        : (button.dataset.uploadLevelLabel || button.dataset.uploadLevelDefaultLabel);
                }
            });

            if (!isBartending && moduleLevelSelect.value === 'introduction') {
                moduleLevelSelect.value = 'basic';
            }
            const selectedButton = Array.from(uploadLevelButtons).find(function (button) {
                return button.classList.contains('is-selected');
            });
            if (!selectedButton || selectedButton.hidden || selectedButton.dataset.uploadLevel !== moduleLevelSelect.value) {
                const firstAvailableButton = Array.from(uploadLevelButtons).find(function (button) {
                    return !button.hidden;
                });
                if (firstAvailableButton) {
                    setUploadLevel(firstAvailableButton.dataset.uploadLevel, firstAvailableButton.dataset.uploadLevelKey);
                }
            }
        }

        function setUploadLevel(value, choiceKey) {
            moduleLevelSelect.value = value || '';
            const availableChoices = Array.from(uploadLevelButtons).filter(function (button) {
                return !button.hidden && button.dataset.uploadLevel === moduleLevelSelect.value;
            });
            const selectedButton = availableChoices.find(function (button) {
                return choiceKey ? button.dataset.uploadLevelKey === choiceKey : true;
            });
            uploadLevelButtons.forEach(function (button) {
                const isSelected = button === selectedButton;
                button.classList.toggle('is-selected', isSelected);
                button.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            });
            moduleCompetencyKey.value = selectedButton?.dataset.uploadLevelKey || '';
            updateModuleUploadPreview();
        }

        function updateModuleUploadPreview() {
            const qualificationButton = Array.from(uploadQualificationButtons).find(function (button) {
                return button.dataset.uploadQualification === moduleQualificationSelect.value;
            });
            const levelButton = Array.from(uploadLevelButtons).find(function (button) {
                return button.classList.contains('is-selected');
            });
            const qualification = qualificationButton?.textContent.trim() || uploadQualificationFallback || 'Select a qualification';
            const level = levelButton?.textContent.trim() || moduleLevelSelect.value || 'Select a level';
            const title = moduleTitleInput.value.trim() || 'Module title';
            document.getElementById('moduleUploadPreview').textContent = qualification + ' › ' + level + ' › ' + title;
        }

        uploadQualificationButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                setUploadQualification(button.dataset.uploadQualification);
            });
        });
        uploadLevelButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                setUploadLevel(button.dataset.uploadLevel, button.dataset.uploadLevelKey);
            });
        });
        moduleTitleInput.addEventListener('input', updateModuleUploadPreview);
        updateUploadLevelChoices();
        updateModuleUploadPreview();

        document.querySelectorAll('[data-upload-module-move-form]').forEach(function (form) {
            form.addEventListener('submit', function () {
                form.querySelector('[name="instructor_course_editor_section_id"]').value = moduleQualificationSelect.value;
                form.querySelector('[name="type"]').value = moduleLevelSelect.value;
                form.querySelector('[name="competency_key"]').value = moduleCompetencyKey.value;
            });
        });

        document.querySelectorAll('[data-upload-create-quiz]').forEach(function (button) {
            button.addEventListener('click', function () {
                const quizModule = document.getElementById('quizModule');
                const moduleId = button.dataset.uploadCreateQuiz;
                const moduleName = button.dataset.uploadModuleName;
                quizModule.value = moduleId;
                quizModule.dispatchEvent(new Event('change', { bubbles: true }));
                document.getElementById('quizSettings').open = true;
                const handoffNotice = document.getElementById('quizCourseHandoffNotice');
                handoffNotice.textContent = 'Creating a quiz for ' + moduleName + '. Add your questions and quiz details below.';
                handoffNotice.hidden = false;
                showInstructorPanel('quizzes');
                window.history.replaceState(null, '', '#quizzes');
                document.getElementById('quizzes').scrollIntoView({ behavior: 'smooth', block: 'start' });
                document.getElementById('quizTitle').focus({ preventScroll: true });
            });
        });

        instructorPanelLinks.forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                const panelName = link.dataset.instructorPanel;
                window.history.replaceState(null, '', '#' + panelName);
                showInstructorPanel(panelName);
                if (panelName === 'course-editor') {
                    activeQualificationId = null;
                    showInstructorCourseCatalog();
                }
                if (panelName === 'upload' && activeQualificationId) {
                    const activeQualification = Array.from(uploadQualificationButtons).find(function (button) {
                        return button.dataset.uploadQualification === activeQualificationId;
                    });
                    setUploadQualification(activeQualificationId, activeQualification?.textContent.trim());
                    setUploadLevel(activeModuleType);
                }
                if (link.dataset.instructorModuleType) {
                    const moduleUploadPanel = document.getElementById('modules');
                    const customSection = link.closest('.course-editor-custom-section');
                    const sectionTitle = link.dataset.instructorCourseSectionTitle || customSection?.dataset.courseEditorSectionTitle;
                    setUploadLevel(link.dataset.instructorModuleType);
                    setUploadQualification(link.dataset.instructorCourseSectionId || '', sectionTitle);
                    moduleUploadPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    document.getElementById('moduleName').focus({ preventScroll: true });
                }
                updateModuleUploadPreview();
            });
        });

        document.querySelectorAll('[data-instructor-open-qualification]').forEach(function (button) {
            button.addEventListener('click', function () {
                const qualificationId = button.dataset.instructorOpenQualification;
                showInstructorPanel('course-editor');
                showInstructorQualification(qualificationId);
                window.history.replaceState(null, '', '#course-editor');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        const initialInstructorSection = window.location.hash.slice(1);
        const initialInstructorPanel = {
            'modules': 'upload',
            'upload': 'upload',
            'module-access': 'manage',
            'manage': 'manage',
            'quiz-access': 'quizzes',
        }[initialInstructorSection] || initialInstructorSection;
        showInstructorPanel(['course-editor', 'upload', 'manage', 'videos', 'quizzes', 'progress', 'profile'].includes(initialInstructorPanel) ? initialInstructorPanel : 'dashboard');
        document.querySelector('.instructor-dashboard-shell')?.classList.add('is-ready');
        if (['module-access', 'quiz-access'].includes(initialInstructorSection)) {
            document.getElementById(initialInstructorSection)?.scrollIntoView({ block: 'start' });
        }

        const manageQualificationFilter = document.getElementById('manageQualificationFilter');
        const manageLevelFilter = document.getElementById('manageLevelFilter');
        function updateManageLevelFilterOptions() {
            const isBartending = manageQualificationFilter.selectedOptions[0]?.dataset.bartending === 'true';
            const isBarista = manageQualificationFilter.selectedOptions[0]?.dataset.barista === 'true';
            const isFoodBeverage = manageQualificationFilter.selectedOptions[0]?.dataset.foodBeverage === 'true';
            const hasQualification = Boolean(manageQualificationFilter.value);
            manageLevelFilter.querySelectorAll('option').forEach(function (option) {
                option.hidden = option.value !== '' && (
                    hasQualification && (
                        (isBartending && !option.hasAttribute('data-bartending-level'))
                        || (isBarista && !option.hasAttribute('data-barista-level'))
                        || (isFoodBeverage && !option.hasAttribute('data-food-beverage-level'))
                        || (!isBartending && !isBarista && !isFoodBeverage)
                    )
                );
            });
            if (manageLevelFilter.selectedOptions[0]?.hidden) {
                manageLevelFilter.value = '';
            }
        }
        function filterManagedModules() {
            document.querySelectorAll('[data-module-manage-row]').forEach(function (row) {
                const qualificationMatches = !manageQualificationFilter.value || row.dataset.qualificationId === manageQualificationFilter.value;
                const levelMatches = !manageLevelFilter.value || row.dataset.level === manageLevelFilter.value;
                row.hidden = !qualificationMatches || !levelMatches;
            });
        }
        manageQualificationFilter.addEventListener('change', function () {
            updateManageLevelFilterOptions();
            filterManagedModules();
        });
        manageLevelFilter.addEventListener('change', filterManagedModules);
        updateManageLevelFilterOptions();

        document.querySelectorAll('[data-module-manage-row]').forEach(function (row) {
            const qualificationSelect = row.querySelector('[data-module-manage-qualification]');
            const levelSelect = row.querySelector('[data-module-manage-level]');
            const competencySelect = row.querySelector('[data-module-manage-competency]');
            const levelLabel = row.querySelector('[data-module-manage-level-label]');

            function updateManagedModuleLevelLabels() {
                const hasQualificationCompetencies = Array.from(competencySelect.options).some(function (option) {
                    return option.dataset.qualificationId === qualificationSelect.value;
                });
                levelSelect.hidden = hasQualificationCompetencies;
                levelSelect.disabled = hasQualificationCompetencies;
                levelSelect.required = !hasQualificationCompetencies;
                competencySelect.hidden = !hasQualificationCompetencies;
                competencySelect.disabled = !hasQualificationCompetencies;
                competencySelect.required = hasQualificationCompetencies;
                competencySelect.querySelectorAll('option').forEach(function (option) {
                    option.hidden = option.dataset.qualificationId !== qualificationSelect.value;
                });

                if (hasQualificationCompetencies && competencySelect.selectedOptions[0]?.hidden) {
                    const firstCompetency = Array.from(competencySelect.options).find(function (option) {
                        return !option.hidden;
                    });
                    if (firstCompetency) {
                        firstCompetency.selected = true;
                    }
                }

                const selectedCompetency = competencySelect.selectedOptions[0];
                if (hasQualificationCompetencies && selectedCompetency) {
                    levelSelect.value = selectedCompetency.dataset.type;
                }
                if (levelSelect.selectedOptions[0]?.hidden) {
                    const replacementOption = Array.from(levelSelect.options).find(function (option) {
                        return !option.hidden && option.value === levelSelect.value;
                    }) || Array.from(levelSelect.options).find(function (option) {
                        return !option.hidden;
                    });
                    if (replacementOption) {
                        replacementOption.selected = true;
                    }
                }

                const selectedOption = levelSelect.selectedOptions[0];
                const selectedLabel = hasQualificationCompetencies
                    ? selectedCompetency?.textContent.trim() || ''
                    : selectedOption?.textContent.trim() || '';
                row.dataset.qualificationId = qualificationSelect.value;
                row.dataset.level = selectedLabel;
                levelLabel.textContent = selectedLabel;
                filterManagedModules();
            }

            qualificationSelect.addEventListener('change', updateManagedModuleLevelLabels);
            levelSelect.addEventListener('change', updateManagedModuleLevelLabels);
            competencySelect.addEventListener('change', updateManagedModuleLevelLabels);
            updateManagedModuleLevelLabels();
        });

        const progressQualificationFilter = document.getElementById('progressQualificationFilter');
        const progressLevelFilter = document.getElementById('progressLevelFilter');
        function filterStudentProgress() {
            document.querySelectorAll('[data-progress-qualification-group]').forEach(function (qualificationGroup) {
                const qualificationMatches = !progressQualificationFilter.value || qualificationGroup.dataset.qualificationId === progressQualificationFilter.value;
                let hasMatchingLevel = false;

                qualificationGroup.querySelectorAll('[data-progress-level-group]').forEach(function (levelGroup) {
                    const levelMatches = !progressLevelFilter.value || levelGroup.dataset.level === progressLevelFilter.value;
                    levelGroup.hidden = !levelMatches;
                    hasMatchingLevel = hasMatchingLevel || levelMatches;
                });

                qualificationGroup.hidden = !qualificationMatches || !hasMatchingLevel;
            });
        }
        progressQualificationFilter.addEventListener('change', filterStudentProgress);
        progressLevelFilter.addEventListener('change', filterStudentProgress);

        document.querySelectorAll('[data-open-progress-batch]').forEach(function (button) {
            button.addEventListener('click', function () {
                const detail = document.querySelector('[data-progress-batch="' + button.dataset.openProgressBatch + '"]');
                if (!detail) {
                    return;
                }
                const isOpen = button.getAttribute('aria-expanded') === 'true';
                if (!isOpen) {
                    document.querySelectorAll('[data-open-progress-batch]').forEach(function (otherButton) {
                        if (otherButton === button) {
                            return;
                        }

                        otherButton.setAttribute('aria-expanded', 'false');
                        otherButton.textContent = 'Open students';
                        const otherDetail = document.querySelector('[data-progress-batch="' + otherButton.dataset.openProgressBatch + '"]');
                        if (otherDetail) {
                            otherDetail.hidden = true;
                        }
                    });
                }
                button.setAttribute('aria-expanded', String(!isOpen));
                button.textContent = isOpen ? 'Open students' : 'Close students';
                detail.hidden = isOpen;
            });
        });

        document.querySelectorAll('[data-toggle-progress-answers]').forEach(function (button) {
            button.addEventListener('click', function () {
                const answers = document.getElementById(button.getAttribute('aria-controls'));
                if (!answers) {
                    return;
                }

                const expanded = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', String(!expanded));
                button.textContent = expanded ? 'Show quiz details' : 'Hide quiz details';
                answers.hidden = expanded;
            });
        });

        const instructorCourseCatalog = document.querySelector('[data-instructor-course-catalog]');
        const instructorModuleList = instructorCourseCatalog.querySelector('[data-instructor-module-list]');
        const instructorCourseDetails = Array.from(document.querySelectorAll('[data-instructor-course-detail]'));

        function showInstructorCourseCatalog() {
            instructorCourseCatalog.hidden = false;
            instructorModuleList.hidden = false;
            activeQualificationId = null;
            activeModuleType = 'basic';
            instructorCourseCatalog.querySelectorAll('.course-editor-custom-section').forEach(function (section) {
                section.hidden = true;
            });
            instructorCourseCatalog.querySelectorAll('[data-instructor-module-page]').forEach(function (page) {
                page.hidden = true;
            });
            instructorCourseDetails.forEach(function (course) {
                course.hidden = true;
            });
        }

        function showInstructorQualification(qualificationId) {
            activeQualificationId = String(qualificationId);
            activeModuleType = 'basic';
            instructorCourseCatalog.hidden = false;
            instructorModuleList.hidden = true;
            instructorCourseCatalog.querySelectorAll('.course-editor-custom-section').forEach(function (section) {
                section.hidden = section.dataset.courseEditorSectionId !== activeQualificationId;
            });
            instructorCourseCatalog.querySelectorAll('[data-instructor-module-page]').forEach(function (page) {
                page.hidden = true;
            });
            instructorCourseDetails.forEach(function (course) {
                course.hidden = true;
            });
            showInstructorModulePage('custom-' + activeQualificationId + '-basic');
        }

        function showInstructorModulePage(slug, competencyCardKey) {
            instructorCourseCatalog.hidden = false;
            instructorModuleList.hidden = true;
            const levelSlug = slug.split('-').pop();
            activeModuleType = {
                introduction: 'introduction',
                basic: 'basic',
                common: 'common',
                core: 'core',
            }[levelSlug] || activeModuleType;
            const targetPage = instructorCourseCatalog.querySelector('[data-instructor-module-page="' + slug + '"]');
            const qualificationSection = targetPage?.closest('.course-editor-custom-section');
            if (qualificationSection) {
                activeQualificationId = qualificationSection.dataset.courseEditorSectionId;
            }
            instructorCourseCatalog.querySelectorAll('.course-editor-custom-section').forEach(function (section) {
                section.hidden = activeQualificationId !== null && section.dataset.courseEditorSectionId !== activeQualificationId;
            });
            instructorCourseCatalog.querySelectorAll('[data-instructor-module-page]').forEach(function (page) {
                page.hidden = page.dataset.instructorModulePage !== slug;
            });
            const matchingCompetencyCard = Array.from(instructorCourseCatalog.querySelectorAll('[data-instructor-competency-card]'))
                .find(function (card) {
                    return card.dataset.instructorOpenModulePage === slug;
                });
            const activeCompetencyCardKey = competencyCardKey || matchingCompetencyCard?.dataset.instructorCompetencyCard;
            instructorCourseCatalog.querySelectorAll('[data-instructor-course-editor-type-card]').forEach(function (card) {
                const isActive = card.dataset.instructorCompetencyCard
                    ? card.dataset.instructorCompetencyCard === activeCompetencyCardKey
                    : card.dataset.instructorOpenModulePage === slug;
                card.classList.toggle('is-active', isActive);
                card.setAttribute('aria-pressed', String(isActive));
            });
            instructorCourseDetails.forEach(function (course) {
                course.hidden = true;
            });
            targetPage?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        instructorCourseCatalog.querySelectorAll('[data-instructor-open-module-page]').forEach(function (button) {
            button.addEventListener('click', function () {
                const section = button.closest('.course-editor-custom-section');
                activeQualificationId = section?.dataset.courseEditorSectionId || activeQualificationId;
                showInstructorModulePage(button.dataset.instructorOpenModulePage, button.dataset.instructorCompetencyCard);
            });
        });

        instructorCourseCatalog.querySelectorAll('[data-instructor-back-module-list]').forEach(function (button) {
            button.addEventListener('click', showInstructorCourseCatalog);
        });

        document.querySelectorAll('[data-instructor-open-course]').forEach(function (button) {
            button.addEventListener('click', function () {
                const course = instructorCourseDetails.find(function (item) {
                    return item.dataset.instructorCourseDetail === button.dataset.instructorOpenCourse;
                });
                if (!course) {
                    return;
                }

                showInstructorPanel('course-editor');
                instructorCourseCatalog.hidden = true;
                instructorCourseDetails.forEach(function (item) {
                    item.hidden = item !== course;
                });
                course.querySelector('[data-instructor-course-lesson-reader]').hidden = true;
                course.querySelector('.instructor-course-content').hidden = false;
                const topicId = button.dataset.instructorOpenTopicTarget;
                if (topicId) {
                    course.querySelector('[data-instructor-open-topic="' + topicId + '"]')?.click();
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        document.querySelectorAll('[data-instructor-back-catalog]').forEach(function (button) {
            button.addEventListener('click', showInstructorCourseCatalog);
        });

        instructorCourseDetails.forEach(function (course) {
            const lessonReader = course.querySelector('[data-instructor-course-lesson-reader]');
            const lessonScreens = Array.from(course.querySelectorAll('[data-instructor-course-lesson]'));

            course.querySelector('[data-add-video-for-module]')?.addEventListener('click', function () {
                const videoModule = document.getElementById('videoModule');
                videoModule.value = course.dataset.instructorCourseDetail;
                showInstructorPanel('videos');
                window.history.replaceState(null, '', '#videos');
                document.getElementById('videos').scrollIntoView({ behavior: 'smooth', block: 'start' });
                document.getElementById('videoTitle').focus({ preventScroll: true });
            });

            course.querySelector('[data-create-quiz-for-module]')?.addEventListener('click', function () {
                const quizModule = document.getElementById('quizModule');
                const courseName = course.querySelector('[data-course-edit-name]').textContent.trim();
                quizModule.value = course.dataset.instructorCourseDetail;
                quizModule.dispatchEvent(new Event('change', { bubbles: true }));
                document.getElementById('quizSettings').open = true;
                const handoffNotice = document.getElementById('quizCourseHandoffNotice');
                handoffNotice.textContent = 'Creating a quiz for ' + courseName + '. Add your questions and quiz details below.';
                handoffNotice.hidden = false;
                showInstructorPanel('quizzes');
                window.history.replaceState(null, '', '#quizzes');
                document.getElementById('quizzes').scrollIntoView({ behavior: 'smooth', block: 'start' });
                document.getElementById('quizTitle').focus({ preventScroll: true });
            });

            function showInstructorLesson(topicId, scrollToReader = true) {
                const selectedLesson = lessonScreens.find(function (lesson) {
                    return lesson.dataset.instructorCourseLesson === topicId;
                });
                if (!selectedLesson) {
                    return;
                }

                course.querySelector('.instructor-course-content').hidden = true;
                lessonReader.hidden = false;
                lessonScreens.forEach(function (lesson) {
                    lesson.hidden = lesson !== selectedLesson;
                });
                const selectedIndex = lessonScreens.indexOf(selectedLesson);
                course.querySelectorAll('[data-instructor-lesson-previous]').forEach(function (button) {
                    button.hidden = selectedIndex === 0;
                    button.dataset.instructorPreviousTopic = lessonScreens[selectedIndex - 1]?.dataset.instructorCourseLesson || '';
                });
                course.querySelectorAll('[data-instructor-lesson-next]').forEach(function (button) {
                    button.hidden = selectedIndex === lessonScreens.length - 1;
                    button.dataset.instructorNextTopic = lessonScreens[selectedIndex + 1]?.dataset.instructorCourseLesson || '';
                });
                if (scrollToReader) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }

            course.querySelectorAll('[data-instructor-open-topic]').forEach(function (button) {
                button.addEventListener('click', function (event) {
                    if (instructorCourseEditor.classList.contains('is-edit-mode')
                        && event.target.closest('[contenteditable="true"]')) {
                        event.preventDefault();
                        return;
                    }
                    showInstructorLesson(button.dataset.instructorOpenTopic);
                });
            });

            course.querySelectorAll('[data-instructor-lesson-previous]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (button.dataset.instructorPreviousTopic) {
                        showInstructorLesson(button.dataset.instructorPreviousTopic, false);
                    }
                });
            });

            course.querySelectorAll('[data-instructor-lesson-next]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (button.dataset.instructorNextTopic) {
                        showInstructorLesson(button.dataset.instructorNextTopic, false);
                    }
                });
            });

            course.querySelectorAll('[data-upload-lesson-pdf]').forEach(function (input) {
                input.addEventListener('change', async function () {
                    const file = input.files?.[0];
                    if (!file) {
                        return;
                    }

                    const status = input.closest('[data-instructor-course-lesson]')
                        ?.querySelector('[data-lesson-pdf-status]');
                    const stageContent = input.closest('[data-instructor-course-lesson]')
                        ?.querySelector('[data-lesson-stage-content]');
                    const label = input.closest('label')?.querySelector('[data-lesson-pdf-label]');
                    if (!status || !stageContent || !label) {
                        throw new Error('Could not find the lesson PDF display area.');
                    }

                    const formData = new FormData();
                    formData.append('lesson_pdf', file);
                    status.textContent = 'Uploading PDF...';
                    input.disabled = true;

                    try {
                        const response = await fetch(input.dataset.uploadLessonPdf, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: formData,
                        });
                        const result = await response.json();
                        if (!response.ok) {
                            throw new Error(result.errors?.lesson_pdf?.[0] || result.message || 'The lesson PDF could not be uploaded.');
                        }

                        const frame = document.createElement('iframe');
                        frame.src = result.pdf_url + '#view=FitH&toolbar=0&navpanes=0';
                        frame.title = input.closest('[data-instructor-course-lesson]').querySelector('h2')?.textContent.trim() + ' lesson PDF';
                        frame.dataset.topicLessonPdfFrame = '';
                        stageContent.replaceChildren(frame);
                        label.textContent = 'Replace lesson PDF';
                        status.textContent = 'Lesson PDF uploaded.';
                        input.value = '';
                    } catch (error) {
                        status.textContent = error.message;
                    } finally {
                        input.disabled = false;
                    }
                });
            });

            course.querySelectorAll('[data-instructor-back-lessons]').forEach(function (button) {
                button.addEventListener('click', function () {
                    lessonReader.hidden = true;
                    course.querySelector('.instructor-course-content').hidden = false;
                });
            });

            const topicForm = course.querySelector('[data-course-topic-form]');
            const topicFormToggle = course.querySelector('[data-toggle-topic-form]');
            if (topicForm && topicFormToggle) {
                const topicTypeSelect = topicForm.querySelector('[name="type"]');
                const contentTypeFields = topicForm.querySelector('[data-topic-content-type-fields]');
                const textFields = topicForm.querySelector('[data-topic-text-fields]');
                const textContent = textFields.querySelector('textarea[name="content"]');
                const videoUrlFields = topicForm.querySelector('[data-topic-video-url-fields]');
                const videoUrl = videoUrlFields.querySelector('input[name="content"]');

                function updateTopicFormFields() {
                    const topicType = topicTypeSelect.value;
                    const isVideo = topicType === 'video';
                    const isLesson = topicType === 'lesson';
                    videoUrlFields.hidden = !isVideo;
                    videoUrl.disabled = !isVideo;
                    videoUrl.required = isVideo;
                    textFields.hidden = isVideo || topicType === 'quiz';
                    textContent.disabled = isVideo || topicType === 'quiz';
                    contentTypeFields.hidden = !isLesson;
                    contentTypeFields.querySelector('select').disabled = !isLesson;
                }

                topicTypeSelect.addEventListener('change', function () {
                    if (topicTypeSelect.value === 'quiz') {
                        const selectedModule = document.getElementById('quizModule');
                        const quizTitle = document.getElementById('quizTitle');
                        const courseName = course.querySelector('[data-course-edit-name]').textContent.trim();
                        const topicTitle = topicForm.querySelector('[name="title"]').value.trim();

                        topicForm.hidden = true;
                        selectedModule.value = course.dataset.instructorCourseDetail;
                        selectedModule.dispatchEvent(new Event('change', { bubbles: true }));
                        if (topicTitle) {
                            quizTitle.value = topicTitle;
                        }
                        document.getElementById('quizSettings').open = true;
                        const handoffNotice = document.getElementById('quizCourseHandoffNotice');
                        handoffNotice.textContent = 'Creating a quiz for ' + courseName + '. Add your questions and quiz details below.';
                        handoffNotice.hidden = false;
                        window.history.replaceState(null, '', '#quizzes');
                        showInstructorPanel('quizzes');
                        document.getElementById('quizzes').scrollIntoView({ behavior: 'smooth', block: 'start' });
                        quizTitle.focus({ preventScroll: true });
                        return;
                    }

                    updateTopicFormFields();
                });
                updateTopicFormFields();

                topicFormToggle.addEventListener('click', function () {
                    topicForm.hidden = !topicForm.hidden;
                    if (!topicForm.hidden) {
                        topicForm.querySelector('[name="title"]').focus();
                    }
                });

                topicForm.querySelector('[data-cancel-topic-form]').addEventListener('click', function () {
                    topicForm.reset();
                    updateTopicFormFields();
                    topicForm.querySelector('[data-topic-form-error]').textContent = '';
                    topicForm.hidden = true;
                });

                topicForm.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    const submitButton = topicForm.querySelector('[type="submit"]');
                    const errorMessage = topicForm.querySelector('[data-topic-form-error]');
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    const payload = Object.fromEntries(new FormData(topicForm).entries());
                    submitButton.disabled = true;
                    errorMessage.textContent = '';

                    try {
                        const response = await fetch(topicForm.dataset.storeUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify(payload),
                        });
                        const result = await response.json();
                        if (!response.ok) {
                            throw new Error(result.message || 'Could not add this topic.');
                        }

                        sessionStorage.setItem('instructorCourseEditorOpen', course.dataset.instructorCourseDetail);
                        window.location.reload();
                    } catch (error) {
                        errorMessage.textContent = error.message;
                        submitButton.disabled = false;
                    }
                });
            }
        });

        try {
            const courseToReopen = sessionStorage.getItem('instructorCourseEditorOpen');
            if (courseToReopen) {
                sessionStorage.removeItem('instructorCourseEditorOpen');
                document.querySelector('[data-instructor-open-course="' + courseToReopen + '"]')?.click();
            }
        } catch (error) {
            sessionStorage.removeItem('instructorCourseEditorOpen');
        }

        const instructorCourseEditor = document.getElementById('course-editor');
        const myCoursesEditToggle = document.getElementById('readerEditToggle');
        const myCoursesSaveButton = document.getElementById('readerSaveAll');
        const myCoursesEditStatus = document.getElementById('instructorCourseEditStatus');
        const getCourseEditFields = function () {
            return instructorCourseEditor.querySelectorAll('[data-course-edit-name], [data-course-edit-topic-title], [data-course-edit-overview-label]');
        };
        let savedIntroBars = @json($courseEditorIntroBars->pluck('title')->values());
        let isCourseEditMode = false;

        function bindOverviewEditField(field) {
            field.addEventListener('click', function (event) {
                if (isCourseEditMode) {
                    event.stopPropagation();
                }
            });
            field.addEventListener('keydown', function (event) {
                if (isCourseEditMode) {
                    event.stopPropagation();
                    if (event.key === 'Enter') {
                        event.preventDefault();
                    }
                }
            });
        }

        instructorCourseEditor.querySelectorAll('[data-course-edit-overview-label], [data-course-edit-extra-intro]').forEach(bindOverviewEditField);

        const addQualificationBarButton = instructorCourseEditor.querySelector('[data-course-add-intro-bar]');
        if (addQualificationBarButton) {
            addQualificationBarButton.addEventListener('click', function () {
                if (!isCourseEditMode) {
                    return;
                }

                const section = document.createElement('div');
                section.className = 'course-editor-custom-section';
                section.dataset.courseEditorSectionTitle = 'New Introduction';
                section.dataset.courseEditNewIntro = 'true';
                const barHeading = document.createElement('div');
                barHeading.className = 'module-intro-bar';
                barHeading.dataset.courseEditAddedIntro = '';
                const label = document.createElement('strong');
                label.className = 'overview-label';
                label.dataset.courseEditExtraIntro = '';
                label.dataset.originalValue = 'New Introduction';
                label.contentEditable = 'true';
                label.textContent = 'New Introduction';
                bindOverviewEditField(label);
                barHeading.append(label);
                section.append(barHeading);
                instructorCourseEditor.querySelector('[data-course-editor-extra-intro-bars]').append(section);
                label.focus();
            });
        }

        function setCourseEditMode(enabled) {
            isCourseEditMode = enabled;
            instructorCourseEditor.classList.toggle('is-edit-mode', enabled);
            myCoursesEditToggle.classList.toggle('is-active', enabled);
            myCoursesEditToggle.setAttribute('aria-pressed', String(enabled));
            myCoursesEditToggle.querySelector('span').textContent = 'Edit Mode: ' + (enabled ? 'On' : 'Off');
            myCoursesSaveButton.disabled = !enabled;
            getCourseEditFields().forEach(function (field) {
                if (enabled) {
                    field.dataset.originalValue = field.textContent.trim();
                } else if (field.dataset.originalValue !== undefined) {
                    field.textContent = field.dataset.originalValue;
                }
                field.setAttribute('contenteditable', String(enabled));
            });
            if (!enabled) {
                instructorCourseEditor.querySelectorAll('[data-course-edit-new-intro="true"]').forEach(function (bar) {
                    bar.remove();
                });
                instructorCourseEditor.querySelectorAll('[data-course-topic-form]').forEach(function (form) {
                    form.hidden = true;
                });
            }
            if (!enabled && myCoursesEditStatus.textContent !== 'Saved changes.') {
                myCoursesEditStatus.textContent = '';
            }
        }

        myCoursesEditToggle?.addEventListener('click', function () {
            setCourseEditMode(!isCourseEditMode);
        });

        myCoursesSaveButton?.addEventListener('click', async function () {
            if (!isCourseEditMode) {
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const saveRequests = [];
            const changedFields = [];
            let overviewLabelsChanged = false;
            const currentLabels = Object.assign({}, @json($courseEditorLabels));

            instructorCourseEditor.querySelectorAll('[data-course-edit-overview-label]').forEach(function (field) {
                const value = field.textContent.trim() || field.dataset.originalValue;
                field.textContent = value;
                currentLabels[field.dataset.courseEditOverviewLabel] = value;
                if (value !== field.dataset.originalValue) {
                    overviewLabelsChanged = true;
                }
                });

            const introBarFields = Array.from(instructorCourseEditor.querySelectorAll('[data-course-edit-extra-intro]'));
            const emptyIntroBar = introBarFields.find(function (field) {
                return !field.textContent.trim();
            });
            if (emptyIntroBar) {
                myCoursesEditStatus.textContent = 'Intro bar titles cannot be empty.';
                emptyIntroBar.focus();
                return;
            }

            const currentIntroBars = introBarFields.map(function (field) {
                const value = field.textContent.trim();
                field.textContent = value;
                return value;
            });
            const introBarsChanged = JSON.stringify(currentIntroBars) !== JSON.stringify(savedIntroBars);
            if (overviewLabelsChanged || introBarsChanged) {
                saveRequests.push(fetch(@json(route('dashboard.instructor.course-editor-settings.update')), {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ labels: currentLabels, intro_bars: currentIntroBars }),
                }));
            }

            instructorCourseDetails.forEach(function (course) {
                const moduleName = course.querySelector('[data-course-edit-name]');
                const moduleNameValue = moduleName.textContent.trim();
                if (moduleNameValue && moduleNameValue !== moduleName.dataset.originalValue) {
                    changedFields.push({ field: moduleName, value: moduleNameValue });
                    saveRequests.push(fetch(course.dataset.moduleUpdateUrl, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ name: moduleNameValue }),
                    }));
                }

                course.querySelectorAll('[data-course-edit-topic-title]').forEach(function (topicTitle) {
                    const topicTitleValue = topicTitle.textContent.trim();
                    const topicButton = topicTitle.closest('[data-instructor-open-topic]');
                    if (topicTitleValue && topicTitleValue !== topicTitle.dataset.originalValue && topicButton?.dataset.topicUpdateUrl) {
                        changedFields.push({ field: topicTitle, value: topicTitleValue, topicButton: topicButton });
                        saveRequests.push(fetch(topicButton.dataset.topicUpdateUrl, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({ title: topicTitleValue }),
                        }));
                    }
                });

            });

            if (!saveRequests.length) {
                myCoursesEditStatus.textContent = 'No changes to save.';
                setCourseEditMode(false);
                return;
            }

            myCoursesSaveButton.disabled = true;
            myCoursesEditStatus.textContent = 'Saving changes...';

            try {
                const responses = await Promise.all(saveRequests);
                if (responses.some(function (response) { return !response.ok; })) {
                    throw new Error('One or more changes could not be saved.');
                }
                await Promise.all(responses.map(function (response) { return response.json(); }));

                changedFields.forEach(function (change) {
                    change.field.dataset.originalValue = change.value;
                    if (change.topicButton) {
                        const lessonTitle = change.topicButton.closest('.instructor-course-detail')
                            .querySelector('[data-instructor-course-lesson="' + change.topicButton.dataset.instructorOpenTopic + '"] h3');
                        if (lessonTitle) {
                            lessonTitle.textContent = change.value;
                        }
                    } else {
                        const courseCard = instructorCourseCatalog.querySelector('[data-instructor-open-course="' + change.field.closest('[data-instructor-course-detail]').dataset.instructorCourseDetail + '"] strong');
                        if (courseCard) {
                            courseCard.textContent = change.value;
                        }
                    }
                });
                instructorCourseEditor.querySelectorAll('[data-course-edit-overview-label], [data-course-edit-extra-intro]').forEach(function (field) {
                    field.dataset.originalValue = field.textContent.trim();
                });
                instructorCourseEditor.querySelectorAll('[data-course-edit-new-intro="true"]').forEach(function (bar) {
                    delete bar.dataset.courseEditNewIntro;
                });
                savedIntroBars = currentIntroBars;

                myCoursesEditStatus.textContent = 'Saved changes.';
                if (introBarsChanged) {
                    window.history.replaceState(null, '', '#course-editor');
                    window.location.reload();
                    return;
                }
                setCourseEditMode(false);
                myCoursesEditStatus.textContent = 'Saved changes.';
            } catch (error) {
                myCoursesEditStatus.textContent = error.message;
                myCoursesSaveButton.disabled = false;
            }
        });

        const moduleUploadArea = document.getElementById('moduleUploadArea');
        const moduleFile = document.getElementById('moduleFile');
        const moduleUploadText = document.getElementById('moduleUploadText');
        const moduleContentType = document.getElementById('moduleContentType');
        const moduleUploadHint = document.getElementById('moduleUploadHint');

        if (moduleUploadArea && moduleFile && moduleContentType) {
            const typesByExtension = {
                pdf: 'pdf',
                ppt: 'ppt',
                pptx: 'ppt',
                mp4: 'video',
                mov: 'video',
                webm: 'video',
            };
            const defaultUploadText = 'Drop file here (PDF, PPT, video)';
            const defaultUploadHint = 'PDF, PPT/PPTX, MP4, MOV, or WebM · Max 50MB (video max 40MB)';

            function updateSelectedFile(file) {
                if (!file) {
                    moduleContentType.value = '';
                    moduleUploadText.textContent = defaultUploadText;
                    moduleUploadHint.textContent = defaultUploadHint;
                    moduleUploadArea.classList.remove('is-invalid');
                    return;
                }
                const extension = file.name.split('.').pop().toLowerCase();
                const contentType = typesByExtension[extension];
                if (!contentType) {
                    moduleFile.value = '';
                    moduleContentType.value = '';
                    moduleUploadArea.classList.add('is-invalid');
                    moduleUploadText.textContent = 'Unsupported file type. Choose PDF, PPT/PPTX, MP4, MOV, or WebM.';
                    moduleUploadHint.textContent = 'The selected file was not added.';
                    return;
                }
                moduleContentType.value = contentType;
                moduleUploadArea.classList.remove('is-invalid');
                moduleUploadText.textContent = file.name;
                moduleUploadHint.textContent = contentType === 'video'
                    ? 'Video file selected · Maximum file size: 40MB'
                    : (contentType === 'ppt' ? 'PowerPoint file selected · Maximum file size: 50MB' : 'PDF file selected · Maximum file size: 50MB');
            }

            moduleFile.addEventListener('change', function () {
                updateSelectedFile(moduleFile.files[0]);
            });
            updateModuleUploadPreview();
            moduleUploadArea.addEventListener('click', function (event) {
                if (event.target !== moduleFile) {
                    moduleFile.click();
                }
            });
            moduleUploadArea.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    moduleFile.click();
                }
            });
            moduleUploadArea.addEventListener('dragover', function (event) {
                event.preventDefault();
                moduleUploadArea.classList.add('is-dragging');
            });
            moduleUploadArea.addEventListener('dragleave', function () {
                moduleUploadArea.classList.remove('is-dragging');
            });
            moduleUploadArea.addEventListener('drop', function (event) {
                event.preventDefault();
                moduleUploadArea.classList.remove('is-dragging');
                if (event.dataTransfer.files.length) {
                    const transfer = new DataTransfer();
                    transfer.items.add(event.dataTransfer.files[0]);
                    moduleFile.files = transfer.files;
                    updateSelectedFile(moduleFile.files[0]);
                }
            });
            document.getElementById('moduleUploadForm').addEventListener('submit', function (event) {
                if (!moduleQualificationSelect.value || !moduleLevelSelect.value || !moduleFile.files.length || !moduleContentType.value) {
                    event.preventDefault();
                    if (!moduleQualificationSelect.value) {
                        document.querySelector('[data-upload-qualification]')?.focus();
                    } else if (!moduleLevelSelect.value) {
                        document.querySelector('[data-upload-level]')?.focus();
                    } else if (!moduleFile.files.length) {
                        moduleUploadArea.classList.add('is-invalid');
                        moduleUploadText.textContent = 'Choose a PDF, PPT/PPTX, or video file before uploading.';
                        moduleUploadArea.focus();
                    }
                }
            });
        }

        const addQuizQuestion = document.getElementById('addQuizQuestion');
        const quizQuestionList = document.getElementById('quizQuestionList');
        const emptyQuestionMessage = document.getElementById('emptyQuestionMessage');
        const quizQuestionCount = document.getElementById('quizQuestionCount');
        const quizQuestionStatus = document.getElementById('quizQuestionStatus');
        const quizSettings = document.getElementById('quizSettings');
        const questionsJson = document.getElementById('questionsJson');
        const quizLessonOptions = document.getElementById('quizLessonOptions');
        const passingScore = document.getElementById('passingScore');
        const attemptLimit = document.getElementById('attemptLimit');
        const savedQuestions = [];
        const oldQuestionsPayload = @json(old('questions_json'));
        if (typeof oldQuestionsPayload === 'string') {
            try {
                const restoredQuestions = JSON.parse(oldQuestionsPayload);
                if (Array.isArray(restoredQuestions)) {
                    restoredQuestions.slice(0, 50).forEach(function (question) {
                        if (question && typeof question === 'object') {
                            savedQuestions.push({
                                type: question.type === 'multiple_choice' ? 'multiple_choice' : 'identification',
                                prompt: question.prompt || '',
                                options: Array.isArray(question.options) ? question.options : [],
                                correct_answer: question.correct_answer || '',
                                accepted_answers: Array.isArray(question.accepted_answers) ? question.accepted_answers : [],
                                linked_topic_id: question.linked_topic_id ? String(question.linked_topic_id) : '',
                            });
                        }
                    });
                }
            } catch (error) {
                console.warn('Could not restore the previous quiz questions.', error);
            }
        }

        const updateQuestionsJson = function () {
            questionsJson.value = JSON.stringify(savedQuestions.map(function (question) {
                const options = Array.isArray(question.options)
                    ? question.options
                    : String(question.options || '').split(',').map(function (item) { return item.trim(); }).filter(Boolean);
                const acceptedAnswers = Array.isArray(question.accepted_answers)
                    ? question.accepted_answers
                    : String(question.accepted_answers || '').split(',').map(function (item) { return item.trim(); }).filter(Boolean);

                return {
                    type: question.type,
                    prompt: question.prompt,
                    options: question.type === 'multiple_choice' ? options.filter(Boolean) : null,
                    correct_answer: question.correct_answer,
                    accepted_answers: question.type === 'identification' ? acceptedAnswers : [],
                    linked_topic_id: question.linked_topic_id || null,
                };
            }));
        };

        const addQuestionField = function (container, labelText, control, inputId) {
            const field = document.createElement('div');
            field.className = 'quiz-question-field';
            const label = document.createElement('label');
            label.htmlFor = inputId;
            label.textContent = labelText;
            control.id = inputId;
            if (!control.classList.contains('form-select')) {
                control.classList.add('form-control');
            }
            field.append(label, control);
            container.appendChild(field);
            return control;
        };

        const renderQuestionList = function () {
            quizQuestionList.replaceChildren();
            emptyQuestionMessage.hidden = savedQuestions.length > 0;
            quizQuestionCount.textContent = String(savedQuestions.length);
            if (!savedQuestions.length) {
                quizQuestionList.appendChild(emptyQuestionMessage);
            }

            savedQuestions.forEach(function (question, index) {
                const card = document.createElement('article');
                card.className = 'quiz-question-block';
                card.dataset.questionIndex = String(index);

                const heading = document.createElement('div');
                heading.className = 'quiz-question-heading';
                const title = document.createElement('strong');
                title.textContent = 'Question ' + (index + 1);
                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'btn btn-outline-primary btn-sm';
                removeButton.textContent = 'Delete';
                removeButton.setAttribute('aria-label', 'Delete question ' + (index + 1));
                removeButton.addEventListener('click', function () {
                    savedQuestions.splice(index, 1);
                    updateQuestionsJson();
                    renderQuestionList();
                });
                heading.append(title, removeButton);
                card.appendChild(heading);

                const typeSelect = document.createElement('select');
                typeSelect.className = 'form-select mb-2';
                typeSelect.setAttribute('aria-label', 'Question ' + (index + 1) + ' type');
                [
                    ['identification', 'Identification'],
                    ['multiple_choice', 'Multiple choice'],
                ].forEach(function (optionData) {
                    const option = document.createElement('option');
                    option.value = optionData[0];
                    option.textContent = optionData[1];
                    typeSelect.appendChild(option);
                });
                typeSelect.value = question.type;
                typeSelect.addEventListener('change', function () {
                    question.type = typeSelect.value;
                    updateQuestionsJson();
                    renderQuestionList();
                });
                card.appendChild(typeSelect);

                const prompt = document.createElement('textarea');
                prompt.rows = 2;
                prompt.maxLength = 5000;
                prompt.placeholder = 'Enter the question';
                prompt.value = question.prompt;
                addQuestionField(card, 'Question', prompt, 'questionPrompt' + index);
                prompt.addEventListener('input', function () {
                    question.prompt = prompt.value;
                    updateQuestionsJson();
                });

                if (question.type === 'multiple_choice') {
                    const optionValues = Array.isArray(question.options)
                        ? question.options
                        : String(question.options || '').split(',').map(function (item) { return item.trim(); }).filter(Boolean);
                    question.options = ['A', 'B', 'C', 'D'].map(function (_, optionIndex) {
                        return optionValues[optionIndex] || '';
                    });
                    const choices = document.createElement('div');
                    choices.className = 'quiz-question-field';
                    const choicesLabel = document.createElement('strong');
                    choicesLabel.textContent = 'Answer choices (A-D)';
                    choices.appendChild(choicesLabel);
                    const correctAnswer = document.createElement('select');
                    correctAnswer.className = 'form-select';
                    correctAnswer.setAttribute('aria-label', 'Correct answer for question ' + (index + 1));
                    addQuestionField(card, 'Correct answer', correctAnswer, 'questionAnswer' + index);

                    const updateCorrectAnswerOptions = function () {
                        const selectedAnswer = question.correct_answer;
                        correctAnswer.replaceChildren(new Option('Choose the correct answer', ''));
                        question.options.forEach(function (option, optionIndex) {
                            const value = String(option || '').trim();
                            if (value) {
                                const choice = new Option(String.fromCharCode(65 + optionIndex) + '. ' + value, value);
                                choice.selected = value === selectedAnswer;
                                correctAnswer.appendChild(choice);
                            }
                        });
                    };
                    ['A', 'B', 'C', 'D'].forEach(function (letter, optionIndex) {
                        const choiceInput = document.createElement('input');
                        choiceInput.type = 'text';
                        choiceInput.maxLength = 255;
                        choiceInput.placeholder = 'Enter choice ' + letter;
                        choiceInput.value = question.options[optionIndex];
                        const field = document.createElement('div');
                        field.className = 'quiz-question-field';
                        const label = document.createElement('label');
                        label.htmlFor = 'questionOption' + index + letter;
                        label.textContent = 'Choice ' + letter;
                        choiceInput.id = label.htmlFor;
                        choiceInput.className = 'form-control';
                        field.append(label, choiceInput);
                        choices.appendChild(field);
                        choiceInput.addEventListener('input', function () {
                            question.options[optionIndex] = choiceInput.value;
                            updateCorrectAnswerOptions();
                            updateQuestionsJson();
                        });
                    });
                    card.insertBefore(choices, correctAnswer.parentElement);
                    correctAnswer.addEventListener('change', function () {
                        question.correct_answer = correctAnswer.value;
                        updateQuestionsJson();
                    });
                    updateCorrectAnswerOptions();
                } else {
                    const answer = document.createElement('input');
                    answer.type = 'text';
                    answer.maxLength = 255;
                    answer.placeholder = 'Correct answer';
                    answer.value = question.correct_answer;
                    addQuestionField(card, 'Correct answer', answer, 'questionAnswer' + index);
                    answer.addEventListener('input', function () {
                        question.correct_answer = answer.value;
                        updateQuestionsJson();
                    });

                    const accepted = document.createElement('input');
                    accepted.type = 'text';
                    accepted.placeholder = 'e.g. On time, On-time';
                    accepted.value = Array.isArray(question.accepted_answers) ? question.accepted_answers.join(', ') : question.accepted_answers;
                    addQuestionField(card, 'Other accepted answers (comma separated)', accepted, 'questionAcceptedAnswers' + index);
                    accepted.addEventListener('input', function () {
                        question.accepted_answers = accepted.value;
                        updateQuestionsJson();
                    });
                }
                const linkedLesson = document.createElement('select');
                linkedLesson.className = 'form-select';
                linkedLesson.setAttribute('aria-label', 'Linked lesson for question ' + (index + 1));
                const emptyLesson = document.createElement('option');
                emptyLesson.value = '';
                emptyLesson.textContent = 'No linked lesson';
                linkedLesson.appendChild(emptyLesson);
                Array.from(quizLessonOptions.options).forEach(function (option) {
                    if (option.value && option.dataset.moduleId === quizModule.value) {
                        const lessonOption = option.cloneNode(true);
                        linkedLesson.appendChild(lessonOption);
                    }
                });
                linkedLesson.value = question.linked_topic_id || '';
                addQuestionField(card, 'Linked lesson (shown in the student review list)', linkedLesson, 'questionLesson' + index);
                linkedLesson.addEventListener('change', function () {
                    question.linked_topic_id = linkedLesson.value;
                    updateQuestionsJson();
                });

                quizQuestionList.appendChild(card);
            });

            updateQuestionsJson();
        };

        addQuizQuestion.addEventListener('click', function (event) {
            event.preventDefault();
            if (savedQuestions.length >= 50) {
                quizQuestionStatus.textContent = 'A quiz can contain no more than 50 questions.';
                return;
            }
            savedQuestions.push({
                type: 'identification',
                prompt: '',
                options: [],
                correct_answer: '',
                accepted_answers: [],
                linked_topic_id: '',
            });
            renderQuestionList();
            const newQuestionPrompt = quizQuestionList.querySelector('[data-question-index="' + (savedQuestions.length - 1) + '"] textarea');
            if (newQuestionPrompt) {
                quizQuestionStatus.textContent = 'Question ' + savedQuestions.length + ' added. Enter the question and correct answer.';
                newQuestionPrompt.focus();
            } else {
                quizQuestionStatus.textContent = 'The question could not be added. Please try again.';
            }
        });

        passingScore.addEventListener('input', function () {
            document.getElementById('passingScoreValue').textContent = passingScore.value;
        });
        attemptLimit.addEventListener('change', function () {
            document.getElementById('attemptLimitValue').textContent = attemptLimit.value === '0' ? 'Unlimited' : attemptLimit.value;
        });

        const quizModule = document.getElementById('quizModule');
        const requiresLessons = document.getElementById('requiresLessons');
        const prerequisiteGroups = Array.from(document.querySelectorAll('.quiz-prerequisite-group'));

        function updatePrerequisiteOptions() {
            prerequisiteGroups.forEach(function (group) {
                const moduleSelected = group.dataset.moduleId === quizModule.value;
                group.hidden = !moduleSelected;
                group.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
                    checkbox.disabled = !moduleSelected || !requiresLessons.checked;
                });
            });
            document.getElementById('quizPrerequisites').disabled = !requiresLessons.checked;
        }

        quizModule.addEventListener('change', function () {
            updatePrerequisiteOptions();
            renderQuestionList();
        });
        requiresLessons.addEventListener('change', updatePrerequisiteOptions);
        updatePrerequisiteOptions();
        renderQuestionList();

        document.getElementById('quizBuilderForm').addEventListener('submit', function (event) {
            if (!savedQuestions.length) {
                event.preventDefault();
                alert('Add at least one question before creating the quiz.');
                return;
            }

            const questionsForSubmit = [];
            for (let index = 0; index < savedQuestions.length; index++) {
                const question = savedQuestions[index];
                const prompt = String(question.prompt || '').trim();
                const correctAnswer = String(question.correct_answer || '').trim();
                if (!prompt || !correctAnswer) {
                    event.preventDefault();
                    alert('Complete the question and correct answer for Question ' + (index + 1) + '.');
                    document.getElementById('questionPrompt' + index).focus();
                    return;
                }

                const options = Array.isArray(question.options)
                    ? question.options.map(function (option) { return String(option).trim(); }).filter(Boolean)
                    : String(question.options || '').split(',').map(function (option) { return option.trim(); }).filter(Boolean);
                if (question.type === 'multiple_choice'
                    && (options.length !== 4 || new Set(options).size !== options.length)) {
                    event.preventDefault();
                    alert('Question ' + (index + 1) + ' needs four unique answer choices, one for each of A, B, C, and D.');
                    return;
                }
                if (question.type === 'multiple_choice' && !options.includes(correctAnswer)) {
                    event.preventDefault();
                    alert('The correct answer for Question ' + (index + 1) + ' must match one of its choices.');
                    return;
                }

                const acceptedAnswers = Array.isArray(question.accepted_answers)
                    ? question.accepted_answers.map(function (answer) { return String(answer).trim(); }).filter(Boolean)
                    : String(question.accepted_answers || '').split(',').map(function (answer) { return answer.trim(); }).filter(Boolean);
                const normalizedAcceptedAnswers = acceptedAnswers.map(function (answer) { return answer.toLocaleLowerCase(); });
                if (acceptedAnswers.length > 20
                    || acceptedAnswers.some(function (answer) { return answer.length > 255; })
                    || new Set(normalizedAcceptedAnswers).size !== normalizedAcceptedAnswers.length) {
                    event.preventDefault();
                    alert('Other accepted answers for Question ' + (index + 1) + ' must be unique and no more than 255 characters each (up to 20).');
                    return;
                }

                questionsForSubmit.push({
                    type: question.type,
                    prompt: prompt,
                    options: question.type === 'multiple_choice' ? options : null,
                    correct_answer: correctAnswer,
                    accepted_answers: question.type === 'identification' ? acceptedAnswers : [],
                    linked_topic_id: question.linked_topic_id || null,
                });
            }

            const requiredSettings = [
                document.getElementById('quizTitle'),
                document.getElementById('quizModule'),
                document.getElementById('passingScore'),
            ];
            const invalidSetting = requiredSettings.find(function (field) {
                return !field.value || !field.checkValidity();
            });
            if (invalidSetting) {
                event.preventDefault();
                quizSettings.open = true;
                alert('Complete the quiz title, module, and passing score in Quiz details.');
                invalidSetting.focus();
                return;
            }

            const invalidLinkedLesson = questionsForSubmit.some(function (question) {
                return question.linked_topic_id
                    && !Array.from(quizLessonOptions.options).some(function (option) {
                        return option.value === String(question.linked_topic_id)
                            && option.dataset.moduleId === quizModule.value;
                    });
            });
            if (invalidLinkedLesson) {
                event.preventDefault();
                alert('Choose linked lessons from the selected module.');
                return;
            }

            if (requiresLessons.checked) {
                const selectedPrerequisites = prerequisiteGroups
                    .filter(function (group) {
                        return group.dataset.moduleId === quizModule.value;
                    })
                    .flatMap(function (group) {
                        return Array.from(group.querySelectorAll('input[type="checkbox"]:checked'));
                    });

                if (!selectedPrerequisites.length) {
                    event.preventDefault();
                    quizSettings.open = true;
                    alert('Select at least one lesson or topic that students must complete before this quiz.');
                    document.getElementById('quizPrerequisites').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
            }

            questionsJson.value = JSON.stringify(questionsForSubmit);
        });

        const dropzone = document.getElementById('youtubeDropzone');
        const youtubeUrl = document.getElementById('youtubeUrl');

        if (!dropzone || !youtubeUrl) {
            return;
        }

        dropzone.addEventListener('dragover', function (event) {
            event.preventDefault();
            dropzone.classList.add('is-dragging');
        });

        dropzone.addEventListener('dragleave', function () {
            dropzone.classList.remove('is-dragging');
        });

        dropzone.addEventListener('drop', function (event) {
            event.preventDefault();
            dropzone.classList.remove('is-dragging');

            const droppedUrl = event.dataTransfer.getData('text/uri-list')
                || event.dataTransfer.getData('text/plain');

            if (droppedUrl) {
                youtubeUrl.value = droppedUrl.trim().split('\n')[0];
                youtubeUrl.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });

        const readerShell = document.getElementById('courseReaderShell');
        const readerEditToggle = document.getElementById('readerEditToggle');
        const readerSaveAll = document.getElementById('readerSaveAll');
        const readerCoursePanel = readerShell?.querySelector('.course-content-panel');

        const setCoursePanelHidden = function (hidden) {
            if (!readerCoursePanel) {
                return;
            }
            readerCoursePanel.hidden = hidden;
            document.getElementById('readerSidebarToggle')?.setAttribute('aria-pressed', String(hidden));
        };

        if (readerShell && readerEditToggle) {
            const readerEditables = readerShell.querySelectorAll('.reader-editable');
            const moduleSavers = [];

            readerEditToggle.addEventListener('click', function () {
                const isEditMode = readerShell.classList.toggle('is-edit-mode');
                readerEditToggle.classList.toggle('is-active', isEditMode);
                readerEditToggle.setAttribute('aria-pressed', String(isEditMode));
                readerEditToggle.querySelector('span').textContent = 'Edit Mode: ' + (isEditMode ? 'On' : 'Off');
                readerShell.querySelectorAll('.reader-editable').forEach(function (el) {
                    el.setAttribute('contenteditable', isEditMode ? 'true' : 'false');
                });
                if (readerSaveAll) {
                    readerSaveAll.disabled = !isEditMode;
                }
            });

            readerShell.querySelectorAll('.course-content-tab').forEach(function (tab) {
                tab.addEventListener('click', function () {
                    readerShell.querySelectorAll('.course-content-tab').forEach(function (btn) {
                        btn.classList.toggle('active', btn === tab);
                        btn.setAttribute('aria-selected', String(btn === tab));
                    });
                    readerShell.querySelectorAll('[data-reader-tab-panel]').forEach(function (panel) {
                        panel.style.display = panel.dataset.readerTabPanel === tab.dataset.readerTab ? '' : 'none';
                    });
                });
            });

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            readerShell.querySelectorAll('[data-module-id]').forEach(function (card) {
                const updateUrl = card.dataset.updateUrl;
                const statusEl = card.querySelector('.reader-save-status');
                const fields = card.querySelectorAll('[data-module-field]');
                if (!updateUrl || !fields.length) {
                    return;
                }

                let saveTimer = null;

                const saveModule = function () {
                    if (!statusEl) {
                        return;
                    }
                    const payload = {};
                    fields.forEach(function (field) {
                        payload[field.dataset.moduleField] = field.textContent.trim();
                    });

                    statusEl.textContent = 'Saving…';
                    statusEl.className = 'reader-save-status is-saving';

                    return fetch(updateUrl, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || '',
                        },
                        body: JSON.stringify(payload),
                    })
                        .then(function (response) {
                            if (!response.ok) {
                                throw new Error('Save failed');
                            }
                            return response.json();
                        })
                        .then(function () {
                            statusEl.textContent = 'Saved — students will see this update';
                            statusEl.className = 'reader-save-status';
                        })
                        .catch(function () {
                            statusEl.textContent = 'Could not save changes';
                            statusEl.className = 'reader-save-status is-error';
                        });
                };

                moduleSavers.push(saveModule);

                fields.forEach(function (field) {
                    field.addEventListener('blur', function () {
                        if (!readerShell.classList.contains('is-edit-mode')) {
                            return;
                        }
                        clearTimeout(saveTimer);
                        saveTimer = setTimeout(saveModule, 200);
                    });
                });
            });

            if (readerSaveAll) {
                readerSaveAll.addEventListener('click', function () {
                    if (!readerShell.classList.contains('is-edit-mode') || !moduleSavers.length) {
                        return;
                    }
                    Promise.all(moduleSavers.map(function (save) {
                        return save();
                    }));
                });
            }

            const topicRequest = function (url, method, payload) {
                return fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || '',
                    },
                    body: payload ? JSON.stringify(payload) : undefined,
                }).then(function (response) {
                    if (!response.ok) {
                        throw new Error('Topic request failed');
                    }
                    return response.json();
                });
            };

            const topicTypeLabel = { lesson: 'Module lesson', video: 'Video tutorial', quiz: 'Quiz' };
            const topicTypeIcon = { lesson: 'fa-book-open', video: 'fa-video', quiz: 'fa-clipboard-question' };

            const bindTopic = function (topic) {
                const title = topic.querySelector('[data-topic-field="title"]');
                const type = topic.querySelector('.reader-topic-type');
                const contentType = topic.querySelector('.reader-topic-content-type');
                const content = topic.querySelector('.reader-topic-content');
                const topicView = readerShell.querySelector('[data-reader-topic-view]');
                const topicViewTitle = topicView?.querySelector('[data-reader-topic-title]');
                const topicViewType = topicView?.querySelector('[data-reader-topic-type]');
                const topicViewContent = topicView?.querySelector('[data-reader-topic-content]');
                const scrollArea = readerShell.querySelector('.netacad-scroll-area');
                const saveTopic = function () {
                    if (!title || !topic.dataset.updateUrl) {
                        return;
                    }
                    topicRequest(topic.dataset.updateUrl, 'PATCH', {
                        title: title.textContent.trim() || 'Untitled topic',
                        type: type ? type.value : 'lesson',
                        content_type: contentType ? contentType.value : 'pdf',
                        content: content ? content.value : '',
                    });
                };
                title?.addEventListener('blur', saveTopic);
                title?.addEventListener('click', function (event) {
                    if (readerShell.classList.contains('is-edit-mode')) {
                        event.preventDefault();
                        title.focus();
                        const selection = window.getSelection();
                        if (selection) {
                            const range = document.createRange();
                            range.selectNodeContents(title);
                            range.collapse(false);
                            selection.removeAllRanges();
                            selection.addRange(range);
                        }
                        return;
                    }
                    event.preventDefault();
                    const moduleId = topic.dataset.moduleId;
                    const moduleCard = scrollArea?.querySelector('[data-module-id="' + moduleId + '"]');
                    if (!topicView || !topicViewTitle || !topicViewType || !topicViewContent || !scrollArea) {
                        return;
                    }
                    readerShell.querySelectorAll('[data-course-topic] [data-topic-field="title"]').forEach(function (el) {
                        el.classList.remove('active');
                    });
                    title.classList.add('active');
                    topicViewTitle.textContent = title.textContent.trim();
                    topicViewType.textContent = topic.querySelector('.course-topic-meta')?.textContent.trim() || 'Lesson';
                    topicViewContent.replaceChildren();
                    const moduleMain = readerShell.querySelector('.module-course-main');

                    if ((contentType?.value || topic.dataset.contentType) === 'text') {
                        readerShell.classList.remove('is-pdf-view');
                        moduleMain?.classList.remove('is-pdf-view');
                        topicViewContent.textContent = content?.value.trim() || 'No lesson content has been added yet.';
                    } else {
                        const pdfUrl = moduleCard?.dataset.pdfUrl;
                        if (pdfUrl) {
                            readerShell.classList.add('is-pdf-view');
                            moduleMain?.classList.add('is-pdf-view');
                            const viewer = document.createElement('div');
                            viewer.className = 'module-viewer';
                            const frame = document.createElement('iframe');
                            frame.src = pdfUrl;
                            frame.title = title.textContent.trim() + ' PDF module';
                            frame.loading = 'eager';
                            viewer.appendChild(frame);
                            topicViewContent.appendChild(viewer);
                        } else {
                            readerShell.classList.remove('is-pdf-view');
                            moduleMain?.classList.remove('is-pdf-view');
                            topicViewContent.textContent = 'No PDF module is available for this topic.';
                        }
                    }

                    scrollArea.hidden = true;
                    topicView.hidden = false;
                });
                type?.addEventListener('change', function () {
                    const meta = topic.querySelector('.course-topic-meta');
                    const icon = meta?.querySelector('i');
                    if (meta && icon) {
                        icon.className = 'fas ' + topicTypeIcon[type.value];
                        meta.lastChild.textContent = ' ' + topicTypeLabel[type.value];
                    }
                    saveTopic();
                });
                contentType?.addEventListener('change', function () {
                    topic.dataset.contentType = contentType.value;
                    if (content) {
                        content.style.display = contentType.value === 'text' ? 'block' : 'none';
                    }
                    saveTopic();
                });
                content?.addEventListener('blur', saveTopic);
                topic.querySelector('.reader-delete-topic')?.addEventListener('click', function () {
                    if (!topic.dataset.deleteUrl || !window.confirm('Delete this topic?')) {
                        return;
                    }
                    topicRequest(topic.dataset.deleteUrl, 'DELETE').then(function () {
                        topic.remove();
                    });
                });
            };

            readerShell.querySelectorAll('[data-course-topic][data-topic-id]').forEach(bindTopic);

            readerShell.querySelector('[data-reader-topic-back]')?.addEventListener('click', function () {
                const topicView = readerShell.querySelector('[data-reader-topic-view]');
                const scrollArea = readerShell.querySelector('.netacad-scroll-area');
                if (topicView && scrollArea) {
                    readerShell.classList.remove('is-pdf-view');
                    readerShell.querySelector('.module-course-main')?.classList.remove('is-pdf-view');
                    topicView.hidden = true;
                    scrollArea.hidden = false;
                }
            });

            readerShell.querySelectorAll('.reader-add-topic').forEach(function (button) {
                button.addEventListener('click', function () {
                    const module = button.closest('.course-module-accordion');
                    const topicList = module ? module.querySelector('.course-topics') : null;
                    if (!topicList || !button.dataset.storeUrl) {
                        return;
                    }
                    topicRequest(button.dataset.storeUrl, 'POST', { title: 'New topic', type: 'lesson' })
                        .then(function (result) {
                            const savedTopic = result.topic;
                            const topic = document.createElement('li');
                            topic.setAttribute('data-course-topic', '');
                            topic.dataset.topicId = savedTopic.id;
                            topic.dataset.moduleId = module.dataset.moduleId;
                            topic.dataset.contentType = 'pdf';
                            topic.dataset.updateUrl = '{{ url('dashboard/instructor/module-topics') }}/' + savedTopic.id;
                            topic.dataset.deleteUrl = '{{ url('dashboard/instructor/module-topics') }}/' + savedTopic.id;
                            topic.innerHTML = '<div class="course-topic-row">'
                                + '<span class="course-topic-check"><i class="fas fa-plus"></i></span>'
                                + '<div><a href="#modules" class="reader-editable" contenteditable="true" data-topic-field="title">New topic</a>'
                                + '<span class="course-topic-meta"><i class="fas fa-book-open"></i> Module lesson</span>'
                                + '<select class="reader-topic-type" aria-label="Topic type"><option value="lesson" selected>Module lesson</option><option value="video">Video tutorial</option><option value="quiz">Quiz</option></select>'
                                + '<select class="reader-topic-content-type" aria-label="Topic content source"><option value="pdf" selected>View PDF module</option><option value="text">Type my own content</option></select>'
                                + '<textarea class="reader-topic-content" placeholder="Type the lesson content students will see..." style="display:none;"></textarea></div>'
                                + '<span class="course-topic-counter">0/0</span>'
                                + '<button type="button" class="reader-delete-topic" title="Delete topic" aria-label="Delete topic"><i class="fas fa-trash"></i></button>'
                                + '</div>';
                            topicList.appendChild(topic);
                            bindTopic(topic);
                            topic.querySelector('[data-topic-field="title"]').focus();
                        });
                });
            });

            const readerCourseSearch = readerShell.querySelector('[data-course-search]');
            const readerCourseModules = readerShell.querySelectorAll('[data-course-module]');
            if (readerCourseSearch) {
                readerCourseSearch.addEventListener('input', function () {
                    const query = readerCourseSearch.value.trim().toLowerCase();
                    readerCourseModules.forEach(function (module) {
                        const matches = !query || module.textContent.toLowerCase().includes(query);
                        module.hidden = !matches;
                        if (matches && query) {
                            module.open = true;
                        }
                    });
                });
            }

            const readerSidebarToggle = document.getElementById('readerSidebarToggle');
            const toggleCoursePanel = function () {
                setCoursePanelHidden(!readerCoursePanel?.hidden);
            };
            if (readerSidebarToggle && readerCoursePanel) {
                readerSidebarToggle.addEventListener('click', toggleCoursePanel);
            }
        }
    });
</script>
@endpush
