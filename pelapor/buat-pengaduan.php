<?php
/**
 * FUNGSI FILE: Formulir pelapor untuk mengirim pengaduan, memilih kategori/fasilitas/lokasi, dan mengunggah foto pendukung.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
require_once __DIR__ . '/../config/app.php';
need_pelapor();

$facilities = $pdo->query("
    SELECT facility_id, category_id, facility_name
    FROM facilities
    ORDER BY facility_name
")->fetchAll();
$categories = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name')->fetchAll();
$locations = [
 'Gedung Informatika' => ['Lantai 1' => ['Ruang Seminar C','Ruang Studio TA Lama','Ruang Dosen','Ruang Magister','KK Jaringan','KK Komputasi','Informatics Learning Center','Ruang Server']],
 'Gedung D' => ['Lantai 1' => ['D.38','D.39','D.40','D.41','D.48','Ruang Kaca']],
 'Gedung E' => ['Lantai 2' => ['Lab.IF Gd.Baru (Lab A)','Lab.IF Gd.Baru (Lab B)']]
];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        http_response_code(403);
        $error = 'Permintaan tidak valid atau sesi formulir telah kedaluwarsa. Muat ulang halaman lalu coba kembali.';
    }
    $title = trim($_POST['complaint_title'] ?? '');
    $description = trim($_POST['complaint_description'] ?? '');

    // Tolak pengaduan apabila judul atau deskripsi mengandung kata kasar.
    if (mengandung_kata_kasar($title) || mengandung_kata_kasar($description)) {
        $error = 'Pengaduan tidak dapat dikirim karena judul atau deskripsi mengandung kata kasar. Gunakan bahasa yang sopan.';
    }
    $facilityChoice = $_POST['facility_id'] ?? '';
    $isOtherFacility = ($facilityChoice === 'other');
    $facilityId = $isOtherFacility ? 0 : (int)$facilityChoice;
    $customFacilityName = trim($_POST['custom_facility_name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $building = $_POST['building'] ?? '';
    $floor = $_POST['floor'] ?? '';
    $room = $_POST['room'] ?? '';
    $photoName = null;
    $validLocation = isset($locations[$building][$floor]) && in_array($room, $locations[$building][$floor], true);
    $reportedLocation = $validLocation ? "$building, $floor, $room" : '';

    if (!$error && (
    $title === '' ||
    $description === '' ||
    $categoryId < 1 ||
    (!$isOtherFacility && $facilityId < 1) ||
    ($isOtherFacility && $customFacilityName === '') ||
    !$validLocation
)) {
    $error = 'Lengkapi semua informasi pengaduan dan lokasi fasilitas.';
} elseif (!$error && !$isOtherFacility) {

    $validFacility = $pdo->prepare(
        'SELECT facility_id, category_id
         FROM facilities
         WHERE facility_id = ?'
    );

    $validFacility->execute([$facilityId]);
    $facilityRow = $validFacility->fetch();

    if (
        !$facilityRow ||
        (int)$facilityRow['category_id'] !== $categoryId
    ) {
        $error = 'Kategori tidak sesuai dengan fasilitas yang dipilih.';
    }
}

    if (!$error && isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK || $_FILES['photo']['size'] > 4 * 1024 * 1024) {
            $error = 'Foto gagal diunggah atau ukurannya melebihi 4 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['photo']['tmp_name']);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($allowed[$mime])) $error = 'Format foto harus JPG, PNG, atau WEBP.';
            else $photoName = 'laporan_' . bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
        }
    }

    if (!$error) {
        $pdo->beginTransaction();
        try {
           $insert = $pdo->prepare("
    INSERT INTO complaints (
        reporter_id,
        facility_id,
        custom_facility_name,
        complaint_title,
        complaint_description,
        reported_location,
        status,
        is_published,
        complaint_date
    )
    VALUES (?, ?, ?, ?, ?, ?, 'Menunggu Verifikasi', 0, NOW())
");

$insert->execute([
    $_SESSION['user_id'],
    $isOtherFacility ? null : $facilityId,
    $isOtherFacility ? $customFacilityName : null,
    $title,
    $description,
    $reportedLocation
]);
            $complaintId = (int)$pdo->lastInsertId();
            if ($photoName !== null) {
                $destination = __DIR__ . '/../uploads/' . $photoName;
                if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) throw new RuntimeException('File foto tidak dapat disimpan.');
                $photo = $pdo->prepare('INSERT INTO complaint_photos (complaint_id, photo_path, uploaded_at) VALUES (?, ?, NOW())');
                $photo->execute([$complaintId, $photoName]);
            }
            $pdo->commit();
            flash('Pengaduan berhasil dikirim. Kamu dapat memantau statusnya di dashboard.');
            go('index.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if ($photoName && is_file(__DIR__ . '/../uploads/' . $photoName)) @unlink(__DIR__ . '/../uploads/' . $photoName);
            throw $e;
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Buat Pengaduan | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="complaint-page">
<?php include __DIR__ . '/../includes/nav-user.php'; ?>
<main class="container complaint-panel"><p><a class="back-link" href="index.php">← Kembali ke dashboard</a></p>
<div class="page-heading"><span class="eyebrow">FORMULIR PELAPORAN</span><h1>Buat Pengaduan</h1><p>Jelaskan fasilitas yang bermasalah dan tentukan lokasi secara tepat.</p></div>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<section class="panel complaint-panel-inner"><form class="complaint-form" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-section-title"><span>01</span><div><h2>Informasi pengaduan</h2><p>Isi informasi utama mengenai masalah fasilitas.</p></div></div>
<div class="field"><label for="complaint_title">Judul pengaduan</label><input class="control" id="complaint_title" name="complaint_title" maxlength="150" value="<?= e($_POST['complaint_title'] ?? '') ?>" placeholder="Contoh: AC tidak dingin" required></div>
<div class="form-two">
<div class="field"><label for="category_id">Kategori fasilitas</label><select class="control" id="category_id" name="category_id" required><option value="">Pilih kategori</option><?php foreach ($categories as $c): ?><option value="<?= (int)$c['category_id'] ?>" <?= (($_POST['category_id'] ?? '') == $c['category_id']) ? 'selected' : '' ?>><?= e($c['category_name']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="facility_id">Fasilitas yang dilaporkan</label><select class="control" id="facility_id" name="facility_id" required><option value="">Pilih fasilitas</option>
        <?php foreach ($facilities as $f): ?>
            <option
                value="<?= (int)$f['facility_id'] ?>"
                data-category="<?= (int)$f['category_id'] ?>"
                <?= (($_POST['facility_id'] ?? '') == $f['facility_id']) ? 'selected' : '' ?>
            >
                <?= e($f['facility_name']) ?>
            </option>
        <?php endforeach; ?>

        <option value="other"
            <?= (($_POST['facility_id'] ?? '') === 'other') ? 'selected' : '' ?>>
            Lainnya
        </option></select><small>Pilih fasilitas yang mengalami masalah.</small></div>

<div class="field" id="custom-facility-wrap" hidden><label for="custom_facility_name">Nama fasilitas lainnya</label>
    <input
        class="control"
        type="text"
        id="custom_facility_name"
        name="custom_facility_name"
        maxlength="150"
        placeholder="Ketik nama fasilitas..."
        value="<?= e($_POST['custom_facility_name'] ?? '') ?>"
    ><small>Masukkan nama fasilitas yang tidak tersedia pada daftar.</small></div>

</div>
<div class="form-section-title location-title"><span>02</span><div><h2>Lokasi fasilitas</h2><p>Pilih gedung, lantai, dan ruangan tempat fasilitas berada.</p></div></div>
<div class="form-three">
<div class="field"><label for="building">Gedung</label><select class="control" id="building" name="building" required><option value="">Pilih gedung</option><?php foreach ($locations as $b => $floors): ?><option value="<?= e($b) ?>" <?= ($_POST['building'] ?? '') === $b ? 'selected' : '' ?>><?= e($b) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="floor">Lantai</label><select class="control" id="floor" name="floor" required disabled><option value="">Pilih lantai</option></select></div>
<div class="field"><label for="room">Ruangan</label><select class="control" id="room" name="room" required disabled><option value="">Pilih ruangan</option></select></div>
</div>
<div class="field"><label for="complaint_description">Deskripsi pengaduan</label><textarea class="control" id="complaint_description" name="complaint_description" rows="5" placeholder="Jelaskan kondisi kerusakan, sejak kapan terjadi, dan informasi lain yang membantu." required><?= e($_POST['complaint_description'] ?? '') ?></textarea></div>
<div class="form-section-title location-title"><span>03</span><div><h2>Foto pendukung</h2><p>Foto membantu admin memahami kondisi fasilitas.</p></div></div>
<div class="field"><label for="photo">Unggah foto (opsional)</label><input class="control file-control" id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"><small>Format JPG, PNG, atau WEBP. Ukuran maksimal 4 MB.</small></div>
<div class="form-actions"><a class="btn-outline" href="index.php">Batal</a><button class="btn-primary" type="submit">Kirim pengaduan <span>→</span></button></div>
</form></section></main>
<script>
const locationData = <?= json_encode($locations, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const buildingSelect = document.getElementById('building');
const floorSelect = document.getElementById('floor');
const roomSelect = document.getElementById('room');
const previousFloor = <?= json_encode($_POST['floor'] ?? '') ?>;
const previousRoom = <?= json_encode($_POST['room'] ?? '') ?>;
function fillOptions(select, values, placeholder, selected='') {
  select.innerHTML = ''; const first = document.createElement('option'); first.value=''; first.textContent=placeholder; select.appendChild(first);
  values.forEach(value => { const option=document.createElement('option'); option.value=value; option.textContent=value; if(value===selected) option.selected=true; select.appendChild(option); });
  select.disabled = values.length === 0;
}
function updateFloors(selected='') {
  const floors = locationData[buildingSelect.value] || {};
  fillOptions(floorSelect, Object.keys(floors), 'Pilih lantai', selected);
  updateRooms(selected ? previousRoom : '');
}
function updateRooms(selected='') {
  const rooms = (locationData[buildingSelect.value] || {})[floorSelect.value] || [];
  fillOptions(roomSelect, rooms, 'Pilih ruangan', selected);
}
buildingSelect.addEventListener('change', () => updateFloors());
floorSelect.addEventListener('change', () => updateRooms());
if (buildingSelect.value) updateFloors(previousFloor);

const categorySelect = document.getElementById('category_id');
const facilitySelect = document.getElementById('facility_id');
const customFacilityWrap = document.getElementById('custom-facility-wrap');
const customFacilityInput = document.getElementById('custom_facility_name');
function filterFacilities() {
    const category = categorySelect.value;
    [...facilitySelect.options].forEach((option, index) => {
        if (index === 0 || option.value === 'other') {
            return;
        }
        option.hidden =
            !!category && option.dataset.category !== category;
        if (option.selected && option.hidden) {
            facilitySelect.value = '';
        }
    });
    const isOther = facilitySelect.value === 'other';
    customFacilityWrap.hidden = !isOther;
    customFacilityInput.required = isOther;

    if (!isOther) {
        customFacilityInput.value = '';
    }
}
categorySelect.addEventListener('change', filterFacilities);
facilitySelect.addEventListener('change', filterFacilities);

filterFacilities();
</script>
<script src="../assets/js/app.js"></script></body></html>
