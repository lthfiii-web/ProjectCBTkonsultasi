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
            <h1>Detail konsultasi</h1>
            <p class="topbar-subtitle">Lihat status dan catatan balasan dari guru.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    <div class="detail-back">
        <a href="{{ route('siswa.consultations.index') }}" class="btn-action">
            &larr; Kembali ke Riwayat
        </a>
    </div>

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

    {{-- Tahapan status konsultasi --}}
    <div class="status-track-card">
        <p class="status-track-label">Status konsultasi</p>
        <div class="status-track">
            {{-- Langkah 1: Menunggu --}}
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

            {{-- Langkah 2: Diproses --}}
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

            {{-- Langkah 3: Selesai --}}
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
        {{-- Sisi Kiri: Topik dan Catatan Guru --}}
        <div>
            <div class="detail-panel">
                <h3>Pertanyaan / Materi Konsultasi</h3>
                <p class="detail-topic">
                    {{ $consultation->topic }}
                </p>
                <div class="note-box">
                    {{ $consultation->description }}
                </div>
            </div>

            <div class="detail-panel">
                <h3>Catatan Balasan dari Guru</h3>
                @if ($consultation->catatan)
                    <div class="note-box note-box--highlight">
                        {{ $consultation->catatan }}
                    </div>
                @else
                    <div class="note-box note-box--empty">
                        Belum ada catatan balasan dari guru. Silakan pantau perkembangan status konsultasi Anda.
                    </div>
                @endif
            </div>

            <div class="detail-panel">
                <h3>Materi Konsultasi</h3>
                @forelse ($consultation->materials as $material)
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
                        <a
                            href="{{ asset('storage/' . $material->file_path) }}"
                            target="_blank"
                            class="btn-action"
                        >
                            Lihat Materi
                        </a>
                    </div>
                @empty
                    <div class="note-box note-box--empty">
                        Belum ada materi yang dibagikan oleh guru.
                    </div>
                @endforelse
            </div>

            <div class="detail-panel">
                <h3>Riwayat Chat</h3>
                <p class="form-hint">Kirim pesan untuk berdiskusi dengan guru.</p>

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

                <form method="POST" action="{{ route('siswa.consultations.messages.store', $consultation->id) }}">
                    @csrf
                    <div class="student-form-field student-form-field--spaced">
                        <label for="message">Tulis Pesan</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="3"
                            placeholder="Tulis pesan untuk guru..."
                            required
                        >{{ old('message') }}</textarea>
                    </div>
                    <div class="student-form-actions student-form-actions--start">
                        <button type="submit">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Sisi Kanan: Ringkasan Informasi --}}
        <div>
            <div class="detail-panel">
                <h3>Informasi Pengajuan</h3>
                <div class="info-list">
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            <span class="student-status-badge status-{{ $consultation->status }}">
                                {{ ucfirst($consultation->status) }}
                            </span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Mata Pelajaran</span>
                        <span class="info-value">{{ $consultation->subject }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Guru Pembimbing</span>
                        <span class="info-value">{{ $consultation->teacher ? $consultation->teacher->name : 'Belum dipilih' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Konsultasi</span>
                        <span class="info-value">
                            {{ $consultation->tanggal ? $consultation->tanggal->format('d M Y') : '-' }}
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Waktu Pengajuan</span>
                        <span class="info-value">{{ $consultation->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            <div class="detail-panel">
                <h3>Rating Konsultasi</h3>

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
                        <p class="form-hint">Kamu tidak menuliskan ulasan.</p>
                    @endif
                @elseif ($consultation->status === 'selesai')
                    <p class="form-hint">
                        Konsultasi sudah selesai. Berikan rating 1 sampai 5 untuk membantu guru.
                    </p>

                    <form method="POST" action="{{ route('siswa.consultations.rating', $consultation->id) }}">
                        @csrf

                        <div class="student-form-field student-form-field--spaced">
                            <label for="rating">Rating</label>
                            <select id="rating" name="rating" class="filter-select form-select-full" required>
                                <option value="">Pilih rating</option>
                                @php
                                    $ratingLabels = [1 => 'Sangat Kurang', 2 => 'Kurang', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat Baik'];
                                @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" @selected(old('rating') == $i)>
                                        {{ $i }} - {{ $ratingLabels[$i] }}
                                    </option>
                                @endfor
                            </select>
                            @error('rating')
                                <span class="student-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="student-form-field student-form-field--spaced">
                            <label for="review">Ulasan (opsional)</label>
                            <textarea
                                id="review"
                                name="review"
                                rows="3"
                                placeholder="Tuliskan pengalamanmu mengikuti konsultasi ini..."
                            >{{ old('review') }}</textarea>
                            @error('review')
                                <span class="student-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="student-form-actions student-form-actions--start">
                            <button type="submit">Kirim Rating</button>
                        </div>
                    </form>
                @else
                    <div class="note-box note-box--empty">
                        Rating bisa diberikan setelah konsultasi berstatus selesai.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
