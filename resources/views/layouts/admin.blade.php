<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Flowries Bouquets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'flowries-pink': '#ec4899',
                        'flowries-purple': '#a855f7',
                    }
                }
            }
        }
    </script>
    <style>
        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 200px;
            box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
            padding: 12px 16px;
            z-index: 9999;
            border-radius: 8px;
            top: 100%;
            margin-top: 8px;
            border: 1px solid #f3e8ff;
            right: 0;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-toggle::after {
            content: '';
            display: inline-block;
            width: 0;
            height: 0;
            margin-left: 5px;
            vertical-align: 0.255em;
            border-top: 0.3em solid currentColor;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
            transition: transform 0.2s;
        }

        .dropdown-toggle.active::after {
            transform: rotate(180deg);
        }

        .dropdown-item {
            padding: 8px 0;
            display: block;
            text-decoration: none;
            color: #374151;
        }

        .dropdown-item:hover {
            color: #ec4899;
        }

        .dropdown-item i {
            margin-right: 8px;
            min-width: 16px;
        }

        .dropdown-divider {
            border-top: 1px solid #e5e7eb;
            margin: 8px 0;
        }
    </style>
    <script>
        function toggleDropdown(id) {
            const menu = document.getElementById(id);
            const toggle = event.target.closest('.dropdown-toggle');

            document.querySelectorAll('.dropdown-menu').forEach(m => {
                if (m.id !== id) {
                    m.classList.remove('show');
                }
            });

            document.querySelectorAll('.dropdown-toggle').forEach(t => {
                if (t !== toggle) {
                    t.classList.remove('active');
                }
            });

            menu.classList.toggle('show');
            toggle.classList.toggle('active');
        }

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.relative')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('show');
                });
                document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                    toggle.classList.remove('active');
                });
            }
        });
    </script>
</head>

<body class="bg-gradient-to-br from-pink-50 to-purple-50 min-h-screen overflow-x-hidden">
    <!-- Navbar Admin -->
    @include('layouts.navbar-admin')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Admin -->
    @include('layouts.footer-admin')
</body>

</html>
