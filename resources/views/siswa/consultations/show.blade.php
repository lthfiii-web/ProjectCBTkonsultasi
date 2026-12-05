@extends('layouts.app')

@section('title', 'Detail Konsultasi')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('siswa.dashboard'))
@section('nav-label', 'Navigasi siswa')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-siswa', ['active' => 'consultations'])
@endsection

@section('user-role-label', 'Siswa')

@section('content')
    <header class="topbar">
        <div>
            <h1>Detail Konsultasi</h1>
            <p class="topbar-subtitle">Lihat status, catatan guru, materi, dan percakapan konsultasi Anda.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    <div class="detail-back">
        <a href="{{ route('siswa.consultations.index') }}" class="btn-action">&larr; Kembali ke Riwayat</a>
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

    <section class="status-track-card" aria-label="Status konsultasi">
        <p class="status-track-label">Status konsultasi</p>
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
                <div class="detail-panel-header">
                    <h2>Pertanyaan / Materi</h2>
                </div>
                <p class="detail-topic">{{ $consultation->topic }}</p>
                <div class="note-box">{{ $consultation->description }}</div>
            </section>

            <section class="detail-panel">
                <div class="detail-panel-header">
                    <h2>Catatan dari Guru</h2>
                </div>
                @if ($consultation->catatan)
                    <div class="note-box note-box--highlight">{{ $consultation->catatan }}</div>
                @else
                    <div class="note-box note-box--empty">Belum ada catatan balasan dari guru. Pantau perkembangan status konsultasi Anda.</div>
                @endif
            </section>

            <section class="detail-panel">
                <div class="detail-panel-header">
                    <h2>Materi Konsultasi</h2>
                </div>
                @forelse ($consultation->materials as $material)
                    <div class="material-item">
                        <div>
                            <strong>{{ $material->title }}</strong>
                            <span class="material-date material-meta">{{ $material->created_at->format('d M Y') }}</span>
                            @if ($material->description)
                                <p class="material-description">{{ $material->description }}</p>
                            @endif
                        </div>
                        <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="material-link">Lihat Materi</a>
                    </div>
                @empty
                    <div class="note-box note-box--empty">Belum ada materi yang dibagikan oleh guru.</div>
                @endforelse
            </section>

            <section class="detail-panel">
                <div class="detail-panel-header">
                    <h2>Riwayat Chat</h2>
                </div>
                <p class="form-hint" style="margin-bottom:16px;">Kirim pesan untuk berdiskusi dengan guru.</p>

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

                <form method="POST" action="{{ route('siswa.consultations.messages.store', $consultation->id) }}" class="chat-form">
                    @csrf
                    <div class="student-form-field student-form-field--spaced">
                        <label for="message">Tulis Pesan</label>
                        <textarea id="message" name="message" rows="3" placeholder="Tulis pesan untuk guru..." required>{{ old('message') }}</textarea>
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
                    <div class="info-row"><span class="info-label">Mata Pelajaran</span><span class="info-value">{{ $consultation->subject }}</span></div>
                    <div class="info-row"><span class="info-label">Guru Pembimbing</span><span class="info-value">{{ $consultation->teacher ? $consultation->teacher->name : 'Belum dipilih' }}</span></div>
                    <div class="info-row"><span class="info-label">Tanggal Konsultasi</span><span class="info-value">{{ $consultation->tanggal ? $consultation->tanggal->format('d M Y') : '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Jenis Konsultasi</span><span class="info-value">{{ $consultation->tipe === 'materi' ? 'Materi' : 'Ketemu' }}</span></div>
                    @if ($consultation->tipe === 'ketemu')
                        <div class="info-row"><span class="info-label">Hari</span><span class="info-value">{{ $consultation->tanggal ? ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][$consultation->tanggal->dayOfWeek] : '-' }}</span></div>
                        <div class="info-row"><span class="info-label">Jam</span><span class="info-value">{{ $consultation->waktu ? \Carbon\Carbon::parse($consultation->waktu)->format('H:i') : '-' }}</span></div>
                        <div class="info-row"><span class="info-label">Tempat</span><span class="info-value">{{ $consultation->tempat ?? '-' }}</span></div>
                    @endif
                    <div class="info-row"><span class="info-label">Waktu Pengajuan</span><span class="info-value">{{ $consultation->created_at->format('d M Y, H:i') }}</span></div>
                </div>
            </section>

            <section class="detail-panel">
                <div class="detail-panel-header">
                    <h2>Rating Konsultasi</h2>
                </div>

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
                        <p class="form-hint">Anda tidak menuliskan ulasan.</p>
                    @endif
                @elseif ($consultation->status === 'selesai')
                    <p class="form-hint" style="margin-bottom:16px;">Konsultasi sudah selesai. Berikan rating untuk membantu guru.</p>
                    <form method="POST" action="{{ route('siswa.consultations.rating', $consultation->id) }}">
                        @csrf
                        <div class="student-form-field student-form-field--spaced">
                            <label for="rating">Rating</label>
                            <select id="rating" name="rating" class="filter-select form-select-full" required>
                                <option value="">Pilih rating</option>
                                @php $ratingLabels = [1 => 'Sangat Kurang', 2 => 'Kurang', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat Baik']; @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }} - {{ $ratingLabels[$i] }}</option>
                                @endfor
                            </select>
                            @error('rating') <span class="student-field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="student-form-field student-form-field--spaced">
                            <label for="review">Ulasan (opsional)</label>
                            <textarea id="review" name="review" rows="3" placeholder="Tuliskan pengalaman Anda...">{{ old('review') }}</textarea>
                            @error('review') <span class="student-field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="student-form-actions student-form-actions--start">
                            <button type="submit">Kirim Rating</button>
                        </div>
                    </form>
                @else
                    <div class="note-box note-box--empty">Rating bisa diberikan setelah konsultasi berstatus selesai.</div>
                @endif
            </section>
        </div>
    </div>
@endsection
