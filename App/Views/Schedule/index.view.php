<?php

use App\Models\Slot;

/** @var \Framework\Support\LinkGenerator $link */
/** @var Slot[] $slots */

$dayShort = ['PO', 'UT', 'ST', 'ŠT', 'PI'];
?>

<div class="schedule-editor-container" id="schedule-editor">
    <section class="schedule-section">
        <div class="section-header">
            <h2>Úprava Rozvrhu</h2>
            <div class="schedule-actions">
                <button type="button" class="btn btn-sm" id="schedule-save">Uložiť rozvrh</button>
                <button type="button" class="btn btn-secondary btn-sm" id="schedule-reset">Resetovať</button>
            </div>
        </div>

        <div class="schedule-info">
            <span id="schedule-unsaved"></span>
            <span id="schedule-status" class="schedule-status"></span>
        </div>

        <div class="schedule-table-wrapper">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th class="time-col-label">Deň</th>
                        <?php for ($hour = 6; $hour <= 19; $hour++) : ?>
                            <th><?= $hour ?>:00</th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody id="schedule-body">
                    <?php foreach ($dayShort as $day => $label) : ?>
                        <tr data-day="<?= $day ?>">
                            <td class="day-label"><?= $label ?></td>
                            <?php for ($hour = 6; $hour <= 19; $hour++) : ?>
                                <td>&nbsp;</td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="sidebar-section">
        <div class="sidebar-header">
            <h3>Dostupné termíny</h3>
            <input type="text" class="search-input" id="slot-search" placeholder="Vyhľadať predmet, kód, miestnosť...">
            <div class="filters">
                <select id="filter-day" class="filter-select">
                    <option value="">Všetky dni</option>
                    <?php foreach (Slot::DAYS as $number => $name) : ?>
                        <option value="<?= $number ?>"><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="filter-type" class="filter-select">
                    <option value="">Všetky typy</option>
                    <?php foreach (Slot::TYPES as $number => $name) : ?>
                        <option value="<?= $number ?>"><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
                <label>
                    <input type="checkbox" id="filter-hide-conflicts"> Skryť kolidujúce
                </label>
            </div>
            <span id="slot-count" class="slot-count"></span>
        </div>

        <div class="available-courses-list" id="slot-list">
            <?php foreach ($slots as $slot) : ?>
                <?php $course = $slot->getCourse(); ?>
                <article class="course-card"
                         data-id="<?= $slot->getId() ?>"
                         data-course-id="<?= $course->getId() ?>"
                         data-name="<?= e($course->getName()) ?>"
                         data-code="<?= e($course->getCode()) ?>"
                         data-day="<?= $slot->getDay() ?>"
                         data-day-name="<?= e($slot->getDayName()) ?>"
                         data-start="<?= e($slot->getStartTime()) ?>"
                         data-end="<?= e($slot->getEndTime()) ?>"
                         data-room="<?= e($slot->getRoom()) ?>"
                         data-type="<?= $slot->getType() ?>"
                         data-type-name="<?= e($slot->getTypeName()) ?>">
                    <h4><?= e($course->getName()) ?> <small>(<?= e($course->getCode()) ?>)</small></h4>
                    <p class="course-desc"><?= e($slot->getTypeName()) ?></p>
                    <div class="course-meta">
                        <span class="badge"><?= e($slot->getDayName()) ?> <?= e(substr($slot->getStartTime(), 0, 5)) ?> - <?= e(substr($slot->getEndTime(), 0, 5)) ?></span>
                        <span class="location">Miestnosť <?= e($slot->getRoom()) ?></span>
                    </div>
                    <p class="conflict-note"></p>
                    <button type="button" class="btn btn-block btn-sm slot-toggle">+ Pridať do rozvrhu</button>
                </article>
            <?php endforeach; ?>
        </div>
        <p id="slot-empty" class="slot-empty" hidden>Žiadny termín nevyhovuje filtru.</p>
    </aside>
</div>

<script src="<?= $link->asset('js/utils.js') ?>"></script>
<script src="<?= $link->asset('js/schedule.js') ?>"></script>
