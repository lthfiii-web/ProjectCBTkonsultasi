@extends('layouts.app')

@section('title', 'Detail & Respon Konsultasi')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('guru.dashboard'))
@section('nav-label', 'Navigasi guru')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-guru', ['active' => 'consultations'])
@endsection

@section('user-role-label', 'Guru' . (auth()->user()->subject ? ' · ' . auth()->user()->subject : ''))

@section('content')
    <header class="topbar">
        <div>
            <h1>Detail konsultasi</h1>
            <p class="topbar-subtitle">Tinjau pertanyaan siswa dan beri tanggapan.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    @if (session('status'))
        <div class="student-status-message" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="student-form-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="detail-back">
        <a href="{{ route('guru.consultations.index') }}" class="btn-action">
            &larr; Kembali ke Data Konsultasi
        </a>
    </div>

    {{-- Tahapan status konsultasi --}}
    <div class="status-track-card">
        <p class="status-track-label">Tahapan proses konsultasi</p>
        <div class="status-track">
            @php
                $isMenunggu = $consultation->status === 'menunggu';
                $isDiproses = $consultation->status === 'diproses';
                $isSelesai = $consultation->status === 'selesai';
            @endphp
            <div class="track-step {{ $isMenunggu ? 'current' : 'done' }}">
                <div class="track-dot">
                    @if ($isMenunggu)
                        1
                    @else
                        <x-icon name="check" />
                    @endif
                </div>
                <div class="track-lbl">Menunggu</div>
            </div>

            <div class="track-step {{ $isDiproses ? 'current' : ($isSelesai ? 'done' : '') }}">
                <div class="track-line"></div>
                <div class="track-dot">
                    @if ($isSelesai)
                        <x-icon name="check" />
                    @else
                        2
                    @endif
                </div>
                <div class="track-lbl">Diproses</div>
            </div>

            <div class="track-step {{ $isSelesai ? 'done' : '' }}">
                <div class="track-line"></div>
                <div class="track-dot">
                    @if ($isSelesai)
                        <x-icon name="check" />
                    @else
                        3
                    @endif
                </div>
                <div class="track-lbl">Selesai</div>
            </div>
        </div>
    </div>

    <div class="detail-grid">
        {{-- Sisi Kiri: Topik Siswa & Form Respon Guru --}}
        <div>
            <div class="detail-panel">
                <h3>Materi / Pertanyaan dari Siswa</h3>
                <p class="detail-topic">
                    {{ $consultation->topic }}
                </p>
                <div class="note-box">
                    {{ $consultation->description }}
                </div>
            </div>

            <div class="detail-panel">
                <h3>Respon & Catatan untuk Siswa</h3>
                <p class="form-hint">
                    Berikan jawaban, arahan materi, atau jadwal pertemuan/bimbingan tatap muka untuk siswa.
                </p>

                <form method="POST" action="{{ route('guru.consultations.update', $consultation->id) }}">
                    @csrf

                    <div class="student-form-field student-form-field-full student-form-field--spaced">
                        <label for="catatan">Catatan / Jawaban Guru</label>
                        <textarea
                            id="catatan"
                            name="catatan"
                            rows="5"
                            placeholder="Tuliskan catatan penjelasan materi, jadwal bimbingan, atau saran untuk siswa..."
                        >{{ old('catatan', $consultation->catatan) }}</textarea>
                        @error('catatan')
                            <span class="student-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="student-form-field student-form-field--spaced">
                        <label for="status">Ubah Status Konsultasi</label>
                        <select id="status" name="status" class="filter-select form-select-full" required>
                            <option value="menunggu" @selected(old('status', $consultation->status) === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(old('status', $consultation->status) === 'diproses')>Diproses (Sedang Ditangani)</option>
                            <option value="selesai" @selected(old('status', $consultation->status) === 'selesai')>Selesai (Sudah Terjawab)</option>
                        </select>
                        @error('status')
                            <span class="student-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="student-form-actions student-form-actions--start">
                        <button type="submit">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <div class="detail-panel">
                <h3>Materi Konsultasi</h3>
                <p class="form-hint">
                    Unggah materi berupa PDF atau gambar agar siswa bisa membukanya.
                </p>

                <form
                    method="POST"
                    action="{{ route('guru.consultations.materials.store', $consultation->id) }}"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <div class="student-form-field student-form-field--spaced">
                        <label for="title">Judul Materi</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Contoh: Ringkasan Turunan Fungsi"
                            required
                        >
                        @error('title')
                            <span class="student-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="student-form-field student-form-field--spaced">
                        <label for="description">Deskripsi (opsional)</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            placeholder="Tuliskan keterangan singkat tentang materi ini..."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <span class="student-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="student-form-field student-form-field--spaced">
                        <label for="file">File Materi (PDF atau gambar, maksimal 5 MB)</label>
                        <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required>
                        @error('file')
                            <span class="student-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="student-form-actions student-form-actions--start">
                        <button type="submit">Unggah Materi</button>
                    </div>
                </form>

                @if ($consultation->materials->isNotEmpty())
                    <div class="material-list">
                        @foreach ($consultation->materials as $material)
                            <div class="material-item">
                                <div>
                                    <strong>{{ $material->title }}</strong>
                                    <span class="material-date">
                                        {{ $material->created_at->format('d M Y') }}
                                    </span>
                                    @if ($material->description)
                                        <p class="material-description">{{ $material->description }}</p>
                                    @endif
                                </div>
                                <div class="material-actions">
                                    <a
                                        href="{{ asset('storage/' . $material->file_path) }}"
                                        target="_blank"
                                        class="btn-action"
                                    >
                                        Lihat
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('guru.consultations.materials.destroy', [$consultation->id, $material->id]) }}"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus materi ini?');"
                                        class="form-inline"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="detail-panel">
                <h3>Riwayat Chat</h3>
                <p class="form-hint">Kirim pesan untuk berdiskusi dengan siswa.</p>

                <div class="chat-list">
                    @forelse ($consultation->messages as $msg)
                        <div class="chat-message {{ $msg->user_id === auth()->id() ? 'chat-message--own' : '' }}">
                            <div class="chat-message-meta">
                                <strong>{{ $msg->user->name }}</strong>
                                <span>{{ $msg->user->role === 'guru' ? 'Guru' : 'Siswa' }}</span>
                                <span>{{ $msg->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="chat-message-body">{{ $msg->message }}</div>
                        </div>
                    @empty
                        <div class="note-box note-box--empty">
                            Belum ada pesan. Mulai chat dengan mengirim pesan.
                        </div>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('guru.consultations.messages.store', $consultation->id) }}">
                    @csrf
                    <div class="student-form-field student-form-field--spaced">
                        <label for="message">Tulis Pesan</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="3"
                            placeholder="Tulis pesan untuk siswa..."
                            required
                        >{{ old('message') }}</textarea>
                    </div>
                    <div class="student-form-actions student-form-actions--start">
                        <button type="submit">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Sisi Kanan: Informasi Siswa --}}
        <div>
            <div class="detail-panel">
                <h3>Informasi Pengajuan</h3>
                <div class="info-list">
                    <div class="info-row">
                        <span class="info-label">Status Saat Ini</span>
                        <span class="info-value">
                            <span class="student-status-badge status-{{ $consultation->status }}">
                                {{ ucfirst($consultation->status) }}
                            </span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nama Siswa</span>
                        <span class="info-value">{{ $consultation->student->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Kelas</span>
                        <span class="info-value">{{ $consultation->student->kelas ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email Siswa</span>
                        <span class="info-value">{{ $consultation->student->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Mata Pelajaran</span>
                        <span class="info-value">{{ $consultation->subject }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Konsultasi</span>
                        <span class="info-value">
                            {{ $consultation->tanggal ? $consultation->tanggal->format('d M Y') : '-' }}
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Diajukan Pada</span>
                        <span class="info-value">{{ $consultation->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            <div class="detail-panel">
                <h3>Rating dari Siswa</h3>

                @if ($consultation->rating)
                    <div class="rating-summary">
                        <span class="rating-stars" aria-hidden="true">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $consultation->rating->rating)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                        </span>
                        <strong>{{ $consultation->rating->rating }} / 5</strong>
                    </div>

                    @if ($consultation->rating->review)
                        <div class="note-box">
                            {{ $consultation->rating->review }}
                        </div>
                    @else
                        <p class="form-hint">Siswa tidak menuliskan ulasan.</p>
                    @endif
                @else
                    <div class="note-box note-box--empty">
                        Siswa belum memberikan rating untuk konsultasi ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
