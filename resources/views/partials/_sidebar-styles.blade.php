{{-- Shared variables and precise admin-like sidebar CSS --}}
<style>
    :root{
        --brand-purple: #7B3AED;
        --brand-purple-100: #F8F5FF; /* background */
        --brand-purple-200: #F2ECFF;
        --brand-purple-400: #C084FC; /* accent */
        --brand-purple-600: #6D28D9; /* hover */
        --text-primary: #111827;    /* main text */
        --text-secondary: #6B7280;  /* muted */
    }

    /* Sidebar container copied and normalized from admin layout */
    .sidebar {
        min-height: 100vh;
        background-color: var(--brand-purple-100);
        color: var(--text-primary);
        position: fixed;
        top: 0; left: 0;
        width: 260px;
        overflow-y: auto;
        border-right: 1px solid var(--brand-purple-200);
        padding-bottom: 5.25rem; /* space for footer */
    }

    .sidebar .p-4 { padding: 1rem !important; }
    .sidebar .brand-area { padding-bottom: 0.75rem; border-bottom: 1px solid var(--brand-purple-200); }

    .sidebar .brand { display:flex; align-items:center; gap:0.75rem; }
    .sidebar .brand .logo {
        width:48px; height:48px; border-radius:12px;
        background: linear-gradient(135deg, var(--brand-purple) 0%, #A78BFA 100%);
        display:flex; align-items:center; justify-content:center; color:white;
    }

    /* Menu header */
    .sidebar .menu-title { color: var(--text-secondary); font-weight: 600; font-size: 0.75rem; letter-spacing: 0.5px; padding: 0.75rem 0.75rem; }

    /* Nav link style follows bootstrap's .nav-link shape but with our theme */
    .nav.flex-column { display:block; padding: 0 0.5rem; }
    .nav-link { position: relative; display:flex; align-items:center; gap:0.75rem; padding: 14px 20px; border-radius: 10px; color: var(--text-secondary); text-decoration:none; margin: 4px 12px; font-weight:500; }
    .nav-link i { font-size: 1.2rem; width: 24px; text-align:center; }
    .nav-link:hover { background-color: var(--brand-purple-200); color: var(--brand-purple); }
    .nav-link.active { background-color: var(--brand-purple-200); color: var(--brand-purple); font-weight:600; }
    .nav-link.active::before { content: ''; position: absolute; left: 8px; top: 8px; bottom: 8px; width: 6px; background: linear-gradient(180deg, var(--brand-purple) 0%, var(--brand-purple-400) 100%); border-radius: 8px; box-shadow: 0 2px 8px rgba(123,58,237,0.12); }

    /* Footer / Tips card */
    .sidebar .tips-card { background-color: white; border: 1px solid var(--brand-purple-200); border-radius: 12px; padding: 12px; color: var(--text-secondary); }
    .sidebar .tips-card .title { color: var(--brand-purple); font-weight:600; display:flex; gap: 0.5rem; align-items:center; }

    /* Footer logout */
    .sidebar .sidebar-footer { position: absolute; bottom: 1rem; left: 1rem; right: 1rem; }

    /* Keep a layout helper for content */
    .main-content { margin-left: 260px; }

    /* Responsive adjustments */
    @media (max-width: 767px) {
        .sidebar { position: fixed; transform: translateX(-110%); transition: transform 0.24s ease; z-index: 50; }
        .sidebar.open { transform: translateX(0%); }
        .main-content { margin-left: 0; }
        /* ensure content doesn’t hide behind bottom navigation */
        .main-content { padding-bottom: 5rem !important; }
    }

    /* Bottom Navigation (mobile) */
    .bottom-nav {
        position: fixed;
        bottom: 0; left: 0; right: 0;
        background-color: #ffffff;
        border-top: 1px solid var(--brand-purple-200);
        box-shadow: 0 -2px 10px rgba(123, 58, 237, 0.08);
        z-index: 50;
    }

    .bottom-nav-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 0.5rem;
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.3s;
    }

    .bottom-nav-item:hover { background-color: var(--brand-purple-100); color: var(--brand-purple); }
    .bottom-nav-item.active { background-color: var(--brand-purple-200); color: var(--brand-purple); }
</style>
