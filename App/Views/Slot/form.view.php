<?php

use App\Models\Slot;

/** @var \Framework\Support\LinkGenerator $link */
/** @var Slot $slot */
/** @var \App\Models\Course[] $courses */
?>

<div class="main-container container">
    <section class="page-title">
        <?php if ($slot->getId()) : ?>
            <h2>Úprava termínu</h2>
        <?php else : ?>
            <h2>Nový termín</h2>
        <?php endif; ?>
    </section>

    <form method="post" action="<?= $link->url('slot.save') ?>" class="form">
        <input type="hidden" name="id" value="<?= $slot->getId() ?>">

        <label for="courseId">Predmet</label>
        <select id="courseId" name="courseId" required>
            <?php foreach ($courses as $course) : ?>
                <option value="<?= $course->getId() ?>" <?= $course->getId() == $slot->getCourseId() ? 'selected' : '' ?>><?= e($course->getName()) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="day">Deň</label>
        <select id="day" name="day" required>
            <?php foreach (Slot::DAYS as $number => $name) : ?>
                <option value="<?= $number ?>" <?= $number === $slot->getDay() ? 'selected' : '' ?>><?= $name ?></option>
            <?php endforeach; ?>
        </select>

        <label for="startTime">Od</label>
        <input type="time" id="startTime" name="startTime" value="<?= e($slot->getStartTime()) ?>" required>

        <label for="endTime">Do</label>
        <input type="time" id="endTime" name="endTime" value="<?= e($slot->getEndTime()) ?>" required>

        <label for="room">Miestnosť</label>
        <input type="text" id="room" name="room" value="<?= e($slot->getRoom()) ?>" required>

        <label for="type">Typ</label>
        <select id="type" name="type" required>
            <?php foreach (Slot::TYPES as $number => $name) : ?>
                <option value="<?= $number ?>" <?= $number === $slot->getType() ? 'selected' : '' ?>><?= $name ?></option>
            <?php endforeach; ?>
        </select>

        <div class="form-actions">
            <button type="submit" class="btn">Uložiť</button>
            <a href="<?= $link->url('slot.index') ?>" class="btn btn-secondary">Späť</a>
        </div>
    </form>
</div>
