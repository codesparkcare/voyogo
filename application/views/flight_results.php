<!-- Main Wrapper -->
<div style="background-color: #f5f7fa; padding-bottom: 90px;">
    
    <style>
    /* Modify Search Modal Overlay & Styling */
    .modify-search-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 99999;
        justify-content: center;
        align-items: center;
        padding: 20px;
        box-sizing: border-box;
        overflow-y: auto;
    }
    .modify-search-overlay.active {
        display: flex !important;
        animation: fadeInModal 0.25s ease-out forwards;
    }
    @keyframes fadeInModal {
        from { opacity: 0; transform: scale(0.97); }
        to { opacity: 1; transform: scale(1); }
    }
    .modify-search-modal {
        background: linear-gradient(90deg, #1ea5f2 0%, rgba(30, 165, 242, 0.96) 32%, rgba(30, 165, 242, 0.65) 65%, rgba(30, 165, 242, 0.15) 100%), 
                    url('<?php echo base_url("assets/images/modify-search-bg.jpg"); ?>') right center / cover no-repeat;
        border-radius: 22px;
        padding: 24px 28px 26px 28px;
        width: 100%;
        max-width: 1140px;
        box-shadow: 0 25px 60px -10px rgba(0, 0, 0, 0.45);
        position: relative;
        box-sizing: border-box;
    }
    .ms-close-btn {
        position: absolute;
        top: -14px;
        right: -14px;
        background: #ffffff;
        border: 2px solid #e2e8f0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        font-size: 16px;
        color: #334155;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        transition: all 0.2s ease;
        z-index: 100;
    }
    .ms-close-btn:hover {
        background: #ff3b30;
        border-color: #ff3b30;
        color: #ffffff;
        transform: scale(1.1);
    }
    .ms-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        position: relative;
    }
    .ms-trip-tabs {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .ms-trip-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 18px;
        background: #ffffff;
        border: none;
        border-radius: 30px;
        font-size: 13.5px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        transition: all 0.2s ease;
        user-select: none;
    }
    .ms-trip-tab:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
    }
    .ms-trip-tab input {
        display: none;
    }
    .ms-radio-indicator {
        width: 15px;
        height: 15px;
        border: 2px solid #94a3b8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        transition: all 0.2s;
        box-sizing: border-box;
    }
    .ms-trip-tab.active .ms-radio-indicator,
    .ms-trip-tab:has(input:checked) .ms-radio-indicator {
        border-color: #ff3b30;
    }
    .ms-radio-dot {
        width: 7px;
        height: 7px;
        background: #ff3b30;
        border-radius: 50%;
        opacity: 0;
        transform: scale(0);
        transition: all 0.2s;
    }
    .ms-trip-tab.active .ms-radio-dot,
    .ms-trip-tab:has(input:checked) .ms-radio-dot {
        opacity: 1;
        transform: scale(1);
    }
    .ms-header-title {
        font-size: 20px;
        font-weight: 800;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 10px;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        font-family: var(--font-heading);
        letter-spacing: -0.2px;
    }

    /* Inner White Card */
    .ms-card-inner {
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.18);
        overflow: visible;
        position: relative;
    }
    .ms-form-grid {
        display: grid;
        grid-template-columns: 1.8fr auto 1.8fr 1.3fr 1.3fr 1.5fr auto;
        gap: 0;
        align-items: center;
        padding: 6px 10px;
    }
    .ms-field {
        padding: 10px 14px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        border-right: 1px solid #f1f5f9;
        min-height: 64px;
        box-sizing: border-box;
    }
    .ms-field:last-of-type {
        border-right: none;
    }
    .ms-field-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 700;
        display: flex;
        align-items: center;
        margin-bottom: 2px;
        user-select: none;
    }
    .ms-chevron {
        font-size: 9px;
        color: #94a3b8;
        margin-left: 4px;
    }
    .ms-city-input {
        border: none;
        outline: none;
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        background: transparent;
        width: 100%;
        padding: 0;
        font-family: inherit;
        line-height: 1.2;
    }
    .ms-field-sub {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ms-swap-btn {
        background: #0ea5e9;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        color: #ffffff;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 3px 8px rgba(14, 165, 233, 0.45);
        transition: all 0.25s ease;
        margin: 0 -18px;
        z-index: 5;
    }
    .ms-swap-btn:hover {
        background: #0284c7;
        transform: rotate(180deg) scale(1.05);
    }
    .ms-field-to {
        padding-left: 26px;
    }
    .ms-field-date {
        position: relative;
        cursor: pointer;
    }
    .ms-date-value {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .ms-date-native {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 2;
    }
    .ms-clear-return {
        cursor: pointer;
        transition: color 0.2s;
    }
    .ms-clear-return:hover {
        color: #ef4444 !important;
    }
    .ms-field-pax {
        cursor: pointer;
    }
    .ms-traveller-display {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .ms-action-wrap {
        padding: 6px 8px 6px 12px;
        display: flex;
        align-items: center;
    }
    .ms-search-btn {
        background: #ff3b30;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 14px 26px;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: 0.5px;
        cursor: pointer;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(255, 59, 48, 0.4);
        transition: all 0.2s ease;
        font-family: inherit;
    }
    .ms-search-btn:hover {
        background: #e0281c;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(255, 59, 48, 0.5);
    }
    /* Airport suggestion dropdown inside Modify Search */
    .ms-airport-suggest {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        width: 330px;
        min-width: 280px;
        max-height: 290px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.18);
        z-index: 10000;
        margin-top: 6px;
    }
    .ms-airport-suggest::-webkit-scrollbar {
        width: 5px;
    }
    .ms-airport-suggest::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .ms-suggest-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 14px;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s;
    }
    .ms-suggest-item:hover,
    .ms-suggest-item.active {
        background: #f0f9ff;
    }
    .ms-airport-badge {
        background: #e0f2fe;
        color: #0369a1;
        padding: 3px 8px;
        border-radius: 5px;
        font-weight: 800;
        font-size: 11px;
        letter-spacing: 0.5px;
        border: 1px solid #bae6fd;
        flex-shrink: 0;
    }
    .ms-traveller-popup {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        min-width: 260px;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        padding: 14px;
        z-index: 1000;
        margin-top: 6px;
    }
    .ms-pax-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .ms-pax-row small { display: block; color: #94a3b8; font-size: 10px; }
    .ms-pax-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ms-pax-controls button {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-weight: 700;
        cursor: pointer;
    }
    .ms-pax-controls button:hover {
        background: #0d3470;
        color: #fff;
        border-color: #0d3470;
    }
    .ms-pax-done {
        width: 100%;
        background: #0d3470;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px;
        font-weight: 700;
        margin-top: 10px;
        cursor: pointer;
    }
    .ms-bottom-bar {
        border-top: 1px solid #f1f5f9;
        padding: 10px 18px;
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
        background: #ffffff;
        border-bottom-left-radius: 14px;
        border-bottom-right-radius: 14px;
    }
    .ms-bottom-bar.is-multicity .ms-fare-direct {
        display: none !important;
    }
    .ms-fare-checkbox {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        user-select: none;
    }
    .ms-fare-checkbox input {
        width: 15px;
        height: 15px;
        border-radius: 4px;
        accent-color: #0ea5e9;
        cursor: pointer;
    }

    /* Dual Month Interactive Calendar Popup */
    .ms-calendar-popup {
        display: none;
        position: absolute;
        top: 36px;
        left: 42%;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.22);
        border: 1px solid #cbd5e1;
        padding: 0;
        z-index: 999999;
        width: 590px;
        max-width: 96vw;
        box-sizing: border-box;
        animation: fadeInModal 0.18s ease-out forwards;
        overflow: hidden;
    }
    .ms-calendar-popup.open {
        display: block !important;
    }
    .ms-cal-header-tabs {
        display: flex;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        border-top-left-radius: 14px;
        border-top-right-radius: 14px;
        margin-bottom: 0;
    }
    .ms-cal-tab {
        flex: 1;
        padding: 8px 18px 10px 18px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        border-bottom: 3px solid transparent;
        transition: all 0.15s ease;
        position: relative;
    }
    .ms-cal-tab:first-child {
        border-right: 1px solid #e2e8f0;
        border-top-left-radius: 14px;
    }
    .ms-cal-tab:last-child {
        border-top-right-radius: 14px;
    }
    .ms-cal-tab.active {
        border-bottom-color: #ff3b30;
    }
    .ms-cal-tab-label {
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .ms-cal-tab-date {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .ms-cal-clear-ret {
        font-size: 13px;
        color: #94a3b8;
        cursor: pointer;
        transition: color 0.15s;
    }
    .ms-cal-clear-ret:hover {
        color: #ef4444;
    }
    .ms-cal-months-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        padding: 14px 18px 6px 18px;
        gap: 0;
    }
    .ms-cal-month-box:first-child {
        border-right: 1px solid #f1f5f9;
        padding-right: 16px;
    }
    .ms-cal-month-box:last-child {
        padding-left: 16px;
    }
    .ms-cal-month-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        min-height: 28px;
    }
    .ms-cal-month-title {
        font-size: 13px;
        font-weight: 800;
        color: #ea580c;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: center;
        flex: 1;
    }
    .ms-cal-nav-btn {
        background: transparent;
        border: none;
        color: #475569;
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2px 6px;
        transition: all 0.2s;
    }
    .ms-cal-nav-btn:hover:not(:disabled) {
        color: #0ea5e9;
        transform: scale(1.15);
    }
    .ms-cal-nav-btn:disabled {
        opacity: 0.25;
        cursor: not-allowed;
    }
    .ms-cal-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .ms-cal-table th {
        font-size: 11px;
        font-weight: 700;
        color: #0f172a;
        text-align: center;
        padding-bottom: 6px;
    }
    .ms-cal-table td {
        padding: 1.5px 1px;
        text-align: center;
        height: 38px;
    }
    .ms-cal-day-btn {
        width: 100%;
        height: 100%;
        border: none;
        background: transparent;
        border-radius: 4px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1px 0;
        font-family: inherit;
        transition: background 0.15s, color 0.15s;
        box-sizing: border-box;
    }
    .ms-cal-day-num {
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.1;
    }
    .ms-cal-table tr td:first-child .ms-cal-day-num {
        color: #dc2626;
    }
    .ms-cal-day-fare {
        font-size: 9px;
        font-weight: 600;
        color: #64748b;
        line-height: 1;
        margin-top: 2px;
    }
    .ms-cal-day-fare.lowest {
        color: #16a34a !important;
        font-weight: 800;
    }
    .ms-cal-day-btn:hover:not(:disabled) {
        background: #e0f2fe;
    }
    .ms-cal-day-btn.disabled {
        cursor: default;
    }
    .ms-cal-day-btn.disabled .ms-cal-day-num {
        color: #94a3b8;
    }
    .ms-cal-day-btn.is-today {
        background: #e2e8f0;
        border-radius: 4px;
    }
    .ms-cal-day-btn.selected-dep,
    .ms-cal-day-btn.selected-ret {
        background: #0d3470 !important;
        color: #ffffff !important;
        border-radius: 4px;
    }
    .ms-cal-day-btn.selected-dep .ms-cal-day-num,
    .ms-cal-day-btn.selected-ret .ms-cal-day-num,
    .ms-cal-day-btn.selected-dep .ms-cal-day-fare,
    .ms-cal-day-btn.selected-ret .ms-cal-day-fare {
        color: #ffffff !important;
    }
    .ms-cal-day-btn.in-range {
        background: #dbeafe !important;
        border-radius: 0;
    }
    .ms-cal-day-btn.in-range .ms-cal-day-num {
        color: #1e3a8a;
    }
    .ms-cal-bottom-note {
        text-align: right;
        font-size: 11px;
        color: #ef4444;
        font-weight: 600;
        padding: 4px 18px 8px 18px;
    }

    /* Multi-City Form Grid */
    .ms-multicity-grid {
        display: none;
    }
    .ms-multicity-grid.active {
        display: block !important;
    }
    .ms-multi-row {
        display: grid;
        grid-template-columns: 1.8fr 1.8fr 1.3fr 1.6fr;
        gap: 0;
        align-items: center;
        border-bottom: 1px solid #f1f5f9;
        padding: 4px 10px;
        position: relative;
    }
    .ms-multi-row:last-child {
        border-bottom: none;
    }
    .ms-multi-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        justify-content: flex-end;
        padding: 8px 14px;
        height: 100%;
        box-sizing: border-box;
    }
    .ms-btn-add-city {
        background: #ffffff;
        color: #0099ff;
        border: 1.5px solid #0099ff;
        border-radius: 6px;
        padding: 11px 18px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        transition: all 0.2s;
    }
    .ms-btn-add-city:hover {
        background: #f0f9ff;
        border-color: #0284c7;
        color: #0284c7;
    }
    .ms-remove-leg-btn {
        position: absolute;
        right: -8px;
        top: 50%;
        transform: translateY(-50%);
        background: #fee2e2;
        color: #ef4444;
        border: none;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        font-size: 11px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        z-index: 10;
    }
    .ms-remove-leg-btn:hover {
        background: #ef4444;
        color: #ffffff;
    }

    @media (max-width: 992px) {
        .modify-search-modal {
            padding: 20px 16px;
        }
        .ms-form-grid, .ms-multi-row {
            grid-template-columns: 1fr;
            gap: 8px;
            padding: 10px;
        }
        .ms-field {
            border-right: none;
            border-bottom: 1px solid #f1f5f9;
            padding: 8px 10px;
        }
        .ms-swap-btn {
            margin: 4px auto;
        }
        .ms-field-to {
            padding-left: 10px;
        }
        .ms-search-btn {
            width: 100%;
            justify-content: center;
        }
        .ms-header-title {
            display: none;
        }
        .ms-close-btn {
            top: 10px;
            right: 10px;
        }
        .ms-calendar-popup {
            left: 50% !important;
            transform: translateX(-50%) !important;
            width: 95% !important;
        }
        .ms-cal-months-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Date Carousel Styles */
    .date-carousel-container {
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    }
    .date-arrow-btn {
        background: #f8fafc;
        border: none;
        width: 44px;
        height: 64px;
        color: #0d3470;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
    }
    .date-arrow-btn:hover {
        background: #e2e8f0;
    }
    .date-carousel-items {
        display: flex;
        flex: 1;
        min-width: 0;
        overflow-x: auto;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }
    .date-carousel-items::-webkit-scrollbar { display: none; }
    .date-pill {
        flex: 1;
        min-width: 105px;
        padding: 10px 8px;
        text-align: center;
        border-right: 1px solid #f1f5f9;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        gap: 3px;
        align-items: center;
        justify-content: center;
    }
    .date-pill:hover {
        background: #f8fafc;
    }
    .date-pill.active {
        background: #eff6ff;
        border-bottom: 3px solid #2563eb;
    }
    .date-pill.active strong {
        color: #16a34a !important;
    }
    .date-pill span {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
    }
    .date-pill strong {
        font-size: 13px;
        color: #0f172a;
        font-weight: 700;
    }
    .date-arrow-btn.disabled, .date-arrow-btn:disabled {
        opacity: 0.25 !important;
        cursor: not-allowed !important;
        pointer-events: none;
    }
    .date-pill.disabled-date {
        opacity: 0.35 !important;
        cursor: not-allowed !important;
        background: #f8fafc !important;
    }
    @keyframes pulsePlane {
        0%, 100% { transform: scale(1) rotate(-35deg); }
        50% { transform: scale(1.15) rotate(-35deg); }
    }
    @keyframes dateProgress {
        0% { left: -50%; }
        100% { left: 100%; }
    }
    @keyframes fadeInScale {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }

    /* Date Search Loading Overlay */
    #dateLoadingOverlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
    }
    .dlo-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 32px 36px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
        text-align: center;
        max-width: 420px;
        width: 90%;
        animation: fadeInScale 0.25s ease-out forwards;
    }
    .dlo-plane-wrap {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 16px;
        animation: pulsePlane 1.4s ease-in-out infinite;
    }
    .dlo-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .dlo-route {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 18px;
    }
    .dlo-bar-wrap {
        width: 100%;
        height: 4px;
        background: #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
        position: relative;
    }
    .dlo-bar {
        position: absolute;
        top: 0;
        left: 0;
        width: 45%;
        height: 100%;
        background: linear-gradient(90deg, #2563eb, #38bdf8);
        border-radius: 4px;
        animation: dateProgress 1.2s infinite ease-in-out;
    }

    /* Sort Bar Styles */
    .sorting-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 12px 0 6px 0;
    }
    .sort-tabs {
        display: flex;
        gap: 8px;
    }
    .sort-tab {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }
    .sort-tab:hover {
        border-color: #cbd5e1;
        color: #1e293b;
    }
    .sort-tab.active {
        background: #0d3470;
        color: #fff;
        border-color: #0d3470;
    }
    .sort-tab.active i {
        color: #fff !important;
    }

    /* Sidebar Filters - High Visibility Black Text & Crisp Icons */
    .filters-sidebar {
        background: #ffffff;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        height: fit-content;
    }
    .filters-sidebar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        border-bottom: 1.5px solid #e2e8f0;
        background: #ffffff;
        border-radius: 10px 10px 0 0;
    }
    .desktop-filter-title {
        display: block;
        margin: 0;
    }
    .mobile-filter-drawer-title {
        display: none;
    }
    .filters-header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .mobile-drawer-sort-section {
        display: none !important;
    }
    .mobile-filter-drawer-footer {
        display: none !important;
    }
    .filter-heading {
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #000000 !important;
    }
    .filter-reset-btn {
        background: none;
        border: none;
        color: #dc2626 !important;
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
        padding: 0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: color 0.15s;
    }
    .filter-reset-btn:hover {
        color: #b91c1c !important;
        text-decoration: underline;
    }
    .filter-section {
        padding: 16px 20px;
        border-bottom: 1.5px solid #e2e8f0;
    }
    .filter-section:last-child {
        border-bottom: none;
    }
    .filter-title {
        font-size: 15px !important;
        font-weight: 800 !important;
        margin-bottom: 12px !important;
        color: #000000 !important;
        letter-spacing: -0.2px;
    }
    .filter-subtitle {
        font-size: 12.5px !important;
        font-weight: 700 !important;
        color: #000000 !important;
        margin-bottom: 10px !important;
    }
    .stops-grid, .time-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .stop-box {
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        padding: 10px 8px;
        text-align: center;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 4px;
        background: #ffffff;
        transition: all 0.15s ease;
        user-select: none;
    }
    .stop-box:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }
    .stop-name {
        font-size: 13px !important;
        font-weight: 700 !important;
        color: #000000 !important;
    }
    .stop-price {
        font-size: 12px !important;
        font-weight: 600 !important;
        color: #000000 !important;
    }
    .stop-box.active {
        border-color: #0d3470 !important;
        background: #eff6ff !important;
    }
    .stop-box.active .stop-name {
        color: #0d3470 !important;
        font-weight: 800 !important;
    }
    .stop-box.active .stop-price {
        color: #0d3470 !important;
        font-weight: 700 !important;
    }
    .time-box {
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        padding: 10px 8px;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 12px !important;
        font-weight: 700 !important;
        color: #000000 !important;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
        user-select: none;
    }
    .time-box:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }
    .time-box i {
        font-size: 15px !important;
        color: #000000 !important;
        flex-shrink: 0;
    }
    .time-box.active {
        border-color: #0d3470 !important;
        background: #eff6ff !important;
        color: #0d3470 !important;
        font-weight: 800 !important;
    }
    .time-box.active i {
        color: #0d3470 !important;
    }
    .airline-filter-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 11px;
        cursor: pointer;
        padding: 4px 6px;
        border-radius: 6px;
        transition: background 0.15s;
    }
    .airline-filter-row:hover {
        background: #f8fafc;
    }
    .airline-filter-info {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px !important;
        font-weight: 700 !important;
        color: #000000 !important;
    }
    .airline-filter-info span {
        color: #000000 !important;
        font-weight: 700 !important;
    }
    .airline-filter-logo {
        width: 22px;
        height: 22px;
        object-fit: contain;
        border-radius: 4px;
        flex-shrink: 0;
    }
    .airline-filter-price {
        font-size: 13px !important;
        color: #000000 !important;
        font-weight: 800 !important;
        margin-right: 4px;
    }
    .custom-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        color: #000000 !important;
    }
    .custom-checkbox span {
        color: #000000 !important;
        font-weight: 700 !important;
        font-size: 13.5px !important;
    }
    .price-range-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 8px;
        font-size: 13px !important;
        font-weight: 800 !important;
        color: #000000 !important;
    }
    .price-range-labels span, #priceRangeMax {
        color: #000000 !important;
        font-weight: 800 !important;
        font-size: 13px !important;
    }
    .no-filter-match {
        display: none;
        padding: 40px;
        text-align: center;
        background: #fff;
        border-radius: 10px;
        border: 1px dashed #cbd5e1;
        margin-top: 15px;
    }

    /* Akbar Travels Style Stops Grid */
    .stops-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }
    .stops-grid-3 .stop-box {
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        padding: 10px 4px;
        text-align: center;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 4px;
        background: #ffffff;
        transition: all 0.15s ease;
        user-select: none;
    }
    .stops-grid-3 .stop-box:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }
    .stops-grid-3 .stop-box.active {
        border-color: #0d3470 !important;
        background: #eff6ff !important;
    }
    .stops-grid-3 .stop-box.active .stop-name,
    .stops-grid-3 .stop-box.active .stop-price {
        color: #0d3470 !important;
        font-weight: 800 !important;
    }

    /* Connecting Airports Section */
    .connecting-airports-list {
        display: flex;
        flex-direction: column;
    }
    .btn-more-airports {
        background: none;
        border: none;
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        padding: 4px 0;
        margin-top: 4px;
        text-align: left;
    }
    .btn-more-airports:hover {
        text-decoration: underline;
    }

    /* Fix Flight Card Grid to Prevent Overlapping of Price & Book Now on Desktop */
    @media (min-width: 1121px) {
        .f-card-main {
            display: grid !important;
            grid-template-columns: 140px minmax(210px, 1fr) 60px minmax(115px, auto) 115px !important;
            align-items: center !important;
            gap: 16px !important;
            padding: 18px 20px !important;
        }
        .f-price {
            text-align: right !important;
            white-space: nowrap !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-end !important;
            justify-content: center !important;
            min-width: 110px !important;
        }
        .f-action {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-end !important;
            justify-content: center !important;
            width: 115px !important;
            min-width: 115px !important;
        }
    }

    .f-seats {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }
    .f-seats i {
        font-size: 16px;
        margin-bottom: 3px;
    }

    .f-book-btn {
        background: #ef4444 !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 6px !important;
        padding: 9px 12px !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        cursor: pointer !important;
        width: 100% !important;
        max-width: 115px !important;
        text-align: center !important;
        white-space: nowrap !important;
        box-sizing: border-box !important;
        line-height: 1.2 !important;
        transition: background 0.15s ease !important;
    }
    .f-book-btn:hover {
        background: #dc2626 !important;
    }

    /* Details Toggle Button & Indicators */
    .btn-details-toggle {
        background: none;
        border: none;
        outline: none !important;
        box-shadow: none !important;
        color: #0284c7;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: underline;
        padding: 2px 0;
        transition: color 0.15s ease;
    }
    .btn-details-toggle:hover {
        color: #0369a1;
    }
    .btn-details-toggle:focus {
        outline: none !important;
        box-shadow: none !important;
    }
    .badge-refundable-r {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 12px;
        color: #16a34a;
    }

    @media (min-width: 769px) and (max-width: 1120px) {
        .f-card-main {
            grid-template-columns: 130px minmax(180px, 1fr) 55px minmax(105px, auto) 110px !important;
            gap: 12px !important;
            padding: 16px 16px !important;
        }
        .f-action {
            width: 110px !important;
            min-width: 110px !important;
        }
        .f-book-btn {
            max-width: 110px !important;
            font-size: 13.5px !important;
        }
    }

    /* Akbar Travels Style Flight Details Drawer */
    .f-details-drawer {
        border-top: 1.5px solid #e2e8f0;
        background: #ffffff;
        border-radius: 0 0 8px 8px;
        padding: 0;
        margin-top: 0;
        overflow: hidden;
        animation: drawerSlideDown 0.25s ease-out;
    }
    @keyframes drawerSlideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .f-drawer-nav {
        display: flex;
        background: #f0f9ff;
        border-bottom: 1px solid #e2e8f0;
        padding: 0 15px;
        gap: 10px;
    }
    .f-drawer-tab {
        padding: 12px 18px;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        font-size: 13.5px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .f-drawer-tab:hover {
        color: #0284c7;
    }
    .f-drawer-tab.active {
        color: #0f172a;
        font-weight: 700;
        border-bottom-color: #ef4444;
    }

    .f-drawer-pane {
        padding: 18px 20px;
    }

    /* Tab 1: Flight Information */
    .f-info-box {
        border: 1px solid #e0f2fe;
        border-radius: 8px;
        background: #f8fafc;
        padding: 16px 20px;
    }
    .f-info-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }
    .f-info-route {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }
    .f-info-aircraft-badge {
        background: #f1f5f9;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        color: #334155;
        display: flex;
        gap: 12px;
    }
    .f-info-aircraft-badge strong {
        color: #0f172a;
    }
    .f-info-aircraft-badge .badge-sep {
        color: #cbd5e1;
    }

    .f-leg-card {
        display: grid;
        grid-template-columns: 200px 1.5fr 140px 1.5fr;
        align-items: center;
        gap: 15px;
        padding: 10px 0;
    }
    .f-leg-airline {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .f-leg-airline img {
        width: 38px;
        height: 38px;
        border-radius: 4px;
    }
    .f-leg-airline-name strong {
        display: block;
        font-size: 14px;
        color: #1e293b;
    }
    .f-leg-airline-name span {
        font-size: 12px;
        color: #64748b;
    }
    .f-leg-point {
        display: flex;
        flex-direction: column;
    }
    .f-point-time {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }
    .f-point-date {
        font-size: 12px;
        color: #64748b;
        margin-top: 3px;
        font-weight: 500;
    }
    .f-point-city {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 3px;
    }
    .f-point-airport {
        font-size: 11px;
        color: #64748b;
        line-height: 1.3;
        margin-top: 2px;
    }
    .f-point-terminal {
        font-size: 11.5px;
        font-weight: 600;
        color: #334155;
        margin-top: 3px;
    }

    .f-leg-mid {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .f-leg-duration {
        font-size: 12px;
        color: #475569;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .f-leg-flight-line {
        width: 100%;
        position: relative;
        border-top: 1.5px dotted #0284c7;
        margin: 6px 0;
    }
    .f-leg-flight-line i {
        position: absolute;
        right: -8px;
        top: -8px;
        color: #0284c7;
        font-size: 13px;
    }

    .f-info-bottom-ribbon {
        margin-top: 18px;
        padding-top: 12px;
        border-top: 1px dashed #cbd5e1;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: #2563eb;
        font-weight: 600;
    }
    .f-ribbon-tag {
        background: #0d3470;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 3px;
        letter-spacing: 0.5px;
    }

    /* Tab 2: Fare Summary & Rules */
    .fare-rules-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 20px;
    }
    .fare-rules-subnav {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
    }
    .rule-sub-btn {
        padding: 8px 16px;
        font-size: 12px;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        cursor: pointer;
        text-transform: uppercase;
        transition: all 0.15s ease;
    }
    .rule-sub-btn.active {
        background: #eff6ff;
        color: #0284c7;
        border-color: #0284c7;
    }
    .rule-sector-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .rules-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 15px;
    }
    .rules-table th {
        background: #f0f9ff;
        color: #0369a1;
        font-size: 12.5px;
        font-weight: 700;
        padding: 10px 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }
    .rules-table td {
        padding: 10px 14px;
        font-size: 12.5px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }
    .rules-table tr:last-child td {
        border-bottom: none;
    }
    .rules-disclaimer-list {
        margin: 15px 0 0 0;
        padding-left: 18px;
        color: #64748b;
        font-size: 11.5px;
        line-height: 1.6;
    }
    .rules-disclaimer-list li {
        margin-bottom: 4px;
    }

    /* Right Side Fare Breakdown Box */
    .f-fare-details-box {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        padding: 16px 18px;
        height: fit-content;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .f-fare-details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 12px;
    }
    .f-fare-details-header strong {
        font-size: 14px;
        color: #0f172a;
    }
    .f-fare-details-header span {
        font-size: 12.5px;
        color: #0284c7;
        font-weight: 600;
    }
    .f-fare-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: #334155;
        margin-bottom: 10px;
    }
    .f-fare-row i {
        color: #64748b;
        font-size: 12px;
        margin-right: 4px;
    }
    .f-fare-parent {
        cursor: pointer;
        user-select: none;
        padding: 2px 0;
        transition: color 0.15s ease;
    }
    .f-fare-parent:hover .f-fare-label {
        color: #0f172a;
    }
    .f-fare-parent:hover .f-fare-toggle-icon {
        color: #0284c7;
    }
    .f-fare-toggle-icon {
        color: #475569;
        font-size: 14px;
        margin-right: 6px;
        transition: transform 0.15s ease, color 0.15s ease;
    }
    .f-fare-subitems {
        display: none;
        padding-left: 22px;
        flex-direction: column;
        gap: 5px;
        margin-top: 6px;
    }
    .f-fare-subrow {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: #64748b;
    }
    .f-fare-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 14px;
        background: #f1f5f9;
        border-radius: 6px;
        margin-top: 14px;
    }
    .f-fare-total-row span {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
    }
    .f-fare-total-row .total-amount {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Tab 3: Baggage Information */
    .baggage-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 15px;
    }
    .baggage-table th {
        background: #f0f9ff;
        color: #0369a1;
        font-size: 13px;
        font-weight: 700;
        padding: 11px 16px;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
    }
    .baggage-table th:last-child {
        border-right: none;
    }
    .baggage-table td {
        padding: 12px 16px;
        font-size: 13px;
        color: #1e293b;
        text-align: center;
        border-right: 1px solid #f1f5f9;
    }
    .baggage-table td:last-child {
        border-right: none;
    }
    .baggage-alert-box {
        margin-top: 15px;
        padding: 12px 16px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 6px;
        color: #ef4444;
        font-size: 12px;
        line-height: 1.5;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .baggage-alert-box i {
        font-size: 15px;
        margin-top: 2px;
    }

    /* Round Trip Flight Details Modal (Akbar Travels Style) */
    .rt-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 100000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: rtFadeIn 0.2s ease-out;
    }
    @keyframes rtFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .rt-modal-content {
        background: #ffffff;
        width: 100%;
        max-width: 840px;
        max-height: 90vh;
        border-radius: 12px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: rtSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes rtSlideUp {
        from { transform: translateY(20px) scale(0.98); opacity: 0; }
        to { transform: translateY(0) scale(1); opacity: 1; }
    }
    .rt-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }
    .rt-modal-title {
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .rt-modal-close {
        background: none;
        border: none;
        font-size: 20px;
        color: #64748b;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
        transition: all 0.15s;
        line-height: 1;
    }
    .rt-modal-close:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .rt-modal-tabs {
        display: flex;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0 20px;
        gap: 8px;
    }
    .rt-modal-tab {
        padding: 12px 18px;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        font-size: 13.5px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s;
        text-transform: none;
    }
    .rt-modal-tab:hover {
        color: #0284c7;
    }
    .rt-modal-tab.active {
        color: #0284c7;
        font-weight: 700;
        border-bottom-color: #0284c7;
        background: #f0f9ff;
    }
    .rt-modal-body {
        padding: 20px 24px;
        overflow-y: auto;
        max-height: calc(90vh - 125px);
    }

    /* ========================================================= */
    /* AKBAR TRAVELS STYLE FARE OPTIONS (Round Trip Flow)        */
    /* ========================================================= */
    #fareOptionsSection {
        animation: foFadeIn 0.25s ease-out;
    }
    @keyframes foFadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fo-top-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
        padding: 16px 24px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        margin-bottom: 20px;
    }
    .fo-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0284c7;
        background: #f0f9ff;
        border: 1.5px solid #0284c7;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .fo-back-btn:hover {
        background: #0284c7;
        color: #ffffff;
        transform: translateX(-2px);
    }
    .fo-sector-tabs-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    .fo-sector-tab {
        cursor: pointer;
        background: #ffffff;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        position: relative;
        transition: all 0.2s ease;
    }
    .fo-sector-tab:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    }
    .fo-sector-tab.active {
        border-color: #2563eb;
        background: #f8faff;
        box-shadow: 0 4px 18px rgba(37, 99, 235, 0.12);
    }
    .fo-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 20px;
        margin-top: 14px;
    }
    .fo-card {
        background: #ffffff;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        position: relative;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .fo-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }
    .fo-card.selected {
        border-color: #ea580c;
        background: #fffdfb;
        box-shadow: 0 6px 24px rgba(234, 88, 12, 0.14);
    }
    .fo-badge {
        position: absolute;
        top: -12px;
        right: 18px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    }
    .fo-tier-title {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
    }
    .fo-price-box {
        margin-bottom: 16px;
        padding-bottom: 14px;
        border-bottom: 1px dashed #cbd5e1;
    }
    .fo-price-amount {
        font-size: 24px;
        font-weight: 900;
        color: #0d3470;
    }
    .fo-price-sub {
        font-size: 11.5px;
        color: #64748b;
        margin-left: 4px;
    }
    .fo-perks-list {
        list-style: none;
        padding: 0;
        margin: 0 0 22px 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
        font-size: 13px;
        flex: 1;
    }
    .fo-perk-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #334155;
    }
    .fo-perk-icon {
        width: 18px;
        text-align: center;
        margin-top: 2px;
        flex-shrink: 0;
    }
    .fo-perk-item strong {
        color: #0f172a;
    }
    .fo-select-btn {
        width: 100%;
        padding: 12px;
        font-size: 14.5px;
        font-weight: 800;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s ease;
        border: 1.5px solid #ea580c;
        background: #ffffff;
        color: #ea580c;
    }
    .fo-select-btn:hover {
        background: #fff7ed;
    }
    .fo-select-btn.selected {
        background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(234, 88, 12, 0.3);
    }
    .btn-rt-view-fare {
        background: #ffffff;
        border: 1.5px solid #ea580c;
        color: #ea580c;
        padding: 11px 20px;
        font-size: 14px;
        font-weight: 800;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 6px rgba(234, 88, 12, 0.08);
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-rt-view-fare:hover {
        background: #fff7ed;
        border-color: #c2410c;
        color: #c2410c;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(234, 88, 12, 0.15);
    }
    .btn-rt-continue {
        background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
        padding: 11px 24px;
        font-size: 14.5px;
        font-weight: 800;
        border-radius: 8px;
        border: none;
        color: #ffffff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(234, 88, 12, 0.35);
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-rt-continue:hover {
        background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(234, 88, 12, 0.45);
    }
    .btn-rt-back {
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        color: #334155;
        padding: 11px 18px;
        font-size: 13.5px;
        font-weight: 700;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-rt-back:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #0f172a;
    }

    /* ========================================================
       ROUND TRIP & FLIGHT RESULTS MOBILE RESPONSIVE STYLES
       ======================================================== */
    .rt-layout-grid {
        grid-template-columns: 240px 1fr;
    }
    .rt-dual-col-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }
    .mobile-rt-sector-tabs {
        display: none;
    }
    .mobile-filter-bar-wrap {
        display: none;
    }
    .mobile-filter-backdrop {
        display: none;
    }
    .mobile-filter-close-btn {
        display: none;
    }
    .rt-sticky-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #ffffff;
        border-top: 2px solid #2563eb;
        box-shadow: 0 -8px 30px rgba(0,0,0,0.12);
        z-index: 9999;
        padding: 12px 0;
    }
    .rt-bar-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    .rt-bar-flights-wrap {
        display: flex;
        gap: 20px;
        align-items: center;
    }
    .rt-bar-flight-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .rt-bar-badge-depart {
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 8px;
        border-radius: 4px;
        flex-shrink: 0;
    }
    .rt-bar-badge-return {
        background: #f0fdf4;
        color: #16a34a;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 8px;
        border-radius: 4px;
        flex-shrink: 0;
    }
    .rt-bar-airline-line {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .rt-bar-airline-line strong {
        font-size: 14px;
        color: #0f172a;
    }
    .rt-bar-time-line {
        font-size: 12px;
        color: #64748b;
    }
    .rt-bar-divider {
        height: 35px;
        width: 1px;
        background: #e2e8f0;
    }
    .rt-bar-action-wrap {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .rt-bar-price-box {
        text-align: right;
    }
    .rt-bar-price-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        display: block;
    }
    .rt-bar-price-val {
        font-size: 22px;
        color: #0d3470;
        display: block;
        line-height: 1.1;
    }
    .rt-bar-details-link {
        font-size: 11.5px;
        color: #0284c7;
        font-weight: 700;
        text-decoration: underline;
        margin-top: 2px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .rt-bar-buttons-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    @media (max-width: 1024px) {
        .layout-grid, .rt-layout-grid {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }
        .mobile-filter-bar-wrap {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 14px;
        }
        .btn-mobile-filter-trigger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1.5px solid #0d3470;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0d3470;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(13, 52, 112, 0.08);
            transition: all 0.2s ease;
        }
        .btn-mobile-filter-trigger:hover,
        .btn-mobile-filter-trigger:active {
            background: #f0f9ff;
            border-color: #0d3470;
        }
        /* Mobile Filter Drawer Backdrop (Matching Voyogo Mobile Nav Backdrop) */
        .mobile-filter-backdrop {
            display: block !important;
            position: fixed !important;
            inset: 0 !important;
            background: rgba(6, 22, 51, 0.65) !important;
            backdrop-filter: blur(4px) !important;
            -webkit-backdrop-filter: blur(4px) !important;
            z-index: 100002 !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: opacity 0.3s ease, visibility 0.3s ease !important;
        }
        .mobile-filter-backdrop.mobile-open {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }

        /* Filters Sidebar - Slides in from the RIGHT like Nav Menu */
        .filters-sidebar {
            display: flex !important;
            flex-direction: column !important;
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            left: auto !important;
            bottom: 0 !important;
            width: 330px !important;
            max-width: 88vw !important;
            height: 100vh !important;
            height: 100dvh !important;
            background: #ffffff !important;
            z-index: 100005 !important;
            transform: translateX(105%) !important;
            transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.32s !important;
            box-shadow: -8px 0 35px rgba(0, 0, 0, 0.35) !important;
            border-radius: 0 !important;
            border: none !important;
            overflow: hidden !important;
            padding: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
        .filters-sidebar.mobile-open {
            transform: translateX(0) !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }

        /* Drawer Header - Matching Voyogo Nav Menu Header Aesthetic */
        .filters-sidebar-header {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 16px 18px !important;
            background: #061633 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
            border-radius: 0 !important;
            flex-shrink: 0 !important;
        }
        .desktop-filter-title {
            display: none !important;
        }
        .mobile-filter-drawer-title {
            display: inline-flex !important;
            align-items: center !important;
            gap: 9px !important;
            color: #ffffff !important;
            font-size: 16.5px !important;
            font-weight: 800 !important;
            letter-spacing: -0.2px !important;
        }
        .mobile-filter-drawer-title i {
            color: #78B722 !important;
            font-size: 16px !important;
        }
        .filters-header-actions {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
        }

        /* Reset Button in Mobile Drawer Header */
        .filter-reset-btn {
            background: rgba(255, 255, 255, 0.12) !important;
            border: 1px solid rgba(255, 255, 255, 0.24) !important;
            color: #ffffff !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            padding: 6px 12px !important;
            border-radius: 20px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
            text-decoration: none !important;
        }
        .filter-reset-btn:hover,
        .filter-reset-btn:active {
            background: rgba(239, 68, 68, 0.3) !important;
            border-color: rgba(239, 68, 68, 0.6) !important;
            color: #fecaca !important;
        }
        .filter-reset-btn i {
            font-size: 11px !important;
            color: inherit !important;
        }

        /* Close Button - Matching Nav Menu Close Drawer Button */
        .mobile-filter-close-btn {
            width: 34px !important;
            height: 34px !important;
            border-radius: 50% !important;
            background: rgba(255, 255, 255, 0.12) !important;
            border: none !important;
            color: #ffffff !important;
            font-size: 16px !important;
            cursor: pointer !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: background 0.2s, transform 0.2s !important;
            padding: 0 !important;
        }
        .mobile-filter-close-btn:hover,
        .mobile-filter-close-btn:active {
            background: rgba(255, 255, 255, 0.25) !important;
            transform: rotate(90deg) !important;
        }

        /* Scrollable Drawer Body */
        .filters-sidebar-content {
            flex: 1 !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch !important;
            padding-bottom: 16px !important;
        }

        /* Mobile Sort Section inside Drawer */
        .mobile-drawer-sort-section {
            display: block !important;
            background: #f8fafc !important;
            border-bottom: 1.5px solid #e2e8f0 !important;
            padding: 14px 18px !important;
        }
        .drawer-sort-grid {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 8px !important;
            margin-top: 10px !important;
        }
        .drawer-sort-tab {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 5px !important;
            padding: 9px 6px !important;
            background: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 8px !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            color: #334155 !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
        }
        .drawer-sort-tab i {
            font-size: 14px !important;
        }
        .drawer-sort-tab.active {
            background: #0d3470 !important;
            border-color: #0d3470 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(13, 52, 112, 0.2) !important;
        }
        .drawer-sort-tab.active i {
            color: #ffffff !important;
        }

        /* Sticky Footer Action Bar in Mobile Drawer */
        .mobile-filter-drawer-footer {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 12px 18px !important;
            background: #ffffff !important;
            border-top: 1px solid #e2e8f0 !important;
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.06) !important;
            flex-shrink: 0 !important;
            z-index: 10 !important;
        }
        .drawer-footer-reset-btn {
            flex: 1 !important;
            padding: 10px 14px !important;
            background: #f1f5f9 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #475569 !important;
            cursor: pointer !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            transition: all 0.2s ease !important;
        }
        .drawer-footer-reset-btn:hover {
            background: #e2e8f0 !important;
            color: #0f172a !important;
        }
        .drawer-footer-apply-btn {
            flex: 2 !important;
            padding: 10px 16px !important;
            background: #0d3470 !important;
            border: none !important;
            border-radius: 8px !important;
            font-size: 13.5px !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            cursor: pointer !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            box-shadow: 0 3px 8px rgba(13, 52, 112, 0.25) !important;
            transition: all 0.2s ease !important;
        }
        .drawer-footer-apply-btn:hover,
        .drawer-footer-apply-btn:active {
            background: #09204b !important;
            transform: translateY(-1px) !important;
        }
    }

    @media (max-width: 768px) {
        /* Prevent Page Horizontal Overflow */
        body, html {
            overflow-x: hidden !important;
            max-width: 100vw !important;
        }
        .container, .layout-grid, .rt-layout-grid, .results-area {
            max-width: 100% !important;
            box-sizing: border-box !important;
            overflow-x: hidden !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
        }

        /* Top Search Summary Header on Mobile (2-Column Grid with Full-Width Button) */
        .search-header-box {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 10px 14px !important;
            padding: 12px 14px !important;
            border-radius: 10px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
        }
        .sh-block {
            padding: 0 !important;
            border: none !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            width: 100% !important;
            box-sizing: border-box !important;
            min-width: 0 !important;
        }
        .sh-block .sh-label {
            font-size: 10px !important;
            color: #64748b !important;
            text-transform: uppercase !important;
            font-weight: 700 !important;
            margin-bottom: 2px !important;
            display: block !important;
        }
        .sh-block .sh-title {
            font-size: 14.5px !important;
            color: #0f172a !important;
            font-weight: 800 !important;
            line-height: 1.2 !important;
            margin-bottom: 2px !important;
            display: block !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            max-width: 100% !important;
        }
        .sh-block .sh-sub {
            font-size: 10.5px !important;
            color: #94a3b8 !important;
            font-weight: 500 !important;
            display: block !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            max-width: 100% !important;
        }
        .sh-divider {
            display: none !important;
        }
        .sh-action {
            grid-column: 1 / -1 !important;
            width: 100% !important;
            padding: 6px 0 0 0 !important;
        }
        .btn-modify {
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            padding: 10px 16px !important;
            border-radius: 6px !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            background: #ef4444 !important;
            color: #ffffff !important;
        }

        /* 7-Day Date Carousel on Mobile */
        .date-carousel-container {
            display: flex !important;
            align-items: center !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            border-radius: 8px !important;
            margin-bottom: 10px !important;
        }
        .date-carousel-items {
            min-width: 0 !important;
            flex: 1 1 0 !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            scrollbar-width: none !important;
        }
        .date-carousel-items::-webkit-scrollbar {
            display: none !important;
        }
        .date-pill {
            min-width: 82px !important;
            flex: 0 0 82px !important;
            padding: 7px 4px !important;
        }
        .date-arrow-btn {
            width: 30px !important;
            height: 54px !important;
            flex-shrink: 0 !important;
            font-size: 12px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        /* Sorting Tabs Bar on Mobile */
        .sorting-bar {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
        }
        .sort-tabs {
            width: 100% !important;
            display: flex !important;
            gap: 6px !important;
        }
        .sort-tab {
            flex: 1 !important;
            padding: 8px 6px !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            text-align: center !important;
            border-radius: 6px !important;
        }
        .sort-right {
            width: 100% !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
        }

        /* ========================================================
           SINGLE TRIP FLIGHT CARDS (Exact Match with Screenshot 2)
           ======================================================== */
        .flights-list {
            gap: 12px !important;
        }
        .f-card {
            border-radius: 10px !important;
            overflow: hidden !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
            background: #ffffff !important;
            margin-bottom: 6px !important;
        }
        .f-card-main {
            display: grid !important;
            grid-template-columns: 1fr auto !important;
            grid-template-areas:
                "airline seats"
                "time time"
                "price action" !important;
            gap: 10px !important;
            padding: 12px 14px !important;
            align-items: center !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        /* Area 1: Airline logo + name + flight number (Top-Left) */
        .f-airline {
            grid-area: airline !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            justify-content: flex-start !important;
            width: auto !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            min-width: 0 !important;
        }
        .f-logo {
            flex-shrink: 0 !important;
        }
        .f-logo img {
            width: 32px !important;
            height: 32px !important;
            object-fit: contain !important;
            border-radius: 4px !important;
        }
        .f-name {
            display: flex !important;
            flex-direction: column !important;
            min-width: 0 !important;
        }
        .f-name strong {
            font-size: 14px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .f-name span {
            font-size: 11px !important;
            color: #64748b !important;
            font-weight: 500 !important;
            line-height: 1.2 !important;
        }

        /* Area 2: Seats Left Pill (Top-Right) */
        .f-seats {
            grid-area: seats !important;
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 4px !important;
            background: #fef2f2 !important;
            color: #ef4444 !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            padding: 3px 8px !important;
            border-radius: 4px !important;
            border: 1px solid #fee2e2 !important;
            white-space: nowrap !important;
            justify-self: end !important;
        }
        .f-seats i {
            font-size: 11px !important;
            margin: 0 !important;
            color: #ef4444 !important;
        }

        /* Area 3: Flight Schedule Box (Middle Full-Width) */
        .f-time-block {
            grid-area: time !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            width: 100% !important;
            background: #f8fafc !important;
            border-radius: 8px !important;
            padding: 10px 12px !important;
            border: 1px solid #edf2f7 !important;
            box-sizing: border-box !important;
            gap: 8px !important;
            margin: 0 !important;
        }
        .f-time-left, .f-time-right {
            display: flex !important;
            flex-direction: column !important;
            min-width: 65px !important;
        }
        .f-time-left {
            text-align: left !important;
        }
        .f-time-right {
            text-align: right !important;
        }
        .f-time {
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            line-height: 1.2 !important;
        }
        .f-city {
            font-size: 11px !important;
            color: #64748b !important;
            margin-top: 2px !important;
            font-weight: 500 !important;
        }
        .f-duration {
            flex: 1 !important;
            max-width: 120px !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            padding: 0 4px !important;
        }
        .f-duration > span:first-child {
            font-size: 10.5px !important;
            color: #64748b !important;
            margin-bottom: 2px !important;
            font-weight: 600 !important;
        }
        .f-line {
            width: 100% !important;
            border-top: 1.5px dashed #cbd5e1 !important;
            position: relative !important;
            margin: 3px 0 !important;
        }
        .f-line i {
            position: absolute !important;
            right: -6px !important;
            top: -6px !important;
            font-size: 10px !important;
            color: #94a3b8 !important;
        }
        .f-duration > span:last-child {
            font-size: 10.5px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
        }

        /* Area 4: Price Block (Bottom-Left) */
        .f-price {
            grid-area: price !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            text-align: left !important;
            min-width: 0 !important;
            width: auto !important;
        }
        .f-price div:first-child {
            font-size: 11px !important;
            color: #ef4444 !important;
            text-decoration: line-through !important;
            font-weight: 600 !important;
            line-height: 1.2 !important;
        }
        .f-price strong {
            font-size: 21px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            line-height: 1.2 !important;
            display: block !important;
        }
        .f-price div:last-child {
            font-size: 10.5px !important;
            color: #16a34a !important;
            font-weight: 700 !important;
            margin-top: 2px !important;
            white-space: nowrap !important;
        }

        /* Area 5: Action Button & Details (Bottom-Right) */
        .f-action {
            grid-area: action !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-end !important;
            width: auto !important;
            min-width: 120px !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .f-action form {
            width: 100% !important;
            display: flex !important;
            justify-content: flex-end !important;
        }
        .f-book-btn {
            width: auto !important;
            min-width: 115px !important;
            max-width: 130px !important;
            padding: 9px 18px !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            border-radius: 6px !important;
            background: #ef4444 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.25) !important;
            cursor: pointer !important;
        }
        .f-action > div:last-child {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 8px !important;
            margin-top: 4px !important;
            width: 100% !important;
        }
        .btn-details-toggle {
            font-size: 11.5px !important;
            color: #0284c7 !important;
            font-weight: 700 !important;
            text-decoration: underline !important;
        }
        .badge-refundable-r {
            font-size: 11px !important;
            font-weight: 800 !important;
        }

        /* Notice & Footer Strips on Mobile */
        .f-card > div[style*="Meal, Seat are chargeable"] {
            padding: 6px 14px 8px 14px !important;
            font-size: 11px !important;
        }
        .f-card-footer {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 5px !important;
            padding: 8px 14px !important;
            font-size: 11px !important;
            border-top: 1px solid #f1f5f9 !important;
            background: #ffffff !important;
        }
        .f-card-footer div:last-child {
            font-size: 11px !important;
            color: #2563eb !important;
            font-weight: 600 !important;
        }

        /* Collapsible Details Drawer on Mobile */
        .f-drawer-nav {
            padding: 0 10px !important;
            overflow-x: auto !important;
            white-space: nowrap !important;
            -webkit-overflow-scrolling: touch !important;
            scrollbar-width: none !important;
        }
        .f-drawer-nav::-webkit-scrollbar {
            display: none !important;
        }
        .f-drawer-tab {
            padding: 10px 12px !important;
            font-size: 12px !important;
            flex-shrink: 0 !important;
        }
        .f-drawer-pane {
            padding: 12px !important;
        }
        .f-info-box {
            padding: 12px 14px !important;
        }
        .f-info-header {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
        }
        .f-info-aircraft-badge {
            width: 100% !important;
            box-sizing: border-box !important;
            justify-content: space-between !important;
            padding: 6px 10px !important;
            font-size: 11px !important;
        }
        .f-leg-card {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            padding: 8px 0 !important;
        }
        .f-leg-airline {
            width: 100% !important;
            padding-bottom: 6px !important;
            border-bottom: 1px dashed #e2e8f0 !important;
        }
        .f-leg-point {
            width: 100% !important;
        }
        .f-leg-mid {
            width: 100% !important;
            margin: 4px 0 !important;
        }
        .fare-rules-layout {
            grid-template-columns: 1fr !important;
            gap: 15px !important;
        }
        .f-fare-details-box {
            width: 100% !important;
            box-sizing: border-box !important;
        }

        /* Fare Family Options on Mobile */
        .fo-sector-tabs-container {
            grid-template-columns: 1fr !important;
            gap: 10px !important;
        }
        .fo-cards-grid {
            grid-template-columns: 1fr !important;
        }

        /* ========================================================
           ROUND-TRIP MOBILE OPTIMIZATIONS
           ======================================================== */
        .mobile-rt-sector-tabs {
            display: flex !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
            background: #e2e8f0 !important;
            padding: 4px !important;
            border-radius: 10px !important;
        }
        .mobile-rt-tab {
            flex: 1 !important;
            background: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            padding: 8px 10px !important;
            border-radius: 8px !important;
            text-align: left !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 2px !important;
        }
        .mobile-rt-tab.active {
            background: #0d3470 !important;
            border-color: #0d3470 !important;
            box-shadow: 0 3px 8px rgba(13, 52, 112, 0.25) !important;
        }
        .mobile-rt-tab.active .m-rt-label {
            color: #93c5fd !important;
        }
        .mobile-rt-tab.active .m-rt-route {
            color: #ffffff !important;
        }
        .mobile-rt-tab.active .m-rt-date {
            color: #e0f2fe !important;
        }
        .m-rt-label {
            font-size: 9.5px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            color: #64748b !important;
            display: flex !important;
            align-items: center !important;
            gap: 4px !important;
        }
        .m-rt-route {
            font-size: 13.5px !important;
            font-weight: 800 !important;
            color: #1e293b !important;
        }
        .m-rt-date {
            font-size: 11px !important;
            color: #64748b !important;
        }
        .rt-dual-col-grid {
            display: flex !important;
            flex-direction: column !important;
            gap: 0 !important;
            margin-bottom: 110px !important;
        }
        #onwardSectorCol, #returnSectorCol {
            display: none !important;
            width: 100% !important;
        }
        #onwardSectorCol.active-m-sector,
        #returnSectorCol.active-m-sector {
            display: block !important;
        }
        .rt-card {
            padding: 10px 12px !important;
            border-radius: 8px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            margin-bottom: 8px !important;
        }
        .rt-card > div:first-child > div:first-child {
            min-width: 0 !important;
            flex: 1 1 auto !important;
        }
        .rt-card > div:first-child > div:first-child > div {
            min-width: 0 !important;
            overflow: hidden !important;
        }
        .rt-card > div:first-child > div:first-child strong {
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            max-width: 120px !important;
        }
        .rt-card > div:last-child {
            flex-wrap: wrap !important;
            gap: 4px 8px !important;
        }

        /* Akbar Travels Style Flight Details Modal on Mobile */
        .rt-modal-overlay {
            padding: 8px !important;
        }
        .rt-modal-content {
            max-height: 94vh !important;
            border-radius: 10px !important;
            width: 100% !important;
        }
        .rt-modal-header {
            padding: 12px 16px !important;
        }
        .rt-modal-tabs {
            padding: 0 8px !important;
            overflow-x: auto !important;
            white-space: nowrap !important;
            -webkit-overflow-scrolling: touch !important;
            scrollbar-width: none !important;
        }
        .rt-modal-tabs::-webkit-scrollbar {
            display: none !important;
        }
        .rt-modal-tab {
            padding: 10px 12px !important;
            font-size: 12px !important;
            flex-shrink: 0 !important;
        }
        .rt-modal-body {
            padding: 12px 14px !important;
            max-height: calc(94vh - 110px) !important;
        }

        /* Sticky Bottom Bar on Mobile */
        .rt-sticky-bar {
            padding: 8px 0 !important;
            box-shadow: 0 -8px 25px rgba(0,0,0,0.18) !important;
        }
        .rt-bar-inner {
            flex-direction: column !important;
            gap: 6px !important;
            padding: 0 10px !important;
        }
        .rt-bar-flights-wrap {
            width: 100% !important;
            display: flex !important;
            justify-content: space-between !important;
            gap: 6px !important;
            padding-bottom: 4px !important;
            border-bottom: 1px solid #f1f5f9 !important;
        }
        .rt-bar-flight-item {
            flex: 1 1 0 !important;
            min-width: 0 !important;
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
        }
        .rt-bar-badge-depart, .rt-bar-badge-return {
            font-size: 8.5px !important;
            padding: 2px 5px !important;
            font-weight: 800 !important;
            border-radius: 3px !important;
            flex-shrink: 0 !important;
        }
        .rt-bar-flight-details {
            min-width: 0 !important;
            flex: 1 !important;
            overflow: hidden !important;
        }
        .rt-bar-airline-line strong {
            font-size: 11.5px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            display: block !important;
        }
        .rt-bar-time-line {
            font-size: 9.5px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            display: block !important;
        }
        .rt-bar-divider {
            height: 22px !important;
            width: 1px !important;
            background: #e2e8f0 !important;
            margin: 0 2px !important;
            flex-shrink: 0 !important;
        }
        .rt-bar-action-wrap {
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 6px !important;
        }
        .rt-bar-price-box {
            text-align: left !important;
            flex-shrink: 0 !important;
        }
        .rt-bar-price-label {
            font-size: 9px !important;
            line-height: 1 !important;
        }
        .rt-bar-price-val {
            font-size: 16px !important;
            line-height: 1.1 !important;
            font-weight: 800 !important;
            color: #0d3470 !important;
        }
        .rt-bar-details-link {
            font-size: 9.5px !important;
            display: inline-block !important;
        }
        .rt-bar-buttons-wrap {
            display: flex !important;
            align-items: center !important;
            gap: 5px !important;
            flex-shrink: 0 !important;
        }
        .btn-rt-view-fare {
            padding: 7px 9px !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            border-radius: 5px !important;
        }
        .btn-rt-continue {
            padding: 7px 11px !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            border-radius: 5px !important;
        }
        .btn-rt-back {
            padding: 7px 9px !important;
            font-size: 11px !important;
            border-radius: 5px !important;
        }
        @media (max-width: 380px) {
            .rt-bar-buttons-wrap {
                gap: 4px !important;
            }
            .btn-rt-view-fare {
                padding: 6px 7px !important;
                font-size: 10px !important;
            }
            .btn-rt-continue {
                padding: 6px 9px !important;
                font-size: 10.5px !important;
            }
            .rt-bar-price-val {
                font-size: 14.5px !important;
            }
        }
    }

    /* Paired International Round-Trip Cards (Akbar RS Parity) */
    .intl-top-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; }
    .intl-mode-toggle { display: inline-flex; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; padding: 3px; gap: 4px; }
    .intl-mode-btn { border: none; background: transparent; color: #475569; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 6px; cursor: pointer; transition: all 0.15s; }
    .intl-mode-btn.active { background: #0d3470; color: #ffffff; box-shadow: 0 2px 6px rgba(13, 52, 112, 0.25); }
    .intl-rt-list { display: flex; flex-direction: column; gap: 16px; }
    .intl-rt-card { background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04); transition: border-color 0.15s, box-shadow 0.15s; position: relative; }
    .intl-rt-card:hover { border-color: #93c5fd; box-shadow: 0 6px 20px rgba(13, 52, 112, 0.08); }
    .intl-best-badge { display: inline-block; background: #fef3c7; color: #b45309; font-size: 10.5px; font-weight: 800; padding: 3px 10px; border-radius: 0 0 8px 0; text-transform: uppercase; letter-spacing: 0.4px; }
    .intl-rs-badge { display: inline-block; background: #dcfce7; color: #166534; font-size: 10.5px; font-weight: 800; padding: 3px 10px; border-radius: 0 0 8px 0; }
    .intl-rt-header { display: flex; justify-content: space-between; align-items: center; padding: 14px 18px 10px; gap: 14px; flex-wrap: wrap; }
    .intl-rt-carriers { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
    .intl-carrier-chip { display: flex; align-items: center; gap: 8px; }
    .intl-carrier-chip img { width: 28px; height: 28px; object-fit: contain; border-radius: 4px; }
    .intl-carrier-meta strong { display: block; font-size: 13.5px; color: #0f172a; line-height: 1.2; }
    .intl-carrier-meta span { font-size: 11px; color: #64748b; font-weight: 600; }
    .intl-rt-price-cta { display: flex; align-items: center; gap: 14px; margin-left: auto; }
    .intl-rt-price-box { text-align: right; }
    .intl-rt-price-val { font-size: 22px; font-weight: 900; color: #0f172a; line-height: 1.1; }
    .intl-rt-price-sub { font-size: 11px; font-weight: 700; display: flex; align-items: center; justify-content: flex-end; gap: 6px; margin-top: 2px; }
    .intl-btn-book { background: #dc2626; color: #ffffff; border: none; border-radius: 8px; padding: 10px 20px; font-size: 13.5px; font-weight: 800; cursor: pointer; transition: background 0.15s; white-space: nowrap; }
    .intl-btn-book:hover { background: #b91c1c; }
    .intl-rt-legs-grid { display: grid; grid-template-columns: 1fr 1fr; border-top: 1px solid #f1f5f9; }
    .intl-rt-leg-col { padding: 10px 16px 12px; }
    .intl-rt-leg-col:first-child { border-right: 1px solid #e2e8f0; }
    .intl-leg-col-hdr { font-size: 11.5px; font-weight: 700; color: #475569; background: #eff6ff; padding: 6px 10px; border-radius: 6px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center; }
    .intl-leg-opt { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border: 1.5px solid transparent; border-radius: 8px; cursor: pointer; transition: all 0.15s; margin-bottom: 6px; }
    .intl-leg-opt:hover { background: #f8fafc; }
    .intl-leg-opt.active { background: #eff6ff; border-color: #93c5fd; }
    .intl-leg-opt input[type="radio"] { accent-color: #dc2626; width: 15px; height: 15px; cursor: pointer; flex-shrink: 0; }
    .intl-leg-times { display: flex; align-items: center; justify-content: space-between; flex: 1; gap: 8px; font-size: 13px; }
    .intl-leg-pt strong { display: block; font-size: 15px; color: #0f172a; line-height: 1.15; }
    .intl-leg-pt span { font-size: 11px; color: #64748b; }
    .intl-leg-mid { text-align: center; font-size: 11px; color: #64748b; min-width: 90px; }
    .intl-leg-mid .intl-dur { font-weight: 700; color: #334155; display: block; }
    .intl-leg-mid .intl-stops { font-size: 10.5px; color: #d97706; font-weight: 700; }
    .intl-leg-mid .intl-stops.nonstop { color: #16a34a; }
    .intl-more-legs-btn { background: none; border: none; color: #0284c7; font-size: 12px; font-weight: 700; cursor: pointer; padding: 2px 4px; margin-top: 2px; }
    .intl-rt-footer { display: flex; justify-content: space-between; align-items: center; padding: 8px 18px; background: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 12px; gap: 10px; flex-wrap: wrap; }
    .intl-rt-notice { color: #334155; display: flex; align-items: center; gap: 6px; }
    .intl-details-link { color: #0284c7; font-weight: 700; text-decoration: none; cursor: pointer; }
    .intl-details-drawer { display: none; padding: 12px 18px; background: #f8fafc; border-top: 1px dashed #cbd5e1; font-size: 12.5px; color: #334155; }
    @media (max-width: 768px) {
        .intl-rt-legs-grid { grid-template-columns: 1fr; }
        .intl-rt-leg-col:first-child { border-right: none; border-bottom: 1px solid #e2e8f0; }
        .intl-rt-header { padding: 12px 14px; }
        .intl-rt-price-cta { width: 100%; justify-content: space-between; margin-left: 0; }
    }
    </style>
    
    <!-- Top Search Header Box -->
    <div class="search-header-container">
        <div class="container">
            <div class="search-header-box">
                <?php if (!empty($is_multicity) && !empty($search_query['multi_legs'])): ?>
                <div class="sh-block" style="flex: 2.2;">
                    <span class="sh-label"><i class="fa-solid fa-route" style="color: #ef4444; margin-right: 4px;"></i> Multi-City Itinerary (<?php echo count($search_query['multi_legs']); ?> Sectors)</span>
                    <strong class="sh-title" style="font-size: 15px; color: #0d3470;">
                        <?php 
                        $legRoutes = array();
                        foreach ($search_query['multi_legs'] as $l) {
                            $fromCode = !empty($l['from']) ? $l['from'] : (!empty($l['From']) ? $l['From'] : (!empty($l['from_raw']) ? $l['from_raw'] : 'DEL'));
                            $toCode = !empty($l['to']) ? $l['to'] : (!empty($l['To']) ? $l['To'] : (!empty($l['to_raw']) ? $l['to_raw'] : 'BOM'));
                            $legRoutes[] = htmlspecialchars($fromCode) . ' &rarr; ' . htmlspecialchars($toCode);
                        }
                        echo implode(' &bull; ', $legRoutes);
                        ?>
                    </strong>
                    <span class="sh-sub">
                        <?php 
                        $legDates = array();
                        foreach ($search_query['multi_legs'] as $l) {
                            $dStr = !empty($l['date']) ? $l['date'] : (!empty($l['OnwardDate']) ? $l['OnwardDate'] : '');
                            if (!empty($dStr)) {
                                $legDates[] = date('d M', strtotime($dStr));
                            }
                        }
                        echo implode(', ', $legDates);
                        ?>
                    </span>
                </div>
                <?php else: ?>
                <div class="sh-block">
                    <span class="sh-label">From</span>
                    <strong class="sh-title"><?php echo htmlspecialchars($search_query['from']); ?></strong>
                    <span class="sh-sub"><?php echo htmlspecialchars($search_query['from_code']); ?>, Airport</span>
                </div>
                <div class="sh-divider"></div>
                <div class="sh-block">
                    <span class="sh-label">To</span>
                    <strong class="sh-title"><?php echo htmlspecialchars($search_query['to']); ?></strong>
                    <span class="sh-sub"><?php echo htmlspecialchars($search_query['to_code']); ?>, Airport</span>
                </div>
                <div class="sh-divider"></div>
                <div class="sh-block">
                    <span class="sh-label">Departure</span>
                    <strong class="sh-title"><?php echo date('d M\'y', strtotime($search_query['date'])); ?></strong>
                    <span class="sh-sub"><?php echo date('l', strtotime($search_query['date'])); ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($is_roundtrip) && !empty($search_query['return_date'])): ?>
                <div class="sh-divider"></div>
                <div class="sh-block">
                    <span class="sh-label">Return</span>
                    <strong class="sh-title" style="color: #2563eb;"><?php echo date('d M\'y', strtotime($search_query['return_date'])); ?></strong>
                    <span class="sh-sub"><?php echo date('l', strtotime($search_query['return_date'])); ?></span>
                </div>
                <?php endif; ?>
                <div class="sh-divider"></div>
                <div class="sh-block">
                    <span class="sh-label">Travellers & Class</span>
                    <?php 
                        $total_travelers = ($search_query['adults'] ?? 1) + ($search_query['children'] ?? 0) + ($search_query['infants'] ?? 0);
                    ?>
                    <strong class="sh-title"><?php echo sprintf('%02d', $total_travelers); ?> Traveller<?php echo $total_travelers > 1 ? 's' : ''; ?></strong>
                    <span class="sh-sub"><?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?></span>
                </div>
                <div class="sh-action">
                    <button type="button" class="btn-modify" id="openModifySearchBtn">MODIFY SEARCH <i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modify Search Popup Modal Overlay -->
    <div class="modify-search-overlay" id="modifySearchOverlay">
        <div class="modify-search-modal" id="modifySearchModal">
            <button type="button" class="ms-close-btn" id="closeModifySearchBtn" title="Close"><i class="fa-solid fa-xmark"></i></button>
            
            <!-- Top Bar: Trip Type Pills & Title -->
            <div class="ms-top-bar">
                <div class="ms-trip-tabs">
                    <label class="ms-trip-tab <?php echo empty($is_roundtrip) ? 'active' : ''; ?>" id="tabOneway">
                        <input type="radio" name="ms_trip_type" value="oneway" <?php echo empty($is_roundtrip) ? 'checked' : ''; ?>>
                        <span class="ms-radio-indicator"><span class="ms-radio-dot"></span></span>
                        <span>One Way</span>
                    </label>
                    <label class="ms-trip-tab <?php echo !empty($is_roundtrip) ? 'active' : ''; ?>" id="tabRoundtrip">
                        <input type="radio" name="ms_trip_type" value="roundtrip" <?php echo !empty($is_roundtrip) ? 'checked' : ''; ?>>
                        <span class="ms-radio-indicator"><span class="ms-radio-dot"></span></span>
                        <span>Round Trip</span>
                    </label>
                    <label class="ms-trip-tab" id="tabMulticity">
                        <input type="radio" name="ms_trip_type" value="multicity">
                        <span class="ms-radio-indicator"><span class="ms-radio-dot"></span></span>
                        <span>Multi City</span>
                    </label>
                </div>

                <div class="ms-header-title">
                    <i class="fa-solid fa-plane" style="transform: rotate(-35deg); font-size: 20px;"></i>
                    <span>Book Flight Tickets</span>
                </div>
            </div>

            <!-- Inner White Card -->
            <div class="ms-card-inner">
                <form action="<?php echo site_url('flight/search'); ?>" method="POST" id="modifySearchForm">
                    <input type="hidden" name="tripType" id="ms_tripType" value="<?php echo !empty($is_roundtrip) ? 'roundtrip' : (!empty($is_multicity) ? 'multicity' : 'oneway'); ?>">
                    <input type="hidden" name="from_code" id="ms_from_code" value="<?php echo htmlspecialchars($search_query['from_code']); ?>">
                    <input type="hidden" name="to_code" id="ms_to_code" value="<?php echo htmlspecialchars($search_query['to_code']); ?>">

                    <!-- 1. Standard Search Grid (One Way & Round Trip) -->
                    <div class="ms-form-grid" id="msStandardGrid" style="<?php echo !empty($is_multicity) ? 'display: none;' : ''; ?>">
                        <!-- From -->
                        <div class="ms-field ms-field-from" id="msFromBox">
                            <div class="ms-field-label">From</div>
                            <input type="text" name="from_city" id="ms_from_city" class="ms-city-input" value="<?php echo htmlspecialchars($search_query['from']); ?>" placeholder="City or Airport" autocomplete="off">
                            <div class="ms-field-sub" id="ms_from_sub"><?php echo htmlspecialchars($search_query['from_code']); ?>, Airport</div>
                            <!-- Dropdown Suggestion Box -->
                            <div class="ms-airport-suggest" id="msFromSuggest"></div>
                        </div>

                        <!-- Swap Button -->
                        <button type="button" class="ms-swap-btn" id="msSwapBtn" title="Swap Cities">
                            <i class="fa-solid fa-arrow-right-arrow-left"></i>
                        </button>

                        <!-- To -->
                        <div class="ms-field ms-field-to" id="msToBox">
                            <div class="ms-field-label">To</div>
                            <input type="text" name="to_city" id="ms_to_city" class="ms-city-input" value="<?php echo htmlspecialchars($search_query['to']); ?>" placeholder="City or Airport" autocomplete="off">
                            <div class="ms-field-sub" id="ms_to_sub"><?php echo htmlspecialchars($search_query['to_code']); ?>, Airport</div>
                            <!-- Dropdown Suggestion Box -->
                            <div class="ms-airport-suggest" id="msToSuggest"></div>
                        </div>

                        <!-- Departure -->
                        <div class="ms-field ms-field-date" id="msDepartureBox">
                            <div class="ms-field-label"><i class="fa-regular fa-calendar-days" style="color: #0ea5e9; margin-right: 4px;"></i> Departure <i class="fa-solid fa-chevron-down ms-chevron" id="msDepChevron"></i></div>
                            <div class="ms-date-value" id="ms_dep_disp"><?php echo date('d M\'y', strtotime($search_query['date'])); ?></div>
                            <div class="ms-field-sub" id="ms_dep_sub"><?php echo date('l', strtotime($search_query['date'])); ?></div>
                            <input type="hidden" name="departure_date" id="ms_departure_date" value="<?php echo htmlspecialchars($search_query['date']); ?>">
                        </div>

                        <!-- Return -->
                        <div class="ms-field ms-field-date ms-return-field" id="msReturnField" style="<?php echo empty($is_roundtrip) ? 'opacity:0.4; cursor:not-allowed;' : 'cursor:pointer;'; ?>">
                            <div class="ms-field-label"><i class="fa-regular fa-calendar-days" style="color: #0ea5e9; margin-right: 4px;"></i> Return <i class="fa-solid fa-chevron-down ms-chevron" id="msRetChevron"></i> <i class="fa-solid fa-circle-xmark ms-clear-return" id="msClearReturn" title="Clear return date" style="display: <?php echo !empty($is_roundtrip) ? 'inline-block' : 'none'; ?>; margin-left: 4px;"></i></div>
                            <div class="ms-date-value" id="ms_ret_disp"><?php echo !empty($is_roundtrip) && !empty($search_query['return_date']) ? date('d M\'y', strtotime($search_query['return_date'])) : '-- --\'--'; ?></div>
                            <div class="ms-field-sub" id="ms_ret_sub"><?php echo !empty($is_roundtrip) && !empty($search_query['return_date']) ? date('l', strtotime($search_query['return_date'])) : 'Select round trip'; ?></div>
                            <input type="hidden" name="return_date" id="ms_return_date" value="<?php echo htmlspecialchars($search_query['return_date'] ?? date('Y-m-d', strtotime($search_query['date'] . ' +3 days'))); ?>" <?php echo empty($is_roundtrip) ? 'disabled' : ''; ?>>
                        </div>

                        <!-- Travellers & Class -->
                        <div class="ms-field ms-field-pax ms-traveller-field" id="msTravellerBox">
                            <div class="ms-field-label">Travellers & Class</div>
                            <div class="ms-traveller-display" id="msTravellerDisplay">
                                <?php echo sprintf('%02d', $total_travelers); ?> Traveller<?php echo $total_travelers > 1 ? 's' : ''; ?>
                            </div>
                            <div class="ms-field-sub" id="ms_cabin_sub"><?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?></div>
                        </div>

                        <!-- Search Button -->
                        <div class="ms-action-wrap">
                            <button type="submit" class="ms-search-btn"><span>SEARCH</span> <i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </div>

                    <!-- 2. Multi-City Grid (Multi City) -->
                    <div class="ms-multicity-grid <?php echo !empty($is_multicity) ? 'active' : ''; ?>" id="msMulticityGrid">
                        <!-- Leg 1 -->
                        <div class="ms-multi-row" id="msLegRow1">
                            <div class="ms-field">
                                <div class="ms-field-label">From</div>
                                <input type="text" name="multi_from[]" id="msMultiFrom1" class="ms-city-input" value="<?php echo htmlspecialchars($search_query['from']); ?>" autocomplete="off">
                                <div class="ms-field-sub" id="msMultiFromSub1"><?php echo htmlspecialchars($search_query['from_code']); ?>, Airport</div>
                                <div class="ms-airport-suggest" id="msMultiFromSuggest1"></div>
                            </div>
                            <div class="ms-field">
                                <div class="ms-field-label">To</div>
                                <input type="text" name="multi_to[]" id="msMultiTo1" class="ms-city-input" value="<?php echo htmlspecialchars($search_query['to']); ?>" autocomplete="off">
                                <div class="ms-field-sub" id="msMultiToSub1"><?php echo htmlspecialchars($search_query['to_code']); ?>, Airport</div>
                                <div class="ms-airport-suggest" id="msMultiToSuggest1"></div>
                            </div>
                            <div class="ms-field ms-field-date ms-multi-dep-box" data-leg="1" id="msMultiDepBox1">
                                <div class="ms-field-label">Departure <i class="fa-solid fa-chevron-down ms-chevron"></i></div>
                                <div class="ms-date-value" id="msMultiDepDisp1"><?php echo date('d M\'y', strtotime($search_query['date'])); ?></div>
                                <div class="ms-field-sub" id="msMultiDepSub1"><?php echo date('l', strtotime($search_query['date'])); ?></div>
                                <input type="hidden" name="multi_date[]" id="msMultiDate1" value="<?php echo htmlspecialchars($search_query['date']); ?>">
                            </div>
                            <div class="ms-field ms-field-pax ms-traveller-field" id="msMultiTravellerBox" style="cursor: pointer;">
                                <div class="ms-field-label">Travellers & Class</div>
                                <div class="ms-traveller-display" id="msMultiTravellerDisplay"><?php echo sprintf('%02d', $total_travelers); ?> Traveller<?php echo $total_travelers > 1 ? 's' : ''; ?></div>
                                <div class="ms-field-sub" id="msMultiCabinSub"><?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?></div>
                            </div>
                        </div>

                        <!-- Leg 2 -->
                        <div class="ms-multi-row" id="msLegRow2">
                            <div class="ms-field">
                                <div class="ms-field-label">From</div>
                                <input type="text" name="multi_from[]" id="msMultiFrom2" class="ms-city-input" value="<?php echo htmlspecialchars($search_query['to']); ?>" autocomplete="off">
                                <div class="ms-field-sub" id="msMultiFromSub2"><?php echo htmlspecialchars($search_query['to_code']); ?>, Airport</div>
                                <div class="ms-airport-suggest" id="msMultiFromSuggest2"></div>
                            </div>
                            <div class="ms-field">
                                <div class="ms-field-label">To</div>
                                <input type="text" name="multi_to[]" id="msMultiTo2" class="ms-city-input" placeholder="Select a City" value="<?php echo !empty($search_query['multi_to'][1]) ? htmlspecialchars($search_query['multi_to'][1]) : ''; ?>" autocomplete="off">
                                <div class="ms-field-sub" id="msMultiToSub2" style="<?php echo empty($search_query['multi_to'][1]) ? 'display: none;' : ''; ?>"><?php echo !empty($search_query['multi_to_code'][1]) ? htmlspecialchars($search_query['multi_to_code'][1]) . ', Airport' : 'Destination Airport'; ?></div>
                                <div class="ms-airport-suggest" id="msMultiToSuggest2"></div>
                            </div>
                            <div class="ms-field ms-field-date ms-multi-dep-box" data-leg="2" id="msMultiDepBox2">
                                <div class="ms-field-label"><i class="fa-regular fa-calendar-days" style="color: #0ea5e9; margin-right: 4px;"></i> Departure <i class="fa-solid fa-chevron-down ms-chevron"></i></div>
                                <div class="ms-date-value" id="msMultiDepDisp2"><?php echo date('d M\'y', strtotime($search_query['date'])); ?></div>
                                <div class="ms-field-sub" id="msMultiDepSub2"><?php echo date('l', strtotime($search_query['date'])); ?></div>
                                <input type="hidden" name="multi_date[]" id="msMultiDate2" value="<?php echo htmlspecialchars($search_query['date']); ?>">
                            </div>
                            <div class="ms-multi-actions" id="msMultiActionsCell">
                                <button type="button" class="ms-btn-add-city" id="msAddCityBtn">+ ADD CITY</button>
                                <button type="submit" class="ms-search-btn"><span>SEARCH</span> <i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>
                        </div>

                        <!-- Dynamic Extra Legs Container -->
                        <div id="msExtraLegsContainer"></div>
                    </div>

                    <!-- Shared Hidden Traveller Inputs -->
                    <input type="hidden" name="adults" id="ms_adults" value="<?php echo $search_query['adults'] ?? 1; ?>">
                    <input type="hidden" name="children" id="ms_children" value="<?php echo $search_query['children'] ?? 0; ?>">
                    <input type="hidden" name="infants" id="ms_infants" value="<?php echo $search_query['infants'] ?? 0; ?>">
                    <input type="hidden" name="cabin_class" id="ms_cabin_class" value="<?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?>">

                    <!-- Shared Traveller Popup -->
                    <div class="ms-traveller-popup" id="msTravellerPopup">
                        <div class="ms-pax-row">
                            <div><strong>Adults</strong><small>12+ years</small></div>
                            <div class="ms-pax-controls">
                                <button type="button" onclick="event.stopPropagation(); msPaxUpdate('adult',-1);">−</button>
                                <span id="ms_adultCount"><?php echo $search_query['adults'] ?? 1; ?></span>
                                <button type="button" onclick="event.stopPropagation(); msPaxUpdate('adult',1);">+</button>
                            </div>
                        </div>
                        <div class="ms-pax-row">
                            <div><strong>Children</strong><small>2-12 years</small></div>
                            <div class="ms-pax-controls">
                                <button type="button" onclick="event.stopPropagation(); msPaxUpdate('child',-1);">−</button>
                                <span id="ms_childCount"><?php echo $search_query['children'] ?? 0; ?></span>
                                <button type="button" onclick="event.stopPropagation(); msPaxUpdate('child',1);">+</button>
                            </div>
                        </div>
                        <div class="ms-pax-row">
                            <div><strong>Infants</strong><small>Below 2 years</small></div>
                            <div class="ms-pax-controls">
                                <button type="button" onclick="event.stopPropagation(); msPaxUpdate('infant',-1);">−</button>
                                <span id="ms_infantCount"><?php echo $search_query['infants'] ?? 0; ?></span>
                                <button type="button" onclick="event.stopPropagation(); msPaxUpdate('infant',1);">+</button>
                            </div>
                        </div>
                        <div class="ms-pax-row" style="border:none; padding-bottom:0;">
                            <div><strong>Cabin Class</strong></div>
                            <select id="ms_cabinSelect" onchange="document.getElementById('ms_cabin_class').value=this.value; msUpdateTravellerText();" style="border:1.5px solid #0d3470; border-radius:6px; padding:6px 10px; font-weight:600; font-size:13px;">
                                <option value="Economy" <?php echo ($search_query['cabin_class'] ?? '') == 'Economy' ? 'selected' : ''; ?>>Economy</option>
                                <option value="Premium Economy" <?php echo ($search_query['cabin_class'] ?? '') == 'Premium Economy' ? 'selected' : ''; ?>>Premium Economy</option>
                                <option value="Business" <?php echo ($search_query['cabin_class'] ?? '') == 'Business' ? 'selected' : ''; ?>>Business</option>
                                <option value="First Class" <?php echo ($search_query['cabin_class'] ?? '') == 'First Class' ? 'selected' : ''; ?>>First Class</option>
                            </select>
                        </div>
                        <button type="button" class="ms-pax-done" onclick="event.stopPropagation(); document.getElementById('msTravellerPopup').style.display='none';">Apply</button>
                    </div>

                    <!-- Dual Month Interactive Calendar Popup -->
                    <div class="ms-calendar-popup" id="msCalendarPopup">
                        <div class="ms-cal-header-tabs">
                            <div class="ms-cal-tab active" id="msCalTabDep">
                                <span class="ms-cal-tab-label">DEPARTURE</span>
                                <span class="ms-cal-tab-date" id="msCalDepText"><?php echo date('M d, Y', strtotime($search_query['date'])); ?></span>
                            </div>
                            <div class="ms-cal-tab" id="msCalTabRet">
                                <span class="ms-cal-tab-label">RETURN</span>
                                <span class="ms-cal-tab-date" id="msCalRetText"><?php echo !empty($is_roundtrip) && !empty($search_query['return_date']) ? date('M d, Y', strtotime($search_query['return_date'])) : 'Select Return'; ?> <i class="fa-solid fa-circle-xmark ms-cal-clear-ret" id="msCalClearRet" title="Clear return date" style="display: <?php echo !empty($is_roundtrip) ? 'inline-block' : 'none'; ?>;"></i></span>
                            </div>
                        </div>
                        <div class="ms-cal-months-grid" id="msCalMonthsGrid">
                            <!-- Dynamically rendered 2 months -->
                        </div>
                        <div class="ms-cal-bottom-note">* All fares are in INR</div>
                    </div>

                    <!-- Bottom Bar: Special Fares -->
                    <div class="ms-bottom-bar <?php echo !empty($is_multicity) ? 'is-multicity' : ''; ?>" id="msBottomBar">
                        <label class="ms-fare-checkbox ms-fare-direct" id="msFareDirect"><input type="checkbox" name="direct_only"> Direct Flights</label>
                        <label class="ms-fare-checkbox"><input type="checkbox" name="defence_fare"> Defence Fare</label>
                        <label class="ms-fare-checkbox"><input type="checkbox" name="student_fare"> Student Fare</label>
                        <label class="ms-fare-checkbox"><input type="checkbox" name="senior_fare"> Senior Citizen Fare</label>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php 
    $airlineMap = (isset($this->benzyflightapi) && method_exists($this->benzyflightapi, 'getAirlineCatalog'))
        ? $this->benzyflightapi->getAirlineCatalog()
        : array(
            '6E' => array('name' => 'IndiGo', 'logo' => 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/6E.png'),
            'SG' => array('name' => 'SpiceJet', 'logo' => 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/SG.png'),
            'AI' => array('name' => 'Air India', 'logo' => 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/AI.png'),
            'UK' => array('name' => 'Vistara', 'logo' => 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/UK.png'),
            'QP' => array('name' => 'Akasa Air', 'logo' => 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/QP.png'),
            'I5' => array('name' => 'Air India Express', 'logo' => 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/I5.png'),
            'IX' => array('name' => 'Air India Express', 'logo' => 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/IX.png')
        );

    $resolveUiAirlineMeta = function($code, $rawName = '', $rawLogo = '') use ($airlineMap) {
        $c = strtoupper(trim((string)$code));
        if ($c === '') $c = '6E';
        $cleanRaw = trim((string)$rawName);
        if (isset($airlineMap[$c])) {
            $name = (!empty($cleanRaw) && stripos($cleanRaw, $c . ' Airlines') !== 0 && strcasecmp($cleanRaw, 'IndiGo') !== 0)
                ? $cleanRaw
                : $airlineMap[$c]['name'];
            $logo = !empty($rawLogo) ? $rawLogo : $airlineMap[$c]['logo'];
        } else {
            $name = (!empty($cleanRaw) && stripos($cleanRaw, $c . ' Airlines') !== 0)
                ? $cleanRaw
                : ($c . ' Airlines');
            $logoCode = preg_match('/^[A-Z0-9]{2}$/', $c) ? $c : '6E';
            $logo = !empty($rawLogo) ? $rawLogo : ('https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/' . $logoCode . '.png');
        }
        return array('name' => $name, 'logo' => $logo);
    };

    // Comprehensive Airport & City Database
    $airportCityMap = array(
        'BOM' => array('city' => 'Mumbai', 'name' => 'Chhatrapati Shivaji International airport |Mumbai |IN |India', 'terminal' => 'Terminal 1'),
        'DEL' => array('city' => 'New Delhi', 'name' => 'Indira Gandhi International |New Delhi |IN |India', 'terminal' => 'Terminal 1D'),
        'BLR' => array('city' => 'Bangalore', 'name' => 'Kempegowda International Airport |Bangalore |IN |India', 'terminal' => 'Terminal 1'),
        'HYD' => array('city' => 'Hyderabad', 'name' => 'Rajiv Gandhi International |Hyderabad |IN |India', 'terminal' => 'Terminal 1'),
        'MAA' => array('city' => 'Chennai', 'name' => 'Chennai International Airport |Chennai |IN |India', 'terminal' => 'Terminal 1'),
        'CCU' => array('city' => 'Kolkata', 'name' => 'Netaji Subhash Chandra Bose International Airport |Kolkata |IN |India', 'terminal' => 'Terminal 2'),
        'AMD' => array('city' => 'Ahmedabad', 'name' => 'Sardar Vallabhbhai Patel |Ahmedabad |IN |India', 'terminal' => 'Terminal 1'),
        'PNQ' => array('city' => 'Pune', 'name' => 'Pune International Airport |Pune |IN |India', 'terminal' => 'Terminal 1'),
        'GOI' => array('city' => 'Goa (Dabolim)', 'name' => 'Dabolim Airport |Goa |IN |India', 'terminal' => 'Terminal 1'),
        'GOX' => array('city' => 'Goa (Mopa)', 'name' => 'Manohar International Airport |Goa |IN |India', 'terminal' => 'Terminal 1'),
        'JAI' => array('city' => 'Jaipur', 'name' => 'Jaipur International Airport |Jaipur |IN |India', 'terminal' => 'Terminal 2'),
        'LKO' => array('city' => 'Lucknow', 'name' => 'Chaudhary Charan Singh International Airport |Lucknow |IN |India', 'terminal' => 'Terminal 2'),
        'COK' => array('city' => 'Kochi', 'name' => 'Cochin International Airport |Kochi |IN |India', 'terminal' => 'Terminal 1'),
        'ATQ' => array('city' => 'Amritsar', 'name' => 'Sri Guru Ram Dass Jee International Airport |Amritsar |IN |India', 'terminal' => 'Terminal 1'),
        'BHO' => array('city' => 'Bhopal', 'name' => 'Raja Bhoj Airport |Bhopal |IN |India', 'terminal' => 'Terminal 1'),
        'BBI' => array('city' => 'Bhubaneswar', 'name' => 'Biju Patnaik International Airport |Bhubaneswar |IN |India', 'terminal' => 'Terminal 1'),
        'GAU' => array('city' => 'Guwahati', 'name' => 'Lokpriya Gopinath Bordoloi International Airport |Guwahati |IN |India', 'terminal' => 'Terminal 1'),
        'IXC' => array('city' => 'Chandigarh', 'name' => 'Shaheed Bhagat Singh International Airport |Chandigarh |IN |India', 'terminal' => 'Terminal 1'),
        'SXR' => array('city' => 'Srinagar', 'name' => 'Sheikh ul-Alam International Airport |Srinagar |IN |India', 'terminal' => 'Terminal 1'),
        'PAT' => array('city' => 'Patna', 'name' => 'Jay Prakash Narayan Airport |Patna |IN |India', 'terminal' => 'Terminal 1'),
        'VNS' => array('city' => 'Varanasi', 'name' => 'Lal Bahadur Shastri International Airport |Varanasi |IN |India', 'terminal' => 'Terminal 1'),
        'NAG' => array('city' => 'Nagpur', 'name' => 'Dr. Babasaheb Ambedkar International Airport |Nagpur |IN |India', 'terminal' => 'Terminal 1'),
        'IDR' => array('city' => 'Indore', 'name' => 'Devi Ahilyabai Holkar Airport |Indore |IN |India', 'terminal' => 'Terminal 1'),
        'VTZ' => array('city' => 'Visakhapatnam', 'name' => 'Visakhapatnam International Airport |IN', 'terminal' => 'Terminal 1'),
        'BDQ' => array('city' => 'Vadodara', 'name' => 'Vadodara Airport |IN', 'terminal' => 'Terminal 1'),
        'UDR' => array('city' => 'Udaipur', 'name' => 'Maharana Pratap Airport |IN', 'terminal' => 'Terminal 1'),
        'IXR' => array('city' => 'Ranchi', 'name' => 'Birsa Munda Airport |IN', 'terminal' => 'Terminal 1')
    );

    // Helper function to reliably determine flight refundability
    $isFlightRefundable = function($item) {
        $rawRef = null;
        if (isset($item['Refundable'])) {
            $rawRef = $item['Refundable'];
        } elseif (isset($item['refundable'])) {
            $rawRef = $item['refundable'];
        } elseif (isset($item['is_refundable'])) {
            $rawRef = $item['is_refundable'];
        }

        // 1. Explicit negative checks
        if ($rawRef === false || $rawRef === 0 || $rawRef === '0') {
            return false;
        }
        if (is_string($rawRef)) {
            $upper = strtoupper(trim($rawRef));
            if (in_array($upper, array('N', 'NO', 'FALSE', 'NON-REFUNDABLE', 'NON REFUNDABLE', 'NONREFUNDABLE', 'N/A'))) {
                return false;
            }
        }

        // 2. Check textual hints in FareClass, FBC, or Notice
        $code = strtoupper(trim((string)($item['airline_code'] ?? ($item['AirlineCode'] ?? ''))));
        $fareClass = strtoupper(trim((string)($item['FareClass'] ?? ($item['fare_class'] ?? ''))));
        $fbc = strtoupper(trim((string)($item['FBC'] ?? ($item['fbc'] ?? ''))));
        $notice = strtoupper(trim((string)($item['Notice'] ?? ($item['notice'] ?? ''))));

        if (strpos($notice, 'NON-REFUNDABLE') !== false || strpos($notice, 'NON REFUNDABLE') !== false) {
            return false;
        }
        if (strpos($fbc, 'NONREF') !== false || strpos($fbc, 'SAVER') !== false || strpos($fbc, 'LITE') !== false) {
            return false;
        }

        $lccAirlines = array('QP', 'SG', 'F3', 'G9', 'IX');
        if (in_array($code, $lccAirlines) && ($fareClass === 'GS' || strpos($fbc, 'EOWIN') !== false)) {
            return false;
        }

        // 3. Explicit positive checks
        if ($rawRef === true || $rawRef === 1 || $rawRef === '1') {
            return true;
        }
        if (is_string($rawRef)) {
            $upper = strtoupper(trim($rawRef));
            if (in_array($upper, array('Y', 'R', 'YES', 'TRUE', 'REFUNDABLE'))) {
                return true;
            }
        }

        // 4. Default: Low-cost budget carriers are non-refundable by default, full-service carriers are refundable
        if (in_array($code, array_merge($lccAirlines, array('6E')))) {
            return false;
        }

        return true;
    };

    // Normalize Onward Flights
    $onwardFlights = array();
    $activeSearchTui = !empty($search_tui) ? $search_tui : ($search_query['tui'] ?? '');

    if (!empty($flightResults) && is_array($flightResults)) {
        if (isset($flightResults['Flights']) && is_array($flightResults['Flights'])) {
            $rawList = $flightResults['Flights'];
        } elseif (isset($flightResults['Trips'][0]['Journey']) && is_array($flightResults['Trips'][0]['Journey'])) {
            $rawList = $flightResults['Trips'][0]['Journey'];
        } elseif (isset($flightResults['Trips'][0]['Journeys']) && is_array($flightResults['Trips'][0]['Journeys'])) {
            $rawList = $flightResults['Trips'][0]['Journeys'];
        } elseif (isset($flightResults[0]) && is_array($flightResults[0])) {
            $rawList = $flightResults;
        } else {
            $rawList = array($flightResults);
        }

        foreach ($rawList as $idx => $item) {
            if (!is_array($item)) continue;
            if (isset($item['flight_number']) || isset($item['airline_name']) || isset($item['price'])) {
                $code = isset($item['airline_code']) ? strtoupper($item['airline_code']) : '6E';
                $resolvedMeta = $resolveUiAirlineMeta($code, $item['airline_name'] ?? '', $item['airline_logo'] ?? '');
                $defaultLogo = $resolvedMeta['logo'];
                $defaultName = $resolvedMeta['name'];
                $itemStops = isset($item['stops']) ? (int)$item['stops'] : 0;
                
                $itemPrice = 0.0;
                if (!empty($item['price']) && (float)$item['price'] > 0) {
                    $itemPrice = (float)$item['price'];
                } elseif (!empty($item['Price']) && (float)$item['Price'] > 0) {
                    $itemPrice = (float)$item['Price'];
                } elseif (!empty($item['gross_fare']) && (float)$item['gross_fare'] > 0) {
                    $itemPrice = (float)$item['gross_fare'];
                } elseif (!empty($item['GrossFare']) && (float)$item['GrossFare'] > 0) {
                    $itemPrice = (float)$item['GrossFare'];
                } elseif (!empty($item['TotalFare']) && (float)$item['TotalFare'] > 0) {
                    $itemPrice = (float)$item['TotalFare'];
                } elseif (!empty($item['TrendFare']) && (float)$item['TrendFare'] > 0) {
                    $itemPrice = (float)$item['TrendFare'];
                } elseif (!empty($item['base_fare']) && (float)$item['base_fare'] > 0) {
                    $itemPrice = (float)$item['base_fare'];
                } elseif (!empty($item['NetFare']) && (float)$item['NetFare'] > 0) {
                    $itemPrice = (float)$item['NetFare'];
                }

                // Skip unpriced flights so 0-fare tickets are never displayed
                if ($itemPrice <= 0) {
                    continue;
                }

                $itemBase = 0.0;
                if (!empty($item['base_fare']) && (float)$item['base_fare'] > 0) {
                    $itemBase = (float)$item['base_fare'];
                } elseif (!empty($item['NetFare']) && (float)$item['NetFare'] > 0) {
                    $itemBase = (float)$item['NetFare'];
                } else {
                    $itemBase = round($itemPrice * 0.745);
                }
                $itemTax = (float)($item['taxes'] ?? max(0, $itemPrice - $itemBase));
                $itemVia = !empty($item['via']) ? $item['via'] : (!empty($item['Via']) ? $item['Via'] : '');
                $itemDep = trim((string)($item['departure_time'] ?? ''));
                $itemArr = trim((string)($item['arrival_time'] ?? ''));
                if ($itemDep === '' || $itemArr === '') {
                    continue;
                }

                $onwardFlights[] = array(
                    'ResultID' => (!empty($item['tui']) && strpos($item['tui'], 'FL_') !== 0) ? $item['tui'] : (!empty($activeSearchTui) ? $activeSearchTui : ($item['ResultID'] ?? ('FL_' . ($idx + 100)))),
                    'AirlineCode' => $code,
                    'AirlineName' => $item['airline_name'] ?? $defaultName,
                    'AirlineLogo' => !empty($item['airline_logo']) ? $item['airline_logo'] : $defaultLogo,
                    'FlightNumber' => $item['flight_number'] ?? ($code . '-' . (2000 + $idx)),
                    'FromCode' => $item['from_code'] ?? $search_query['from_code'],
                    'ToCode' => $item['to_code'] ?? $search_query['to_code'],
                    'DepartureTime' => $itemDep,
                    'ArrivalTime' => $itemArr,
                    'Duration' => $item['duration'] ?? '',
                    'Stops' => $itemStops,
                    'via' => $itemVia,
                    'Via' => $itemVia,
                    'Price' => $itemPrice,
                    'base_fare' => $itemBase,
                    'taxes' => $itemTax,
                    'Baggage' => $item['checkin_baggage'] ?? ($item['baggage'] ?? ''),
                    'Refundable' => $isFlightRefundable($item),
                    'SeatsLeft' => $item['seats_left'] ?? rand(1, 9),
                    'FlightIndex' => $item['flight_index'] ?? $item['Index'] ?? ($code . '|' . ($idx + 1)),
                    'Aircraft' => !empty($item['AirCraft']) ? $item['AirCraft'] : (!empty($item['aircraft']) ? $item['aircraft'] : ''),
                    'cabin_class' => $item['cabin_class'] ?? ($search_query['cabin_class'] ?? 'Economy'),
                    'DepartureDate' => !empty($item['departure_date']) ? $item['departure_date'] : $search_query['date'],
                    'ArrivalDate' => !empty($item['arrival_date']) ? $item['arrival_date'] : (!empty($item['departure_date']) ? $item['departure_date'] : $search_query['date']),
                    'DepartureTerminal' => $item['departure_terminal'] ?? ($item['DepartureTerminal'] ?? ''),
                    'ArrivalTerminal' => $item['arrival_terminal'] ?? ($item['ArrivalTerminal'] ?? ''),
                    'connections' => !empty($item['connections']) ? $item['connections'] : (!empty($item['Connections']) ? $item['Connections'] : array()),
                    'segments' => !empty($item['segments']) ? $item['segments'] : (!empty($item['Segments']) ? $item['Segments'] : array()),
                    'is_multicity' => !empty($is_multicity)
                );
            } elseif (isset($item['AirlineName']) || isset($item['FlightNumber']) || isset($item['Price']) || isset($item['GrossFare']) || isset($item['NetFare'])) {
                $code = isset($item['AirlineCode']) ? strtoupper($item['AirlineCode']) : (isset($item['VAC']) ? strtoupper($item['VAC']) : (isset($item['Provider']) ? strtoupper($item['Provider']) : '6E'));
                $itemStops = isset($item['Stops']) ? (int)$item['Stops'] : 0;
                
                $itemPrice = 0.0;
                if (!empty($item['Price']) && (float)$item['Price'] > 0) {
                    $itemPrice = (float)$item['Price'];
                } elseif (!empty($item['price']) && (float)$item['price'] > 0) {
                    $itemPrice = (float)$item['price'];
                } elseif (!empty($item['GrossFare']) && (float)$item['GrossFare'] > 0) {
                    $itemPrice = (float)$item['GrossFare'];
                } elseif (!empty($item['gross_fare']) && (float)$item['gross_fare'] > 0) {
                    $itemPrice = (float)$item['gross_fare'];
                } elseif (!empty($item['TotalFare']) && (float)$item['TotalFare'] > 0) {
                    $itemPrice = (float)$item['TotalFare'];
                } elseif (!empty($item['TrendFare']) && (float)$item['TrendFare'] > 0) {
                    $itemPrice = (float)$item['TrendFare'];
                } elseif (!empty($item['NetFare']) && (float)$item['NetFare'] > 0) {
                    $itemPrice = (float)$item['NetFare'];
                } elseif (!empty($item['base_fare']) && (float)$item['base_fare'] > 0) {
                    $itemPrice = (float)$item['base_fare'];
                }

                // Skip unpriced flights
                if ($itemPrice <= 0) {
                    continue;
                }

                $itemBase = 0.0;
                if (!empty($item['NetFare']) && (float)$item['NetFare'] > 0) {
                    $itemBase = (float)$item['NetFare'];
                } elseif (!empty($item['base_fare']) && (float)$item['base_fare'] > 0) {
                    $itemBase = (float)$item['base_fare'];
                } else {
                    $itemBase = round($itemPrice * 0.745);
                }
                $itemTax = (float)($item['TotalTransactionFee'] ?? ($item['taxes'] ?? max(0, $itemPrice - $itemBase)));
                $itemVia = !empty($item['via']) ? $item['via'] : (!empty($item['Via']) ? $item['Via'] : '');
                $rawDepTime = !empty($item['DepartureTime']) ? date('H:i', strtotime($item['DepartureTime'])) : trim((string)($item['departure_time'] ?? ''));
                $rawArrTime = !empty($item['ArrivalTime']) ? date('H:i', strtotime($item['ArrivalTime'])) : trim((string)($item['arrival_time'] ?? ''));
                if ($rawDepTime === '' || $rawArrTime === '') {
                    continue;
                }

                $resolvedMeta = $resolveUiAirlineMeta($code, $item['AirlineName'] ?? ($item['airline_name'] ?? ''), $item['AirlineLogo'] ?? ($item['airline_logo'] ?? ''));
                $defaultLogo = $resolvedMeta['logo'];
                $defaultName = $resolvedMeta['name'];

                $onwardFlights[] = array(
                    'ResultID' => (!empty($item['ResultID']) && strpos($item['ResultID'], 'FL_') !== 0) ? $item['ResultID'] : (!empty($item['tui']) && strpos($item['tui'], 'FL_') !== 0 ? $item['tui'] : (!empty($activeSearchTui) ? $activeSearchTui : ('FL_' . ($idx + 100)))),
                    'AirlineCode' => $code,
                    'AirlineName' => $defaultName,
                    'AirlineLogo' => $defaultLogo,
                    'FlightNumber' => $item['FlightNumber'] ?? ($item['flight_number'] ?? (!empty($item['FlightNo']) ? ($code . '-' . trim($item['FlightNo'])) : ($code . '-' . (2000 + $idx)))),
                    'FromCode' => $item['FromCode'] ?? ($item['from_code'] ?? ($item['From'] ?? $search_query['from_code'])),
                    'ToCode' => $item['ToCode'] ?? ($item['to_code'] ?? ($item['To'] ?? $search_query['to_code'])),
                    'DepartureTime' => $rawDepTime,
                    'ArrivalTime' => $rawArrTime,
                    'Duration' => $item['Duration'] ?? ($item['duration'] ?? ''),
                    'Stops' => $itemStops,
                    'via' => $itemVia,
                    'Via' => $itemVia,
                    'Price' => $itemPrice,
                    'base_fare' => $itemBase,
                    'taxes' => $itemTax,
                    'Baggage' => $item['Baggage'] ?? ($item['baggage'] ?? ''),
                    'Refundable' => $isFlightRefundable($item),
                    'SeatsLeft' => $item['SeatsLeft'] ?? ($item['Seats'] ?? rand(1, 9)),
                    'FlightIndex' => $item['Index'] ?? ($item['flight_index'] ?? ($code . '|' . ($idx + 1))),
                    'Aircraft' => !empty($item['AirCraft']) ? $item['AirCraft'] : (!empty($item['aircraft']) ? $item['aircraft'] : ''),
                    'cabin_class' => $item['Cabin'] ?? ($item['cabin_class'] ?? ($search_query['cabin_class'] ?? 'Economy')),
                    'DepartureDate' => !empty($item['DepartureTime']) ? date('Y-m-d', strtotime($item['DepartureTime'])) : ($item['departure_date'] ?? $search_query['date']),
                    'ArrivalDate' => !empty($item['ArrivalTime']) ? date('Y-m-d', strtotime($item['ArrivalTime'])) : ($item['arrival_date'] ?? ($item['departure_date'] ?? $search_query['date'])),
                    'DepartureTerminal' => $item['departure_terminal'] ?? ($item['DepartureTerminal'] ?? ''),
                    'ArrivalTerminal' => $item['arrival_terminal'] ?? ($item['ArrivalTerminal'] ?? ''),
                    'connections' => !empty($item['connections']) ? $item['connections'] : (!empty($item['Connections']) ? $item['Connections'] : array()),
                    'segments' => !empty($item['segments']) ? $item['segments'] : (!empty($item['Segments']) ? $item['Segments'] : array()),
                    'is_multicity' => !empty($is_multicity)
                );
            }
        }
    }

    // Live Benzy API flights only — never synthesize mock onward flights when empty

    // Normalize Return Flights (for Round Trip)
    $inboundFlights = array();
    if (!empty($is_roundtrip)) {
        if (!empty($returnFlights) && is_array($returnFlights)) {
            $rawRetList = (isset($returnFlights['Flights'])) ? $returnFlights['Flights'] : (isset($returnFlights[0]) ? $returnFlights : array($returnFlights));
            foreach ($rawRetList as $rIdx => $rItem) {
                if (!is_array($rItem)) continue;
                $rPrice = 0.0;
                if (!empty($rItem['price']) && (float)$rItem['price'] > 0) {
                    $rPrice = (float)$rItem['price'];
                } elseif (!empty($rItem['Price']) && (float)$rItem['Price'] > 0) {
                    $rPrice = (float)$rItem['Price'];
                } elseif (!empty($rItem['gross_fare']) && (float)$rItem['gross_fare'] > 0) {
                    $rPrice = (float)$rItem['gross_fare'];
                } elseif (!empty($rItem['GrossFare']) && (float)$rItem['GrossFare'] > 0) {
                    $rPrice = (float)$rItem['GrossFare'];
                } elseif (!empty($rItem['TotalFare']) && (float)$rItem['TotalFare'] > 0) {
                    $rPrice = (float)$rItem['TotalFare'];
                } elseif (!empty($rItem['TrendFare']) && (float)$rItem['TrendFare'] > 0) {
                    $rPrice = (float)$rItem['TrendFare'];
                } elseif (!empty($rItem['base_fare']) && (float)$rItem['base_fare'] > 0) {
                    $rPrice = (float)$rItem['base_fare'];
                } elseif (!empty($rItem['NetFare']) && (float)$rItem['NetFare'] > 0) {
                    $rPrice = (float)$rItem['NetFare'];
                }

                if ($rPrice <= 0) {
                    continue;
                }

                $rCode = isset($rItem['airline_code']) ? strtoupper($rItem['airline_code']) : (isset($rItem['AirlineCode']) ? strtoupper($rItem['AirlineCode']) : '6E');
                $rMeta = $resolveUiAirlineMeta($rCode, $rItem['airline_name'] ?? ($rItem['AirlineName'] ?? ''), $rItem['airline_logo'] ?? ($rItem['AirlineLogo'] ?? ''));
                $rBase = !empty($rItem['base_fare']) ? (float)$rItem['base_fare'] : (!empty($rItem['BaseFare']) ? (float)$rItem['BaseFare'] : round($rPrice * 0.788));
                $rTax  = (isset($rItem['taxes']) && $rItem['taxes'] !== '') ? (float)$rItem['taxes'] : ((isset($rItem['Taxes']) && $rItem['Taxes'] !== '') ? (float)$rItem['Taxes'] : max(0, $rPrice - $rBase));
                $rStops = isset($rItem['stops']) ? (int)$rItem['stops'] : (isset($rItem['Stops']) ? (int)$rItem['Stops'] : 0);
                $rVia = $rItem['via'] ?? ($rItem['Via'] ?? '');
                $rDep = !empty($rItem['departure_time']) ? trim((string)$rItem['departure_time']) : (!empty($rItem['DepartureTime']) ? date('H:i', strtotime($rItem['DepartureTime'])) : '');
                $rArr = !empty($rItem['arrival_time']) ? trim((string)$rItem['arrival_time']) : (!empty($rItem['ArrivalTime']) ? date('H:i', strtotime($rItem['ArrivalTime'])) : '');
                if ($rDep === '' || $rArr === '') {
                    continue;
                }
                $inboundFlights[] = array(
                    'ResultID' => (!empty($rItem['tui']) && strpos($rItem['tui'], 'FL_') !== 0) ? $rItem['tui'] : (!empty($activeSearchTui) ? $activeSearchTui : ('FL_RET_' . ($rIdx + 100))),
                    'FlightIndex' => $rItem['FlightIndex'] ?? ($rItem['flight_index'] ?? (string)($rIdx + 1)),
                    'AirlineCode' => $rCode,
                    'AirlineName' => $rMeta['name'],
                    'AirlineLogo' => $rMeta['logo'],
                    'FlightNumber' => $rItem['flight_number'] ?? ($rCode . '-' . (3000 + $rIdx)),
                    'FromCode' => $search_query['to_code'],
                    'ToCode' => $search_query['from_code'],
                    'DepartureTime' => $rDep,
                    'ArrivalTime' => $rArr,
                    'DepartureDate' => $rItem['DepartureDate'] ?? ($rItem['departure_date'] ?? ($search_query['return_date'] ?? '')),
                    'ArrivalDate' => $rItem['ArrivalDate'] ?? ($rItem['arrival_date'] ?? ($rItem['departure_date'] ?? ($search_query['return_date'] ?? ''))),
                    'DepartureTerminal' => $rItem['departure_terminal'] ?? ($rItem['DepartureTerminal'] ?? ''),
                    'ArrivalTerminal' => $rItem['arrival_terminal'] ?? ($rItem['ArrivalTerminal'] ?? ''),
                    'Duration' => $rItem['duration'] ?? '',
                    'Stops' => $rStops,
                    'via' => $rVia,
                    'Via' => $rVia,
                    'Price' => $rPrice,
                    'base_fare' => $rBase,
                    'taxes' => $rTax,
                    'Baggage' => $rItem['checkin_baggage'] ?? ($rItem['baggage'] ?? ''),
                    'CabinBaggage' => $rItem['cabin_baggage'] ?? '7 Kgs',
                    'Aircraft' => $rItem['Aircraft'] ?? ($rItem['aircraft'] ?? ''),
                    'cabin_class' => $rItem['cabin_class'] ?? ($search_query['cabin_class'] ?? 'Economy'),
                    'connections' => !empty($rItem['connections']) ? $rItem['connections'] : (!empty($rItem['Connections']) ? $rItem['Connections'] : array()),
                    'segments' => $rItem['segments'] ?? array(),
                    'FareClass' => $rItem['FareClass'] ?? ($rItem['fare_class'] ?? ''),
                    'FBC' => $rItem['FBC'] ?? ($rItem['fbc'] ?? ''),
                    'Refundable' => $isFlightRefundable($rItem),
                    'SeatsLeft' => rand(3, 9)
                );
            }
        }
    }

    // Sort onward and inbound flights by cheapest price first (without modifying any fare values)
    $sortFlightListByCheapest = function($a, $b) {
        $pa = (float)($a['Price'] ?? 0);
        $pb = (float)($b['Price'] ?? 0);
        if ($pa != $pb) {
            return ($pa < $pb) ? -1 : 1;
        }
        $sa = (int)($a['Stops'] ?? 0);
        $sb = (int)($b['Stops'] ?? 0);
        if ($sa !== $sb) {
            return ($sa < $sb) ? -1 : 1;
        }
        return strcmp((string)($a['DepartureTime'] ?? ''), (string)($b['DepartureTime'] ?? ''));
    };
    if (!empty($onwardFlights)) {
        usort($onwardFlights, $sortFlightListByCheapest);
    }
    if (!empty($inboundFlights)) {
        usort($inboundFlights, $sortFlightListByCheapest);
    }
    ?>

    <!-- Mobile Filter Drawer Controller Script (Guaranteed Global Execution for One-Way & Round-Trip) -->
    <script>
    (function() {
        window.toggleMobileFilters = function(forceState) {
            var sidebar = document.getElementById('filtersSidebar');
            var backdrop = document.getElementById('mobileFilterBackdrop');
            if (!sidebar) {
                console.warn('[Voyogo] filtersSidebar not found');
                return;
            }
            var isOpen = sidebar.classList.contains('mobile-open');
            var willOpen = (typeof forceState === 'boolean') ? forceState : !isOpen;

            if (willOpen) {
                sidebar.classList.add('mobile-open');
                if (backdrop) backdrop.classList.add('mobile-open');
                document.body.style.overflow = 'hidden';
                if (window.syncDrawerSortTabs && typeof currentSort !== 'undefined') {
                    window.syncDrawerSortTabs(currentSort);
                }
            } else {
                sidebar.classList.remove('mobile-open');
                if (backdrop) backdrop.classList.remove('mobile-open');
                document.body.style.overflow = '';
            }
        };

        window.closeMobileFilters = function() {
            window.toggleMobileFilters(false);
        };

        window.openMobileFilters = function() {
            window.toggleMobileFilters(true);
        };

        window.syncDrawerSortTabs = function(sortType) {
            document.querySelectorAll('.drawer-sort-tab').forEach(function(btn) {
                if (btn.getAttribute('data-sort') === sortType) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        };

        window.setDrawerSort = function(sortType) {
            window.syncDrawerSortTabs(sortType);
            var targetId = (sortType === 'cheapest') ? 'sortCheapest' : ((sortType === 'fastest') ? 'sortFastest' : 'sortBestValue');
            var targetBtn = document.getElementById(targetId);
            if (typeof setSortTab === 'function') {
                setSortTab(sortType, targetBtn);
            }
        };

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.key === 'Esc') {
                window.toggleMobileFilters(false);
            }
        });

        // Ensure robust event bindings
        function initMobileFilterDrawerEvents() {
            var triggerBtn = document.getElementById('btnMobileFilterTrigger');
            if (triggerBtn) {
                triggerBtn.onclick = function(e) {
                    if (e) e.preventDefault();
                    window.toggleMobileFilters(true);
                };
            }
            var backdrop = document.getElementById('mobileFilterBackdrop');
            if (backdrop) {
                backdrop.onclick = function(e) {
                    if (e) e.preventDefault();
                    window.toggleMobileFilters(false);
                };
            }
            var closeBtn = document.getElementById('mobileFilterCloseBtn');
            if (closeBtn) {
                closeBtn.onclick = function(e) {
                    if (e) e.preventDefault();
                    window.toggleMobileFilters(false);
                };
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initMobileFilterDrawerEvents);
        } else {
            initMobileFilterDrawerEvents();
        }
    })();
    </script>

    <!-- Mobile Filter Bar Trigger -->
    <div class="container mobile-filter-bar-wrap">
        <button type="button" class="btn-mobile-filter-trigger" id="btnMobileFilterTrigger" onclick="toggleMobileFilters(true);">
            <i class="fa-solid fa-sliders"></i> <span>Filters & Sort</span>
        </button>
    </div>
    <div class="mobile-filter-backdrop" id="mobileFilterBackdrop" onclick="toggleMobileFilters(false);"></div>

    <!-- Main Layout: Sidebar + Results -->
    <div class="container layout-grid <?php echo !empty($is_roundtrip) ? 'rt-layout-grid' : ''; ?>">
        
        <!-- Sidebar (Filters & Sort Drawer on Mobile / Desktop Left Sidebar) -->
        <aside class="filters-sidebar" id="filtersSidebar">
            <!-- Sidebar Header: Desktop Card Style / Mobile Nav Drawer Style -->
            <div class="filters-sidebar-header">
                <div class="filters-header-title-box">
                    <h3 class="filter-heading desktop-filter-title">Filters</h3>
                    <div class="mobile-filter-drawer-title">
                        <i class="fa-solid fa-sliders"></i>
                        <span>Filters & Sort</span>
                    </div>
                </div>
                <div class="filters-header-actions">
                    <button type="button" class="filter-reset-btn" id="resetAllFiltersBtn" onclick="resetAllFilters();" title="Reset All Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Reset All</span>
                    </button>
                    <button type="button" class="mobile-filter-close-btn" id="mobileFilterCloseBtn" onclick="toggleMobileFilters()" title="Close Filters" aria-label="Close Filters">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
            
            <?php
            $isPairedIntlRt = (!empty($is_roundtrip) && !empty($is_international) && !empty($paired_itineraries) && is_array($paired_itineraries));

            // Compute filter data from actual flights (Paired International RT or Onward sectors)
            $nonStopMin = PHP_INT_MAX; $oneStopMin = PHP_INT_MAX; $twoPlusMin = PHP_INT_MAX;
            $nonStopCount = 0; $oneStopCount = 0; $twoPlusCount = 0;
            $airlineData = array();
            $pricesAll = array();
            $connectingAirports = array();
            $refundableCount = 0;
            $nonRefundableCount = 0;

            if ($isPairedIntlRt) {
                $airlineMetaCatalog = (isset($this->benzyflightapi) && method_exists($this->benzyflightapi, 'getAirlineCatalog')) ? $this->benzyflightapi->getAirlineCatalog() : array();
                foreach ($paired_itineraries as $pCard) {
                    $p = (float)($pCard['pair_gross'] ?? 0);
                    if ($p <= 0) continue;
                    $pricesAll[] = $p;
                    $s = (int)($pCard['max_stops'] ?? ($pCard['stops'] ?? 0));
                    if ($s === 0) { $nonStopCount++; $nonStopMin = min($nonStopMin, $p); }
                    elseif ($s === 1) { $oneStopCount++; $oneStopMin = min($oneStopMin, $p); }
                    else { $twoPlusCount++; $twoPlusMin = min($twoPlusMin, $p); }

                    if (!empty($pCard['refundable'])) {
                        $refundableCount++;
                    } else {
                        $nonRefundableCount++;
                    }

                    $cardAirlines = array(
                        strtoupper($pCard['airline_code'] ?? '6E') => array('name' => $pCard['airline_name'] ?? '', 'logo' => $pCard['airline_logo'] ?? ''),
                        strtoupper($pCard['return_airline_code'] ?? ($pCard['airline_code'] ?? '6E')) => array('name' => $pCard['return_airline_name'] ?? '', 'logo' => $pCard['return_airline_logo'] ?? '')
                    );
                    foreach ($cardAirlines as $cCode => $cMeta) {
                        if ($cCode === '') continue;
                        $resolved = $resolveUiAirlineMeta($cCode, $cMeta['name'], $cMeta['logo']);
                        if (!isset($airlineData[$cCode])) {
                            $airlineData[$cCode] = array('name' => $resolved['name'], 'logo' => $resolved['logo'], 'count' => 0, 'min' => PHP_INT_MAX);
                        }
                        $airlineData[$cCode]['count']++;
                        $airlineData[$cCode]['min'] = min($airlineData[$cCode]['min'], $p);
                    }

                    if (!empty($pCard['all_vias']) && is_array($pCard['all_vias'])) {
                        foreach ($pCard['all_vias'] as $viaCode) {
                            $vc = strtoupper(trim((string)$viaCode));
                            if ($vc !== '') {
                                $connectingAirports[$vc] = ($connectingAirports[$vc] ?? 0) + 1;
                            }
                        }
                    }
                }
            } else {
                foreach ($onwardFlights as $flt) {
                    $p = (float)$flt['Price'];
                    if ($p <= 0) continue;
                    $pricesAll[] = $p;
                    $s = (int)$flt['Stops'];
                    $code = $flt['AirlineCode'];
                    
                    if ($s === 0) { $nonStopCount++; $nonStopMin = min($nonStopMin, $p); }
                    elseif ($s === 1) { $oneStopCount++; $oneStopMin = min($oneStopMin, $p); }
                    else { $twoPlusCount++; $twoPlusMin = min($twoPlusMin, $p); }
                    
                    if (!isset($airlineData[$code])) {
                        $airlineData[$code] = array('name' => $flt['AirlineName'], 'logo' => $flt['AirlineLogo'], 'count' => 0, 'min' => PHP_INT_MAX);
                    }
                    $airlineData[$code]['count']++;
                    $airlineData[$code]['min'] = min($airlineData[$code]['min'], $p);
                    
                    if (!empty($flt['Refundable'])) {
                        $refundableCount++;
                    } else {
                        $nonRefundableCount++;
                    }
                    
                    $via = !empty($flt['via']) ? strtoupper($flt['via']) : (!empty($flt['Via']) ? strtoupper($flt['Via']) : '');
                    if ($s > 0 && !empty($via)) {
                        $connectingAirports[$via] = ($connectingAirports[$via] ?? 0) + 1;
                    }
                }

                // Include Return-only airlines and return connecting hubs in Round-Trip sidebar filters
                if (!empty($is_roundtrip) && !empty($inboundFlights)) {
                    $returnOnlyAirlines = array();
                    foreach ($inboundFlights as $rFlt) {
                        $rp = (float)($rFlt['Price'] ?? 0);
                        if ($rp <= 0) continue;
                        $rCode = strtoupper($rFlt['AirlineCode'] ?? '6E');
                        $rStops = (int)($rFlt['Stops'] ?? 0);
                        if (!isset($airlineData[$rCode])) {
                            if (!isset($returnOnlyAirlines[$rCode])) {
                                $returnOnlyAirlines[$rCode] = array('name' => $rFlt['AirlineName'], 'logo' => $rFlt['AirlineLogo'], 'count' => 0, 'min' => PHP_INT_MAX);
                            }
                            $returnOnlyAirlines[$rCode]['count']++;
                            $returnOnlyAirlines[$rCode]['min'] = min($returnOnlyAirlines[$rCode]['min'], $rp);
                        }
                        $rVia = !empty($rFlt['via']) ? strtoupper($rFlt['via']) : (!empty($rFlt['Via']) ? strtoupper($rFlt['Via']) : '');
                        if ($rStops > 0 && !empty($rVia) && !isset($connectingAirports[$rVia])) {
                            $connectingAirports[$rVia] = 1;
                        }
                    }
                    foreach ($returnOnlyAirlines as $rCode => $rInfo) {
                        $airlineData[$rCode] = $rInfo;
                    }
                }
            }

            if (!empty($airlineData)) {
                uasort($airlineData, function($a, $b) {
                    return strcasecmp((string)($a['name'] ?? ''), (string)($b['name'] ?? ''));
                });
            }

            $minPrice = !empty($pricesAll) ? min($pricesAll) : 2500;
            $maxPrice = !empty($pricesAll) ? max($pricesAll) : 25000;
            if ($nonStopMin === PHP_INT_MAX) $nonStopMin = 0;
            if ($oneStopMin === PHP_INT_MAX) $oneStopMin = 0;
            if ($twoPlusMin === PHP_INT_MAX) $twoPlusMin = 0;
            $onePlusMin = $twoPlusMin > 0 ? $twoPlusMin : ($oneStopMin > 0 ? $oneStopMin : ($nonStopMin > 0 ? $nonStopMin : 18603));
            $onePlusCount = $twoPlusCount > 0 ? $twoPlusCount : $oneStopCount;

            // Prepare Connecting Airports dictionary
            $defaultHubs = array(
                'AMD' => 'Ahmedabad',
                'ATQ' => 'Amritsar',
                'BLR' => 'Bangalore',
                'BHO' => 'Bhopal',
                'BBI' => 'Bhubaneswar',
                'HYD' => 'Hyderabad',
                'GOX' => 'Goa (Mopa)',
                'JAI' => 'Jaipur',
                'LKO' => 'Lucknow',
                'CCU' => 'Kolkata',
                'MAA' => 'Chennai',
                'PNQ' => 'Pune',
                'COK' => 'Kochi',
                'PAT' => 'Patna',
                'NAG' => 'Nagpur',
                'IDR' => 'Indore',
                'SXR' => 'Srinagar'
            );
            $intlHubNames = array(
                'SHJ' => 'Sharjah',
                'DXB' => 'Dubai',
                'AUH' => 'Abu Dhabi',
                'BAH' => 'Bahrain',
                'DOH' => 'Doha',
                'MCT' => 'Muscat',
                'RUH' => 'Riyadh',
                'JED' => 'Jeddah',
                'KWI' => 'Kuwait',
                'CMB' => 'Colombo',
                'KUL' => 'Kuala Lumpur',
                'SIN' => 'Singapore',
                'BKK' => 'Bangkok',
                'IST' => 'Istanbul'
            );

            $connectingAirportsList = array();
            foreach ($connectingAirports as $cCode => $cCnt) {
                $cName = $airportCityMap[$cCode]['city'] ?? ($defaultHubs[$cCode] ?? ($intlHubNames[$cCode] ?? $cCode));
                $connectingAirportsList[$cCode] = array('name' => $cName, 'count' => $cCnt);
            }
            foreach ($defaultHubs as $cCode => $cName) {
                if (!isset($connectingAirportsList[$cCode])) {
                    $connectingAirportsList[$cCode] = array('name' => $cName, 'count' => 0);
                }
            }
            // Sort connecting airports by city name alphabetically
            uasort($connectingAirportsList, function($a, $b) {
                return strcmp($a['name'], $b['name']);
            });
            ?>
            
            <!-- Scrollable Content Body (Desktop card body / Mobile scrollable drawer body) -->
            <div class="filters-sidebar-content">
                <!-- Mobile Sort By (Visible only in mobile drawer mode) -->
                <div class="filter-section mobile-drawer-sort-section">
                    <h4 class="filter-title"><i class="fa-solid fa-arrow-down-short-wide" style="color: #0d3470; margin-right: 6px;"></i> Sort By</h4>
                    <div class="drawer-sort-grid">
                        <button type="button" class="drawer-sort-tab active" data-sort="cheapest" onclick="setDrawerSort('cheapest');">
                            <i class="fa-solid fa-money-bill-wave" style="color:#16a34a;"></i>
                            <span>Cheapest</span>
                        </button>
                        <button type="button" class="drawer-sort-tab" data-sort="fastest" onclick="setDrawerSort('fastest');">
                            <i class="fa-solid fa-stopwatch" style="color:#2563eb;"></i>
                            <span>Fastest</span>
                        </button>
                        <button type="button" class="drawer-sort-tab" data-sort="best_value" onclick="setDrawerSort('best_value');">
                            <i class="fa-regular fa-thumbs-up" style="color:#d97706;"></i>
                            <span>Best Value</span>
                        </button>
                    </div>
                </div>

                <!-- Stops (Screenshot 1: Non Stop, 1, 1+) -->
            <div class="filter-section">
                <h4 class="filter-title">Stops</h4>
                <div class="stops-grid-3">
                    <div class="stop-box" data-stop-filter="0" onclick="toggleStopFilter(this, '0');">
                        <span class="stop-name">Non Stop</span>
                        <span class="stop-price"><?php echo $nonStopMin > 0 ? ('₹ ' . number_format($nonStopMin)) : '--'; ?></span>
                    </div>
                    <div class="stop-box" data-stop-filter="1" onclick="toggleStopFilter(this, '1');">
                        <span class="stop-name">1</span>
                        <span class="stop-price"><?php echo $oneStopMin > 0 ? ('₹ ' . number_format($oneStopMin)) : '--'; ?></span>
                    </div>
                    <div class="stop-box" data-stop-filter="1+" onclick="toggleStopFilter(this, '1+');">
                        <span class="stop-name">1+</span>
                        <span class="stop-price"><?php echo $onePlusMin > 0 ? ('₹ ' . number_format($onePlusMin)) : '₹ 18,603'; ?></span>
                    </div>
                </div>
            </div>

            <!-- Fare Type -->
            <div class="filter-section">
                <h4 class="filter-title">Fare Type</h4>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label class="custom-checkbox" style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="checkbox" id="filterRefundable" onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                        <span style="font-size:13.5px; font-weight:700; color:#000000;">Refundable</span>
                        <span id="refCountBadge" style="margin-left: auto; font-size: 11px; color: #64748b; font-weight: 600;">(<?php echo $refundableCount; ?>)</span>
                    </label>
                    <label class="custom-checkbox" style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="checkbox" id="filterNonRefundable" onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                        <span style="font-size:13.5px; font-weight:700; color:#000000;">Non-Refundable</span>
                        <span id="nonRefCountBadge" style="margin-left: auto; font-size: 11px; color: #64748b; font-weight: 600;">(<?php echo $nonRefundableCount; ?>)</span>
                    </label>
                </div>
            </div>

            <!-- Departure Times -->
            <div class="filter-section">
                <h4 class="filter-title">Departure Times</h4>
                <p class="filter-subtitle" style="font-size:12.5px; font-weight:700; color:#000000; margin-bottom:10px;">From <?php echo htmlspecialchars($search_query['from_code']); ?></p>
                <div class="time-grid">
                    <div class="time-box" data-dep-slot="morning" onclick="toggleTimeSlot(this, 'dep');"><i class="fa-solid fa-sun"></i> 05am - 12pm</div>
                    <div class="time-box" data-dep-slot="afternoon" onclick="toggleTimeSlot(this, 'dep');"><i class="fa-solid fa-sun"></i> 12pm - 6pm</div>
                    <div class="time-box" data-dep-slot="evening" onclick="toggleTimeSlot(this, 'dep');"><i class="fa-solid fa-cloud-sun"></i> 6pm - 11pm</div>
                    <div class="time-box" data-dep-slot="night" onclick="toggleTimeSlot(this, 'dep');"><i class="fa-solid fa-moon"></i> 11pm - 05am</div>
                </div>
            </div>

            <!-- Arrival Times -->
            <div class="filter-section">
                <h4 class="filter-title">Arrival Times</h4>
                <p class="filter-subtitle" style="font-size:12.5px; font-weight:700; color:#000000; margin-bottom:10px;">At <?php echo htmlspecialchars($search_query['to_code']); ?></p>
                <div class="time-grid">
                    <div class="time-box" data-arr-slot="morning" onclick="toggleTimeSlot(this, 'arr');"><i class="fa-solid fa-sun"></i> 05am - 12pm</div>
                    <div class="time-box" data-arr-slot="afternoon" onclick="toggleTimeSlot(this, 'arr');"><i class="fa-solid fa-sun"></i> 12pm - 6pm</div>
                    <div class="time-box" data-arr-slot="evening" onclick="toggleTimeSlot(this, 'arr');"><i class="fa-solid fa-cloud-sun"></i> 6pm - 11pm</div>
                    <div class="time-box" data-arr-slot="night" onclick="toggleTimeSlot(this, 'arr');"><i class="fa-solid fa-moon"></i> 11pm - 05am</div>
                </div>
            </div>

            <!-- Airlines (Checkbox on Right, Unselected by Default) -->
            <div class="filter-section">
                <h4 class="filter-title">Airlines</h4>
                <?php if (!empty($isPairedIntlRt)): ?>
                <label class="custom-checkbox" style="display:flex; align-items:center; gap:9px; margin-bottom:12px; padding-bottom:10px; border-bottom:1px dashed #e2e8f0; cursor:pointer;">
                    <input type="checkbox" id="filterMultiAirline" checked onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                    <span style="font-size:13px; font-weight:700; color:#0f172a;">Show Multi-Airline Itineraries</span>
                </label>
                <?php endif; ?>
                <div id="airlineFilterList">
                    <?php foreach ($airlineData as $aCode => $aInfo): ?>
                    <label class="airline-filter-row" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:11px; cursor:pointer;">
                        <span class="airline-filter-info" style="display:flex; align-items:center; gap:10px;">
                            <img src="<?php echo htmlspecialchars($aInfo['logo']); ?>" alt="" class="airline-filter-logo" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($aInfo['name']); ?>&background=0d3470&color=fff';">
                            <span style="color:#000000; font-weight:700;"><?php echo htmlspecialchars($aInfo['name']); ?> (<?php echo $aInfo['count']; ?>)</span>
                        </span>
                        <span style="display:flex; align-items:center; gap:10px;">
                            <span class="airline-filter-price" style="color:#000000; font-weight:800;">₹ <?php echo number_format($aInfo['min']); ?></span>
                            <input type="checkbox" class="airline-checkbox" value="<?php echo htmlspecialchars($aCode); ?>" onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Price Range -->
            <div class="filter-section">
                <h4 class="filter-title">Price Range</h4>
                <div class="price-range-wrap">
                    <input type="range" id="priceRangeSlider" min="<?php echo floor($minPrice); ?>" max="<?php echo ceil($maxPrice); ?>" value="<?php echo ceil($maxPrice); ?>" class="price-slider" oninput="updatePriceSlider(this.value);" style="width: 100%; accent-color: #0d3470; cursor: pointer;">
                    <div class="price-range-labels" style="display:flex; justify-content:space-between; margin-top:8px; font-size:13px; font-weight:800; color:#000000;">
                        <span style="color:#000000; font-weight:800;">₹ <?php echo number_format(floor($minPrice)); ?></span>
                        <span id="priceRangeMax" style="color:#000000; font-weight:800;">₹ <?php echo number_format(ceil($maxPrice)); ?></span>
                    </div>
                </div>
            </div>

            <!-- Connecting Airports (Screenshot 1) -->
            <?php if (!empty($connectingAirportsList)): ?>
            <div class="filter-section" id="connectingAirportsSection">
                <h4 class="filter-title">Connecting Airports</h4>
                <div class="connecting-airports-list">
                    <?php 
                    $airIdx = 0;
                    foreach ($connectingAirportsList as $cCode => $cInfo): 
                        $airIdx++;
                        $isExtra = ($airIdx > 5);
                    ?>
                    <label class="custom-checkbox connect-airport-item <?php echo $isExtra ? 'extra-airport' : ''; ?>" style="display:<?php echo $isExtra ? 'none' : 'flex'; ?>; align-items:center; gap:10px; margin-bottom:9px; cursor:pointer;">
                        <input type="checkbox" class="connect-airport-cb" value="<?php echo htmlspecialchars($cCode); ?>" onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                        <span style="font-size:13.5px; font-weight:600; color:#1e293b;"><?php echo htmlspecialchars($cInfo['name']); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <?php if (count($connectingAirportsList) > 5): ?>
                <button type="button" class="btn-more-airports" id="toggleMoreAirportsBtn" onclick="toggleMoreAirports();" style="background:none; border:none; color:#2563eb; font-size:13px; font-weight:700; cursor:pointer; padding:4px 0; margin-top:2px;">
                    + <?php echo (count($connectingAirportsList) - 5); ?> Airports
                </button>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            </div><!-- /.filters-sidebar-content -->

            <!-- Mobile Sticky Footer Action Bar -->
            <div class="mobile-filter-drawer-footer">
                <button type="button" class="drawer-footer-reset-btn" onclick="resetAllFilters();">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </button>
                <button type="button" class="drawer-footer-apply-btn" onclick="toggleMobileFilters();">
                    <span>Apply Filters</span>
                    <i class="fa-solid fa-check" style="font-size: 13px;"></i>
                </button>
            </div>
        </aside>

        <!-- Right Side Results -->
        <div class="results-area">
            
            <?php if (empty($is_roundtrip)): ?>
            <!-- ========================================== -->
            <!-- ONE WAY FLIGHT RESULTS VIEW               -->
            <!-- ========================================== -->

            <!-- 7-Day Interactive Date Carousel -->
            <?php 
            $currDateTimestamp = strtotime($search_query['date']);
            if (!$currDateTimestamp) $currDateTimestamp = time();
            $baseMin = !empty($minPrice) ? $minPrice : 4999;
            $todayTimestamp = strtotime(date('Y-m-d'));
            $prevDateTimestamp = strtotime('-1 day', $currDateTimestamp);
            $nextDateTimestamp = strtotime('+1 day', $currDateTimestamp);
            $prevDateStr = date('Y-m-d', $prevDateTimestamp);
            $nextDateStr = date('Y-m-d', $nextDateTimestamp);
            $canGoPrev = ($prevDateTimestamp >= $todayTimestamp);
            ?>
            <div class="date-carousel-container">
                <button type="button" class="date-arrow-btn <?php echo !$canGoPrev ? 'disabled' : ''; ?>" 
                    <?php echo !$canGoPrev ? 'disabled' : ''; ?>
                    onclick="<?php echo $canGoPrev ? "navigateDate('{$prevDateStr}');" : "return false;"; ?>" 
                    title="<?php echo $canGoPrev ? 'Previous Day (' . date('d M', $prevDateTimestamp) . ')' : 'Cannot search past dates'; ?>">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div class="date-carousel-items" id="dateCarouselItems">
                    <?php 
                    for ($offset = -3; $offset <= 3; $offset++):
                        $dTime = strtotime("$offset days", $currDateTimestamp);
                        $dVal = date('Y-m-d', $dTime);
                        $dLabel = date('D, d M', $dTime);
                        $isCurr = ($offset === 0);
                        $isPast = ($dTime < $todayTimestamp);
                        // Show verified live fare only on the searched date (never synthetic +/- day estimates)
                        $dPrice = ($isCurr && $baseMin > 0) ? $baseMin : 0;
                    ?>
                    <div class="date-pill <?php echo $isCurr ? 'active' : ''; ?> <?php echo $isPast ? 'disabled-date' : ''; ?>" 
                        data-date="<?php echo $dVal; ?>" 
                        <?php if (!$isPast): ?>
                        onclick="navigateDate('<?php echo $dVal; ?>', this);" 
                        title="Search flights for <?php echo date('d M Y', $dTime); ?>"
                        <?php else: ?>
                        title="Past date not available"
                        <?php endif; ?>>
                        <span><?php echo $dLabel; ?></span>
                        <strong style="color: <?php echo $isCurr ? '#16a34a' : ($isPast ? '#94a3b8' : '#64748b'); ?>; font-size: <?php echo $dPrice > 0 ? '13px' : '11px'; ?>;"><?php echo $dPrice > 0 ? ('₹ ' . number_format($dPrice)) : ($isPast ? '—' : 'Check Fare'); ?></strong>
                    </div>
                    <?php endfor; ?>
                </div>
                <button type="button" class="date-arrow-btn" 
                    onclick="navigateDate('<?php echo $nextDateStr; ?>');" 
                    title="Next Day (<?php echo date('d M', $nextDateTimestamp); ?>)">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <!-- Dedicated Form for Clean Date Navigation -->
            <form id="dateCarouselForm" action="<?php echo site_url('flight/search'); ?>" method="POST" style="display: none;">
                <input type="hidden" name="tripType" value="<?php echo !empty($is_roundtrip) ? 'roundtrip' : 'oneway'; ?>">
                <input type="hidden" name="from_city" value="<?php echo htmlspecialchars($search_query['from']); ?>">
                <input type="hidden" name="to_city" value="<?php echo htmlspecialchars($search_query['to']); ?>">
                <input type="hidden" name="from_code" value="<?php echo htmlspecialchars($search_query['from_code']); ?>">
                <input type="hidden" name="to_code" value="<?php echo htmlspecialchars($search_query['to_code']); ?>">
                <input type="hidden" name="departure_date" id="carousel_departure_date" value="<?php echo htmlspecialchars($search_query['date']); ?>">
                <?php if (!empty($is_roundtrip) && !empty($search_query['return_date'])): ?>
                <input type="hidden" name="return_date" id="carousel_return_date" value="<?php echo htmlspecialchars($search_query['return_date']); ?>">
                <?php endif; ?>
                <input type="hidden" name="adults" value="<?php echo (int)($search_query['adults'] ?? 1); ?>">
                <input type="hidden" name="children" value="<?php echo (int)($search_query['children'] ?? 0); ?>">
                <input type="hidden" name="infants" value="<?php echo (int)($search_query['infants'] ?? 0); ?>">
                <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?>">
            </form>

            <!-- Date Search Loading Overlay -->
            <div id="dateLoadingOverlay">
                <div class="dlo-card">
                    <div class="dlo-plane-wrap">
                        <i class="fa-solid fa-plane"></i>
                    </div>
                    <div class="dlo-title" id="dloDateText">Finding flights...</div>
                    <div class="dlo-route"><?php echo htmlspecialchars($search_query['from_code']); ?> <i class="fa-solid fa-arrow-right" style="font-size: 11px; margin: 0 4px; color: #94a3b8;"></i> <?php echo htmlspecialchars($search_query['to_code']); ?></div>
                    <div class="dlo-bar-wrap">
                        <div class="dlo-bar"></div>
                    </div>
                </div>
            </div>

            <!-- Sorting Tabs -->
            <div class="sorting-bar">
                <div class="sort-tabs">
                    <button type="button" class="sort-tab" id="sortBestValue" onclick="setSortTab('best_value', this);">
                        <i class="fa-regular fa-thumbs-up" style="color:#d97706;"></i> Best Value
                    </button>
                    <button type="button" class="sort-tab active" id="sortCheapest" onclick="setSortTab('cheapest', this);">
                        <i class="fa-solid fa-money-bill-wave" style="color:#16a34a;"></i> Cheapest
                    </button>
                    <button type="button" class="sort-tab" id="sortFastest" onclick="setSortTab('fastest', this);">
                        <i class="fa-solid fa-stopwatch" style="color:#2563eb;"></i> Fastest
                    </button>
                </div>
                <div class="sort-right">
                    <span class="flight-count" id="flightCountBadge" style="font-size:13px; font-weight:700; color:#475569; background:#fff; padding:6px 14px; border-radius:20px; border:1px solid #e2e8f0;">
                        Showing <?php echo count($onwardFlights); ?> flights
                    </span>
                </div>
            </div>

            <!-- Flights List Container -->
            <div class="flights-list" id="flightListContainer">
                <?php 
                if (!empty($onwardFlights)) {
                    foreach ($onwardFlights as $idx => $f) {
                        // Parse Departure Time Slot
                        $depHour = (int)substr($f['DepartureTime'], 0, 2);
                        $depSlot = 'night';
                        if ($depHour >= 5 && $depHour < 12) $depSlot = 'morning';
                        elseif ($depHour >= 12 && $depHour < 18) $depSlot = 'afternoon';
                        elseif ($depHour >= 18 && $depHour < 23) $depSlot = 'evening';

                        // Parse Arrival Time Slot
                        $arrHour = (int)substr($f['ArrivalTime'], 0, 2);
                        $arrSlot = 'night';
                        if ($arrHour >= 5 && $arrHour < 12) $arrSlot = 'morning';
                        elseif ($arrHour >= 12 && $arrHour < 18) $arrSlot = 'afternoon';
                        elseif ($arrHour >= 18 && $arrHour < 23) $arrSlot = 'evening';

                        // Parse Duration in Minutes
                        $durStr = $f['Duration'] ?? '2h 15m';
                        preg_match('/(?:(\d+)\s*h)?\s*(?:(\d+)\s*m)?/i', $durStr, $durMatches);
                        $durMins = ((int)($durMatches[1] ?? 0) * 60) + (int)($durMatches[2] ?? 0);
                        if ($durMins <= 0) $durMins = 135;

                        $owStops = (int)$f['Stops'];
                        $owPrice = (float)$f['Price'];
                        if ($owPrice <= 0) continue;
                        $owVia = !empty($f['via']) ? strtoupper($f['via']) : (!empty($f['Via']) ? strtoupper($f['Via']) : '');
                        $owRefundable = !empty($f['Refundable']) ? '1' : '0';
                        $airlineCode = strtoupper($f['AirlineCode'] ?? '6E');

                        // Best value composite score
                        $bestValueScore = $owPrice + ($durMins * 8) + ($owStops * 1200);

                        // Airport & City Names for details
                        $fromCity = $airportCityMap[$search_query['from_code']]['city'] ?? $search_query['from_code'];
                        $toCity = $airportCityMap[$search_query['to_code']]['city'] ?? $search_query['to_code'];
                        $fromAirportName = $airportCityMap[$search_query['from_code']]['name'] ?? ($search_query['from_code'] . ' Airport');
                        $toAirportName = $airportCityMap[$search_query['to_code']]['name'] ?? ($search_query['to_code'] . ' Airport');
                        $depTerminal = !empty($f['DepartureTerminal']) ? $f['DepartureTerminal'] : '';
                        $arrTerminal = !empty($f['ArrivalTerminal']) ? $f['ArrivalTerminal'] : '';

                        $viaCity = !empty($owVia) ? ($airportCityMap[$owVia]['city'] ?? $owVia) : '';
                        $viaAirportName = !empty($owVia) ? ($airportCityMap[$owVia]['name'] ?? ($owVia . ' Airport')) : '';

                        // Date calculations
                        $depTimestamp = strtotime(!empty($f['DepartureDate']) ? $f['DepartureDate'] : $search_query['date']);
                        if (!$depTimestamp) $depTimestamp = time();
                        $depDateFormatted = date('D, d M y', $depTimestamp);
                        $routeDateFormatted = date('d M', $depTimestamp);
                        $isNextDay = ($arrHour < $depHour);
                        $arrTimestamp = $isNextDay ? strtotime('+1 day', $depTimestamp) : $depTimestamp;
                        $arrDateFormatted = date('D, d M y', $arrTimestamp);

                        // Card TUI
                        $cardTui = (!empty($f['ResultID']) && strpos($f['ResultID'], 'FL_') !== 0) ? $f['ResultID'] : (!empty($search_tui) ? $search_tui : ($search_query['tui'] ?? $f['ResultID']));

                        // Dynamic Airline-Specific Initial Breakdown & Rules (Matching live Akbar Travels GDS profiles)
                        $airlineTaxes = array();
                        $changeTabTitle = ($airlineCode === 'AI') ? 'CHANGES/REISSUE' : 'CHANGE FEE';
                        $cancelTabTitle = ($airlineCode === 'AI') ? 'CANCEL PENALTY' : 'CANCELLATION FEE';
                        $airlineAtoRows = array(
                            array('desc' => 'Re Schedule', 'amount' => '₹ 300'),
                            array('desc' => 'Cancellation', 'amount' => '₹ 300')
                        );

                        switch ($airlineCode) {
                            case 'AI': // Air India (Screenshot 1)
                                $fBaseFare = round($owPrice * 0.725);
                                $fTaxes = max(0, $owPrice - $fBaseFare);
                                $taxFuel = 549;
                                $taxUdf = 207;
                                $taxSt = 25; // Service Tax specific to Air India
                                $taxK3 = round(max(0, $fTaxes - ($taxFuel + $taxUdf + $taxSt)) * 0.72);
                                $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxSt + $taxK3));

                                $airlineTaxes = array(
                                    array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                                    array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                                    array('name' => 'K3 Tax', 'amount' => $taxK3),
                                    array('name' => 'Service Tax', 'amount' => $taxSt),
                                    array('name' => 'Airline Misc', 'amount' => $taxMisc)
                                );
                                $airlineChangeRows = array(
                                    array('desc' => 'Before', 'amount' => '₹ 3500'),
                                    array('desc' => 'After', 'amount' => 'Non Changeable')
                                );
                                $airlineCancelRows = array(
                                    array('desc' => 'Before', 'amount' => '₹ 4500'),
                                    array('desc' => 'After', 'amount' => 'Non Refundable')
                                );
                                break;

                            case 'IX': // Air India Express (Screenshot 2)
                                $fBaseFare = round($owPrice * 0.694);
                                $fTaxes = max(0, $owPrice - $fBaseFare);
                                $taxFuel = 549;
                                $taxMisc = max(0, $fTaxes - $taxFuel);

                                $airlineTaxes = array(
                                    array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                                    array('name' => 'Airline Misc', 'amount' => $taxMisc)
                                );
                                $airlineChangeRows = array(
                                    array('desc' => '0 HRS - 24 HRS To Departure', 'amount' => 'Not-Permitted'),
                                    array('desc' => '24 HRS - 999 Days To Departure', 'amount' => '₹ 3000'),
                                    array('desc' => '0 HRS - 24 HRS To Departure', 'amount' => 'Not Permitted'),
                                    array('desc' => '1 Days - 3 Days To Departure', 'amount' => '₹ 4000'),
                                    array('desc' => '4 Days - 999 Days To Departure', 'amount' => '₹ 6000')
                                );
                                $airlineCancelRows = array(
                                    array('desc' => '0 HRS - 24 HRS To Departure', 'amount' => 'Non-Refundable'),
                                    array('desc' => '24 HRS - 999 Days To Departure', 'amount' => '₹ 3500')
                                );
                                break;

                            case 'SG': // SpiceJet (Screenshot 3)
                                $fBaseFare = round($owPrice * 0.745);
                                $fTaxes = max(0, $owPrice - $fBaseFare);
                                $taxFuel = 599;
                                $taxUdf = 207;
                                $taxK3 = round($fTaxes * 0.1701);
                                $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxK3));

                                $airlineTaxes = array(
                                    array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                                    array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                                    array('name' => 'K3 Tax', 'amount' => $taxK3),
                                    array('name' => 'Airline Misc', 'amount' => $taxMisc)
                                );
                                $airlineChangeRows = array(
                                    array('desc' => 'Re Issue', 'amount' => 'Non-Changeable'),
                                    array('desc' => '0 HRS - 4 HRS To Departure', 'amount' => 'Non changeaeble'),
                                    array('desc' => '4 HRS - 4 Days To Departure', 'amount' => '₹ 3899'),
                                    array('desc' => '4 Days - 999 Days To Departure', 'amount' => '₹ 3899')
                                );
                                $airlineCancelRows = array(
                                    array('desc' => 'Cancellation', 'amount' => 'Non-Refundable'),
                                    array('desc' => '0 HRS - 24 HRS To Departure', 'amount' => 'Non refundable'),
                                    array('desc' => '24 HRS - 4 Days To Departure', 'amount' => '₹ 5500'),
                                    array('desc' => '4 Days - 999 Days To Departure', 'amount' => '₹ 5000')
                                );
                                break;

                            case 'QP': // Akasa Air (Screenshot 4)
                                $fBaseFare = round($owPrice * 0.825);
                                $fTaxes = max(0, $owPrice - $fBaseFare);
                                $taxFuel = round($fTaxes * 0.386);
                                $taxUdf = round($fTaxes * 0.133);
                                $taxK3 = round($fTaxes * 0.170);
                                $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxK3));

                                $airlineTaxes = array(
                                    array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                                    array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                                    array('name' => 'K3 Tax', 'amount' => $taxK3),
                                    array('name' => 'Airline Misc', 'amount' => $taxMisc)
                                );
                                $airlineChangeRows = array(
                                    array('desc' => 'Re Issue', 'amount' => 'Non-Changeable'),
                                    array('desc' => '0 HRS - 4 HRS To Departure', 'amount' => 'Non changeaeble'),
                                    array('desc' => '4 HRS - 4 Days To Departure', 'amount' => '₹ 3250'),
                                    array('desc' => '4 Days - 999 Days To Departure', 'amount' => '₹ 2750')
                                );
                                $airlineCancelRows = array(
                                    array('desc' => 'Cancellation', 'amount' => 'Non-Refundable'),
                                    array('desc' => '0 HRS - 24 HRS To Departure', 'amount' => 'Non-Refundable'),
                                    array('desc' => '24 HRS - 4 Days To Departure', 'amount' => '₹ 5250'),
                                    array('desc' => '4 Days - 999 Days To Departure', 'amount' => '₹ 4750')
                                );
                                break;

                            case '6E': // IndiGo
                            default:
                                $fBaseFare = round($owPrice * 0.788);
                                $fTaxes = max(0, $owPrice - $fBaseFare);
                                $taxFuel = 549;
                                $taxUdf = round($fTaxes * 0.1334);
                                $taxK3 = round($fTaxes * 0.1701);
                                $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxK3));

                                $airlineTaxes = array(
                                    array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                                    array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                                    array('name' => 'K3 Tax', 'amount' => $taxK3),
                                    array('name' => 'Airline Misc', 'amount' => $taxMisc)
                                );
                                $airlineChangeRows = array(
                                    array('desc' => '0 Days - 24 HRS To Departure', 'amount' => 'Not-Permitted'),
                                    array('desc' => '24 HRS - 4 Days To Departure', 'amount' => '₹ 4999'),
                                    array('desc' => '4 Days - 999 Days To Departure', 'amount' => '₹ 3999')
                                );
                                $airlineCancelRows = array(
                                    array('desc' => '0 Days - 24 HRS To Departure', 'amount' => 'Non-Refundable'),
                                    array('desc' => '24 HRS - 4 Days To Departure', 'amount' => '₹ 5499'),
                                    array('desc' => '4 Days - 999 Days To Departure', 'amount' => '₹ 4499')
                                );
                                break;
                        }

                        $strikePrice = round($owPrice * 1.003 + 18);
                        $discountAmt = $strikePrice - $owPrice;
                        if ($discountAmt <= 0) $discountAmt = 18;
                        $aircraftType = !empty($f['Aircraft']) ? $f['Aircraft'] : ($airlineCode === 'SG' ? 'BOEING' : 'AIRBUS A320');
                ?>
                <div class="f-card" 
                     id="flight_card_<?php echo $idx; ?>"
                     data-card-idx="<?php echo $idx; ?>"
                     data-airline="<?php echo htmlspecialchars($airlineCode); ?>" 
                     data-stops="<?php echo $owStops; ?>" 
                     data-price="<?php echo $owPrice; ?>" 
                     data-depslot="<?php echo $depSlot; ?>" 
                     data-arrslot="<?php echo $arrSlot; ?>" 
                     data-duration-mins="<?php echo $durMins; ?>" 
                     data-refundable="<?php echo $owRefundable; ?>" 
                     data-via="<?php echo htmlspecialchars($owVia); ?>"
                     data-score="<?php echo $bestValueScore; ?>"
                     data-tui="<?php echo htmlspecialchars($cardTui); ?>"
                     data-fn="<?php echo htmlspecialchars($f['FlightNumber']); ?>"
                     data-from="<?php echo htmlspecialchars($search_query['from_code']); ?>"
                     data-to="<?php echo htmlspecialchars($search_query['to_code']); ?>"
                     data-index="<?php echo htmlspecialchars($f['FlightIndex'] ?? $airlineCode . '|1'); ?>">
                    
                    <?php if (!empty($is_multicity)): ?>
                        <?php
                        $airportNamesMap = array(
                            'DEL' => 'Delhi (DEL)', 'BOM' => 'Mumbai (BOM)', 'BLR' => 'Bengaluru (BLR)',
                            'MAA' => 'Chennai (MAA)', 'HYD' => 'Hyderabad (HYD)', 'CCU' => 'Kolkata (CCU)',
                            'GOI' => 'Goa (GOI)', 'GOX' => 'Goa (GOX)', 'COK' => 'Kochi (COK)',
                            'AMD' => 'Ahmedabad (AMD)', 'PNQ' => 'Pune (PNQ)', 'JAI' => 'Jaipur (JAI)',
                            'DXB' => 'Dubai (DXB)', 'DMM' => 'Dammam (DMM)', 'SIN' => 'Singapore (SIN)',
                            'BKK' => 'Bangkok (BKK)', 'LHR' => 'London (LHR)'
                        );

                        $mcTrips = array();
                        $fSegments = !empty($f['segments']) ? $f['segments'] : (!empty($f['Segments']) ? $f['Segments'] : array());

                        if (!empty($fSegments) && is_array($fSegments)) {
                            foreach ($fSegments as $sIdx => $seg) {
                                $sFlight = !empty($seg['Flight']) ? $seg['Flight'] : $seg;
                                $segVac = !empty($sFlight['VAC']) ? strtoupper($sFlight['VAC']) : (!empty($sFlight['AirlineCode']) ? strtoupper($sFlight['AirlineCode']) : $airlineCode);
                                $segLogo = isset($airlineMap[$segVac]) ? $airlineMap[$segVac]['logo'] : (isset($airlineMap[$airlineCode]) ? $airlineMap[$airlineCode]['logo'] : $f['AirlineLogo']);
                                $segName = !empty($sFlight['Airline']) ? explode('|', $sFlight['Airline'])[0] : (!empty($airlineMap[$segVac]['name']) ? $airlineMap[$segVac]['name'] : ($sFlight['AirlineName'] ?? $f['AirlineName']));
                                $rawFn = !empty($sFlight['FlightNo']) ? trim($sFlight['FlightNo']) : '';
                                $segFn = !empty($rawFn) ? (strpos($rawFn, $segVac) === 0 ? $rawFn : ($segVac . '-' . $rawFn)) : ($sFlight['FlightNumber'] ?? $f['FlightNumber']);
                                $segFrom = !empty($sFlight['DepartureCode']) ? strtoupper($sFlight['DepartureCode']) : (!empty($sFlight['From']) ? strtoupper($sFlight['From']) : '');
                                $segTo = !empty($sFlight['ArrivalCode']) ? strtoupper($sFlight['ArrivalCode']) : (!empty($sFlight['To']) ? strtoupper($sFlight['To']) : '');
                                $segDepTime = !empty($sFlight['DepartureTime']) ? date('H:i', strtotime($sFlight['DepartureTime'])) : (!empty($sFlight['departure_time']) ? $sFlight['departure_time'] : '');
                                $segArrTime = !empty($sFlight['ArrivalTime']) ? date('H:i', strtotime($sFlight['ArrivalTime'])) : (!empty($sFlight['arrival_time']) ? $sFlight['arrival_time'] : '');
                                $segDepDate = !empty($sFlight['DepartureTime']) ? date('d M, D', strtotime($sFlight['DepartureTime'])) : (!empty($search_query['multi_legs'][$sIdx]['date']) ? date('d M, D', strtotime($search_query['multi_legs'][$sIdx]['date'])) : '');
                                $segDur = !empty($sFlight['Duration']) ? trim($sFlight['Duration']) : '—';
                                $segFromName = !empty($sFlight['DepAirportName']) ? (explode('|', $sFlight['DepAirportName'])[1] ?? explode('|', $sFlight['DepAirportName'])[0]) : ($airportNamesMap[$segFrom] ?? $segFrom);
                                $segToName = !empty($sFlight['ArrAirportName']) ? (explode('|', $sFlight['ArrAirportName'])[1] ?? explode('|', $sFlight['ArrAirportName'])[0]) : ($airportNamesMap[$segTo] ?? $segTo);
                                $segOperated = !empty($sFlight['OAC']) && $sFlight['OAC'] !== $segVac && isset($airlineMap[$sFlight['OAC']]) ? ('Operated by: ' . $airlineMap[$sFlight['OAC']]['name']) : '';

                                $segNextDay = false;
                                if (!empty($sFlight['DepartureTime']) && !empty($sFlight['ArrivalTime'])) {
                                    $segNextDay = (date('Y-m-d', strtotime($sFlight['ArrivalTime'])) > date('Y-m-d', strtotime($sFlight['DepartureTime'])));
                                }

                                $segCheckin = !empty($sFlight['Baggage']) ? $sFlight['Baggage'] : (!empty($seg['Baggage']) ? $seg['Baggage'] : (!empty($f['Baggage']) ? $f['Baggage'] : ''));
                                if (stripos($segCheckin, 'Adult') === false) $segCheckin .= ' (Adult)';
                                $segCabin = !empty($sFlight['CabinBaggage']) ? $sFlight['CabinBaggage'] : '7Kg (Adult)';
                                if (stripos($segCabin, 'Adult') === false) $segCabin .= ' (Adult)';
                                $segRawDate = !empty($sFlight['DepartureTime']) ? date('Y-m-d', strtotime($sFlight['DepartureTime'])) : (!empty($search_query['multi_legs'][$sIdx]['date']) ? $search_query['multi_legs'][$sIdx]['date'] : '');

                                $mcTrips[] = array(
                                    'trip_num' => $sIdx + 1,
                                    'from_code' => $segFrom,
                                    'to_code' => $segTo,
                                    'from_name' => $segFromName . ' (' . $segFrom . ')',
                                    'to_name' => $segToName . ' (' . $segTo . ')',
                                    'date_str' => $segDepDate,
                                    'raw_date' => $segRawDate,
                                    'logo' => $segLogo,
                                    'airline_name' => $segName,
                                    'airline_code' => $segVac,
                                    'flight_no' => $segFn,
                                    'operated_by' => $segOperated,
                                    'dep_time' => $segDepTime,
                                    'arr_time' => $segArrTime,
                                    'duration' => $segDur,
                                    'stops_text' => 'Non Stop',
                                    'is_next_day' => $segNextDay,
                                    'checkin_baggage' => $segCheckin,
                                    'cabin_baggage' => $segCabin
                                );
                            }
                        } else {
                            if (!empty($search_query['multi_legs']) && is_array($search_query['multi_legs'])) {
                                foreach ($search_query['multi_legs'] as $sIdx => $leg) {
                                    $lFrom = !empty($leg['from']) ? $leg['from'] : (!empty($leg['From']) ? $leg['From'] : 'DEL');
                                    $lTo = !empty($leg['to']) ? $leg['to'] : (!empty($leg['To']) ? $leg['To'] : 'BOM');
                                    $lDate = !empty($leg['date']) ? $leg['date'] : (!empty($leg['OnwardDate']) ? $leg['OnwardDate'] : '');
                                    $lFromName = !empty($leg['from_raw']) ? explode('(', $leg['from_raw'])[0] : ($airportNamesMap[$lFrom] ?? $lFrom);
                                    $lToName = !empty($leg['to_raw']) ? explode('(', $leg['to_raw'])[0] : ($airportNamesMap[$lTo] ?? $lTo);

                                    $segCheckin = !empty($f['Baggage']) ? $f['Baggage'] : '15Kg (Adult)';
                                    if (stripos($segCheckin, 'Adult') === false) $segCheckin .= ' (Adult)';
                                    $segCabin = '7Kg (Adult)';

                                    $mcTrips[] = array(
                                        'trip_num' => $sIdx + 1,
                                        'from_code' => $lFrom,
                                        'to_code' => $lTo,
                                        'from_name' => trim($lFromName) . ' (' . $lFrom . ')',
                                        'to_name' => trim($lToName) . ' (' . $lTo . ')',
                                        'date_str' => !empty($lDate) ? date('d M, D', strtotime($lDate)) : '',
                                        'raw_date' => !empty($lDate) ? date('Y-m-d', strtotime($lDate)) : '',
                                        'logo' => $f['AirlineLogo'],
                                        'airline_name' => $f['AirlineName'],
                                        'airline_code' => $airlineCode,
                                        'flight_no' => $f['FlightNumber'],
                                        'operated_by' => '',
                                        'dep_time' => $f['DepartureTime'],
                                        'arr_time' => $f['ArrivalTime'],
                                        'duration' => $f['Duration'],
                                        'stops_text' => ($owStops == 0) ? 'Non Stop' : ($owStops . ' Stop'),
                                        'is_next_day' => $isNextDay,
                                        'checkin_baggage' => $segCheckin,
                                        'cabin_baggage' => $segCabin
                                    );
                                }
                            }
                        }

                        $participatingAirlines = array();
                        foreach ($mcTrips as $t) {
                            $c = $t['airline_code'];
                            if (!isset($participatingAirlines[$c])) {
                                $participatingAirlines[$c] = array(
                                    'code' => $c,
                                    'name' => $t['airline_name'],
                                    'logo' => $t['logo']
                                );
                            }
                        }
                        if (empty($participatingAirlines)) {
                            $participatingAirlines[$airlineCode] = array(
                                'code' => $airlineCode,
                                'name' => $f['AirlineName'],
                                'logo' => $f['AirlineLogo']
                            );
                        }
                        $cardTui = (!empty($f['ResultID']) && strpos($f['ResultID'], 'FL_') !== 0) ? $f['ResultID'] : (!empty($search_tui) ? $search_tui : ($search_query['tui'] ?? $f['ResultID']));
                        ?>
                        <!-- MULTI-CITY CARD HEADER (Akbar Travels Screenshot 2) -->
                        <div class="mc-card-top" style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; border-bottom:1px solid #e2e8f0; background:#fff; border-radius:12px 12px 0 0;">
                            <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
                                <?php foreach ($participatingAirlines as $pAirline): ?>
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <img src="<?php echo htmlspecialchars($pAirline['logo']); ?>" alt="" style="height:28px; width:28px; object-fit:contain;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($pAirline['name']); ?>&background=0d3470&color=fff';">
                                    <span style="font-weight:700; color:#0f172a; font-size:14px;"><?php echo htmlspecialchars($pAirline['name']); ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <div style="display:flex; align-items:center; gap:24px;">
                                <div style="text-align:right;">
                                    <div style="font-size:12px; color:#ef4444; text-decoration:line-through; font-weight:600; line-height:1.2;">₹ <?php echo number_format($strikePrice); ?></div>
                                    <strong style="font-size:22px; color:#0f172a; display:block; line-height:1.2;">₹ <?php echo number_format($owPrice); ?></strong>
                                    <div style="font-size:11px; color:#16a34a; font-weight:700; margin-top:2px;">Extra ₹ <?php echo number_format($discountAmt); ?> Off</div>
                                </div>
                                <div style="display:flex; flex-direction:column; align-items:flex-end;">
                                    <form action="<?php echo site_url('flight/review'); ?>" method="POST" style="margin:0;">
                                        <input type="hidden" name="tripType" value="multicity">
                                        <input type="hidden" name="is_multicity" value="1">
                                        <input type="hidden" name="multi_trips_json" value="<?php echo htmlspecialchars(json_encode($mcTrips)); ?>">
                                        <input type="hidden" name="multi_legs_json" value="<?php echo htmlspecialchars(json_encode($search_query['multi_legs'] ?? [])); ?>">
                                        <input type="hidden" name="from_city" value="<?php echo htmlspecialchars($search_query['from'] ?? ''); ?>">
                                        <input type="hidden" name="to_city" value="<?php echo htmlspecialchars($search_query['to'] ?? ''); ?>">
                                        <input type="hidden" name="flight_id" value="<?php echo htmlspecialchars($cardTui); ?>">
                                        <input type="hidden" name="tui" value="<?php echo htmlspecialchars($cardTui); ?>">
                                        <input type="hidden" name="discount_amount" value="<?php echo htmlspecialchars($discountAmt); ?>">
                                        <input type="hidden" name="airline_name" value="<?php echo htmlspecialchars($f['AirlineName']); ?>">
                                        <input type="hidden" name="airline_logo" value="<?php echo htmlspecialchars($f['AirlineLogo']); ?>">
                                        <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($f['FlightNumber']); ?>">
                                        <input type="hidden" name="flight_index" value="<?php echo htmlspecialchars($f['FlightIndex'] ?? $airlineCode . '|1'); ?>">
                                        <input type="hidden" name="from_code" value="<?php echo htmlspecialchars($search_query['from_code']); ?>">
                                        <input type="hidden" name="to_code" value="<?php echo htmlspecialchars($search_query['to_code']); ?>">
                                        <input type="hidden" name="departure_time" value="<?php echo htmlspecialchars($f['DepartureTime']); ?>">
                                        <input type="hidden" name="arrival_time" value="<?php echo htmlspecialchars($f['ArrivalTime']); ?>">
                                        <input type="hidden" name="duration" value="<?php echo htmlspecialchars($f['Duration']); ?>">
                                        <input type="hidden" name="stops" value="<?php echo htmlspecialchars($f['Stops'] ?? 0); ?>">
                                        <input type="hidden" name="via" value="<?php echo htmlspecialchars(!empty($f['via']) ? $f['via'] : (!empty($f['Via']) ? $f['Via'] : '')); ?>">
                                        <input type="hidden" name="departure_date" value="<?php echo htmlspecialchars($search_query['date']); ?>">
                                        <input type="hidden" name="price" value="<?php echo htmlspecialchars($f['Price']); ?>">
                                        <input type="hidden" name="adults" value="<?php echo htmlspecialchars($search_query['adults'] ?? 1); ?>">
                                        <input type="hidden" name="children" value="<?php echo htmlspecialchars($search_query['children'] ?? 0); ?>">
                                        <input type="hidden" name="infants" value="<?php echo htmlspecialchars($search_query['infants'] ?? 0); ?>">
                                        <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?>">
                                        <input type="hidden" name="flight_type" value="<?php echo (!empty($is_international) || ($flight_type ?? '') === 'I') ? 'I' : 'D'; ?>">
                                        <input type="hidden" name="is_international" value="<?php echo (!empty($is_international) || ($flight_type ?? '') === 'I') ? '1' : '0'; ?>">
                                        <input type="hidden" name="refundable" value="<?php echo !empty($f['Refundable']) ? '1' : '0'; ?>">
                                        <input type="hidden" name="is_refundable" value="<?php echo !empty($f['Refundable']) ? '1' : '0'; ?>">
                                        <button type="submit" class="f-book-btn" style="background:#ef4444; color:#fff; border:none; padding:10px 24px; border-radius:6px; font-weight:700; font-size:14px; cursor:pointer;">Book Now</button>
                                    </form>
                                    <div style="display:flex; align-items:center; gap:8px; margin-top:5px;">
                                        <button type="button" class="btn-details-toggle" id="btn_toggle_<?php echo $idx; ?>" onclick="toggleFlightDetails('details_drawer_<?php echo $idx; ?>', this);" style="background:none; border:none; color:#0284c7; font-size:12px; font-weight:700; cursor:pointer; padding:0;">+ Details</button>
                                        <span class="badge-refundable-r" style="color:<?php echo !empty($f['Refundable']) ? '#16a34a' : '#ea580c'; ?>; font-weight:800; font-size:12px;">
                                            <?php echo !empty($f['Refundable']) ? 'R' : 'N'; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- MULTI-CITY SECTOR PANELS (Akbar Travels Screenshot 2) -->
                        <div class="mc-sectors-body" style="background:#fff;">
                            <?php foreach ($mcTrips as $trip): ?>
                            <div class="mc-trip-panel" style="border-bottom:1px solid #f1f5f9;">
                                <div class="mc-trip-header" style="background: linear-gradient(90deg, #e0f2fe 0%, #f0f9ff 100%); padding: 8px 20px; font-size: 13px; font-weight: 700; color: #0284c7;">
                                    Trip <?php echo $trip['trip_num']; ?>: <?php echo htmlspecialchars($trip['from_name']); ?> to <?php echo htmlspecialchars($trip['to_name']); ?> <?php if (!empty($trip['date_str'])): ?>| <?php echo htmlspecialchars($trip['date_str']); ?><?php endif; ?>
                                </div>
                                <div class="mc-flight-row" style="display: flex; align-items: center; padding: 14px 20px; gap: 20px;">
                                    <div style="color: #ef4444; font-size: 16px;">
                                        <i class="fa-solid fa-circle-dot"></i>
                                    </div>
                                    <div style="width: 36px; height: 36px; flex-shrink: 0;">
                                        <img src="<?php echo htmlspecialchars($trip['logo']); ?>" alt="" style="width: 100%; height: 100%; object-fit: contain;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($trip['airline_name']); ?>&background=0d3470&color=fff';">
                                    </div>
                                    <div style="min-width: 140px;">
                                        <strong style="display: block; font-size: 14px; color: #0f172a;"><?php echo htmlspecialchars($trip['airline_name']); ?></strong>
                                        <span style="font-size: 12px; color: #64748b; font-weight: 600;"><?php echo htmlspecialchars($trip['flight_no']); ?></span>
                                        <?php if (!empty($trip['operated_by'])): ?>
                                            <div style="font-size: 11px; color: #94a3b8;"><?php echo htmlspecialchars($trip['operated_by']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div style="min-width: 110px;">
                                        <strong style="display: block; font-size: 18px; color: #0f172a; font-weight: 800;"><?php echo htmlspecialchars($trip['dep_time']); ?></strong>
                                        <span style="font-size: 12px; color: #64748b;"><?php echo htmlspecialchars($trip['from_code']); ?></span>
                                    </div>
                                    <div style="flex: 1; max-width: 160px; text-align: center;">
                                        <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;"><?php echo htmlspecialchars($trip['duration']); ?></span>
                                        <div style="position: relative; height: 2px; background: #cbd5e1; margin: 6px 0;">
                                            <i class="fa-solid fa-plane" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #0284c7; background: #fff; padding: 0 4px; font-size: 11px;"></i>
                                        </div>
                                        <span style="font-size: 11px; color: #16a34a; font-weight: 700;"><?php echo htmlspecialchars($trip['stops_text']); ?></span>
                                    </div>
                                    <div style="min-width: 110px;">
                                        <strong style="display: block; font-size: 18px; color: #0f172a; font-weight: 800;"><?php echo htmlspecialchars($trip['arr_time']); ?></strong>
                                        <span style="font-size: 12px; color: #64748b;">
                                            <?php echo htmlspecialchars($trip['to_code']); ?>
                                            <?php if (!empty($trip['is_next_day'])): ?>
                                                <small style="color: #ef4444; font-size: 10px; font-weight: 700; display: block;">Next Day</small>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                    <div class="f-card-main">
                        <div class="f-airline">
                            <div class="f-logo">
                                <img src="<?php echo htmlspecialchars($f['AirlineLogo']); ?>" alt="logo" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($f['AirlineName']); ?>&background=0d3470&color=fff';">
                            </div>
                            <div class="f-name">
                                <strong><?php echo htmlspecialchars($f['AirlineName']); ?></strong>
                                <span><?php echo htmlspecialchars($f['FlightNumber']); ?></span>
                            </div>
                        </div>
                        
                        <div class="f-time-block">
                            <div class="f-time-left">
                                <strong class="f-time"><?php echo htmlspecialchars($f['DepartureTime']); ?></strong>
                                <span class="f-city"><?php echo htmlspecialchars($fromCity); ?></span>
                            </div>
                            <div class="f-duration">
                                <span><?php echo htmlspecialchars($f['Duration']); ?></span>
                                <div class="f-line">
                                    <i class="fa-solid fa-plane"></i>
                                </div>
                                <span style="font-size: 11px; color: <?php echo ($owStops == 0) ? '#16a34a' : '#d97706'; ?>; font-weight: 600;">
                                    <?php 
                                    echo ($owStops == 0) ? 'Non-Stop' : ($owStops . ' Stop' . ($owVia ? (', Via ' . htmlspecialchars($owVia)) : '')); 
                                    ?>
                                </span>
                            </div>
                            <div class="f-time-right">
                                <strong class="f-time"><?php echo htmlspecialchars($f['ArrivalTime']); ?></strong>
                                <span class="f-city"><?php echo htmlspecialchars($toCity); ?><?php if ($isNextDay): ?> <small style="color:#ef4444; font-size:10px; font-weight:700; display:block;">Next Day</small><?php endif; ?></span>
                            </div>
                        </div>
                        
                        <div class="f-seats">
                            <i class="fa-solid fa-chair" style="color: #ef4444;"></i>
                            <span><?php echo $f['SeatsLeft']; ?> Left</span>
                        </div>
                        
                        <div class="f-price">
                            <div style="font-size:12px; color:#ef4444; text-decoration:line-through; font-weight:600; line-height:1.2;">₹ <?php echo number_format($strikePrice); ?></div>
                            <strong style="font-size:22px; color:#0f172a; display:block; line-height:1.2;">₹ <?php echo number_format($owPrice); ?></strong>
                            <div style="font-size:11px; color:#16a34a; font-weight:700; margin-top:2px;">Extra ₹ <?php echo number_format($discountAmt); ?> Off</div>
                        </div>
                        
                        <div class="f-action">
                            <?php 
                            $cardTui = (!empty($f['ResultID']) && strpos($f['ResultID'], 'FL_') !== 0) ? $f['ResultID'] : (!empty($search_tui) ? $search_tui : ($search_query['tui'] ?? $f['ResultID']));
                            ?>
                            <form action="<?php echo site_url('flight/review'); ?>" method="POST" style="width:100%;">
                                <input type="hidden" name="tripType" value="oneway">
                                <input type="hidden" name="from_city" value="<?php echo htmlspecialchars($search_query['from'] ?? ''); ?>">
                                <input type="hidden" name="to_city" value="<?php echo htmlspecialchars($search_query['to'] ?? ''); ?>">
                                <input type="hidden" name="flight_id" value="<?php echo htmlspecialchars($cardTui); ?>">
                                <input type="hidden" name="tui" value="<?php echo htmlspecialchars($cardTui); ?>">
                                <input type="hidden" name="discount_amount" value="<?php echo htmlspecialchars($discountAmt); ?>">
                                 <input type="hidden" name="airline_name" value="<?php echo htmlspecialchars($f['AirlineName']); ?>">
                                <input type="hidden" name="airline_logo" value="<?php echo htmlspecialchars($f['AirlineLogo']); ?>">
                                <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($f['FlightNumber']); ?>">
                                <input type="hidden" name="flight_index" value="<?php echo htmlspecialchars($f['FlightIndex'] ?? $f['flight_index'] ?? ($f['Index'] ?? '6E|1')); ?>">
                                <input type="hidden" name="from_code" value="<?php echo htmlspecialchars($search_query['from_code']); ?>">
                                <input type="hidden" name="to_code" value="<?php echo htmlspecialchars($search_query['to_code']); ?>">
                                <input type="hidden" name="departure_time" value="<?php echo htmlspecialchars($f['DepartureTime']); ?>">
                                <input type="hidden" name="arrival_time" value="<?php echo htmlspecialchars($f['ArrivalTime']); ?>">
                                <input type="hidden" name="duration" value="<?php echo htmlspecialchars($f['Duration']); ?>">
                                <input type="hidden" name="stops" value="<?php echo htmlspecialchars($f['Stops'] ?? 0); ?>">
                                <input type="hidden" name="via" value="<?php echo htmlspecialchars(!empty($f['via']) ? $f['via'] : (!empty($f['Via']) ? $f['Via'] : '')); ?>">
                                <input type="hidden" name="baggage" value="<?php echo htmlspecialchars($f['Baggage'] ?? ''); ?>">
                                <input type="hidden" name="aircraft" value="<?php echo htmlspecialchars($f['Aircraft'] ?? ''); ?>">
                                <input type="hidden" name="departure_terminal" value="<?php echo htmlspecialchars($f['DepartureTerminal'] ?? ''); ?>">
                                <input type="hidden" name="arrival_terminal" value="<?php echo htmlspecialchars($f['ArrivalTerminal'] ?? ''); ?>">
                                <input type="hidden" name="arrival_date" value="<?php echo htmlspecialchars($f['ArrivalDate'] ?? ($search_query['date'] ?? '')); ?>">
                                <input type="hidden" name="segments" value="<?php echo htmlspecialchars(json_encode($f['segments'] ?? array()), ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="connections" value="<?php echo htmlspecialchars(json_encode($f['connections'] ?? array()), ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="departure_date" value="<?php echo htmlspecialchars($search_query['date']); ?>">
                                <input type="hidden" name="price" value="<?php echo htmlspecialchars($f['Price']); ?>">
                                <input type="hidden" name="adults" value="<?php echo htmlspecialchars($search_query['adults'] ?? 1); ?>">
                                <input type="hidden" name="children" value="<?php echo htmlspecialchars($search_query['children'] ?? 0); ?>">
                                <input type="hidden" name="infants" value="<?php echo htmlspecialchars($search_query['infants'] ?? 0); ?>">
                                <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?>">
                                <input type="hidden" name="flight_type" value="<?php echo (!empty($is_international) || ($flight_type ?? '') === 'I' || ($trip_category ?? '') === 'INTERNATIONAL') ? 'I' : 'D'; ?>">
                                <input type="hidden" name="is_international" value="<?php echo (!empty($is_international) || ($flight_type ?? '') === 'I') ? '1' : '0'; ?>">
                                <input type="hidden" name="refundable" value="<?php echo !empty($f['Refundable']) ? '1' : '0'; ?>">
                                <input type="hidden" name="is_refundable" value="<?php echo !empty($f['Refundable']) ? '1' : '0'; ?>">
                                <input type="hidden" name="fare_class" value="<?php echo htmlspecialchars($f['FareClass'] ?? ($f['fare_class'] ?? '')); ?>">
                                <input type="hidden" name="fbc" value="<?php echo htmlspecialchars($f['FBC'] ?? ($f['fbc'] ?? '')); ?>">
                                <?php 
                                    $currSibs = array();
                                    if (!empty($flights) && is_array($flights)) {
                                        foreach ($flights as $fltItem) {
                                            if (!empty($fltItem['FlightNumber']) && $fltItem['FlightNumber'] === $f['FlightNumber'] &&
                                                !empty($fltItem['DepartureTime']) && $fltItem['DepartureTime'] === $f['DepartureTime']) {
                                                $currSibs[] = $fltItem;
                                            }
                                        }
                                    }
                                ?>
                                <input type="hidden" name="sibling_fares" value="<?php echo htmlspecialchars(json_encode($currSibs)); ?>">
                                <button type="submit" class="f-book-btn">Book Now</button>
                            </form>
                            <div style="display:flex; flex-direction:column; align-items:flex-end; gap:3px; margin-top:6px; width:100%;">
                                <button type="button" class="btn-details-toggle" id="btn_toggle_<?php echo $idx; ?>" onclick="toggleFlightDetails('details_drawer_<?php echo $idx; ?>', this);">+ Details</button>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    <?php if (!empty($f['Refundable'])): ?>
                                        <span class="badge-refundable-r" title="Refundable" style="color:#16a34a; font-weight:800; font-size:12px;">R</span>
                                    <?php else: ?>
                                        <span class="badge-refundable-r" title="Non-Refundable" style="color:#ea580c; font-weight:800; font-size:12px;">NR</span>
                                    <?php endif; ?>
                                    <i class="fa-solid fa-moon" style="font-size:12px; color:#1e293b;" title="Night Flight"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Notice Row (Screenshot 2: Meal, Seat are chargeable) -->
                    <div style="padding: 6px 20px 10px 20px; font-size: 11.5px; color: #475569; display: flex; align-items: center; gap: 6px; border-top: 1px dashed #f1f5f9;">
                        <i class="fa-solid fa-circle-info" style="color: #2563eb;"></i>
                        <span>Meal, Seat are chargeable.</span>
                        <a href="javascript:void(0);" onclick="toggleFlightDetails('details_drawer_<?php echo $idx; ?>', document.getElementById('btn_toggle_<?php echo $idx; ?>'));" style="color:#0284c7; text-decoration:none; font-weight:700;">(More)</a>
                    </div>

                    <!-- Collapsible Details Drawer (Screenshots 3, 4, 5) -->
                    <div class="f-details-drawer" id="details_drawer_<?php echo $idx; ?>" style="display:none;">
                        <!-- Drawer Nav Tabs -->
                        <div class="f-drawer-nav">
                            <button type="button" class="f-drawer-tab active" onclick="switchDrawerTab(this, 'drawer_pane_info_<?php echo $idx; ?>');">Flight Information</button>
                            <button type="button" class="f-drawer-tab" onclick="switchDrawerTab(this, 'drawer_pane_fare_<?php echo $idx; ?>');">Fare Summary & Rules</button>
                            <button type="button" class="f-drawer-tab" onclick="switchDrawerTab(this, 'drawer_pane_baggage_<?php echo $idx; ?>');">Baggage Information</button>
                        </div>

                        <!-- Tab 1: Flight Information (Screenshot 3) -->
                        <div class="f-drawer-pane drawer-pane-content" id="drawer_pane_info_<?php echo $idx; ?>">
                            <div class="f-info-box">
                                <div class="f-info-header">
                                    <span class="f-info-route"><?php echo htmlspecialchars($fromCity); ?> &#10231; <?php echo htmlspecialchars($toCity); ?> , <?php echo htmlspecialchars($routeDateFormatted); ?></span>
                                    <div class="f-info-aircraft-badge">
                                        <span><strong>Aircraft:</strong> <?php echo htmlspecialchars($aircraftType); ?></span>
                                        <span class="badge-sep">|</span>
                                        <span><strong>Travel Class:</strong> <?php echo htmlspecialchars($f['cabin_class'] ?? 'Economy'); ?></span>
                                    </div>
                                </div>

                                <?php if (!empty($is_multicity) && !empty($mcTrips)): ?>
                                    <!-- Multi-City Sectors Breakdown in Details Drawer -->
                                    <?php foreach ($mcTrips as $mct): ?>
                                    <div class="f-leg-card" style="margin-bottom:12px;">
                                        <div class="f-leg-airline">
                                            <img src="<?php echo htmlspecialchars($mct['logo']); ?>" alt="" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($mct['airline_name']); ?>&background=0d3470&color=fff';">
                                            <div class="f-leg-airline-name">
                                                <strong><?php echo htmlspecialchars($mct['airline_name']); ?></strong>
                                                <span><?php echo htmlspecialchars($mct['flight_no']); ?></span>
                                            </div>
                                        </div>

                                        <div class="f-leg-point">
                                            <span class="f-point-time"><?php echo htmlspecialchars($mct['dep_time']); ?></span>
                                            <span class="f-point-date"><?php echo htmlspecialchars($mct['date_str']); ?></span>
                                            <span class="f-point-city"><?php echo htmlspecialchars($mct['from_name']); ?></span>
                                        </div>

                                        <div class="f-leg-mid">
                                            <span class="f-leg-duration"><?php echo htmlspecialchars($mct['duration']); ?></span>
                                            <div class="f-leg-flight-line">
                                                <i class="fa-solid fa-plane"></i>
                                            </div>
                                            <span style="font-size:10px; color:#16a34a; font-weight:700;"><?php echo htmlspecialchars($mct['stops_text']); ?></span>
                                        </div>

                                        <div class="f-leg-point">
                                            <span class="f-point-time"><?php echo htmlspecialchars($mct['arr_time']); ?></span>
                                            <span class="f-point-date"><?php echo htmlspecialchars($mct['date_str']); ?></span>
                                            <span class="f-point-city"><?php echo htmlspecialchars($mct['to_name']); ?></span>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php elseif ($owStops === 0): ?>
                                <!-- Non-Stop Flight Leg -->
                                <div class="f-leg-card">
                                    <div class="f-leg-airline">
                                        <img src="<?php echo htmlspecialchars($f['AirlineLogo']); ?>" alt="" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($f['AirlineName']); ?>&background=0d3470&color=fff';">
                                        <div class="f-leg-airline-name">
                                            <strong><?php echo htmlspecialchars($f['AirlineName']); ?></strong>
                                            <span><?php echo htmlspecialchars($f['FlightNumber']); ?></span>
                                        </div>
                                    </div>

                                    <div class="f-leg-point">
                                        <span class="f-point-time"><?php echo htmlspecialchars($f['DepartureTime']); ?></span>
                                        <span class="f-point-date"><?php echo htmlspecialchars($depDateFormatted); ?></span>
                                        <span class="f-point-city"><?php echo htmlspecialchars($fromCity); ?> [<?php echo htmlspecialchars($search_query['from_code']); ?>]</span>
                                        <span class="f-point-airport"><?php echo htmlspecialchars($fromAirportName); ?></span>
                                        <span class="f-point-terminal"><?php echo htmlspecialchars($depTerminal); ?></span>
                                    </div>

                                    <div class="f-leg-mid">
                                        <span class="f-leg-duration"><?php echo htmlspecialchars($f['Duration']); ?></span>
                                        <div class="f-leg-flight-line">
                                            <i class="fa-solid fa-plane"></i>
                                        </div>
                                    </div>

                                    <div class="f-leg-point">
                                        <span class="f-point-time"><?php echo htmlspecialchars($f['ArrivalTime']); ?></span>
                                        <span class="f-point-date"><?php echo htmlspecialchars($arrDateFormatted); ?><?php if ($isNextDay): ?> <small style="color:#ef4444; font-weight:700;">Next Day</small><?php endif; ?></span>
                                        <span class="f-point-city"><?php echo htmlspecialchars($toCity); ?> [<?php echo htmlspecialchars($search_query['to_code']); ?>]</span>
                                        <span class="f-point-airport"><?php echo htmlspecialchars($toAirportName); ?></span>
                                        <span class="f-point-terminal"><?php echo htmlspecialchars($arrTerminal); ?></span>
                                    </div>
                                </div>

                                <?php else:
                                    $owSegResolved = (isset($this->benzyflightapi) && !empty($f['segments']))
                                        ? $this->benzyflightapi->resolveFlightDisplaySegments(array(
                                            'airline_code'    => $f['AirlineCode'] ?? '',
                                            'airline_name'    => $f['AirlineName'] ?? '',
                                            'airline_logo'    => $f['AirlineLogo'] ?? '',
                                            'flight_number'   => $f['FlightNumber'] ?? '',
                                            'from_code'       => $f['FromCode'] ?? $search_query['from_code'],
                                            'to_code'         => $f['ToCode'] ?? $search_query['to_code'],
                                            'departure_time'  => $f['DepartureTime'] ?? '',
                                            'arrival_time'    => $f['ArrivalTime'] ?? '',
                                            'departure_date'  => $f['DepartureDate'] ?? $search_query['date'],
                                            'arrival_date'    => $f['ArrivalDate'] ?? $search_query['date'],
                                            'duration'        => $f['Duration'] ?? '',
                                            'aircraft'        => $f['Aircraft'] ?? '',
                                            'checkin_baggage' => $f['Baggage'] ?? '',
                                            'segments'        => $f['segments'] ?? array(),
                                            'connections'     => $f['connections'] ?? array(),
                                        ))
                                        : array('has_real_segments' => false, 'segments' => array(), 'layovers' => array());
                                    if (!empty($owSegResolved['has_real_segments']) && !empty($owSegResolved['segments'])):
                                        foreach ($owSegResolved['segments'] as $owSIdx => $owSeg):
                                ?>
                                <div class="f-leg-card">
                                    <div class="f-leg-airline">
                                        <img src="<?php echo htmlspecialchars($owSeg['airline_logo'] ?: $f['AirlineLogo']); ?>" alt="" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($owSeg['airline_name'] ?: $f['AirlineName']); ?>&background=0d3470&color=fff';">
                                        <div class="f-leg-airline-name">
                                            <strong><?php echo htmlspecialchars($owSeg['airline_name'] ?: $f['AirlineName']); ?></strong>
                                            <span><?php echo htmlspecialchars($owSeg['flight_number']); ?></span>
                                        </div>
                                    </div>
                                    <div class="f-leg-point">
                                        <span class="f-point-time"><?php echo htmlspecialchars($owSeg['departure_time']); ?></span>
                                        <span class="f-point-date"><?php echo !empty($owSeg['departure_date']) ? date('D, d M y', strtotime($owSeg['departure_date'])) : htmlspecialchars($depDateFormatted); ?></span>
                                        <span class="f-point-city"><?php echo htmlspecialchars($owSeg['from_city']); ?> [<?php echo htmlspecialchars($owSeg['from_code']); ?>]</span>
                                        <span class="f-point-airport"><?php echo htmlspecialchars($owSeg['from_airport']); ?></span>
                                        <?php if (!empty($owSeg['from_terminal'])): ?><span class="f-point-terminal"><?php echo htmlspecialchars($owSeg['from_terminal']); ?></span><?php endif; ?>
                                    </div>
                                    <div class="f-leg-mid">
                                        <span class="f-leg-duration"><?php echo htmlspecialchars($owSeg['duration']); ?></span>
                                        <div class="f-leg-flight-line"><i class="fa-solid fa-plane"></i></div>
                                    </div>
                                    <div class="f-leg-point">
                                        <span class="f-point-time"><?php echo htmlspecialchars($owSeg['arrival_time']); ?></span>
                                        <span class="f-point-date"><?php echo !empty($owSeg['arrival_date']) ? date('D, d M y', strtotime($owSeg['arrival_date'])) : htmlspecialchars($arrDateFormatted); ?></span>
                                        <span class="f-point-city"><?php echo htmlspecialchars($owSeg['to_city']); ?> [<?php echo htmlspecialchars($owSeg['to_code']); ?>]</span>
                                        <span class="f-point-airport"><?php echo htmlspecialchars($owSeg['to_airport']); ?></span>
                                        <?php if (!empty($owSeg['to_terminal'])): ?><span class="f-point-terminal"><?php echo htmlspecialchars($owSeg['to_terminal']); ?></span><?php endif; ?>
                                    </div>
                                </div>
                                <?php if (isset($owSegResolved['layovers'][$owSIdx])): $owLay = $owSegResolved['layovers'][$owSIdx]; ?>
                                <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:6px; padding:8px 14px; margin:14px 0; font-size:12.5px; color:#1e40af; font-weight:700; display:flex; align-items:center; gap:8px;">
                                    <i class="fa-solid fa-clock"></i> Change planes at <?php echo htmlspecialchars($owLay['full_label']); ?><?php if (!empty($owLay['duration'])): ?>, Connecting Time: <?php echo htmlspecialchars($owLay['duration']); ?><?php endif; ?>
                                </div>
                                <?php endif; ?>
                                <?php endforeach; else: ?>
                                <div class="f-leg-card">
                                    <div class="f-leg-airline">
                                        <img src="<?php echo htmlspecialchars($f['AirlineLogo']); ?>" alt="" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($f['AirlineName']); ?>&background=0d3470&color=fff';">
                                        <div class="f-leg-airline-name">
                                            <strong><?php echo htmlspecialchars($f['AirlineName']); ?></strong>
                                            <span><?php echo htmlspecialchars($f['FlightNumber']); ?></span>
                                        </div>
                                    </div>
                                    <div class="f-leg-point">
                                        <span class="f-point-time"><?php echo htmlspecialchars($f['DepartureTime']); ?></span>
                                        <span class="f-point-date"><?php echo htmlspecialchars($depDateFormatted); ?></span>
                                        <span class="f-point-city"><?php echo htmlspecialchars($fromCity); ?> [<?php echo htmlspecialchars($search_query['from_code']); ?>]</span>
                                        <span class="f-point-airport"><?php echo htmlspecialchars($fromAirportName); ?></span>
                                        <?php if (!empty($depTerminal)): ?><span class="f-point-terminal"><?php echo htmlspecialchars($depTerminal); ?></span><?php endif; ?>
                                    </div>
                                    <div class="f-leg-mid">
                                        <span class="f-leg-duration"><?php echo htmlspecialchars($f['Duration']); ?></span>
                                        <div class="f-leg-flight-line"><i class="fa-solid fa-plane"></i></div>
                                        <span style="font-size:11px; color:#d97706; font-weight:700;"><?php echo (int)$owStops; ?> Stop<?php echo !empty($owVia) ? (' via ' . htmlspecialchars($owVia)) : ''; ?></span>
                                    </div>
                                    <div class="f-leg-point">
                                        <span class="f-point-time"><?php echo htmlspecialchars($f['ArrivalTime']); ?></span>
                                        <span class="f-point-date"><?php echo htmlspecialchars($arrDateFormatted); ?><?php if ($isNextDay): ?> <small style="color:#ef4444; font-weight:700;">Next Day</small><?php endif; ?></span>
                                        <span class="f-point-city"><?php echo htmlspecialchars($toCity); ?> [<?php echo htmlspecialchars($search_query['to_code']); ?>]</span>
                                        <span class="f-point-airport"><?php echo htmlspecialchars($toAirportName); ?></span>
                                        <?php if (!empty($arrTerminal)): ?><span class="f-point-terminal"><?php echo htmlspecialchars($arrTerminal); ?></span><?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php endif; ?>

                                <div class="f-info-bottom-ribbon">
                                    <span class="f-ribbon-tag">INFO</span>
                                    <span>Meal, Seat are chargeable.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 2: Fare Summary & Rules (Screenshot 4) -->
                        <div class="f-drawer-pane drawer-pane-content" id="drawer_pane_fare_<?php echo $idx; ?>" style="display:none;">
                            <div class="fare-rules-layout">
                                <!-- Left Side: Rules Subtabs and Fee Tables -->
                                <div>
                                    <div class="fare-rules-subnav">
                                        <button type="button" class="rule-sub-btn active" id="btn_rule_change_<?php echo $idx; ?>" onclick="switchRuleSubTab(this, 'sub_change_<?php echo $idx; ?>');"><?php echo htmlspecialchars($changeTabTitle); ?></button>
                                        <button type="button" class="rule-sub-btn" id="btn_rule_cancel_<?php echo $idx; ?>" onclick="switchRuleSubTab(this, 'sub_cancel_<?php echo $idx; ?>');"><?php echo htmlspecialchars($cancelTabTitle); ?></button>
                                        <button type="button" class="rule-sub-btn" id="btn_rule_ato_<?php echo $idx; ?>" onclick="switchRuleSubTab(this, 'sub_ato_<?php echo $idx; ?>');">ATO SERVICE FEE</button>
                                    </div>

                                    <div class="rule-sector-title"><?php echo htmlspecialchars($search_query['from_code']); ?> - <?php echo htmlspecialchars($search_query['to_code']); ?></div>

                                    <!-- Subpane: Change Fee -->
                                    <div class="rule-subpane" id="sub_change_<?php echo $idx; ?>">
                                        <table class="rules-table">
                                            <thead>
                                                <tr>
                                                    <th id="th_change_<?php echo $idx; ?>">Change Fee</th>
                                                    <th>Adult</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_change_<?php echo $idx; ?>">
                                                <?php foreach ($airlineChangeRows as $row): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['desc']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['amount']); ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Subpane: Cancellation Fee (Screenshot 1) -->
                                    <div class="rule-subpane" id="sub_cancel_<?php echo $idx; ?>" style="display:none;">
                                        <table class="rules-table">
                                            <thead>
                                                <tr>
                                                    <th id="th_cancel_<?php echo $idx; ?>">Cancellation Fee</th>
                                                    <th>Adult</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_cancel_<?php echo $idx; ?>">
                                                <?php foreach ($airlineCancelRows as $row): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['desc']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['amount']); ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Subpane: ATO Service Fee (Screenshot 2) -->
                                    <div class="rule-subpane" id="sub_ato_<?php echo $idx; ?>" style="display:none;">
                                        <table class="rules-table">
                                            <thead>
                                                <tr>
                                                    <th>ATO Service Fee</th>
                                                    <th>Adult</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_ato_<?php echo $idx; ?>">
                                                <?php foreach ($airlineAtoRows as $row): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['desc']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['amount']); ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <ul class="rules-disclaimer-list">
                                        <li>The above data is indicatory , fare rules are subject to changes by the Airline from time to time depending upon Fare class and change/cancellation fee amount may also vary based on fluctuations in currency conversion rates.</li>
                                        <li>Although we will try to keep this section updated regularly.</li>
                                        <li>Feel free to call our Contact 'Centre for exact cancellation/change fee.</li>
                                        <li>Cancellation/Date change request will be accepted 30 hrs prior to departure.</li>
                                        <li>GST + RAF charges applicable on cancellation/Reissue penalty.</li>
                                    </ul>
                                </div>

                                <!-- Right Side: Fare Details Breakdown Card (Screenshots 1 & 2) -->
                                <div>
                                    <div class="f-fare-details-box">
                                        <div class="f-fare-details-header">
                                            <strong style="font-size:14px; color:#0f172a;">Fare Details</strong>
                                            <span style="font-size:12.5px; color:#0284c7; font-weight:600;">1 Traveller</span>
                                        </div>

                                        <!-- Base Fare Item with Subrow (Toggleable +/-) -->
                                        <div class="f-fare-group" style="margin-bottom:12px;">
                                            <div class="f-fare-row f-fare-parent" onclick="toggleFareBreakdown(this);" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;" title="Click to view Base Fare breakdown">
                                                <span class="f-fare-label" style="font-size:13px; font-weight:600; color:#1e293b; display:flex; align-items:center; gap:8px;">
                                                    <i class="fa-regular fa-circle-plus f-fare-toggle-icon"></i> Base Fare
                                                </span>
                                                <strong id="disp_base_fare_<?php echo $idx; ?>" style="color:#0f172a; font-size:13.5px;">₹ <?php echo number_format($fBaseFare); ?></strong>
                                            </div>
                                            <div class="f-fare-subitems">
                                                <div class="f-fare-subrow">
                                                    <span>Adult (1 X <span id="disp_adult_rate_<?php echo $idx; ?>">₹ <?php echo number_format($fBaseFare); ?></span>)</span>
                                                    <span id="disp_adult_total_<?php echo $idx; ?>">₹ <?php echo number_format($fBaseFare); ?></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tax & Charges Item with Subrows (Toggleable +/-) -->
                                        <div class="f-fare-group" style="margin-bottom:14px;">
                                            <div class="f-fare-row f-fare-parent" onclick="toggleFareBreakdown(this);" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;" title="Click to view Tax & Charges breakdown">
                                                <span class="f-fare-label" style="font-size:13px; font-weight:600; color:#1e293b; display:flex; align-items:center; gap:8px;">
                                                    <i class="fa-regular fa-circle-plus f-fare-toggle-icon"></i> Tax & Charges
                                                </span>
                                                <strong id="disp_total_tax_<?php echo $idx; ?>" style="color:#0f172a; font-size:13.5px;">₹ <?php echo number_format($fTaxes); ?></strong>
                                            </div>
                                            <div class="f-fare-subitems" id="disp_tax_subitems_<?php echo $idx; ?>">
                                                <?php foreach ($airlineTaxes as $tax): ?>
                                                <div class="f-fare-subrow">
                                                    <span><?php echo htmlspecialchars($tax['name']); ?></span>
                                                    <span>₹ <?php echo number_format($tax['amount']); ?></span>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <div class="f-fare-total-row" style="display:flex; justify-content:space-between; align-items:center; padding:12px 14px; background:#f1f5f9; border-radius:6px; margin-top:10px;">
                                            <span style="font-size:13.5px; font-weight:700; color:#0f172a;">Total Amount:</span>
                                            <span class="total-amount" id="disp_total_amount_<?php echo $idx; ?>" style="font-size:18px; font-weight:800; color:#0f172a;">₹ <?php echo number_format($owPrice); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 3: Baggage Information (Screenshot 5) -->
                        <div class="f-drawer-pane drawer-pane-content" id="drawer_pane_baggage_<?php echo $idx; ?>" style="display:none;">
                            <table class="baggage-table">
                                <thead>
                                    <tr>
                                        <th>Sector/Flight</th>
                                        <th>Check in Baggage</th>
                                        <th>Cabin Baggage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($is_multicity) && !empty($mcTrips)): ?>
                                        <?php foreach ($mcTrips as $mct): ?>
                                        <tr>
                                            <td style="font-weight:700; color:#09204b; text-align:left; padding-left:16px;">
                                                <span><?php echo htmlspecialchars($mct['from_code']); ?> - <?php echo htmlspecialchars($mct['to_code']); ?></span>
                                                <div style="font-size:11.5px; color:#64748b; font-weight:600; margin-top:2px;"><?php echo htmlspecialchars($mct['flight_no']); ?></div>
                                            </td>
                                            <td><i class="fa-solid fa-suitcase" style="color:#0ea5e9; margin-right:5px;"></i> <?php echo htmlspecialchars($mct['checkin_baggage'] ?? ($f['Baggage'] ?: '15Kg (Adult)')); ?></td>
                                            <td><i class="fa-solid fa-briefcase" style="color:#64748b; margin-right:5px;"></i> <?php echo htmlspecialchars($mct['cabin_baggage'] ?? '7Kg (Adult)'); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td style="font-weight:700; color:#09204b;"><?php echo htmlspecialchars($search_query['from_code']); ?> - <?php echo htmlspecialchars($search_query['to_code']); ?></td>
                                            <td><i class="fa-solid fa-suitcase" style="color:#0ea5e9; margin-right:5px;"></i> <?php echo htmlspecialchars($f['Baggage'] ?: '15Kg (Adult)'); ?></td>
                                            <td><i class="fa-solid fa-briefcase" style="color:#64748b; margin-right:5px;"></i> 7Kg (Adult)</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>

                            <ul class="rules-disclaimer-list">
                                <li>The information presented above is as obtained from the airline reservation system. Voyogo does not guarantee the accuracy of this information.</li>
                                <li>The baggage allowance may vary according to stop-overs, connecting flights and changes in airline rules.</li>
                            </ul>

                            <div class="baggage-alert-box">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>Adding of additional baggage is subject to load factor of the flight. Incase if baggage could not be added, payment for the additional baggage paid will be reverted.</span>
                            </div>
                        </div>
                    </div>

                    <div class="f-card-footer" style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <i class="fa-solid fa-suitcase" style="color: #0d3470;"></i> Check-in Baggage: <strong><?php echo htmlspecialchars($f['Baggage']); ?></strong> Included
                            &nbsp;|&nbsp;
                            <?php if (!empty($f['Refundable'])): ?>
                                <span style="color:#16a34a; font-weight:700;"><i class="fa-solid fa-shield-halved"></i> Refundable Fare</span>
                            <?php else: ?>
                                <span style="color:#ea580c; font-weight:700;"><i class="fa-solid fa-ban"></i> Non-Refundable Fare</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php 
                    }
                } else {
                ?>
                    <div class="no-flights-msg" style="padding: 50px 20px; text-align: center; background: #fff; border-radius: 12px; border: 1.5px solid #e2e8f0; margin-top: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                        <i class="fa-solid fa-route" style="font-size: 42px; color: #ef4444; margin-bottom: 14px; display: inline-block;"></i>
                        <h3 style="color: #0f172a; font-family: var(--font-heading); font-size: 20px; font-weight: 800;">
                            <?php echo !empty($is_multicity) ? 'No Multi-City Flights Found' : 'No Flights Found'; ?>
                        </h3>
                        <p style="color: #64748b; margin-top: 8px; font-size: 14px; max-width: 500px; margin-left: auto; margin-right: auto;">
                            <?php echo !empty($is_multicity) 
                                ? 'No live airline itineraries matched this multi-city route. Please try adjusting your sector combinations or dates.' 
                                : 'Please try modifying your origin, destination, or travel date.'; ?>
                        </p>
                        <a href="<?php echo site_url('flight'); ?>" class="btn-search" style="display: inline-flex; margin-top: 18px; align-items: center; gap: 8px; padding: 10px 24px; border-radius: 8px; background: #0d3470; color: #fff; text-decoration: none; font-weight: 700;">
                            <i class="fa-solid fa-arrow-left"></i> Modify Multi-City Search
                        </a>
                    </div>
                <?php } ?>
            </div>

            <!-- No Filter Match Box -->
            <div class="no-filter-match" id="noFilterMatchMsg">
                <i class="fa-solid fa-plane-slash" style="font-size: 38px; color: #94a3b8; margin-bottom: 12px; display: block;"></i>
                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">No flights match your filters</h4>
                <p style="color: #64748b; font-size: 13px; margin-bottom: 16px;">Try adjusting your selected stops, airlines, departure times or price range.</p>
                <button type="button" class="btn-modify" onclick="resetAllFilters();" style="background:#0d3470; display:inline-block; border-radius:6px; padding:8px 20px;">Clear All Filters</button>
            </div>

            <?php else: ?>
            <?php if (!empty($isPairedIntlRt)): ?>
            <!-- ========================================== -->
            <!-- INTERNATIONAL PAIRED ROUND TRIP VIEW (RS) -->
            <!-- ========================================== -->
            <div class="intl-top-bar">
                <div class="sort-tabs">
                    <button type="button" class="sort-tab" id="intlSortBestValue" onclick="setSortTab('best_value', this);">
                        <i class="fa-regular fa-thumbs-up" style="color:#d97706;"></i> Best Value
                    </button>
                    <button type="button" class="sort-tab active" id="intlSortCheapest" onclick="setSortTab('cheapest', this);">
                        <i class="fa-solid fa-money-bill-wave" style="color:#16a34a;"></i> Cheapest
                    </button>
                    <button type="button" class="sort-tab" id="intlSortFastest" onclick="setSortTab('fastest', this);">
                        <i class="fa-solid fa-stopwatch" style="color:#2563eb;"></i> Fastest
                    </button>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <span class="flight-count" id="intlFlightCountBadge" style="font-size:13px; font-weight:700; color:#475569; background:#fff; padding:6px 14px; border-radius:20px; border:1px solid #e2e8f0;">
                        Showing <?php echo count($paired_itineraries); ?> flights
                    </span>
                    <div class="intl-mode-toggle">
                        <button type="button" class="intl-mode-btn active" id="btnModePaired" onclick="toggleIntlRtViewMode('paired')">Paired Special Fares</button>
                        <button type="button" class="intl-mode-btn" id="btnModeSplit" onclick="toggleIntlRtViewMode('split')">Mix &amp; Match Columns</button>
                    </div>
                </div>
            </div>

            <div class="intl-rt-list" id="pairedIntlContainer">
                <?php foreach ($paired_itineraries as $pIdx => $card):
                    $oOpts = $card['onward_options'] ?? array();
                    $rOpts = $card['return_options'] ?? array();
                    if (empty($oOpts) || empty($rOpts)) continue;
                    $oFirst = $oOpts[0];
                    $rFirst = $rOpts[0];
                    $oDepHr = (int)substr((string)$oFirst['departure_time'], 0, 2);
                    $oDepSlot = ($oDepHr >= 5 && $oDepHr < 12) ? 'morning' : (($oDepHr >= 12 && $oDepHr < 18) ? 'afternoon' : (($oDepHr >= 18 && $oDepHr < 23) ? 'evening' : 'night'));
                    $oArrHr = (int)substr((string)$oFirst['arrival_time'], 0, 2);
                    $oArrSlot = ($oArrHr >= 5 && $oArrHr < 12) ? 'morning' : (($oArrHr >= 12 && $oArrHr < 18) ? 'afternoon' : (($oArrHr >= 18 && $oArrHr < 23) ? 'evening' : 'night'));
                    $cPrice = (float)($card['pair_gross'] ?? 0);
                    $cStops = (int)($card['max_stops'] ?? ($card['stops'] ?? 0));
                    $cDurMins = (int)($card['total_duration_mins'] ?? 240);
                    $cScore = $cPrice + ($cDurMins * 4);
                    $cAirlinesStr = strtoupper($card['airline_code']) . (!empty($card['return_airline_code']) && strtoupper($card['return_airline_code']) !== strtoupper($card['airline_code']) ? (',' . strtoupper($card['return_airline_code'])) : '');
                    $cViaStr = !empty($card['all_vias']) ? implode(',', $card['all_vias']) : '';
                    $isRs = (($card['search_fare_type'] ?? 'RT') === 'RS');
                ?>
                <div class="intl-rt-card"
                     id="intl_card_<?php echo $pIdx; ?>"
                     data-card-index="<?php echo $pIdx; ?>"
                     data-price="<?php echo $cPrice; ?>"
                     data-stops="<?php echo $cStops; ?>"
                     data-airline="<?php echo htmlspecialchars(strtoupper($card['airline_code'])); ?>"
                     data-airlines="<?php echo htmlspecialchars($cAirlinesStr); ?>"
                     data-multi-airline="<?php echo !empty($card['is_multi_airline']) ? '1' : '0'; ?>"
                     data-refundable="<?php echo !empty($card['refundable']) ? '1' : '0'; ?>"
                     data-depslot="<?php echo $oDepSlot; ?>"
                     data-arrslot="<?php echo $oArrSlot; ?>"
                     data-via="<?php echo htmlspecialchars($cViaStr); ?>"
                     data-duration-mins="<?php echo $cDurMins; ?>"
                     data-score="<?php echo $cScore; ?>"
                     data-fare-type="<?php echo htmlspecialchars($card['search_fare_type'] ?? 'RT'); ?>">

                    <?php if ($pIdx === 0): ?>
                        <span class="intl-best-badge">Best Value</span>
                    <?php elseif ($isRs): ?>
                        <span class="intl-rs-badge">Return Special Fare</span>
                    <?php endif; ?>

                    <div class="intl-rt-header">
                        <div class="intl-rt-carriers">
                            <div class="intl-carrier-chip">
                                <img src="<?php echo htmlspecialchars($card['airline_logo']); ?>" alt="" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($card['airline_name']); ?>&background=0d3470&color=fff';">
                                <div class="intl-carrier-meta">
                                    <strong><?php echo htmlspecialchars($card['airline_name']); ?></strong>
                                    <span id="intlCardOnwardFn_<?php echo $pIdx; ?>"><?php echo htmlspecialchars($oFirst['flight_number']); ?></span>
                                </div>
                            </div>
                            <i class="fa-solid fa-arrow-right-arrow-left" style="color: #94a3b8; font-size: 13px;"></i>
                            <div class="intl-carrier-chip">
                                <img src="<?php echo htmlspecialchars($card['return_airline_logo'] ?: $card['airline_logo']); ?>" alt="" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($card['return_airline_name'] ?: $card['airline_name']); ?>&background=0d3470&color=fff';">
                                <div class="intl-carrier-meta">
                                    <strong><?php echo htmlspecialchars($card['return_airline_name'] ?: $card['airline_name']); ?></strong>
                                    <span id="intlCardReturnFn_<?php echo $pIdx; ?>"><?php echo htmlspecialchars($rFirst['flight_number']); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="intl-rt-price-cta">
                            <div class="intl-rt-price-box">
                                <div class="intl-rt-price-val" id="intlCardPrice_<?php echo $pIdx; ?>">₹ <?php echo number_format(round($cPrice)); ?></div>
                                <div class="intl-rt-price-sub">
                                    <?php if (!empty($card['refundable'])): ?>
                                        <span style="color: #16a34a;" title="Refundable">R &bull; Refundable</span>
                                    <?php else: ?>
                                        <span style="color: #ea580c;" title="Non-Refundable">NR &bull; Non-Refundable</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <button type="button" class="intl-btn-book" onclick="bookIntlPairedCard(<?php echo $pIdx; ?>);">
                                Book Now
                            </button>
                        </div>
                    </div>

                    <div class="intl-rt-legs-grid">
                        <!-- Outbound Options -->
                        <div class="intl-rt-leg-col">
                            <div class="intl-leg-col-hdr">
                                <span><i class="fa-solid fa-plane-departure" style="color:#0d3470;"></i> Departure &bull; <?php echo date('D, d M', strtotime($search_query['date'])); ?></span>
                                <span><?php echo htmlspecialchars($search_query['from_code'] . ' → ' . $search_query['to_code']); ?></span>
                            </div>
                            <?php foreach ($oOpts as $oIdx => $opt):
                                $isExtraO = ($oIdx >= 2);
                                $oNextDay = (!empty($opt['arrival_date']) && !empty($opt['departure_date']) && $opt['arrival_date'] > $opt['departure_date']);
                            ?>
                            <label class="intl-leg-opt <?php echo ($oIdx === 0) ? 'active' : ''; ?> <?php echo $isExtraO ? 'intl-extra-o-' . $pIdx : ''; ?>" style="<?php echo $isExtraO ? 'display:none;' : ''; ?>">
                                <input type="radio" name="intl_onward_<?php echo $pIdx; ?>" value="<?php echo htmlspecialchars($opt['opt_key']); ?>" <?php echo ($oIdx === 0) ? 'checked' : ''; ?> onchange="onSelectIntlLeg(<?php echo $pIdx; ?>, 'onward', this);">
                                <div class="intl-leg-times">
                                    <div class="intl-leg-pt">
                                        <strong><?php echo htmlspecialchars($opt['departure_time']); ?></strong>
                                        <span><?php echo htmlspecialchars($opt['from_code']); ?> &bull; <?php echo htmlspecialchars($opt['flight_number']); ?></span>
                                    </div>
                                    <div class="intl-leg-mid">
                                        <span class="intl-dur"><?php echo htmlspecialchars($opt['duration']); ?></span>
                                        <span class="intl-stops <?php echo ((int)$opt['stops'] === 0) ? 'nonstop' : ''; ?>">
                                            <?php echo ((int)$opt['stops'] === 0) ? 'Non Stop' : ($opt['stops'] . ' Stop' . (!empty($opt['via']) ? (', Via ' . htmlspecialchars($opt['via'])) : '')); ?>
                                        </span>
                                    </div>
                                    <div class="intl-leg-pt" style="text-align: right;">
                                        <strong><?php echo htmlspecialchars($opt['arrival_time']); ?></strong>
                                        <span><?php echo htmlspecialchars($opt['to_code']); ?><?php echo $oNextDay ? ' (+1d)' : ''; ?></span>
                                    </div>
                                </div>
                            </label>
                            <?php endforeach; ?>
                            <?php if (count($oOpts) > 2): ?>
                                <button type="button" class="intl-more-legs-btn" onclick="toggleIntlExtraLegs('intl-extra-o-<?php echo $pIdx; ?>', this, <?php echo count($oOpts) - 2; ?>);">
                                    <?php echo count($oOpts) - 2; ?> More Flights +
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- Return Options -->
                        <div class="intl-rt-leg-col">
                            <div class="intl-leg-col-hdr">
                                <span><i class="fa-solid fa-plane-arrival" style="color:#0284c7;"></i> Return &bull; <?php echo date('D, d M', strtotime($search_query['return_date'])); ?></span>
                                <span><?php echo htmlspecialchars($search_query['to_code'] . ' → ' . $search_query['from_code']); ?></span>
                            </div>
                            <?php foreach ($rOpts as $rIdx => $rOpt):
                                $isExtraR = ($rIdx >= 2);
                                $rNextDay = (!empty($rOpt['arrival_date']) && !empty($rOpt['departure_date']) && $rOpt['arrival_date'] > $rOpt['departure_date']);
                            ?>
                            <label class="intl-leg-opt <?php echo ($rIdx === 0) ? 'active' : ''; ?> <?php echo $isExtraR ? 'intl-extra-r-' . $pIdx : ''; ?>" style="<?php echo $isExtraR ? 'display:none;' : ''; ?>">
                                <input type="radio" name="intl_return_<?php echo $pIdx; ?>" value="<?php echo htmlspecialchars($rOpt['opt_key']); ?>" <?php echo ($rIdx === 0) ? 'checked' : ''; ?> onchange="onSelectIntlLeg(<?php echo $pIdx; ?>, 'return', this);">
                                <div class="intl-leg-times">
                                    <div class="intl-leg-pt">
                                        <strong><?php echo htmlspecialchars($rOpt['departure_time']); ?></strong>
                                        <span><?php echo htmlspecialchars($rOpt['from_code']); ?> &bull; <?php echo htmlspecialchars($rOpt['flight_number']); ?></span>
                                    </div>
                                    <div class="intl-leg-mid">
                                        <span class="intl-dur"><?php echo htmlspecialchars($rOpt['duration']); ?></span>
                                        <span class="intl-stops <?php echo ((int)$rOpt['stops'] === 0) ? 'nonstop' : ''; ?>">
                                            <?php echo ((int)$rOpt['stops'] === 0) ? 'Non Stop' : ($rOpt['stops'] . ' Stop' . (!empty($rOpt['via']) ? (', Via ' . htmlspecialchars($rOpt['via'])) : '')); ?>
                                        </span>
                                    </div>
                                    <div class="intl-leg-pt" style="text-align: right;">
                                        <strong><?php echo htmlspecialchars($rOpt['arrival_time']); ?></strong>
                                        <span><?php echo htmlspecialchars($rOpt['to_code']); ?><?php echo $rNextDay ? ' (+1d)' : ''; ?></span>
                                    </div>
                                </div>
                            </label>
                            <?php endforeach; ?>
                            <?php if (count($rOpts) > 2): ?>
                                <button type="button" class="intl-more-legs-btn" onclick="toggleIntlExtraLegs('intl-extra-r-<?php echo $pIdx; ?>', this, <?php echo count($rOpts) - 2; ?>);">
                                    <?php echo count($rOpts) - 2; ?> More Flights +
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="intl-rt-footer">
                        <div class="intl-rt-notice">
                            <i class="fa-solid fa-circle-info" style="color: #0284c7;"></i>
                            <?php if (!empty($card['notice'])): ?>
                                <span><?php echo htmlspecialchars($card['notice']); ?></span>
                            <?php elseif (empty($card['is_multi_airline'])): ?>
                                <span>Business/Visit/Tourist Visa Holders Are Required To Issue Single Return Ticket On Same Airline Only.</span>
                            <?php else: ?>
                                <span>Multi-Airline Combination (2 separate airline components). Please verify transit &amp; visa requirements.</span>
                            <?php endif; ?>
                        </div>
                        <a href="javascript:void(0);" class="intl-details-link" onclick="toggleIntlCardDetails(<?php echo $pIdx; ?>, this);">+ Details</a>
                    </div>

                    <div class="intl-details-drawer" id="intlDetailsDrawer_<?php echo $pIdx; ?>">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <strong style="color: #0d3470;">Outbound Baggage &amp; Flight:</strong>
                                <div id="intlDetOut_<?php echo $pIdx; ?>"><?php echo htmlspecialchars($oFirst['flight_number'] . ' | Check-in: ' . ($oFirst['baggage'] ?? '15 Kg') . ' | Cabin: 7 Kg'); ?></div>
                            </div>
                            <div>
                                <strong style="color: #0d3470;">Return Baggage &amp; Flight:</strong>
                                <div id="intlDetRet_<?php echo $pIdx; ?>"><?php echo htmlspecialchars($rFirst['flight_number'] . ' | Check-in: ' . ($rFirst['baggage'] ?? '15 Kg') . ' | Cabin: 7 Kg'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="no-filter-match" id="noFilterMatchMsg" style="display: none;">
                <i class="fa-solid fa-plane-slash" style="font-size: 38px; color: #94a3b8; margin-bottom: 12px; display: block;"></i>
                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">No flights match your filters</h4>
                <p style="color: #64748b; font-size: 13px; margin-bottom: 16px;">Try adjusting your selected stops, airlines, times or price range.</p>
                <button type="button" class="btn-modify" onclick="resetAllFilters();" style="background:#0d3470; display:inline-block; border-radius:6px; padding:8px 20px;">Clear All Filters</button>
            </div>

            <form action="<?php echo site_url('flight/review'); ?>" method="POST" id="intlPairedBookingForm" style="display:none;">
                <input type="hidden" name="is_roundtrip" value="1">
                <input type="hidden" name="tripType" value="roundtrip">
                <input type="hidden" name="search_fare_type" id="ipf_search_fare_type" value="RS">
                <input type="hidden" name="paired_gross_fare" id="ipf_paired_gross_fare" value="">
                <input type="hidden" name="paired_net_fare" id="ipf_paired_net_fare" value="">
                <input type="hidden" name="onward_sp_amount" id="ipf_onward_sp_amount" value="">
                <input type="hidden" name="return_sp_amount" id="ipf_return_sp_amount" value="">
                <input type="hidden" name="from_city" value="<?php echo htmlspecialchars($search_query['from'] ?? ''); ?>">
                <input type="hidden" name="to_city" value="<?php echo htmlspecialchars($search_query['to'] ?? ''); ?>">
                <input type="hidden" name="tui" id="ipf_tui" value="">
                <input type="hidden" name="return_tui" id="ipf_return_tui" value="">
                <input type="hidden" name="flight_id" id="ipf_flight_id" value="">
                <input type="hidden" name="airline_name" id="ipf_airline_name" value="">
                <input type="hidden" name="airline_logo" id="ipf_airline_logo" value="">
                <input type="hidden" name="flight_number" id="ipf_flight_number" value="">
                <input type="hidden" name="from_code" value="<?php echo htmlspecialchars($search_query['from_code']); ?>">
                <input type="hidden" name="to_code" value="<?php echo htmlspecialchars($search_query['to_code']); ?>">
                <input type="hidden" name="departure_time" id="ipf_departure_time" value="">
                <input type="hidden" name="arrival_time" id="ipf_arrival_time" value="">
                <input type="hidden" name="departure_date" value="<?php echo htmlspecialchars($search_query['date']); ?>">
                <input type="hidden" name="price" id="ipf_price" value="">
                <input type="hidden" name="flight_index" id="ipf_flight_index" value="">
                <input type="hidden" name="duration" id="ipf_duration" value="">
                <input type="hidden" name="stops" id="ipf_stops" value="">
                <input type="hidden" name="via" id="ipf_via" value="">
                <input type="hidden" name="baggage" id="ipf_baggage" value="">
                <input type="hidden" name="aircraft" id="ipf_aircraft" value="">
                <input type="hidden" name="departure_terminal" id="ipf_departure_terminal" value="">
                <input type="hidden" name="arrival_terminal" id="ipf_arrival_terminal" value="">
                <input type="hidden" name="arrival_date" id="ipf_arrival_date" value="">
                <input type="hidden" name="segments" id="ipf_segments" value="">
                <input type="hidden" name="connections" id="ipf_connections" value="">
                <input type="hidden" name="return_airline_name" id="ipf_return_airline_name" value="">
                <input type="hidden" name="return_airline_logo" id="ipf_return_airline_logo" value="">
                <input type="hidden" name="return_flight_number" id="ipf_return_flight_number" value="">
                <input type="hidden" name="return_from_code" value="<?php echo htmlspecialchars($search_query['to_code']); ?>">
                <input type="hidden" name="return_to_code" value="<?php echo htmlspecialchars($search_query['from_code']); ?>">
                <input type="hidden" name="return_departure_time" id="ipf_return_departure_time" value="">
                <input type="hidden" name="return_arrival_time" id="ipf_return_arrival_time" value="">
                <input type="hidden" name="return_date" value="<?php echo htmlspecialchars($search_query['return_date']); ?>">
                <input type="hidden" name="return_departure_date" value="<?php echo htmlspecialchars($search_query['return_date']); ?>">
                <input type="hidden" name="return_price" id="ipf_return_price" value="">
                <input type="hidden" name="return_flight_index" id="ipf_return_flight_index" value="">
                <input type="hidden" name="return_duration" id="ipf_return_duration" value="">
                <input type="hidden" name="return_stops" id="ipf_return_stops" value="">
                <input type="hidden" name="return_via" id="ipf_return_via" value="">
                <input type="hidden" name="return_baggage" id="ipf_return_baggage" value="">
                <input type="hidden" name="return_aircraft" id="ipf_return_aircraft" value="">
                <input type="hidden" name="return_departure_terminal" id="ipf_return_departure_terminal" value="">
                <input type="hidden" name="return_arrival_terminal" id="ipf_return_arrival_terminal" value="">
                <input type="hidden" name="return_arrival_date" id="ipf_return_arrival_date" value="">
                <input type="hidden" name="return_segments" id="ipf_return_segments" value="">
                <input type="hidden" name="return_connections" id="ipf_return_connections" value="">
                <input type="hidden" name="onward_fare_type" value="Retail">
                <input type="hidden" name="return_fare_type" value="Retail">
                <input type="hidden" name="adults" value="<?php echo (int)($search_query['adults'] ?? 1); ?>">
                <input type="hidden" name="children" value="<?php echo (int)($search_query['children'] ?? 0); ?>">
                <input type="hidden" name="infants" value="<?php echo (int)($search_query['infants'] ?? 0); ?>">
                <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?>">
                <input type="hidden" name="flight_type" value="I">
                <input type="hidden" name="is_international" value="1">
                <input type="hidden" name="refundable" id="ipf_refundable" value="1">
                <input type="hidden" name="is_refundable" id="ipf_is_refundable" value="1">
                <input type="hidden" name="onward_refundable" id="ipf_onward_refundable" value="1">
                <input type="hidden" name="return_refundable" id="ipf_return_refundable" value="1">
            </form>

            <script>
            const pairedIntlData = <?php echo json_encode($paired_itineraries); ?>;

            window.toggleIntlExtraLegs = function(cls, btn, count) {
                const els = document.querySelectorAll('.' + cls);
                if (!els.length) return;
                const open = (els[0].style.display === 'none' || els[0].style.display === '');
                els.forEach(el => el.style.display = open ? 'flex' : 'none');
                btn.textContent = open ? 'Show Less -' : (count + ' More Flights +');
            };

            window.toggleIntlCardDetails = function(cardIdx, link) {
                const drawer = document.getElementById('intlDetailsDrawer_' + cardIdx);
                if (!drawer) return;
                const open = (drawer.style.display === 'none' || drawer.style.display === '');
                drawer.style.display = open ? 'block' : 'none';
                if (link) link.textContent = open ? '- Details' : '+ Details';
            };

            window.onSelectIntlLeg = function(cardIdx, sector, radio) {
                const cardObj = pairedIntlData[cardIdx];
                if (!cardObj) return;
                const cardEl = document.getElementById('intl_card_' + cardIdx);
                if (cardEl) {
                    const nameSel = (sector === 'onward') ? ('intl_onward_' + cardIdx) : ('intl_return_' + cardIdx);
                    cardEl.querySelectorAll('input[name="' + nameSel + '"]').forEach(rb => {
                        const lbl = rb.closest('.intl-leg-opt');
                        if (lbl) lbl.classList.toggle('active', rb.checked);
                    });
                }

                const oRadio = document.querySelector('input[name="intl_onward_' + cardIdx + '"]:checked');
                const rRadio = document.querySelector('input[name="intl_return_' + cardIdx + '"]:checked');
                if (!oRadio || !rRadio) return;

                let pairKey = oRadio.value + '||' + rRadio.value;
                let pairMeta = cardObj.valid_pairs ? cardObj.valid_pairs[pairKey] : null;
                if (!pairMeta && cardObj.valid_pairs) {
                    const prefix = (sector === 'onward') ? (oRadio.value + '||') : ('||' + rRadio.value);
                    const matchedKey = Object.keys(cardObj.valid_pairs).find(k => (sector === 'onward' ? k.startsWith(prefix) : k.endsWith(prefix)));
                    if (matchedKey) {
                        pairMeta = cardObj.valid_pairs[matchedKey];
                        const parts = matchedKey.split('||');
                        const targetName = (sector === 'onward') ? ('intl_return_' + cardIdx) : ('intl_onward_' + cardIdx);
                        const targetVal = (sector === 'onward') ? parts[1] : parts[0];
                        const matchRadio = document.querySelector('input[name="' + targetName + '"][value="' + CSS.escape(targetVal) + '"]');
                        if (matchRadio) {
                            matchRadio.checked = true;
                            cardEl.querySelectorAll('input[name="' + targetName + '"]').forEach(rb => {
                                const lbl = rb.closest('.intl-leg-opt');
                                if (lbl) lbl.classList.toggle('active', rb.checked);
                            });
                        }
                    }
                }

                const activeO = (cardObj.onward_options || []).find(o => o.opt_key === (document.querySelector('input[name="intl_onward_' + cardIdx + '"]:checked') || {}).value) || cardObj.onward_options[0];
                const activeR = (cardObj.return_options || []).find(r => r.opt_key === (document.querySelector('input[name="intl_return_' + cardIdx + '"]:checked') || {}).value) || cardObj.return_options[0];
                const priceEl = document.getElementById('intlCardPrice_' + cardIdx);
                const fnO = document.getElementById('intlCardOnwardFn_' + cardIdx);
                const fnR = document.getElementById('intlCardReturnFn_' + cardIdx);
                if (activeO && fnO) fnO.textContent = activeO.flight_number;
                if (activeR && fnR) fnR.textContent = activeR.flight_number;
                if (pairMeta && priceEl) {
                    priceEl.textContent = '₹ ' + Math.round(pairMeta.pair_gross).toLocaleString('en-IN');
                    if (cardEl) cardEl.setAttribute('data-price', pairMeta.pair_gross);
                }
            };

            window.bookIntlPairedCard = function(cardIdx) {
                const cardObj = pairedIntlData[cardIdx];
                if (!cardObj) return;
                const oKey = (document.querySelector('input[name="intl_onward_' + cardIdx + '"]:checked') || {}).value || cardObj.onward_options[0].opt_key;
                const rKey = (document.querySelector('input[name="intl_return_' + cardIdx + '"]:checked') || {}).value || cardObj.return_options[0].opt_key;
                const activeO = (cardObj.onward_options || []).find(o => o.opt_key === oKey) || cardObj.onward_options[0];
                const activeR = (cardObj.return_options || []).find(r => r.opt_key === rKey) || cardObj.return_options[0];
                const pairMeta = (cardObj.valid_pairs && (cardObj.valid_pairs[oKey + '||' + rKey] || Object.values(cardObj.valid_pairs)[0])) || {
                    pair_gross: cardObj.pair_gross,
                    pair_net: cardObj.pair_net,
                    alloc_onward_gross: Math.round(cardObj.pair_gross / 2),
                    alloc_return_gross: cardObj.pair_gross - Math.round(cardObj.pair_gross / 2),
                    sp_onward_amount: Math.round(cardObj.pair_net / 2),
                    sp_return_amount: cardObj.pair_net - Math.round(cardObj.pair_net / 2),
                    onward_index: activeO.flight_index,
                    return_index: activeR.flight_index,
                    tui: activeO.tui || cardObj.tui,
                    return_tui: activeR.tui || cardObj.return_tui
                };

                const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v; };
                setVal('ipf_search_fare_type', cardObj.search_fare_type || 'RS');
                setVal('ipf_paired_gross_fare', pairMeta.pair_gross);
                setVal('ipf_paired_net_fare', pairMeta.pair_net);
                setVal('ipf_onward_sp_amount', pairMeta.sp_onward_amount);
                setVal('ipf_return_sp_amount', pairMeta.sp_return_amount);
                setVal('ipf_tui', pairMeta.tui || cardObj.tui || '');
                setVal('ipf_return_tui', pairMeta.return_tui || cardObj.return_tui || '');
                setVal('ipf_flight_id', pairMeta.tui || cardObj.tui || '');
                setVal('ipf_airline_name', activeO.airline_name);
                setVal('ipf_airline_logo', activeO.airline_logo);
                setVal('ipf_flight_number', activeO.flight_number);
                setVal('ipf_departure_time', activeO.departure_time);
                setVal('ipf_arrival_time', activeO.arrival_time);
                setVal('ipf_price', pairMeta.alloc_onward_gross);
                setVal('ipf_flight_index', pairMeta.onward_index || activeO.flight_index || '');
                setVal('ipf_duration', activeO.duration || '');
                setVal('ipf_stops', activeO.stops || 0);
                setVal('ipf_via', activeO.via || '');
                setVal('ipf_baggage', activeO.baggage || '');
                setVal('ipf_aircraft', activeO.aircraft || '');
                setVal('ipf_departure_terminal', activeO.departure_terminal || '');
                setVal('ipf_arrival_terminal', activeO.arrival_terminal || '');
                setVal('ipf_arrival_date', activeO.arrival_date || '');
                setVal('ipf_segments', JSON.stringify(activeO.segments || []));
                setVal('ipf_connections', JSON.stringify(activeO.connections || []));
                setVal('ipf_return_airline_name', activeR.airline_name);
                setVal('ipf_return_airline_logo', activeR.airline_logo);
                setVal('ipf_return_flight_number', activeR.flight_number);
                setVal('ipf_return_departure_time', activeR.departure_time);
                setVal('ipf_return_arrival_time', activeR.arrival_time);
                setVal('ipf_return_price', pairMeta.alloc_return_gross);
                setVal('ipf_return_flight_index', pairMeta.return_index || activeR.flight_index || '');
                setVal('ipf_return_duration', activeR.duration || '');
                setVal('ipf_return_stops', activeR.stops || 0);
                setVal('ipf_return_via', activeR.via || '');
                setVal('ipf_return_baggage', activeR.baggage || '');
                setVal('ipf_return_aircraft', activeR.aircraft || '');
                setVal('ipf_return_departure_terminal', activeR.departure_terminal || '');
                setVal('ipf_return_arrival_terminal', activeR.arrival_terminal || '');
                setVal('ipf_return_arrival_date', activeR.arrival_date || '');
                setVal('ipf_return_segments', JSON.stringify(activeR.segments || []));
                setVal('ipf_return_connections', JSON.stringify(activeR.connections || []));
                const refFlag = cardObj.refundable ? '1' : '0';
                setVal('ipf_refundable', refFlag);
                setVal('ipf_is_refundable', refFlag);
                setVal('ipf_onward_refundable', refFlag);
                setVal('ipf_return_refundable', refFlag);

                document.getElementById('intlPairedBookingForm').submit();
            };

            window.toggleIntlRtViewMode = function(mode) {
                const pairedWrap = document.getElementById('pairedIntlContainer');
                const splitWrap = document.getElementById('rtCustomSplitWrap');
                const stickyBar = document.getElementById('roundTripStickyBar');
                const btnP = document.getElementById('btnModePaired');
                const btnS = document.getElementById('btnModeSplit');
                if (!pairedWrap || !splitWrap) return;
                if (mode === 'split') {
                    pairedWrap.style.display = 'none';
                    splitWrap.style.display = 'block';
                    if (stickyBar) stickyBar.style.display = '';
                    if (btnP) btnP.classList.remove('active');
                    if (btnS) btnS.classList.add('active');
                } else {
                    pairedWrap.style.display = 'flex';
                    splitWrap.style.display = 'none';
                    if (stickyBar) stickyBar.style.display = 'none';
                    if (btnS) btnS.classList.remove('active');
                    if (btnP) btnP.classList.add('active');
                }
            };
            </script>
            <?php endif; ?>

            <div id="rtCustomSplitWrap" style="<?php echo !empty($isPairedIntlRt) ? 'display:none;' : ''; ?>">
            <!-- ========================================== -->
            <!-- ROUND TRIP DUAL COLUMN SELECTION VIEW     -->
            <!-- ========================================== -->
            <!-- Mobile Round-Trip Sector Selector Tabs -->
            <div class="mobile-rt-sector-tabs" id="mobileRtSectorTabs">
                <button type="button" class="mobile-rt-tab active" id="tabSectorOnward" onclick="switchMobileRtSector('onward')">
                    <span class="m-rt-label"><i class="fa-solid fa-plane-departure"></i> Departure</span>
                    <strong class="m-rt-route"><?php echo htmlspecialchars($search_query['from_code']); ?> &rarr; <?php echo htmlspecialchars($search_query['to_code']); ?></strong>
                    <span class="m-rt-date"><?php echo date('d M, D', strtotime($search_query['date'])); ?></span>
                </button>
                <button type="button" class="mobile-rt-tab" id="tabSectorReturn" onclick="switchMobileRtSector('return')">
                    <span class="m-rt-label"><i class="fa-solid fa-plane-arrival"></i> Return</span>
                    <strong class="m-rt-route"><?php echo htmlspecialchars($search_query['to_code']); ?> &rarr; <?php echo htmlspecialchars($search_query['from_code']); ?></strong>
                    <span class="m-rt-date"><?php echo date('d M, D', strtotime($search_query['return_date'])); ?></span>
                </button>
            </div>

            <div id="rtDualColumnGrid" class="rt-dual-col-grid">
                
                <!-- Left Sector: Onward Departure Flights -->
                <div id="onwardSectorCol" class="active-m-sector">
                    <div style="background: #0d3470; color: #fff; padding: 12px 18px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; opacity: 0.8; display: block;"><i class="fa-solid fa-plane-departure"></i> DEPARTURE FLIGHT</span>
                            <strong style="font-size: 16px;"><?php echo htmlspecialchars($search_query['from_code']); ?> &rarr; <?php echo htmlspecialchars($search_query['to_code']); ?></strong>
                        </div>
                        <span style="font-size: 13px; font-weight: 700; background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 6px;">
                            <?php echo date('d M, D', strtotime($search_query['date'])); ?>
                        </span>
                    </div>

                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 10px 10px; padding: 12px; display: flex; flex-direction: column; gap: 10px;" id="onwardFlightGroup">
                        <?php foreach ($onwardFlights as $idx => $f): 
                            $fSeats = $f['SeatsLeft'] ?? '';
                            $fDepTime = $f['DepartureTime'] ?? '';
                            $fDepHr = (int)substr($fDepTime, 0, 2);
                            $fDepSlot = ($fDepHr >= 5 && $fDepHr < 12) ? 'morning' : (($fDepHr >= 12 && $fDepHr < 18) ? 'afternoon' : (($fDepHr >= 18 && $fDepHr < 23) ? 'evening' : 'night'));
                            preg_match('/(?:(\d+)\s*h)?\s*(?:(\d+)\s*m)?/i', (string)($f['Duration'] ?? ''), $fDurM);
                            $fDurMins = max(15, ((int)($fDurM[1] ?? 0) * 60) + (int)($fDurM[2] ?? 0));
                        ?>
                        <label class="rt-card onward-card <?php echo ($idx === 0) ? 'selected-rt-card' : ''; ?>" data-stops="<?php echo (int)($f['Stops'] ?? 0); ?>" data-airline="<?php echo htmlspecialchars($f['AirlineCode'] ?? '6E'); ?>" data-price="<?php echo (float)$f['Price']; ?>" data-duration-mins="<?php echo $fDurMins; ?>" data-depslot="<?php echo $fDepSlot; ?>" data-refundable="<?php echo !empty($f['Refundable']) ? '1' : '0'; ?>" style="display: block; cursor: pointer; border: 2px solid <?php echo ($idx === 0) ? '#2563eb' : '#e2e8f0'; ?>; border-radius: 8px; padding: 12px; transition: all 0.2s; background: <?php echo ($idx === 0) ? '#eff6ff' : '#fff'; ?>;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <input type="radio" name="selected_onward_idx" value="<?php echo $idx; ?>" <?php echo ($idx === 0) ? 'checked' : ''; ?> style="accent-color: #2563eb;" onchange="updateRoundTripSelection()">
                                    <img src="<?php echo htmlspecialchars($f['AirlineLogo']); ?>" alt="logo" style="height: 24px; width: 24px; object-fit: contain;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($f['AirlineName']); ?>&background=0d3470&color=fff';">
                                    <div>
                                        <strong style="font-size: 13px; color: #0d3470; display: block;"><?php echo htmlspecialchars($f['AirlineName']); ?></strong>
                                        <span style="font-size: 11px; color: #64748b;"><?php echo htmlspecialchars($f['FlightNumber']); ?></span>
                                    </div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span style="font-size: 11px; color: #ef4444; font-weight: 700; display: inline-flex; align-items: center; gap: 3px;"><i class="fa-solid fa-chair"></i> <?php echo $fSeats; ?> Left</span>
                                    <div style="text-align: right;">
                                        <strong style="font-size: 16px; color: #0f172a;">₹ <?php echo number_format($f['Price']); ?></strong>
                                        <span style="font-size: 10px; color: #64748b; display: block;"><?php echo ($total_travelers > 1) ? 'total for ' . $total_travelers . ' travelers' : 'per adult'; ?></span>
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; padding-top: 8px; border-top: 1px dashed #cbd5e1; font-size: 13px;">
                                <div>
                                    <strong style="font-size: 15px; color: #0f172a;"><?php echo htmlspecialchars($f['DepartureTime']); ?></strong>
                                    <span style="color: #64748b; font-size: 11px; display: block;"><?php echo htmlspecialchars($f['FromCode']); ?></span>
                                </div>
                                <div style="text-align: center; color: #64748b; font-size: 11px;">
                                    <span><?php echo htmlspecialchars($f['Duration']); ?></span>
                                    <div style="height: 1px; background: #cbd5e1; width: 50px; margin: 2px auto;"></div>
                                    <span style="color: <?php echo ($f['Stops'] == 0) ? '#16a34a' : '#d97706'; ?>; font-weight: 700;">
                                        <?php 
                                        $layover = !empty($f['via']) ? $f['via'] : (!empty($f['Via']) ? $f['Via'] : '');
                                        echo ($f['Stops'] == 0) ? 'Non Stop' : ($f['Stops'] . ' Stop' . ($layover ? (', Via ' . htmlspecialchars($layover)) : '')); 
                                        ?>
                                    </span>
                                </div>
                                <div style="text-align: right;">
                                    <strong style="font-size: 15px; color: #0f172a;"><?php echo htmlspecialchars($f['ArrivalTime']); ?></strong>
                                    <span style="color: #64748b; font-size: 11px; display: block;"><?php echo htmlspecialchars($f['ToCode']); ?></span>
                                </div>
                            </div>

                            <!-- Notice & Details Link Row (Matching Akbar Travels Screenshot 1) -->
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; padding-top: 6px; border-top: 1px dashed #e2e8f0; font-size: 11.5px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <?php if (!empty($f['Refundable'])): ?>
                                        <span style="color: #16a34a; font-weight: 700; display: inline-flex; align-items: center; gap: 3px;"><i class="fa-solid fa-shield-halved"></i> Refundable</span>
                                    <?php else: ?>
                                        <span style="color: #ea580c; font-weight: 700; display: inline-flex; align-items: center; gap: 3px;"><i class="fa-solid fa-ban"></i> Non-Refundable</span>
                                    <?php endif; ?>
                                    <span style="color: #cbd5e1;">|</span>
                                    <div style="color: #64748b; display: flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-circle-info" style="color: #2563eb; font-size: 11px;"></i>
                                        <span>Meal, Seat are c...</span>
                                        <a href="javascript:void(0);" onclick="openRtModal('onward', <?php echo $idx; ?>, event);" style="color: #0284c7; text-decoration: none; font-weight: 700;">(More)</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0);" onclick="openRtModal('onward', <?php echo $idx; ?>, event);" style="color: #0284c7; font-weight: 700; text-decoration: none; font-size: 12px; display: inline-flex; align-items: center; gap: 3px;">+ Details</a>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right Sector: Return Inbound Flights -->
                <div id="returnSectorCol">
                    <div style="background: #1e3a8a; color: #fff; padding: 12px 18px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; opacity: 0.8; display: block;"><i class="fa-solid fa-plane-arrival"></i> RETURN FLIGHT</span>
                            <strong style="font-size: 16px;"><?php echo htmlspecialchars($search_query['to_code']); ?> &rarr; <?php echo htmlspecialchars($search_query['from_code']); ?></strong>
                        </div>
                        <span style="font-size: 13px; font-weight: 700; background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 6px;">
                            <?php echo date('d M, D', strtotime($search_query['return_date'])); ?>
                        </span>
                    </div>

                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 10px 10px; padding: 12px; display: flex; flex-direction: column; gap: 10px;" id="returnFlightGroup">
                        <?php foreach ($inboundFlights as $rIdx => $rf): 
                            $rfSeats = $rf['SeatsLeft'] ?? rand(3, 9);
                            $rfDepTime = $rf['DepartureTime'] ?? '18:00';
                            $rfDepHr = (int)substr($rfDepTime, 0, 2);
                            $rfDepSlot = ($rfDepHr >= 5 && $rfDepHr < 12) ? 'morning' : (($rfDepHr >= 12 && $rfDepHr < 18) ? 'afternoon' : (($rfDepHr >= 18 && $rfDepHr < 23) ? 'evening' : 'night'));
                            preg_match('/(?:(\d+)\s*h)?\s*(?:(\d+)\s*m)?/i', (string)($rf['Duration'] ?? '2h 15m'), $rfDurM);
                            $rfDurMins = max(15, ((int)($rfDurM[1] ?? 0) * 60) + (int)($rfDurM[2] ?? 0));
                        ?>
                        <label class="rt-card return-card <?php echo ($rIdx === 0) ? 'selected-rt-card' : ''; ?>" data-stops="<?php echo (int)($rf['Stops'] ?? 0); ?>" data-airline="<?php echo htmlspecialchars($rf['AirlineCode'] ?? '6E'); ?>" data-price="<?php echo (float)$rf['Price']; ?>" data-duration-mins="<?php echo $rfDurMins; ?>" data-depslot="<?php echo $rfDepSlot; ?>" data-refundable="<?php echo !empty($rf['Refundable']) ? '1' : '0'; ?>" style="display: block; cursor: pointer; border: 2px solid <?php echo ($rIdx === 0) ? '#2563eb' : '#e2e8f0'; ?>; border-radius: 8px; padding: 12px; transition: all 0.2s; background: <?php echo ($rIdx === 0) ? '#eff6ff' : '#fff'; ?>;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <input type="radio" name="selected_return_idx" value="<?php echo $rIdx; ?>" <?php echo ($rIdx === 0) ? 'checked' : ''; ?> style="accent-color: #2563eb;" onchange="updateRoundTripSelection()">
                                    <img src="<?php echo htmlspecialchars($rf['AirlineLogo']); ?>" alt="logo" style="height: 24px; width: 24px; object-fit: contain;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($rf['AirlineName']); ?>&background=0d3470&color=fff';">
                                    <div>
                                        <strong style="font-size: 13px; color: #0d3470; display: block;"><?php echo htmlspecialchars($rf['AirlineName']); ?></strong>
                                        <span style="font-size: 11px; color: #64748b;"><?php echo htmlspecialchars($rf['FlightNumber']); ?></span>
                                    </div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span style="font-size: 11px; color: #ef4444; font-weight: 700; display: inline-flex; align-items: center; gap: 3px;"><i class="fa-solid fa-chair"></i> <?php echo $rfSeats; ?> Left</span>
                                    <div style="text-align: right;">
                                        <strong style="font-size: 16px; color: #0f172a;">₹ <?php echo number_format($rf['Price']); ?></strong>
                                        <span style="font-size: 10px; color: #64748b; display: block;"><?php echo ($total_travelers > 1) ? 'total for ' . $total_travelers . ' travelers' : 'per adult'; ?></span>
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; padding-top: 8px; border-top: 1px dashed #cbd5e1; font-size: 13px;">
                                <div>
                                    <strong style="font-size: 15px; color: #0f172a;"><?php echo htmlspecialchars($rf['DepartureTime']); ?></strong>
                                    <span style="color: #64748b; font-size: 11px; display: block;"><?php echo htmlspecialchars($rf['FromCode']); ?></span>
                                </div>
                                <div style="text-align: center; color: #64748b; font-size: 11px;">
                                    <span><?php echo htmlspecialchars($rf['Duration']); ?></span>
                                    <div style="height: 1px; background: #cbd5e1; width: 50px; margin: 2px auto;"></div>
                                    <span style="color: <?php echo ($rf['Stops'] == 0) ? '#16a34a' : '#d97706'; ?>; font-weight: 700;">
                                        <?php 
                                        $rLayover = !empty($rf['via']) ? $rf['via'] : (!empty($rf['Via']) ? $rf['Via'] : '');
                                        echo ($rf['Stops'] == 0) ? 'Non Stop' : ($rf['Stops'] . ' Stop' . ($rLayover ? (', Via ' . htmlspecialchars($rLayover)) : '')); 
                                        ?>
                                    </span>
                                </div>
                                <div style="text-align: right;">
                                    <strong style="font-size: 15px; color: #0f172a;"><?php echo htmlspecialchars($rf['ArrivalTime']); ?></strong>
                                    <span style="color: #64748b; font-size: 11px; display: block;"><?php echo htmlspecialchars($rf['ToCode']); ?></span>
                                </div>
                            </div>

                            <!-- Notice & Details Link Row (Matching Akbar Travels Screenshot 1) -->
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; padding-top: 6px; border-top: 1px dashed #e2e8f0; font-size: 11.5px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <?php if (!empty($rf['Refundable'])): ?>
                                        <span style="color: #16a34a; font-weight: 700; display: inline-flex; align-items: center; gap: 3px;"><i class="fa-solid fa-shield-halved"></i> Refundable</span>
                                    <?php else: ?>
                                        <span style="color: #ea580c; font-weight: 700; display: inline-flex; align-items: center; gap: 3px;"><i class="fa-solid fa-ban"></i> Non-Refundable</span>
                                    <?php endif; ?>
                                    <span style="color: #cbd5e1;">|</span>
                                    <div style="color: #64748b; display: flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-circle-info" style="color: #2563eb; font-size: 11px;"></i>
                                        <span>Meal, Seat are c...</span>
                                        <a href="javascript:void(0);" onclick="openRtModal('return', <?php echo $rIdx; ?>, event);" style="color: #0284c7; text-decoration: none; font-weight: 700;">(More)</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0);" onclick="openRtModal('return', <?php echo $rIdx; ?>, event);" style="color: #0284c7; font-weight: 700; text-decoration: none; font-size: 12px; display: inline-flex; align-items: center; gap: 3px;">+ Details</a>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <!-- ========================================== -->
            <!-- FARE OPTIONS SECTION (Akbar Travels Style) -->
            <!-- ========================================== -->
            <div id="fareOptionsSection" style="display: none; margin-bottom: 50px;">
                <!-- Top Header Bar with Back to Search (Screenshot 2 & 3) -->
                <div class="fo-top-header">
                    <div>
                        <h2 style="font-size: 22px; font-weight: 800; color: #0d3470; margin: 0 0 4px 0;">Fare Options</h2>
                        <div style="font-size: 13px; color: #64748b; display: flex; align-items: center; gap: 8px;">
                            <span>Select preferred fare option for each sector</span>
                            <span style="display: inline-block; width: 4px; height: 4px; border-radius: 50%; background: #cbd5e1;"></span>
                            <span id="foHeaderRouteText"><?php echo htmlspecialchars($search_query['from_code']); ?> &#8646; <?php echo htmlspecialchars($search_query['to_code']); ?></span>
                        </div>
                    </div>
                    <div>
                        <button type="button" class="fo-back-btn" onclick="hideFareOptionsView();" title="Return to flight search results">
                            <i class="fa-solid fa-chevron-left" style="font-size: 11px;"></i> <span>Back to Search</span>
                        </button>
                    </div>
                </div>

                <!-- Sector Navigation Tabs (Screenshot 2 & 3) -->
                <div class="fo-sector-tabs-container">
                    <!-- Sector Tab 1: Onward -->
                    <div class="fo-sector-tab active" id="foTabOnward" onclick="switchFoSector('onward')">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="background: #eff6ff; color: #2563eb; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">DEPARTURE</span>
                                <strong style="font-size: 15px; color: #0f172a;" id="foTabOnwardRoute"><?php echo htmlspecialchars($search_query['from_code']); ?> &#10230; <?php echo htmlspecialchars($search_query['to_code']); ?></strong>
                            </div>
                            <span style="font-size: 12px; font-weight: 700; color: #64748b;" id="foTabOnwardDate"><?php echo date('D, d M Y', strtotime($search_query['date'])); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <img id="foTabOnwardLogo" src="https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/6E.png" alt="airline" style="height: 22px; width: 22px; object-fit: contain;">
                                <div>
                                    <strong style="font-size: 13px; color: #0f172a;" id="foTabOnwardFlight">IndiGo 6E-2134</strong>
                                    <span style="font-size: 11px; color: #64748b; margin-left: 6px;" id="foTabOnwardTime">06:00 - 08:15</span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <span id="foTabOnwardBadge" style="background: #eff6ff; color: #2563eb; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-block;">Retail</span>
                                <strong style="font-size: 16px; color: #0d3470; display: block;" id="foTabOnwardPrice">₹ 5,150</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Sector Tab 2: Return -->
                    <div class="fo-sector-tab" id="foTabReturn" onclick="switchFoSector('return')">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="background: #f0fdf4; color: #16a34a; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">RETURN</span>
                                <strong style="font-size: 15px; color: #0f172a;" id="foTabReturnRoute"><?php echo htmlspecialchars($search_query['to_code']); ?> &#10230; <?php echo htmlspecialchars($search_query['from_code']); ?></strong>
                            </div>
                            <span style="font-size: 12px; font-weight: 700; color: #64748b;" id="foTabReturnDate"><?php echo !empty($search_query['return_date']) ? date('D, d M Y', strtotime($search_query['return_date'])) : ''; ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <img id="foTabReturnLogo" src="https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/6E.png" alt="airline" style="height: 22px; width: 22px; object-fit: contain;">
                                <div>
                                    <strong style="font-size: 13px; color: #0f172a;" id="foTabReturnFlight">IndiGo 6E-2135</strong>
                                    <span style="font-size: 11px; color: #64748b; margin-left: 6px;" id="foTabReturnTime">07:30 - 09:45</span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <span id="foTabReturnBadge" style="background: #f0fdf4; color: #16a34a; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-block;">Retail</span>
                                <strong style="font-size: 16px; color: #0d3470; display: block;" id="foTabReturnPrice">₹ 5,150</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Sector Subheader Pill (Screenshots 2 & 3) -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding: 0 4px; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 20px; padding: 6px 16px; font-size: 13px; font-weight: 700; color: #334155; display: inline-flex; align-items: center; gap: 7px;">
                            <i class="fa-solid fa-couch" style="color: #64748b;"></i>
                            <span id="foCabinStartingPill">Economy | Starting at ₹ 5,150</span>
                        </div>
                        <span id="foOptionsCountNotice" style="font-size: 13px;"></span>
                    </div>
                    <div style="font-size: 12.5px; color: #64748b; font-weight: 500;">
                        <i class="fa-solid fa-circle-info" style="color: #0284c7;"></i> All prices are per adult passenger (taxes included)
                    </div>
                </div>

                <!-- Loading State -->
                <div id="foLoadingState" style="display: none; padding: 50px 20px; text-align: center; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <i class="fa-solid fa-circle-notch fa-spin" style="font-size: 32px; color: #0284c7; margin-bottom: 12px;"></i>
                    <div style="font-size: 15px; font-weight: 700; color: #1e293b;">Loading fare family options...</div>
                    <div style="font-size: 13px; color: #64748b; margin-top: 4px;">Checking available branded fare tiers</div>
                </div>

                <!-- Dynamic Cards Grid (Rendered by JS) -->
                <div id="foCardsGrid" class="fo-cards-grid">
                    <!-- Injected dynamically by JS -->
                </div>
            </div>

            </div><!-- /#rtCustomSplitWrap -->

            <!-- Sticky Bottom Round Trip Action Bar (Screenshot 1 & 2) -->
            <div id="roundTripStickyBar" class="rt-sticky-bar" style="<?php echo !empty($isPairedIntlRt) ? 'display:none;' : ''; ?>">
                <div class="rt-bar-inner">
                    
                    <div class="rt-bar-flights-wrap">
                        <!-- Departure Summary -->
                        <div class="rt-bar-flight-item">
                            <span class="rt-bar-badge-depart">DEPART</span>
                            <div class="rt-bar-flight-details">
                                <div class="rt-bar-airline-line">
                                    <strong id="barOnwardAirline">IndiGo 6E-2134</strong>
                                    <span id="barOnwardFareBadge" style="background: #eff6ff; color: #2563eb; font-size: 10.5px; font-weight: 800; padding: 1px 6px; border-radius: 3px; display: none;">Retail</span>
                                </div>
                                <div class="rt-bar-time-line" id="barOnwardTime">06:00 - 08:15 (DEL &rarr; BOM)</div>
                            </div>
                        </div>

                        <div class="rt-bar-divider"></div>

                        <!-- Return Summary -->
                        <div class="rt-bar-flight-item">
                            <span class="rt-bar-badge-return">RETURN</span>
                            <div class="rt-bar-flight-details">
                                <div class="rt-bar-airline-line">
                                    <strong id="barReturnAirline">IndiGo 6E-2135</strong>
                                    <span id="barReturnFareBadge" style="background: #f0fdf4; color: #16a34a; font-size: 10.5px; font-weight: 800; padding: 1px 6px; border-radius: 3px; display: none;">Retail</span>
                                </div>
                                <div class="rt-bar-time-line" id="barReturnTime">07:30 - 09:45 (BOM &rarr; DEL)</div>
                            </div>
                        </div>
                    </div>

                    <div class="rt-bar-action-wrap">
                        <div class="rt-bar-price-box">
                            <span class="rt-bar-price-label">Total Round Trip Fare</span>
                            <strong class="rt-bar-price-val" id="barTotalPrice">₹ 10,300</strong>
                            <a href="javascript:void(0);" onclick="openRtModal('onward', null, event);" class="rt-bar-details-link">Flight Details</a>
                        </div>

                        <form action="<?php echo site_url('flight/review'); ?>" method="POST" id="roundTripBookingForm">
                            <input type="hidden" name="is_roundtrip" value="1">
                            <input type="hidden" name="tripType" value="roundtrip">
                            <input type="hidden" name="from_city" value="<?php echo htmlspecialchars($search_query['from'] ?? ''); ?>">
                            <input type="hidden" name="to_city" value="<?php echo htmlspecialchars($search_query['to'] ?? ''); ?>">
                            <input type="hidden" name="flight_id" id="rt_flight_id" value="">
                            <input type="hidden" name="tui" id="rt_tui" value="<?php echo htmlspecialchars($activeSearchTui); ?>">
                            
                            <!-- Onward Details -->
                            <input type="hidden" name="airline_name" id="rt_airline_name" value="">
                            <input type="hidden" name="airline_logo" id="rt_airline_logo" value="">
                            <input type="hidden" name="flight_number" id="rt_flight_number" value="">
                            <input type="hidden" name="from_code" id="rt_from_code" value="<?php echo htmlspecialchars($search_query['from_code']); ?>">
                            <input type="hidden" name="to_code" id="rt_to_code" value="<?php echo htmlspecialchars($search_query['to_code']); ?>">
                            <input type="hidden" name="departure_time" id="rt_departure_time" value="">
                            <input type="hidden" name="arrival_time" id="rt_arrival_time" value="">
                            <input type="hidden" name="departure_date" value="<?php echo htmlspecialchars($search_query['date']); ?>">
                            <input type="hidden" name="price" id="rt_onward_price" value="">
                            <input type="hidden" name="flight_index" id="rt_flight_index" value="">
                            <input type="hidden" name="duration" id="rt_duration" value="">
                            <input type="hidden" name="stops" id="rt_stops" value="">
                            <input type="hidden" name="via" id="rt_via" value="">
                            <input type="hidden" name="baggage" id="rt_baggage" value="">
                            <input type="hidden" name="aircraft" id="rt_aircraft" value="">
                            <input type="hidden" name="departure_terminal" id="rt_departure_terminal" value="">
                            <input type="hidden" name="arrival_terminal" id="rt_arrival_terminal" value="">
                            <input type="hidden" name="arrival_date" id="rt_arrival_date" value="">
                            <input type="hidden" name="segments" id="rt_segments" value="">
                            <input type="hidden" name="connections" id="rt_connections" value="">
                            
                            <!-- Return Details -->
                            <input type="hidden" name="return_airline_name" id="rt_return_airline_name" value="">
                            <input type="hidden" name="return_airline_logo" id="rt_return_airline_logo" value="">
                            <input type="hidden" name="return_flight_number" id="rt_return_flight_number" value="">
                            <input type="hidden" name="return_from_code" id="rt_return_from_code" value="<?php echo htmlspecialchars($search_query['to_code']); ?>">
                            <input type="hidden" name="return_to_code" id="rt_return_to_code" value="<?php echo htmlspecialchars($search_query['from_code']); ?>">
                            <input type="hidden" name="return_departure_time" id="rt_return_departure_time" value="">
                            <input type="hidden" name="return_arrival_time" id="rt_return_arrival_time" value="">
                            <input type="hidden" name="return_date" value="<?php echo htmlspecialchars($search_query['return_date']); ?>">
                            <input type="hidden" name="return_departure_date" value="<?php echo htmlspecialchars($search_query['return_date']); ?>">
                            <input type="hidden" name="return_price" id="rt_return_price" value="">
                            <input type="hidden" name="return_flight_index" id="rt_return_flight_index" value="">
                            <input type="hidden" name="return_duration" id="rt_return_duration" value="">
                            <input type="hidden" name="return_stops" id="rt_return_stops" value="">
                            <input type="hidden" name="return_via" id="rt_return_via" value="">
                            <input type="hidden" name="return_baggage" id="rt_return_baggage" value="">
                            <input type="hidden" name="return_aircraft" id="rt_return_aircraft" value="">
                            <input type="hidden" name="return_departure_terminal" id="rt_return_departure_terminal" value="">
                            <input type="hidden" name="return_arrival_terminal" id="rt_return_arrival_terminal" value="">
                            <input type="hidden" name="return_arrival_date" id="rt_return_arrival_date" value="">
                            <input type="hidden" name="return_segments" id="rt_return_segments" value="">
                            <input type="hidden" name="return_connections" id="rt_return_connections" value="">

                            <!-- Fare Types (Screenshots 2 & 3) -->
                            <input type="hidden" name="onward_fare_type" id="rt_onward_fare_type" value="Retail">
                            <input type="hidden" name="return_fare_type" id="rt_return_fare_type" value="Retail">
                            <input type="hidden" name="onward_fare_desc" id="rt_onward_fare_desc" value="">
                            <input type="hidden" name="return_fare_desc" id="rt_return_fare_desc" value="">
                            <input type="hidden" name="onward_sibling_fares" id="rt_onward_sibling_fares" value="">
                            <input type="hidden" name="return_sibling_fares" id="rt_return_sibling_fares" value="">

                            <!-- Pax info -->
                            <input type="hidden" name="adults" value="<?php echo htmlspecialchars($search_query['adults'] ?? 1); ?>">
                            <input type="hidden" name="children" value="<?php echo htmlspecialchars($search_query['children'] ?? 0); ?>">
                            <input type="hidden" name="infants" value="<?php echo htmlspecialchars($search_query['infants'] ?? 0); ?>">
                            <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?>">
                            <input type="hidden" name="flight_type" value="<?php echo (!empty($is_international) || ($flight_type ?? '') === 'I' || ($trip_category ?? '') === 'INTERNATIONAL') ? 'I' : 'D'; ?>">
                            <input type="hidden" name="is_international" value="<?php echo (!empty($is_international) || ($flight_type ?? '') === 'I') ? '1' : '0'; ?>">
                            <input type="hidden" name="refundable" id="rt_refundable" value="1">
                            <input type="hidden" name="is_refundable" id="rt_is_refundable" value="1">
                            <input type="hidden" name="onward_refundable" id="rt_onward_refundable" value="1">
                            <input type="hidden" name="return_refundable" id="rt_return_refundable" value="1">

                            <div class="rt-bar-buttons-wrap">
                                <button type="button" id="btnRtStickyBack" class="btn-rt-back" onclick="hideFareOptionsView();" style="display: none;">
                                    <i class="fa-solid fa-arrow-left"></i> <span>Back</span>
                                </button>
                                <button type="button" id="btnRtViewFare" class="btn-rt-view-fare" onclick="showFareOptionsView();">
                                    <span>VIEW FARE</span> <i class="fa-solid fa-angle-right"></i>
                                </button>
                                <button type="button" id="btnRtContinueBooking" class="btn-rt-continue" onclick="submitDirectRoundTripBooking();">
                                    <span id="btnRtContinueText">Continue Booking</span> <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <!-- Akbar Travels Style Flight Details Modal (Screenshot 2) -->
            <div class="rt-modal-overlay" id="rtFlightDetailsModal" onclick="closeRtModal(event)">
                <div class="rt-modal-content" onclick="event.stopPropagation();">
                    <!-- Modal Header -->
                    <div class="rt-modal-header">
                        <h3 class="rt-modal-title">Flight Details</h3>
                        <button type="button" class="rt-modal-close" onclick="closeRtModal()" title="Close"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    <!-- Sector & Info Navigation Tabs -->
                    <div class="rt-modal-tabs" id="rtModalTabs">
                        <button type="button" class="rt-modal-tab active" id="rtTabOnward" onclick="switchRtModalTab('onward')">
                            <i class="fa-solid fa-plane-departure" style="font-size:11px; margin-right:4px;"></i> <?php echo htmlspecialchars($search_query['from_code']); ?> - <?php echo htmlspecialchars($search_query['to_code']); ?>
                        </button>
                        <button type="button" class="rt-modal-tab" id="rtTabReturn" onclick="switchRtModalTab('return')">
                            <i class="fa-solid fa-plane-arrival" style="font-size:11px; margin-right:4px;"></i> <?php echo htmlspecialchars($search_query['to_code']); ?> - <?php echo htmlspecialchars($search_query['from_code']); ?>
                        </button>
                        <button type="button" class="rt-modal-tab" id="rtTabFare" onclick="switchRtModalTab('fare')">
                            Fare Summary &amp; Rules
                        </button>
                        <button type="button" class="rt-modal-tab" id="rtTabBaggage" onclick="switchRtModalTab('baggage')">
                            Baggage Information
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="rt-modal-body">
                        <!-- Pane 1: Flight Information (Screenshot 2) -->
                        <div id="rtPaneFlightInfo" class="rt-modal-pane">
                            <div class="f-info-box">
                                <div class="f-info-header">
                                    <span class="f-info-route" id="rtModalRouteText">Mumbai &#10231; New Delhi , 21 Oct</span>
                                    <div class="f-info-aircraft-badge">
                                        <span><strong>Aircraft:</strong> <span id="rtModalAircraft">Airbus A320</span></span>
                                        <span class="badge-sep">|</span>
                                        <span><strong>Travel Class:</strong> <span id="rtModalCabin">Economy</span></span>
                                    </div>
                                </div>

                                <!-- Dynamic Segments Container -->
                                <div id="rtModalSegmentsContainer"></div>

                                <!-- Bottom Notice Ribbon -->
                                <div class="f-info-bottom-ribbon" style="margin-top:16px;">
                                    <span class="f-ribbon-tag">INFO</span>
                                    <span style="color:#334155; font-size:12px;">Meal, Seat are chargeable.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 2: Fare Summary & Rules -->
                        <div id="rtPaneFareRules" class="rt-modal-pane" style="display:none;">
                            <div class="fare-rules-layout">
                                <!-- Left: Rules Tables -->
                                <div>
                                    <div class="fare-rules-subnav">
                                        <button type="button" class="rule-sub-btn active" id="rtRuleBtnChange" onclick="switchRtRuleSub('change')">DATE CHANGE</button>
                                        <button type="button" class="rule-sub-btn" id="rtRuleBtnCancel" onclick="switchRtRuleSub('cancel')">CANCELLATION FEE</button>
                                    </div>

                                    <div class="rule-sector-title" id="rtRuleSectorTitle"><?php echo htmlspecialchars($search_query['from_code']); ?> - <?php echo htmlspecialchars($search_query['to_code']); ?></div>

                                    <!-- Date Change Fee Subpane -->
                                    <div id="rtSubpaneChange" class="rt-rule-subpane">
                                        <table class="rules-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 65%;">TIMEFRAME (FROM SCHEDULED FLIGHT DEPARTURE)</th>
                                                    <th style="width: 35%; text-align: right;" id="rtThChange">DATE CHANGE</th>
                                                </tr>
                                            </thead>
                                            <tbody id="rtTbodyChange"></tbody>
                                        </table>
                                    </div>

                                    <!-- Cancellation Fee Subpane -->
                                    <div id="rtSubpaneCancel" class="rt-rule-subpane" style="display:none;">
                                        <table class="rules-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 65%;">TIMEFRAME (FROM SCHEDULED FLIGHT DEPARTURE)</th>
                                                    <th style="width: 35%; text-align: right;" id="rtThCancel">CANCELLATION FEE</th>
                                                </tr>
                                            </thead>
                                            <tbody id="rtTbodyCancel"></tbody>
                                        </table>
                                    </div>

                                    <!-- ATO Charges Table -->
                                    <div style="margin-top: 15px;">
                                        <table class="rules-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 65%;">AIRLINE ATO CHARGES</th>
                                                    <th style="width: 35%; text-align: right;">CHARGES</th>
                                                </tr>
                                            </thead>
                                            <tbody id="rtTbodyAto">
                                                <tr><td>Re Schedule</td><td style="text-align: right; font-weight: 700; color: #0d3470;">₹ 300</td></tr>
                                                <tr><td>Cancellation</td><td style="text-align: right; font-weight: 700; color: #0d3470;">₹ 300</td></tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <ul class="rules-disclaimer-list">
                                        <li>* The above data is indicative. Penalties are subject to airline fare rule conditions and policies.</li>
                                        <li>* In case of No-Show or within 24 hours of departure, booking is non-refundable as per standard carrier terms.</li>
                                        <li>* Service fees and payment gateway convenience fees are non-refundable.</li>
                                    </ul>
                                </div>

                                <!-- Right: Fare Breakdown Box -->
                                <div class="f-fare-details-box">
                                    <div class="f-fare-details-header">
                                        <strong style="font-size: 14px; color: #0f172a;">Fare Summary</strong>
                                        <span style="font-size: 11px; font-weight: 700; color: #64748b;" id="rtFarePaxCount">1 Adult</span>
                                    </div>
                                    <div class="f-fare-row">
                                        <span class="f-fare-label">Base Fare</span>
                                        <span class="f-fare-val" id="rtModalBaseFare">₹ 3,750</span>
                                    </div>
                                    <div class="f-fare-group">
                                        <div class="f-fare-row" style="cursor: pointer;" onclick="toggleFareBreakdown(this);">
                                            <span class="f-fare-label" style="display:flex; align-items:center; gap:5px;">
                                                <i class="fa-solid fa-circle-minus f-fare-toggle-icon" style="color: #2563eb; font-size: 12px;"></i>
                                                Surcharges &amp; Taxes
                                            </span>
                                            <span class="f-fare-val" id="rtModalTotalTaxes">₹ 1,400</span>
                                        </div>
                                        <div class="f-fare-subitems" id="rtModalTaxSubitems" style="display: flex;">
                                            <div class="f-fare-subrow"><span>Fuel Surcharge</span><span id="rtTaxFuel">₹ 549</span></div>
                                            <div class="f-fare-subrow"><span>User Dev. Fee</span><span id="rtTaxUdf">₹ 207</span></div>
                                            <div class="f-fare-subrow"><span>K3 Tax</span><span id="rtTaxK3">₹ 350</span></div>
                                            <div class="f-fare-subrow"><span>Airline Misc</span><span id="rtTaxMisc">₹ 294</span></div>
                                        </div>
                                    </div>
                                    <div class="f-fare-total-row">
                                        <span>Total Fare</span>
                                        <span class="f-fare-total-price" id="rtModalTotalFare">₹ 5,150</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 3: Baggage Information -->
                        <div id="rtPaneBaggage" class="rt-modal-pane" style="display:none;">
                            <table class="rules-table">
                                <thead>
                                    <tr>
                                        <th style="width: 30%;">SECTOR</th>
                                        <th style="width: 35%;">CHECK-IN BAGGAGE</th>
                                        <th style="width: 35%;">CABIN BAGGAGE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong style="color: #0d3470;" id="rtBaggageSectorOnward"><?php echo htmlspecialchars($search_query['from_code']); ?> - <?php echo htmlspecialchars($search_query['to_code']); ?></strong></td>
                                        <td id="rtBaggageCheckinOnward"><i class="fa-solid fa-suitcase" style="color:#0ea5e9; margin-right:5px;"></i> As per Airline</td>
                                        <td id="rtBaggageCabinOnward"><i class="fa-solid fa-briefcase" style="color:#64748b; margin-right:5px;"></i> 7 Kg / Adult</td>
                                    </tr>
                                    <tr>
                                        <td><strong style="color: #0d3470;" id="rtBaggageSectorReturn"><?php echo htmlspecialchars($search_query['to_code']); ?> - <?php echo htmlspecialchars($search_query['from_code']); ?></strong></td>
                                        <td id="rtBaggageCheckinReturn"><i class="fa-solid fa-suitcase" style="color:#0ea5e9; margin-right:5px;"></i> As per Airline</td>
                                        <td id="rtBaggageCabinReturn"><i class="fa-solid fa-briefcase" style="color:#64748b; margin-right:5px;"></i> 7 Kg / Adult</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px; font-size:12px; color:#475569; line-height:1.6; margin-top:15px;">
                                <strong style="color:#0f172a; display:block; margin-bottom:4px;"><i class="fa-solid fa-circle-exclamation" style="color:#f59e0b;"></i> Important Baggage Guidelines:</strong>
                                The baggage information is just for reference and subject to change by the operating carrier. Additional charges will apply for excess baggage beyond the permissible limits. Infants are generally allowed 7 Kgs cabin baggage.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
            const onwardData = <?php echo json_encode($onwardFlights); ?>;
            const returnData = <?php echo json_encode($inboundFlights); ?>;
            const rtAirportCityMap = <?php echo json_encode($airportCityMap); ?>;
            const rtSearchQuery = <?php echo json_encode($search_query); ?>;

            let currentRtOnwardIdx = 0;
            let currentRtReturnIdx = 0;
            let activeRtSector = 'onward';
            const rtFareCache = {};

            // Fare Options State (Akbar Travels Style Flow)
            let isFareOptionsMode = false;
            let activeFoSector = 'onward';
            let selectedOnwardFare = { id: 'retail', fare_type: 'Retail', price: 0 };
            let selectedReturnFare = { id: 'retail', fare_type: 'Retail', price: 0 };
            const foOptionsCache = {};

            // Mobile Round Trip Sector Switcher
            window.switchMobileRtSector = function(sector) {
                const tabO = document.getElementById('tabSectorOnward');
                const tabR = document.getElementById('tabSectorReturn');
                const colO = document.getElementById('onwardSectorCol');
                const colR = document.getElementById('returnSectorCol');
                if (!tabO || !tabR || !colO || !colR) return;

                if (sector === 'return') {
                    tabO.classList.remove('active');
                    tabR.classList.add('active');
                    colO.classList.remove('active-m-sector');
                    colR.classList.add('active-m-sector');
                } else {
                    tabR.classList.remove('active');
                    tabO.classList.add('active');
                    colR.classList.remove('active-m-sector');
                    colO.classList.add('active-m-sector');
                }
            };

            function updateRoundTripSelection() {
                const onwardRadio = document.querySelector('input[name="selected_onward_idx"]:checked');
                const returnRadio = document.querySelector('input[name="selected_return_idx"]:checked');

                const oIdx = onwardRadio ? parseInt(onwardRadio.value) : 0;
                const rIdx = returnRadio ? parseInt(returnRadio.value) : 0;

                currentRtOnwardIdx = oIdx;
                currentRtReturnIdx = rIdx;

                const o = onwardData[oIdx] || onwardData[0];
                const r = returnData[rIdx] || returnData[0];

                // Update Visual Card Borders by checked radio state (safe even after DOM sorting)
                document.querySelectorAll('.onward-card').forEach((card) => {
                    const rb = card.querySelector('input[name="selected_onward_idx"]');
                    if (rb && rb.checked) {
                        card.style.borderColor = '#2563eb';
                        card.style.background = '#eff6ff';
                    } else {
                        card.style.borderColor = '#e2e8f0';
                        card.style.background = '#ffffff';
                    }
                });

                document.querySelectorAll('.return-card').forEach((card) => {
                    const rb = card.querySelector('input[name="selected_return_idx"]');
                    if (rb && rb.checked) {
                        card.style.borderColor = '#2563eb';
                        card.style.background = '#eff6ff';
                    } else {
                        card.style.borderColor = '#e2e8f0';
                        card.style.background = '#ffffff';
                    }
                });

                // Update Sticky Bar Text
                if (o) {
                    if (!isFareOptionsMode || !selectedOnwardFare || selectedOnwardFare.flightNumber !== o.FlightNumber) {
                        selectedOnwardFare = { id: 'retail', fare_type: 'Retail', price: parseFloat(o.Price), flightNumber: o.FlightNumber };
                        const elTypeO = document.getElementById('rt_onward_fare_type');
                        if (elTypeO) elTypeO.value = 'Retail';
                        document.getElementById('rt_onward_price').value = o.Price;
                    }

                    document.getElementById('barOnwardAirline').textContent = o.AirlineName + ' ' + o.FlightNumber;
                    document.getElementById('barOnwardTime').textContent = o.DepartureTime + ' - ' + o.ArrivalTime + ' (' + o.FromCode + ' → ' + o.ToCode + ')';
                    
                    document.getElementById('rt_flight_id').value = o.ResultID;
                    document.getElementById('rt_airline_name').value = o.AirlineName;
                    document.getElementById('rt_airline_logo').value = o.AirlineLogo;
                    document.getElementById('rt_flight_number').value = o.FlightNumber;
                    document.getElementById('rt_departure_time').value = o.DepartureTime;
                    document.getElementById('rt_arrival_time').value = o.ArrivalTime;
                    if (!isFareOptionsMode) {
                        document.getElementById('rt_onward_price').value = o.Price;
                    }
                    document.getElementById('rt_flight_index').value = o.FlightIndex || o.flight_index || o.Index || ((o.FlightNumber ? o.FlightNumber.substring(0, 2) : '6E') + '|1');
                    document.getElementById('rt_duration').value = o.Duration || '';
                    document.getElementById('rt_stops').value = (o.Stops !== undefined) ? o.Stops : 0;
                    document.getElementById('rt_via').value = o.via || o.Via || '';
                    const elBagO = document.getElementById('rt_baggage'); if (elBagO) elBagO.value = o.Baggage || '';
                    const elAcO = document.getElementById('rt_aircraft'); if (elAcO) elAcO.value = o.Aircraft || '';
                    const elDepTO = document.getElementById('rt_departure_terminal'); if (elDepTO) elDepTO.value = o.DepartureTerminal || '';
                    const elArrTO = document.getElementById('rt_arrival_terminal'); if (elArrTO) elArrTO.value = o.ArrivalTerminal || '';
                    const elArrDO = document.getElementById('rt_arrival_date'); if (elArrDO) elArrDO.value = o.ArrivalDate || '';
                    const elSegO = document.getElementById('rt_segments'); if (elSegO) elSegO.value = JSON.stringify(o.segments || []);
                    const elConnO = document.getElementById('rt_connections'); if (elConnO) elConnO.value = JSON.stringify(o.connections || []);
                    const elRefO = document.getElementById('rt_onward_refundable');
                    if (elRefO) elRefO.value = (o && o.Refundable) ? '1' : '0';
                    const elRef = document.getElementById('rt_refundable');
                    if (elRef) elRef.value = (o && o.Refundable) ? '1' : '0';
                    const elIsRef = document.getElementById('rt_is_refundable');
                    if (elIsRef) elIsRef.value = (o && o.Refundable) ? '1' : '0';

                    const siblingFaresO = onwardData.filter(item => 
                        item && (item.FlightNumber === o.FlightNumber || item.flight_number === o.flight_number) &&
                        (item.DepartureTime === o.DepartureTime || item.departure_time === o.departure_time)
                    );
                    const elSibO = document.getElementById('rt_onward_sibling_fares');
                    if (elSibO) elSibO.value = JSON.stringify(siblingFaresO);
                }

                if (r) {
                    if (!isFareOptionsMode || !selectedReturnFare || selectedReturnFare.flightNumber !== r.FlightNumber) {
                        selectedReturnFare = { id: 'retail', fare_type: 'Retail', price: parseFloat(r.Price), flightNumber: r.FlightNumber };
                        const elTypeR = document.getElementById('rt_return_fare_type');
                        if (elTypeR) elTypeR.value = 'Retail';
                        document.getElementById('rt_return_price').value = r.Price;
                    }

                    document.getElementById('barReturnAirline').textContent = r.AirlineName + ' ' + r.FlightNumber;
                    document.getElementById('barReturnTime').textContent = r.DepartureTime + ' - ' + r.ArrivalTime + ' (' + r.FromCode + ' → ' + r.ToCode + ')';

                    document.getElementById('rt_return_airline_name').value = r.AirlineName;
                    document.getElementById('rt_return_airline_logo').value = r.AirlineLogo;
                    document.getElementById('rt_return_flight_number').value = r.FlightNumber;
                    document.getElementById('rt_return_departure_time').value = r.DepartureTime;
                    document.getElementById('rt_return_arrival_time').value = r.ArrivalTime;
                    if (!isFareOptionsMode) {
                        document.getElementById('rt_return_price').value = r.Price;
                    }
                    document.getElementById('rt_return_flight_index').value = r.FlightIndex || r.flight_index || r.Index || ((r.FlightNumber ? r.FlightNumber.substring(0, 2) : '6E') + '|1');
                    document.getElementById('rt_return_duration').value = r.Duration || '';
                    document.getElementById('rt_return_stops').value = (r.Stops !== undefined) ? r.Stops : 0;
                    document.getElementById('rt_return_via').value = r.via || r.Via || '';
                    const elBagR = document.getElementById('rt_return_baggage'); if (elBagR) elBagR.value = r.Baggage || '';
                    const elAcR = document.getElementById('rt_return_aircraft'); if (elAcR) elAcR.value = r.Aircraft || '';
                    const elDepTR = document.getElementById('rt_return_departure_terminal'); if (elDepTR) elDepTR.value = r.DepartureTerminal || '';
                    const elArrTR = document.getElementById('rt_return_arrival_terminal'); if (elArrTR) elArrTR.value = r.ArrivalTerminal || '';
                    const elArrDR = document.getElementById('rt_return_arrival_date'); if (elArrDR) elArrDR.value = r.ArrivalDate || '';
                    const elSegR = document.getElementById('rt_return_segments'); if (elSegR) elSegR.value = JSON.stringify(r.segments || []);
                    const elConnR = document.getElementById('rt_return_connections'); if (elConnR) elConnR.value = JSON.stringify(r.connections || []);
                    const elRefR = document.getElementById('rt_return_refundable');
                    if (elRefR) elRefR.value = (r && r.Refundable) ? '1' : '0';

                    const siblingFaresR = returnData.filter(item => 
                        item && (item.FlightNumber === r.FlightNumber || item.flight_number === r.flight_number) &&
                        (item.DepartureTime === r.DepartureTime || item.departure_time === r.departure_time)
                    );
                    const elSibR = document.getElementById('rt_return_sibling_fares');
                    if (elSibR) elSibR.value = JSON.stringify(siblingFaresR);
                }

                // Auto switch tab to return on mobile when onward flight is selected
                if (window.innerWidth <= 768 && window.event && window.event.target && window.event.target.name === 'selected_onward_idx') {
                    setTimeout(function() {
                        if (typeof switchMobileRtSector === 'function') {
                            switchMobileRtSector('return');
                        }
                    }, 220);
                }

                updateStickyTotalPrice();
            }

            // Akbar Travels Style Modal Controls
            function openRtModal(sector, idx, event) {
                if (event) {
                    event.stopPropagation();
                    event.preventDefault();
                }

                if (sector === 'onward') {
                    if (idx !== null && idx !== undefined) currentRtOnwardIdx = idx;
                    activeRtSector = 'onward';
                } else if (sector === 'return') {
                    if (idx !== null && idx !== undefined) currentRtReturnIdx = idx;
                    activeRtSector = 'return';
                } else {
                    // Combined from bottom sticky bar: default to onward tab
                    activeRtSector = 'onward';
                }

                switchRtModalTab(activeRtSector);

                const modal = document.getElementById('rtFlightDetailsModal');
                if (modal) modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            function closeRtModal(event) {
                if (event && event.target && event.target !== document.getElementById('rtFlightDetailsModal') && !event.target.classList.contains('rt-modal-close') && !event.target.closest('.rt-modal-close')) {
                    return;
                }
                const modal = document.getElementById('rtFlightDetailsModal');
                if (modal) modal.style.display = 'none';
                document.body.style.overflow = '';
            }

            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeRtModal();
            });

            function switchRtModalTab(tabKey) {
                const tabs = document.querySelectorAll('.rt-modal-tab');
                tabs.forEach(t => t.classList.remove('active'));

                document.querySelectorAll('.rt-modal-pane').forEach(p => p.style.display = 'none');

                // Close Paired Round Trip view container wrapper when switching sectors on legacy dual column
                if (tabKey === 'onward' || tabKey === 'return') {
                    activeRtSector = tabKey;
                    const tabBtn = document.getElementById(tabKey === 'onward' ? 'rtTabOnward' : 'rtTabReturn');
                    if (tabBtn) tabBtn.classList.add('active');
                    
                    const pane = document.getElementById('rtPaneFlightInfo');
                    if (pane) pane.style.display = 'block';

                    renderRtFlightInfo(activeRtSector);
                } else if (tabKey === 'fare') {
                    const tabBtn = document.getElementById('rtTabFare');
                    if (tabBtn) tabBtn.classList.add('active');

                    const pane = document.getElementById('rtPaneFareRules');
                    if (pane) pane.style.display = 'block';

                    loadRtFareDetails(activeRtSector);
                } else if (tabKey === 'baggage') {
                    const tabBtn = document.getElementById('rtTabBaggage');
                    if (tabBtn) tabBtn.classList.add('active');

                    const pane = document.getElementById('rtPaneBaggage');
                    if (pane) pane.style.display = 'block';
                    updateRtModalBaggage();
                }
            }

            function updateRtModalBaggage() {
                const o = onwardData[currentRtOnwardIdx] || onwardData[0] || {};
                const r = returnData[currentRtReturnIdx] || returnData[0] || {};
                const elO = document.getElementById('rtBaggageCheckinOnward');
                const elR = document.getElementById('rtBaggageCheckinReturn');
                const fmtBag = (val) => val ? String(val).trim() + ' / Adult' : 'As per Airline';
                if (elO) elO.innerHTML = `<i class="fa-solid fa-suitcase" style="color:#0ea5e9; margin-right:5px;"></i> ${fmtBag(o.Baggage || '')}`;
                if (elR) elR.innerHTML = `<i class="fa-solid fa-suitcase" style="color:#0ea5e9; margin-right:5px;"></i> ${fmtBag(r.Baggage || '')}`;
            }

            function switchRtRuleSub(type) {
                const btnChange = document.getElementById('rtRuleBtnChange');
                const btnCancel = document.getElementById('rtRuleBtnCancel');
                const paneChange = document.getElementById('rtSubpaneChange');
                const paneCancel = document.getElementById('rtSubpaneCancel');

                if (type === 'change') {
                    btnChange.classList.add('active');
                    btnCancel.classList.remove('active');
                    paneChange.style.display = 'block';
                    paneCancel.style.display = 'none';
                } else {
                    btnCancel.classList.add('active');
                    btnChange.classList.remove('active');
                    paneCancel.style.display = 'block';
                    paneChange.style.display = 'none';
                }
            }

            // Render Segment Legs into Modal (Live API Segments or Honest Summary)
            function renderRtFlightInfo(sector) {
                updateRtModalBaggage();
                const isO = (sector === 'onward');
                const f = isO ? (onwardData[currentRtOnwardIdx] || onwardData[0]) : (returnData[currentRtReturnIdx] || returnData[0]);
                if (!f) return;

                const escRt = (v) => String(v === undefined || v === null ? '' : v)
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                const fmtRtDate = (dateStr) => {
                    if (!dateStr) return '';
                    try {
                        const d = new Date(String(dateStr).slice(0, 10) + 'T00:00:00');
                        if (!isNaN(d.getTime())) {
                            const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                            const days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
                            return `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${String(d.getFullYear()).slice(-2)}`;
                        }
                    } catch (e) {}
                    return dateStr;
                };

                const fromCode = (f.FromCode || (isO ? rtSearchQuery.from_code : rtSearchQuery.to_code) || '').toUpperCase();
                const toCode = (f.ToCode || (isO ? rtSearchQuery.to_code : rtSearchQuery.from_code) || '').toUpperCase();
                const depDateStr = f.DepartureDate || (isO ? rtSearchQuery.date : rtSearchQuery.return_date) || '';
                const arrDateStr = f.ArrivalDate || depDateStr;

                const fromCity = (rtAirportCityMap[fromCode] && rtAirportCityMap[fromCode].city) || fromCode;
                const toCity = (rtAirportCityMap[toCode] && rtAirportCityMap[toCode].city) || toCode;
                const fromAirport = (rtAirportCityMap[fromCode] && rtAirportCityMap[fromCode].name) || (fromCode ? (fromCode + ' Airport') : '');
                const toAirport = (rtAirportCityMap[toCode] && rtAirportCityMap[toCode].name) || (toCode ? (toCode + ' Airport') : '');
                const depTerminal = f.DepartureTerminal || '';
                const arrTerminal = f.ArrivalTerminal || '';

                let routeDateFormatted = depDateStr;
                try {
                    const d = new Date(String(depDateStr).slice(0, 10) + 'T00:00:00');
                    if (!isNaN(d.getTime())) {
                        const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                        routeDateFormatted = `${d.getDate()} ${months[d.getMonth()]}`;
                    }
                } catch(e) {}

                document.getElementById('rtModalRouteText').textContent = `${fromCity} ➔ ${toCity} , ${routeDateFormatted}`;
                document.getElementById('rtModalAircraft').textContent = f.Aircraft || '—';
                document.getElementById('rtModalCabin').textContent = rtSearchQuery.cabin_class || 'Economy';

                const stops = parseInt(f.Stops || 0);
                const viaCode = String(f.via || f.Via || '').toUpperCase();
                const viaCity = viaCode ? ((rtAirportCityMap[viaCode] && rtAirportCityMap[viaCode].city) || viaCode) : '';
                const segs = Array.isArray(f.segments) ? f.segments : (Array.isArray(f.Segments) ? f.Segments : []);
                const conns = Array.isArray(f.connections) ? f.connections : (Array.isArray(f.Connections) ? f.Connections : []);

                const container = document.getElementById('rtModalSegmentsContainer');
                let html = '';

                if (segs.length >= 2) {
                    segs.forEach((seg, idx) => {
                        const sFrom = String(seg.from_code || fromCode).toUpperCase();
                        const sTo   = String(seg.to_code || toCode).toUpperCase();
                        const sFromCity = seg.from_city || (rtAirportCityMap[sFrom] && rtAirportCityMap[sFrom].city) || sFrom;
                        const sToCity   = seg.to_city || (rtAirportCityMap[sTo] && rtAirportCityMap[sTo].city) || sTo;
                        const sFromAp   = seg.from_airport || (rtAirportCityMap[sFrom] && rtAirportCityMap[sFrom].name) || (sFrom + ' Airport');
                        const sToAp     = seg.to_airport || (rtAirportCityMap[sTo] && rtAirportCityMap[sTo].name) || (sTo + ' Airport');
                        const sFromTerm = seg.from_terminal || '';
                        const sToTerm   = seg.to_terminal || '';
                        const sAirline  = seg.airline_name || f.AirlineName || '';
                        const sLogo     = seg.airline_logo || f.AirlineLogo || '';
                        const sFn       = seg.flight_number || f.FlightNumber || '';
                        const sDepTime  = seg.departure_time || f.DepartureTime || '';
                        const sArrTime  = seg.arrival_time || f.ArrivalTime || '';
                        const sDepDate  = fmtRtDate(seg.departure_date || depDateStr);
                        const sArrDate  = fmtRtDate(seg.arrival_date || seg.departure_date || arrDateStr);
                        const sDur      = seg.duration || '';

                        html += `
                        <div class="f-leg-card" style="padding: 10px 0;">
                            <div class="f-leg-airline">
                                <img src="${escRt(sLogo)}" alt="logo" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(sAirline)}&background=0d3470&color=fff';" style="width: 38px; height: 38px; object-fit: contain;">
                                <div class="f-leg-airline-name">
                                    <strong>${escRt(sAirline)}</strong>
                                    <span>${escRt(sFn)}</span>
                                </div>
                            </div>
                            <div class="f-leg-point">
                                <span class="f-point-time">${escRt(sDepTime)}</span>
                                <span class="f-point-date">${escRt(sDepDate)}</span>
                                <span class="f-point-city">${escRt(sFromCity)} [${escRt(sFrom)}]</span>
                                <span class="f-point-airport">${escRt(sFromAp)}</span>
                                ${sFromTerm ? `<span class="f-point-terminal">${escRt(sFromTerm)}</span>` : ''}
                            </div>
                            <div class="f-leg-mid">
                                ${sDur ? `<span class="f-leg-duration">${escRt(sDur)}</span>` : ''}
                                <div class="f-leg-flight-line"><i class="fa-solid fa-plane"></i></div>
                            </div>
                            <div class="f-leg-point">
                                <span class="f-point-time">${escRt(sArrTime)}</span>
                                <span class="f-point-date">${escRt(sArrDate)}</span>
                                <span class="f-point-city">${escRt(sToCity)} [${escRt(sTo)}]</span>
                                <span class="f-point-airport">${escRt(sToAp)}</span>
                                ${sToTerm ? `<span class="f-point-terminal">${escRt(sToTerm)}</span>` : ''}
                            </div>
                        </div>`;

                        if (idx < segs.length - 1) {
                            const conn = conns[idx] || {};
                            const cCode = String(conn.airport_code || sTo).toUpperCase();
                            const cLabel = conn.full_label || ((conn.airport_name || sToAp) + ' (' + cCode + ')');
                            const cDur = conn.duration || '';
                            html += `
                            <div style="background: #0284c7; color: #ffffff; padding: 9px 18px; border-radius: 6px; font-size: 12px; font-weight: 700; text-align: center; margin: 12px 0; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                <i class="fa-solid fa-plane-circle-exclamation" style="font-size: 13px;"></i>
                                <span>Change planes at ${escRt(cLabel)}${cDur ? '. Connecting Time: ' + escRt(cDur) : ''}</span>
                            </div>`;
                        }
                    });
                } else {
                    const stopLabel = stops === 0 ? 'Non Stop' : `${stops} ${stops > 1 ? 'Stops' : 'Stop'}${viaCode ? (' Via ' + (viaCity || viaCode)) : ''}`;
                    html = `
                    <div class="f-leg-card" style="padding: 15px 0;">
                        <div class="f-leg-airline">
                            <img src="${escRt(f.AirlineLogo)}" alt="logo" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(f.AirlineName)}&background=0d3470&color=fff';" style="width: 38px; height: 38px; object-fit: contain;">
                            <div class="f-leg-airline-name">
                                <strong>${escRt(f.AirlineName)}</strong>
                                <span>${escRt(f.FlightNumber)}</span>
                            </div>
                        </div>
                        <div class="f-leg-point">
                            <span class="f-point-time">${escRt(f.DepartureTime)}</span>
                            <span class="f-point-date">${escRt(fmtRtDate(depDateStr))}</span>
                            <span class="f-point-city">${escRt(fromCity)} [${escRt(fromCode)}]</span>
                            <span class="f-point-airport">${escRt(fromAirport)}</span>
                            ${depTerminal ? `<span class="f-point-terminal">${escRt(depTerminal)}</span>` : ''}
                        </div>
                        <div class="f-leg-mid">
                            <span class="f-leg-duration">${escRt(f.Duration || '—')}</span>
                            <div class="f-leg-flight-line"><i class="fa-solid fa-plane"></i></div>
                            <span style="font-size: 11px; color: ${stops === 0 ? '#16a34a' : '#b45309'}; font-weight: 700;">${escRt(stopLabel)}</span>
                        </div>
                        <div class="f-leg-point">
                            <span class="f-point-time">${escRt(f.ArrivalTime)}</span>
                            <span class="f-point-date">${escRt(fmtRtDate(arrDateStr))}</span>
                            <span class="f-point-city">${escRt(toCity)} [${escRt(toCode)}]</span>
                            <span class="f-point-airport">${escRt(toAirport)}</span>
                            ${arrTerminal ? `<span class="f-point-terminal">${escRt(arrTerminal)}</span>` : ''}
                        </div>
                    </div>`;
                }

                container.innerHTML = html;
            }

            // Dynamic Fare Rules & Breakdown loader
            function loadRtFareDetails(sector) {
                const isO = (sector === 'onward');
                const f = isO ? (onwardData[currentRtOnwardIdx] || onwardData[0]) : (returnData[currentRtReturnIdx] || returnData[0]);
                if (!f) return;

                const fromCode = isO ? rtSearchQuery.from_code : rtSearchQuery.to_code;
                const toCode = isO ? rtSearchQuery.to_code : rtSearchQuery.from_code;

                document.getElementById('rtRuleSectorTitle').textContent = `${fromCode} - ${toCode}`;

                const price = parseFloat(f.Price) || 5150;
                const baseFare = Math.round(price * 0.72);
                const taxes = Math.max(0, price - baseFare);
                const taxFuel = 549;
                const taxUdf = 207;
                const taxK3 = Math.round(Math.max(0, taxes - (taxFuel + taxUdf)) * 0.45);
                const taxMisc = Math.max(0, taxes - (taxFuel + taxUdf + taxK3));

                document.getElementById('rtModalBaseFare').textContent = '₹ ' + baseFare.toLocaleString('en-IN');
                document.getElementById('rtModalTotalTaxes').textContent = '₹ ' + taxes.toLocaleString('en-IN');
                document.getElementById('rtModalTotalFare').textContent = '₹ ' + price.toLocaleString('en-IN');
                document.getElementById('rtTaxFuel').textContent = '₹ ' + taxFuel.toLocaleString('en-IN');
                document.getElementById('rtTaxUdf').textContent = '₹ ' + taxUdf.toLocaleString('en-IN');
                document.getElementById('rtTaxK3').textContent = '₹ ' + taxK3.toLocaleString('en-IN');
                document.getElementById('rtTaxMisc').textContent = '₹ ' + taxMisc.toLocaleString('en-IN');

                const airline = (f.AirlineCode || '6E').toUpperCase();
                let changeRows = [
                    { desc: '0 HRS - 24 HRS To Departure', amount: 'Not-Permitted' },
                    { desc: '24 HRS - 999 Days To Departure', amount: '₹ 3,000' }
                ];
                let cancelRows = [
                    { desc: '0 HRS - 24 HRS To Departure', amount: 'Non-Refundable' },
                    { desc: '24 HRS - 999 Days To Departure', amount: '₹ 3,500' }
                ];

                if (airline === 'AI') {
                    changeRows = [
                        { desc: 'Before 24 Hrs', amount: '₹ 3,500' },
                        { desc: 'Within 24 Hrs', amount: 'Non Changeable' }
                    ];
                    cancelRows = [
                        { desc: 'Before 24 Hrs', amount: '₹ 4,500' },
                        { desc: 'Within 24 Hrs', amount: 'Non Refundable' }
                    ];
                }

                renderRtRulesTable(changeRows, cancelRows);

                // Fetch live Benz API fare breakdown and rules if available
                const cacheKey = (f.ResultID || '') + '_' + airline + '_' + price;
                if (rtFareCache[cacheKey]) {
                    applyRtLiveFareData(rtFareCache[cacheKey]);
                    return;
                }

                const postData = new URLSearchParams();
                postData.append('tui', f.ResultID || '');
                postData.append('airline', airline);
                postData.append('flight_number', f.FlightNumber || '');
                postData.append('price', price);
                postData.append('from', fromCode);
                postData.append('to', toCode);
                postData.append('index', f.FlightIndex || (airline + '|1'));

                fetch('<?php echo site_url('flight/ajax_fare_details'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: postData.toString()
                })
                .then(r => r.json())
                .then(res => {
                    if (res && res.status === 'success') {
                        rtFareCache[cacheKey] = res;
                        applyRtLiveFareData(res);
                    }
                })
                .catch(() => {});
            }

            function renderRtRulesTable(changeRows, cancelRows) {
                const tbodyChange = document.getElementById('rtTbodyChange');
                const tbodyCancel = document.getElementById('rtTbodyCancel');

                tbodyChange.innerHTML = changeRows.map(r => `
                    <tr>
                        <td>${r.desc}</td>
                        <td style="text-align: right; font-weight: 700; color: #0d3470;">${r.amount}</td>
                    </tr>
                `).join('');

                tbodyCancel.innerHTML = cancelRows.map(r => `
                    <tr>
                        <td>${r.desc}</td>
                        <td style="text-align: right; font-weight: 700; color: #ef4444;">${r.amount}</td>
                    </tr>
                `).join('');
            }

            function applyRtLiveFareData(data) {
                if (!data) return;
                if (data.fare) {
                    if (data.fare.base_fare) document.getElementById('rtModalBaseFare').textContent = '₹ ' + parseFloat(data.fare.base_fare).toLocaleString('en-IN');
                    if (data.fare.total_tax) document.getElementById('rtModalTotalTaxes').textContent = '₹ ' + parseFloat(data.fare.total_tax).toLocaleString('en-IN');
                    if (data.fare.total_fare) document.getElementById('rtModalTotalFare').textContent = '₹ ' + parseFloat(data.fare.total_fare).toLocaleString('en-IN');
                }
                if (data.rules) {
                    if (data.rules.change_rows && data.rules.cancel_rows) {
                        renderRtRulesTable(data.rules.change_rows, data.rules.cancel_rows);
                    }
                }
            }

            // =========================================================
            // AKBAR TRAVELS STYLE FARE OPTIONS CONTROLLER
            // =========================================================
            function submitDirectRoundTripBooking() {
                if (!isFareOptionsMode) {
                    updateRoundTripSelection();
                }
                const form = document.getElementById('roundTripBookingForm');
                if (form) form.submit();
            }

            function handleRtStickyAction() {
                submitDirectRoundTripBooking();
            }

            function showFareOptionsView() {
                isFareOptionsMode = true;
                const o = onwardData[currentRtOnwardIdx] || onwardData[0];
                const r = returnData[currentRtReturnIdx] || returnData[0];

                // Hide results grid & sidebar
                const grid = document.getElementById('rtDualColumnGrid');
                if (grid) grid.style.display = 'none';

                const mTabs = document.getElementById('mobileRtSectorTabs');
                if (mTabs) mTabs.style.display = 'none';

                const mFilterBar = document.querySelector('.mobile-filter-bar-wrap');
                if (mFilterBar) mFilterBar.style.display = 'none';

                const sidebar = document.querySelector('.filters-sidebar');
                if (sidebar) sidebar.style.display = 'none';

                const layoutGrid = document.querySelector('.layout-grid');
                if (layoutGrid) layoutGrid.style.gridTemplateColumns = '1fr';

                // Update Header Route Text
                const foRoute = document.getElementById('foHeaderRouteText');
                if (foRoute && o && r) {
                    foRoute.textContent = (o.FromCode || rtSearchQuery.from_code) + ' ⇌ ' + (o.ToCode || rtSearchQuery.to_code);
                }

                // Update Sector Tab 1 (Onward)
                if (o) {
                    const rText = document.getElementById('foTabOnwardRoute');
                    if (rText) rText.innerHTML = (o.FromCode || rtSearchQuery.from_code) + ' &#10230; ' + (o.ToCode || rtSearchQuery.to_code);
                    const fltText = document.getElementById('foTabOnwardFlight');
                    if (fltText) fltText.textContent = o.AirlineName + ' ' + o.FlightNumber;
                    const timeText = document.getElementById('foTabOnwardTime');
                    if (timeText) timeText.textContent = o.DepartureTime + ' - ' + o.ArrivalTime;
                    const logo = document.getElementById('foTabOnwardLogo');
                    if (logo) logo.src = o.AirlineLogo || 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/6E.png';
                    const badge = document.getElementById('foTabOnwardBadge');
                    if (badge) badge.textContent = selectedOnwardFare.fare_type || 'Retail';
                    const pElem = document.getElementById('foTabOnwardPrice');
                    if (pElem) pElem.textContent = '₹ ' + (selectedOnwardFare.price || parseFloat(o.Price)).toLocaleString('en-IN');
                }

                // Update Sector Tab 2 (Return)
                if (r) {
                    const rText = document.getElementById('foTabReturnRoute');
                    if (rText) rText.innerHTML = (r.FromCode || rtSearchQuery.to_code) + ' &#10230; ' + (r.ToCode || rtSearchQuery.from_code);
                    const fltText = document.getElementById('foTabReturnFlight');
                    if (fltText) fltText.textContent = r.AirlineName + ' ' + r.FlightNumber;
                    const timeText = document.getElementById('foTabReturnTime');
                    if (timeText) timeText.textContent = r.DepartureTime + ' - ' + r.ArrivalTime;
                    const logo = document.getElementById('foTabReturnLogo');
                    if (logo) logo.src = r.AirlineLogo || 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/6E.png';
                    const badge = document.getElementById('foTabReturnBadge');
                    if (badge) badge.textContent = selectedReturnFare.fare_type || 'Retail';
                    const pElem = document.getElementById('foTabReturnPrice');
                    if (pElem) pElem.textContent = '₹ ' + (selectedReturnFare.price || parseFloat(r.Price)).toLocaleString('en-IN');
                }

                // Update Sticky Bar for Fare Options Mode
                const btnViewFare = document.getElementById('btnRtViewFare');
                if (btnViewFare) btnViewFare.style.display = 'none';

                const stickyBack = document.getElementById('btnRtStickyBack');
                if (stickyBack) stickyBack.style.display = 'inline-flex';

                const btnContinueText = document.getElementById('btnRtContinueText');
                if (btnContinueText) btnContinueText.textContent = 'Continue Booking';

                const onwardBadge = document.getElementById('barOnwardFareBadge');
                if (onwardBadge) {
                    onwardBadge.textContent = selectedOnwardFare.fare_type || 'Retail';
                    onwardBadge.style.display = 'inline-block';
                }
                const returnBadge = document.getElementById('barReturnFareBadge');
                if (returnBadge) {
                    returnBadge.textContent = selectedReturnFare.fare_type || 'Retail';
                    returnBadge.style.display = 'inline-block';
                }

                // Show Fare Options Section
                const foSection = document.getElementById('fareOptionsSection');
                if (foSection) foSection.style.display = 'block';

                // Load initial sector (onward)
                switchFoSector('onward');

                foSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            function hideFareOptionsView() {
                isFareOptionsMode = false;

                const foSection = document.getElementById('fareOptionsSection');
                if (foSection) foSection.style.display = 'none';

                const grid = document.getElementById('rtDualColumnGrid');
                if (grid) grid.style.display = '';

                const mTabs = document.getElementById('mobileRtSectorTabs');
                if (mTabs) mTabs.style.display = '';

                const mFilterBar = document.querySelector('.mobile-filter-bar-wrap');
                if (mFilterBar) mFilterBar.style.display = '';

                const sidebar = document.querySelector('.filters-sidebar');
                if (sidebar) sidebar.style.display = '';

                const layoutGrid = document.querySelector('.layout-grid');
                if (layoutGrid) layoutGrid.style.gridTemplateColumns = '';

                // Restore Sticky Bar to View Fare mode
                const btnViewFare = document.getElementById('btnRtViewFare');
                if (btnViewFare) btnViewFare.style.display = 'inline-flex';

                const stickyBack = document.getElementById('btnRtStickyBack');
                if (stickyBack) stickyBack.style.display = 'none';

                const btnContinueText = document.getElementById('btnRtContinueText');
                if (btnContinueText) btnContinueText.textContent = 'Continue Booking';

                const onwardBadge = document.getElementById('barOnwardFareBadge');
                if (onwardBadge) onwardBadge.style.display = 'none';
                const returnBadge = document.getElementById('barReturnFareBadge');
                if (returnBadge) returnBadge.style.display = 'none';

                updateStickyTotalPrice();

                if (grid) grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            function switchFoSector(sector) {
                activeFoSector = sector;
                const tabOnward = document.getElementById('foTabOnward');
                const tabReturn = document.getElementById('foTabReturn');

                if (sector === 'onward') {
                    if (tabOnward) tabOnward.classList.add('active');
                    if (tabReturn) tabReturn.classList.remove('active');
                } else {
                    if (tabReturn) tabReturn.classList.add('active');
                    if (tabOnward) tabOnward.classList.remove('active');
                }

                loadFareOptions(sector);
            }

            function loadFareOptions(sector) {
                const o = onwardData[currentRtOnwardIdx] || onwardData[0];
                const r = returnData[currentRtReturnIdx] || returnData[0];
                const flt = (sector === 'onward') ? o : r;
                if (!flt) return;

                const cacheKey = sector + '_' + (flt.FlightNumber || '') + '_' + flt.Price;
                if (foOptionsCache[cacheKey]) {
                    renderFareOptionCards(sector, foOptionsCache[cacheKey]);
                    return;
                }

                const loader = document.getElementById('foLoadingState');
                const cardsGrid = document.getElementById('foCardsGrid');
                if (loader) loader.style.display = 'block';
                if (cardsGrid) cardsGrid.innerHTML = '';

                const fd = new FormData();
                fd.append('sector', sector);
                fd.append('airline', flt.AirlineCode || '6E');
                fd.append('flight_number', flt.FlightNumber || '');
                fd.append('price', flt.Price || 4999);
                fd.append('from', flt.FromCode || (sector === 'onward' ? rtSearchQuery.from_code : rtSearchQuery.to_code));
                fd.append('to', flt.ToCode || (sector === 'onward' ? rtSearchQuery.to_code : rtSearchQuery.from_code));
                fd.append('date', sector === 'onward' ? rtSearchQuery.date : (rtSearchQuery.return_date || ''));
                fd.append('cabin', rtSearchQuery.cabin_class || 'Economy');
                // Pass TUI and flight index for live Benz API SmartPricer lookup
                fd.append('tui', '<?php echo htmlspecialchars($activeSearchTui); ?>');
                fd.append('flight_index', flt.FlightIndex || flt.flight_index || flt.Index || ((flt.AirlineCode || '6E') + '|1'));

                // Pass sibling fares for same flight from search results if available
                const allFltData = (sector === 'onward' ? onwardData : returnData) || [];
                const siblingFares = allFltData.filter(item => 
                    item && (item.FlightNumber === flt.FlightNumber || item.flight_number === flt.flight_number) &&
                    (item.DepartureTime === flt.DepartureTime || item.departure_time === flt.departure_time)
                );
                if (siblingFares.length > 0) {
                    fd.append('sibling_fares', JSON.stringify(siblingFares));
                }
                // Multiple fare families exist only if Benz API returned more than 1 fare for this flight
                fd.append('has_fare_options', siblingFares.length > 1 ? '1' : '0');

                fetch('<?php echo site_url('flight/ajax_fare_options'); ?>', {
                    method: 'POST',
                    body: fd
                })
                .then(res => res.json())
                .then(data => {
                    if (loader) loader.style.display = 'none';
                    if (data && data.status === 'success') {
                        foOptionsCache[cacheKey] = data;
                        renderFareOptionCards(sector, data);
                    } else {
                        fallbackFareOptions(sector, flt);
                    }
                })
                .catch(err => {
                    console.error('Error fetching fare options:', err);
                    if (loader) loader.style.display = 'none';
                    fallbackFareOptions(sector, flt);
                });
            }

            function renderFareOptionCards(sector, data) {
                const grid = document.getElementById('foCardsGrid');
                if (!grid) return;

                const options = data.options || [];
                const flt = (sector === 'onward') ? (onwardData[currentRtOnwardIdx] || onwardData[0]) : (returnData[currentRtReturnIdx] || returnData[0]);
                const currentSelected = (sector === 'onward') ? selectedOnwardFare : selectedReturnFare;

                // Update Cabin / Starting pill (Screenshot 2 & 3: "Economy | Starting at ₹ 7,028")
                const pill = document.getElementById('foCabinStartingPill');
                if (pill) {
                    pill.textContent = (rtSearchQuery.cabin_class || 'Economy') + ' | Starting at ₹ ' + (parseFloat(data.starting_price || flt.Price)).toLocaleString('en-IN');
                }

                const notice = document.getElementById('foOptionsCountNotice');
                if (notice) {
                    if (!data.has_multiple_fares || options.length <= 1) {
                        notice.innerHTML = '<span style="color:#0284c7; font-weight:700;"><i class="fa-solid fa-circle-check"></i> Standard Retail fare is available for this sector</span>';
                    } else {
                        notice.innerHTML = '<span style="color:#16a34a; font-weight:700;"><i class="fa-solid fa-sparkles"></i> ' + options.length + ' Fare Families available</span>';
                    }
                }

                // If only 1 option (Screenshot 3), style grid with max-width: 440px
                if (options.length === 1) {
                    grid.style.gridTemplateColumns = 'minmax(320px, 440px)';
                } else {
                    grid.style.gridTemplateColumns = 'repeat(auto-fit, minmax(290px, 1fr))';
                }

                let html = '';
                options.forEach(opt => {
                    const isSelected = (currentSelected.id === opt.id || (!currentSelected.id && opt.is_default));
                    const priceNum = parseFloat(opt.price);

                    html += `
                    <div class="fo-card ${isSelected ? 'selected' : ''}" id="fo_card_${sector}_${opt.id}">
                        ${opt.badge ? `
                            <div class="fo-badge" style="background: ${opt.badge_color || '#16a34a'}; color: #fff;">
                                ${opt.badge_icon ? `<i class="${opt.badge_icon}"></i>` : ''} ${opt.badge}
                            </div>
                        ` : ''}

                        <div>
                            <div class="fo-tier-title">${opt.title}</div>
                            <div class="fo-price-box">
                                <span class="fo-price-amount">₹ ${priceNum.toLocaleString('en-IN')}</span>
                                <span class="fo-price-sub">/ adult</span>
                                ${opt.price_diff > 0 ? `<div style="font-size: 11px; color: #16a34a; font-weight: 700; margin-top: 2px;">+ ₹ ${opt.price_diff.toLocaleString('en-IN')} difference</div>` : `<div style="font-size: 11px; color: #64748b; margin-top: 2px;">Base economy fare</div>`}
                            </div>

                            <ul class="fo-perks-list">
                                <li class="fo-perk-item">
                                    <span class="fo-perk-icon" style="color: #2563eb;"><i class="fa-solid fa-suitcase-rolling"></i></span>
                                    <div>
                                        <strong>Check-in Baggage:</strong>
                                        <span style="${(opt.baggage && opt.baggage.checkin.includes('20')) ? 'color:#16a34a; font-weight:700;' : ''}">${opt.baggage ? opt.baggage.checkin : '15 Kg (1 piece)'}</span>
                                    </div>
                                </li>
                                <li class="fo-perk-item">
                                    <span class="fo-perk-icon" style="color: #64748b;"><i class="fa-solid fa-briefcase"></i></span>
                                    <div>
                                        <strong>Hand Baggage:</strong>
                                        <span>${opt.baggage ? opt.baggage.cabin : '7 Kg (1 piece)'}</span>
                                    </div>
                                </li>

                                <li class="fo-perk-item">
                                    <span class="fo-perk-icon" style="color: ${opt.seat.included ? '#16a34a' : '#94a3b8'};">
                                        <i class="fa-solid fa-chair"></i>
                                    </span>
                                    <div>
                                        <strong>Seat Selection:</strong>
                                        <span style="${opt.seat.included ? 'color: #16a34a; font-weight: 700;' : 'color: #64748b;'}">
                                            ${opt.seat.included ? `<i class="fa-solid fa-check" style="color:#16a34a; margin-right:2px;"></i> ` + opt.seat.desc : opt.seat.desc}
                                        </span>
                                    </div>
                                </li>

                                <li class="fo-perk-item">
                                    <span class="fo-perk-icon" style="color: ${opt.meal.included ? '#16a34a' : '#94a3b8'};">
                                        <i class="fa-solid fa-utensils"></i>
                                    </span>
                                    <div>
                                        <strong>Inflight Meal:</strong>
                                        <span style="${opt.meal.included ? 'color: #16a34a; font-weight: 700;' : 'color: #64748b;'}">
                                            ${opt.meal.included ? `<i class="fa-solid fa-check" style="color:#16a34a; margin-right:2px;"></i> ` + opt.meal.desc : opt.meal.desc}
                                        </span>
                                    </div>
                                </li>

                                <li class="fo-perk-item">
                                    <span class="fo-perk-icon" style="color: ${(opt.date_change && opt.date_change.fee && opt.date_change.fee.includes('NIL')) ? '#16a34a' : '#d97706'};">
                                        <i class="fa-solid fa-calendar-days"></i>
                                    </span>
                                    <div>
                                        <strong>Date Change:</strong>
                                        <span style="${(opt.date_change && opt.date_change.fee && opt.date_change.fee.includes('NIL')) ? 'color: #16a34a; font-weight: 700;' : ''}">
                                            ${opt.date_change ? opt.date_change.desc : 'Standard fee applies'}
                                        </span>
                                    </div>
                                </li>

                                <li class="fo-perk-item">
                                    <span class="fo-perk-icon" style="color: #ef4444;"><i class="fa-solid fa-ban"></i></span>
                                    <div>
                                        <strong>Cancellation:</strong>
                                        <span style="color: #475569;">${opt.cancellation ? opt.cancellation.desc : 'Cancellation fee applies'}</span>
                                    </div>
                                </li>

                                ${opt.priority ? `
                                <li class="fo-perk-item">
                                    <span class="fo-perk-icon" style="color: #4f46e5;"><i class="fa-solid fa-award"></i></span>
                                    <div>
                                        <strong style="color: #4f46e5;">Priority Perks:</strong>
                                        <span style="color: #4f46e5; font-weight: 700;">${opt.priority}</span>
                                    </div>
                                </li>
                                ` : ''}
                            </ul>
                        </div>

                        <div>
                            <button type="button" class="fo-select-btn ${isSelected ? 'selected' : ''}" onclick="selectFareOption('${sector}', '${opt.id}', '${opt.fare_type}', ${priceNum}, event)">
                                ${isSelected ? '<i class="fa-solid fa-check"></i> Selected' : 'Select'}
                            </button>
                        </div>
                    </div>
                    `;
                });

                grid.innerHTML = html;
            }

            function selectFareOption(sector, cardId, fareType, price, event) {
                if (event) event.stopPropagation();

                const priceNum = parseFloat(price);
                const oFlt = onwardData[currentRtOnwardIdx] || onwardData[0] || {};
                const rFlt = returnData[currentRtReturnIdx] || returnData[0] || {};

                if (sector === 'onward') {
                    selectedOnwardFare = { id: cardId, fare_type: fareType, price: priceNum, flightNumber: oFlt.FlightNumber || '' };
                    const elPrice = document.getElementById('rt_onward_price');
                    if (elPrice) elPrice.value = priceNum;
                    const elType = document.getElementById('rt_onward_fare_type');
                    if (elType) elType.value = fareType;

                    const badge = document.getElementById('foTabOnwardBadge');
                    if (badge) badge.textContent = fareType;
                    const pElem = document.getElementById('foTabOnwardPrice');
                    if (pElem) pElem.textContent = '₹ ' + priceNum.toLocaleString('en-IN');

                    const barBadge = document.getElementById('barOnwardFareBadge');
                    if (barBadge) barBadge.textContent = fareType;
                } else {
                    selectedReturnFare = { id: cardId, fare_type: fareType, price: priceNum, flightNumber: rFlt.FlightNumber || '' };
                    const elPrice = document.getElementById('rt_return_price');
                    if (elPrice) elPrice.value = priceNum;
                    const elType = document.getElementById('rt_return_fare_type');
                    if (elType) elType.value = fareType;

                    const badge = document.getElementById('foTabReturnBadge');
                    if (badge) badge.textContent = fareType;
                    const pElem = document.getElementById('foTabReturnPrice');
                    if (pElem) pElem.textContent = '₹ ' + priceNum.toLocaleString('en-IN');

                    const barBadge = document.getElementById('barReturnFareBadge');
                    if (barBadge) barBadge.textContent = fareType;
                }

                // Update active cards UI
                document.querySelectorAll('.fo-card').forEach(card => {
                    card.classList.remove('selected');
                    const btn = card.querySelector('.fo-select-btn');
                    if (btn) {
                        btn.classList.remove('selected');
                        btn.innerHTML = 'Select';
                    }
                });

                const activeCard = document.getElementById('fo_card_' + sector + '_' + cardId);
                if (activeCard) {
                    activeCard.classList.add('selected');
                    const btn = activeCard.querySelector('.fo-select-btn');
                    if (btn) {
                        btn.classList.add('selected');
                        btn.innerHTML = '<i class="fa-solid fa-check"></i> Selected';
                    }
                }

                // Update Sticky Total Fare
                updateStickyTotalPrice();
            }

            function updateStickyTotalPrice() {
                const oPrice = selectedOnwardFare.price || (onwardData[currentRtOnwardIdx] ? parseFloat(onwardData[currentRtOnwardIdx].Price) : 0);
                const rPrice = selectedReturnFare.price || (returnData[currentRtReturnIdx] ? parseFloat(returnData[currentRtReturnIdx].Price) : 0);
                const total = oPrice + rPrice;
                const totalElem = document.getElementById('barTotalPrice');
                if (totalElem) totalElem.textContent = '₹ ' + total.toLocaleString('en-IN');
            }

            function fallbackFareOptions(sector, flt) {
                const price = parseFloat(flt.Price || 4999);
                const allFltData = (sector === 'onward' ? onwardData : returnData) || [];
                const siblingFares = allFltData.filter(item => 
                    item && (item.FlightNumber === flt.FlightNumber || item.flight_number === flt.flight_number) &&
                    (item.DepartureTime === flt.DepartureTime || item.departure_time === flt.departure_time)
                );
                const hasMultiple = (siblingFares.length > 1);
                const mock = {
                    status: 'success',
                    sector: sector,
                    starting_price: price,
                    has_multiple_fares: hasMultiple,
                    options: [
                        {
                            id: 'retail',
                            fare_type: 'Retail',
                            title: 'Retail',
                            badge: null,
                            price: price,
                            price_diff: 0,
                            is_default: true,
                            baggage: { checkin: '15 Kg (1 piece)', cabin: '7 Kg (1 piece)' },
                            seat: { included: false, desc: 'Standard / Preferred seats are chargeable' },
                            meal: { included: false, desc: 'Snacks and beverages are chargeable' },
                            date_change: { fee: '₹ 3,000 + Diff', desc: 'Fee starts from ₹ 3,000 + Fare Difference' },
                            cancellation: { fee: '₹ 3,500', desc: 'Fee starts from ₹ 3,500 per pax' }
                        }
                    ]
                };

                if (hasMultiple) {
                    if (siblingFares[1]) {
                        const p2 = parseFloat(siblingFares[1].Price || siblingFares[1].price || 0);
                        if (p2 > price) {
                            mock.options.push({
                                id: 'flexi',
                                fare_type: 'Flexi',
                                title: 'Flexi',
                                badge: 'Most Popular',
                                badge_color: '#16a34a',
                                badge_icon: 'fa-solid fa-fire',
                                price: p2,
                                price_diff: (p2 - price),
                                is_default: false,
                                baggage: { checkin: '15 Kg (1 piece)', cabin: '7 Kg (1 piece)' },
                                seat: { included: true, desc: 'Free Standard Seat Selection Included' },
                                meal: { included: true, desc: 'Complimentary Snack & Beverage Included' },
                                date_change: { fee: 'NIL FEE', desc: 'Free Date Change up to 3 days before flight (Fare diff applies)' },
                                cancellation: { fee: 'Lower Penalty', desc: 'Reduced cancellation fee applicable' }
                            });
                        }
                    }
                    if (siblingFares[2]) {
                        const p3 = parseFloat(siblingFares[2].Price || siblingFares[2].price || 0);
                        if (p3 > price) {
                            const upfrontName = (flt.AirlineCode === 'SG') ? 'SpiceMax' : ((flt.AirlineCode === 'QP') ? 'Akasa VIP' : ((flt.AirlineCode === 'AI' || flt.AirlineCode === 'UK') ? 'Comfort Plus' : 'Indigo upfront'));
                            mock.options.push({
                                id: 'upfront',
                                fare_type: upfrontName,
                                title: upfrontName,
                                badge: upfrontName,
                                badge_color: '#4f46e5',
                                badge_icon: 'fa-solid fa-crown',
                                price: p3,
                                price_diff: (p3 - price),
                                is_default: false,
                                baggage: { checkin: '20 Kg (1 piece)', cabin: '7 Kg (1 piece)' },
                                seat: { included: true, desc: 'Complimentary XL / Front Row Seat with Extra Legroom' },
                                meal: { included: true, desc: 'Complimentary Gourmet Hot Meal & Beverage' },
                                date_change: { fee: 'FREE CHANGE', desc: 'Free Date Change up to 2 hours before flight' },
                                cancellation: { fee: 'Lower Penalty', desc: 'Free cancellation or lower fee' },
                                priority: 'Priority Check-in & Priority Baggage Delivery Included'
                            });
                        }
                    }
                }

                foOptionsCache[cacheKey] = mock;
                renderFareOptionCards(sector, mock);
            }

            document.addEventListener('DOMContentLoaded', updateRoundTripSelection);
            </script>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
// Comprehensive Domestic & International Airports Database for Autocomplete & Search
const msAirportsList = [
    // Popular Domestic (India)
    { city: "Delhi", code: "DEL", airport: "Indira Gandhi International Airport", country: "India", popular: true },
    { city: "Mumbai", code: "BOM", airport: "Chhatrapati Shivaji Maharaj Intl", country: "India", popular: true },
    { city: "Bengaluru", code: "BLR", airport: "Kempegowda Intl Airport", country: "India", popular: true },
    { city: "Hyderabad", code: "HYD", airport: "Rajiv Gandhi Intl Airport", country: "India", popular: true },
    { city: "Chennai", code: "MAA", airport: "Chennai International Airport", country: "India", popular: true },
    { city: "Kolkata", code: "CCU", airport: "Netaji Subhash Chandra Bose Intl", country: "India", popular: true },
    { city: "Goa (Dabolim)", code: "GOI", airport: "Dabolim Airport", country: "India", popular: true },
    { city: "Goa (Mopa)", code: "GOX", airport: "Manohar International Airport", country: "India", popular: true },
    { city: "Ahmedabad", code: "AMD", airport: "Sardar Vallabhbhai Patel Intl", country: "India", popular: true },
    { city: "Kochi", code: "COK", airport: "Cochin International Airport", country: "India", popular: true },
    { city: "Pune", code: "PNQ", airport: "Pune Airport", country: "India", popular: true },
    { city: "Jaipur", code: "JAI", airport: "Jaipur International Airport", country: "India", popular: false },
    { city: "Lucknow", code: "LKO", airport: "Chaudhary Charan Singh Intl", country: "India", popular: false },
    { city: "Chandigarh", code: "IXC", airport: "Shaheed Bhagat Singh Intl", country: "India", popular: false },
    { city: "Srinagar", code: "SXR", airport: "Sheikh ul-Alam Intl Airport", country: "India", popular: false },
    { city: "Amritsar", code: "ATQ", airport: "Sri Guru Ram Dass Jee Intl", country: "India", popular: false },
    { city: "Varanasi", code: "VNS", airport: "Lal Bahadur Shastri Intl", country: "India", popular: false },
    { city: "Patna", code: "PAT", airport: "Jay Prakash Narayan Airport", country: "India", popular: false },
    { city: "Guwahati", code: "GAU", airport: "Lokpriya Gopinath Bordoloi Intl", country: "India", popular: false },
    { city: "Bhubaneswar", code: "BBI", airport: "Biju Patnaik International Airport", country: "India", popular: false },
    { city: "Indore", code: "IDR", airport: "Devi Ahilyabai Holkar Airport", country: "India", popular: false },
    { city: "Bhopal", code: "BHO", airport: "Raja Bhoj Airport", country: "India", popular: false },
    { city: "Nagpur", code: "NAG", airport: "Dr. Babasaheb Ambedkar Intl", country: "India", popular: false },
    { city: "Vadodara", code: "BDQ", airport: "Vadodara Airport", country: "India", popular: false },
    { city: "Surat", code: "STV", airport: "Surat International Airport", country: "India", popular: false },
    { city: "Visakhapatnam", code: "VTZ", airport: "Visakhapatnam International Airport", country: "India", popular: false },
    { city: "Vijayawada", code: "VGA", airport: "Vijayawada International Airport", country: "India", popular: false },
    { city: "Tiruchirappalli", code: "TRZ", airport: "Tiruchirappalli Intl Airport", country: "India", popular: false },
    { city: "Coimbatore", code: "CJB", airport: "Coimbatore International Airport", country: "India", popular: false },
    { city: "Madurai", code: "IXM", airport: "Madurai Airport", country: "India", popular: false },
    { city: "Mangaluru", code: "IXE", airport: "Mangaluru International Airport", country: "India", popular: false },
    { city: "Kozhikode", code: "CCJ", airport: "Calicut International Airport", country: "India", popular: false },
    { city: "Thiruvananthapuram", code: "TRV", airport: "Trivandrum International Airport", country: "India", popular: false },
    { city: "Kannur", code: "CNN", airport: "Kannur International Airport", country: "India", popular: false },
    { city: "Ranchi", code: "IXR", airport: "Birsa Munda Airport", country: "India", popular: false },
    { city: "Raipur", code: "RPR", airport: "Swami Vivekananda Airport", country: "India", popular: false },
    { city: "Dehradun", code: "DED", airport: "Jolly Grant Airport", country: "India", popular: false },
    { city: "Bagdogra", code: "IXB", airport: "Bagdogra International Airport", country: "India", popular: false },
    { city: "Udaipur", code: "UDR", airport: "Maharana Pratap Airport", country: "India", popular: false },
    { city: "Jodhpur", code: "JDH", airport: "Jodhpur Airport", country: "India", popular: false },
    { city: "Ayodhya", code: "AYJ", airport: "Maharishi Valmiki Intl Airport", country: "India", popular: false },
    { city: "Prayagraj", code: "IXD", airport: "Prayagraj Airport", country: "India", popular: false },
    { city: "Port Blair", code: "IXZ", airport: "Veer Savarkar Intl Airport", country: "India", popular: false },

    // Middle East & Gulf (Saudi Arabia, UAE, Qatar, Oman, Kuwait, Bahrain)
    { city: "Dubai", code: "DXB", airport: "Dubai International Airport", country: "UAE", popular: true },
    { city: "Dubai (Al Maktoum)", code: "DWC", airport: "Al Maktoum International Airport", country: "UAE", popular: false },
    { city: "Abu Dhabi", code: "AUH", airport: "Zayed International Airport", country: "UAE", popular: true },
    { city: "Sharjah", code: "SHJ", airport: "Sharjah International Airport", country: "UAE", popular: true },
    { city: "Doha", code: "DOH", airport: "Hamad International Airport", country: "Qatar", popular: true },
    { city: "Riyadh", code: "RUH", airport: "King Khalid International Airport", country: "Saudi Arabia", popular: true },
    { city: "Jeddah", code: "JED", airport: "King Abdulaziz Intl Airport", country: "Saudi Arabia", popular: true },
    { city: "Dammam", code: "DMM", airport: "King Fahd International Airport", country: "Saudi Arabia", popular: true },
    { city: "Medina", code: "MED", airport: "Prince Mohammad bin Abdulaziz Airport", country: "Saudi Arabia", popular: true },
    { city: "Abha", code: "AHB", airport: "Abha International Airport", country: "Saudi Arabia", popular: false },
    { city: "Gassim", code: "ELQ", airport: "Prince Naif bin Abdulaziz Airport", country: "Saudi Arabia", popular: false },
    { city: "Taif", code: "TIF", airport: "Taif Regional Airport", country: "Saudi Arabia", popular: false },
    { city: "Tabuk", code: "TUU", airport: "Tabuk Regional Airport", country: "Saudi Arabia", popular: false },
    { city: "Yanbu", code: "YNB", airport: "Yanbu Airport", country: "Saudi Arabia", popular: false },
    { city: "Jizan", code: "GIZ", airport: "King Abdullah bin Abdulaziz Airport", country: "Saudi Arabia", popular: false },
    { city: "Muscat", code: "MCT", airport: "Muscat International Airport", country: "Oman", popular: true },
    { city: "Salalah", code: "SLL", airport: "Salalah Airport", country: "Oman", popular: false },
    { city: "Kuwait", code: "KWI", airport: "Kuwait International Airport", country: "Kuwait", popular: true },
    { city: "Bahrain", code: "BAH", airport: "Bahrain International Airport", country: "Bahrain", popular: true },

    // Southeast Asia, East Asia & Indian Subcontinent
    { city: "Singapore", code: "SIN", airport: "Singapore Changi Airport", country: "Singapore", popular: true },
    { city: "Bangkok", code: "BKK", airport: "Suvarnabhumi International Airport", country: "Thailand", popular: true },
    { city: "Bangkok (Don Mueang)", code: "DMK", airport: "Don Mueang International Airport", country: "Thailand", popular: false },
    { city: "Phuket", code: "HKT", airport: "Phuket International Airport", country: "Thailand", popular: true },
    { city: "Krabi", code: "KBV", airport: "Krabi International Airport", country: "Thailand", popular: false },
    { city: "Kuala Lumpur", code: "KUL", airport: "Kuala Lumpur Intl Airport", country: "Malaysia", popular: true },
    { city: "Penang", code: "PEN", airport: "Penang International Airport", country: "Malaysia", popular: false },
    { city: "Bali (Denpasar)", code: "DPS", airport: "Ngurah Rai International Airport", country: "Indonesia", popular: true },
    { city: "Jakarta", code: "CGK", airport: "Soekarno-Hatta International Airport", country: "Indonesia", popular: false },
    { city: "Colombo", code: "CMB", airport: "Bandaranaike International Airport", country: "Sri Lanka", popular: true },
    { city: "Male (Maldives)", code: "MLE", airport: "Velana International Airport", country: "Maldives", popular: true },
    { city: "Kathmandu", code: "KTM", airport: "Tribhuvan International Airport", country: "Nepal", popular: true },
    { city: "Dhaka", code: "DAC", airport: "Hazrat Shahjalal Intl Airport", country: "Bangladesh", popular: false },
    { city: "Hong Kong", code: "HKG", airport: "Hong Kong International Airport", country: "Hong Kong", popular: true },
    { city: "Tokyo (Narita)", code: "NRT", airport: "Narita International Airport", country: "Japan", popular: true },
    { city: "Tokyo (Haneda)", code: "HND", airport: "Tokyo Haneda Airport", country: "Japan", popular: false },
    { city: "Osaka", code: "KIX", airport: "Kansai International Airport", country: "Japan", popular: false },
    { city: "Seoul", code: "ICN", airport: "Incheon International Airport", country: "South Korea", popular: true },
    { city: "Manila", code: "MNL", airport: "Ninoy Aquino International Airport", country: "Philippines", popular: false },
    { city: "Ho Chi Minh City", code: "SGN", airport: "Tan Son Nhat International Airport", country: "Vietnam", popular: true },
    { city: "Hanoi", code: "HAN", airport: "Noi Bai International Airport", country: "Vietnam", popular: false },

    // Europe & UK
    { city: "London (Heathrow)", code: "LHR", airport: "Heathrow Airport", country: "UK", popular: true },
    { city: "London (Gatwick)", code: "LGW", airport: "Gatwick Airport", country: "UK", popular: false },
    { city: "London (Stansted)", code: "STN", airport: "Stansted Airport", country: "UK", popular: false },
    { city: "Manchester", code: "MAN", airport: "Manchester Airport", country: "UK", popular: false },
    { city: "Birmingham", code: "BHX", airport: "Birmingham Airport", country: "UK", popular: false },
    { city: "Paris (Charles de Gaulle)", code: "CDG", airport: "Charles de Gaulle Airport", country: "France", popular: true },
    { city: "Frankfurt", code: "FRA", airport: "Frankfurt am Main Airport", country: "Germany", popular: true },
    { city: "Munich", code: "MUC", airport: "Munich International Airport", country: "Germany", popular: false },
    { city: "Amsterdam", code: "AMS", airport: "Amsterdam Schiphol Airport", country: "Netherlands", popular: true },
    { city: "Zurich", code: "ZRH", airport: "Zurich Airport", country: "Switzerland", popular: true },
    { city: "Geneva", code: "GVA", airport: "Geneva Airport", country: "Switzerland", popular: false },
    { city: "Rome", code: "FCO", airport: "Leonardo da Vinci–Fiumicino", country: "Italy", popular: true },
    { city: "Milan", code: "MXP", airport: "Milan Malpensa Airport", country: "Italy", popular: false },
    { city: "Madrid", code: "MAD", airport: "Adolfo Suárez Madrid–Barajas", country: "Spain", popular: false },
    { city: "Barcelona", code: "BCN", airport: "Josep Tarradellas Barcelona-El Prat", country: "Spain", popular: false },
    { city: "Vienna", code: "VIE", airport: "Vienna International Airport", country: "Austria", popular: false },
    { city: "Brussels", code: "BRU", airport: "Brussels Airport", country: "Belgium", popular: false },
    { city: "Istanbul", code: "IST", airport: "Istanbul Airport", country: "Turkey", popular: true },
    { city: "Dublin", code: "DUB", airport: "Dublin Airport", country: "Ireland", popular: false },

    // North America
    { city: "New York (JFK)", code: "JFK", airport: "John F. Kennedy Intl Airport", country: "USA", popular: true },
    { city: "New York (Newark)", code: "EWR", airport: "Newark Liberty Intl Airport", country: "USA", popular: false },
    { city: "San Francisco", code: "SFO", airport: "San Francisco Intl Airport", country: "USA", popular: true },
    { city: "Los Angeles", code: "LAX", airport: "Los Angeles Intl Airport", country: "USA", popular: true },
    { city: "Chicago", code: "ORD", airport: "O'Hare International Airport", country: "USA", popular: true },
    { city: "Washington", code: "IAD", airport: "Washington Dulles Intl Airport", country: "USA", popular: false },
    { city: "Dallas", code: "DFW", airport: "Dallas/Fort Worth Intl Airport", country: "USA", popular: false },
    { city: "Houston", code: "IAH", airport: "George Bush Intercontinental", country: "USA", popular: false },
    { city: "Boston", code: "BOS", airport: "Boston Logan Intl Airport", country: "USA", popular: false },
    { city: "Seattle", code: "SEA", airport: "Seattle-Tacoma Intl Airport", country: "USA", popular: false },
    { city: "Atlanta", code: "ATL", airport: "Hartsfield-Jackson Atlanta Intl", country: "USA", popular: false },
    { city: "Toronto", code: "YYZ", airport: "Toronto Pearson Intl Airport", country: "Canada", popular: true },
    { city: "Vancouver", code: "YVR", airport: "Vancouver International Airport", country: "Canada", popular: true },
    { city: "Montreal", code: "YUL", airport: "Montréal–Trudeau Intl Airport", country: "Canada", popular: false },

    // Australia, New Zealand & Africa
    { city: "Sydney", code: "SYD", airport: "Sydney Kingsford Smith Airport", country: "Australia", popular: true },
    { city: "Melbourne", code: "MEL", airport: "Melbourne Airport", country: "Australia", popular: true },
    { city: "Brisbane", code: "BNE", airport: "Brisbane Airport", country: "Australia", popular: false },
    { city: "Perth", code: "PER", airport: "Perth Airport", country: "Australia", popular: false },
    { city: "Auckland", code: "AKL", airport: "Auckland Airport", country: "New Zealand", popular: false },
    { city: "Johannesburg", code: "JNB", airport: "O. R. Tambo Intl Airport", country: "South Africa", popular: false },
    { city: "Cape Town", code: "CPT", airport: "Cape Town International Airport", country: "South Africa", popular: false },
    { city: "Nairobi", code: "NBO", airport: "Jomo Kenyatta Intl Airport", country: "Kenya", popular: false },
    { city: "Cairo", code: "CAI", airport: "Cairo International Airport", country: "Egypt", popular: false },
    { city: "Mauritius", code: "MRU", airport: "Sir Seewoosagur Ramgoolam Intl", country: "Mauritius", popular: true }
];

// 1. Modify Search Modal Controls & Interactive Dual Calendar
document.addEventListener('DOMContentLoaded', function() {
    const openBtn = document.getElementById('openModifySearchBtn');
    const closeBtn = document.getElementById('closeModifySearchBtn');
    const overlay = document.getElementById('modifySearchOverlay');

    // Helper to close all open airport suggestion dropdowns
    function closeAllCitySuggest() {
        document.querySelectorAll('.ms-airport-suggest').forEach(s => s.style.display = 'none');
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.ms-field')) {
            closeAllCitySuggest();
        }
    });

    // Date Format Helpers
    function formatShortDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr + 'T00:00:00');
        if (isNaN(d.getTime())) return dateStr;
        const day = String(d.getDate()).padStart(2, '0');
        const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const month = months[d.getMonth()];
        const year = String(d.getFullYear()).slice(-2);
        return `${day} ${month}'${year}`;
    }

    function formatFullDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr + 'T00:00:00');
        if (isNaN(d.getTime())) return dateStr;
        const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return `${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()}`;
    }

    function getDayName(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr + 'T00:00:00');
        if (isNaN(d.getTime())) return '';
        const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
        return days[d.getDay()];
    }

    function formatYMD(d) {
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Modal Open/Close Handlers
    function closeModifyModal() {
        if (!overlay) return;
        overlay.classList.remove('active');
        document.body.style.overflow = '';
        closeCalendar();
        closeAllCitySuggest();
    }

    if (openBtn && overlay) {
        openBtn.addEventListener('click', function(e) {
            e.preventDefault();
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }

    if (closeBtn && overlay) {
        closeBtn.addEventListener('click', closeModifyModal);
    }

    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeModifyModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlay && overlay.classList.contains('active')) {
            closeModifyModal();
        }
    });

    // City Suggestion Dropdown Handling with Live Fetching & Master List
    function setupCitySuggest(inputId, suggestId, codeId, subId, paramId) {
        const inp = typeof inputId === 'string' ? document.getElementById(inputId) : inputId;
        const sug = typeof suggestId === 'string' ? document.getElementById(suggestId) : suggestId;
        const cod = codeId ? (typeof codeId === 'string' ? document.getElementById(codeId) : codeId) : null;
        const sub = subId ? (typeof subId === 'string' ? document.getElementById(subId) : subId) : null;
        const par = paramId ? (typeof paramId === 'string' ? document.getElementById(paramId) : paramId) : null;

        if (!inp || !sug) return;

        let activeIndex = -1;
        let fetchTimer = null;

        function filterAirports(query) {
            const rawQ = (query || '').trim();
            const cleanQ = rawQ.replace(/[(),]/g, ' ').replace(/\s+/g, ' ').trim().toLowerCase();

            if (!cleanQ) {
                return msAirportsList.filter(a => a.popular || a.code === 'DEL' || a.code === 'BOM' || a.code === 'DXB' || a.code === 'DMM').slice(0, 30);
            }

            const words = cleanQ.split(' ').filter(Boolean);
            const matches = msAirportsList.filter(a => {
                const city = (a.city || '').toLowerCase();
                const code = (a.code || '').toLowerCase();
                const airport = (a.airport || '').toLowerCase();
                const country = (a.country || '').toLowerCase();
                const haystack = `${city} ${code} ${airport} ${country}`;
                return words.every(w => haystack.includes(w));
            });

            matches.sort((a, b) => {
                const aCode = (a.code || '').toLowerCase();
                const bCode = (b.code || '').toLowerCase();
                const aCity = (a.city || '').toLowerCase();
                const bCity = (b.city || '').toLowerCase();

                if (aCode === cleanQ) return -1;
                if (bCode === cleanQ) return 1;
                if (aCode.startsWith(cleanQ) && !bCode.startsWith(cleanQ)) return -1;
                if (bCode.startsWith(cleanQ) && !aCode.startsWith(cleanQ)) return 1;
                if (aCity.startsWith(cleanQ) && !bCity.startsWith(cleanQ)) return -1;
                if (bCity.startsWith(cleanQ) && !aCity.startsWith(cleanQ)) return 1;
                return 0;
            });

            if (matches.length <= 1) {
                const populars = msAirportsList.filter(a => a.popular && !matches.some(m => m.code === a.code));
                return matches.concat(populars.slice(0, 20));
            }

            return matches.slice(0, 30);
        }

        function renderList(items) {
            activeIndex = -1;
            if (!items || items.length === 0) {
                sug.innerHTML = '<div style="padding:12px 14px; text-align:center; color:#94a3b8; font-size:12px;"><i class="fa-solid fa-plane-slash" style="margin-right:6px;"></i>No matching airports found</div>';
                sug.style.display = 'block';
                return;
            }

            sug.innerHTML = items.map((item, idx) => `
                <div class="ms-suggest-item" data-index="${idx}" data-city="${item.city}" data-code="${item.code}" data-airport="${item.airport || ''}">
                    <div style="flex:1; min-width:0; padding-right:8px;">
                        <div style="font-weight:700; color:#0f172a; font-size:13px; line-height:1.3; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            ${item.city} ${item.country ? `<span style="font-weight:500; font-size:11px; color:#64748b;">· ${item.country}</span>` : ''}
                        </div>
                        <div style="font-size:11px; color:#64748b; line-height:1.2; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top:2px;">
                            ${item.airport || (item.city + ' Airport')}
                        </div>
                    </div>
                    <span class="ms-airport-badge">${item.code}</span>
                </div>
            `).join('');
            sug.style.display = 'block';

            sug.querySelectorAll('.ms-suggest-item').forEach(el => {
                el.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                    selectAirportItem(this);
                });
            });
        }

        function selectAirportItem(el) {
            const cCity = el.getAttribute('data-city');
            const cCode = el.getAttribute('data-code');
            const label = `${cCity} (${cCode})`;

            inp.value = label;
            if (cod) cod.value = cCode;
            if (par) par.value = label;
            if (sub) sub.textContent = `${cCode}, Airport`;

            inp.dataset.selectedCode = cCode;
            inp.dataset.selectedCity = cCity;
            sug.style.display = 'none';

            inp.dispatchEvent(new Event('input', { bubbles: true }));
        }

        function fetchLiveAirports(cleanQ) {
            if (!cleanQ || cleanQ.length < 2) return;
            const endpoint = '<?php echo site_url("flight/ajax_airports"); ?>';
            fetch(endpoint + '?q=' + encodeURIComponent(cleanQ))
                .then(res => res.json())
                .then(data => {
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(item => {
                            if (!msAirportsList.some(a => a.code === item.code)) {
                                msAirportsList.push(item);
                            }
                        });
                        const curQ = (inp.value || '').replace(/[(),]/g, ' ').replace(/\s+/g, ' ').trim().toLowerCase();
                        if (curQ === cleanQ) {
                            const updated = filterAirports(inp.value);
                            renderList(updated);
                        }
                    }
                })
                .catch(() => {});
        }

        inp.addEventListener('focus', function() {
            closeAllCitySuggest();
            setTimeout(() => {
                try { inp.select(); } catch(e) {}
            }, 50);
            const filtered = filterAirports(this.value);
            renderList(filtered);
        });

        inp.addEventListener('click', function(e) {
            e.stopPropagation();
            if (sug.style.display !== 'block') {
                closeAllCitySuggest();
                const filtered = filterAirports(this.value);
                renderList(filtered);
            }
        });

        const box = inp.closest('.ms-field');
        if (box) {
            box.style.cursor = 'pointer';
            box.addEventListener('click', function(e) {
                if (e.target !== inp && !e.target.closest('.ms-airport-suggest')) {
                    inp.focus();
                }
            });
        }

        inp.addEventListener('input', function() {
            const val = this.value;
            const filtered = filterAirports(val);
            renderList(filtered);

            clearTimeout(fetchTimer);
            const cleanQ = val.replace(/[(),]/g, ' ').replace(/\s+/g, ' ').trim().toLowerCase();
            if (cleanQ.length >= 2) {
                fetchTimer = setTimeout(() => {
                    fetchLiveAirports(cleanQ);
                }, 200);
            }
        });

        inp.addEventListener('keydown', function(e) {
            const items = sug.querySelectorAll('.ms-suggest-item');
            if (!items || items.length === 0 || sug.style.display === 'none') return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % items.length;
                updateActive(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = (activeIndex - 1 + items.length) % items.length;
                updateActive(items);
            } else if (e.key === 'Enter') {
                if (activeIndex >= 0 && activeIndex < items.length) {
                    e.preventDefault();
                    selectAirportItem(items[activeIndex]);
                }
            } else if (e.key === 'Escape') {
                sug.style.display = 'none';
            }
        });

        function updateActive(items) {
            items.forEach((it, i) => {
                if (i === activeIndex) {
                    it.classList.add('active');
                    it.scrollIntoView({ block: 'nearest' });
                } else {
                    it.classList.remove('active');
                }
            });
        }
    }

    setupCitySuggest('ms_from_city', 'msFromSuggest', 'ms_from_code', 'ms_from_sub');
    setupCitySuggest('ms_to_city', 'msToSuggest', 'ms_to_code', 'ms_to_sub');
    setupCitySuggest('msMultiFrom1', 'msMultiFromSuggest1', null, 'msMultiFromSub1');
    setupCitySuggest('msMultiTo1', 'msMultiToSuggest1', null, 'msMultiToSub1');
    setupCitySuggest('msMultiFrom2', 'msMultiFromSuggest2', null, 'msMultiFromSub2');
    setupCitySuggest('msMultiTo2', 'msMultiToSuggest2', null, 'msMultiToSub2');

    // Submit handler for modifySearchForm
    const msForm = document.getElementById('modifySearchForm');
    if (msForm) {
        msForm.addEventListener('submit', function() {
            closeAllCitySuggest();
            const overlay = document.getElementById('dateLoadingOverlay');
            if (overlay) overlay.style.display = 'flex';
        });
    }

    // Swap Cities (Standard Form)
    const swapBtn = document.getElementById('msSwapBtn');
    if (swapBtn) {
        swapBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeAllCitySuggest();
            const fromInput = document.getElementById('ms_from_city');
            const toInput = document.getElementById('ms_to_city');
            const fromSub = document.getElementById('ms_from_sub');
            const toSub = document.getElementById('ms_to_sub');

            if (fromInput && toInput) {
                const tempVal = fromInput.value;
                fromInput.value = toInput.value;
                toInput.value = tempVal;

                if (fromSub && toSub) {
                    const tempSub = fromSub.textContent;
                    fromSub.textContent = toSub.textContent;
                    toSub.textContent = tempSub;
                }

                const fromCode = document.getElementById('ms_from_code');
                const toCode = document.getElementById('ms_to_code');
                if (fromCode && toCode) {
                    const tempCode = fromCode.value;
                    fromCode.value = toCode.value;
                    toCode.value = tempCode;
                }
            }
        });
    }

    // Trip Type Pills Switching (One Way, Round Trip, Multi City)
    const tripRadios = document.querySelectorAll('input[name="ms_trip_type"]');
    const tabOW = document.getElementById('tabOneway');
    const tabRT = document.getElementById('tabRoundtrip');
    const tabMC = document.getElementById('tabMulticity');
    const standardGrid = document.getElementById('msStandardGrid');
    const multicityGrid = document.getElementById('msMulticityGrid');
    const bottomBar = document.getElementById('msBottomBar');

    function applyTripType(type) {
        document.getElementById('ms_tripType').value = type;

        const isOW = (type === 'oneway');
        const isRT = (type === 'roundtrip');
        const isMC = (type === 'multicity');

        if (tabOW) tabOW.classList.toggle('active', isOW);
        if (tabRT) tabRT.classList.toggle('active', isRT);
        if (tabMC) tabMC.classList.toggle('active', isMC);

        const retField = document.getElementById('msReturnField');
        const retInput = document.getElementById('ms_return_date');
        const retDisp = document.getElementById('ms_ret_disp');
        const retSub = document.getElementById('ms_ret_sub');
        const clearRet = document.getElementById('msClearReturn');

        if (isMC) {
            // Multi-City Mode (Screenshot 2)
            if (standardGrid) standardGrid.style.display = 'none';
            if (multicityGrid) multicityGrid.classList.add('active');
            if (bottomBar) bottomBar.classList.add('is-multicity');
        } else {
            // Standard Grid (Screenshot 1)
            if (standardGrid) standardGrid.style.display = 'grid';
            if (multicityGrid) multicityGrid.classList.remove('active');
            if (bottomBar) bottomBar.classList.remove('is-multicity');

            if (retField && retInput) {
                if (isRT) {
                    retField.style.opacity = '1';
                    retField.style.cursor = 'pointer';
                    retInput.disabled = false;
                    if (clearRet) clearRet.style.display = 'inline-block';
                    if (retInput.value) {
                        if (retDisp) retDisp.textContent = formatShortDate(retInput.value);
                        if (retSub) retSub.textContent = getDayName(retInput.value);
                    }
                } else {
                    retField.style.opacity = '0.4';
                    retField.style.cursor = 'not-allowed';
                    retInput.disabled = true;
                    if (clearRet) clearRet.style.display = 'none';
                    if (retDisp) retDisp.textContent = '-- --\'--';
                    if (retSub) retSub.textContent = 'Select round trip';
                }
            }
        }
        closeCalendar();
    }

    tripRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            applyTripType(this.value);
        });
    });

    // Multi-City Leg Sync (Leg 1 To -> Leg 2 From)
    const multiTo1 = document.getElementById('msMultiTo1');
    const multiFrom2 = document.getElementById('msMultiFrom2');
    const multiFromSub2 = document.getElementById('msMultiFromSub2');
    if (multiTo1 && multiFrom2) {
        multiTo1.addEventListener('input', function() {
            multiFrom2.value = this.value;
            if (multiFromSub2) multiFromSub2.textContent = 'Airport';
        });
    }

    // Add City / Leg functionality in Multi-City
    const addCityBtn = document.getElementById('msAddCityBtn');
    const extraLegsContainer = document.getElementById('msExtraLegsContainer');
    let extraLegCount = 0;

    if (addCityBtn && extraLegsContainer) {
        addCityBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (extraLegCount >= 3) return; // max 5 legs total
            extraLegCount++;
            const legNum = 2 + extraLegCount;

            const prevLegToInput = document.getElementById(`msMultiTo${legNum - 1}`) || document.getElementById('msMultiTo2');
            const prevCity = prevLegToInput ? prevLegToInput.value : '';

            const row = document.createElement('div');
            row.className = 'ms-multi-row';
            row.id = `msLegRow${legNum}`;
            row.innerHTML = `
                <div class="ms-field">
                    <div class="ms-field-label">From</div>
                    <input type="text" name="multi_from[]" id="msMultiFrom${legNum}" class="ms-city-input" value="${prevCity}" autocomplete="off">
                    <div class="ms-field-sub">Airport</div>
                    <div class="ms-airport-suggest" id="msMultiFromSuggest${legNum}"></div>
                </div>
                <div class="ms-field">
                    <div class="ms-field-label">To</div>
                    <input type="text" name="multi_to[]" id="msMultiTo${legNum}" class="ms-city-input" placeholder="Select a City" autocomplete="off">
                    <div class="ms-field-sub" style="display:none;">Destination Airport</div>
                    <div class="ms-airport-suggest" id="msMultiToSuggest${legNum}"></div>
                </div>
                <div class="ms-field ms-field-date ms-multi-dep-box" data-leg="${legNum}" id="msMultiDepBox${legNum}">
                    <div class="ms-field-label"><i class="fa-regular fa-calendar-days" style="color: #0ea5e9; margin-right: 4px;"></i> Departure <i class="fa-solid fa-chevron-down ms-chevron"></i></div>
                    <div class="ms-date-value" id="msMultiDepDisp${legNum}">29 Sep'26</div>
                    <div class="ms-field-sub" id="msMultiDepSub${legNum}">Tuesday</div>
                    <input type="hidden" name="multi_date[]" id="msMultiDate${legNum}" value="2026-09-29">
                </div>
                <div class="ms-multi-actions">
                    <button type="button" class="ms-remove-leg-btn" title="Remove leg" onclick="this.closest('.ms-multi-row').remove(); extraLegCount--;">&times;</button>
                </div>
            `;
            extraLegsContainer.appendChild(row);

            setupCitySuggest(`msMultiFrom${legNum}`, `msMultiFromSuggest${legNum}`, null, null);
            setupCitySuggest(`msMultiTo${legNum}`, `msMultiToSuggest${legNum}`, null, null);

            // Bind calendar click to newly added leg
            const newDateBox = row.querySelector('.ms-multi-dep-box');
            if (newDateBox) {
                newDateBox.addEventListener('click', function(evt) {
                    evt.stopPropagation();
                    openCalendarForLeg(legNum);
                });
            }
        });
    }

    // ==========================================
    // DUAL MONTH INTERACTIVE CALENDAR ENGINE
    // ==========================================
    const calPopup = document.getElementById('msCalendarPopup');
    const calMonthsGrid = document.getElementById('msCalMonthsGrid');
    const calTabDep = document.getElementById('msCalTabDep');
    const calTabRet = document.getElementById('msCalTabRet');
    const calDepText = document.getElementById('msCalDepText');
    const calRetText = document.getElementById('msCalRetText');

    const depChevron = document.getElementById('msDepChevron');
    const retChevron = document.getElementById('msRetChevron');

    const depInput = document.getElementById('ms_departure_date');
    const retInput = document.getElementById('ms_return_date');

    let calMode = 'departure'; // 'departure' | 'return' | 'multi'
    let activeMultiLeg = 1;

    // Initialize calendar month from departure date or September 2026
    const initialDate = depInput && depInput.value ? new Date(depInput.value + 'T00:00:00') : new Date();
    let calViewYear = !isNaN(initialDate.getFullYear()) ? initialDate.getFullYear() : 2026;
    let calViewMonth = !isNaN(initialDate.getMonth()) ? initialDate.getMonth() : 8; // September

    // Position Calendar Popup right under the trigger
    function positionCalendarPopup(legNum) {
        if (!calPopup) return;
        const cardInner = document.querySelector('.ms-card-inner');
        if (!cardInner) return;
        const cardRect = cardInner.getBoundingClientRect();

        if (window.innerWidth <= 992) {
            calPopup.style.left = '50%';
            calPopup.style.transform = 'translateX(-50%)';
            calPopup.style.top = '100%';
            return;
        }

        calPopup.style.transform = 'none';

        if (calMode === 'multi' && legNum) {
            const legBox = document.getElementById(`msMultiDepBox${legNum}`);
            if (legBox) {
                const boxRect = legBox.getBoundingClientRect();
                const leftPos = Math.max(10, Math.min(cardRect.width - 600, boxRect.left - cardRect.left - 40));
                calPopup.style.left = leftPos + 'px';
                calPopup.style.top = (boxRect.bottom - cardRect.top + 6) + 'px';
            }
        } else {
            const depBox = document.getElementById('msDepartureBox');
            if (depBox) {
                const boxRect = depBox.getBoundingClientRect();
                calPopup.style.left = (boxRect.left - cardRect.left) + 'px';
                calPopup.style.top = (boxRect.top - cardRect.top + 34) + 'px';
            }
        }
    }

    // Fares exactly matching Screenshot 1
    function getDayFare(year, month, day) {
        if (year === 2026 && month === 8) { // September 2026
            const sepFares = { 28: 6500, 29: 5716, 30: 5716 };
            return sepFares[day] || null;
        }
        if (year === 2026 && month === 9) { // October 2026
            const octFares = {
                1: 6516, 2: 5849, 3: 5876, 4: 6085, 5: 5716, 6: 5716, 7: 5944, 8: 5850, 9: 5716,
                10: 6098, 11: 6098, 12: 5944, 13: 5944, 14: 5944, 15: 5928, 16: 5928, 17: 6098,
                18: 6039, 19: 5928, 20: 5928, 21: 5928, 22: 5944, 23: 5944, 24: 6098, 25: 6076,
                26: 5944, 27: 5944, 28: 5944, 29: 6076, 30: 6039, 31: 6039
            };
            return octFares[day] || 5944;
        }
        const seed = (year * 372 + (month + 1) * 31 + day) % 100;
        const prices = [5716, 5849, 5876, 5928, 5944, 6039, 6076, 6085, 6098, 6500, 6516, 5716, 5850, 5716];
        return prices[seed % prices.length];
    }

    function buildMonthHTML(year, month, isLeft) {
        const monthNames = ["JANUARY", "FEBRUARY", "MARCH", "APRIL", "MAY", "JUNE", "JULY", "AUGUST", "SEPTEMBER", "OCTOBER", "NOVEMBER", "DECEMBER"];
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const today = new Date(2026, 8, 28); // Sep 28, 2026 reference
        today.setHours(0, 0, 0, 0);

        const currentDepYMD = depInput ? depInput.value : '';
        const currentRetYMD = retInput ? retInput.value : '';
        const isRT = document.getElementById('ms_tripType').value === 'roundtrip';

        let depDate = currentDepYMD ? new Date(currentDepYMD + 'T00:00:00') : null;
        let retDate = (isRT && currentRetYMD) ? new Date(currentRetYMD + 'T00:00:00') : null;

        if (calMode === 'multi') {
            const multiDateInput = document.getElementById(`msMultiDate${activeMultiLeg}`);
            depDate = multiDateInput && multiDateInput.value ? new Date(multiDateInput.value + 'T00:00:00') : null;
            retDate = null;
        }

        let html = `<div class="ms-cal-month-box">`;
        html += `<div class="ms-cal-month-header">`;
        if (isLeft) {
            html += `<button type="button" class="ms-cal-nav-btn" id="msCalPrevBtn" title="Previous Month"><i class="fa-solid fa-arrow-left"></i></button>`;
        } else {
            html += `<div></div>`;
        }
        html += `<div class="ms-cal-month-title">${monthNames[month]} ${year}</div>`;
        if (!isLeft) {
            html += `<button type="button" class="ms-cal-nav-btn" id="msCalNextBtn" title="Next Month"><i class="fa-solid fa-arrow-right"></i></button>`;
        } else {
            html += `<div></div>`;
        }
        html += `</div>`;

        html += `<table class="ms-cal-table">
            <thead>
                <tr>
                    <th>Su</th><th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th>
                </tr>
            </thead>
            <tbody>`;

        let dateNum = 1;
        for (let row = 0; row < 6; row++) {
            if (dateNum > daysInMonth) break;
            html += `<tr>`;
            for (let col = 0; col < 7; col++) {
                if (row === 0 && col < firstDay) {
                    html += `<td></td>`;
                } else if (dateNum > daysInMonth) {
                    html += `<td></td>`;
                } else {
                    const thisDate = new Date(year, month, dateNum);
                    thisDate.setHours(0, 0, 0, 0);
                    const ymd = formatYMD(thisDate);
                    const isPast = thisDate < today;
                    const isToday = (thisDate.getTime() === today.getTime());

                    const isDep = depDate && thisDate.getTime() === depDate.getTime();
                    const isRet = retDate && thisDate.getTime() === retDate.getTime();
                    const inRange = depDate && retDate && thisDate > depDate && thisDate < retDate;

                    const fare = (!isPast || isToday) ? getDayFare(year, month, dateNum) : null;
                    const isLowest = (fare === 5716);

                    let classes = ['ms-cal-day-btn'];
                    if (isPast && !isToday) classes.push('disabled');
                    if (isToday) classes.push('is-today');
                    if (isDep) classes.push('selected-dep');
                    if (isRet) classes.push('selected-ret');
                    if (inRange) classes.push('in-range');

                    html += `<td>
                        <button type="button" class="${classes.join(' ')}" data-date="${ymd}" ${(isPast && !isToday) ? 'disabled' : ''}>
                            <span class="ms-cal-day-num">${dateNum}</span>
                            ${fare ? `<span class="ms-cal-day-fare ${isLowest ? 'lowest' : ''}">${fare}</span>` : ''}
                        </button>
                    </td>`;
                    dateNum++;
                }
            }
            html += `</tr>`;
        }

        html += `</tbody></table></div>`;
        return html;
    }

    function renderDualCalendar() {
        if (!calMonthsGrid) return;

        let m1Year = calViewYear;
        let m1Month = calViewMonth;
        let m2Year = m1Year;
        let m2Month = m1Month + 1;
        if (m2Month > 11) {
            m2Month = 0;
            m2Year++;
        }

        const html1 = buildMonthHTML(m1Year, m1Month, true);
        const html2 = buildMonthHTML(m2Year, m2Month, false);
        calMonthsGrid.innerHTML = html1 + html2;

        // Update header tab displays
        if (calMode === 'multi') {
            const multiDateInput = document.getElementById(`msMultiDate${activeMultiLeg}`);
            const val = multiDateInput ? multiDateInput.value : '';
            if (calTabDep) {
                const label = calTabDep.querySelector('.ms-cal-tab-label');
                if (label) label.textContent = `LEG ${activeMultiLeg} DEPARTURE`;
            }
            if (calDepText) calDepText.textContent = formatFullDate(val);
            if (calTabRet) calTabRet.style.display = 'none';
        } else {
            if (calTabRet) calTabRet.style.display = 'flex';
            if (calTabDep) {
                const label = calTabDep.querySelector('.ms-cal-tab-label');
                if (label) label.textContent = 'DEPARTURE';
            }
            if (depInput && depInput.value && calDepText) {
                calDepText.textContent = formatFullDate(depInput.value);
            }
            if (calRetText) {
                const isRT = document.getElementById('ms_tripType').value === 'roundtrip';
                if (isRT && retInput && retInput.value) {
                    calRetText.innerHTML = `${formatFullDate(retInput.value)} <i class="fa-solid fa-circle-xmark ms-cal-clear-ret" id="msCalClearRet" title="Clear return date"></i>`;
                } else {
                    calRetText.innerHTML = `Select Return`;
                }
            }
        }

        // Bind active tabs style
        if (calTabDep && calTabRet) {
            calTabDep.classList.toggle('active', calMode === 'departure' || calMode === 'multi');
            calTabRet.classList.toggle('active', calMode === 'return');
        }

        // Bind navigation buttons
        const prevBtn = document.getElementById('msCalPrevBtn');
        const nextBtn = document.getElementById('msCalNextBtn');

        if (prevBtn) {
            prevBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                calViewMonth--;
                if (calViewMonth < 0) {
                    calViewMonth = 11;
                    calViewYear--;
                }
                renderDualCalendar();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                calViewMonth++;
                if (calViewMonth > 11) {
                    calViewMonth = 0;
                    calViewYear++;
                }
                renderDualCalendar();
            });
        }

        // Re-bind clear return icon inside header
        const clearRetIcon = document.getElementById('msCalClearRet');
        if (clearRetIcon) {
            clearRetIcon.addEventListener('click', function(e) {
                e.stopPropagation();
                applyTripType('oneway');
                const radioOW = tabOW ? tabOW.querySelector('input') : null;
                if (radioOW) radioOW.checked = true;
                calMode = 'departure';
                renderDualCalendar();
            });
        }

        // Bind Day Click Listeners
        const dayBtns = calMonthsGrid.querySelectorAll('.ms-cal-day-btn:not(.disabled)');
        dayBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const selectedYMD = this.getAttribute('data-date');
                if (!selectedYMD) return;

                if (calMode === 'multi') {
                    // Multi-City Date Selection
                    const dateInput = document.getElementById(`msMultiDate${activeMultiLeg}`);
                    const disp = document.getElementById(`msMultiDepDisp${activeMultiLeg}`);
                    const sub = document.getElementById(`msMultiDepSub${activeMultiLeg}`);
                    if (dateInput) dateInput.value = selectedYMD;
                    if (disp) disp.textContent = formatShortDate(selectedYMD);
                    if (sub) sub.textContent = getDayName(selectedYMD);
                    closeCalendar();
                    return;
                }

                const isRT = document.getElementById('ms_tripType').value === 'roundtrip';
                const clickedDate = new Date(selectedYMD + 'T00:00:00');

                if (calMode === 'departure') {
                    // Set Departure Date
                    if (depInput) depInput.value = selectedYMD;
                    const depDisp = document.getElementById('ms_dep_disp');
                    const depSub = document.getElementById('ms_dep_sub');
                    if (depDisp) depDisp.textContent = formatShortDate(selectedYMD);
                    if (depSub) depSub.textContent = getDayName(selectedYMD);

                    if (isRT) {
                        if (retInput && retInput.value) {
                            const curRet = new Date(retInput.value + 'T00:00:00');
                            if (curRet < clickedDate) {
                                const newRet = new Date(clickedDate);
                                newRet.setDate(newRet.getDate() + 1);
                                const newRetYMD = formatYMD(newRet);
                                retInput.value = newRetYMD;
                                const retDisp = document.getElementById('ms_ret_disp');
                                const retSub = document.getElementById('ms_ret_sub');
                                if (retDisp) retDisp.textContent = formatShortDate(newRetYMD);
                                if (retSub) retSub.textContent = getDayName(newRetYMD);
                            }
                        }
                        calMode = 'return';
                        renderDualCalendar();
                    } else {
                        // Switch mode to return for easy roundtrip selection
                        calMode = 'return';
                        renderDualCalendar();
                        setTimeout(() => {
                            if (document.getElementById('ms_tripType').value === 'oneway') {
                                closeCalendar();
                            }
                        }, 500);
                    }
                } else if (calMode === 'return') {
                    // Set Return Date
                    const curDep = depInput && depInput.value ? new Date(depInput.value + 'T00:00:00') : new Date();

                    if (clickedDate < curDep) {
                        // Clicked earlier than departure -> make this departure!
                        if (depInput) depInput.value = selectedYMD;
                        const depDisp = document.getElementById('ms_dep_disp');
                        const depSub = document.getElementById('ms_dep_sub');
                        if (depDisp) depDisp.textContent = formatShortDate(selectedYMD);
                        if (depSub) depSub.textContent = getDayName(selectedYMD);
                        calMode = 'return';
                        renderDualCalendar();
                    } else {
                        // Valid Return Date Selected!
                        if (retInput) retInput.value = selectedYMD;
                        const retDisp = document.getElementById('ms_ret_disp');
                        const retSub = document.getElementById('ms_ret_sub');
                        if (retDisp) retDisp.textContent = formatShortDate(selectedYMD);
                        if (retSub) retSub.textContent = getDayName(selectedYMD);

                        // Auto-select Round Trip!
                        applyTripType('roundtrip');
                        const radioRT = tabRT ? tabRT.querySelector('input') : null;
                        if (radioRT) radioRT.checked = true;

                        renderDualCalendar();

                        setTimeout(() => {
                            closeCalendar();
                        }, 300);
                    }
                }
            });
        });
    }

    function openCalendar(mode) {
        calMode = mode || 'departure';
        if (calPopup) {
            calPopup.classList.add('open');
            positionCalendarPopup();
            renderDualCalendar();
        }
        if (depChevron) {
            depChevron.className = (calMode === 'departure') ? 'fa-solid fa-chevron-up ms-chevron' : 'fa-solid fa-chevron-down ms-chevron';
            depChevron.style.color = (calMode === 'departure') ? '#0284c7' : '#94a3b8';
        }
        if (retChevron) {
            retChevron.className = (calMode === 'return') ? 'fa-solid fa-chevron-up ms-chevron' : 'fa-solid fa-chevron-down ms-chevron';
            retChevron.style.color = (calMode === 'return') ? '#0284c7' : '#94a3b8';
        }
    }

    function openCalendarForLeg(legNum) {
        calMode = 'multi';
        activeMultiLeg = legNum;
        if (calPopup) {
            calPopup.classList.add('open');
            positionCalendarPopup(legNum);
            renderDualCalendar();
        }
    }

    function closeCalendar() {
        if (calPopup) calPopup.classList.remove('open');
        if (depChevron) {
            depChevron.className = 'fa-solid fa-chevron-down ms-chevron';
            depChevron.style.color = '#94a3b8';
        }
        if (retChevron) {
            retChevron.className = 'fa-solid fa-chevron-down ms-chevron';
            retChevron.style.color = '#94a3b8';
        }
    }

    // Departure Box Click
    const depBox = document.getElementById('msDepartureBox');
    if (depBox) {
        depBox.addEventListener('click', function(e) {
            e.stopPropagation();
            if (calPopup && calPopup.classList.contains('open') && calMode === 'departure') {
                closeCalendar();
            } else {
                openCalendar('departure');
            }
        });
    }

    // Return Box Click
    const retBox = document.getElementById('msReturnField');
    if (retBox) {
        retBox.addEventListener('click', function(e) {
            if (e.target.closest('#msClearReturn')) return;
            e.stopPropagation();
            const currentTrip = document.getElementById('ms_tripType').value;
            if (currentTrip !== 'roundtrip') {
                applyTripType('roundtrip');
                const radioRT = tabRT ? tabRT.querySelector('input') : null;
                if (radioRT) radioRT.checked = true;
            }
            if (calPopup && calPopup.classList.contains('open') && calMode === 'return') {
                closeCalendar();
            } else {
                openCalendar('return');
            }
        });
    }

    // Multi-City Leg 1 & 2 Departure Click
    document.querySelectorAll('.ms-multi-dep-box').forEach(box => {
        box.addEventListener('click', function(e) {
            e.stopPropagation();
            const leg = parseInt(this.getAttribute('data-leg') || 1);
            openCalendarForLeg(leg);
        });
    });

    // Calendar Tab Clicks
    if (calTabDep) {
        calTabDep.addEventListener('click', function(e) {
            e.stopPropagation();
            calMode = 'departure';
            renderDualCalendar();
        });
    }

    if (calTabRet) {
        calTabRet.addEventListener('click', function(e) {
            e.stopPropagation();
            const currentTrip = document.getElementById('ms_tripType').value;
            if (currentTrip !== 'roundtrip') {
                applyTripType('roundtrip');
                const radioRT = tabRT ? tabRT.querySelector('input') : null;
                if (radioRT) radioRT.checked = true;
            }
            calMode = 'return';
            renderDualCalendar();
        });
    }

    // Clear Return Date in Search Bar
    const clearRetBtn = document.getElementById('msClearReturn');
    if (clearRetBtn) {
        clearRetBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            applyTripType('oneway');
            const radioOW = tabOW ? tabOW.querySelector('input') : null;
            if (radioOW) radioOW.checked = true;
            closeCalendar();
        });
    }

    // Close calendar on click outside
    document.addEventListener('click', function(e) {
        if (calPopup && calPopup.classList.contains('open') && !e.target.closest('#msCalendarPopup') && !e.target.closest('#msDepartureBox') && !e.target.closest('#msReturnField') && !e.target.closest('.ms-multi-dep-box')) {
            closeCalendar();
        }
    });

    // Window resize handler to keep calendar popup aligned
    window.addEventListener('resize', function() {
        if (calPopup && calPopup.classList.contains('open')) {
            positionCalendarPopup(activeMultiLeg);
        }
    });

    // Shared Traveller Popup Handlers
    const travPopup = document.getElementById('msTravellerPopup');
    const travBox = document.getElementById('msTravellerBox');
    const multiTravBox = document.getElementById('msMultiTravellerBox');

    function toggleTravellerPopup(e) {
        e.stopPropagation();
        if (!travPopup) return;
        travPopup.style.display = (travPopup.style.display === 'block') ? 'none' : 'block';
    }

    if (travBox) travBox.addEventListener('click', toggleTravellerPopup);
    if (multiTravBox) multiTravBox.addEventListener('click', toggleTravellerPopup);

    document.addEventListener('click', function(e) {
        if (travPopup && !e.target.closest('#msTravellerPopup') && !e.target.closest('#msTravellerBox') && !e.target.closest('#msMultiTravellerBox')) {
            travPopup.style.display = 'none';
        }
    });
});

// Passenger counter update helper
function msPaxUpdate(type, delta) {
    let adults = parseInt(document.getElementById('ms_adults').value || 1);
    let children = parseInt(document.getElementById('ms_children').value || 0);
    let infants = parseInt(document.getElementById('ms_infants').value || 0);

    if (type === 'adult') {
        adults = Math.max(1, Math.min(9, adults + delta));
        document.getElementById('ms_adults').value = adults;
        document.getElementById('ms_adultCount').textContent = adults;
    } else if (type === 'child') {
        children = Math.max(0, Math.min(9, children + delta));
        document.getElementById('ms_children').value = children;
        document.getElementById('ms_childCount').textContent = children;
    } else if (type === 'infant') {
        infants = Math.max(0, Math.min(4, infants + delta));
        document.getElementById('ms_infants').value = infants;
        document.getElementById('ms_infantCount').textContent = infants;
    }

    msUpdateTravellerText();
}

function msUpdateTravellerText() {
    const adults = parseInt(document.getElementById('ms_adults').value || 1);
    const children = parseInt(document.getElementById('ms_children').value || 0);
    const infants = parseInt(document.getElementById('ms_infants').value || 0);
    const total = adults + children + infants;
    const cabin = document.getElementById('ms_cabin_class').value || 'Economy';

    const disp = document.getElementById('msTravellerDisplay');
    const multiDisp = document.getElementById('msMultiTravellerDisplay');
    const sub = document.getElementById('ms_cabin_sub');
    const multiSub = document.getElementById('msMultiCabinSub');

    const formattedText = (total < 10 ? '0' + total : total) + ' Traveller' + (total > 1 ? 's' : '');

    if (disp) disp.textContent = formattedText;
    if (multiDisp) multiDisp.textContent = formattedText;
    if (sub) sub.textContent = cabin;
    if (multiSub) multiSub.textContent = cabin;
}

// 2. Date Carousel Controls & Date Navigation
function navigateDate(newDate, element) {
    if (!newDate) return;

    // Check if newDate is in the past
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const targetDate = new Date(newDate + 'T00:00:00');
    if (targetDate < today) {
        return;
    }

    // Immediate visual update on clicked element
    if (element && element.classList) {
        document.querySelectorAll('.date-pill').forEach(function(p) {
            p.classList.remove('active');
            const str = p.querySelector('strong');
            if (str && !p.classList.contains('disabled-date')) {
                str.style.color = '#0f172a';
            }
        });
        element.classList.add('active');
        const activeStr = element.querySelector('strong');
        if (activeStr) {
            activeStr.style.color = '#16a34a';
        }
    }

    // Display smooth loading overlay
    const overlay = document.getElementById('dateLoadingOverlay');
    const titleEl = document.getElementById('dloDateText');
    if (titleEl) {
        try {
            const dateObj = new Date(newDate + 'T00:00:00');
            const options = { weekday: 'short', day: '2-digit', month: 'short' };
            titleEl.textContent = 'Finding flights for ' + dateObj.toLocaleDateString('en-US', options) + '...';
        } catch(e) {
            titleEl.textContent = 'Finding flights for ' + newDate + '...';
        }
    }
    if (overlay) {
        overlay.style.display = 'flex';
    }

    // Sync departure date input in modifySearchForm as well
    const msDepInput = document.getElementById('ms_departure_date');
    if (msDepInput) {
        msDepInput.value = newDate;
    }

    // Submit dedicated date carousel form
    const carouselForm = document.getElementById('dateCarouselForm');
    const carouselDepInput = document.getElementById('carousel_departure_date');
    if (carouselForm && carouselDepInput) {
        carouselDepInput.value = newDate;

        const retInput = document.getElementById('carousel_return_date');
        if (retInput && retInput.value) {
            const retDate = new Date(retInput.value + 'T00:00:00');
            if (retDate < targetDate) {
                const newRet = new Date(targetDate);
                newRet.setDate(newRet.getDate() + 3);
                const yr = newRet.getFullYear();
                const mo = String(newRet.getMonth() + 1).padStart(2, '0');
                const da = String(newRet.getDate()).padStart(2, '0');
                retInput.value = yr + '-' + mo + '-' + da;
            }
        }
        carouselForm.submit();
        return;
    }

    // Fallback if dateCarouselForm is not found
    const form = document.getElementById('modifySearchForm');
    if (msDepInput && form) {
        form.submit();
    }
}

function selectSearchDate(newDate) {
    navigateDate(newDate);
}

function shiftDateCarousel(direction) {
    if (direction < 0) {
        const prevBtn = document.querySelector('.date-carousel-container .date-arrow-btn:first-child');
        if (prevBtn && !prevBtn.disabled) {
            prevBtn.click();
            return;
        }
    } else {
        const nextBtn = document.querySelector('.date-carousel-container .date-arrow-btn:last-child');
        if (nextBtn && !nextBtn.disabled) {
            nextBtn.click();
            return;
        }
    }

    const container = document.getElementById('dateCarouselItems');
    if (container) {
        container.scrollBy({ left: direction * 150, behavior: 'smooth' });
    }
}

// 3. Sorting Engine (Cheapest, Fastest, Best Value)
let currentSort = 'cheapest';

function setSortTab(sortType, element) {
    currentSort = sortType;
    document.querySelectorAll('.sort-tab').forEach(t => t.classList.remove('active'));
    if (element) element.classList.add('active');
    if (window.syncDrawerSortTabs) {
        window.syncDrawerSortTabs(sortType);
    }

    const sortCardContainer = (container, selector) => {
        if (!container) return;
        const cards = Array.from(container.querySelectorAll(selector));
        if (cards.length === 0) return;

        cards.sort((a, b) => {
            const priceA = parseFloat(a.getAttribute('data-price') || 0);
            const priceB = parseFloat(b.getAttribute('data-price') || 0);
            const durA = parseInt(a.getAttribute('data-duration-mins') || 120);
            const durB = parseInt(b.getAttribute('data-duration-mins') || 120);
            const stopsA = parseInt(a.getAttribute('data-stops') || 0);
            const stopsB = parseInt(b.getAttribute('data-stops') || 0);
            const scoreA = parseFloat(a.getAttribute('data-score') || (priceA + durA * 8));
            const scoreB = parseFloat(b.getAttribute('data-score') || (priceB + durB * 8));

            // Always push any <= 0 price to the bottom
            if (priceA <= 0 && priceB > 0) return 1;
            if (priceB <= 0 && priceA > 0) return -1;

            if (sortType === 'cheapest') {
                return priceA - priceB || stopsA - stopsB || durA - durB;
            } else if (sortType === 'fastest') {
                return durA - durB || stopsA - stopsB || priceA - priceB;
            } else if (sortType === 'best_value') {
                return scoreA - scoreB;
            }
            return priceA - priceB;
        });

        cards.forEach(c => container.appendChild(c));
    };

    sortCardContainer(document.getElementById('flightListContainer'), '.f-card');
    sortCardContainer(document.getElementById('pairedIntlContainer'), '.intl-rt-card');
    sortCardContainer(document.getElementById('onwardFlightGroup'), '.onward-card');
    sortCardContainer(document.getElementById('returnFlightGroup'), '.return-card');
}

// 4. Interactive Sidebar Filter State & Engine
let selectedStopFilter = 'all';
let selectedDepSlots = [];
let selectedArrSlots = [];

function toggleStopFilter(elem, filterVal) {
    if (elem.classList.contains('active')) {
        elem.classList.remove('active');
        selectedStopFilter = 'all';
    } else {
        document.querySelectorAll('.stop-box').forEach(b => b.classList.remove('active'));
        elem.classList.add('active');
        selectedStopFilter = filterVal;
    }
    applyFilters();
}

function toggleTimeSlot(elem, type) {
    elem.classList.toggle('active');
    const slot = elem.getAttribute(type === 'dep' ? 'data-dep-slot' : 'data-arr-slot');
    let targetArr = (type === 'dep') ? selectedDepSlots : selectedArrSlots;

    if (elem.classList.contains('active')) {
        if (!targetArr.includes(slot)) targetArr.push(slot);
    } else {
        const idx = targetArr.indexOf(slot);
        if (idx > -1) targetArr.splice(idx, 1);
    }
    applyFilters();
}

function toggleMoreAirports() {
    const extras = document.querySelectorAll('.connect-airport-item.extra-airport');
    const btn = document.getElementById('toggleMoreAirportsBtn');
    if (!extras.length || !btn) return;
    const isCurrentlyHidden = (extras[0].style.display === 'none');
    extras.forEach(el => {
        el.style.display = isCurrentlyHidden ? 'flex' : 'none';
    });
    btn.textContent = isCurrentlyHidden ? '- Less Airports' : '+ ' + extras.length + ' Airports';
}

const fareDataCache = {};
const fareDataLoading = {};

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&#039;');
}

function loadLiveFareDetails(idx) {
    if (!idx) return;
    if (fareDataCache[idx]) {
        renderLiveFareData(idx, fareDataCache[idx]);
        return;
    }
    if (fareDataLoading[idx]) return;

    const card = document.getElementById('flight_card_' + idx);
    if (!card) return;

    fareDataLoading[idx] = true;

    const postData = new URLSearchParams();
    postData.append('tui', card.dataset.tui || '');
    postData.append('airline', card.dataset.airline || '');
    postData.append('flight_number', card.dataset.fn || '');
    postData.append('price', card.dataset.price || '');
    postData.append('from', card.dataset.from || '');
    postData.append('to', card.dataset.to || '');
    postData.append('index', card.dataset.index || '');

    fetch('<?php echo site_url('flight/ajax_fare_details'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: postData.toString()
    })
    .then(response => response.json())
    .then(res => {
        fareDataLoading[idx] = false;
        if (res && res.status === 'success') {
            fareDataCache[idx] = res;
            renderLiveFareData(idx, res);
        }
    })
    .catch(err => {
        fareDataLoading[idx] = false;
        console.warn('Fare details fetch error:', err);
    });
}

function renderLiveFareData(idx, data) {
    if (!data) return;

    // 1. Tab headers
    if (data.rules) {
        if (data.rules.change_tab_title) {
            const btnChange = document.getElementById('btn_rule_change_' + idx);
            if (btnChange) btnChange.textContent = data.rules.change_tab_title;
            const thChange = document.getElementById('th_change_' + idx);
            if (thChange) thChange.textContent = data.rules.change_tab_title;
        }
        if (data.rules.cancel_tab_title) {
            const btnCancel = document.getElementById('btn_rule_cancel_' + idx);
            if (btnCancel) btnCancel.textContent = data.rules.cancel_tab_title;
            const thCancel = document.getElementById('th_cancel_' + idx);
            if (thCancel) thCancel.textContent = data.rules.cancel_tab_title;
        }

        // Tables
        const tbodyChange = document.getElementById('tbody_change_' + idx);
        if (tbodyChange && data.rules.change_fee && data.rules.change_fee.length > 0) {
            tbodyChange.innerHTML = data.rules.change_fee.map(function(r) {
                return '<tr><td>' + escapeHtml(r.desc) + '</td><td>' + escapeHtml(r.amount) + '</td></tr>';
            }).join('');
        }

        const tbodyCancel = document.getElementById('tbody_cancel_' + idx);
        if (tbodyCancel && data.rules.cancel_fee && data.rules.cancel_fee.length > 0) {
            tbodyCancel.innerHTML = data.rules.cancel_fee.map(function(r) {
                return '<tr><td>' + escapeHtml(r.desc) + '</td><td>' + escapeHtml(r.amount) + '</td></tr>';
            }).join('');
        }

        const tbodyAto = document.getElementById('tbody_ato_' + idx);
        if (tbodyAto && data.rules.ato_fee && data.rules.ato_fee.length > 0) {
            tbodyAto.innerHTML = data.rules.ato_fee.map(function(r) {
                return '<tr><td>' + escapeHtml(r.desc) + '</td><td>' + escapeHtml(r.amount) + '</td></tr>';
            }).join('');
        }
    }

    // 2. Base Fare
    if (data.base_fare !== undefined) {
        const baseFmt = '₹ ' + Number(data.base_fare).toLocaleString('en-IN');
        const elBase = document.getElementById('disp_base_fare_' + idx);
        if (elBase) elBase.textContent = baseFmt;

        const elAdultRate = document.getElementById('disp_adult_rate_' + idx);
        if (elAdultRate) elAdultRate.textContent = baseFmt;

        const elAdultTotal = document.getElementById('disp_adult_total_' + idx);
        if (elAdultTotal) elAdultTotal.textContent = baseFmt;
    }

    // 3. Tax & Charges
    if (data.total_tax !== undefined) {
        const taxFmt = '₹ ' + Number(data.total_tax).toLocaleString('en-IN');
        const elTax = document.getElementById('disp_total_tax_' + idx);
        if (elTax) elTax.textContent = taxFmt;
    }

    // 4. Itemized Taxes
    if (data.taxes && data.taxes.length > 0) {
        const taxBox = document.getElementById('disp_tax_subitems_' + idx);
        if (taxBox) {
            taxBox.innerHTML = data.taxes.map(function(t) {
                return '<div class="f-fare-subrow"><span>' + escapeHtml(t.name) + '</span><span>₹ ' + Number(t.amount).toLocaleString('en-IN') + '</span></div>';
            }).join('');
        }
    }

    // 5. Total Amount
    if (data.total_amount !== undefined) {
        const totalFmt = '₹ ' + Number(data.total_amount).toLocaleString('en-IN');
        const elTotal = document.getElementById('disp_total_amount_' + idx);
        if (elTotal) elTotal.textContent = totalFmt;
    }
}

function toggleFlightDetails(drawerId, btn) {
    const drawer = document.getElementById(drawerId);
    if (!drawer) return;
    const isVisible = (drawer.style.display === 'block');
    drawer.style.display = isVisible ? 'none' : 'block';
    if (btn) {
        btn.textContent = isVisible ? '+ Details' : '- Details';
        btn.style.color = isVisible ? '#0284c7' : '#2563eb';
    }
    if (!isVisible) {
        const idx = drawerId.replace('details_drawer_', '');
        loadLiveFareDetails(idx);
    }
}

function switchDrawerTab(tabBtn, targetPaneId) {
    const parentDrawer = tabBtn.closest('.f-details-drawer');
    if (!parentDrawer) return;
    parentDrawer.querySelectorAll('.f-drawer-tab').forEach(b => b.classList.remove('active'));
    parentDrawer.querySelectorAll('.drawer-pane-content').forEach(p => p.style.display = 'none');

    tabBtn.classList.add('active');
    const targetPane = document.getElementById(targetPaneId);
    if (targetPane) targetPane.style.display = 'block';

    if (targetPaneId && targetPaneId.indexOf('drawer_pane_fare_') === 0) {
        const idx = targetPaneId.replace('drawer_pane_fare_', '');
        loadLiveFareDetails(idx);
    }
}

function switchRuleSubTab(subBtn, targetSubId) {
    const parentContainer = subBtn.closest('.fare-rules-layout');
    if (!parentContainer) return;
    parentContainer.querySelectorAll('.rule-sub-btn').forEach(b => b.classList.remove('active'));
    parentContainer.querySelectorAll('.rule-subpane').forEach(p => p.style.display = 'none');

    subBtn.classList.add('active');
    const targetSub = document.getElementById(targetSubId);
    if (targetSub) targetSub.style.display = 'block';
}

function toggleFareBreakdown(triggerEl) {
    const group = triggerEl.closest('.f-fare-group');
    if (!group) return;
    const subitems = group.querySelector('.f-fare-subitems');
    const icon = group.querySelector('.f-fare-toggle-icon');
    if (!subitems || !icon) return;

    const isHidden = (subitems.style.display === 'none' || window.getComputedStyle(subitems).display === 'none');
    if (isHidden) {
        subitems.style.display = 'flex';
        icon.classList.remove('fa-circle-plus');
        icon.classList.add('fa-circle-minus');
    } else {
        subitems.style.display = 'none';
        icon.classList.remove('fa-circle-minus');
        icon.classList.add('fa-circle-plus');
    }
}

function updatePriceSlider(val) {
    const label = document.getElementById('priceRangeMax');
    if (label) label.textContent = '₹ ' + parseInt(val).toLocaleString('en-IN');
    applyFilters();
}

function resetAllFilters() {
    // 1. Reset Stops
    document.querySelectorAll('.stop-box').forEach(b => b.classList.remove('active'));
    selectedStopFilter = 'all';

    // 2. Reset Fare Type
    const refCb = document.getElementById('filterRefundable');
    if (refCb) refCb.checked = false;
    const nonRefCb = document.getElementById('filterNonRefundable');
    if (nonRefCb) nonRefCb.checked = false;

    // 3. Reset Departure & Arrival Times
    document.querySelectorAll('.time-box').forEach(b => b.classList.remove('active'));
    selectedDepSlots = [];
    selectedArrSlots = [];

    // 4. Reset Airlines (All unchecked by default to show all results)
    document.querySelectorAll('.airline-checkbox').forEach(cb => cb.checked = false);
    const multiCb = document.getElementById('filterMultiAirline');
    if (multiCb) multiCb.checked = true;

    // 5. Reset Price Range Slider
    const slider = document.getElementById('priceRangeSlider');
    if (slider) {
        slider.value = slider.max;
        updatePriceSlider(slider.max);
    }

    // 6. Reset Connecting Airports
    document.querySelectorAll('.connect-airport-cb').forEach(cb => cb.checked = false);

    applyFilters();
}

// Master Filter Function
function applyFilters() {
    const filterRef = document.getElementById('filterRefundable') ? document.getElementById('filterRefundable').checked : false;
    const filterNonRef = document.getElementById('filterNonRefundable') ? document.getElementById('filterNonRefundable').checked : false;
    const slider = document.getElementById('priceRangeSlider');
    const maxPrice = slider ? parseFloat(slider.value) : Infinity;

    // Helper to evaluate refundability match
    const checkRefMatch = function(isRef) {
        if (filterRef && !filterNonRef) return isRef === true;
        if (filterNonRef && !filterRef) return isRef === false;
        return true;
    };

    // Selected Airlines (If none selected, show all airlines!)
    const selectedAirlines = Array.from(document.querySelectorAll('.airline-checkbox:checked')).map(cb => cb.value.toUpperCase());
    
    // Selected Connecting Airports (If none selected, show all connecting flights!)
    const selectedAirports = Array.from(document.querySelectorAll('.connect-airport-cb:checked')).map(cb => cb.value.toUpperCase());

    let visibleCount = 0;

    // Filter One-Way Flight Cards
    const oneWayCards = document.querySelectorAll('.f-card');
    const hasMultiStops = Array.from(oneWayCards).some(c => parseInt(c.getAttribute('data-stops') || 0) >= 2);

    oneWayCards.forEach(card => {
        const stops = parseInt(card.getAttribute('data-stops') || 0);
        const price = parseFloat(card.getAttribute('data-price') || 0);
        if (price <= 0) {
            card.style.display = 'none';
            return;
        }
        const airline = (card.getAttribute('data-airline') || '').toUpperCase();
        const depSlot = card.getAttribute('data-depslot') || 'morning';
        const arrSlot = card.getAttribute('data-arrslot') || 'morning';
        const isRef = card.getAttribute('data-refundable') === '1';
        const via = (card.getAttribute('data-via') || '').toUpperCase();

        // 1. Stops check
        let matchStops = true;
        if (selectedStopFilter === '0') matchStops = (stops === 0);
        else if (selectedStopFilter === '1') matchStops = (stops === 1);
        else if (selectedStopFilter === '1+' || selectedStopFilter === '2+') {
            matchStops = hasMultiStops ? (stops >= 2) : (stops >= 1);
        }

        // 2. Fare Type check
        let matchRef = checkRefMatch(isRef);

        // 3. Departure Slot check
        let matchDep = true;
        if (selectedDepSlots.length > 0 && !selectedDepSlots.includes(depSlot)) matchDep = false;

        // 4. Arrival Slot check
        let matchArr = true;
        if (selectedArrSlots.length > 0 && !selectedArrSlots.includes(arrSlot)) matchArr = false;

        // 5. Airline check (If none selected, show ALL. If selected, show only checked airlines!)
        let matchAirline = (selectedAirlines.length === 0) || selectedAirlines.includes(airline);

        // 6. Price Slider check
        let matchPrice = (price <= maxPrice);

        // 7. Connecting Airport check
        let matchAirport = true;
        if (selectedAirports.length > 0) {
            if (stops === 0) {
                matchAirport = false;
            } else {
                matchAirport = selectedAirports.includes(via);
            }
        }

        const isMatch = matchStops && matchRef && matchDep && matchArr && matchAirline && matchPrice && matchAirport;

        card.style.display = isMatch ? 'block' : 'none';
        if (isMatch) visibleCount++;
    });

    // Filter Round-Trip Sector Cards
    const onwardCards = document.querySelectorAll('.onward-card');
    const returnCards = document.querySelectorAll('.return-card');

    if (onwardCards.length > 0 || returnCards.length > 0) {
        let firstVisibleOnward = null;
        let firstVisibleReturn = null;

        onwardCards.forEach(card => {
            const stops = parseInt(card.getAttribute('data-stops') || 0);
            const price = parseFloat(card.getAttribute('data-price') || 0);
            if (price <= 0) {
                card.style.display = 'none';
                return;
            }
            const airline = (card.getAttribute('data-airline') || '').toUpperCase();
            const depSlot = card.getAttribute('data-depslot') || 'morning';
            const isRef = card.getAttribute('data-refundable') === '1';

            let matchStops = (selectedStopFilter === 'all') || (selectedStopFilter === '0' && stops === 0) || (selectedStopFilter === '1' && stops === 1) || (selectedStopFilter === '1+' && stops >= 1) || (selectedStopFilter === '2+' && stops >= 2);
            let matchDep = (selectedDepSlots.length === 0) || selectedDepSlots.includes(depSlot);
            let matchAirline = (selectedAirlines.length === 0) || selectedAirlines.includes(airline);
            let matchPrice = (price <= maxPrice);
            let matchRef = checkRefMatch(isRef);

            const isMatch = matchStops && matchDep && matchAirline && matchPrice && matchRef;
            card.style.display = isMatch ? 'block' : 'none';
            if (isMatch && !firstVisibleOnward) {
                firstVisibleOnward = card.querySelector('input[type="radio"]');
            }
        });

        returnCards.forEach(card => {
            const stops = parseInt(card.getAttribute('data-stops') || 0);
            const price = parseFloat(card.getAttribute('data-price') || 0);
            if (price <= 0) {
                card.style.display = 'none';
                return;
            }
            const airline = (card.getAttribute('data-airline') || '').toUpperCase();
            const depSlot = card.getAttribute('data-depslot') || 'morning';
            const isRef = card.getAttribute('data-refundable') === '1';

            let matchStops = (selectedStopFilter === 'all') || (selectedStopFilter === '0' && stops === 0) || (selectedStopFilter === '1' && stops === 1) || (selectedStopFilter === '1+' && stops >= 1) || (selectedStopFilter === '2+' && stops >= 2);
            let matchDep = (selectedDepSlots.length === 0) || selectedDepSlots.includes(depSlot);
            let matchAirline = (selectedAirlines.length === 0) || selectedAirlines.includes(airline);
            let matchPrice = (price <= maxPrice);
            let matchRef = checkRefMatch(isRef);

            const isMatch = matchStops && matchDep && matchAirline && matchPrice && matchRef;
            card.style.display = isMatch ? 'block' : 'none';
            if (isMatch && !firstVisibleReturn) {
                firstVisibleReturn = card.querySelector('input[type="radio"]');
            }
        });

        if (firstVisibleOnward) firstVisibleOnward.checked = true;
        if (firstVisibleReturn) firstVisibleReturn.checked = true;
        if (typeof updateRoundTripSelection === 'function') updateRoundTripSelection();
    }

    // Filter Paired International Round-Trip Cards (Akbar RS / Paired View)
    const intlCards = document.querySelectorAll('.intl-rt-card');
    if (intlCards.length > 0) {
        const multiCb = document.getElementById('filterMultiAirline');
        const showMultiAirline = multiCb ? multiCb.checked : true;
        const hasIntlMultiStops = Array.from(intlCards).some(c => parseInt(c.getAttribute('data-stops') || 0) >= 2);
        let intlVisibleCount = 0;

        intlCards.forEach(card => {
            const stops = parseInt(card.getAttribute('data-stops') || 0);
            const price = parseFloat(card.getAttribute('data-price') || 0);
            if (price <= 0) {
                card.style.display = 'none';
                return;
            }
            const airlines = (card.getAttribute('data-airlines') || '').toUpperCase().split(',').map(s => s.trim()).filter(Boolean);
            const isMulti = card.getAttribute('data-multi-airline') === '1';
            const depSlot = card.getAttribute('data-depslot') || 'morning';
            const arrSlot = card.getAttribute('data-arrslot') || 'morning';
            const isRef = card.getAttribute('data-refundable') === '1';
            const vias = (card.getAttribute('data-via') || '').toUpperCase().split(',').map(s => s.trim()).filter(Boolean);

            const matchMulti = showMultiAirline || !isMulti;
            let matchStops = true;
            if (selectedStopFilter === '0') matchStops = (stops === 0);
            else if (selectedStopFilter === '1') matchStops = (stops === 1);
            else if (selectedStopFilter === '1+' || selectedStopFilter === '2+') {
                matchStops = hasIntlMultiStops ? (stops >= 2) : (stops >= 1);
            }
            const matchRef = checkRefMatch(isRef);
            const matchDep = (selectedDepSlots.length === 0) || selectedDepSlots.includes(depSlot);
            const matchArr = (selectedArrSlots.length === 0) || selectedArrSlots.includes(arrSlot);
            const matchAirline = (selectedAirlines.length === 0) || airlines.some(a => selectedAirlines.includes(a));
            const matchPrice = (price <= maxPrice);
            const matchAirport = (selectedAirports.length === 0) || (stops > 0 && vias.some(v => selectedAirports.includes(v)));

            const isMatch = matchMulti && matchStops && matchRef && matchDep && matchArr && matchAirline && matchPrice && matchAirport;
            card.style.display = isMatch ? '' : 'none';
            if (isMatch) intlVisibleCount++;
        });

        visibleCount = intlVisibleCount;
        const intlBadge = document.getElementById('intlFlightCountBadge');
        if (intlBadge) {
            intlBadge.textContent = 'Showing ' + intlVisibleCount + ' flight' + (intlVisibleCount !== 1 ? 's' : '');
        }
    }

    // Update Live Count Badge & No-Result Message
    const countBadge = document.getElementById('flightCountBadge');
    if (countBadge) {
        countBadge.textContent = 'Showing ' + visibleCount + ' flight' + (visibleCount !== 1 ? 's' : '');
    }

    const noMatchMsg = document.getElementById('noFilterMatchMsg');
    if (noMatchMsg) {
        const hasAnyCards = (oneWayCards.length > 0 || intlCards.length > 0);
        noMatchMsg.style.display = (hasAnyCards && visibleCount === 0) ? 'block' : 'none';
    }
}

// Initial sorting & filtering on page load
document.addEventListener('DOMContentLoaded', function() {
    setSortTab('cheapest', document.getElementById('sortCheapest') || document.getElementById('intlSortCheapest'));
});
</script>
