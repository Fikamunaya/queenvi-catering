<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penggajian | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f5ef;
            color: #263b32;
        }

        .container {
            max-width: 850px;
            margin: auto;
            padding: 40px;
        }

        .panel {
            background: #fff;
            padding: 30px;
            border-radius: 17px;
            border: 1px solid #eee9dd;
            box-shadow: 0 5px 20px rgba(31, 54, 42, .04);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #174b39;
            margin-bottom: 8px;
        }

        .description {
            color: #879188;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #526157;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5e4dc;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .primary {
            background: #174b39;
            color: white;
        }

        .secondary {
            background: #eeeae0;
            color: #526157;
        }

        .error {
            color: #b43e32;
            font-size: 11px;
        }

        @media(max-width: 700px) {
            .container {
                padding: 20px 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .panel {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
<div class="container">
    <div class="panel">

        <h1>Edit Penggajian</h1>
        <p class="description">
            Perbarui informasi penggajian karyawan Queenvi Catering.
        </p>

        <form action="{{ route('owner.penggajian.update', $gaji->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Karyawan</label>

                    <select name="karyawan_id" required>
                        @foreach($karyawan as $item)
                            <option value="{{ $item->id }}"
                                {{ old('karyawan_id', $gaji->karyawan_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->user->nama ?? 'Karyawan' }}
                                - {{ $item->jabatan->nama_jabatan ?? 'Tanpa Jabatan' }}
                            </option>
                        @endforeach
                    </select>

                    @error('karyawan_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Periode Gaji</label>

                    <input
                        type="date"
                        name="periode"
                        value="{{ old('periode', \Carbon\Carbon::parse($gaji->periode)->format('Y-m-d')) }}"
                        required
                    >

                    @error('periode')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Gaji Pokok Saat Ini</label>

                    <input
                        type="text"
                        value="Rp{{ number_format($gaji->gaji_pokok, 0, ',', '.') }}"
                        readonly
                    >
                    <small class="description">
                        Gaji pokok mengikuti data karyawan.
                    </small>
                </div>

                <div class="form-group">
                    <label>Tunjangan (Rp)</label>

                    <input
                        type="number"
                        name="tunjangan"
                        min="0"
                        value="{{ old('tunjangan', $gaji->tunjangan) }}"
                        required
                    >

                    @error('tunjangan')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Potongan (Rp)</label>

                    <input
                        type="number"
                        name="potongan"
                        min="0"
                        value="{{ old('potongan', $gaji->potongan) }}"
                        required
                    >

                    @error('potongan')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Catatan</label>

                    <textarea name="catatan">{{ old('catatan', $gaji->catatan) }}</textarea>

                    @error('catatan')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="btn primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('owner.penggajian') }}" class="btn secondary">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>
</body>
</html>