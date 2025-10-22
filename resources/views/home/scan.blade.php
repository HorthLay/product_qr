<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>QR Scanner - Dashboard</title>
    <link rel="icon" href="{{ asset('homes/image/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Noto Sans Khmer', 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Header -->
    @include('layouts.header')
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8 overflow-x-auto">
                <a href="/"
                    class="py-4 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
                    ទំព័រដើម
                </a>
                <a href="/products" class="py-4 font-semibold text-blue-600 border-b-2 border-blue-600">
                    មុខទំនិញ
                </a>
                @if (Auth::check() && Auth::user()->user_type === 'Admin')
                    <a href="{{ url('/users') }}"
                        class="py-4 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
                        គ្រប់គ្រងអ្នកប្រើ
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <a href="products.html" class="flex items-center text-gray-600 hover:text-gray-800 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Products
                </a>
                <h2 class="text-3xl font-bold text-gray-800">ស្កេន QR កូដ</h2>
                <p class="text-gray-600 mt-2">Point your camera at a QR code to scan</p>
            </div>

            <div class="bg-white rounded-xl shadow-md p-4 sm:p-8">
                <!-- QR Scanner Container -->
                <div id="qr-reader-container" class="relative w-full h-64 sm:h-96 mb-4 overflow-hidden rounded-lg">
                    <div id="qr-reader" class="w-full h-full"></div>
                </div>

                <!-- Scan Result -->
                <div id="scan-result"
                    class="hidden mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-center">
                    <p class="text-green-800 font-semibold">Scan Successful!</p>
                    <p id="scan-data" class="text-green-700 mt-2"></p>
                </div>

                <!-- Close Button -->
                <button id="closeBtn"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg">
                    បិទ Scanner
                </button>
            </div>
        </div>
    </main>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let html5QrCode = null;

        function startScanner() {
            const qrReaderContainer = document.getElementById('qr-reader');
            html5QrCode = new Html5Qrcode('qr-reader');

            // Calculate QR box size based on container
            const containerWidth = qrReaderContainer.clientWidth;
            const qrBoxSize = Math.min(containerWidth, 300);

            html5QrCode.start({
                    facingMode: 'environment'
                }, {
                    fps: 10,
                    qrbox: {
                        width: qrBoxSize,
                        height: qrBoxSize
                    }
                },
                (decodedText) => {
                    // Stop scanning
                    html5QrCode.stop().catch(() => {});
                    // Handle the result
                    handleScanResult(decodedText);
                },
                (errorMessage) => {
                    // Ignore errors (e.g., no QR code detected)
                }
            ).catch(err => {
                console.error('Scanner error:', err);
                alert(
                    'Unable to start camera. Please check permissions and ensure you are using HTTPS or localhost.'
                );
            });
        }

        function handleScanResult(decodedText) {
            const resultDiv = document.getElementById('scan-result');
            const dataDiv = document.getElementById('scan-data');
            resultDiv.classList.remove('hidden');

            try {
                // Try to parse as JSON (e.g., product data)
                const scannedData = JSON.parse(decodedText);
                if (scannedData.url) {
                    // Redirect to the URL in the QR code
                    window.location.href = scannedData.url;
                } else {
                    // Show product info and redirect to products page
                    dataDiv.innerHTML = `
                        <strong>Product:</strong> ${scannedData.name || 'N/A'}<br>
                        <strong>Barcode:</strong> ${scannedData.barcode || 'N/A'}<br>
                        <strong>Date:</strong> ${scannedData.date || 'N/A'}
                    `;
                    setTimeout(() => {
                        window.location.href = '/products';
                    }, 2000);
                }
            } catch (e) {
                // If not JSON, check if it's a URL
                if (decodedText.startsWith('http')) {
                    dataDiv.textContent = 'Redirecting to: ' + decodedText;
                    setTimeout(() => {
                        window.location.href = decodedText;
                    }, 1000);
                } else {
                    // Invalid QR code
                    dataDiv.textContent = 'Invalid QR code. Please try again.';
                    setTimeout(() => {
                        resultDiv.classList.add('hidden');
                        startScanner(); // Restart scanner
                    }, 2000);
                }
            }
        }

        // Stop scanner when leaving page
        document.getElementById('closeBtn').addEventListener('click', () => {
            if (html5QrCode) {
                html5QrCode.stop().catch(() => {});
                window.location.href = '/products';
            }
        });

        // Start scanner on page load
        window.addEventListener('load', startScanner);

        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            if (html5QrCode) {
                html5QrCode.stop().catch(() => {});
            }
        });
    </script>
</body>


</html>
