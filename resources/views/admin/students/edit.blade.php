<x-app-layout>
    @section('title', 'Ubah Data Siswa')

    <div class="max-w-3xl mx-auto space-y-6">

        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm">
            <div class="flex items-center justify-between pb-6 border-b border-brand-border">
                <div>
                    <h2 class="text-xl font-black text-brand-dark">Edit Data Siswa</h2>
                    <p class="text-xs text-brand-muted">Perbarui data profil dan status keaktifan siswa.</p>
                </div>
                <a href="{{ route('admin.students.index') }}" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors">
                    Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('admin.students.update', $student->id) }}" class="pt-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- AKADEMIK -->
                <div class="space-y-4">
                    <h3 class="text-xs font-black uppercase tracking-wider text-brand-primary">1. Informasi Kelas & Status</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="class_id" class="block text-xs font-bold text-gray-700 mb-1">Rombongan Kelas <span class="text-rose-500">*</span></label>
                            <select id="class_id" name="class_id" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ old('class_id', $student->class_id) == $cls->id ? 'selected' : '' }}>
                                        {{ $cls->name }} ({{ $cls->major->name ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="academic_year_id" class="block text-xs font-bold text-gray-700 mb-1">Tahun Ajaran <span class="text-rose-500">*</span></label>
                            <select id="academic_year_id" name="academic_year_id" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                                @foreach($academicYears as $ay)
                                    <option value="{{ $ay->id }}" {{ old('academic_year_id', $student->academic_year_id) == $ay->id ? 'selected' : '' }}>
                                        {{ $ay->name }} (Sem {{ ucfirst($ay->semester) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold text-gray-700 mb-1">Status Keaktifan <span class="text-rose-500">*</span></label>
                            <select id="status" name="status" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                                <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status', $student->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                <option value="alumni" {{ old('status', $student->status) === 'alumni' ? 'selected' : '' }}>Alumni</option>
                                <option value="transferred" {{ old('status', $student->status) === 'transferred' ? 'selected' : '' }}>Pindah Sekolah</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- IDENTITAS -->
                <div class="space-y-4 pt-4 border-t border-brand-border">
                    <h3 class="text-xs font-black uppercase tracking-wider text-brand-primary">2. Data Diri Siswa</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nis" class="block text-xs font-bold text-gray-700 mb-1">NIS <span class="text-rose-500">*</span></label>
                            <input type="text" id="nis" name="nis" value="{{ old('nis', $student->nis) }}" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        </div>

                        <div>
                            <label for="nisn" class="block text-xs font-bold text-gray-700 mb-1">NISN Nasional</label>
                            <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $student->nisn) }}" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="full_name" class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
                            <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $student->full_name) }}" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        </div>

                        <div>
                            <label for="nickname" class="block text-xs font-bold text-gray-700 mb-1">Nama Panggilan</label>
                            <input type="text" id="nickname" name="nickname" value="{{ old('nickname', $student->nickname) }}" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        </div>

                        <div>
                            <label for="gender" class="block text-xs font-bold text-gray-700 mb-1">Jenis Kelamin <span class="text-rose-500">*</span></label>
                            <select id="gender" name="gender" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                                <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                                <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                            </select>
                        </div>

                        <div>
                            <label for="birth_place" class="block text-xs font-bold text-gray-700 mb-1">Tempat Lahir</label>
                            <input type="text" id="birth_place" name="birth_place" value="{{ old('birth_place', $student->birth_place) }}" placeholder="Kota tempat lahir..." class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        </div>

                        <div>
                            <label for="birth_date" class="block text-xs font-bold text-gray-700 mb-1">Tanggal Lahir <span class="text-rose-500">*</span></label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-gray-700 mb-1">Nomor Telepon / WA</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="address" class="block text-xs font-bold text-gray-700 mb-1">Alamat Domisili</label>
                            <textarea id="address" name="address" rows="2" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">{{ old('address', $student->address) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-brand-border flex items-center justify-end gap-3">
                    <a href="{{ route('admin.students.index') }}" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-md shadow-brand-primary/30 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
