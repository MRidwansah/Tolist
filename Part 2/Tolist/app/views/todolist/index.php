<main class="p-8 bg-white min-h-[calc(100vh-70px)] md:ml-[200px] overflow-y-auto">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start h-full">

        <div class="bg-[#F3E8FF] rounded-[2rem] p-6 min-h-[600px] flex flex-col shadow-sm">
            <h2 class="text-xl font-bold text-center text-gray-800 mb-6 mt-2">To Do</h2>
            
            <form action="<?= BASEURL; ?>Todolist/tambah" method="POST" class="flex items-center bg-white rounded-lg mb-6 shadow-sm border border-gray-100 overflow-hidden">
                <input type="hidden" name="status" value="todo">
                <input type="text" name="task" required autocomplete="off" placeholder="Tambah task..." class="flex-grow bg-transparent border-none focus:ring-0 px-4 py-3 text-sm text-gray-500 outline-none w-full">
                <button type="submit" class="text-gray-400 hover:text-purple-600 px-4 text-2xl font-light transition-colors">+</button>
            </form>
            
            <div class="space-y-4 flex-grow">
                <?php foreach($data['todo'] as $t): ?>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-50 flex justify-between items-center group relative cursor-pointer hover:shadow-md transition-all">
                    <p class="text-[14px] font-semibold text-gray-800 pr-16 leading-tight"><?= $t['task']; ?></p>
                    
                    <div class="absolute right-4 flex space-x-3 opacity-0 group-hover:opacity-100 transition-opacity bg-white pl-2">
                        <a href="<?= BASEURL; ?>Todolist/pindah/<?= $t['id']; ?>/in_progress" title="Mulai Kerjakan" class="text-blue-500 hover:text-blue-700">
                            <i data-feather="arrow-right" class="w-[18px] h-[18px]"></i>
                        </a>
                        <a href="<?= BASEURL; ?>Todolist/hapus/<?= $t['id']; ?>" title="Hapus" class="text-red-400 hover:text-red-600">
                            <i data-feather="trash-2" class="w-[18px] h-[18px]"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>


        <div class="bg-[#F3E8FF] rounded-[2rem] p-6 min-h-[600px] flex flex-col shadow-sm">
            <h2 class="text-xl font-bold text-center text-gray-800 mb-6 mt-2">In Progress</h2>
            
            <form action="<?= BASEURL; ?>Todolist/tambah" method="POST" class="flex items-center bg-white rounded-lg mb-6 shadow-sm border border-gray-100 overflow-hidden">
                <input type="hidden" name="status" value="in_progress">
                <input type="text" name="task" required autocomplete="off" placeholder="Tambah task..." class="flex-grow bg-transparent border-none focus:ring-0 px-4 py-3 text-sm text-gray-500 outline-none w-full">
                <button type="submit" class="text-gray-400 hover:text-purple-600 px-4 text-2xl font-light transition-colors">+</button>
            </form>
            
            <div class="space-y-4 flex-grow">
                <?php foreach($data['in_progress'] as $t): ?>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-50 flex justify-between items-center group relative cursor-pointer hover:shadow-md transition-all">
                    <p class="text-[14px] font-semibold text-gray-800 pr-16 leading-tight"><?= $t['task']; ?></p>
                    
                    <div class="absolute right-4 flex space-x-3 opacity-0 group-hover:opacity-100 transition-opacity bg-white pl-2">
                        <a href="<?= BASEURL; ?>Todolist/pindah/<?= $t['id']; ?>/todo" title="Kembalikan ke To Do" class="text-gray-400 hover:text-gray-600">
                            <i data-feather="arrow-left" class="w-[18px] h-[18px]"></i>
                        </a>
                        <a href="<?= BASEURL; ?>Todolist/pindah/<?= $t['id']; ?>/done" title="Selesai!" class="text-green-500 hover:text-green-700">
                            <i data-feather="check" class="w-[18px] h-[18px]"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>


        <div class="bg-[#F3E8FF] rounded-[2rem] p-6 min-h-[600px] flex flex-col shadow-sm">
            <h2 class="text-xl font-bold text-center text-gray-800 mb-6 mt-2">Done</h2>
            
            <form action="<?= BASEURL; ?>Todolist/tambah" method="POST" class="flex items-center bg-white rounded-lg mb-6 shadow-sm border border-gray-100 overflow-hidden">
                <input type="hidden" name="status" value="done">
                <input type="text" name="task" required autocomplete="off" placeholder="Tambah task..." class="flex-grow bg-transparent border-none focus:ring-0 px-4 py-3 text-sm text-gray-500 outline-none w-full">
                <button type="submit" class="text-gray-400 hover:text-purple-600 px-4 text-2xl font-light transition-colors">+</button>
            </form>
            
            <div class="space-y-4 flex-grow">
                <?php foreach($data['done'] as $t): ?>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-50 flex justify-between items-center group relative cursor-pointer hover:shadow-md transition-all opacity-70">
                    <p class="text-[14px] font-semibold text-gray-800 pr-16 leading-tight line-through"><?= $t['task']; ?></p>
                    
                    <div class="absolute right-4 flex space-x-3 opacity-0 group-hover:opacity-100 transition-opacity bg-white pl-2">
                        <a href="<?= BASEURL; ?>Todolist/pindah/<?= $t['id']; ?>/in_progress" title="Kembalikan ke In Progress" class="text-gray-400 hover:text-gray-600">
                            <i data-feather="arrow-left" class="w-[18px] h-[18px]"></i>
                        </a>
                        <a href="<?= BASEURL; ?>Todolist/hapus/<?= $t['id']; ?>" title="Hapus Permanen" class="text-red-400 hover:text-red-600">
                            <i data-feather="trash-2" class="w-[18px] h-[18px]"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</main>

<script>
    // Memastikan feather icon ter-render
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>