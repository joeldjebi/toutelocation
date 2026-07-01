@push('styles')
<style>
    .proprio-with-sidebar {
        display: flex;
        gap: 2rem;
        align-items: flex-start;
        max-width: 1200px;
        margin: 0 auto;
    }
    .proprio-sidebar {
        width: 220px;
        flex-shrink: 0;
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: 1rem 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }
    .proprio-sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    .proprio-sidebar-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.65rem 1.25rem;
        color: #4b5563;
        text-decoration: none;
        font-size: 0.9rem;
        transition: background 0.15s, color 0.15s;
    }
    .proprio-sidebar-link i {
        width: 1.25rem;
        text-align: center;
        opacity: 0.85;
    }
    .proprio-sidebar-link:hover {
        background: #f3f4f6;
        color: #111827;
    }
    .proprio-sidebar-link.active {
        background: #ecfdf5;
        color: #059669;
        font-weight: 500;
    }
    .proprio-sidebar-hr {
        margin: 0.5rem 1rem;
        border: none;
        border-top: 1px solid #e5e7eb;
    }
    .proprio-sidebar-back {
        color: #6b7280;
        font-size: 0.85rem;
    }
    .proprio-sidebar-back:hover { background: #f9fafb; color: #374151; }
    .proprio-main {
        flex: 1;
        min-width: 0;
    }
    @media (max-width: 768px) {
        .proprio-with-sidebar { flex-direction: column; }
        .proprio-sidebar { width: 100%; }
        .proprio-sidebar-nav { flex-direction: row; flex-wrap: wrap; }
        .proprio-sidebar-link { flex: 1; min-width: 140px; }
        .proprio-sidebar-hr { display: none; }
        .proprio-sidebar-back { width: 100%; }
    }
</style>
@endpush
