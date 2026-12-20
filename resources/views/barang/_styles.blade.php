<style>
    .barang-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--surface);
        box-shadow: var(--shadow);
    }
    .barang-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }
    .barang-card-header h2 {
        color: var(--text);
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 600;
    }
    .barang-table-wrap { overflow-x: auto; }
    .barang-table { width: 100%; border-collapse: collapse; }
    .barang-table th {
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
    .barang-table td {
        padding: 15px 24px;
        border-bottom: 1px solid #F1F5F9;
        color: var(--text);
        font-size: 14px;
    }
    .barang-table tr:last-child td { border-bottom: 0; }
    .barang-table tbody tr:hover td { background: #F8FAFC; }
    .barang-empty {
        padding: 40px !important;
        color: var(--muted) !important;
        text-align: center;
    }
    .barang-actions { white-space: nowrap; }
    .barang-actions-row { display: flex; flex-wrap: nowrap; align-items: center; gap: 6px; white-space: nowrap; }
    .barang-actions-row .barang-button { padding: 7px 10px; }
    .barang-actions-row .barang-button-edit { margin-right: 0; }
    .barang-actions-row .barang-delete-form { display: inline-flex; }
    .barang-button {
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
    .barang-button-primary { background: var(--navy); color: #fff; }
    .barang-button-primary:hover { background: var(--blue); }
    .barang-button-edit { margin-right: 8px; background: #EFF6FF; color: var(--blue); }
    .barang-button-edit:hover { background: #DBEAFE; }
    .barang-button-delete { background: #FEF2F2; color: #DC2626; }
    .barang-button-delete:hover { background: #FEE2E2; }
    .barang-delete-form { display: inline; }
    .barang-form-card {
        max-width: 700px;
        padding: 32px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--surface);
        box-shadow: var(--shadow);
    }
    .barang-form-card h2 {
        margin-bottom: 24px;
        color: var(--text);
        font-family: 'Inter', sans-serif;
        font-size: 20px;
    }
    .barang-form-group { margin-bottom: 22px; }
    .barang-form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }
    .barang-input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #fff;
        color: var(--text);
        font: 14px 'Inter', sans-serif;
    }
    .barang-input:focus { border-color: var(--blue); outline: 2px solid rgba(29, 112, 184, 0.15); }
    .barang-field-error { display: block; margin-top: 6px; color: #DC2626; font-size: 13px; }
    .barang-form-actions { display: flex; gap: 12px; margin-top: 28px; }
    .barang-button-cancel { border: 1px solid var(--navy); background: transparent; color: var(--navy); }
    .barang-button-cancel:hover { border-color: var(--blue); background: #EFF6FF; color: var(--blue); }
    .barang-alert {
        margin-bottom: 18px;
        padding: 12px 16px;
        border: 1px solid #BBF7D0;
        border-radius: 8px;
        background: #F0FDF4;
        color: #166534;
        font-size: 14px;
    }
    @media (max-width: 768px) {
        .barang-card-header { align-items: flex-start; flex-direction: column; }
        .barang-table th, .barang-table td { padding: 12px 14px; }
        .barang-form-card { padding: 22px; }
        .barang-form-actions { flex-direction: column; }
    }
</style>
