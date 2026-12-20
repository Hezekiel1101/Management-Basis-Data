<style>
    .invoice-nowrap { white-space: nowrap; }
    .invoice-actions { display: flex; flex-wrap: wrap; gap: 6px; }
    .invoice-actions-row {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    .invoice-actions-row .master-data-button { padding: 7px 10px; }
    .invoice-actions-row .master-data-button-edit { margin-right: 0; }
    .invoice-actions-row .master-data-delete-form { display: inline-flex; }
    .invoice-button-details { background: #EFF6FF; color: var(--blue); }
    .invoice-button-details:hover { background: #DBEAFE; }
    .invoice-button-print { background: #ECFDF5; color: #047857; }
    .invoice-button-print:hover { background: #D1FAE5; }
    .invoice-detail-total td {
        background: #F8FAFC;
        font-weight: 700;
    }
    .invoice-print-page {
        max-width: 900px;
        margin: 0 auto;
        padding: 36px;
        border: 1px solid var(--border);
        background: #fff;
        color: #111827;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
    }
    .invoice-print-heading {
        margin-bottom: 20px;
        color: var(--navy);
        font-size: 30px;
        font-weight: 700;
    }
    .invoice-print-company { line-height: 1.6; }
    .invoice-print-info {
        display: flex;
        justify-content: space-between;
        gap: 24px;
        margin: 28px 0;
        line-height: 1.8;
    }
    .invoice-print-table { width: 100%; border-collapse: collapse; }
    .invoice-print-table th {
        padding: 10px;
        border: 1px solid #111827;
        background: var(--blue);
        color: #fff;
        text-align: center;
    }
    .invoice-print-table td {
        padding: 9px;
        border: 1px solid #111827;
        color: #111827;
    }
    .invoice-print-center { text-align: center; }
    .invoice-print-right { text-align: right; }
    .invoice-print-footer {
        display: flex;
        justify-content: space-between;
        gap: 24px;
        margin-top: 40px;
    }
    .invoice-signature { width: 200px; line-height: 1.5; }
    .invoice-print-actions { margin-top: 22px; }
    @media (max-width: 768px) {
        .invoice-print-page { padding: 20px; }
        .invoice-print-info { flex-direction: column; gap: 8px; }
        .invoice-print-table th, .invoice-print-table td { padding: 6px; font-size: 12px; }
    }
    @media print {
        .sidebar, .topbar, .invoice-print-actions { display: none !important; }
        body { display: block !important; background: #fff !important; }
        .main { padding: 0 !important; overflow: visible !important; }
        .invoice-print-page {
            max-width: none;
            margin: 0;
            padding: 0;
            border: 0;
        }
        .invoice-print-table th {
            background: var(--blue) !important;
            color: #fff !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
