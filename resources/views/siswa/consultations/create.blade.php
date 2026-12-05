@extends('layouts.app')

@section('title', 'Buat Konsultasi')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('siswa.dashboard'))
@section('nav-label', 'Navigasi siswa')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-siswa', ['active' => 'create'])
@endsection

@section('user-role-label', 'Siswa')

@section('content')
    <header class="topbar">
        <div>
            <h1>Buat Konsultasi</h1>
            <p class="topbar-subtitle">Sampaikan materi atau pertanyaan yang ingin Anda diskusikan dengan guru.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    <section class="users-section student-form-panel">
        <div class="section-heading">
            <div>
                <h2>Form Pengajuan</h2>
                <p>Pilih guru, tentukan jenis konsultasi, lalu jelaskan kebutuhan Anda.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="student-form-error" role="alert">Periksa kembali isian yang ditandai.</div>
        @endif

        <form method="POST" action="{{ route('siswa.consultations.store') }}">
            @csrf

            <div class="student-form-grid">
                <div class="student-form-field">
                    <label for="teacher_id">Guru (opsional)</label>
                    <select id="teacher_id" name="teacher_id">
                        <option value="">Belum memilih guru</option>
                        @foreach ($teachers as $teacher)
                            <option
                                value="{{ $teacher->id }}"
                                data-subject="{{ $teacher->subject ?? '' }}"
                                @selected((string) old('teacher_id') === (string) $teacher->id)
                            >
                                {{ $teacher->name }}{{ $teacher->subject ? ' - '.$teacher->subject : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field">
                    <label for="subject">Mata Pelajaran</label>
                    <select id="subject" name="subject" required>
                        <option value="">Pilih mata pelajaran</option>
                        @foreach ($subjects as $subjectOption)
                            <option value="{{ $subjectOption }}" @selected(old('subject') === $subjectOption)>{{ $subjectOption }}</option>
                        @endforeach
                    </select>
                    <span id="subject-hint" class="form-hint">Pilih mata pelajaran untuk memfilter guru, atau pilih guru terlebih dahulu.</span>
                    @error('subject')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field student-form-field-full">
                    <label for="tipe">Jenis Konsultasi</label>
                    <select id="tipe" name="tipe" required>
                        <option value="">Pilih jenis konsultasi</option>
                        <option value="materi" @selected(old('tipe') === 'materi')>Materi</option>
                        <option value="ketemu" @selected(old('tipe') === 'ketemu')>Ketemu</option>
                    </select>
                    @error('tipe')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div id="ketemu-fields" class="student-form-field-full" style="display: none;">
                    <div class="student-form-grid">
                        <div class="student-form-field">
                            <label for="tanggal">Tanggal Ketemu</label>
                            <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" min="{{ date('Y-m-d') }}">
                            <span id="hari-ketemu" class="form-hint"></span>
                            @error('tanggal')
                                <span class="student-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="student-form-field">
                            <label for="waktu">Jam Ketemu</label>
                            <input type="time" id="waktu" name="waktu" value="{{ old('waktu') }}">
                            @error('waktu')
                                <span class="student-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="student-form-field student-form-field-full">
                            <label for="tempat">Tempat Ketemu</label>
                            <input type="text" id="tempat" name="tempat" value="{{ old('tempat') }}" maxlength="150" placeholder="Contoh: Ruang BK / Perpustakaan">
                            @error('tempat')
                                <span class="student-field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="student-form-field student-form-field-full">
                    <label for="topic">Topik</label>
                    <input id="topic" name="topic" value="{{ old('topic') }}" maxlength="150" required>
                    @error('topic')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field student-form-field-full">
                    <label for="description">Pertanyaan / Detail</label>
                    <textarea id="description" name="description" maxlength="5000" required>{{ old('description') }}</textarea>
                    @error('description')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="student-form-actions">
                <a href="{{ route('siswa.dashboard') }}">Batal</a>
                <button type="submit">Kirim Konsultasi</button>
            </div>
        </form>
    </section>

    <section class="users-section">
        <div class="section-heading">
            <div>
                <h2>Jadwal Aktif Guru</h2>
                <p>Lihat jadwal guru sebelum memilih waktu konsultasi.</p>
            </div>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Jadwal Aktif</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td><strong>{{ $teacher->name }}</strong></td>
                            <td>{{ $teacher->subject ?? '-' }}</td>
                            <td>
                                @if ($teacher->schedules->isEmpty())
                                    <span class="form-hint">Belum ada jadwal</span>
                                @else
                                    @foreach ($teacher->schedules as $schedule)
                                        <div>
                                            {{ $schedule->day }},
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                        </div>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="student-empty-state">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        (function () {
            var tipe = document.getElementById('tipe');
            var ketemuFields = document.getElementById('ketemu-fields');
            var tanggal = document.getElementById('tanggal');
            var waktu = document.getElementById('waktu');
            var tempat = document.getElementById('tempat');
            var hariKetemu = document.getElementById('hari-ketemu');
            var hariNama = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            var teacherSelect = document.getElementById('teacher_id');
            var subjectInput = document.getElementById('subject');
            var subjectHint = document.getElementById('subject-hint');

            function updateHari() {
                if (!tanggal.value) {
                    hariKetemu.textContent = '';
                    return;
                }
                var d = new Date(tanggal.value + 'T00:00:00');
                hariKetemu.textContent = 'Hari: ' + hariNama[d.getDay()];
            }

            function toggleKetemu() {
                var isKetemu = tipe.value === 'ketemu';
                ketemuFields.style.display = isKetemu ? 'block' : 'none';
                tanggal.required = isKetemu;
                waktu.required = isKetemu;
                tempat.required = isKetemu;
                if (!isKetemu) {
                    hariKetemu.textContent = '';
                } else {
                    updateHari();
                }
            }

            function ensureSubjectOption(value) {
                if (!value) return;
                for (var i = 0; i < subjectInput.options.length; i++) {
                    if (subjectInput.options[i].value === value) return;
                }
                var opt = document.createElement('option');
                opt.value = value;
                opt.textContent = value;
                subjectInput.appendChild(opt);
            }

            function filterTeachersBySubject() {
                var selectedSubject = subjectInput.value;
                var currentTeacher = teacherSelect.value;
                var currentTeacherVisible = false;

                for (var i = 0; i < teacherSelect.options.length; i++) {
                    var opt = teacherSelect.options[i];
                    if (!opt.value) { opt.hidden = false; continue; }
                    var teacherSubject = opt.getAttribute('data-subject') || '';
                    var visible = !selectedSubject || teacherSubject === selectedSubject;
                    opt.hidden = !visible;
                    if (visible && opt.value === currentTeacher) currentTeacherVisible = true;
                }

                if (currentTeacher && !currentTeacherVisible) {
                    teacherSelect.value = '';
                }

                if (selectedSubject) {
                    subjectHint.textContent = 'Guru difilter berdasarkan mata pelajaran yang dipilih.';
                } else {
                    subjectHint.textContent = 'Pilih mata pelajaran untuk memfilter guru, atau pilih guru terlebih dahulu.';
                }
            }

            function syncTeacherSubject() {
                var selectedOption = teacherSelect.options[teacherSelect.selectedIndex];
                var teacherSubject = selectedOption ? (selectedOption.getAttribute('data-subject') || '') : '';

                if (teacherSelect.value && teacherSubject) {
                    ensureSubjectOption(teacherSubject);
                    subjectInput.value = teacherSubject;
                    filterTeachersBySubject();
                    subjectHint.textContent = 'Mata pelajaran mengikuti guru yang dipilih.';
                    return;
                }

                if (teacherSelect.value && !teacherSubject) {
                    subjectHint.textContent = 'Guru ini belum memiliki mata pelajaran. Pilih mata pelajaran secara manual.';
                    return;
                }

                filterTeachersBySubject();
            }

            tipe.addEventListener('change', toggleKetemu);
            tanggal.addEventListener('change', updateHari);
            teacherSelect.addEventListener('change', syncTeacherSubject);
            subjectInput.addEventListener('change', function () {
                filterTeachersBySubject();
            });
            toggleKetemu();
            syncTeacherSubject();
            filterTeachersBySubject();
        })();
    </script>
@endsection
