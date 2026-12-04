<style>
    .receipt {
        max-width: 560px;
        width: 100%;
        margin: 0 auto;
        border: 1px solid #111111;
        padding: 20px;
        background: #ffffff;
        color: #111111;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
        line-height: 1.5;
    }
    .receipt-header {
        text-align: center;
        padding-bottom: 12px;
        border-bottom: 2px solid #111111;
        margin-bottom: 14px;
    }
    .receipt-header h1,
    .receipt-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.4px;
        color: #111111;
    }
    .receipt-header p {
        margin: 2px 0 0;
        font-size: 11px;
        color: #111111;
    }
    .receipt .section {
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px dashed #666666;
    }
    .receipt .section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .receipt .section-title {
        margin: 0 0 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #111111;
    }
    .receipt .kv-table {
        width: 100%;
        border-collapse: collapse;
    }
    .receipt .kv-table td {
        padding: 2px 0;
        vertical-align: top;
    }
    .receipt .kv-table td:first-child {
        width: 42%;
        color: #333333;
    }
    .receipt .kv-table td:last-child {
        text-align: right;
        font-weight: 600;
        color: #111111;
    }
    .receipt .items-table {
        width: 100%;
        border-collapse: collapse;
    }
    .receipt .items-table th,
    .receipt .items-table td {
        padding: 4px 0;
        vertical-align: top;
    }
    .receipt .items-table th {
        text-align: left;
        font-size: 11px;
        border-bottom: 1px solid #111111;
    }
    .receipt .items-table th.num,
    .receipt .items-table td.num {
        text-align: right;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .receipt .items-table th.qty,
    .receipt .items-table td.qty {
        text-align: center;
        width: 48px;
    }
    .receipt .summary-row td {
        padding-top: 6px;
        border-top: 1px solid #111111;
    }
    .receipt .total-row td {
        padding-top: 6px;
        border-top: 2px solid #111111;
        font-size: 13px;
        font-weight: 700;
    }
    .receipt .status-box {
        margin-top: 10px;
        padding: 6px 10px;
        border: 1px solid #111111;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 700;
        color: #111111;
    }
    .receipt .mono {
        font-family: "Courier New", Courier, monospace;
    }
    .receipt .muted {
        font-size: 11px;
        color: #333333;
    }
    .receipt .footer-note {
        text-align: center;
        font-size: 11px;
        margin-top: 4px;
        color: #111111;
    }
    @media print {
        body {
            background: #ffffff !important;
            color: #000000 !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .receipt {
            max-width: none !important;
            width: 100% !important;
            border: 1px solid #000000 !important;
            box-shadow: none !important;
        }
    }
</style>

