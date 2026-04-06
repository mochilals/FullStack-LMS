<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-800 uppercase tracking-tighter">
            Input Soal Massal
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('teacher.storeBulk') }}" method="POST">
                @csrf

                {{-- Pilih Mata Ujian - Diberi z-50 agar tidak tertutup --}}
                <div class="mb-8 bg-white p-6 rounded-3xl shadow-sm border border-gray-100 relative z-50">
                    <label class="block text-[10px] font-black text-indigo-500 uppercase tracking-widest mb-3">Pilih Mata Ujian</label>
                    <select name="exam_id" class="w-full border-gray-200 rounded-2xl py-4 px-5 font-bold text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 transition-all cursor-pointer" required>
                        <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}">{{ strtoupper($exam->title) }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Container Soal --}}
                <div id="soal-container" class="space-y-8">
                    {{-- Soal 1 --}}
                    <div class="soal-item bg-white p-8 rounded-3xl shadow-sm border border-gray-100 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-2 h-full bg-indigo-600"></div>
                        <div class="flex items-center gap-4 mb-6">
                            <span class="nomor-soal flex items-center justify-center w-10 h-10 bg-indigo-600 text-white rounded-xl font-black shadow-lg shadow-indigo-100">1</span>
                            <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest">Pertanyaan Baru</h3>
                        </div>
                        
                        <textarea name="questions[0][text]" rows="3" class="w-full border-gray-100 rounded-2xl p-5 mb-6 focus:ring-indigo-500 focus:border-indigo-500 font-medium placeholder-gray-300 bg-gray-50/50" placeholder="Ketik pertanyaan di sini..." required></textarea>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach(['A', 'B', 'C', 'D'] as $i => $label)
                            <label class="relative flex items-center gap-4 p-4 border-2 border-gray-50 rounded-2xl hover:border-indigo-100 hover:bg-indigo-50/30 transition-all cursor-pointer group">
                                <input type="radio" name="questions[0][correct]" value="{{ $i }}" class="w-5 h-5 text-indigo-600 border-gray-300 focus:ring-indigo-500" required>
                                <div class="flex-1">
                                    <span class="text-[10px] font-black text-gray-400 group-hover:text-indigo-400 transition-colors uppercase">Opsi {{ $label }}</span>
                                    <input type="text" name="questions[0][options][{{ $i }}]" class="w-full border-none p-0 bg-transparent focus:ring-0 font-bold text-gray-700 placeholder-gray-300" placeholder="Ketik jawaban..." required>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Aksi --}}
                <div class="mt-10 flex flex-col md:flex-row gap-4">
                    <button type="button" id="btn-tambah-soal" class="flex-1 py-5 bg-white border-2 border-dashed border-indigo-200 text-indigo-600 text-[11px] font-black rounded-3xl hover:bg-indigo-50 hover:border-indigo-400 transition-all uppercase tracking-[0.2em]">
                        + Tambah Baris Pertanyaan
                    </button>
                    <button type="submit" class="flex-1 py-5 bg-gray-900 text-white text-[11px] font-black rounded-3xl hover:bg-indigo-600 transition-all shadow-xl shadow-gray-200 active:scale-95 uppercase tracking-[0.2em]">
                        Simpan Semua Soal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let soalCount = 1;
        document.getElementById('btn-tambah-soal').addEventListener('click', function() {
            const container = document.getElementById('soal-container');
            const items = document.querySelectorAll('.soal-item');
            const newSoal = items[0].cloneNode(true);
            
            // Update nama input agar indexnya unik
            const html = newSoal.innerHTML.replace(/questions\[0\]/g, `questions[${soalCount}]`);
            newSoal.innerHTML = html;
            
            // Reset isi input
            newSoal.querySelectorAll('textarea, input[type="text"]').forEach(input => input.value = '');
            newSoal.querySelectorAll('input[type="radio"]').forEach(radio => radio.checked = false);
            
            // Update nomor soal
            newSoal.querySelector('.nomor-soal').innerText = soalCount + 1;
            
            container.appendChild(newSoal);
            soalCount++;
            
            // Scroll otomatis ke soal baru
            newSoal.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    </script>
</x-app-layout>