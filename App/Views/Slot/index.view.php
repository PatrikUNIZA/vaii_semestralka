<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Slot[] $slots */
?>

<div class="main-container container">
    <section class="page-title">
        <h2>Termíny predmetov</h2>
        <p>Zoznam termínov uložených v databáze.</p>
    </section>

    <p>
        <a href="<?= $link->url('slot.add') ?>" class="btn">+ Pridať termín</a>
    </p>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Predmet</th>
                    <th>Deň</th>
                    <th>Od</th>
                    <th>Do</th>
                    <th>Miestnosť</th>
                    <th>Typ</th>
                    <th>Akcie</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($slots as $slot) : ?>
                    <tr>
                        <td><?= e($slot->getCourse()->getName()) ?></td>
                        <td><?= e($slot->getDayName()) ?></td>
                        <td><?= e($slot->getStartTime()) ?></td>
                        <td><?= e($slot->getEndTime()) ?></td>
                        <td><?= e($slot->getRoom()) ?></td>
                        <td><?= e($slot->getTypeName()) ?></td>
                        <td class="actions">
                            <a href="<?= $link->url('slot.edit', ['id' => $slot->getId()]) ?>" class="btn btn-sm">Upraviť</a>
                            <form method="post" action="<?= $link->url('slot.delete') ?>">
                                <input type="hidden" name="id" value="<?= $slot->getId() ?>">
                                <button type="submit" class="btn btn-secondary btn-sm">Vymazať</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
