@extends('layouts.app-custom')

@section('content')

<style>
    :root {
        --vr-bg: #f4f7f2;
        --vr-card: #ffffff;
        --vr-text: #1f2937;
        --vr-muted: #6b7280;
        --vr-line: #e5e7eb;
        --vr-accent: #84cc16;
        --vr-accent-dark: #65a30d;
        --vr-accent-soft: #f0fdf4;
        --vr-danger: #dc2626;
        --vr-shadow: 0 14px 35px rgba(15, 23, 42, 0.08);
        --vr-radius-xl: 28px;
        --vr-radius-lg: 20px;
        --vr-radius-md: 16px;
    }

    .vehicle-page {
        max-width: 1440px;
        margin: 0 auto;
        padding-bottom: 24px;
    }

    .page-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
        padding: 8px 4px 0;
        flex-wrap: wrap;
    }

    .back-link {
        text-decoration: none;
        color: #111827;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
    }

    .back-link:hover {
        color: var(--vr-accent-dark);
    }

    .topbar-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .page-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid #dbe4d3;
        border-radius: 999px;
        padding: 10px 14px;
        font-size: 0.9rem;
        color: #3f6212;
        box-shadow: 0 8px 18px rgba(0,0,0,0.04);
    }

    .admin-action-btn {
        min-height: 44px;
        border-radius: 14px;
        font-weight: 800;
        padding: 10px 16px;
        box-shadow: 0 8px 18px rgba(0,0,0,0.05);
    }

    .top-hero-wrap {
        background: linear-gradient(135deg, #f7fff0 0%, #ffffff 52%, #f3fde7 100%);
        border: 1px solid #e5eedc;
        border-radius: 34px;
        padding: 18px;
        box-shadow: 0 16px 38px rgba(15, 23, 42, 0.08);
        margin-bottom: 18px;
    }

    .gallery-shell {
        background: transparent;
        border-radius: 28px;
        padding: 0;
        box-shadow: none;
        border: 0;
    }

    .gallery-main-wrap {
        border-radius: 28px;
        overflow: hidden;
        background: #fff;
        min-height: 470px;
        box-shadow: 0 14px 32px rgba(0,0,0,0.08);
        border: 1px solid #edf3e8;
    }

    .gallery-main-img {
        width: 100%;
        height: 470px;
        object-fit: cover;
        display: block;
    }

    .gallery-thumb {
        width: 100%;
        height: 145px;
        object-fit: cover;
        border-radius: 18px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.22s ease;
        background: #fff;
        box-shadow: 0 8px 18px rgba(0,0,0,0.05);
    }

    .gallery-thumb:hover,
    .gallery-thumb.active {
        border-color: var(--vr-accent);
        transform: translateY(-2px);
        box-shadow: 0 12px 22px rgba(132, 204, 22, 0.16);
    }

    .vr-card,
    .booking-card,
    .mini-side-card,
    .coding-rules-card {
        background: var(--vr-card);
        border: 1px solid #edf1ea;
        border-radius: var(--vr-radius-xl);
        box-shadow: var(--vr-shadow);
    }

    .hero-card {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        border: 1px solid #e7efdf;
        background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(248,251,246,0.96));
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.07);
    }

    .hero-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at top right, rgba(132, 204, 22, 0.16), transparent 28%),
            radial-gradient(circle at bottom left, rgba(101, 163, 13, 0.08), transparent 22%);
        pointer-events: none;
    }

    .hero-card .card-body {
        position: relative;
        z-index: 1;
        padding: 30px 30px 26px;
    }

    .vehicle-title {
        font-size: 2.4rem;
        font-weight: 900;
        color: #111827;
        margin-bottom: 6px;
        line-height: 1.03;
        letter-spacing: -0.02em;
    }

    .vehicle-subtitle {
        color: var(--vr-muted);
        font-size: 1rem;
    }

    .top-status-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .top-status-stack {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .top-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e5eedc;
        color: #4b5563;
        border-radius: 999px;
        padding: 9px 14px;
        font-size: 0.88rem;
        font-weight: 700;
        box-shadow: 0 6px 16px rgba(0,0,0,0.04);
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 999px;
        font-size: 0.9rem;
        font-weight: 900;
        letter-spacing: 0.01em;
        border: 1px solid transparent;
    }

    .status-pill.available {
        background: #ecfccb;
        color: #3f6212;
        border-color: #d9f99d;
    }

    .status-pill.partial {
        background: #dbeafe;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }

    .status-pill.maintenance {
        background: #fef3c7;
        color: #92400e;
        border-color: #fde68a;
    }

    .spec-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-top: 0;
    }

    .spec-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbf6 100%);
        border: 1px solid #e3ebdb;
        border-radius: 20px;
        padding: 16px 14px;
        min-height: 92px;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.04);
    }

    .spec-label {
        font-size: 0.8rem;
        color: var(--vr-muted);
        margin-bottom: 8px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .spec-value {
        font-weight: 900;
        color: #1f2937;
        line-height: 1.25;
        font-size: 1rem;
    }

    .section-card {
        border-radius: 28px;
        border: 1px solid #edf1ea;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
    }

    .section-card .card-body {
        padding: 28px 30px;
    }

    .section-title {
        font-size: 1.18rem;
        font-weight: 900;
        color: #111827;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title::before {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--vr-accent), #bef264);
        box-shadow: 0 0 0 6px rgba(132, 204, 22, 0.10);
    }

    .section-muted {
        color: var(--vr-muted);
        line-height: 1.65;
    }

    .feature-chip {
        border: 1px solid #dbe7d2;
        border-radius: 18px;
        padding: 18px 14px;
        text-align: center;
        height: 100%;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbf6 100%);
        font-size: 0.96rem;
        font-weight: 600;
        color: #374151;
        transition: all 0.25s ease;
        cursor: pointer;
    }

    .feature-chip:hover {
        transform: translateY(-5px);
        border-color: var(--vr-accent);
        box-shadow: 0 14px 26px rgba(132, 204, 22, 0.16);
        background: linear-gradient(180deg, #ffffff 0%, #f3fde7 100%);
    }

    .guide-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .guide-box {
        border: 1px solid #e7eedf;
        background: #f9fbf8;
        border-radius: 20px;
        padding: 18px;
    }

    .guide-box .label {
        color: var(--vr-muted);
        font-size: 0.92rem;
        margin-bottom: 8px;
    }

    .guide-box .value {
        font-weight: 900;
        font-size: 1.12rem;
        color: #1f2937;
    }

    .rules-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 26px;
    }

    .rule-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #374151;
        line-height: 1.45;
    }

    .rule-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 2px solid var(--vr-accent);
        background: #f7fee7;
        flex-shrink: 0;
        margin-top: 3px;
    }

    .coding-rules-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        text-decoration: none;
        color: #111827;
    }

    .coding-rules-link:hover {
        color: #111827;
    }

    .coding-rules-content {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .coding-rules-title {
        font-size: 1.1rem;
        font-weight: 900;
    }

    .coding-rules-subtitle {
        font-size: 0.95rem;
        color: var(--vr-muted);
    }

    .coding-rules-arrow {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #f3fde7;
        color: var(--vr-accent-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.7rem;
        font-weight: 900;
        transition: all 0.2s ease;
    }

    .coding-rules-link:hover .coding-rules-arrow {
        background: #dcfce7;
        transform: translateX(3px);
    }

    .sticky-booking {
        position: sticky;
        top: 24px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .booking-card {
        overflow: hidden;
        border-radius: 28px;
        border: 1px solid #e7efdf;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
    }

    .booking-head {
        padding: 24px 24px 16px;
        background: linear-gradient(135deg, #f7fff0, #ffffff);
        border-bottom: 1px solid #edf3e8;
    }

    .booking-title {
        font-size: 1.28rem;
        font-weight: 900;
        margin-bottom: 6px;
        color: #111827;
    }

    .booking-subtitle {
        color: var(--vr-muted);
        font-size: 0.92rem;
    }

    .booking-price-row {
        display: flex;
        align-items: baseline;
        gap: 10px;
        margin-top: 14px;
    }

    .price-amount {
        color: var(--vr-accent-dark);
        font-size: 2rem;
        font-weight: 900;
        line-height: 1;
    }

    .booking-form-wrap {
        padding: 20px 24px 24px;
        background: #fff;
    }

    .booking-label {
        font-size: 0.92rem;
        font-weight: 800;
        color: #374151;
        margin-bottom: 8px;
    }

    .sidebar-display-input {
        background: #fbfdf9;
        border: 1px solid #dde8d3;
        border-radius: 16px;
        min-height: 54px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .sidebar-display-input:hover {
        border-color: var(--vr-accent);
        background: #fcfff8;
        box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.08);
    }

    .sidebar-display-input[readonly] {
        background: #fbfdf9;
    }

    .booking-summary-box {
        background: linear-gradient(180deg, #f8fbf5 0%, #ffffff 100%);
        border: 1px solid #e5eedc;
        border-radius: 22px;
        padding: 16px 18px;
    }

    .summary-stat {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 10px 0;
    }

    .summary-stat + .summary-stat {
        border-top: 1px dashed #dbe5d1;
    }

    .summary-label {
        color: var(--vr-muted);
        font-size: 0.92rem;
        font-weight: 600;
    }

    .summary-value {
        font-weight: 900;
        color: #111827;
    }

    .summary-value.money {
        color: var(--vr-accent-dark);
        font-size: 1.1rem;
    }

    .book-btn {
        min-height: 56px;
        border-radius: 18px;
        background: linear-gradient(135deg, var(--vr-accent), #a3e635);
        border: 0;
        color: #111827;
        font-weight: 900;
        font-size: 1rem;
        box-shadow: 0 14px 24px rgba(132, 204, 22, 0.18);
    }

    .book-btn:hover {
        background: linear-gradient(135deg, #7fb61a, #95d429);
        color: #111827;
    }

    .book-btn.btn-unavailable,
    .book-btn.btn-unavailable:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #fff;
        box-shadow: 0 14px 24px rgba(239, 68, 68, 0.18);
        cursor: not-allowed;
    }

    .availability-alert {
        margin-top: 12px;
        border-radius: 14px;
        padding: 12px 14px;
        font-size: .9rem;
        font-weight: 700;
        display: none;
    }

    .availability-alert.is-available {
        display: block;
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .availability-alert.is-unavailable {
        display: block;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .mini-side-card {
        border-radius: 24px;
        border: 1px solid #edf1ea;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
    }

    .mini-side-card .card-body {
        padding: 20px 22px;
    }

    .mini-title {
        font-weight: 900;
        color: #111827;
        margin-bottom: 6px;
        font-size: 1rem;
    }

    .mini-text {
        color: var(--vr-muted);
        line-height: 1.5;
        font-size: 0.95rem;
    }

    .booking-setup-modal .modal-dialog,
    .rental-modal .modal-dialog {
        max-width: 1180px;
    }

    .booking-setup-modal .modal-content,
    .rental-modal .modal-content {
        border: 0;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 28px 60px rgba(15, 23, 42, 0.16);
        background:
            radial-gradient(circle at top left, rgba(132, 204, 22, 0.08), transparent 28%),
            linear-gradient(180deg, #ffffff 0%, #fbfdf8 100%);
    }

    .booking-setup-modal .modal-header,
    .rental-modal .modal-header {
        border-bottom: 1px solid #edf2e7;
        padding: 24px 28px 18px;
        background: rgba(255,255,255,0.92);
        backdrop-filter: blur(8px);
    }

    .booking-setup-modal .modal-body,
    .rental-modal .modal-body {
        padding: 26px 28px 28px;
    }

    .booking-setup-title {
        font-size: 1.18rem;
        font-weight: 900;
        color: #111827;
    }

    .booking-left-panel {
        background: #f8fbf6;
        border: 1px solid #e5eedc;
        border-radius: 28px;
        padding: 22px;
        height: 100%;
    }

    .booking-panel-label {
        display: block;
        font-weight: 800;
        margin-bottom: 8px;
        color: #1f2937;
        font-size: 0.98rem;
    }

    .booking-trigger {
        width: 100%;
        min-height: 56px;
        border: 1px solid #d3e0c7;
        border-radius: 18px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 0 16px;
        font-weight: 700;
        color: #111827;
        transition: all 0.2s ease;
    }

    .booking-trigger:hover {
        border-color: var(--vr-accent);
        background: #fcfff8;
    }

    .booking-trigger.active {
        border-color: var(--vr-accent);
        box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.10);
    }

    .trigger-left {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .trigger-icon {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: #f3fde7;
        color: var(--vr-accent-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .trigger-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .trigger-right {
        color: #9ca3af;
        font-size: 1rem;
        font-weight: 900;
        flex-shrink: 0;
    }

    .booking-select-wrap {
        position: relative;
    }

    .booking-select-wrap select {
        width: 100%;
        min-height: 56px;
        border-radius: 18px;
        border: 1px solid #d3e0c7;
        background: #fff;
        padding: 0 48px 0 16px;
        font-size: 0.98rem;
        font-weight: 700;
        color: #111827;
        appearance: none;
    }

    .booking-select-wrap::after {
        content: "⌄";
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        font-weight: 900;
        color: var(--vr-accent-dark);
        pointer-events: none;
    }

    .booking-helper {
        display: flex;
        gap: 12px;
        margin-top: 16px;
        color: var(--vr-muted);
        font-size: 0.93rem;
        line-height: 1.45;
        background: #fff;
        border: 1px dashed #d6e0ce;
        border-radius: 18px;
        padding: 14px 14px;
    }

    .booking-helper-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1px solid #b7c6aa;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
        margin-top: 1px;
        color: var(--vr-accent-dark);
        background: #f7fff0;
    }

    .booking-policy {
        margin-top: 18px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #4b5563;
        font-size: 0.95rem;
        font-weight: 700;
    }

    .booking-policy-badge {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #eef8e1;
        color: var(--vr-accent-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 900;
    }

    .calendar-shell {
        background: #ffffff;
        border: 1px solid #e3ebdb;
        border-radius: 30px;
        padding: 22px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
        height: 100%;
    }

    .calendar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .calendar-nav-btn {
        border: 0;
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: #f7fbf3;
        color: #111827;
        font-size: 1.5rem;
        font-weight: 900;
    }

    .calendar-nav-btn:hover {
        background: #eef8e3;
    }

    .calendar-month-title {
        font-size: 1.18rem;
        font-weight: 900;
        color: #111827;
    }

    .calendar-weekdays,
    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 12px;
    }

    .calendar-weekdays {
        margin-bottom: 10px;
    }

    .calendar-weekday {
        text-align: center;
        color: #6b7280;
        font-size: 0.92rem;
        font-weight: 700;
    }

    .calendar-day {
        width: 44px;
        height: 44px;
        margin: 0 auto;
        border: 0;
        border-radius: 16px;
        background: #f0fdf4;
        font-size: 0.97rem;
        font-weight: 700;
        color: #166534;
        transition: all 0.18s ease;
    }

    .calendar-day:hover:not(.is-empty):not(.is-disabled):not(.is-unavailable) {
        background: #dcfce7;
        color: #111827;
    }

    .calendar-day.is-empty {
        visibility: hidden;
    }

    .calendar-day.is-disabled {
        color: #d1d5db;
        cursor: not-allowed;
        background: #f3f4f6;
    }

    .calendar-day.is-today {
        outline: 2px solid #86efac;
        outline-offset: 1px;
    }

    .calendar-day.is-range {
        background: #bbf7d0;
        color: #14532d;
        border-radius: 14px;
    }

    .calendar-day.is-start,
    .calendar-day.is-end,
    .calendar-day.is-selected {
        background: linear-gradient(135deg, var(--vr-accent), #bef264);
        color: #111827;
        box-shadow: 0 10px 18px rgba(132, 204, 22, 0.22);
    }

    .calendar-day.is-unavailable {
        background: #fecaca;
        color: #991b1b;
        cursor: not-allowed;
        position: relative;
    }

    .calendar-day.is-unavailable::after {
        content: "";
        position: absolute;
        inset: 6px;
        border-top: 2px solid #991b1b;
        transform: rotate(-35deg);
    }

    .calendar-legend {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }

    .calendar-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: .86rem;
        color: #4b5563;
        font-weight: 700;
    }

    .calendar-legend-dot {
        width: 14px;
        height: 14px;
        border-radius: 5px;
        display: inline-block;
    }

    .calendar-legend-dot.available {
        background: #bbf7d0;
    }

    .calendar-legend-dot.unavailable {
        background: #fecaca;
    }

    .time-panel {
        background: linear-gradient(180deg, #fbfdf8 0%, #ffffff 100%);
        border: 1px solid #e5eedc;
        border-radius: 28px;
        padding: 18px;
        height: 100%;
    }

    .time-panel-title {
        font-size: 0.95rem;
        font-weight: 900;
        color: #111827;
        margin-bottom: 14px;
    }

    .time-buttons-column {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-height: 470px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .time-slot-btn {
        min-height: 46px;
        border: 1px solid #d4dfc9;
        border-radius: 14px;
        background: #fff;
        color: #4b5563;
        font-weight: 800;
        transition: all 0.18s ease;
    }

    .time-slot-btn:hover {
        border-color: var(--vr-accent);
        background: #fbfff5;
        color: #111827;
    }

    .time-slot-btn.active {
        border-color: var(--vr-accent);
        background: linear-gradient(135deg, #f7ffe8, #ffffff);
        color: #111827;
        box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.10);
    }

    .selection-preview {
        background: linear-gradient(135deg, #f8fff1, #ffffff);
        border: 1px solid #e2ecd8;
        border-radius: 24px;
        padding: 18px;
        margin-top: 18px;
    }

    .preview-title {
        font-size: 0.95rem;
        font-weight: 900;
        color: #111827;
        margin-bottom: 10px;
    }

    .preview-row {
        display: flex;
        justify-content: space-between;
        gap: 18px;
        padding: 8px 0;
        font-size: 0.93rem;
    }

    .preview-row + .preview-row {
        border-top: 1px dashed #d9e4cf;
    }

    .preview-label {
        color: var(--vr-muted);
        font-weight: 700;
    }

    .preview-value {
        color: #111827;
        font-weight: 900;
        text-align: right;
    }

    .booking-modal-footer-actions {
        display: flex;
        gap: 18px;
        margin-top: 24px;
    }

    .booking-clear-btn,
    .booking-confirm-btn,
    .rental-close-btn,
    .rental-save-btn {
        flex: 1;
        min-height: 56px;
        border-radius: 18px;
        font-weight: 900;
        font-size: 1rem;
    }

    .booking-clear-btn,
    .rental-close-btn {
        border: 1px solid #cbd5c0;
        background: #fff;
        color: #4b5563;
    }

    .booking-clear-btn:hover,
    .rental-close-btn:hover {
        background: #f8faf7;
    }

    .booking-confirm-btn,
    .rental-save-btn {
        border: 0;
        background: linear-gradient(135deg, var(--vr-accent), #a3e635);
        color: #111827;
        box-shadow: 0 16px 28px rgba(132, 204, 22, 0.18);
    }

    .booking-confirm-btn:hover,
    .rental-save-btn:hover {
        background: linear-gradient(135deg, #7fb61a, #95d429);
    }

    .booking-confirm-btn.is-unavailable,
    .booking-confirm-btn.is-unavailable:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #fff;
        box-shadow: 0 16px 28px rgba(239, 68, 68, 0.18);
    }

    .rental-section-card {
        background: #ffffff;
        border: 1px solid #e7eedf;
        border-radius: 22px;
        padding: 18px;
    }

    .rental-section-title {
        font-size: 1rem;
        font-weight: 900;
        color: #111827;
        margin-bottom: 14px;
    }

    .rental-vehicle-summary {
        background: linear-gradient(135deg, #f7fff0, #ffffff);
        border: 1px solid #e5eedc;
        border-radius: 18px;
        padding: 16px 18px;
    }

    .rental-vehicle-summary .label {
        color: #6b7280;
        font-size: 0.84rem;
        margin-bottom: 4px;
    }

    .rental-vehicle-summary .value {
        color: #111827;
        font-weight: 800;
        font-size: 0.98rem;
    }

    .rental-input-label {
        font-size: 0.9rem;
        font-weight: 800;
        color: #374151;
        margin-bottom: 8px;
    }

    .rental-modal .form-control,
    .rental-modal .form-select,
    .rental-modal textarea {
        min-height: 52px;
        border-radius: 16px;
        border: 1px solid #d8e3ce;
        background: #ffffff;
        box-shadow: none;
    }

    .rental-modal textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .rental-modal .form-control:focus,
    .rental-modal .form-select:focus,
    .rental-modal textarea:focus {
        border-color: #84cc16;
        box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.10);
    }

    .driver-toggle-group {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .driver-toggle-input {
        display: none;
    }

    .driver-toggle-label {
        min-height: 54px;
        border-radius: 16px;
        border: 1px solid #d8e3ce;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        padding: 0 12px;
    }

    .driver-toggle-label:hover {
        border-color: #84cc16;
        background: #fbfff5;
    }

    .driver-toggle-input:checked + .driver-toggle-label {
        border-color: #84cc16;
        background: linear-gradient(135deg, #f3fde7, #ffffff);
        color: #111827;
        box-shadow: 0 0 0 4px rgba(132, 204, 22, 0.10);
    }

    .rental-summary-mini {
        background: linear-gradient(180deg, #f8fbf5 0%, #ffffff 100%);
        border: 1px solid #e5eedc;
        border-radius: 18px;
        padding: 14px 16px;
    }

    .rental-summary-mini .mini-label {
        font-size: 0.82rem;
        color: #6b7280;
        margin-bottom: 6px;
        font-weight: 700;
    }

    .rental-summary-mini .mini-value {
        font-size: 1rem;
        font-weight: 900;
        color: #111827;
    }

    .rental-summary-mini .mini-value.money {
        color: #65a30d;
    }

    @media (max-width: 1199px) {
        .spec-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 991px) {
        .gallery-main-img {
            height: 320px;
        }

        .gallery-main-wrap {
            min-height: 320px;
        }

        .sticky-booking {
            position: static;
        }

        .spec-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .rules-list,
        .guide-grid {
            grid-template-columns: 1fr;
        }

        .time-buttons-column {
            max-height: unset;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

        .booking-modal-footer-actions {
            flex-direction: column;
        }

        .top-status-row {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 767px) {
        .driver-toggle-group {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .spec-grid {
            grid-template-columns: 1fr;
        }

        .page-topbar {
            flex-direction: column;
            align-items: flex-start;
        }

        .topbar-actions {
            width: 100%;
        }

        .time-buttons-column {
            grid-template-columns: 1fr;
        }

        .vehicle-title {
            font-size: 1.9rem;
        }

        .hero-card .card-body,
        .section-card .card-body {
            padding: 22px 20px;
        }
    }
</style>

@php
    $today = now()->format('Y-m-d');
    $unavailableDates = [];
    $vehicleRentals = $vehicle->rentals ?? collect();

    foreach ($vehicleRentals->whereIn('status', ['active', 'reserved']) as $rentalItem) {
        try {
            $start = \Carbon\Carbon::parse($rentalItem->start_date)->copy();
            $end = \Carbon\Carbon::parse($rentalItem->end_date)->copy();

            while ($start->lte($end)) {
                $unavailableDates[] = $start->format('Y-m-d');
                $start->addDay();
            }
        } catch (\Exception $e) {
        }
    }

    $unavailableDates = array_values(array_unique($unavailableDates));

    $displayStatus = 'available';

    if ($vehicle->status === 'maintenance') {
        $displayStatus = 'maintenance';
    } elseif ($vehicleRentals->whereIn('status', ['active', 'reserved'])->count() > 0) {
        $displayStatus = 'partial';
    }
@endphp

<div class="vehicle-page">
    <div class="page-topbar">
        <a href="{{ route('vehicles.index') }}" class="back-link">
            <span style="font-size:1.3rem;">&larr;</span>
            <span>Back to Vehicles</span>
        </a>

        <div class="topbar-actions">
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-outline-primary admin-action-btn">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>

                <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="btn btn-outline-danger admin-action-btn"
                        onclick="return confirm('Delete this vehicle?')">
                        <i class="bi bi-trash3 me-1"></i> Delete
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            <div class="top-hero-wrap">
                <div class="gallery-shell mb-4">
                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class="gallery-main-wrap">
                                @php
                                    $mainImage = $vehicle->images->first();
                                @endphp

                                @if($mainImage)
                                    <img
                                        id="mainVehicleImage"
                                        src="{{ asset('storage/' . $mainImage->image_path) }}"
                                        class="gallery-main-img"
                                        alt="Vehicle Image"
                                    >
                                @else
                                    <div class="d-flex align-items-center justify-content-center gallery-main-img text-muted">
                                        No image uploaded
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="row g-3">
                                @forelse($vehicle->images as $index => $img)
                                    <div class="col-6 col-lg-12">
                                        <img
                                            src="{{ asset('storage/' . $img->image_path) }}"
                                            class="gallery-thumb {{ $index === 0 ? 'active' : '' }}"
                                            onclick="changeMainImage(this)"
                                            alt="Vehicle Thumbnail"
                                        >
                                    </div>
                                @empty
                                    <div class="col-12 text-muted">No images uploaded.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="vr-card hero-card">
                    <div class="card-body">
                        <div class="top-status-row">
                            <div>
                                <div class="vehicle-title">{{ $vehicle->vehicle_name }}</div>
                                <div class="vehicle-subtitle">
                                    {{ $vehicle->brand }} {{ $vehicle->model }}
                                    @if($vehicle->carType)
                                        • {{ $vehicle->carType->name }}
                                    @endif
                                </div>
                            </div>

                            <div class="top-status-stack">
                                <span class="top-meta-chip">Calendar-based availability</span>

                                @if($displayStatus === 'available')
                                    <span class="status-pill available">Available for Booking</span>
                                @elseif($displayStatus === 'partial')
                                    <span class="status-pill partial">Partially Booked</span>
                                @elseif($displayStatus === 'maintenance')
                                    <span class="status-pill maintenance">Under Maintenance</span>
                                @endif
                            </div>
                        </div>

                        <div class="spec-grid">
                            <div class="spec-card">
                                <div class="spec-label">Capacity</div>
                                <div class="spec-value">{{ $vehicle->seats ?? '-' }} Seater</div>
                            </div>

                            <div class="spec-card">
                                <div class="spec-label">Transmission</div>
                                <div class="spec-value">{{ $vehicle->transmission ?? '-' }}</div>
                            </div>

                            <div class="spec-card">
                                <div class="spec-label">Fuel Type</div>
                                <div class="spec-value">{{ $vehicle->fuel_type ?? '-' }}</div>
                            </div>

                            <div class="spec-card">
                                <div class="spec-label">Plate Number</div>
                                <div class="spec-value">{{ $vehicle->plate_number }}</div>
                            </div>

                            <div class="spec-card">
                                <div class="spec-label">Color</div>
                                <div class="spec-value">{{ $vehicle->color ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="vr-card section-card mb-4">
                <div class="card-body">
                    <div class="section-title">Vehicle Description</div>
                    <div class="section-muted">
                        {{ $vehicle->description ?: 'No description available.' }}
                    </div>
                </div>
            </div>

            <div class="vr-card section-card mb-4">
                <div class="card-body">
                    <div class="section-title">Included Features</div>

                    <div class="row g-3">
                        @forelse($vehicle->features as $feature)
                            <div class="col-md-4 col-lg-3">
                                <div class="feature-chip h-100">
                                    {{ $feature->feature_name }}
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-muted">No features listed.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="vr-card section-card mb-4">
                <div class="card-body">
                    <div class="section-title">Rental Duration Guide</div>

                    <div class="guide-grid">
                        <div class="guide-box">
                            <div class="label">Minimum Rental Duration</div>
                            <div class="value">{{ $vehicle->min_rental_days ?? 1 }} day</div>
                        </div>

                        <div class="guide-box">
                            <div class="label">Maximum Rental Duration</div>
                            <div class="value">{{ $vehicle->max_rental_days ?? 5 }} day(s)</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="vr-card section-card mb-4">
                <div class="card-body">
                    <div class="section-title">Vehicle Rules</div>

                    @if($vehicle->rules->count())
                        <div class="rules-list">
                            @foreach($vehicle->rules as $rule)
                                <div class="rule-item">
                                    <span class="rule-dot"></span>
                                    <span>{{ $rule->rule_text }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">No rules listed.</p>
                    @endif
                </div>
            </div>

            <div class="coding-rules-card">
                <div class="card-body p-4">
                    <a
                        href="https://ltoportal.ph/number-coding-hours-metro-manila/"
                        target="_blank"
                        class="coding-rules-link"
                    >
                        <div class="coding-rules-content">
                            <span class="coding-rules-title">Coding Rules</span>
                            <span class="coding-rules-subtitle">View Metro Manila number coding schedule and restrictions</span>
                        </div>
                        <span class="coding-rules-arrow">›</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sticky-booking">

                <div class="mini-side-card">
                    <div class="card-body">
                        <div class="mini-title">Rental Limit</div>
                        <div class="mini-text">
                            Up to {{ $vehicle->max_rental_days ?? 5 }} day(s) maximum trip duration.
                        </div>
                    </div>
                </div>

                <div class="mini-side-card">
                    <div class="card-body">
                        <div class="mini-title">Vehicle Snapshot</div>
                        <div class="mini-text">
                            {{ $vehicle->seats ?? '-' }} seats • {{ $vehicle->transmission ?? '-' }} • {{ $vehicle->fuel_type ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="mini-side-card">
                    <div class="card-body">
                        <div class="mini-title">Plate &amp; Color</div>
                        <div class="mini-text">
                            {{ $vehicle->plate_number }} • {{ $vehicle->color ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="booking-card">
                    <div class="booking-head">
                        <div class="booking-title">Rental Pricing</div>
                        <div class="booking-subtitle">Select your preferred schedule before confirming the trip.</div>

                        <div class="booking-price-row">
                            <div class="price-amount">₱{{ number_format($vehicle->rental_price_per_day, 2) }}</div>
                            <div class="text-muted">per day</div>
                        </div>
                    </div>

                    <div class="booking-form-wrap">
                        <div class="mb-3">
                            <div class="booking-label">Trip Start</div>
                            <input
                                type="text"
                                id="sidebar_start_display"
                                class="form-control sidebar-display-input"
                                placeholder="Choose trip start"
                                readonly
                                data-bs-toggle="modal"
                                data-bs-target="#bookingDateModal"
                            >
                            <input type="hidden" id="sidebar_start_date">
                            <input type="hidden" id="sidebar_start_time">
                        </div>

                        <div class="mb-3">
                            <div class="booking-label">Trip End</div>
                            <input
                                type="text"
                                id="sidebar_end_display"
                                class="form-control sidebar-display-input"
                                placeholder="Choose trip end"
                                readonly
                                data-bs-toggle="modal"
                                data-bs-target="#bookingDateModal"
                            >
                            <input type="hidden" id="sidebar_end_date">
                            <input type="hidden" id="sidebar_end_time">
                        </div>

                        <div class="mb-3">
                            <div class="booking-label">Delivery Method</div>
                            <input
                                type="text"
                                id="sidebar_delivery_display"
                                class="form-control sidebar-display-input"
                                placeholder="Choose delivery method"
                                readonly
                                data-bs-toggle="modal"
                                data-bs-target="#bookingDateModal"
                            >
                            <input type="hidden" id="sidebar_delivery_method" value="Customer Pickup">
                        </div>

                        <div class="booking-summary-box mb-3">
                            <div class="summary-stat">
                                <div class="summary-label">Estimated Days</div>
                                <div class="summary-value" id="sidebar_days_display">0 day(s)</div>
                            </div>
                            <div class="summary-stat">
                                <div class="summary-label">Estimated Total</div>
                                <div class="summary-value money" id="sidebar_total_display">₱0.00</div>
                            </div>
                        </div>

                        <div id="sidebarAvailabilityAlert" class="availability-alert"></div>

                        @if(auth()->user()->role === 'employee')
                            <button
                                type="button"
                                class="btn book-btn w-100"
                                id="openBookingBtn"
                                data-bs-toggle="modal"
                                data-bs-target="#rentalModal"
                            >
                                Book Vehicle
                            </button>
                        @else
                            <button type="button" class="btn btn-outline-secondary w-100" disabled>
                                Admin View
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade booking-setup-modal" id="bookingDateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="booking-setup-title">Customize your booking schedule</div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="booking-left-panel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="booking-panel-label">Trip Start</label>
                                    <button type="button" class="booking-trigger" id="openStartPickerBtn">
                                        <span class="trigger-left">
                                            <span class="trigger-icon">🗓</span>
                                            <span class="trigger-text" id="booking_start_label">Select start date</span>
                                        </span>
                                        <span class="trigger-right">•</span>
                                    </button>
                                </div>

                                <div class="col-12">
                                    <label class="booking-panel-label">Start Time</label>
                                    <button type="button" class="booking-trigger" id="startTimeSummaryBtn">
                                        <span class="trigger-left">
                                            <span class="trigger-icon">🕒</span>
                                            <span class="trigger-text" id="booking_start_time_label">Choose start time</span>
                                        </span>
                                        <span class="trigger-right">•</span>
                                    </button>
                                </div>

                                <div class="col-12">
                                    <label class="booking-panel-label">Trip End</label>
                                    <button type="button" class="booking-trigger" id="openEndPickerBtn">
                                        <span class="trigger-left">
                                            <span class="trigger-icon">🗓</span>
                                            <span class="trigger-text" id="booking_end_label">Select end date</span>
                                        </span>
                                        <span class="trigger-right">•</span>
                                    </button>
                                </div>

                                <div class="col-12">
                                    <label class="booking-panel-label">End Time</label>
                                    <button type="button" class="booking-trigger" id="endTimeSummaryBtn">
                                        <span class="trigger-left">
                                            <span class="trigger-icon">🕒</span>
                                            <span class="trigger-text" id="booking_end_time_label">Choose end time</span>
                                        </span>
                                        <span class="trigger-right">•</span>
                                    </button>
                                </div>

                                <div class="col-12">
                                    <label class="booking-panel-label">Delivery Method</label>
                                    <div class="booking-select-wrap">
                                        <select id="modal_delivery_method">
                                            <option value="Customer Pickup">Customer Pickup</option>
                                            <option value="Vehicle Delivery">Vehicle Delivery</option>
                                            <option value="Guest Pickup & Guest Return">Guest Pickup & Guest Return</option>
                                        </select>
                                    </div>

                                    <div class="booking-helper">
                                        <span class="booking-helper-icon">i</span>
                                        <span>
                                            Unavailable dates are blocked and cannot be selected.
                                        </span>
                                    </div>

                                    <div class="booking-policy">
                                        <span>24-hour booking policy</span>
                                        <span class="booking-policy-badge">?</span>
                                    </div>
                                </div>
                            </div>

                            <div class="selection-preview">
                                <div class="preview-title">Current Selection</div>

                                <div class="preview-row">
                                    <div class="preview-label">Start</div>
                                    <div class="preview-value" id="preview_start_value">Not selected</div>
                                </div>

                                <div class="preview-row">
                                    <div class="preview-label">End</div>
                                    <div class="preview-value" id="preview_end_value">Not selected</div>
                                </div>

                                <div class="preview-row">
                                    <div class="preview-label">Delivery</div>
                                    <div class="preview-value" id="preview_delivery_value">Customer Pickup</div>
                                </div>

                                <div class="preview-row">
                                    <div class="preview-label">Estimated Days</div>
                                    <div class="preview-value" id="preview_days_value">0 day(s)</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="calendar-shell">
                            <div class="calendar-header">
                                <button type="button" class="calendar-nav-btn" id="calendarPrevBtn">‹</button>
                                <div class="calendar-month-title" id="calendarMonthTitle">Month 2026</div>
                                <button type="button" class="calendar-nav-btn" id="calendarNextBtn">›</button>
                            </div>

                            <div class="calendar-weekdays">
                                <div class="calendar-weekday">Su</div>
                                <div class="calendar-weekday">Mo</div>
                                <div class="calendar-weekday">Tu</div>
                                <div class="calendar-weekday">We</div>
                                <div class="calendar-weekday">Th</div>
                                <div class="calendar-weekday">Fr</div>
                                <div class="calendar-weekday">Sa</div>
                            </div>

                            <div class="calendar-days" id="calendarDaysGrid"></div>

                            <div class="calendar-legend">
                                <span class="calendar-legend-item">
                                    <span class="calendar-legend-dot available"></span>
                                    Available
                                </span>
                                <span class="calendar-legend-item">
                                    <span class="calendar-legend-dot unavailable"></span>
                                    Unavailable
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="time-panel">
                            <div class="time-panel-title">Pick a time slot</div>
                            <div class="time-buttons-column" id="timeButtonsColumn"></div>
                        </div>
                    </div>
                </div>

                <div class="booking-modal-footer-actions">
                    <button type="button" class="booking-clear-btn" id="clearBookingSelectionBtn">Clear All</button>
                    <button type="button" class="booking-confirm-btn" id="confirmBookingSelectionBtn">Save Booking Details</button>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'employee')
<div class="modal fade rental-modal" id="rentalModal" tabindex="-1" aria-labelledby="rentalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold mb-1" id="rentalModalLabel">Create Rental Transaction</h5>
                    <div class="text-muted small">Complete the booking details below to save the transaction.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="rentalForm" action="{{ route('rentals.store') }}" method="POST">
                    @csrf

                    <div class="rental-vehicle-summary mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="label">Vehicle</div>
                                <div class="value">{{ $vehicle->vehicle_name }} — {{ $vehicle->plate_number }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="label">Price per day</div>
                                <div class="value">₱{{ number_format($vehicle->rental_price_per_day, 2) }}</div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                    <div class="rental-section-card mb-4">
                        <div class="rental-section-title">Customer Information</div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="rental-input-label">Full Name</label>
                                <input type="text" name="customer_full_name" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="rental-input-label">Contact Number</label>
                                <input
                                    type="text"
                                    name="customer_contact_number"
                                    id="customer_contact_number"
                                    class="form-control"
                                    required
                                    inputmode="numeric"
                                    pattern="[0-9]{11}"
                                    maxlength="11"
                                    minlength="11"
                                    placeholder="09XXXXXXXXX"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="rental-input-label">Address</label>
                                <input type="text" name="customer_address" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="rental-input-label">License Number</label>
                                <input type="text" name="customer_license_number" class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="rental-input-label">Customer Notes</label>
                                <textarea name="customer_notes" rows="3" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="rental-section-card">
                        <div class="rental-section-title">Rental Information</div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="rental-input-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" required min="{{ $today }}">
                            </div>

                            <div class="col-md-6">
                                <label class="rental-input-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" required min="{{ $today }}">
                            </div>

                            <div class="col-md-6">
                                <label class="rental-input-label">Delivery Method</label>
                                <select name="delivery_method" id="delivery_method" class="form-select">
                                    <option value="Customer Pickup">Customer Pickup</option>
                                    <option value="Vehicle Delivery">Vehicle Delivery</option>
                                    <option value="Guest Pickup & Guest Return">Guest Pickup & Guest Return</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="rental-input-label d-block">Driver Option</label>

                                <div class="driver-toggle-group">
                                    <div>
                                        <input
                                            type="radio"
                                            class="driver-toggle-input"
                                            name="driver_option"
                                            id="driver_option_without"
                                            value="without_driver"
                                            checked
                                        >
                                        <label for="driver_option_without" class="driver-toggle-label">
                                            Without Driver
                                        </label>
                                    </div>

                                    <div>
                                        <input
                                            type="radio"
                                            class="driver-toggle-input"
                                            name="driver_option"
                                            id="driver_option_with"
                                            value="with_driver"
                                        >
                                        <label for="driver_option_with" class="driver-toggle-label">
                                            With Driver
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="rental-input-label">Driver Fee Per Day</label>
                                <input type="number" step="0.01" min="0" name="driver_fee" id="driver_fee" value="0" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="rental-input-label">Downpayment</label>
                                <input type="number" step="0.01" min="0" name="downpayment" id="downpayment" value="0" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="rental-input-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="active">Active</option>
                                    <option value="reserved">Reserved</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <div class="rental-summary-mini">
                                    <div class="mini-label">Estimated Days</div>
                                    <div class="mini-value" id="rental_days_preview">0 day(s)</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="rental-summary-mini">
                                    <div class="mini-label">Estimated Total</div>
                                    <div class="mini-value money" id="total_amount_preview">₱0.00</div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="rental-input-label">Remarks</label>
                                <textarea name="remarks" rows="3" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-body pt-0">
                <div class="booking-modal-footer-actions">
                    <button type="button" class="rental-close-btn" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="rental-save-btn" id="saveRentalBtn" onclick="submitRentalForm()">Save Transaction</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function changeMainImage(el) {
        const main = document.getElementById('mainVehicleImage');
        if (!main) return;

        main.src = el.src;

        document.querySelectorAll('.gallery-thumb').forEach(img => {
            img.classList.remove('active');
        });

        el.classList.add('active');
    }

    const vehiclePricePerDay = {{ (float) $vehicle->rental_price_per_day }};
    const todayString = "{{ $today }}";
    const unavailableDates = @json($unavailableDates);

    const unavailableDateSet = new Set(unavailableDates);

    const sidebarStartDisplay = document.getElementById('sidebar_start_display');
    const sidebarEndDisplay = document.getElementById('sidebar_end_display');
    const sidebarDeliveryDisplay = document.getElementById('sidebar_delivery_display');

    const sidebarStartDateHidden = document.getElementById('sidebar_start_date');
    const sidebarEndDateHidden = document.getElementById('sidebar_end_date');
    const sidebarStartTimeHidden = document.getElementById('sidebar_start_time');
    const sidebarEndTimeHidden = document.getElementById('sidebar_end_time');
    const sidebarDeliveryMethodHidden = document.getElementById('sidebar_delivery_method');

    const sidebarDaysDisplay = document.getElementById('sidebar_days_display');
    const sidebarTotalDisplay = document.getElementById('sidebar_total_display');
    const sidebarAvailabilityAlert = document.getElementById('sidebarAvailabilityAlert');

    const openBookingBtn = document.getElementById('openBookingBtn');
    const saveRentalBtn = document.getElementById('saveRentalBtn');

    const driverOptionInputs = document.querySelectorAll('input[name="driver_option"]');
    const driverFee = document.getElementById('driver_fee');
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const deliveryMethod = document.getElementById('delivery_method');
    const downpayment = document.getElementById('downpayment');
    const rentalDaysPreview = document.getElementById('rental_days_preview');
    const totalAmountPreview = document.getElementById('total_amount_preview');

    const bookingStartLabel = document.getElementById('booking_start_label');
    const bookingEndLabel = document.getElementById('booking_end_label');
    const bookingStartTimeLabel = document.getElementById('booking_start_time_label');
    const bookingEndTimeLabel = document.getElementById('booking_end_time_label');

    const previewStartValue = document.getElementById('preview_start_value');
    const previewEndValue = document.getElementById('preview_end_value');
    const previewDeliveryValue = document.getElementById('preview_delivery_value');
    const previewDaysValue = document.getElementById('preview_days_value');

    const modalDeliveryMethod = document.getElementById('modal_delivery_method');
    const calendarMonthTitle = document.getElementById('calendarMonthTitle');
    const calendarDaysGrid = document.getElementById('calendarDaysGrid');
    const calendarPrevBtn = document.getElementById('calendarPrevBtn');
    const calendarNextBtn = document.getElementById('calendarNextBtn');
    const timeButtonsColumn = document.getElementById('timeButtonsColumn');

    const openStartPickerBtn = document.getElementById('openStartPickerBtn');
    const openEndPickerBtn = document.getElementById('openEndPickerBtn');
    const startTimeSummaryBtn = document.getElementById('startTimeSummaryBtn');
    const endTimeSummaryBtn = document.getElementById('endTimeSummaryBtn');

    const clearBookingSelectionBtn = document.getElementById('clearBookingSelectionBtn');
    const confirmBookingSelectionBtn = document.getElementById('confirmBookingSelectionBtn');
    const bookingDateModalEl = document.getElementById('bookingDateModal');

    const customerContactNumber = document.getElementById('customer_contact_number');

    const bookingState = {
        selecting: 'startDate',
        visibleMonth: null,
        startDate: null,
        endDate: null,
        startTime: '',
        endTime: '',
        deliveryMethod: 'Customer Pickup'
    };

    const timeSlots = [
        '6:00 AM', '6:30 AM', '7:00 AM', '7:30 AM',
        '8:00 AM', '8:30 AM', '9:00 AM', '9:30 AM',
        '10:00 AM', '10:30 AM', '11:00 AM', '11:30 AM',
        '12:00 PM', '12:30 PM', '1:00 PM', '1:30 PM',
        '2:00 PM', '2:30 PM', '3:00 PM', '3:30 PM',
        '4:00 PM', '4:30 PM', '5:00 PM', '5:30 PM',
        '6:00 PM'
    ];

    function parseDate(dateString) {
        if (!dateString) return null;
        const parts = dateString.split('-');
        if (parts.length !== 3) return null;
        return new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
    }

    function formatYmd(date) {
        if (!(date instanceof Date)) return '';
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function formatPrettyDate(dateString) {
        const date = parseDate(dateString);
        if (!date) return '';
        return date.toLocaleDateString('en-US', {
            month: 'long',
            day: 'numeric',
            year: 'numeric'
        });
    }

    function formatMoney(amount) {
        return '₱' + amount.toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function isSameDate(a, b) {
        if (!a || !b) return false;
        return formatYmd(a) === formatYmd(b);
    }

    function isBeforeDate(a, b) {
        return formatYmd(a) < formatYmd(b);
    }

    function isAfterDate(a, b) {
        return formatYmd(a) > formatYmd(b);
    }

    function isUnavailableDate(dateObj) {
        return unavailableDateSet.has(formatYmd(dateObj));
    }

    function rangeHasUnavailable(startValue, endValue) {
        const start = parseDate(startValue);
        const end = parseDate(endValue);

        if (!start || !end || end < start) return false;

        const current = new Date(start.getFullYear(), start.getMonth(), start.getDate());
        while (current <= end) {
            if (isUnavailableDate(current)) return true;
            current.setDate(current.getDate() + 1);
        }
        return false;
    }

    function getRentalDays(startValue, endValue) {
        const start = parseDate(startValue);
        const end = parseDate(endValue);

        if (!start || !end) return 0;
        if (end < start) return 0;

        const diffTime = end.getTime() - start.getTime();
        return Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
    }

    function getSelectedDriverOption() {
        const selected = document.querySelector('input[name="driver_option"]:checked');
        return selected ? selected.value : 'without_driver';
    }

    function updateSidebarBookingState() {
        const hasDates = !!(sidebarStartDateHidden.value && sidebarEndDateHidden.value);
        const isUnavailable = hasDates && rangeHasUnavailable(sidebarStartDateHidden.value, sidebarEndDateHidden.value);

        if (!openBookingBtn) return;

        if (!hasDates) {
            openBookingBtn.disabled = false;
            openBookingBtn.textContent = 'Book Vehicle';
            openBookingBtn.classList.remove('btn-unavailable');
            sidebarAvailabilityAlert.className = 'availability-alert';
            sidebarAvailabilityAlert.textContent = '';
            return;
        }

        if (isUnavailable) {
            openBookingBtn.disabled = true;
            openBookingBtn.textContent = 'Unavailable';
            openBookingBtn.classList.add('btn-unavailable');
            sidebarAvailabilityAlert.className = 'availability-alert is-unavailable';
            sidebarAvailabilityAlert.textContent = 'Selected date range is unavailable for this vehicle.';
        } else {
            openBookingBtn.disabled = false;
            openBookingBtn.textContent = 'Book Vehicle';
            openBookingBtn.classList.remove('btn-unavailable');
            sidebarAvailabilityAlert.className = 'availability-alert is-available';
            sidebarAvailabilityAlert.textContent = 'Selected date range is available.';
        }
    }

    function computeSidebarTotals() {
        const days = getRentalDays(sidebarStartDateHidden.value, sidebarEndDateHidden.value);
        const total = vehiclePricePerDay * days;

        sidebarDaysDisplay.textContent = days + ' day(s)';
        sidebarTotalDisplay.textContent = formatMoney(total);
        updateSidebarBookingState();
    }

    function computeModalTotals() {
        const days = getRentalDays(startDate.value, endDate.value);
        const driverFeeValue = parseFloat(driverFee.value || 0);

        let total = vehiclePricePerDay * days;

        if (getSelectedDriverOption() === 'with_driver') {
            total += driverFeeValue * days;
        }

        rentalDaysPreview.textContent = days + ' day(s)';
        totalAmountPreview.textContent = formatMoney(total);

        if (startDate.value && endDate.value && rangeHasUnavailable(startDate.value, endDate.value)) {
            if (saveRentalBtn) {
                saveRentalBtn.textContent = 'Unavailable';
                saveRentalBtn.classList.add('btn-unavailable');
            }
        } else {
            if (saveRentalBtn) {
                saveRentalBtn.textContent = 'Save Transaction';
                saveRentalBtn.classList.remove('btn-unavailable');
            }
        }
    }

    function toggleDriverFee() {
        if (getSelectedDriverOption() === 'without_driver') {
            driverFee.value = 0;
            driverFee.setAttribute('readonly', 'readonly');
        } else {
            driverFee.removeAttribute('readonly');
        }

        computeModalTotals();
    }

    function syncSidebarToRentalModal() {
        startDate.value = sidebarStartDateHidden.value || '';
        endDate.value = sidebarEndDateHidden.value || '';
        deliveryMethod.value = sidebarDeliveryMethodHidden.value || 'Customer Pickup';

        if (startDate.value) {
            endDate.min = startDate.value;
        } else {
            endDate.min = todayString;
        }

        computeModalTotals();
    }

    function initBookingState() {
        bookingState.deliveryMethod = sidebarDeliveryMethodHidden.value || 'Customer Pickup';
        bookingState.startDate = sidebarStartDateHidden.value ? parseDate(sidebarStartDateHidden.value) : null;
        bookingState.endDate = sidebarEndDateHidden.value ? parseDate(sidebarEndDateHidden.value) : null;
        bookingState.startTime = sidebarStartTimeHidden.value || '';
        bookingState.endTime = sidebarEndTimeHidden.value || '';
        bookingState.selecting = bookingState.startDate ? 'endDate' : 'startDate';
        bookingState.visibleMonth = bookingState.startDate || parseDate(todayString) || new Date();
    }

    function refreshPreviewCard() {
        const startYmd = bookingState.startDate ? formatYmd(bookingState.startDate) : '';
        const endYmd = bookingState.endDate ? formatYmd(bookingState.endDate) : '';
        const days = getRentalDays(startYmd, endYmd);

        previewStartValue.textContent = bookingState.startDate
            ? `${formatPrettyDate(startYmd)}${bookingState.startTime ? ' • ' + bookingState.startTime : ''}`
            : 'Not selected';

        previewEndValue.textContent = bookingState.endDate
            ? `${formatPrettyDate(endYmd)}${bookingState.endTime ? ' • ' + bookingState.endTime : ''}`
            : 'Not selected';

        previewDeliveryValue.textContent = bookingState.deliveryMethod || 'Customer Pickup';
        previewDaysValue.textContent = days + ' day(s)';
    }

    function renderBookingSummaryLabels() {
        bookingStartLabel.textContent = bookingState.startDate
            ? formatPrettyDate(formatYmd(bookingState.startDate))
            : 'Select start date';

        bookingEndLabel.textContent = bookingState.endDate
            ? formatPrettyDate(formatYmd(bookingState.endDate))
            : 'Select end date';

        bookingStartTimeLabel.textContent = bookingState.startTime || 'Choose start time';
        bookingEndTimeLabel.textContent = bookingState.endTime || 'Choose end time';

        modalDeliveryMethod.value = bookingState.deliveryMethod || 'Customer Pickup';

        setTriggerHighlight();
        refreshPreviewCard();
        updateConfirmButtonState();
    }

    function updateConfirmButtonState() {
        const hasDates = bookingState.startDate && bookingState.endDate;
        const hasConflict = hasDates && rangeHasUnavailable(formatYmd(bookingState.startDate), formatYmd(bookingState.endDate));

        if (hasConflict) {
            confirmBookingSelectionBtn.textContent = 'Unavailable';
            confirmBookingSelectionBtn.classList.add('is-unavailable');
        } else {
            confirmBookingSelectionBtn.textContent = 'Save Booking Details';
            confirmBookingSelectionBtn.classList.remove('is-unavailable');
        }
    }

    function setTriggerHighlight() {
        const activeClass = 'active';

        [openStartPickerBtn, openEndPickerBtn, startTimeSummaryBtn, endTimeSummaryBtn].forEach(btn => {
            btn.classList.remove(activeClass);
        });

        if (bookingState.selecting === 'startDate') openStartPickerBtn.classList.add(activeClass);
        if (bookingState.selecting === 'endDate') openEndPickerBtn.classList.add(activeClass);
        if (bookingState.selecting === 'startTime') startTimeSummaryBtn.classList.add(activeClass);
        if (bookingState.selecting === 'endTime') endTimeSummaryBtn.classList.add(activeClass);
    }

    function renderCalendar() {
        const month = bookingState.visibleMonth.getMonth();
        const year = bookingState.visibleMonth.getFullYear();

        calendarMonthTitle.textContent = bookingState.visibleMonth.toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric'
        });

        calendarDaysGrid.innerHTML = '';

        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const startWeekday = firstDay.getDay();
        const totalDays = lastDay.getDate();
        const today = parseDate(todayString);

        for (let i = 0; i < startWeekday; i++) {
            const empty = document.createElement('button');
            empty.type = 'button';
            empty.className = 'calendar-day is-empty';
            calendarDaysGrid.appendChild(empty);
        }

        for (let day = 1; day <= totalDays; day++) {
            const current = new Date(year, month, day);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'calendar-day';
            btn.textContent = day;

            const unavailable = isUnavailableDate(current);
            const disabledPast = isBeforeDate(current, today);

            if (disabledPast) {
                btn.classList.add('is-disabled');
            } else if (unavailable) {
                btn.classList.add('is-unavailable');
            } else {
                btn.addEventListener('click', function () {
                    handleCalendarDateClick(current);
                });
            }

            if (isSameDate(current, today)) {
                btn.classList.add('is-today');
            }

            if (bookingState.startDate && isSameDate(current, bookingState.startDate)) {
                btn.classList.add('is-start', 'is-selected');
            }

            if (bookingState.endDate && isSameDate(current, bookingState.endDate)) {
                btn.classList.add('is-end', 'is-selected');
            }

            if (
                bookingState.startDate &&
                bookingState.endDate &&
                isAfterDate(current, bookingState.startDate) &&
                isBeforeDate(current, bookingState.endDate)
            ) {
                btn.classList.add('is-range');
            }

            calendarDaysGrid.appendChild(btn);
        }
    }

    function handleCalendarDateClick(dateObj) {
        if (isUnavailableDate(dateObj)) return;

        if (bookingState.selecting === 'endDate') {
            if (!bookingState.startDate) {
                bookingState.startDate = dateObj;
                bookingState.selecting = 'startTime';
            } else if (isBeforeDate(dateObj, bookingState.startDate)) {
                bookingState.startDate = dateObj;
                bookingState.endDate = null;
                bookingState.startTime = '';
                bookingState.endTime = '';
                bookingState.selecting = 'startTime';
            } else {
                const startYmd = formatYmd(bookingState.startDate);
                const endYmd = formatYmd(dateObj);

                if (rangeHasUnavailable(startYmd, endYmd)) {
                    alert('This selected date range is unavailable.');
                    return;
                }

                bookingState.endDate = dateObj;
                bookingState.selecting = 'endTime';
            }
        } else {
            bookingState.startDate = dateObj;

            if (bookingState.endDate && isBeforeDate(bookingState.endDate, bookingState.startDate)) {
                bookingState.endDate = null;
                bookingState.endTime = '';
            }

            bookingState.startTime = '';
            bookingState.selecting = 'startTime';
        }

        renderBookingSummaryLabels();
        renderCalendar();
        renderTimeButtons();
    }

    function renderTimeButtons() {
        timeButtonsColumn.innerHTML = '';

        timeSlots.forEach(function (slot) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'time-slot-btn';

            const active =
                (bookingState.selecting === 'startTime' && bookingState.startTime === slot) ||
                (bookingState.selecting === 'endTime' && bookingState.endTime === slot);

            if (active) btn.classList.add('active');

            btn.textContent = slot;

            btn.addEventListener('click', function () {
                if (bookingState.selecting === 'endTime') {
                    bookingState.endTime = slot;
                } else {
                    bookingState.startTime = slot;

                    if (!bookingState.endDate) {
                        bookingState.selecting = 'endDate';
                    } else {
                        bookingState.selecting = 'endTime';
                    }
                }

                renderBookingSummaryLabels();
                renderTimeButtons();
            });

            timeButtonsColumn.appendChild(btn);
        });
    }

    function clearBookingSelection() {
        bookingState.startDate = null;
        bookingState.endDate = null;
        bookingState.startTime = '';
        bookingState.endTime = '';
        bookingState.deliveryMethod = 'Customer Pickup';
        bookingState.selecting = 'startDate';
        bookingState.visibleMonth = parseDate(todayString) || new Date();

        renderBookingSummaryLabels();
        renderCalendar();
        renderTimeButtons();
    }

    function confirmBookingSelection() {
        if (!bookingState.startDate || !bookingState.endDate) {
            alert('Please select trip start and trip end dates.');
            return;
        }

        if (rangeHasUnavailable(formatYmd(bookingState.startDate), formatYmd(bookingState.endDate))) {
            alert('Selected date range is unavailable.');
            return;
        }

        if (!bookingState.startTime || !bookingState.endTime) {
            alert('Please select start and end time.');
            return;
        }

        const startYmd = formatYmd(bookingState.startDate);
        const endYmd = formatYmd(bookingState.endDate);

        sidebarStartDateHidden.value = startYmd;
        sidebarEndDateHidden.value = endYmd;
        sidebarStartTimeHidden.value = bookingState.startTime;
        sidebarEndTimeHidden.value = bookingState.endTime;
        sidebarDeliveryMethodHidden.value = bookingState.deliveryMethod;

        sidebarStartDisplay.value = `${formatPrettyDate(startYmd)} • ${bookingState.startTime}`;
        sidebarEndDisplay.value = `${formatPrettyDate(endYmd)} • ${bookingState.endTime}`;
        sidebarDeliveryDisplay.value = bookingState.deliveryMethod;

        computeSidebarTotals();

        const instance = bootstrap.Modal.getInstance(bookingDateModalEl);
        if (instance) instance.hide();
    }

    function submitRentalForm() {
        const contactInput = document.getElementById('customer_contact_number');

        if (!startDate.value || !endDate.value) {
            alert('Please select rental dates.');
            return;
        }

        if (contactInput) {
            const contact = contactInput.value.trim();

            if (!/^[0-9]{11}$/.test(contact)) {
                alert('Contact number must be 11 digits only.');
                contactInput.focus();
                return;
            }
        }

        if (rangeHasUnavailable(startDate.value, endDate.value)) {
            alert('This vehicle is unavailable on the selected date range.');
            return;
        }

        document.getElementById('rentalForm').submit();
    }

    openStartPickerBtn.addEventListener('click', function () {
        bookingState.selecting = 'startDate';
        renderBookingSummaryLabels();
        renderTimeButtons();
    });

    openEndPickerBtn.addEventListener('click', function () {
        bookingState.selecting = 'endDate';
        renderBookingSummaryLabels();
        renderTimeButtons();
    });

    startTimeSummaryBtn.addEventListener('click', function () {
        bookingState.selecting = 'startTime';
        renderBookingSummaryLabels();
        renderTimeButtons();
    });

    endTimeSummaryBtn.addEventListener('click', function () {
        bookingState.selecting = 'endTime';
        renderBookingSummaryLabels();
        renderTimeButtons();
    });

    modalDeliveryMethod.addEventListener('change', function () {
        bookingState.deliveryMethod = this.value;
        renderBookingSummaryLabels();
    });

    calendarPrevBtn.addEventListener('click', function () {
        bookingState.visibleMonth = new Date(
            bookingState.visibleMonth.getFullYear(),
            bookingState.visibleMonth.getMonth() - 1,
            1
        );
        renderCalendar();
    });

    calendarNextBtn.addEventListener('click', function () {
        bookingState.visibleMonth = new Date(
            bookingState.visibleMonth.getFullYear(),
            bookingState.visibleMonth.getMonth() + 1,
            1
        );
        renderCalendar();
    });

    clearBookingSelectionBtn.addEventListener('click', clearBookingSelection);
    confirmBookingSelectionBtn.addEventListener('click', confirmBookingSelection);

    bookingDateModalEl.addEventListener('show.bs.modal', function () {
        initBookingState();
        renderBookingSummaryLabels();
        renderCalendar();
        renderTimeButtons();
    });

    if (startDate) {
        startDate.addEventListener('input', function () {
            endDate.min = startDate.value || todayString;

            if (endDate.value && startDate.value && endDate.value < startDate.value) {
                endDate.value = startDate.value;
            }

            computeModalTotals();
        });

        startDate.addEventListener('change', function () {
            endDate.min = startDate.value || todayString;

            if (endDate.value && startDate.value && endDate.value < startDate.value) {
                endDate.value = startDate.value;
            }

            computeModalTotals();
        });
    }

    if (endDate) {
        endDate.addEventListener('input', computeModalTotals);
        endDate.addEventListener('change', computeModalTotals);
    }

    if (driverOptionInputs.length) {
        driverOptionInputs.forEach(input => {
            input.addEventListener('change', toggleDriverFee);
        });
    }

    if (driverFee) driverFee.addEventListener('input', computeModalTotals);
    if (downpayment) downpayment.addEventListener('input', computeModalTotals);

    if (customerContactNumber) {
        customerContactNumber.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    if (openBookingBtn) {
        openBookingBtn.addEventListener('click', function (e) {
            if (openBookingBtn.disabled) {
                e.preventDefault();
                return;
            }

            if (!sidebarStartDateHidden.value || !sidebarEndDateHidden.value || !sidebarStartTimeHidden.value || !sidebarEndTimeHidden.value) {
                e.preventDefault();
                alert('Please set your booking schedule first.');
                return;
            }

            if (rangeHasUnavailable(sidebarStartDateHidden.value, sidebarEndDateHidden.value)) {
                e.preventDefault();
                alert('Selected date range is unavailable.');
                return;
            }

            syncSidebarToRentalModal();
        });
    }

    const rentalModalEl = document.getElementById('rentalModal');
    if (rentalModalEl) {
        rentalModalEl.addEventListener('show.bs.modal', function (e) {
            if (rangeHasUnavailable(sidebarStartDateHidden.value, sidebarEndDateHidden.value)) {
                e.preventDefault();
                return;
            }
            syncSidebarToRentalModal();
        });
    }

    computeSidebarTotals();
    toggleDriverFee();
    computeModalTotals();
</script>
@endif

<script>
    function changeMainImage(el) {
        const main = document.getElementById('mainVehicleImage');
        if (!main) return;

        main.src = el.src;

        document.querySelectorAll('.gallery-thumb').forEach(img => {
            img.classList.remove('active');
        });

        el.classList.add('active');
    }
</script>

@endsection