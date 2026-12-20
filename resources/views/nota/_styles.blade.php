<style>
    .nota-nowrap { white-space: nowrap; }
    .nota-actions { display: flex; flex-wrap: wrap; gap: 6px; }
    .nota-row-actions { display: flex; flex-wrap: nowrap; align-items: center; gap: 6px; white-space: nowrap; }
    .nota-row-actions .master-data-button-edit { margin-right: 0; }
    .nota-row-actions .master-data-button { padding: 7px 10px; }
    .nota-row-actions .master-data-delete-form { display: inline-flex; }
    .nota-button-details { background: #EFF6FF; color: var(--blue); }
    .nota-button-details:hover { background: #DBEAFE; }
    .nota-button-print { background: #ECFDF5; color: #047857; }
    .nota-button-print:hover { background: #D1FAE5; }
    .nota-detail-total td { background: #F8FAFC; font-weight: 700; }
    .nota-print-page {
        max-width: 900px;
        margin: 0 auto;
        padding: 36px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #fff;
        color: #111827;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
    }
    .nota-print-heading { margin-bottom: 20px; color: var(--navy); font-size: 30px; font-weight: 700; }
    .nota-print-info { display: flex; justify-content: space-between; gap: 24px; margin: 28px 0; line-height: 1.8; }
    .nota-print-table { width: 100%; border-collapse: collapse; }
    .nota-print-table th { padding: 10px; border: 1px solid #111827; background: var(--blue); color: #fff; text-align: center; }
    .nota-print-table td { padding: 9px; border: 1px solid #111827; color: #111827; }
    .nota-print-center { text-align: center; }
    .nota-print-right { text-align: right; }
    .nota-print-actions { margin-top: 22px; }
    @media (max-width: 768px) {
        .nota-print-page { padding: 20px; }
        .nota-print-info { flex-direction: column; gap: 8px; }
        .nota-print-table th, .nota-print-table td { padding: 6px; font-size: 12px; }
    }
    @media print {
        .sidebar, .topbar, .nota-print-actions { display: none !important; }
        body { display: block !important; background: #fff !important; }
        .main { padding: 0 !important; overflow: visible !important; }
        .nota-print-page { max-width: none; margin: 0; padding: 0; border: 0; }
        .nota-print-table th {
            background: var(--blue) !important;
            color: #fff !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
