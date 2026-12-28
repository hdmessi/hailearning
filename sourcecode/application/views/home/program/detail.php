<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $category @var array $program @var array $data */
$e = array('HTML', 'chars');
$title = $program['title'];
$status = Kohana::$config->load('content')->get('program_status')[$program['status']];
$dot = array('open' => '#16a34a', 'coming_soon' => '#d97706', 'closed' => '#9ca3af')[$program['status']];
$chevron = '<li><i class="fa-solid fa-chevron-right" style="color:rgba(255,255,255,0.35);font-size:10px"></i></li>';
$crumbs = array('/' => 'Trang Chủ', '/program' => 'Chương Trình', '/program/' . $category['slug'] => $category['label']);
$facts = array('Quốc Gia' => $data['country'], 'Học Phí Gốc' => $data['tuition'], 'Học Phí Sau Học Bổng' => $data['discounted'], 'Phí Đăng Ký' => $data['fee'], 'Thời Gian' => $data['duration']);
$curriculum = $data['curriculum'];
$totals = array_filter(array(
    array('fa-layer-group', 'Tổng Học Kỳ', $curriculum['semesters']),
    array('fa-book-open', 'Tổng Số Tín Chỉ', $curriculum['credits']),
    array('fa-book', 'Tổng Môn Học', $curriculum['subjects']),
), static function ($total) { return $total[2] !== ''; });
?>
<section class="program-detail-hero fix" style="background:linear-gradient(135deg, #0C1830 0%, #0f2044 60%, #1a1040 100%);padding:80px 0;position:relative;overflow:hidden"><div style="position:absolute;inset:0;pointer-events:none;overflow:hidden"><div style="position:absolute;top:-100px;right:-100px;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle, rgba(226,6,44,0.12) 0%, transparent 70%)"></div>
<div style="position:absolute;bottom:0;left:-80px;width:350px;height:350px;border-radius:50%;background:radial-gradient(circle, rgba(226,6,44,0.07) 0%, transparent 70%)"></div>
<div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);background-size:60px 60px"></div></div>
<div class="container" style="position:relative;z-index:1"><div class="row align-items-center g-4"><div class="col-xl-7 col-lg-6"><div style="padding:0"><nav style="margin-bottom:20px"><ol style="display:flex;align-items:center;gap:8px;list-style:none;padding:0;margin:0"><?php foreach ($crumbs as $url => $label): ?><li><a style="color:rgba(255,255,255,0.55);font-size:13px;text-decoration:none" href="<?= $e($url) ?>"><?= $e($label) ?></a></li>
<?= $chevron ?>
<?php endforeach ?><li style="color:#fff;font-size:13px"><?= $e($title) ?></li></ol></nav><div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap"><span style="display:inline-flex;align-items:center;gap:6px;background:rgba(226,6,44,0.15);border:1px solid rgba(226,6,44,0.35);color:#ff6b8a;border-radius:100px;padding:5px 14px;font-size:13px;font-weight:600"><i class="fa-solid fa-graduation-cap" style="font-size:11px"></i><?= $e($category['label']) ?></span><span style="display:inline-flex;align-items:center;gap:6px;background:<?= $dot ?>1a;border:1px solid <?= $dot ?>55;color:<?= $dot ?>;border-radius:100px;padding:5px 14px;font-size:13px;font-weight:600"><span style="width:6px;height:6px;border-radius:50%;background:<?= $dot ?>;display:inline-block"></span><?= $e($status) ?></span></div>
<h1 style="color:#fff;font-size:clamp(28px, 4vw, 48px);font-weight:800;line-height:1.2;margin-bottom:12px"><?= $e($title) ?></h1>
<p style="color:rgba(255,255,255,0.65);font-size:17px;font-weight:500;margin-bottom:20px"><i class="fa-solid fa-building-columns" style="margin-right:8px;color:#e2062c"></i><?= $e($program['university']) ?></p>
<p style="color:rgba(255,255,255,0.7);font-size:15px;line-height:1.75;margin-bottom:32px;max-width:520px"><?= Site::lines($data['description']) ?></p>
<div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:1px;background:rgba(255,255,255,0.1);border-radius:16px;overflow:hidden;margin-bottom:36px;max-width:580px">
<?php foreach ($facts as $label => $value): if ($value === '') continue; ?>
<div style="background:rgba(255,255,255,0.05);padding:14px 16px;backdrop-filter:blur(4px)"><p style="color:rgba(255,255,255,0.45);font-size:11px;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px"><?= $label ?></p>
<p style="color:<?= $label === 'Học Phí Sau Học Bổng' ? '#4ade80' : '#fff' ?>;font-weight:700;font-size:14px;margin:0"><?= $e($value) ?></p></div>
<?php endforeach; if ($data['brochure'] !== ''): ?>
<div style="background:rgba(74, 222, 128, 0.08);padding:14px 16px;backdrop-filter:blur(4px)"><p style="color:rgba(255,255,255,0.45);font-size:11px;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px">Chương Trình Học</p>
<a <?= Site::href($data['brochure']) ?> style="color:#4ade80;font-weight:700;font-size:14px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;margin:0;transition:color 0.2s ease"><i class="fa-solid fa-file-arrow-down" style="font-size:15px"></i>Tải xuống</a></div>
<?php endif ?>
</div>
<?php if ($data['format'] !== ''): ?><div style="display:flex;align-items:center;gap:10px;margin-bottom:36px"><i class="fa-solid fa-location-dot" style="color:#e2062c"></i><span style="color:rgba(255,255,255,0.75);font-size:14px">Phương thức học tập: <strong style="color:#fff"><?= $e($data['format']) ?></strong></span></div><?php endif ?>
<div style="display:flex;gap:14px;flex-wrap:wrap"><button type="button" style="display:inline-flex;align-items:center;gap:0;padding:6px 6px 6px 24px;border-radius:55px;border:1px solid rgba(255,255,255,0.30);background:rgba(255,255,255,0.10);color:#fff;font-size:15px;font-weight:600;font-family:var(--font-heading);text-decoration:none;text-transform:uppercase;line-height:1;transition:all 0.3s ease;backdrop-filter:blur(6px);cursor:pointer">Đặt Lịch Tư Vấn<span style="width:48px;height:48px;border-radius:50%;background:var(--theme);display:inline-flex;align-items:center;justify-content:center;margin-left:20px"><i class="fa-solid fa-calendar-check" style="color:#fff;font-size:16px"></i></span></button><button type="button" style="display:inline-flex;align-items:center;gap:8px;padding:6px 24px 6px 6px;border-radius:55px;border:1px solid rgba(255,255,255,0.20);color:rgba(255,255,255,0.85);font-size:15px;font-weight:500;font-family:var(--font-heading);text-decoration:none;text-transform:uppercase;line-height:1;transition:all 0.3s ease;cursor:pointer;background:transparent"><span style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.10);display:inline-flex;align-items:center;justify-content:center;margin-right:4px"><i class="fa-solid fa-arrow-down" style="font-size:13px"></i></span>Xem Chương Trình</button></div></div></div>
<?php if ($program['image'] !== ''): ?><div class="col-xl-5 col-lg-6 d-none d-lg-block"><div style="height:450px;border-radius:24px;overflow:hidden;position:relative;box-shadow:0 20px 50px rgba(0,0,0,0.35);border:1px solid rgba(255,255,255,0.12)"><img src="<?= $e($program['image']) ?>" alt="<?= $e($title) ?>" style="width:100%;height:100%;object-fit:cover"></div></div><?php endif ?></div></div></section>

<section id="program-overview" class="fix" style="background:#f8fafc;padding:80px 0"><div class="container"><div class="section-title text-center" style="margin-bottom:56px"><h2>Tổng Quan Chương Trình</h2>
<p style="max-width:680px;margin:16px auto 0;color:#64748b;font-size:16px;line-height:1.75"><?= Site::lines($data['overview']) ?></p></div>
<?php if ($data['highlights']): ?><div class="row g-4" style="margin-bottom:56px">
<?php foreach ($data['highlights'] as $index => $item): ?>
<div class="col-md-6 col-xl-4"><div class="wow fadeInUp" data-wow-delay="<?= $index / 10 ?>s" style="background:#fff;border-radius:16px;padding:28px 24px;height:100%;border:1px solid #e2e8f0;transition:transform 0.3s ease, box-shadow 0.3s ease;cursor:default"><div style="width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg, rgba(226,6,44,0.10), rgba(226,6,44,0.04));display:flex;align-items:center;justify-content:center;margin-bottom:18px;border:1px solid rgba(226,6,44,0.15)"><i class="<?= $e($item['icon']) ?>" style="color:#e2062c;font-size:20px"></i></div>
<h5 style="font-weight:700;margin-bottom:10px;font-size:16px;color:#0C1830"><?= $e($item['title']) ?></h5>
<p style="color:#64748b;font-size:14px;line-height:1.7;margin:0"><?= Site::lines($item['text']) ?></p></div></div>
<?php endforeach ?>
</div><?php endif ?>
<div class="row g-4">
<?php foreach ($data['blocks'] as $index => $block):
    $dark = $block['theme'] === 'dark';
    $box = $dark ? 'background:linear-gradient(135deg, #0C1830 0%, #0f2044 100%);border-radius:20px;padding:36px 32px;border:1px solid rgba(255,255,255,0.08);box-shadow:0 10px 30px rgba(12,24,48,0.25)'
        : 'background:#fff;border-radius:20px;padding:36px 32px;border:1px solid #e2e8f0;box-shadow:0 4px 20px rgba(0,0,0,0.03)';
    $accent = $dark ? '#ff6b8a' : '#e2062c'; ?>
<div class="col-lg-6"><div class="wow fadeInUp" data-wow-delay="<?= $index / 10 ?>s" style="<?= $box ?>;height:100%;display:flex;flex-direction:column;transition:transform 0.3s ease, box-shadow 0.3s ease"><div style="display:flex;align-items:center;gap:14px;margin-bottom:24px"><div style="width:46px;height:46px;border-radius:12px;background:rgba(226,6,44,<?= $dark ? '0.20' : '0.08' ?>);display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid <?= $dark ? 'rgba(255,107,138,0.2)' : 'rgba(226,6,44,0.12)' ?>"><i class="<?= $e($block['icon']) ?>" style="color:<?= $accent ?>;font-size:18px"></i></div>
<h4 style="margin:0;font-weight:700;font-size:18px;color:<?= $dark ? '#fff' : '#0C1830' ?>;letter-spacing:-0.01em"><?= $e($block['title']) ?></h4></div>
<ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:14px;flex-grow:1"><?php foreach ($block['items'] as $item): ?><li style="display:flex;align-items:flex-start;gap:12px"><span style="flex-shrink:0;width:22px;height:22px;border-radius:50%;background:rgba(226,6,44,<?= $dark ? '0.25' : '0.10' ?>);display:flex;align-items:center;justify-content:center;margin-top:2px"><i class="fa-solid fa-check" style="color:<?= $accent ?>;font-size:10px"></i></span><span style="color:<?= $dark ? 'rgba(255,255,255,0.85)' : '#475569' ?>;font-size:14px;line-height:1.65"><?= Site::lines($item) ?></span></li>
<?php endforeach ?></ul></div></div>
<?php endforeach ?>
</div></div></section>

<?php if ($curriculum['items']): ?>
<section id="program-curriculum" class="fix" style="background:#fff;padding:80px 0"><div class="container"><div class="row align-items-start g-5"><div class="col-lg-4"><div style="position:sticky;top:100px"><span class="sub-title-2 wow fadeInUp" style="display:block;margin-bottom:14px">Lộ Trình Học</span><h2 style="margin-bottom:16px"><?= $e($curriculum['heading']) ?></h2>
<p style="color:#64748b;font-size:15px;line-height:1.75;margin-bottom:32px"><?= Site::lines($curriculum['text']) ?></p>
<?php if ($totals): ?><div style="background:linear-gradient(135deg, #0C1830, #0f2044);border-radius:20px;padding:28px 24px;display:flex;flex-direction:column;gap:20px"><?php foreach (array_values($totals) as $index => list($icon, $label, $value)): ?><?= $index ? '<div style="height:1px;background:rgba(255,255,255,0.08)"></div>' : '' ?>
<div style="display:flex;align-items:center;gap:14px"><div style="width:42px;height:42px;border-radius:12px;background:rgba(226,6,44,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fa-solid <?= $icon ?>" style="color:#ff6b8a"></i></div>
<div><p style="color:rgba(255,255,255,0.5);font-size:12px;margin:0 0 2px;text-transform:uppercase;letter-spacing:0.06em"><?= $label ?></p>
<p style="color:#fff;font-weight:700;font-size:18px;margin:0"><?= $e($value) ?></p></div></div>
<?php endforeach ?></div><?php endif ?></div></div>
<div class="col-lg-8"><div style="display:flex;flex-direction:column;gap:12px" data-acc-group="inline">
<?php foreach ($curriculum['items'] as $index => $semester): $open = $index === 0; ?>
<div style="border-radius:16px;border:1px solid;border-color:<?= $open ? 'rgba(226,6,44,0.25)' : '#e2e8f0' ?>;overflow:hidden;transition:border-color 0.25s ease" data-acc-item=""><button type="button" style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:18px 24px;background:<?= $open ? 'rgba(226,6,44,0.04)' : '#fff' ?>;border:none;cursor:pointer;transition:background 0.25s ease" data-acc=""><div style="display:flex;align-items:center;gap:14px"><span style="width:34px;height:34px;border-radius:10px;background:<?= $open ? '#e2062c' : '#f1f5f9' ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background 0.25s ease"><span style="color:<?= $open ? '#fff' : '#64748b' ?>;font-size:12px;font-weight:700;transition:color 0.25s ease"><?= sprintf('%02d', $index + 1) ?></span></span><div style="text-align:left"><p style="margin:0;font-weight:700;font-size:15px;color:#0C1830"><?= $e($semester['title']) ?></p>
<p style="margin:0;font-size:12px;color:#94a3b8"><?= $e($semester['subtitle']) ?></p></div></div>
<i class="fa-solid fa-chevron-<?= $open ? 'up' : 'down' ?>" style="color:<?= $open ? '#e2062c' : '#94a3b8' ?>;font-size:13px;transition:color 0.25s ease"></i></button><div style="padding:0 24px 20px;background:rgba(226,6,44,0.02)"<?= $open ? '' : ' hidden=""' ?>><div style="height:1px;background:#e2e8f0;margin-bottom:16px"></div>
<div style="display:flex;flex-direction:column;gap:8px">
<?php foreach ($semester['subjects'] as $subject): $mark = $subject['highlight']; ?>
<div style="display:flex;align-items:center;justify-content:space-between;<?= $mark ? 'padding:14px 18px;background:linear-gradient(135deg, rgba(226,6,44,0.06) 0%, #fff 100%);border-radius:12px;border:1px solid rgba(226,6,44,0.35);box-shadow:0 4px 16px rgba(226,6,44,0.08)' : 'padding:12px 16px;background:#fff;border-radius:12px;border:1px solid #f1f5f9;box-shadow:none' ?>;transition:all 0.25s ease"><div style="display:flex;align-items:center;gap:12px"><i class="fa-solid <?= $mark ? 'fa-award' : 'fa-book-open-reader' ?>" style="color:<?= $mark ? '#e2062c;font-size:16px' : '#94a3b8;font-size:13px' ?>"></i><span style="color:<?= $mark ? '#0C1830;font-size:14px;font-weight:700' : '#334155;font-size:14px;font-weight:500' ?>"><?= $e($subject['name']) ?></span></div>
<div style="display:flex;align-items:center;gap:8px;flex-shrink:0"><?php if ($subject['badge'] !== ''): ?><span style="font-size:11px;color:#e2062c;font-weight:700;background:rgba(226,6,44,0.08);border-radius:100px;padding:2px 10px"><?= $e($subject['badge']) ?></span><?php endif ?><?php if ($subject['credits'] !== ''): ?><span style="font-size:12px;color:<?= $mark ? '#e2062c;font-weight:700' : '#94a3b8;font-weight:500' ?>"><?= $e($subject['credits']) ?> TC</span><?php endif ?></div></div>
<?php endforeach ?>
</div></div></div>
<?php endforeach ?>
</div></div></div></div></section>
<?php endif ?>

<?php if ($data['advisors']): ?>
<section class="fix" style="background:#f8fafc;padding:80px 0"><div class="container"><div class="section-title text-center" style="margin-bottom:52px"><span class="sub-title-2 wow fadeInUp">Hỗ Trợ Chuyên Nghiệp</span><h2>Đội Ngũ Tư Vấn</h2></div>
<div class="row g-4 justify-content-center">
<?php foreach ($data['advisors'] as $index => $advisor): ?>
<div class="col-sm-6 col-lg-4 col-xl-3"><div class="wow fadeInUp" data-wow-delay="<?= $index / 10 ?>s" style="background:#fff;border-radius:20px;padding:32px 24px;text-align:center;border:1px solid #e2e8f0;transition:all 0.3s ease"><?php if ($advisor['image'] !== ''): ?><div style="width:88px;height:88px;border-radius:50%;margin:0 auto 18px;overflow:hidden;border:3px solid rgba(226,6,44,0.15);position:relative"><img src="<?= $e($advisor['image']) ?>" alt="<?= $e($advisor['name']) ?>" style="width:100%;height:100%;object-fit:cover"></div><?php endif ?>
<h5 style="font-weight:700;font-size:16px;color:#0C1830;margin-bottom:6px"><?= $e($advisor['name']) ?></h5>
<p style="color:#e2062c;font-size:13px;font-weight:600;margin-bottom:20px"><?= $e($advisor['title']) ?></p>
<div style="height:1px;background:#f1f5f9;margin-bottom:16px"></div>
<div style="display:flex;flex-direction:column;gap:8px"><?php if ($advisor['phone'] !== ''): ?><a href="<?= $e(Site::tel($advisor['phone'])) ?>" style="display:flex;align-items:center;justify-content:center;gap:8px;color:#475569;font-size:14px;text-decoration:none;padding:8px 12px;border-radius:8px;background:#f8fafc;transition:all 0.2s ease"><i class="fa-solid fa-phone" style="font-size:13px"></i><?= $e($advisor['phone']) ?></a><?php endif ?>
<?php if ($advisor['email'] !== ''): ?><a href="mailto:<?= $e($advisor['email']) ?>" style="display:flex;align-items:center;justify-content:center;gap:8px;color:#475569;font-size:13px;text-decoration:none;padding:8px 12px;border-radius:8px;background:#f8fafc;transition:all 0.2s ease;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><i class="fa-solid fa-envelope" style="font-size:13px"></i><?= $e($advisor['email']) ?></a><?php endif ?></div></div></div>
<?php endforeach ?>
</div></div></section>
<?php endif ?>

<?php if ($data['faq']): ?>
<section class="fix" style="background:#fff;padding:80px 0"><div class="container"><div class="row align-items-center g-5"><div class="col-lg-4"><div style="position:sticky;top:100px"><span class="sub-title-2 wow fadeInUp" style="display:block;margin-bottom:14px">Giải Đáp Thắc Mắc</span><h2 style="margin-bottom:20px">Câu Hỏi Thường Gặp</h2>
<p style="color:#64748b;font-size:15px;line-height:1.75;margin-bottom:28px">Không tìm thấy câu trả lời? Hãy liên hệ với đội ngũ tư vấn của chúng tôi để được hỗ trợ trực tiếp.</p>
<a href="/contact" style="display:inline-flex;align-items:center;gap:14px;padding:6px 24px 6px 6px;border-radius:55px;background:var(--theme);color:#fff;font-size:14px;font-weight:600;font-family:var(--font-heading);text-decoration:none;text-transform:uppercase;transition:all 0.3s ease;overflow:hidden;box-shadow:0 8px 20px rgba(173,63,50,0.22)"><span style="width:44px;height:44px;border-radius:50%;background:#fff;color:var(--theme);display:inline-flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fa-solid fa-headset" style="font-size:18px;margin:0;padding:0"></i></span>Liên Hệ Ngay</a></div></div>
<div class="col-lg-8"><div style="display:flex;flex-direction:column;gap:10px" data-acc-group="inline">
<?php foreach ($data['faq'] as $index => $item): $open = $index === 0; ?>
<div style="border-radius:16px;border:1px solid <?= $open ? 'rgba(226, 6, 44, 0.25)' : 'rgb(226, 232, 240)' ?>;overflow:hidden;transition:border-color 0.25s" data-acc-item=""><button type="button" style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:20px 24px;background:<?= $open ? 'rgba(226, 6, 44, 0.03)' : '#fff' ?>;border:none;cursor:pointer;text-align:left;transition:background 0.25s" data-acc=""><div style="display:flex;align-items:center;gap:14px"><span style="width:30px;height:30px;border-radius:8px;background:<?= $open ? 'rgb(226, 6, 44)' : 'rgb(241, 245, 249)' ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background 0.25s;font-size:11px;font-weight:700;color:<?= $open ? '#fff' : 'rgb(148, 163, 184)' ?>"><?= sprintf('%02d', $index + 1) ?></span><span style="font-weight:600;font-size:15px;color:#0C1830"><?= $e($item['title']) ?></span></div>
<i class="fa-solid fa-<?= $open ? 'minus' : 'plus' ?>" style="color:<?= $open ? 'rgb(226, 6, 44)' : 'rgb(148, 163, 184)' ?>;font-size:14px;flex-shrink:0;transition:color 0.25s"></i></button><div style="padding:0 24px 22px;background:rgba(226, 6, 44, 0.02)"<?= $open ? '' : ' hidden=""' ?>><div style="height:1px;background:rgb(241, 245, 249);margin-bottom:16px"></div>
<p style="color:rgb(71, 85, 105);font-size:14px;line-height:1.75;margin:0;padding-left:44px"><?= Site::lines($item['text']) ?></p></div></div>
<?php endforeach ?>
</div></div></div></div></section>
<?php endif ?>
