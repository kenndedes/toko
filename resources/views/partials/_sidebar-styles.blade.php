{{-- Shared variables and precise admin-like sidebar CSS --}}
<style>
    :root{
        --brand-purple: #7B3AED;
        --brand-purple-50: #FCFAFF;
        --brand-purple-100: #F8F5FF; /* background */
        --brand-purple-200: #E9D5FF;
        --brand-purple-300: #D8B4FE;
        --brand-purple-400: #C084FC; /* accent */
        --brand-purple-600: #6D28D9; /* hover */
        --text-primary: #111827;    /* main text */
        --text-secondary: #6B7280;  /* muted */
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        background:
            radial-gradient(circle at top right, rgba(123,58,237,0.06), transparent 25%),
            linear-gradient(180deg, #ffffff 0%, #fbf8ff 100%);
        color: var(--text-primary);
    }

    ::selection {
        background: rgba(123, 58, 237, 0.16);
        color: #111827;
    }

    /* Sidebar container copied and normalized from admin layout */
    .sidebar {
        min-height: 100vh;
        background: linear-gradient(180deg, var(--brand-purple-100) 0%, #ffffff 100%);
        color: var(--text-primary);
        position: fixed;
        top: 0; left: 0;
        width: 260px;
        overflow-y: auto;
        border-right: 1px solid rgba(233, 213, 255, 0.8);
        box-shadow: 8px 0 30px rgba(123, 58, 237, 0.04);
        padding-bottom: 5.25rem; /* space for footer */
    }

    .sidebar .p-4 { padding: 1rem !important; }
    .sidebar .brand-area { padding-bottom: 0.75rem; border-bottom: 1px solid rgba(233, 213, 255, 0.8); }

    .sidebar .brand { display:flex; align-items:center; gap:0.75rem; }
    .sidebar .brand .logo {
        width:48px; height:48px; border-radius:16px;
        background: linear-gradient(135deg, var(--brand-purple) 0%, #A78BFA 100%);
        display:flex; align-items:center; justify-content:center; color:white;
        box-shadow: 0 12px 24px rgba(123, 58, 237, 0.22);
    }

    .sidebar .brand small,
    .sidebar .brand h5 {
        line-height: 1.2;
    }

    /* Menu header */
    .sidebar .menu-title { color: var(--text-secondary); font-weight: 700; font-size: 0.72rem; letter-spacing: 0.08em; padding: 0.9rem 0.75rem 0.45rem; }

    /* Nav link style follows bootstrap's .nav-link shape but with our theme */
    .nav.flex-column { display:block; padding: 0 0.5rem; }
    .nav-link { position: relative; display:flex; align-items:center; gap:0.75rem; padding: 14px 20px; border-radius: 14px; color: var(--text-secondary); text-decoration:none; margin: 6px 12px; font-weight:600; border: 1px solid transparent; }
    .nav-link i { font-size: 1.2rem; width: 24px; text-align:center; }
    .nav-link:hover { background-color: rgba(233, 213, 255, 0.6); color: var(--brand-purple); border-color: rgba(233, 213, 255, 0.9); transform: translateX(2px); }
    .nav-link.active { background: linear-gradient(135deg, rgba(233, 213, 255, 0.95), rgba(248, 245, 255, 0.95)); color: var(--brand-purple); font-weight:700; border-color: rgba(233, 213, 255, 0.95); box-shadow: 0 12px 24px rgba(123,58,237,0.08); }
    .nav-link.active::before { content: ''; position: absolute; left: 8px; top: 10px; bottom: 10px; width: 5px; background: linear-gradient(180deg, var(--brand-purple) 0%, var(--brand-purple-400) 100%); border-radius: 8px; box-shadow: 0 2px 8px rgba(123,58,237,0.12); }

    /* Footer / Tips card */
    .sidebar .tips-card { background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(248,245,255,0.95)); border: 1px solid rgba(233, 213, 255, 0.85); border-radius: 18px; padding: 14px; color: var(--text-secondary); box-shadow: 0 12px 26px rgba(123,58,237,0.06); }
    .sidebar .tips-card .title { color: var(--brand-purple); font-weight:700; display:flex; gap: 0.5rem; align-items:center; }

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
        background: rgba(255,255,255,0.92);
        border-top: 1px solid rgba(233, 213, 255, 0.9);
        box-shadow: 0 -10px 30px rgba(123, 58, 237, 0.08);
        z-index: 50;
        backdrop-filter: blur(14px);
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
        border-radius: 12px;
    }

    .bottom-nav-item:hover { background-color: var(--brand-purple-100); color: var(--brand-purple); }
    .bottom-nav-item.active { background: linear-gradient(135deg, rgba(233,213,255,0.95), rgba(248,245,255,0.95)); color: var(--brand-purple); }
</style>
