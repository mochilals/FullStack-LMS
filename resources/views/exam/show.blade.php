<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-xl text-gray-800 leading-tight uppercase tracking-tighter">
                Mengerjakan: {{ $exam->title }}
            </h2>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Sisa Waktu</p>
                    {{-- Timer statis (bisa dihubungkan ke JS nanti) --}}
                    <p id="timer" class="text-lg font-black text-red-600 tabular-nums">01:29:45</p>
                </div>
                <div class="h-10 w-px bg-gray-200"></div>
                <div class="bg-gray-900 text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest">
                    Total: {{ $exam->questions->count() }} Soal
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Form POST ke ExamController@submit --}}
            <form action="{{ route('exam.submit', $exam->id) }}" method="POST" id="exam-form">
                @csrf
                <div class="flex flex-col lg:flex-row gap-8">
                    
                    {{-- KOLOM SOAL --}}
                    <div class="flex-1">
                        @foreach($exam->questions as $index => $question)
                        {{-- Tambahkan scroll-mt agar saat diklik navigasi, judul soal tidak tertutup header --}}
                        <div id="soal-{{ $index + 1 }}" class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 p-8 md:p-12 mb-6 scroll-mt-28">
                            <div class="mb-10">
                                <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-600 text-[10px] font-black rounded-lg uppercase tracking-widest mb-4">
                                    Pertanyaan Ke-{{ $index + 1 }}
                                </span>
                                <h3 class="text-xl font-bold text-gray-800 leading-relaxed">
                                    {{ $question->question_text }}
                                </h3>
                            </div>

                            <div class="space-y-4">
                                @foreach($question->options as $option)
                                <label class="group flex items-center p-4 border-2 border-gray-100 rounded-2xl cursor-pointer hover:border-indigo-500 hover:bg-indigo-50/30 transition-all">
                                    {{-- Hilangkan 'required' untuk mencegah browser stuck --}}
                                    <input type="radio" 
                                           name="answers[{{ $question->id }}]" 
                                           value="{{ $option->id }}" 
                                           class="hidden peer">
                                    
                                    {{-- Indikator Huruf A, B, C, D --}}
                                    <div class="w-10 h-10 flex items-center justify-center rounded-xl border-2 border-gray-200 bg-gray-50 text-gray-400 font-black group-hover:border-indigo-500 group-hover:text-indigo-600 peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:border-indigo-600 transition-all uppercase">
                                        {{ chr(64 + $loop->iteration) }}
                                    </div>

                                    <span class="ms-4 text-gray-600 font-medium group-hover:text-gray-900">
                                        {{ $option->option_text }}
                                    </span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- SIDEBAR NAVIGASI --}}
                    <div class="w-full lg:w-80">
                        <div class="bg-white shadow-sm sm:rounded-3xl border border-gray-100 p-6 sticky top-28">
                            <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                                <div class="w-1.5 h-4 bg-indigo-600 rounded-full"></div>
                                Navigasi Nomor
                            </h3>
                            
                            <div class="grid grid-cols-5 gap-2 mb-8">
                                @foreach($exam->questions as $index => $q)
                                    <a href="#soal-{{ $index + 1 }}" 
                                       class="aspect-square flex items-center justify-center rounded-xl text-[10px] font-black border-2 transition-all bg-white border-gray-100 text-gray-400 hover:border-indigo-500 hover:text-indigo-600">
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </a>
                                @endforeach
                            </div>

                            <div class="space-y-4 pt-6 border-t border-gray-100">
                                <button type="submit" 
                                        onclick="return confirm('Apakah Anda yakin ingin mengakhiri ujian? Jawaban yang kosong akan dianggap salah.')" 
                                        class="w-full py-4 bg-red-600 text-white font-black rounded-2xl text-[10px] uppercase tracking-widest hover:bg-red-700 transition-all shadow-lg shadow-red-100 active:scale-95">
                                    Kumpulkan Jawaban
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Script CSS untuk scroll yang halus --}}
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</x-app-layout>