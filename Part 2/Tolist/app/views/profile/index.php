<main class="p-8 bg-gray-50 min-h-[calc(100vh-70px)] md:ml-[200px] overflow-y-auto">
    <div class="max-w-4xl mx-auto">
        
        <div class="bg-[#ddaffc] rounded-3xl p-10 flex flex-col items-center relative shadow-md">
            
            <div class="w-36 h-36 rounded-full overflow-hidden border-4 border-white shadow-lg bg-white relative group">
                <?php 
                    $foto = $data['user']['profile_picture'] ?? 'default.jpg';
                    $path = (strpos($foto, 'default') !== false) ? BASEURL . 'img/' . $foto : BASEURL . 'img/profile/' . $foto;
                ?>
                <img src="<?= $path ?>" alt="Profile" class="w-full h-full object-cover">
            </div>

            <button onclick="toggleEditModal()" class="mt-3 text-purple-900 hover:text-white transition-colors bg-white/30 p-2 rounded-full backdrop-blur-sm shadow-sm" title="Edit Profil">
                <i data-feather="edit-2" class="w-5 h-5"></i>
            </button>

            <div class="mt-4 bg-[#c594e6] text-white font-bold text-xl px-12 py-2 rounded-full shadow-inner tracking-wide">
                <?= $data['user']['username'] ?? 'User'; ?>
            </div>
        </div>

        <div class="flex gap-4 mt-8">
            <button id="btn-publik" onclick="switchTab('publik')" class="flex-1 bg-[#ddaffc] text-purple-900 py-3 rounded-2xl font-bold text-lg shadow-sm transition-all">
                Publik
            </button>
            <button id="btn-draf" onclick="switchTab('draf')" class="flex-1 bg-gray-200 text-gray-500 hover:bg-gray-300 transition-all py-3 rounded-2xl font-bold text-lg shadow-sm">
                Draf
            </button>
        </div>

        <div class="mt-4 bg-gray-200 rounded-3xl p-8 min-h-[400px] shadow-inner">
            
            <div id="tab-publik" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if(empty($data['notes_publik'])) : ?>
                    <p class="text-gray-500 italic col-span-full text-center">Belum ada catatan publik.</p>
                <?php else : ?>
                    <?php foreach( $data['notes_publik'] as $note ): ?>
                        <div class="w-full bg-white p-4 rounded-xl border border-gray-100 shadow-md hover:shadow-lg transition-shadow flex flex-col h-[280px]">
                            <a href="<?= HOME_URL . 'detailNote/' . $note['id'] ?>" class="flex-grow cursor-pointer block">
                                <div class="w-full h-[140px] rounded-lg overflow-hidden mb-3 bg-gray-100">
                                    <img src="<?= BASEURL . $note['file_path']; ?>" alt="Cover" class="w-full h-full object-cover">
                                </div>
                                <h3 class="font-bold text-md text-gray-800 leading-tight mb-2 line-clamp-2"><?= $note['title']; ?></h3>
                            </a>
                            <div class="mt-auto pt-2 flex justify-between items-center">
                                <span class="inline-block bg-[#ddaffc] text-purple-900 text-[10px] font-bold px-3 py-1 rounded-md uppercase tracking-wider">
                                    <?= $note['tags']; ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div id="tab-draf" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 hidden">
                <?php if(empty($data['notes_draf'])) : ?>
                    <p class="text-gray-500 italic col-span-full text-center">Belum ada catatan draf tersimpan.</p>
                <?php else : ?>
                    <?php foreach( $data['notes_draf'] as $note ): ?>
                        <div class="w-full bg-white p-4 rounded-xl border border-gray-100 shadow-md hover:shadow-lg transition-shadow flex flex-col h-[280px] opacity-80">
                            <a href="<?= HOME_URL . 'detailNote/' . $note['id'] ?>" class="flex-grow cursor-pointer block">
                                <div class="w-full h-[140px] rounded-lg overflow-hidden mb-3 bg-gray-100">
                                    <img src="<?= BASEURL . $note['file_path']; ?>" alt="Cover" class="w-full h-full object-cover grayscale">
                                </div>
                                <h3 class="font-bold text-md text-gray-800 leading-tight mb-2 line-clamp-2"><?= $note['title']; ?> (Draf)</h3>
                            </a>
                            <div class="mt-auto pt-2 flex justify-between items-center">
                                <span class="inline-block bg-gray-300 text-gray-700 text-[10px] font-bold px-3 py-1 rounded-md uppercase tracking-wider">
                                    <?= $note['tags']; ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>
</main>

<div id="editModal" class="fixed inset-0 z-[9999] bg-black/50 hidden flex items-center justify-center backdrop-blur-sm transition-opacity">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md relative">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Edit Profil</h2>
        <button onclick="toggleEditModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 transition-colors">
            <i data-feather="x"></i>
        </button>

        <form action="<?= BASEURL ?>Profile/edit" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="old_image" value="<?= $data['user']['profile_picture'] ?? 'default.jpg'; ?>">

            <div class="flex flex-col items-center mb-6">
                <label class="block cursor-pointer">
                    <span class="sr-only">Pilih foto profil</span>
                    <input type="file" name="profile_picture" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#ddaffc] file:text-purple-900 hover:file:bg-[#c594e6] hover:file:text-white transition-colors" />
                </label>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" name="username" value="<?= $data['user']['username'] ?? ''; ?>" 
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#ddaffc] focus:ring-0 outline-none transition-colors">
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <button type="button" onclick="toggleEditModal()" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" class="px-6 py-2 bg-[#191944] text-white rounded-xl font-bold hover:bg-purple-700 shadow-md transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchTab(tabName) {
        const tabPublik = document.getElementById('tab-publik');
        const tabDraf = document.getElementById('tab-draf');
        const btnPublik = document.getElementById('btn-publik');
        const btnDraf = document.getElementById('btn-draf');

        if (tabName === 'publik') {
            tabPublik.classList.remove('hidden');
            tabDraf.classList.add('hidden');
            
            // Style tombol publik aktif
            btnPublik.className = "flex-1 bg-[#ddaffc] text-purple-900 py-3 rounded-2xl font-bold text-lg shadow-sm transition-all";
            // Style tombol draf non-aktif
            btnDraf.className = "flex-1 bg-gray-200 text-gray-500 hover:bg-gray-300 transition-all py-3 rounded-2xl font-bold text-lg shadow-sm";
        } else {
            tabDraf.classList.remove('hidden');
            tabPublik.classList.add('hidden');
            
            // Style tombol draf aktif
            btnDraf.className = "flex-1 bg-[#ddaffc] text-purple-900 py-3 rounded-2xl font-bold text-lg shadow-sm transition-all";
            // Style tombol publik non-aktif
            btnPublik.className = "flex-1 bg-gray-200 text-gray-500 hover:bg-gray-300 transition-all py-3 rounded-2xl font-bold text-lg shadow-sm";
        }
    }

    function toggleEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.toggle('hidden');
        // Re-render icon feather di dalam modal saat dibuka
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }
</script>