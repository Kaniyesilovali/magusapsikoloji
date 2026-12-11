<?php
/** Cetveldeki izin zemini — hafta takvimi ve "Bugün" cetveli paylaşır.
 *  İzin randevuyu engellemez, yalnız uyarır; bu yüzden kutu değil zemin:
 *  randevular üstünde durur ve tıklanabilir kalır. Gerekçeyi yalnız izin
 *  sahibi ve müsaitliği yöneten görür (bkz. Scheduling::timeOffByDay). */
/** @var array $band @var array $actor */

$offWho   = (int) $band['therapist_id'] === (int) $actor['id'] ? '' : (string) $band['therapist_name'];
$offTitle = implode(' · ', array_filter(['İzin', $band['label'], $offWho, (string) ($band['reason'] ?? '')], 'strlen'));
?>
<div class="rail-off is-under at-<?= (int) $band['at'] ?> dur-<?= (int) $band['dur'] ?> lane-<?= (int) $band['lane'] ?>-<?= (int) $band['lanes'] ?>"
     title="<?= e($offTitle) ?>">
  <span class="block truncate">İzin<?= $offWho !== '' ? ' · ' . e($offWho) : '' ?></span>
  <span class="rail-off-time num block truncate"><?= e($band['reason'] ?? $band['label']) ?></span>
</div>
