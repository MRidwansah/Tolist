<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman <?= $data['page'] ?></title>
    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link rel="stylesheet" href="<?= BASEURL ?>css/style.css">
</head>
<body class="bg-white">

    <header class="bg-[#dca4fc] h-[70px] flex items-center px-6 fixed top-0 left-0 w-full z-50">
        <div class="w-[200px] font-bold text-2xl text-black">
            ToList
        </div>
        <div class="flex-1 ml-4">
            <input type="text" placeholder="cari catatan" 
                class="px-5 py-2 rounded-full w-full max-w-md focus:outline-none focus:ring-2 focus:ring-purple-600 text-sm">
        </div>
    </header>

    <div class="pt-[70px]">