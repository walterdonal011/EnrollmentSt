<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NCST Admissions Portal</title>
    <script src="../Resources/tailwind.js"></script>
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
        }

        .bg-blur {
            background: url('../Images/ncstbg.webp') center/cover no-repeat fixed;
            filter: blur(4px) brightness(0.8);
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
        }

        .portal-card {
            background: rgba(15, 32, 60, 0.95);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(255, 255, 255, 0.85);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #1e3a8a;
            transition: opacity 0.3s;
        }

        .loader-spinner {
            border: 6px solid #e5e7eb;
            border-top: 6px solid #facc15;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="relative min-h-screen flex flex-col items-center justify-center">
    <div class="bg-blur"></div>
    <header class="absolute top-0 left-0 w-full flex items-center px-8 py-4 z-10">
        <img src="../Images/ncstlogo.png" alt="NCST Logo" class="h-12 w-12 object-contain mr-3 drop-shadow-lg">
        <span class="text-xl font-bold text-yellow-400 tracking-wide">NCST Education System</span>
    </header>
    <main class="flex flex-col items-center justify-center w-full min-h-screen z-10">
        <h1 class="text-3xl md:text-4xl font-e  xtrabold text-white mb-8 drop-shadow-lg">NCST Admissions Portal</h1>
        <div class="portal-card rounded-2xl p-10 flex flex-col items-center w-full max-w-sm">
            <div class="flex flex-col items-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-yellow-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                </svg>
                <span class="text-white text-lg font-bold">Admissions</span>
            </div>
            <a href="admission_reg.php" class="w-full mb-3">
                <button class="w-full bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold py-2 rounded transition text-lg">Register</button>
            </a>
            <a href="admission_login.php" class="w-full">
                <button class="w-full bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold py-2 rounded transition text-lg">Login</button>
            </a>
        </div>
        <div class="flex justify-center mt-8">
            <a href="../index.php" class="text-yellow-400 hover:text-yellow-300 font-semibold text-lg transition underline flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                </svg>
                Back to Home
            </a>
        </div>
    </main>
    <div id="page-loader" style="display:none;">
        <div class="flex flex-col items-center">
            <div class="loader-spinner"></div>
            <span>Loading...</span>
        </div>
    </div>
    <script>
        // Page loader on navigation
        function showLoaderAndGo(href) {
            const loader = document.getElementById('page-loader');
            loader.style.display = 'flex';
            setTimeout(() => {
                window.location = href;
            }, 1000);
        }
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (
                    href &&
                    !href.startsWith('#') &&
                    !href.startsWith('javascript:') &&
                    this.target !== '_blank'
                ) {
                    e.preventDefault();
                    showLoaderAndGo(href);
                }
            });
        });

        window.addEventListener('pageshow', function() {
            var loader = document.getElementById('page-loader');
            if (loader) loader.style.display = 'none';
        });
        window.addEventListener('DOMContentLoaded', function() {
            var loader = document.getElementById('page-loader');
            if (loader) loader.style.display = 'none';
        });
    </script>
</body>

</html>