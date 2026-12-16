<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="/thm/assets" data-template="horizontal-menu-template">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>PRINC'EVAN SARL</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('logope.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">

    <!-- Icons -->
    <link rel="stylesheet" href="/thm/assets/vendor/fonts/fontawesome.css" />

    <!-- ICONES EN LOCAL -->
    <link rel="stylesheet" href="/thm/assets/vendor/fonts/tabler-icons.css" />
    <!-- ICONES EN LIGNE -->
    <link rel="stylesheet" href="/thm/assets/vendor/fonts/tabler-icons.css" />

    <link rel="stylesheet" href="/thm/assets/vendor/fonts/flag-icons.css" />


    <!-- Core CSS -->
    <link rel="stylesheet" href="/thm/assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="/thm/assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="/thm/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="/thm/assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="/thm/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="/thm/assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="/thm/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css">
    <link rel="stylesheet" href="/thm/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css">
    <link rel="stylesheet" href="/thm/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css">
    <link rel="stylesheet" href="/thm/assets/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet" href="/thm/assets/vendor/libs/spinkit/spinkit.css" />
    <link rel="stylesheet" href="/thm/assets/vendor/libs/sweetalert2/sweetalert2.css" />

    <link rel="stylesheet" href="/thm/assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="/thm/assets/vendor/libs/bootstrap-select/bootstrap-select.css" />

    <link rel="stylesheet" href="/thm/assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
    <link rel="stylesheet" href="/thm/assets/vendor/libs/bs-stepper/bs-stepper.css" />

    <!--INTEGRATION AJAX-->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Helpers -->
    <script src="/thm/assets/vendor/js/helpers.js"></script>
    <script src="/thm/assets/js/config.js"></script>

    <!-- js_telecharges -->
    <script src="/thm/assets/js/js_telecharges/unpkg.js" integrity="sha384-LVDqwVjDycEmBHx5AA2VCclOfpm4vIH/V0unzypF9RxQovVYKFmTdPj4ZiZyyPeA" crossorigin="anonymous" defer></script>
    <script src="/thm/assets/js/js_telecharges/hyperscript.js"></script>

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
    <style>
        html,
        body,
        .layout-wrapper,
        .layout-container,
        .layout-page,
        .content-wrapper {
            background-color: #fff !important;
        }

        @media only screen and (max-width: 768px) {
            .cacher_sur_mobile {
                display: none;
            }
        }

        .scroll-to-top
        {
            z-index: 999999;
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: none;
            width: 48px;
            height: 48px;
            padding: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid #d5e8f0;
            border-radius: 50%;
            background: #fff;
            color: #0e7490;
            box-shadow: 0 8px 22px rgba(18, 59, 85, 0.18);
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.25s ease, transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .scroll-to-top:hover
        {
            background: #0e7490;
            color: #fff;
            box-shadow: 0 10px 26px rgba(18, 59, 85, 0.24);
            transform: translateY(-3px);
        }

        .scroll-to-top:focus-visible
        {
            outline: 3px solid rgba(14, 116, 144, 0.28);
            outline-offset: 3px;
        }

        .scroll-to-top i
        {
            font-size: 1.3rem;
            line-height: 1;
        }
    </style>
</head>
