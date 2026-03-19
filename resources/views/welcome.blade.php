<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>كتابيه - الكتب الإلكترونية</title>

    <!-- Tailwind CSS CDN (للاختبار السريع) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- خط عربي جميل -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Cairo', sans-serif; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); transition: all 0.3s; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Navbar بسيط -->
    <nav class="bg-teal-700 text-white p-4 shadow-md fixed w-full top-0 z-10">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold">كتابيه</a>
            <div class="space-x-6">
                <a href="/add" class="hover:underline">رفع كتاب</a>
                <a href="/login" class="hover:underline">تسجيل الدخول</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <div class="bg-gradient-to-r from-teal-600 to-teal-800 text-white py-20 text-center mt-16">
        <div class="container mx-auto px-4">
            <h1 class="text-5xl font-bold mb-4">مرحباً بك في كتابيه</h1>
            <p class="text-xl mb-8">منصتك العربية لقراءة وشراء ونشر الكتب الإلكترونية</p>
        </div>
    </div>

    <!-- الكتب -->
    <div class="container mx-auto py-16 px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">الكتب المتاحة</h2>

        @if ($book->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach ($book as $bookItem)
                    <div class="card bg-white rounded-xl shadow-lg overflow-hidden">
                        <img src="/uploads/covers/{{ $bookItem->cover_image }}" 
                             alt="{{ $bookItem->book_title }}" 
                             class="w-full h-72 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">
                                {{ $bookItem->book_title }}
                            </h3>
                            <p class="text-gray-600 mb-3">
                                {{ $bookItem->author_name }}
                            </p>
                            <p class="text-teal-700 font-bold text-lg mb-4">
                                {{ $bookItem->price }} جنيه
                            </p>
                            <a href="#" 
                               class="block w-full text-center bg-teal-600 text-white py-3 rounded-lg hover:bg-teal-700 transition">
                                عرض التفاصيل
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <p class="text-2xl text-gray-600">لا توجد كتب متاحة حالياً...</p>
                <p class="mt-4 text-gray-500">جرب رفع كتاب جديد أو تحقق من حالة المراجعة</p>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8 text-center">
        <p>© {{ date('Y') }} كتابيه - جميع الحقوق محفوظة</p>
    </footer>

</body>
</html>