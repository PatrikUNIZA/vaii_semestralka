const FIRST_HOUR = 6;
const HOUR_COUNT = 14;
const COLORS = ["blue", "yellow", "green", "purple", "red"];

class TimeSlot {
    constructor(card) {
        const data = card.dataset;
        this.id = Number(data.id);
        this.courseId = Number(data.courseId);
        this.name = data.name;
        this.code = data.code;
        this.day = Number(data.day);
        this.dayName = data.dayName;
        this.start = toMinutes(data.start);
        this.end = toMinutes(data.end);
        this.room = data.room;
        this.type = Number(data.type);
        this.typeName = data.typeName;
    }

    color() {
        return COLORS[this.courseId % COLORS.length];
    }

    startColumn() {
        return Math.max(0, Math.floor(this.start / 60) - FIRST_HOUR);
    }

    endColumn() {
        return Math.min(HOUR_COUNT, Math.ceil(this.end / 60) - FIRST_HOUR);
    }

    timeLabel() {
        return `${formatMinutes(this.start)} - ${formatMinutes(this.end)}`;
    }

    overlaps(other) {
        return this.day === other.day &&
            this.start < other.end &&
            other.start < this.end;
    }

    matches(text) {
        for (const e of [this.name, this.code, this.room, this.typeName]) {
            if (e.toLowerCase().includes(text.toLowerCase())) {
                return true;
            }
        }

        return false;
    }
}

class Schedule {
    constructor() {
        this.slots = new Map();
    }

    has(slot) {
        return this.slots.has(slot.id);
    }

    findConflict(slot) {
        for (const existing of this.slots.values()) {
            if (existing.overlaps(slot)) {
                return existing;
            }
        }

        return null;
    }

    add(slot) {
        this.slots.set(slot.id, slot);
    }

    remove(slot) {
        this.slots.delete(slot.id);
    }

    clear() {
        this.slots.clear();
    }

    forDay(day) {
        return [...this.slots.values()]
            .filter((slot) => slot.day === day)
            .sort((a, b) => a.start - b.start);
    }

    ids() {
        return [...this.slots.keys()].sort((a, b) => a - b);
    }
}

class ScheduleStorage {
    constructor(key) {
        this.key = key;
    }

    load() {
        return JSON.parse(localStorage.getItem(this.key)) ?? [];
    }

    save(ids) {
        localStorage.setItem(this.key, JSON.stringify(ids));
    }
}

class ScheduleGrid {
    constructor(tbody) {
        this.tbody = tbody;
    }

    render(schedule) {
        for (const row of this.tbody.querySelectorAll("tr[data-day]")) {
            const day = Number(row.dataset.day);
            const label = row.querySelector(".day-label");
            row.replaceChildren(label, ...this.buildCells(schedule.forDay(day)));
        }
    }

    groupByColumns(slots) {
        const groups = [];
        for (const slot of slots) {
            const last = groups[groups.length - 1];

            if (last && slot.startColumn() < last.end) {
                last.slots.push(slot);
                last.end = Math.max(last.end, slot.endColumn());
            } else {
                groups.push({
                    start: slot.startColumn(),
                    end: slot.endColumn(),
                    slots: [slot]
                });
            }
        }

        return groups;
    }

    buildCells(slots) {
        const cells = [];
        let column = 0;

        for (const group of this.groupByColumns(slots)) {
            while (column < group.start) {
                cells.push(this.emptyCell());
                column++;
            }

            const cell = document.createElement("td");
            cell.colSpan = group.end - group.start;
            cell.appendChild(this.buildGroupContent(group.slots));
            cells.push(cell);
            column = group.end;
        }

        while (column < HOUR_COUNT) {
            cells.push(this.emptyCell());
            column++;
        }

        return cells;
    }

    buildGroupContent(slots) {
        if (slots.length === 1) {
            return this.buildBlock(slots[0]);
        }

        const stack = document.createElement("div");
        stack.className = "block-stack";
        for (const slot of slots) {
            stack.appendChild(this.buildBlock(slot));
        }

        return stack;
    }

    emptyCell() {
        const cell = document.createElement("td");
        cell.innerHTML = "&nbsp;";
        return cell;
    }

    buildBlock(slot) {
        const block = document.createElement("div");
        block.className = `course-block ${slot.color()}`;
        block.title = `${slot.name} (${slot.code}) - ${slot.typeName}, ${slot.timeLabel()}, ${slot.room}`;

        const name = document.createElement("strong");
        name.textContent = slot.name;
        const info = document.createElement("span");
        info.textContent = `${slot.typeName} | ${slot.room}`;

        block.append(name, info);
        return block;
    }
}

class SlotList {
    constructor(container, emptyMessage, counter) {
        this.container = container;
        this.emptyMessage = emptyMessage;
        this.counter = counter;
        this.items = [...container.querySelectorAll(".course-card")].map((card) => ({
            card,
            slot: new TimeSlot(card)
        }));
    }

    findById(id) {
        const item = this.items.find((entry) => entry.slot.id === id);
        return item ? item.slot : null;
    }

    update(schedule, filter) {
        let visible = 0;
        for (const item of this.items) {
            const added = schedule.has(item.slot);
            const conflict = added ? null : schedule.findConflict(item.slot);
            this.updateCard(item.card, added, conflict);

            const show = filter.accepts(item.slot) && !(filter.hideConflicts() && conflict);
            item.card.hidden = !show;
            if (show) {
                visible++;
            }
        }

        this.emptyMessage.hidden = visible > 0;
        this.counter.textContent = `Zobrazené: ${visible} z ${this.items.length}`;
    }

    updateCard(card, added, conflict) {
        const button = card.querySelector(".slot-toggle");
        const note = card.querySelector(".conflict-note");
        card.classList.toggle("added", added);
        card.classList.toggle("conflict", conflict !== null);

        button.textContent = added ? "- Odobrať z rozvrhu" : "+ Pridať do rozvrhu";
        button.classList.toggle("btn-secondary", added);
        note.textContent = conflict
            ? `Kolízia: ${conflict.name} (${conflict.dayName} ${conflict.timeLabel()})`
            : "";
    }
}

class SlotFilter {
    constructor(searchInput, daySelect, typeSelect, conflictCheckbox) {
        this.searchInput = searchInput;
        this.daySelect = daySelect;
        this.typeSelect = typeSelect;
        this.conflictCheckbox = conflictCheckbox;
    }

    hideConflicts() {
        return this.conflictCheckbox.checked;
    }

    accepts(slot) {
        const text = this.searchInput.value.trim();
        const day = this.daySelect.value;
        const type = this.typeSelect.value;

        return (text === "" || slot.matches(text)) &&
            (day === "" || slot.day === Number(day)) &&
            (type === "" || slot.type === Number(type));
    }

    onChange(callback) {
        this.searchInput.addEventListener("input", callback);
        for (const element of [this.daySelect, this.typeSelect, this.conflictCheckbox]) {
            element.addEventListener("change", callback);
        }
    }
}

class ScheduleEditor {
    constructor(root) {
        this.schedule = new Schedule();
        this.storage = new ScheduleStorage("vaii-schedule");
        this.grid = new ScheduleGrid(root.querySelector("#schedule-body"));

        this.list = new SlotList(
            root.querySelector("#slot-list"),
            root.querySelector("#slot-empty"),
            root.querySelector("#slot-count")
        );
        this.filter = new SlotFilter(
            root.querySelector("#slot-search"),
            root.querySelector("#filter-day"),
            root.querySelector("#filter-type"),
            root.querySelector("#filter-hide-conflicts")
        );

        this.unsavedNote = root.querySelector("#schedule-unsaved");
        this.status = root.querySelector("#schedule-status");
        this.savedIds = [];

        this.bindEvents(root);
        this.loadSaved();
    }

    bindEvents(root) {
        this.filter.onChange(() => this.refresh());

        this.list.container.addEventListener("click", (event) => {
            const button = event.target.closest(".slot-toggle");
            if (button) {
                const card = button.closest(".course-card");
                this.toggle(this.list.findById(Number(card.dataset.id)));
            }
        });

        root.querySelector("#schedule-save").addEventListener("click", () => this.save());
        root.querySelector("#schedule-reset").addEventListener("click", () => this.loadSaved());

        window.addEventListener("beforeunload", (event) => {
            if (this.hasUnsavedChanges()) {
                event.preventDefault();
            }
        });
    }

    toggle(slot) {
        if (this.schedule.has(slot)) {
            this.schedule.remove(slot);
            this.refresh(`Odobraté: ${slot.name}`);
            return;
        }

        const conflict = this.schedule.findConflict(slot);
        if (conflict) {
            this.showStatus(`Nie je možné pridať ${slot.name}. Prekrýva sa s ${conflict.name} (${conflict.timeLabel()}).`, true);
            return;
        }

        this.schedule.add(slot);
        this.refresh(`Pridané: ${slot.name}`);
    }

    loadSaved() {
        this.schedule.clear();
        for (const id of this.storage.load()) {
            const slot = this.list.findById(id);
            if (slot && !this.schedule.findConflict(slot)) {
                this.schedule.add(slot);
            }
        }
        this.savedIds = this.schedule.ids();
        this.refresh("Načítaný uložený rozvrh.");
    }

    save() {
        this.savedIds = this.schedule.ids();
        this.storage.save(this.savedIds);
        this.refresh("Rozvrh bol uložený.");
    }

    hasUnsavedChanges() {
        return this.schedule.ids().join(",") !== this.savedIds.join(",");
    }

    refresh(message) {
        this.grid.render(this.schedule);
        this.list.update(this.schedule, this.filter);
        this.updateUnsavedNote();
        if (message) {
            this.showStatus(message, false);
        }
    }

    updateUnsavedNote() {
        this.unsavedNote.textContent = this.hasUnsavedChanges() ? "Neuložené zmeny" : "";
    }

    showStatus(message, isError) {
        this.status.textContent = message;
        this.status.classList.toggle("error", isError);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    new ScheduleEditor(document.getElementById("schedule-editor"));
});
