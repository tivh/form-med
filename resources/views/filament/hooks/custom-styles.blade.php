<style>
    /* Vitória Hospitalar Custom Red & White/Dark Branding Styles */
    :root {
        --vh-primary: #C83333;
        --vh-primary-dark: #962626;
        --vh-primary-light: #fcf5f5;
    }

    /* Light mode specific */
    html:not(.dark) .fi-topbar {
        background-color: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
    }

    html:not(.dark) .fi-sidebar-item-active > a,
    html:not(.dark) .fi-sidebar-item-active > button {
        background-color: #fcf5f5 !important;
        color: #C83333 !important;
        border-left: 3px solid #C83333;
        font-weight: 600 !important;
    }

    html:not(.dark) .fi-sidebar-item-active svg {
        color: #C83333 !important;
    }

    html:not(.dark) .fi-section, 
    html:not(.dark) .fi-ta-ctn {
        border-radius: 1rem !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04), 0 2px 4px -1px rgba(0, 0, 0, 0.02) !important;
        border: 1px solid #f1f5f9 !important;
    }

    /* Dark mode specific */
    .dark .fi-topbar {
        background-color: #0f172a !important;
        border-bottom: 1px solid #1e293b !important;
    }

    .dark .fi-sidebar-item-active > a,
    .dark .fi-sidebar-item-active > button {
        background-color: rgba(200, 51, 51, 0.15) !important;
        color: #d97070 !important;
        border-left: 3px solid #C83333;
        font-weight: 600 !important;
    }

    .dark .fi-sidebar-item-active svg {
        color: #d97070 !important;
    }

    .dark .fi-section, 
    .dark .fi-ta-ctn {
        border-radius: 1rem !important;
        border: 1px solid #1e293b !important;
    }

    /* Brand logo container - General & Topbar / Sidebar */
    .fi-logo {
        height: auto !important;
        min-height: 3.25rem !important;
        display: inline-flex !important;
        align-items: center !important;
        background-color: #0f172a !important;
        padding: 0.4rem 0.85rem !important;
        border-radius: 0.75rem !important;
        border: 1px solid #1e293b !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
    }

    .fi-logo img {
        height: 3.25rem !important;
        width: auto !important;
        max-width: 220px !important;
        object-fit: contain !important;
    }

    .fi-sidebar-header {
        height: auto !important;
        min-height: 4.5rem !important;
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
    }

    /* Filament Login Page Logo Frame - Enlarged & Distinct */
    .fi-simple-layout .fi-logo,
    .fi-simple-header .fi-logo,
    .fi-simple-main .fi-logo {
        height: auto !important;
        min-height: 5rem !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #0f172a !important;
        padding: 1rem 1.75rem !important;
        border-radius: 1.25rem !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
        border: 1px solid #1e293b !important;
        margin: 0.5rem auto 1.25rem auto !important;
    }

    .fi-simple-layout .fi-logo img,
    .fi-simple-header .fi-logo img,
    .fi-simple-main .fi-logo img {
        height: 5rem !important;
        max-height: 5.5rem !important;
        width: auto !important;
        max-width: 320px !important;
        object-fit: contain !important;
    }

    /* Primary buttons */
    .fi-btn-primary {
        background-color: #C83333 !important;
        transition: all 0.2s ease-in-out;
    }
    .fi-btn-primary:hover {
        background-color: #962626 !important;
        transform: translateY(-1px);
    }
</style>
