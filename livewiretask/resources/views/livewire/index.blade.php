<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl p-6 md:p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Task Baru</h1>
            <p class="text-gray-600">Isi detail task yang ingin Anda tambahkan</p>
        </div>

        <form>
            <div class="mb-6">
                <label for="title" class="block text-gray-700 font-medium mb-2">Judul Task</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-heading text-gray-400"></i>
                    </div>
                    <input type="text" id="title"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                        placeholder="Masukkan judul task">
                </div>
            </div>

            <div class="mb-8">
                <label for="description" class="block text-gray-700 font-medium mb-2">Deskripsi</label>
                <div class="relative">
                    <div class="absolute top-3 left-3 pointer-events-none">
                        <i class="fas fa-align-left text-gray-400"></i>
                    </div>
                    <textarea id="description" rows="4"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                        placeholder="Tulis deskripsi task secara detail"></textarea>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 shadow-md hover:shadow-lg flex items-center justify-center">
                <i class="fas fa-plus-circle mr-2"></i>
                Tambah Task
            </button>
        </form>

        <div class="mt-6 text-center text-gray-500 text-sm">
            <p>Task akan tersimpan di daftar task Anda</p>
        </div>
    </div>
</div>
