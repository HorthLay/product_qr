<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Update Product - Dashboard</title>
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
            <div class="flex flex-wrap space-x-8">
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
                    ត្រឡប់ទៅទំនិញ
                </a>
                <h2 class="text-3xl font-bold text-gray-800">កែប្រែមុខទំនិញ</h2>
            </div>

            <div class="bg-white rounded-xl shadow-md p-8">
                <form action="{{ route('products.update', $encryptedId) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf

                    <!-- Product Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">ឈ្មោះទំនិញ *</label>
                        <input type="text" name="name" id="productName" required
                            value="{{ old('name', $product->name) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            placeholder="បញ្ចូលឈ្មោះទំនិញ" />
                    </div>

                    <!-- Barcode -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">បាកូដ *</label>
                        <input type="text" name="barcode" id="productBarcode" required
                            value="{{ old('barcode', $product->barcode) }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                            placeholder="បញ្ចូលបាកូដ" />
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">រូបភាព</label>
                        <input type="file" name="image" accept="image/*" id="image"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer mb-3" />

                        <div class="w-32 h-32 relative">
                            @if ($product->image)
                                <img id="previewImg" src="{{ asset($product->image) }}"
                                    class="w-full h-full object-cover rounded-lg border-2 border-gray-200"
                                    alt="Product Image">
                                <div id="placeholder" class="hidden"></div>
                            @else
                                <img id="previewImg"
                                    class="hidden w-full h-full object-cover rounded-lg border-2 border-gray-200"
                                    alt="Profile Preview">
                                <div id="placeholder"
                                    class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                                    Preview
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">កាលបរិច្ឆេទ *</label>
                        <input type="date" name="producted_at" id="productDate" required
                            value="{{ old('producted_at', $product && $product->producted_at ? $product->producted_at->format('Y-m-d') : '') }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none" />
                    </div>


                    <!-- Buttons -->
                    <div class="flex flex-col sm:flex-row sm:space-x-3 space-y-3 sm:space-y-0 pt-4">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            កែប្រែទំនិញ
                        </button>
                        <a href="{{ url('/products') }}"
                            class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition text-center">
                            បោះបង់
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        const imageInput = document.getElementById('image');
        const previewImg = document.getElementById('previewImg');
        const placeholder = document.getElementById('placeholder');

        imageInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    previewImg.src = event.target.result;
                    previewImg.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
