<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Product Form - Dashboard</title>
    <link rel="icon" href="{{ asset('homes/image/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Noto Sans Khmer', 'Inter', sans-serif;
        }

        .image-preview {
            transition: all 0.3s ease;
        }

        .upload-area {
            transition: all 0.2s ease;
        }

        .upload-area:hover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }

        .upload-area.drag-over {
            border-color: #2563eb;
            background-color: #dbeafe;
            transform: scale(1.02);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

    <!-- Header -->
    @include('layouts.header')

    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
                <a href="{{ url('/') }}"
                    class="py-4 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-800">
                    ទំព័រដើម
                </a>
                <a href="{{ url('/products') }}" class="py-4 font-semibold text-blue-600 border-b-2 border-blue-600">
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
                <a href="{{ url('/products') }}" class="flex items-center text-gray-600 hover:text-gray-800 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Products
                </a>
                <h2 class="text-3xl font-bold text-gray-800" id="formTitle">Add Product</h2>
            </div>

            <div class="bg-white rounded-xl shadow-md p-8">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                        <input type="text" name="name" id="productName" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition outline-none"
                            placeholder="Enter product name" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Barcode *</label>
                        <input type="text" name="barcode" id="productBarcode" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition outline-none"
                            placeholder="Enter barcode" />
                    </div>

                    <!-- Image Upload Section -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Profile Image / រូបភាព</label>
                        <input type="file" name="profile_image" accept="image/*" id="profile_image"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer mb-3" />

                        <div class="w-32 h-32 relative">
                            <img id="previewImg"
                                class="hidden w-full h-full object-cover rounded-lg border-2 border-gray-200"
                                alt="Profile Preview">
                            <div id="placeholder"
                                class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                                Preview
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                        <input type="date" name="date" id="productDate" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition outline-none" />
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Save Product
                        </button>
                        <a href="{{ url('products') }}"
                            class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition text-center">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        const profileInput = document.getElementById('profile_image');
        const previewImg = document.getElementById('previewImg');
        const placeholder = document.getElementById('placeholder');

        profileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                previewImg.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        });
    </script>
</body>

</html
