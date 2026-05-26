<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Frame Template - Admin Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/index.css') ?>">
</head>
<body>

    <header class="glass-panel">
        <div class="logo">Chzan Photobox Admin</div>
        <nav>
            <a href="<?= site_url('/') ?>" class="nav-link nav-link-admin btn-back">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 2px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Kamera
            </a>
        </nav>
    </header>

    <main style="display: block;">
        <div class="admin-container">
            <div class="admin-header">
                <div>
                    <h1 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -0.03em;">Kelola Template Frame</h1>
                    <p style="color: var(--text-muted); margin-top: 0.2rem;">Unggah dan atur status template frame foto pothobox secara real-time.</p>
                </div>
            </div>

            <!-- Flash Session Notifications -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul style="padding-left: 1.2rem;">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1.2fr 2fr; gap: 2rem; align-items: start;">
                <!-- Form upload frame baru -->
                <div class="glass-panel form-panel">
                    <h3 style="font-weight: 600; margin-bottom: 1.2rem; font-size: 1.2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Unggah Frame Baru</h3>
                    
                    <form action="<?= site_url('admin/frames/store') ?>" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label class="form-label" for="name">Nama Frame Template</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Contoh: Frame Ulang Tahun Ichsan" required minlength="3" value="<?= old('name') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="total_slots">Jumlah Slot Foto</label>
                            <select name="total_slots" id="total_slots" class="form-control" required>
                                <option value="2" <?= old('total_slots') == '2' ? 'selected' : '' ?>>2 Foto (1×2 Strip)</option>
                                <option value="3" <?= old('total_slots', '3') == '3' ? 'selected' : '' ?>>3 Foto (1×3 Strip)</option>
                                <option value="4" <?= old('total_slots') == '4' ? 'selected' : '' ?>>4 Foto (2×2 Grid)</option>
                                <option value="6" <?= old('total_slots') == '6' ? 'selected' : '' ?>>6 Foto (2×3 Grid)</option>
                                <option value="8" <?= old('total_slots') == '8' ? 'selected' : '' ?>>8 Foto (2×4 Grid)</option>
                            </select>
                            <small style="display: block; color: var(--text-muted); margin-top: 0.4rem; font-size: 0.75rem;">Jumlah jepretan yang dibutuhkan dalam satu sesi foto.</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="frame_image">File Gambar Frame (.PNG / .WEBP)</label>
                            <input type="file" name="frame_image" id="frame_image" class="form-control" accept="image/png,image/webp" required style="padding: 0.5rem 1rem;">
                            <small style="display: block; color: var(--text-muted); margin-top: 0.4rem; font-size: 0.75rem; line-height: 1.3;">
                                * Untuk hasil paling presisi, pakai <strong>PNG/WEBP transparan</strong> pada area foto.<br>
                                * Untuk konsep 1 strip 3 foto, pilih <strong>3 Foto (1x3 Strip)</strong>.<br>
                                * Ukuran file maksimum <strong>2 MB</strong>; resolusi hasil mengikuti dimensi template.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            Unggah Template Frame
                        </button>
                    </form>
                </div>

                <!-- Daftar Frame templates -->
                <div>
                    <h3 style="font-weight: 600; margin-bottom: 1.2rem; font-size: 1.2rem;">Daftar Frame Aktif</h3>
                    <div class="admin-grid" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));">
                        <?php foreach ($frames as $frame): ?>
                            <div class="glass-panel admin-card">
                                <div class="admin-card-preview">
                                    <img src="<?= base_url($frame['image_path']) ?>" alt="<?= esc($frame['name']) ?>">
                                </div>
                                <div class="admin-card-body">
                                    <div class="admin-card-title"><?= esc($frame['name']) ?></div>
                                    <div style="font-size: 0.75rem; color: var(--accent-hover); margin-bottom: 0.4rem;">
                                        📷 <?= (int)($frame['total_slots'] ?? 3) ?> Slot Foto
                                    </div>
                                    <div class="admin-card-status">
                                        <span class="status-indicator <?= $frame['status'] === 'active' ? 'status-active' : 'status-inactive' ?>"></span>
                                        <span style="color: <?= $frame['status'] === 'active' ? 'var(--text-primary)' : 'var(--text-muted)' ?>">
                                            <?= $frame['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?>
                                        </span>
                                    </div>
                                    <div class="admin-card-actions">
                                        <!-- Toggle button status -->
                                        <form action="<?= site_url('admin/frames/toggle/' . $frame['id']) ?>" method="POST" style="flex: 1;">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-secondary" style="width: 100%; padding: 0.5rem; font-size: 0.8rem; justify-content: center;">
                                                <?= $frame['status'] === 'active' ? 'Matikan' : 'Aktifkan' ?>
                                            </button>
                                        </form>

                                        <!-- Delete button status -->
                                        <?php if ($frame['id'] != 1): ?>
                                            <form action="<?= site_url('admin/frames/delete/' . $frame['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus frame ini?');" style="flex: 1;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger" style="width: 100%; padding: 0.5rem; font-size: 0.8rem; justify-content: center;">
                                                    Hapus
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-secondary" disabled style="flex: 1; padding: 0.5rem; font-size: 0.8rem; justify-content: center; opacity: 0.3;" title="Frame bawaan tidak dapat dihapus">
                                                Hapus
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Frontend image size validation (<500kb check) before uploading files
        function validateForm() {
            const fileInput = document.getElementById('frame_image');
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                
                const maxSize = 2 * 1024 * 1024; 
                
                if (file.size > maxSize) {
                    alert(`Gagal: Ukuran file gambar (${(file.size / 1024).toFixed(1)} KB) melebihi batas maksimum 2 MB. Silakan kompres gambar terlebih dahulu.`);
                    return false;
                }

                if (!['image/png', 'image/webp'].includes(file.type)) {
                    alert("Gagal: Format file wajib PNG atau WEBP.");
                    return false;
                }
            }
            return true;
        }
    </script>
</body>
</html>
