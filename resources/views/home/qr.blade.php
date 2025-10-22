<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset('homes/image/logo.png') }}">
    <title>QR Code - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Noto Sans Khmer', 'Inter', sans-serif;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* PRINT STYLES */
        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: white !important;
                margin: 0;
                padding: 0;
            }

            body * {
                visibility: hidden;
            }

            .print-area,
            .print-area * {
                visibility: visible;
            }

            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 100%;
                padding: 20px;
                margin: 0;
                box-shadow: none !important;
                border-radius: 0 !important;
                background: white !important;
            }

            .print-area h1 {
                color: #1f2937 !important;
                font-size: 28pt !important;
                margin-bottom: 8pt !important;
            }

            .print-area h2 {
                color: #1f2937 !important;
                font-size: 20pt !important;
            }

            .print-area p,
            .print-area span,
            .print-area li {
                color: #374151 !important;
                font-size: 11pt !important;
            }

            .no-print {
                display: none !important;
            }

            .print-area .bg-gradient-to-br {
                background: #eff6ff !important;
                border: 1px solid #dbeafe !important;
            }

            .print-area .shadow-xl,
            .print-area .shadow-lg {
                box-shadow: none !important;
            }

            .print-area .border-4 {
                border: 3px solid #2563eb !important;
            }

            .print-area .bg-yellow-50 {
                background: #fefce8 !important;
                border: 1px solid #fde047 !important;
            }

            .print-area .border-t {
                border-top: 1px solid #e5e7eb !important;
            }

            /* Logo container */
            .print-logo {
                background: linear-gradient(135deg, #ffffff 0%, #2563eb 100%) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Ensure QR code is crisp */
            #qrCodeContainer canvas {
                image-rendering: -webkit-optimize-contrast;
                image-rendering: crisp-edges;
            }

            /* Better spacing for print */
            .print-area>div {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">

    <!-- Header -->
    @include('layouts.header')

    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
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
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Back Button -->
        <div class="mb-6 no-print">
            <a href="/product-detail/1"
                class="inline-flex items-center space-x-2 text-gray-600 hover:text-gray-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span class="font-semibold">ត្រឡប់ក្រោយ / Back to Product Details</span>
            </a>
        </div>

        <!-- QR Code Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden fade-in print-area">
            <div class="p-8 text-center">

                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-center space-x-3 mb-4">
                        <div
                            class="print-logo bg-gradient-to-br from-white to-white-700 w-16 h-16 rounded-xl flex items-center justify-center shadow-md text-white font-bold text-2xl">
                            <img src="{{ asset('homes/image/logo.png') }}" alt="logo" class="w-12 h-12" />
                        </div>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">QR Code</h1>
                    <p class="text-gray-500">ស្កេន QR កូដនេះដើម្បីមើលព័ត៌មានទំនិញ</p>
                </div>

                <!-- Product Info -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $product->name }}</h2>
                    <div class="space-y-2 text-gray-700">
                        <p class="flex items-center justify-center space-x-2">
                            <span class="font-semibold">Barcode:</span>
                            <span>{{ $product->barcode }}</span>
                        </p>
                        <p class="flex items-center justify-center space-x-2">
                            <span class="font-semibold">Date:</span>
                            <span>{{ \Carbon\Carbon::parse($product->producted_at)->format('d/m/Y') }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- QR Code -->
                <div class="flex justify-center mb-8">
                    <div class="bg-white p-8 rounded-2xl shadow-lg border-4 border-blue-600">
                        <div id="qrCodeContainer"></div>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-8 text-left">
                    <p class="font-semibold text-yellow-800 mb-1">របៀបប្រើប្រាស់ / How to Use</p>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        <li>• Use your smartphone camera to scan this QR code</li>
                        <li>• ប្រើកាមេរ៉ាទូរស័ព្ទរបស់អ្នកដើម្បីស្កេន QR កូដនេះ</li>
                        <li>• You will be redirected to the product details page</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 no-print">
                    <button onclick="downloadQR()"
                        class="bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 px-6 rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 transition shadow-lg hover:shadow-xl flex items-center justify-center space-x-2">
                        <span>ទាញយក / Download</span>
                    </button>

                    <button onclick="printQR()"
                        class="bg-gradient-to-r from-green-600 to-green-700 text-white py-3 px-6 rounded-lg font-semibold hover:from-green-700 hover:to-green-800 transition shadow-lg hover:shadow-xl flex items-center justify-center space-x-2">
                        <span>បោះពុម្ព / Print</span>
                    </button>

                    <button onclick="shareQR()"
                        class="bg-gradient-to-r from-purple-600 to-purple-700 text-white py-3 px-6 rounded-lg font-semibold hover:from-purple-700 hover:to-purple-800 transition shadow-lg hover:shadow-xl flex items-center justify-center space-x-2">
                        <span>ចែករំលែក / Share</span>
                    </button>
                </div>

                <!-- Additional Info -->
                <div class="mt-8 pt-8 border-t border-gray-200 text-sm text-gray-500">
                    <p>Generated on: <span class="font-semibold" id="currentDate"></span></p>
                    <p class="mt-1">មន្ទីរអធិការកិច្ចខេត្តព្រះសីហនុ - Product Management System</p>
                </div>
            </div>
        </div>

        <!-- QR Code Sizes -->
        <div class="mt-8 bg-white rounded-2xl shadow-xl p-6 no-print fade-in">
            <h3 class="text-xl font-bold text-gray-800 mb-4">ទំហំ QR Code / QR Code Sizes</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <button onclick="changeQRSize(128, event)"
                    class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition">
                    <p class="font-semibold text-gray-800">Small</p>
                    <p class="text-sm text-gray-500">128 x 128</p>
                </button>
                <button onclick="changeQRSize(200, event)"
                    class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition">
                    <p class="font-semibold text-gray-800">Medium</p>
                    <p class="text-sm text-gray-500">200 x 200</p>
                </button>
                <button onclick="changeQRSize(300, event)" class="p-4 border-2 border-blue-500 rounded-lg bg-blue-50">
                    <p class="font-semibold text-gray-800">Large</p>
                    <p class="text-sm text-gray-500">300 x 300</p>
                </button>
                <button onclick="changeQRSize(400, event)"
                    class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition">
                    <p class="font-semibold text-gray-800">X-Large</p>
                    <p class="text-sm text-gray-500">400 x 400</p>
                </button>
            </div>
        </div>
    </main>

    <script>
        let currentQRSize = 300;

        const productData = {
            id: "{{ $product->id }}",
            name: "{{ $product->name }}",
            barcode: "{{ $product->barcode }}",
            url: "{{ url('/product-details/' . $encryptedId) }}"
        };

        function generateQR(size = 300) {
            const qrContainer = document.getElementById('qrCodeContainer');
            qrContainer.innerHTML = '';
            const qrDiv = document.createElement('div');
            qrDiv.id = 'qrcode-display';
            qrContainer.appendChild(qrDiv);

            new QRCode(qrDiv, {
                text: productData.url,
                width: size,
                height: size,
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H
            });
        }

        function changeQRSize(size, event) {
            currentQRSize = size;
            generateQR(size);

            document.querySelectorAll('.grid.grid-cols-2 button').forEach(btn => {
                btn.classList.remove('border-blue-500', 'bg-blue-50');
                btn.classList.add('border-gray-200');
            });

            const clickedButton = event.currentTarget;
            clickedButton.classList.remove('border-gray-200');
            clickedButton.classList.add('border-blue-500', 'bg-blue-50');
        }

        function downloadQR() {
            const canvas = document.querySelector('#qrcode-display canvas');
            if (canvas) {
                const url = canvas.toDataURL('image/png');
                const link = document.createElement('a');
                link.download = `${productData.barcode}-qrcode-${currentQRSize}x${currentQRSize}.png`;
                link.href = url;
                link.click();
            }
        }

        function printQR() {
            window.print();
        }

        function shareQR() {
            const canvas = document.querySelector('#qrcode-display canvas');
            if (canvas) {
                canvas.toBlob(blob => {
                    const file = new File([blob], `${productData.barcode}-qrcode.png`, {
                        type: 'image/png'
                    });

                    if (navigator.share && navigator.canShare({
                            files: [file]
                        })) {
                        navigator.share({
                            title: productData.name,
                            text: `QR Code for ${productData.name}`,
                            files: [file]
                        }).catch(err => console.log('Share failed:', err));
                    } else {
                        navigator.clipboard.writeText(productData.url).then(() => {
                            alert(
                                'Product link copied to clipboard! / បានចម្លងតំណភ្ជាប់ទៅក្ដារតម្បៀតខ្ទាស់!'
                            );
                        });
                    }
                });
            }
        }

        function setCurrentDate() {
            const options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-US', options);
        }

        window.addEventListener('DOMContentLoaded', () => {
            generateQR(currentQRSize);
            setCurrentDate();
        });
    </script>
</body>

</html>
