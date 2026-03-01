<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>แก้ไขข้อมูลผู้เขียน</title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    ...
<body class="bg-gray-50 text-gray-800">
    <div class="container mx-auto max-w-4xl p-5">
        <header class="bg-blue-600 text-white p-8 rounded-xl shadow-lg mb-6 text-center">
            <?php include 'topbanner.php'; ?>
        </header>

        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-2xl font-bold mb-6 text-gray-700 border-b pb-4">บันทึกข้อมูลผู้เขียน</h2>
            
            <form method="POST" action="" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label class="font-semibold mb-2 text-gray-600 italic">ชื่อ</label>
                    <input type="text" name="first_name" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition">
                </div>
                <div class="flex flex-col">
                    <label class="font-semibold mb-2 text-gray-600 italic">นามสกุล</label>
                    <input type="text" name="last_name" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition">
                </div>
                <div class="flex flex-col">
                    <label class="font-semibold mb-2 text-gray-600 italic">อีเมล</label>
                    <input type="email" name="email" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition">
                </div>
                <div class="flex flex-col">
                    <label class="font-semibold mb-2 text-gray-600 italic">เบอร์โทรศัพท์</label>
                    <input type="text" name="phone" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition">
                </div>
                <div class="flex flex-col md:col-span-2">
                    <label class="font-semibold mb-2 text-gray-600 italic">มหาวิทยาลัย / สังกัด</label>
                    <input type="text" name="university" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition">
                </div>
                
                <div class="md:col-span-2 flex gap-4 mt-4">
                    <button type="submit" name="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 shadow-md transition duration-300 font-bold uppercase tracking-wider">
                        บันทึกข้อมูล
                    </button>
                    <a href="author_list.php" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-lg hover:bg-gray-200 transition font-bold text-center">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>