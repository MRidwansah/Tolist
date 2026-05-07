<main class=" flex-1 mt-[70px] md:ml-[200px] p-6 md:p-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 justify-items-center">
        <?php foreach( $data['notes'] as $note ): ?>
            
            <div class=" w-full max-w-[400px] h-[300px] p-4 rounded-xl border border-gray-200 shadow-xl lg:w-[240px] hover:shadow-2xl/40 transition-shadow flex flex-col bg-white">
                
                <a href="<?= HOME_URL . 'detailNote/' . $note['id'] ?>" class="flex-grow cursor-pointer block">
                    <div class="w-full h-[150px] rounded-lg overflow-hidden mb-4">
                        <img src="<?= BASEURL . $note['file_path']; ?>" alt="catatan" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 leading-tight mb-2 line-clamp-2"><?= $note['title']; ?></h3>
                </a>

                <div class="flex justify-between items-center mt-auto pt-2">
                    <span class="text-xs font-medium px-2 py-1 bg-gray-100 rounded text-gray-600 uppercase tracking-wider">
                        <?= $note['tags']; ?>
                    </span>
                    
                    <a href="<?= BASEURL ?>Bookmarked/tambah/<?= $note['id']; ?>" class="text-gray-800 hover:text-purple-600 transition">
                        <i data-feather="bookmark" class="w-5 h-5 transition-colors"></i>
                    </a>
                </div>  

            </div>

        <?php endforeach; ?>
    </div>          
</main>