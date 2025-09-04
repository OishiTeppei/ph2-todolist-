<?php
require_once __DIR__ . '/dbconnect.php';

// ToDo一覧を取得
$sql = 'SELECT * FROM todos ORDER BY id DESC';
$stmt = $dbh->query($sql);
$todos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDoアプリ</title>
    <script src="/node_modules/sweetalert2/dist/sweetalert2.min.js"></script>
    <link rel="stylesheet" href="/node_modules/sweetalert2/dist/sweetalert2.min.css">
</head>

<body>
    <div class="p-10">
        <div class="w-full flex justify-center items-center flex-col">
            <input type="text" id="todo-input" placeholder="新しいToDoを入力してください"
                class="border border-gray-300 mb-5 p-2 max-w-xl w-full rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
            <button id="add-button"
                class="mb-5 py-2 px-4 bg-blue-500 hover:bg-blue-700 text-white font-bold text-center rounded w-40">
                追加
            </button>

            <ul id="todo-list" class="space-y-4 mt-4 w-full max-w-xl">
                <?php foreach ($todos as $todo): ?>
                    <li class="flex justify-between items-center border p-2 rounded shadow-sm">
                        <span><?= htmlspecialchars($todo['title']) ?></span>
                        <div class="space-x-2">
                            <button class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded">Complete</button>
                            <button class="bg-yellow-500 hover:bg-yellow-700 text-white px-3 py-1 rounded">Edit</button>
                            <button class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</body>

<script src="https://cdn.tailwindcss.com"></script>
<script src="./script.js"></script>

</html>
