@extends('layouts.app')

@section('title', $class->name)

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.classes.index') }}"
               class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
                <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Detail Kelas</p>
                <h1 class="text-2xl font-black text-brand-dark">{{ $class->name }}</h1>
            </div>
        </div>
        <a href="{{ route('admin.classes.edit', $class) }}"
           class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-5 py-2.5 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
            Edit
        </a>
    </div>

    {{-- Stats Row --}}
    @php
        $students = $class->students;
        $todayAttendances = $students->map(fn($s) => $s->attendances->first());
        $hadir  = $todayAttendances->filter(fn($a) => $a?->status === 'hadir')->count();
        $terlambat = $todayAttendances->filter(fn($a) => $a?->status === 'terlambat')->count();
        $izin   = $todayAttendances->filter(fn($a) => $a?->status === 'izin')->count();
        $sakit  = $todayAttendances->filter(fn($a) => $a?->status === 'sakit')->count();
        $alpha  = $students->count() - $hadir - $terlambat - $izin - $sakit;
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        @foreach([
            ['label'=>'Total Siswa','value'=>$students->count(),'color'=>'bg-brand-purple/10 text-brand-purple'],
            ['label'=>'Hadir','value'=>$hadir,'color'=>'bg-emerald-50 text-emerald-600'],
            ['label'=>'Terlambat','value'=>$terlambat,'color'=>'bg-amber-50 text-amber-600'],
            ['label'=>'Izin/Sakit','value'=>$izin+$sakit,'color'=>'bg-sky-50 text-sky-600'],
            ['label'=>'Alpha','value'=>$alpha,'color'=>'bg-red-50 text-red-600'],
        ] as $stat)
            <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-5 text-center">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full {{ $stat['color'] }} text-lg font-black mb-2">
                    {{ $stat['value'] }}
                </span>
                <p class="text-[10px] font-black uppercase tracking-wider text-brand-muted">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Info Card --}}
        <div class="space-y-4">
            <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-4">Informasi Kelas</p>
                <div class="space-y-3">
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Kode</p>
                        <p class="text-xs font-mono font-bold text-brand-dark mt-0.5">{{ $class->code }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Tingkat</p>
                        <p class="text-xs font-bold text-brand-dark mt-0.5">Kelas {{ $class->grade }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Jurusan</p>
                        <p class="text-xs font-bold text-brand-dark mt-0.5">{{ $class->major->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Wali Kelas</p>
                        @if($class->homeroomTeacher)
                            <a href="{{ route('admin.teachers.show', $class->homeroomTeacher) }}"
                               class="text-xs font-bold text-brand-purple hover:underline mt-0.5 block">
                                {{ $class->homeroomTeacher->name }}
                            </a>
                        @else
                            <p class="text-xs text-brand-muted mt-0.5">Belum ditugaskan</p>
                        @endif
                    </div>
                    @if($class->description)
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Keterangan</p>
                        <p class="text-xs text-brand-dark mt-0.5 leading-relaxed">{{ $class->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Student List --}}
        <div class="lg:col-span-2">
            <div class="rounded-3xl bg-white border border-brand-border shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-brand-border flex items-center justify-between">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Daftar Siswa</p>
                    <span class="text-xs font-bold text-brand-muted">Absensi Hari Ini · {{ now()->format('d M Y') }}</span>
                </div>

                @if($students->count() > 0)
                    <table class="w-full">
                        <thead class="bg-brand-bg">
                            <tr>
                                <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Nama Siswa</th>
                                <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">NIS</th>
                                <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-wider text-brand-muted">Status Hari Ini</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach($students as $student)
                                @php $att = $student->attendances->first(); @endphp
                                <tr class="hover:bg-brand-bg/50 transition-colors">
                                    <td class="px-6 py-3">
                                        <a href="{{ route('admin.students.show', $student) }}"
                                           class="text-xs font-black text-brand-dark hover:text-brand-primary transition-colors">
                                            {{ $student->full_name }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="text-xs font-mono text-brand-muted">{{ $student->nis }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if($att)
                                            @php
                                                $badge = match($att->status) {
                                                    'hadir'     => 'bg-emerald-100 text-emerald-700',
                                                    'terlambat' => 'bg-amber-100 text-amber-700',
                                                    'izin'      => 'bg-sky-100 text-sky-700',
                                                    'sakit'     => 'bg-purple-100 text-purple-700',
                                                    default     => 'bg-red-100 text-red-700',
                                                };
                                            @endphp
                                            <span class="rounded-full {{ $badge }} text-[10px] font-black uppercase tracking-wider px-2.5 py-1">
                                                {{ ucfirst($att->status) }}
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 text-gray-500 text-[10px] font-black uppercase tracking-wider px-2.5 py-1">
                                                Belum Absen
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-12">
                        <p class="text-xs font-bold text-brand-muted">Belum ada siswa di kelas ini</p>
                        <a href="{{ route('admin.students.create') }}"
                           class="mt-3 inline-block text-xs font-black text-brand-primary hover:underline">
                            Tambah Siswa →
                        </a>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
