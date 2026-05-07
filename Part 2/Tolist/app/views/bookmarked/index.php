<main class="p-8 bg-gray-50 min-h-[calc(100vh-70px)] ml-[200px] overflow-y-auto">
            
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Catatan Tersimpan (Bookmarked)</h2>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        
        <?php if(empty($data['catatan_bookmarked'])) : ?>
            <p class="text-gray-500 italic col-span-full mt-4">Belum ada catatan yang disimpan di sini.</p>
        <?php else : ?>
            
            <?php foreach( $data['catatan_bookmarked'] as $note ): ?>
                <div class="w-full max-w-[400px] h-[300px] p-4 rounded-xl border border-gray-200 shadow-xl hover:shadow-2xl/40 transition-shadow flex flex-col bg-white">
                    
                    <a href="<?= HOME_URL . 'detailNote/' . $note['id'] ?>" class="flex-grow cursor-pointer block">
                        <div class="w-full h-[150px] rounded-lg overflow-hidden mb-4 border">
                            <img src="<?= BASEURL . $note['file_path']; ?>" alt="Cover" class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-bold text-lg text-gray-800 leading-tight mb-2 line-clamp-2"><?= $note['title']; ?></h3>
                    </a>

                    <div class="flex justify-between items-center mt-auto pt-2">
                        <span class="inline-block bg-gray-100 text-gray-600 text-[10px] font-bold px-3 py-1 rounded-md uppercase tracking-wider">
                            <?= $note['tags']; ?>
                        </span>
                        
                        <a href="<?= BASEURL ?>Bookmarked/hapus/<?= $note['id']; ?>" class="text-purple-600 hover:text-red-500 transition-colors" title="Hapus dari Bookmark">
                            <i data-feather="bookmark" class="w-5 h-5" fill="currentColor"></i>
                        </a>
                        
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</main>