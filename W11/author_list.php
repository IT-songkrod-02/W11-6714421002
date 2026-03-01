<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>จัดการข้อมูลผู้เขียน</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="container mx-auto max-w-6xl p-5">
        <header class="bg-blue-600 text-white p-8 rounded-xl shadow-lg mb-6 text-center">
            <?php include 'topbanner.php'; ?>
        </header>

        <nav class="bg-white p-4 rounded-lg shadow-sm mb-6 border border-gray-100">
            <?php include 'menu.php'; ?>
        </nav>

        <div class="flex flex-col md:flex-row gap-6">
            <aside class="w-full md:w-1/4 bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit">
                <h3 class="font-bold text-lg mb-4 text-blue-600 border-b pb-2">Login Area</h3>
                <p class="text-sm text-gray-500 italic">ยินดีต้อนรับผู้ดูแลระบบ</p>
            </aside>

            <main class="w-full md:w-3/4 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-extrabold text-gray-700">รายชื่อผู้เขียนบทความ</h2>
                    <a href="author_add.php" class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg transition duration-300 flex items-center shadow-md">
                        <span class="mr-2">+</span> เพิ่มข้อมูล
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-4 border-b font-semibold">ชื่อ-นามสกุล</th>
                                <th class="py-3 px-4 border-b font-semibold">การติดต่อ</th>
                                <th class="py-3 px-4 border-b font-semibold">มหาวิทยาลัย</th>
                                <th class="py-3 px-4 border-b font-semibold text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm">
                            <?php
                            include 'connectdb.php';
                            $sql = "SELECT * FROM author ORDER BY id DESC";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                            ?>
                            <tr class="border-b border-gray-100 hover:bg-blue-50 transition duration-150">
                                <td class="py-4 px-4 font-medium text-gray-900">
                                    <?php echo $row['first_name'] . ' ' . $row['last_name']; ?>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="text-xs text-blue-500"><?php echo $row['email']; ?></div>
                                    <div class="text-xs text-gray-400"><?php echo $row['phone']; ?></div>
                                </td>
                                <td class="py-4 px-4"><?php echo $row['university']; ?></td>
                                <td class="py-4 px-4 text-center flex justify-center gap-2">
                                    <a href="author_edit.php?id=<?php echo $row['id']; ?>" class="bg-amber-100 text-amber-600 px-3 py-1 rounded-md hover:bg-amber-200 transition">แก้ไข</a>
                                    <a href="JavaScript:if(confirm('ยืนยันการลบ?')){window.location='author_delete.php?id=<?php echo $row['id']; ?>';}" class="bg-red-100 text-red-600 px-3 py-1 rounded-md hover:bg-red-200 transition">ลบ</a>
                                </td>
                            </tr>
                            <?php } mysqli_close($conn); ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
        <footer class="mt-10 text-center text-gray-400 text-sm">
             <address>คณะวิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ</address>
        </footer>
    </div>
</body>
</html>