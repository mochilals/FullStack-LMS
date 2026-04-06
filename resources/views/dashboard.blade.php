<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-800 leading-tight uppercase tracking-tighter">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- 1. BAGIAN KHUSUS GURU --}}
            @if(Auth::user()->role == 'teacher')
                <div class="mb-8 bg-amber-50 border-l-4 border-amber-400 p-6 rounded-r-2xl shadow-sm">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                        <div>
                            <p class="text-[10px] text-amber-700 font-black uppercase tracking-[0.2em] mb-1">Mode Pengajar Aktif</p>
                            <h3 class="text-xl font-black text-amber-900 uppercase">Halo, {{ Auth::user()->name }}!</h3>
                            <p class="text-amber-700 text-sm font-medium mt-1">Kelola soal, tambah ujian, dan pantau nilai siswa dalam satu panel.</p>
                        </div>
                        <a href="{{ route('teacher.dashboard') }}" class="w-full md:w-auto inline-flex justify-center items-center px-8 py-3 bg-amber-600 hover:bg-amber-700 text-white text-xs font-black rounded-xl transition-all shadow-lg shadow-amber-200 active:scale-95 uppercase tracking-widest">
                            Buka Panel Guru
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            @endif

            {{-- 2. DAFTAR UJIAN UNTUK SISWA --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100">
                <div class="p-8 text-gray-900">
                    <div class="flex items-center justify-between mb-10">
                        <div>
                            <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">Daftar Mata Pelajaran Ujian</h3>
                            <p class="text-gray-500 text-sm font-medium mt-1">Pilih ujian yang dilaksanakan hari ini (Total: {{ $exams->count() }})</p>
                        </div>
                    </div>

                    @if($exams->isEmpty())
                        <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl p-16 text-center">
                            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-2xl shadow-sm mb-6">
                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                            <p class="text-gray-500 font-black uppercase tracking-widest text-sm">Belum ada mata ujian dibuat</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($exams as $exam)
                                @php $hasQuestions = $exam->questions->count() > 0; @endphp
                                
                                <div class="group relative bg-white border-2 {{ $hasQuestions ? 'border-gray-100 hover:border-indigo-500' : 'border-red-50 bg-red-50/10' }} rounded-3xl p-6 shadow-sm transition-all duration-300">
                                    <div class="flex justify-between items-start mb-6">
                                        {{-- STATUS DYNAMIS --}}
                                        @if($hasQuestions)
                                            <div class="px-3 py-1 bg-green-50 text-green-600 text-[10px] font-black rounded-lg uppercase tracking-widest border border-green-100 flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                                Tersedia
                                            </div>
                                        @else
                                            <div class="px-3 py-1 bg-red-50 text-red-600 text-[10px] font-black rounded-lg uppercase tracking-widest border border-red-100 flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                                Belum Ada
                                            </div>
                                        @endif

                                        <div class="flex items-center text-gray-400">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span class="text-[10px] font-black uppercase">{{ $exam->duration }} Menit</span>
                                        </div>
                                    </div>

                                    <h4 class="text-xl font-black {{ $hasQuestions ? 'text-gray-900 group-hover:text-indigo-600' : 'text-gray-400' }} leading-tight mb-8 uppercase tracking-tighter transition-colors">
                                        {{ $exam->title }}
                                    </h4>

                                    {{-- TOMBOL DYNAMIS --}}
                                    @if($hasQuestions)
                                        <a href="{{ route('exam.show', $exam->id) }}" class="w-full inline-flex justify-center items-center px-6 py-4 bg-gray-900 text-white text-[10px] font-black rounded-2xl hover:bg-indigo-600 transition-all shadow-lg active:scale-95 uppercase tracking-[0.15em]">
                                            Mulai Mengerjakan
                                            <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                            </svg>
                                        </a>
                                    @else
                                        <button disabled class="w-full inline-flex justify-center items-center px-6 py-4 bg-gray-100 text-gray-400 text-[10px] font-black rounded-2xl cursor-not-allowed uppercase tracking-[0.15em]">
                                            Soal Belum Siap
                                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>