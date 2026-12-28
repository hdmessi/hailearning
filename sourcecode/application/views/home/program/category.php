<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $page @var array $category @var array $programs */
$e = array('HTML', 'chars');
$hero = $page['category_hero'];
$why = $page['why'];
$labels = Kohana::$config->load('content')->get('program_status');
$colors = array('open' => array('22,163,74', '#15803d', '#16a34a'), 'coming_soon' => array('217,119,6', '#b45309', '#d97706'), 'closed' => array('107,114,128', '#4b5563', '#6b7280'));
$total = count($programs);
$counts = array_count_values(array_column($programs, 'status'));
$tab = static function ($id, $label, $count, $active) use ($e) { ?>
<button id="filter-tab-<?= $id ?>" style="display:flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;border:none;cursor:pointer;font-family:var(--font-heading);font-size:13px;font-weight:<?= $active ? 700 : 500 ?>;background:<?= $active ? 'var(--theme)' : 'transparent' ?>;color:<?= $active ? '#fff' : 'var(--text)' ?>;transition:all 0.22s ease;white-space:nowrap"><?= $e($label) ?><span style="min-width:20px;height:20px;border-radius:10px;padding:0 5px;background:<?= $active ? 'rgba(255,255,255,0.22)' : 'var(--bg)' ?>;color:<?= $active ? '#fff' : 'var(--text)' ?>;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center"><?= (int) $count ?></span></button>
<?php };
$fact = static function ($label, $value, $highlight = false) use ($e) { if ($value === '') return; ?>
<div><span style="display:block;color:<?= $highlight ? '#16a34a' : '#9ca3af' ?>;font-size:10px;text-transform:uppercase;letter-spacing:0.06em;font-family:var(--font-heading);font-weight:<?= $highlight ? 700 : 500 ?>;margin-bottom:3px"><?= $label ?></span><span style="display:flex;align-items:center;gap:5px;color:<?= $highlight ? '#15803d' : '#374151' ?>;font-size:13px;font-weight:600;font-family:var(--font-body);line-height:1.3"><?= $e($value) ?></span></div>
<?php };
?>
<section class="fix" style="background:var(--theme-2);padding:80px 0 64px;position:relative;overflow:hidden;text-align:center"><div style="position:absolute;inset:0;pointer-events:none;background-image:linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);background-size:64px 64px"></div>
<div style="position:absolute;top:-120px;right:-80px;width:480px;height:480px;border-radius:50%;pointer-events:none;background:radial-gradient(circle, rgba(173,63,50,0.18) 0%, transparent 65%)"></div>
<div style="position:absolute;bottom:-80px;left:-60px;width:320px;height:320px;border-radius:50%;pointer-events:none;background:radial-gradient(circle, rgba(173,63,50,0.10) 0%, transparent 65%)"></div>
<div class="container" style="position:relative;z-index:1"><div style="max-width:880px;margin:0 auto"><?php if ($hero['badge'] !== ''): ?><div style="margin-bottom:28px"><span style="display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(173,63,50,0.45);background:rgba(173,63,50,0.12);color:#e8a090;border-radius:100px;padding:6px 20px;font-size:12px;font-weight:600;font-family:var(--font-heading);letter-spacing:0.08em;text-transform:uppercase"><span style="width:6px;height:6px;border-radius:50%;background:#e8a090;display:inline-block"></span><?= $e($hero['badge']) ?></span></div><?php endif ?>
<h1 style="color:#fff;font-size:clamp(32px, 5.5vw, 58px);font-weight:700;line-height:1.15;font-family:var(--font-heading);margin-bottom:24px;white-space:pre-line"><?= $e(str_replace('{ten}', $category['label'], $hero['title'])) ?></h1>
<p style="color:rgba(255,255,255,0.60);font-size:clamp(15px, 1.8vw, 17px);line-height:1.8;font-family:var(--font-body);margin-bottom:44px;max-width:560px;margin:0 auto 44px"><?= Site::lines($hero['text']) ?></p>
<?php if ($hero['button']['label'] !== ''): ?><div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap"><a style="display:inline-flex;align-items:center;gap:10px;padding:6px 24px 6px 6px;border-radius:55px;border:1px solid rgba(255,255,255,0.30);background:rgba(255,255,255,0.10);color:#fff;font-size:16px;font-weight:500;font-family:var(--font-heading);text-decoration:none;text-transform:uppercase;transition:all 0.3s ease;line-height:1;backdrop-filter:blur(6px)" <?= Site::href($hero['button']['href']) ?>><span style="width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,0.10);display:inline-flex;align-items:center;justify-content:center"><i class="fa-regular fa-calendar" style="font-size:18px"></i></span><?= $e($hero['button']['label']) ?></a></div><?php endif ?></div></div></section>

<div id="program-list"><section class="fix" style="background:var(--bg);font-family:var(--font-body);padding:60px 0 72px"><div class="container"><div style="margin-bottom:28px"><span class="sub-title-2 wow fadeInUp" style="display:block;margin-bottom:10px">Danh Sách Chương Trình</span><div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px"><h2 style="font-family:var(--font-heading);margin:0;font-size:clamp(22px, 3vw, 32px);color:var(--theme-2)">Chương trình <?= $e($category['label']) ?></h2>
<span style="display:inline-flex;align-items:center;gap:8px;background:rgba(21,56,136,0.07);border:1px solid rgba(21,56,136,0.18);color:#153888;border-radius:100px;padding:6px 18px;font-size:13px;font-family:var(--font-heading);font-weight:600;white-space:nowrap"><i class="fa-solid fa-layer-group" style="font-size:11px"></i><?= $total ?> chương trình</span></div></div>
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:22px"><div style="display:flex;gap:6px;flex-wrap:wrap;background:#fff;border-radius:12px;border:1px solid var(--border-2);padding:5px;box-shadow:0 1px 4px rgba(0,0,0,0.04)"><?php
    $tab('all', 'Tất cả', $total, true);
    foreach ($labels as $id => $label) $tab($id, $label, $counts[$id] ?? 0, false); ?></div>
<div style="position:relative;flex-shrink:0"><i class="fa-solid fa-magnifying-glass" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--border);font-size:13px;pointer-events:none"></i><input id="program-search" type="text" placeholder="Tìm tên trường, ngành học..." style="padding-left:40px;padding-right:16px;height:46px;border-radius:10px;border:1px solid var(--border-2);outline:none;font-family:var(--font-body);font-size:14px;color:var(--theme-2);width:230px;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.04);transition:border-color 0.2s, box-shadow 0.2s" value=""></div></div>
<?php if ($programs): ?>
<div class="row g-4" style="margin-bottom:36px">
<?php foreach ($programs as $index => $program): $data = $program['data']; list($rgb, $dark, $dot) = $colors[$program['status']]; ?>
<div class="col-sm-6 col-xl-3 wow fadeInUp" data-wow-delay="<?= $index % 4 / 10 ?>s"><article class="program-card" style="background:#fff;border-radius:16px;border:1px solid #e5e7eb;overflow:hidden;height:100%;display:flex;flex-direction:column;box-shadow:0 1px 4px rgba(0,0,0,0.04);transition:transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease"><div class="card-accent-bar" style="height:4px;background:linear-gradient(90deg, var(--theme) 0%, #153888 100%);opacity:0;transition:opacity 0.28s ease"></div>
<div style="padding:20px 20px 22px;flex:1;display:flex;flex-direction:column"><div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:16px"><div style="width:44px;height:44px;border-radius:10px;background:#f3f4f6;border:1px solid #e5e7eb;display:flex;align-items:center;justify-content:center;flex-shrink:0"><?php if ($program['logo'] !== ''): ?><img src="<?= $e($program['logo']) ?>" alt="<?= $e($program['university']) ?>" style="width:28px;height:28px;object-fit:contain"><?php endif ?></div>
<span style="display:inline-flex;align-items:center;gap:5px;background:rgba(<?= $rgb ?>,0.08);border:1px solid rgba(<?= $rgb ?>,0.25);color:<?= $dark ?>;border-radius:100px;padding:4px 10px;font-size:11px;font-weight:600;font-family:var(--font-heading);white-space:nowrap"><span style="width:5px;height:5px;border-radius:50%;background:<?= $dot ?>;display:inline-block;flex-shrink:0"></span><?= $e($labels[$program['status']]) ?></span></div>
<h5 class="card-title" style="font-family:var(--font-heading);font-weight:700;font-size:15px;color:#111827;margin-bottom:4px;line-height:1.4;transition:color 0.28s ease"><?= $e($program['title']) ?></h5>
<p style="color:#6b7280;font-size:13px;font-weight:400;margin-bottom:16px;font-family:var(--font-body);display:flex;align-items:center;gap:5px"><i class="fa-solid fa-building-columns" style="font-size:11px;color:#9ca3af;flex-shrink:0"></i><?= $e($program['university']) ?></p>
<div style="height:1px;background:#f3f4f6;margin-bottom:16px"></div>
<div style="display:grid;grid-template-columns:1fr 1fr;row-gap:12px;column-gap:8px;margin-bottom:20px"><?php
    $fact('Quốc Gia', $data['country']);
    $fact('Học Phí Gốc', $data['tuition']);
    $fact('Học Phí Sau Học Bổng', $data['discounted'], true);
    $fact('Phí Đăng Ký', $data['fee']);
    $fact('Thời Gian', $data['duration']);
    $fact('Chương Trình Học', $data['brochure'] === '' ? '' : 'Tải xuống'); ?></div>
<div style="flex:1"></div>
<div style="height:1px;background:#f3f4f6;margin-bottom:14px"></div>
<div style="display:flex;align-items:center;justify-content:space-between;gap:12px"><?php if ($data['brochure'] !== ''): ?><a <?= Site::href($data['brochure']) ?> style="display:inline-flex;align-items:center;gap:5px;color:#ad3f32;font-size:13px;font-weight:600;font-family:var(--font-heading);text-decoration:none;transition:color 0.28s ease">Chương Trình Học<i class="fa-solid fa-arrow-right" style="font-size:11px"></i></a><?php endif ?>
<a class="card-cta" style="display:inline-flex;align-items:center;gap:6px;color:#6b7280;font-size:13px;font-weight:600;font-family:var(--font-heading);text-decoration:none;transition:color 0.28s ease" href="<?= $e('/program/' . $category['slug'] . '/detail/' . $program['alias']) ?>">Xem chi tiết<i class="fa-solid fa-arrow-right" style="font-size:11px"></i></a></div></div></article></div>
<?php endforeach ?>
</div>
<?php else: ?>
<div style="text-align:center;padding:64px 0;background:#fff;border-radius:20px;border:1px dashed var(--border-2);margin-bottom:36px"><div style="width:72px;height:72px;border-radius:50%;background:rgba(21,56,136,0.07);border:1px solid rgba(21,56,136,0.18);display:flex;align-items:center;justify-content:center;margin:0 auto 20px"><i class="fa-solid fa-magnifying-glass" style="font-size:28px;color:#153888"></i></div>
<h5 style="font-family:var(--font-heading);color:var(--theme-2);margin-bottom:8px">Không tìm thấy kết quả</h5>
<p style="color:var(--text);font-size:14px;font-family:var(--font-body)">Chương trình đang được cập nhật.</p></div>
<?php endif ?>
<div class="flex justify-center"><a class="theme-btn" href="/program">Khám phá chương trình <i class="fa-solid fa-arrow-right"></i></a></div></div></section></div>

<section class="section-padding fix section-bg-1" style="font-family:var(--font-body)"><div class="container"><div class="section-title text-center"><span class="sub-title-2 wow fadeInUp"><?= $e($why['subheading']) ?></span><h2 class="split-text-right split-text-in-right"><?= $e($why['heading']) ?></h2>
<p style="max-width:540px;margin:16px auto 0;color:var(--text);font-size:15px;line-height:1.78;font-family:var(--font-body)"><?= Site::lines($why['text']) ?></p></div>
<div class="row g-4 justify-content-center" style="margin-top:52px">
<?php foreach ($why['items'] as $index => $item): ?>
<div class="col-md-6 col-lg-4"><div class="wow fadeInUp" data-wow-delay="<?= $index * 0.12 ?>s" style="background:#fff;border-radius:20px;padding:36px 28px;text-align:center;border:1px solid var(--border-2);height:100%;transition:transform 0.28s ease, box-shadow 0.28s ease"><div style="width:68px;height:68px;border-radius:50%;background:var(--bg);border:1px solid var(--border-2);display:flex;align-items:center;justify-content:center;margin:0 auto 24px"><i class="<?= $e($item['icon']) ?>" style="color:var(--theme);font-size:26px"></i></div>
<h5 style="font-family:var(--font-heading);font-weight:700;font-size:17px;color:var(--theme-2);margin-bottom:12px"><?= $e($item['title']) ?></h5>
<p style="color:var(--text);font-size:14px;line-height:1.78;margin:0"><?= Site::lines($item['text']) ?></p></div></div>
<?php endforeach ?>
</div></div></section>
