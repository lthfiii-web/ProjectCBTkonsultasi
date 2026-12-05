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
            <h1>Detail Konsultasi</h1>
            <p class="topbar-subtitle">Tinjau pertanyaan siswa, beri tanggapan, dan kelola materi.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    <div class="detail-back">
        <a href="{{ route('guru.consultations.index') }}" class="btn-action">&larr; Kembali ke Data Konsultasi</a>
    </div>

    @if (session('status'))
        <div class="student-form-success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="student-form-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @php
        $isMenunggu = $consultation->status === 'menunggu';
        $isDiproses = $consultation->status === 'diproses';
        $isSelesai = $consultation->status === 'selesai';
    @endphp

    <section class="status-track-card" aria-label="Tahapan proses konsultasi">
        <p class="status-track-label">Tahapan proses konsultasi</p>
        <div class="status-track">
            <div class="track-step {{ $isMenunggu ? 'current' : 'done' }}">
                <div class="track-dot">@if($isMenunggu) 1 @else <x-icon name="check" /> @endif</div>
                <div class="track-label track-lbl">Menunggu</div>
            </div>
            <div class="track-step {{ $isDiproses ? 'current' : ($isSelesai ? 'done' : '') }}">
                <div class="track-dot">@if($isSelesai) <x-icon name="check" /> @else 2 @endif</div>
                <div class="track-label track-lbl">Diproses</div>
            </div>
            <div class="track-step {{ $isSelesai ? 'done' : '' }}">
                <div class="track-dot">@if($isSelesai) <x-icon name="check" /> @else 3 @endif</div>
                <div class="track-label track-lbl">Selesai</div>
            </div>
        </div>
    </section>

    <div class="detail-grid">
        <div>
            <section class="detail-panel">
                <div class="detail-panel-header"><h2>Pertanyaan dari Siswa</h2></div>
                <p class="detail-topic">{{ $consultation->topic }}</p>
                <div class="note-box">{{ $consultation->description }}</div>
            </section>

            <section class="detail-panel">
                <div class="detail-panel-header"><h2>Respon &amp; Catatan</h2></div>
                <p class="form-hint" style="margin-bottom:16px;">Berikan jawaban, arahan materi, atau catatan bimbingan untuk siswa.</p>

                <form method="POST" action="{{ route('guru.consultations.update', $consultation->id) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="student-form-field student-form-field--spaced">
                        <label for="catatan">Catatan / Jawaban Guru</label>
                        <textarea id="catatan" name="catatan" rows="5" placeholder="Tuliskan catatan penjelasan materi, jadwal bimbingan, atau saran untuk siswa...">{{ old('catatan', $consultation->catatan) }}</textarea>
                        @error('catatan') <span class="student-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="student-form-field student-form-field--spaced">
                        <label for="status">Ubah Status Konsultasi</label>
                        <select id="status" name="status" class="filter-select form-select-full" required>
                            <option value="menunggu" @selected(old('status', $consultation->status) === 'menunggu')>Menunggu</option>
                            <option value="diproses" @selected(old('status', $consultation->status) === 'diproses')>Diproses (Sedang Ditangani)</option>
                            <option value="selesai" @selected(old('status', $consultation->status) === 'selesai')>Selesai (Sudah Terjawab)</option>
                        </select>
                        @error('status') <span class="student-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-top:28px;padding-top:24px;border-top:1px solid var(--line);">
                        <h3 style="margin-bottom:6px;">Materi Konsultasi (Opsional)</h3>
                        <p class="form-hint" style="margin-bottom:16px;">Unggah materi berupa PDF atau gambar agar siswa bisa membukanya.</p>

                        <div class="student-form-field student-form-field--spaced">
                            <label for="title">Judul Materi</label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Ringkasan Turunan Fungsi">
                            @error('title') <span class="student-field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="student-form-field student-form-field--spaced">
                            <label for="description">Deskripsi (opsional)</label>
                            <textarea id="description" name="description" rows="3" placeholder="Tuliskan keterangan singkat tentang materi ini...">{{ old('description') }}</textarea>
                            @error('description') <span class="student-field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="student-form-field student-form-field--spaced">
                            <label for="file">File Materi (PDF atau gambar, maksimal 5 MB)</label>
                            <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png">
                            @error('file') <span class="student-field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="student-form-actions student-form-actions--start">
                        <button type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </section>

            <section class="detail-panel">
                <div class="detail-panel-header"><h2>Materi yang Sudah Diunggah</h2></div>
                @if ($consultation->materials->isNotEmpty())
                    <div class="material-list">
                        @foreach ($consultation->materials as $material)
                            <div class="material-item">
                                <div>
                                    <strong>{{ $material->title }}</strong>
                                    <span class="material-date material-meta">{{ $material->created_at->format('d M Y') }}</span>
                                    @if ($material->description)
                                        <p class="material-description">{{ $material->description }}</p>
                                    @endif
                                </div>
                                <div class="material-actions">
                                    <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn-action btn-action-secondary">Lihat</a>
                                    <form method="POST" action="{{ route('guru.consultations.materials.destroy', [$consultation->id, $material->id]) }}" onsubmit="return confirm('Apakah kamu yakin ingin menghapus materi ini?');" class="inline-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="note-box note-box--empty">Belum ada materi yang diunggah.</div>
                @endif
            </section>

            <section class="detail-panel">
                <div class="detail-panel-header"><h2>Riwayat Chat</h2></div>
                <p class="form-hint" style="margin-bottom:16px;">Kirim pesan untuk berdiskusi dengan siswa.</p>

                <div class="chat-list">
                    @forelse ($consultation->messages as $msg)
                        <div class="chat-message {{ $msg->user_id === auth()->id() ? 'chat-message--own' : '' }}">
                            <div class="chat-message-meta chat-message-header">
                                <strong>{{ $msg->user->name }}</strong>
                                <span>{{ $msg->user->role === 'guru' ? 'Guru' : 'Siswa' }}</span>
                                <span>{{ $msg->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="chat-message-body"><p>{{ $msg->message }}</p></div>
                        </div>
                    @empty
                        <div class="note-box note-box--empty">Belum ada pesan. Mulai chat dengan mengirim pesan.</div>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('guru.consultations.messages.store', $consultation->id) }}" class="chat-form">
                    @csrf
                    <div class="student-form-field student-form-field--spaced">
                        <label for="message">Tulis Pesan</label>
                        <textarea id="message" name="message" rows="3" placeholder="Tulis pesan untuk siswa..." required>{{ old('message') }}</textarea>
                    </div>
                    <div class="student-form-actions student-form-actions--start">
                        <button type="submit">Kirim Pesan</button>
                    </div>
                </form>
            </section>
        </div>

        <div>
            <section class="detail-panel">
                <div class="detail-panel-header">
                    <h2>Informasi Pengajuan</h2>
                    <span class="student-status-badge status-{{ $consultation->status }} detail-status">{{ ucfirst($consultation->status) }}</span>
                </div>
                <div class="info-list">
                    <div class="info-row"><span class="info-label">Nama Siswa</span><span class="info-value">{{ $consultation->student->name }}</span></div>
                    <div class="info-row"><span class="info-label">Kelas</span><span class="info-value">{{ $consultation->student->kelas ?? '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Email Siswa</span><span class="info-value">{{ $consultation->student->email }}</span></div>
                    <div class="info-row"><span class="info-label">Mata Pelajaran</span><span class="info-value">{{ $consultation->subject }}</span></div>
                    <div class="info-row"><span class="info-label">Tanggal Konsultasi</span><span class="info-value">{{ $consultation->tanggal ? $consultation->tanggal->format('d M Y') : '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Jenis Konsultasi</span><span class="info-value">{{ $consultation->tipe === 'materi' ? 'Materi' : 'Ketemu' }}</span></div>
                    @if ($consultation->tipe === 'ketemu')
                        <div class="info-row"><span class="info-label">Hari</span><span class="info-value">{{ $consultation->tanggal ? ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][$consultation->tanggal->dayOfWeek] : '-' }}</span></div>
                        <div class="info-row"><span class="info-label">Jam</span><span class="info-value">{{ $consultation->waktu ? \Carbon\Carbon::parse($consultation->waktu)->format('H:i') : '-' }}</span></div>
                        <div class="info-row"><span class="info-label">Tempat</span><span class="info-value">{{ $consultation->tempat ?? '-' }}</span></div>
                    @endif
                    <div class="info-row"><span class="info-label">Diajukan Pada</span><span class="info-value">{{ $consultation->created_at->format('d M Y, H:i') }}</span></div>
                </div>
            </section>

            <section class="detail-panel">
                <div class="detail-panel-header"><h2>Rating dari Siswa</h2></div>
                @if ($consultation->rating)
                    <div class="rating-summary">
                        <span class="rating-stars" aria-hidden="true">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $consultation->rating->rating) ★ @else ☆ @endif
                            @endfor
                        </span>
                        <strong>{{ $consultation->rating->rating }} / 5</strong>
                    </div>
                    @if ($consultation->rating->review)
                        <div class="note-box">{{ $consultation->rating->review }}</div>
                    @else
                        <p class="form-hint">Siswa tidak menuliskan ulasan.</p>
                    @endif
                @else
                    <div class="note-box note-box--empty">Siswa belum memberikan rating untuk konsultasi ini.</div>
                @endif
            </section>
        </div>
    </div>
@endsection
