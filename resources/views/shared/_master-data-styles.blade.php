<style>
    .master-data-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--surface);
        box-shadow: var(--shadow);
    }
    .master-data-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }
    .master-data-card-header h2 {
        color: var(--text);
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 600;
    }
    .master-data-table-wrap { overflow-x: auto; }
    .master-data-table { width: 100%; border-collapse: collapse; }
    .master-data-table th {
        padding: 12px 24px;
        border-bottom: 1px solid var(--border);
        background: #F8FAFC;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-align: left;
        text-transform: uppercase;
    }
    .master-data-table td {
        padding: 15px 24px;
        border-bottom: 1px solid #F1F5F9;
        color: var(--text);
        font-size: 14px;
    }
    .master-data-table tr:last-child td { border-bottom: 0; }
    .master-data-table tbody tr:hover td { background: #F8FAFC; }
    .master-data-empty {
        padding: 40px !important;
        color: var(--muted) !important;
        text-align: center;
    }
    .currency-nowrap { white-space: nowrap; }
    .master-data-actions { white-space: nowrap; }
    .master-data-actions-row {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    .master-data-actions-row .master-data-button { padding: 7px 10px; }
    .master-data-actions-row .master-data-button-edit { margin-right: 0; }
    .master-data-actions-row .master-data-delete-form { display: inline-flex; }
    .master-data-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 16px;
        border: 0;
        border-radius: 8px;
        font: 600 13px 'Inter', sans-serif;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s;
    }
    .master-data-button-primary { background: var(--navy); color: #fff; }
    .master-data-button-primary:hover { background: var(--blue); }
    .master-data-button-edit { margin-right: 8px; background: #EFF6FF; color: var(--blue); }
    .master-data-button-edit:hover { background: #DBEAFE; }
    .master-data-button-delete { background: #FEF2F2; color: #DC2626; }
    .master-data-button-delete:hover { background: #FEE2E2; }
    .master-data-delete-form { display: inline; }
    .master-data-form-card {
        max-width: 700px;
        padding: 32px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--surface);
        box-shadow: var(--shadow);
    }
    .master-data-form-group { margin-bottom: 22px; }
    .master-data-form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }
    .master-data-input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #fff;
        color: var(--text);
        font: 14px 'Inter', sans-serif;
    }
    .master-data-input:focus { border-color: var(--blue); outline: 2px solid rgba(29, 112, 184, 0.15); }
    .master-data-field-error { display: block; margin-top: 6px; color: #DC2626; font-size: 13px; }
    .master-data-form-actions { display: flex; gap: 12px; margin-top: 28px; }
    .master-data-button-cancel { border: 1px solid var(--navy); background: transparent; color: var(--navy); }
    .master-data-button-cancel:hover { border-color: var(--blue); background: #EFF6FF; color: var(--blue); }
    .master-data-alert {
        margin-bottom: 18px;
        padding: 12px 16px;
        border: 1px solid #BBF7D0;
        border-radius: 8px;
        background: #F0FDF4;
        color: #166534;
        font-size: 14px;
    }
    @media (max-width: 768px) {
        .master-data-card-header { align-items: flex-start; flex-direction: column; }
        .master-data-table th, .master-data-table td { padding: 12px 14px; }
        .master-data-form-card { padding: 22px; }
        .master-data-form-actions { flex-direction: column; }
    }
</style>
